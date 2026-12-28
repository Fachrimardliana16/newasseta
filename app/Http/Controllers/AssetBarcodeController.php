<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Support\ExportProgress;
use Illuminate\Http\Request;
use Milon\Barcode\Facades\DNS2DFacade as DNS2D;

class AssetBarcodeController extends Controller
{
    private const PNG_JOB_BATCH_SIZE = 12;

    private const PNG_JOB_MAX_ASSETS = 2000;

    private const PNG_JOB_TTL = 7200;

    public function printBarcode(Request $request, $id)
    {
        abort_unless($request->user()?->can('view_asset'), 403);

        $asset = Asset::with(['categoryAsset', 'conditionAsset', 'assetsStatus'])->findOrFail($id);

        return view('assets.print-barcode', compact('asset'));
    }

    /**
     * Print multiple barcodes/labels at once
     */
    public function printBarcodeBulk(Request $request)
    {
        abort_unless($request->user()?->can('view_asset'), 403);

        $ids = $request->input('ids');

        if (! $ids) {
            return redirect()->back()->with('error', 'Tidak ada asset yang dipilih');
        }

        // Convert comma-separated string to array
        $idsArray = collect(is_array($ids) ? $ids : explode(',', (string) $ids))
            ->map(fn ($id): string => trim((string) $id))
            ->filter()
            ->unique()
            ->take(500)
            ->values()
            ->all();

        // Get all assets
        $assets = Asset::with(['categoryAsset', 'conditionAsset', 'assetsStatus'])
            ->whereIn('id', $idsArray)
            ->get();

        if ($assets->isEmpty()) {
            return redirect()->back()->with('error', 'Asset tidak ditemukan');
        }

        $progressKey = is_string($request->input('progress_key')) ? (string) $request->input('progress_key') : null;
        ExportProgress::start($progressKey, $assets->count(), 'Menyiapkan label…');

        $response = response()->view('assets.print-barcode-bulk', compact('assets', 'progressKey'));
        ExportProgress::finish($progressKey, 'Menyelesaikan label…');

        return $response;
    }

    /**
     * Download every selected asset label as a 300 DPI PNG inside one ZIP.
     */
    public function downloadBarcodePngZip(Request $request)
    {
        abort_unless($request->user()?->can('view_asset'), 403);

        if (! extension_loaded('gd') || ! function_exists('imagecreatetruecolor')) {
            return response('Server PHP belum mendukung ekstensi GD untuk membuat gambar PNG. Hubungi administrator hosting.', 500, [
                'Content-Type' => 'text/plain; charset=UTF-8',
            ]);
        }

        $ids = $request->input('ids');

        if (! $ids) {
            return redirect()->back()->with('error', 'Tidak ada asset yang dipilih');
        }

        $idsArray = collect(is_array($ids) ? $ids : explode(',', (string) $ids))
            ->map(fn ($id): string => trim((string) $id))
            ->filter()
            ->unique()
            ->take(self::PNG_JOB_MAX_ASSETS)
            ->values()
            ->all();

        $assets = Asset::with(['categoryAsset'])
            ->whereIn('id', $idsArray)
            ->get();

        if ($assets->isEmpty()) {
            return redirect()->back()->with('error', 'Asset tidak ditemukan');
        }

        $progressKey = is_string($request->input('progress_key')) ? (string) $request->input('progress_key') : null;
        $total = $assets->count();
        ExportProgress::start($progressKey, $total, 'Menyiapkan label PNG…');

        if (function_exists('set_time_limit')) {
            @set_time_limit(300);
        }

        $this->raiseMemoryLimitForPng();

        $tempDirectory = sys_get_temp_dir();

        if (! is_writable($tempDirectory)) {
            $tempDirectory = storage_path('app');
        }

        $zipPath = @tempnam($tempDirectory, 'asseta-labels-');

        if ($zipPath === false) {
            ExportProgress::finish($progressKey, 'Gagal menyiapkan file sementara.');

            return response('Gagal menyiapkan file sementara untuk ZIP.', 500, [
                'Content-Type' => 'text/plain; charset=UTF-8',
            ]);
        }

        $handle = @fopen($zipPath, 'wb');

        if ($handle === false) {
            @unlink($zipPath);
            ExportProgress::finish($progressKey, 'Gagal membuat file ZIP.');

            return response('Gagal membuat file ZIP.', 500, [
                'Content-Type' => 'text/plain; charset=UTF-8',
            ]);
        }

        $now = getdate();
        $dosTime = (($now['hours'] & 0x1F) << 11) | (($now['minutes'] & 0x3F) << 5) | ((int) floor($now['seconds'] / 2) & 0x1F);
        $dosDate = ((($now['year'] - 1980) & 0x7F) << 9) | (($now['mon'] & 0x0F) << 5) | ($now['mday'] & 0x1F);
        $flags = 0x0800;

        $centralDirectory = '';
        $offset = 0;
        $entryCount = 0;

        try {
            foreach ($assets as $index => $asset) {
                $png = $this->renderAssetLabelPng($asset);

                if ($png !== null) {
                    $safeNumber = preg_replace('/[^A-Za-z0-9_-]+/', '-', (string) $asset->assets_number) ?: ('aset-'.($index + 1));
                    $fileName = sprintf('%03d-%s.png', $index + 1, trim((string) $safeNumber, '-'));
                    $size = strlen($png);
                    $crc = crc32($png);
                    $nameLength = strlen($fileName);

                    $localHeader = pack('VvvvvvVVVvv', 0x04034b50, 20, $flags, 0, $dosTime, $dosDate, $crc, $size, $size, $nameLength, 0);
                    fwrite($handle, $localHeader.$fileName.$png);

                    $centralDirectory .= pack(
                        'VvvvvvvVVVvvvvvVV',
                        0x02014b50,
                        20,
                        20,
                        $flags,
                        0,
                        $dosTime,
                        $dosDate,
                        $crc,
                        $size,
                        $size,
                        $nameLength,
                        0,
                        0,
                        0,
                        0,
                        0,
                        $offset,
                    ).$fileName;

                    $offset += strlen($localHeader) + $nameLength + $size;
                    $entryCount++;
                }

                ExportProgress::advance($progressKey, 1, 'Menyiapkan label PNG '.($index + 1).'/'.$total.'…');
                unset($png);
            }

            if ($entryCount === 0) {
                throw new \RuntimeException('Tidak ada label PNG yang berhasil dibuat.');
            }

            fwrite($handle, $centralDirectory);
            $centralSize = strlen($centralDirectory);
            fwrite($handle, pack('VvvvvVVv', 0x06054b50, 0, 0, $entryCount, $entryCount, $centralSize, $offset, 0));

            if (! fclose($handle)) {
                throw new \RuntimeException('Gagal menutup file ZIP.');
            }
        } catch (\Throwable $exception) {
            if (is_resource($handle)) {
                fclose($handle);
            }

            @unlink($zipPath);
            report($exception);
            ExportProgress::finish($progressKey, 'Gagal membuat label PNG.');
            $message = config('app.debug')
                ? 'Gagal membuat label PNG: '.$exception->getMessage()
                : 'Gagal membuat label PNG. Detail kesalahan sudah dicatat di log server.';

            return response($message, 500, [
                'Content-Type' => 'text/plain; charset=UTF-8',
            ]);
        }

        ExportProgress::finish($progressKey, 'Menyelesaikan ZIP…');

        return response()
            ->download($zipPath, 'label-aset-'.date('Y-m-d').'.zip', ['Content-Type' => 'application/zip'])
            ->deleteFileAfterSend(true);
    }

    public function startBarcodePngZipJob(Request $request)
    {
        abort_unless($request->user()?->can('view_asset'), 403);

        if (! $this->pngSupported()) {
            return $this->textError('Server PHP belum mendukung ekstensi GD untuk membuat gambar PNG. Hubungi administrator hosting.');
        }

        $idsArray = $this->parseAssetIds($request->input('ids'), self::PNG_JOB_MAX_ASSETS);

        if ($idsArray === []) {
            return $this->textError('Tidak ada asset yang dipilih.', 422);
        }

        $existing = Asset::query()
            ->whereIn('id', $idsArray)
            ->pluck('id')
            ->map(fn ($id): string => (string) $id)
            ->flip();

        $orderedIds = array_values(array_filter($idsArray, fn (string $id): bool => $existing->has($id)));

        if ($orderedIds === []) {
            return $this->textError('Asset tidak ditemukan.', 404);
        }

        $this->pruneExportJobs();

        $job = bin2hex(random_bytes(12));
        $directory = $this->exportJobDirectory($job);

        if (! is_dir($directory) && ! @mkdir($directory, 0775, true) && ! is_dir($directory)) {
            return $this->textError('Gagal menyiapkan penyimpanan sementara untuk unduhan PNG.');
        }

        $progressKey = $this->progressKeyFromRequest($request);
        $total = count($orderedIds);
        $meta = [
            'user_id' => (string) $request->user()->getKey(),
            'ids' => $orderedIds,
            'total' => $total,
            'done' => 0,
            'progress_key' => $progressKey,
            'created_at' => time(),
        ];

        if (@file_put_contents($directory.'/meta.json', json_encode($meta), LOCK_EX) === false) {
            @rmdir($directory);

            return $this->textError('Gagal menyimpan sesi unduhan PNG.');
        }

        ExportProgress::start($progressKey, $total, 'Menyiapkan label PNG 0/'.$total.'…');

        return response()->json([
            'job' => $job,
            'total' => $total,
        ]);
    }

    public function processBarcodePngZipJob(Request $request, string $job)
    {
        abort_unless($request->user()?->can('view_asset'), 403);

        if (! $this->pngSupported()) {
            return $this->textError('Server PHP belum mendukung ekstensi GD untuk membuat gambar PNG. Hubungi administrator hosting.');
        }

        $meta = $this->loadExportJob($request, $job);

        if ($meta === null) {
            return $this->textError('Sesi unduhan PNG tidak ditemukan atau sudah kedaluwarsa. Silakan ulangi unduhan.', 404);
        }

        $total = (int) $meta['total'];
        $done = (int) $meta['done'];

        if ($done >= $total) {
            return response()->json(['done' => $done, 'total' => $total, 'completed' => true]);
        }

        if (function_exists('set_time_limit')) {
            @set_time_limit(60);
        }

        $this->raiseMemoryLimitForPng();

        $directory = $this->exportJobDirectory($job);
        $batchIds = array_slice($meta['ids'], $done, self::PNG_JOB_BATCH_SIZE);
        $assets = Asset::query()
            ->with(['categoryAsset'])
            ->whereIn('id', $batchIds)
            ->get()
            ->keyBy(fn (Asset $asset): string => (string) $asset->getKey());

        $progressKey = is_string($meta['progress_key'] ?? null) ? (string) $meta['progress_key'] : null;
        $position = $done;

        foreach ($batchIds as $id) {
            $asset = $assets->get((string) $id);

            if ($asset !== null) {
                try {
                    $png = $this->renderAssetLabelPng($asset);

                    if ($png !== null) {
                        $safeNumber = preg_replace('/[^A-Za-z0-9_-]+/', '-', (string) $asset->assets_number) ?: ('aset-'.($position + 1));
                        $fileName = sprintf('%04d-%s.png', $position + 1, trim((string) $safeNumber, '-'));

                        if (@file_put_contents($directory.'/'.$fileName, $png) === false) {
                            throw new \RuntimeException('Gagal menyimpan label PNG sementara.');
                        }
                    }
                } catch (\Throwable $exception) {
                    report($exception);
                }
            }

            $position++;
            ExportProgress::advance($progressKey, 1, 'Menyiapkan label PNG '.$position.'/'.$total.'…');
            unset($png);
        }

        $meta['done'] = $position;

        if (@file_put_contents($directory.'/meta.json', json_encode($meta), LOCK_EX) === false) {
            return $this->textError('Gagal memperbarui sesi unduhan PNG.');
        }

        $completed = $position >= $total;

        if ($completed) {
            ExportProgress::finish($progressKey, 'Menyiapkan file ZIP…');
        }

        return response()->json([
            'done' => $position,
            'total' => $total,
            'completed' => $completed,
        ]);
    }

    public function downloadBarcodePngZipJob(Request $request, string $job)
    {
        abort_unless($request->user()?->can('view_asset'), 403);

        $meta = $this->loadExportJob($request, $job);

        if ($meta === null) {
            return $this->textError('Sesi unduhan PNG tidak ditemukan atau sudah kedaluwarsa. Silakan ulangi unduhan.', 404);
        }

        $total = (int) $meta['total'];
        $done = (int) $meta['done'];

        if ($done < $total) {
            return $this->textError('Label PNG masih diproses. Silakan tunggu sebentar.', 409);
        }

        $directory = $this->exportJobDirectory($job);
        $files = glob($directory.'/*.png') ?: [];
        sort($files, SORT_STRING);

        if ($files === []) {
            $this->deleteExportJob($job);

            return $this->textError('Tidak ada label PNG yang berhasil dibuat. Silakan coba lagi.');
        }

        if (function_exists('set_time_limit')) {
            @set_time_limit(120);
        }

        $this->raiseMemoryLimitForPng();

        $tempDirectory = sys_get_temp_dir();

        if (! is_writable($tempDirectory)) {
            $tempDirectory = storage_path('app');
        }

        $zipPath = @tempnam($tempDirectory, 'asseta-labels-');

        if ($zipPath === false) {
            return $this->textError('Gagal menyiapkan file sementara untuk ZIP.');
        }

        $handle = @fopen($zipPath, 'wb');

        if ($handle === false) {
            @unlink($zipPath);

            return $this->textError('Gagal membuat file ZIP.');
        }

        $progressKey = is_string($meta['progress_key'] ?? null) ? (string) $meta['progress_key'] : null;
        [$dosTime, $dosDate, $flags] = $this->zipDosMetadata();
        $centralDirectory = '';
        $offset = 0;
        $entryCount = 0;

        try {
            foreach ($files as $filePath) {
                $data = @file_get_contents($filePath);

                if ($data === false) {
                    continue;
                }

                $this->appendZipEntry($handle, $centralDirectory, $offset, $entryCount, basename($filePath), $data, $dosTime, $dosDate, $flags);
                unset($data);
            }

            if ($entryCount === 0) {
                throw new \RuntimeException('Tidak ada label PNG yang berhasil dibuat.');
            }

            $this->finalizeZip($handle, $centralDirectory, $entryCount, $offset);
        } catch (\Throwable $exception) {
            if (is_resource($handle)) {
                fclose($handle);
            }

            @unlink($zipPath);
            report($exception);

            return $this->textError(config('app.debug')
                ? 'Gagal membuat file ZIP: '.$exception->getMessage()
                : 'Gagal membuat file ZIP. Detail kesalahan sudah dicatat di log server.');
        }

        ExportProgress::finish($progressKey, 'Menyelesaikan ZIP…');
        $this->deleteExportJob($job);

        return response()
            ->download($zipPath, 'label-aset-'.date('Y-m-d').'.zip', ['Content-Type' => 'application/zip'])
            ->deleteFileAfterSend(true);
    }

    private function pngSupported(): bool
    {
        return extension_loaded('gd') && function_exists('imagecreatetruecolor');
    }

    private function parseAssetIds(mixed $ids, int $limit): array
    {
        return collect(is_array($ids) ? $ids : explode(',', (string) $ids))
            ->map(fn ($id): string => trim((string) $id))
            ->filter()
            ->unique()
            ->take($limit)
            ->values()
            ->all();
    }

    private function progressKeyFromRequest(Request $request): ?string
    {
        $key = $request->input('progress_key');

        return is_string($key) && preg_match('/^[A-Za-z0-9_-]{8,80}$/', $key) === 1 ? $key : null;
    }

    private function textError(string $message, int $status = 500)
    {
        return response($message, $status, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    private function raiseMemoryLimitForPng(): void
    {
        $current = ini_get('memory_limit');

        if ($current === false || trim((string) $current) === '-1') {
            return;
        }

        $value = (int) $current;
        $unit = strtolower(substr(trim((string) $current), -1));
        $bytes = match ($unit) {
            'g' => $value * 1073741824,
            'm' => $value * 1048576,
            'k' => $value * 1024,
            default => $value,
        };

        if ($bytes < 536870912) {
            @ini_set('memory_limit', '512M');
        }
    }

    private function exportJobsRoot(): string
    {
        return storage_path('app/export-jobs');
    }

    private function exportJobDirectory(string $job): string
    {
        return $this->exportJobsRoot().'/'.$job;
    }

    /**
     * @return array<string, mixed>|null
     */
    private function loadExportJob(Request $request, string $job): ?array
    {
        if (preg_match('/^[a-f0-9]{24}$/', $job) !== 1) {
            return null;
        }

        $metaPath = $this->exportJobDirectory($job).'/meta.json';

        if (! is_file($metaPath)) {
            return null;
        }

        if (time() - (int) @filemtime($metaPath) > self::PNG_JOB_TTL) {
            $this->deleteExportJob($job);

            return null;
        }

        $meta = json_decode((string) @file_get_contents($metaPath), true);

        if (! is_array($meta) || ! isset($meta['user_id'], $meta['ids'], $meta['total'], $meta['done'])) {
            return null;
        }

        if ((string) $meta['user_id'] !== (string) $request->user()?->getKey()) {
            return null;
        }

        return $meta;
    }

    private function deleteExportJob(string $job): void
    {
        if (preg_match('/^[a-f0-9]{24}$/', $job) !== 1) {
            return;
        }

        $directory = $this->exportJobDirectory($job);

        if (! is_dir($directory)) {
            return;
        }

        foreach (glob($directory.'/*') ?: [] as $file) {
            if (is_file($file)) {
                @unlink($file);
            }
        }

        @rmdir($directory);
    }

    private function pruneExportJobs(): void
    {
        $root = $this->exportJobsRoot();

        if (! is_dir($root)) {
            return;
        }

        foreach (glob($root.'/*', GLOB_ONLYDIR) ?: [] as $directory) {
            $job = basename($directory);

            if (preg_match('/^[a-f0-9]{24}$/', $job) !== 1) {
                continue;
            }

            if (time() - (int) @filemtime($directory) > self::PNG_JOB_TTL) {
                $this->deleteExportJob($job);
            }
        }
    }

    /**
     * @return array{0: int, 1: int, 2: int}
     */
    private function zipDosMetadata(): array
    {
        $now = getdate();
        $dosTime = (($now['hours'] & 0x1F) << 11) | (($now['minutes'] & 0x3F) << 5) | ((int) floor($now['seconds'] / 2) & 0x1F);
        $dosDate = ((($now['year'] - 1980) & 0x7F) << 9) | (($now['mon'] & 0x0F) << 5) | ($now['mday'] & 0x1F);

        return [$dosTime, $dosDate, 0x0800];
    }

    private function appendZipEntry($handle, string &$centralDirectory, int &$offset, int &$entryCount, string $fileName, string $data, int $dosTime, int $dosDate, int $flags): void
    {
        $size = strlen($data);
        $crc = crc32($data);
        $nameLength = strlen($fileName);
        $localHeader = pack('VvvvvvVVVvv', 0x04034b50, 20, $flags, 0, $dosTime, $dosDate, $crc, $size, $size, $nameLength, 0);

        fwrite($handle, $localHeader.$fileName.$data);

        $centralDirectory .= pack(
            'VvvvvvvVVVvvvvvVV',
            0x02014b50,
            20,
            20,
            $flags,
            0,
            $dosTime,
            $dosDate,
            $crc,
            $size,
            $size,
            $nameLength,
            0,
            0,
            0,
            0,
            0,
            $offset,
        ).$fileName;

        $offset += strlen($localHeader) + $nameLength + $size;
        $entryCount++;
    }

    private function finalizeZip($handle, string $centralDirectory, int $entryCount, int $offset): void
    {
        fwrite($handle, $centralDirectory);
        fwrite($handle, pack('VvvvvVVv', 0x06054b50, 0, 0, $entryCount, $entryCount, strlen($centralDirectory), $offset, 0));

        if (! fclose($handle)) {
            throw new \RuntimeException('Gagal menutup file ZIP.');
        }
    }

    private function renderAssetLabelPng(Asset $asset): ?string
    {
        $dpi = 300;
        $width = 1181;
        $height = 472;
        $logoWidth = 260;

        $image = imagecreatetruecolor($width, $height);

        if ($image === false) {
            return null;
        }

        $white = imagecolorallocate($image, 255, 255, 255);
        imagefilledrectangle($image, 0, 0, $width, $height, $white);

        for ($x = 0; $x < $logoWidth; $x++) {
            $t = $x / max(1, $logoWidth - 1);
            $color = imagecolorallocate(
                $image,
                (int) round(30 + (59 - 30) * $t),
                (int) round(64 + (130 - 64) * $t),
                (int) round(175 + (246 - 175) * $t),
            );
            imageline($image, $x, 0, $x, $height, $color);
        }

        $centerX = (int) round($logoWidth / 2);
        imagefilledellipse($image, $centerX, 142, 156, 156, $white);

        $logoPath = public_path('images/logo.png');

        if (is_file($logoPath)) {
            $logoSource = @imagecreatefrompng($logoPath);

            if ($logoSource !== false) {
                $sourceWidth = imagesx($logoSource);
                $sourceHeight = imagesy($logoSource);
                $scale = min(122 / max(1, $sourceWidth), 122 / max(1, $sourceHeight));
                $targetWidth = max(1, (int) round($sourceWidth * $scale));
                $targetHeight = max(1, (int) round($sourceHeight * $scale));

                imagealphablending($image, true);
                imagecopyresampled(
                    $image,
                    $logoSource,
                    $centerX - (int) round($targetWidth / 2),
                    142 - (int) round($targetHeight / 2),
                    0,
                    0,
                    $targetWidth,
                    $targetHeight,
                    $sourceWidth,
                    $sourceHeight,
                );
                imagedestroy($logoSource);
            }
        }

        $boldFont = base_path('vendor/dompdf/dompdf/lib/fonts/DejaVuSans-Bold.ttf');
        $regularFont = base_path('vendor/dompdf/dompdf/lib/fonts/DejaVuSans.ttf');

        $companyWhite = $white;
        $companyLines = ['PERUMDA', 'AIR MINUM', 'TIRTA PERWIRA'];
        $lineY = 312;

        foreach ($companyLines as $line) {
            $this->drawLabelText($image, $line, $boldFont, 11, $centerX, $lineY, $companyWhite, 'center');
            $lineY += 22;
        }

        $contentLeft = 290;
        $contentRight = $width - 260 - 30;

        $this->drawLabelText($image, 'Aset Perumda Air Minum Tirta Perwira', $boldFont, 20, $contentLeft, 60, imagecolorallocate($image, 30, 64, 175));
        $this->drawLabelText($image, 'Kabupaten Purbalingga', $regularFont, 12.5, $contentLeft, 86, imagecolorallocate($image, 102, 102, 102));
        imagefilledrectangle($image, $contentLeft, 104, $contentRight, 105, imagecolorallocate($image, 229, 231, 235));

        $assetNumber = $this->fitLabelText((string) $asset->assets_number, $boldFont, 27, $contentRight - $contentLeft);
        $this->drawLabelText($image, $assetNumber, $boldFont, 27, $contentLeft, 166, imagecolorallocate($image, 30, 58, 138));

        $assetName = $this->fitLabelText((string) $asset->name, $regularFont, 18, $contentRight - $contentLeft);
        $this->drawLabelText($image, $assetName, $regularFont, 18, $contentLeft, 208, imagecolorallocate($image, 34, 34, 34));

        $chipX = $contentLeft;
        $chipY = 232;
        $chipHeight = 34;
        $chips = [
            [(string) ($asset->categoryAsset?->display_name ?? 'Umum'), imagecolorallocate($image, 219, 234, 254), imagecolorallocate($image, 30, 64, 175)],
        ];

        if (filled($asset->brand)) {
            $chips[] = [(string) $asset->brand, imagecolorallocate($image, 243, 244, 246), imagecolorallocate($image, 68, 68, 68)];
        }

        if ($asset->purchase_date) {
            $chips[] = ['Tahun '.$asset->purchase_date->format('Y'), imagecolorallocate($image, 254, 243, 199), imagecolorallocate($image, 146, 64, 14)];
        }

        foreach ($chips as [$label, $background, $foreground]) {
            $label = $this->fitLabelText($label, $regularFont, 12, 190);
            $textWidth = $this->labelTextWidth($regularFont, 12, $label);
            $chipWidth = $textWidth + 24;

            if ($chipX + $chipWidth > $contentRight) {
                break;
            }

            $this->drawLabelRoundedRect($image, $chipX, $chipY, $chipWidth, $chipHeight, 17, $background);
            $this->drawLabelText($image, $label, $regularFont, 12, $chipX + 12, $chipY + 24, $foreground);
            $chipX += $chipWidth + 10;
        }

        $qrSectionX = $width - 260;
        imagefilledrectangle($image, $qrSectionX, 0, $qrSectionX + 1, $height, imagecolorallocate($image, 229, 231, 235));

        $qrSize = 213;
        $qrLeft = $qrSectionX + (int) round((260 - $qrSize) / 2);
        $qrTop = 112;
        imagefilledrectangle($image, $qrLeft, $qrTop, $qrLeft + $qrSize, $qrTop + $qrSize, $white);

        try {
            $qrPng = base64_decode((string) DNS2D::getBarcodePNG(route('asset.scan', $asset->id), 'QRCODE', 12, 12));
            $qrImage = @imagecreatefromstring($qrPng);

            if ($qrImage !== false) {
                imagecopyresampled(
                    $image,
                    $qrImage,
                    $qrLeft,
                    $qrTop,
                    0,
                    0,
                    $qrSize,
                    $qrSize,
                    imagesx($qrImage),
                    imagesy($qrImage),
                );
                imagedestroy($qrImage);
            }
        } catch (\Throwable $exception) {
            report($exception);
        }

        $qrCenter = $qrSectionX + 130;
        $qrTextColor = imagecolorallocate($image, 85, 85, 85);
        $this->drawLabelText($image, 'Scan untuk', $regularFont, 12, $qrCenter, $qrTop + $qrSize + 32, $qrTextColor, 'center');
        $this->drawLabelText($image, 'Monitoring', $regularFont, 12, $qrCenter, $qrTop + $qrSize + 52, $qrTextColor, 'center');

        ob_start();
        imagepng($image, null, 8);
        $png = (string) ob_get_clean();
        imagedestroy($image);

        return $png !== '' ? $this->pngWithDpi($png, $dpi) : null;
    }

    private function drawLabelText($image, string $text, string $font, float $size, int $x, int $baseline, int $color, string $align = 'left'): void
    {
        if (! is_file($font) || ! function_exists('imagettftext')) {
            imagestring($image, 5, $x, max(0, $baseline - 15), $text, $color);

            return;
        }

        $width = $this->labelTextWidth($font, $size, $text);

        if ($align === 'center') {
            $x -= (int) round($width / 2);
        } elseif ($align === 'right') {
            $x -= $width;
        }

        imagettftext($image, $size, 0, $x, $baseline, $color, $font, $text);
    }

    private function labelTextWidth(string $font, float $size, string $text): int
    {
        if (! is_file($font) || ! function_exists('imagettfbbox')) {
            return strlen($text) * imagefontwidth(5);
        }

        $box = @imagettfbbox($size, 0, $font, $text);

        if ($box === false) {
            return strlen($text) * imagefontwidth(5);
        }

        return (int) round(abs($box[2] - $box[0]));
    }

    private function fitLabelText(string $text, string $font, float $size, int $maxWidth): string
    {
        $text = trim((string) preg_replace('/\s+/u', ' ', $text));

        if ($text === '' || $this->labelTextWidth($font, $size, $text) <= $maxWidth) {
            return $text;
        }

        $suffix = '…';

        while (mb_strlen($text) > 1) {
            $text = mb_substr($text, 0, mb_strlen($text) - 1);

            if ($this->labelTextWidth($font, $size, $text.$suffix) <= $maxWidth) {
                return $text.$suffix;
            }
        }

        return $suffix;
    }

    private function drawLabelRoundedRect($image, int $x, int $y, int $width, int $height, int $radius, int $color): void
    {
        $radius = min($radius, (int) floor($height / 2), (int) floor($width / 2));
        imagefilledrectangle($image, $x + $radius, $y, $x + $width - $radius - 1, $y + $height - 1, $color);
        imagefilledrectangle($image, $x, $y + $radius, $x + $width - 1, $y + $height - $radius - 1, $color);
        imagefilledellipse($image, $x + $radius, $y + $radius, $radius * 2, $radius * 2, $color);
        imagefilledellipse($image, $x + $width - $radius - 1, $y + $radius, $radius * 2, $radius * 2, $color);
        imagefilledellipse($image, $x + $radius, $y + $height - $radius - 1, $radius * 2, $radius * 2, $color);
        imagefilledellipse($image, $x + $width - $radius - 1, $y + $height - $radius - 1, $radius * 2, $radius * 2, $color);
    }

    private function pngWithDpi(string $png, int $dpi): string
    {
        if (substr($png, 0, 8) !== "\x89PNG\r\n\x1a\n") {
            return $png;
        }

        $pixelsPerMeter = (int) round($dpi / 0.0254);
        $payload = pack('NN', $pixelsPerMeter, $pixelsPerMeter).chr(1);
        $physChunk = pack('N', strlen($payload)).'pHYs'.$payload.pack('N', crc32('pHYs'.$payload));

        $output = substr($png, 0, 8);
        $offset = 8;
        $length = strlen($png);
        $inserted = false;

        while ($offset + 12 <= $length) {
            $chunkLength = unpack('N', substr($png, $offset, 4))[1] ?? 0;
            $chunkType = substr($png, $offset + 4, 4);
            $chunkSize = 12 + $chunkLength;

            if ($offset + $chunkSize > $length) {
                break;
            }

            $chunk = substr($png, $offset, $chunkSize);
            $offset += $chunkSize;

            if ($chunkType === 'pHYs') {
                continue;
            }

            $output .= $chunk;

            if ($chunkType === 'IHDR' && ! $inserted) {
                $output .= $physChunk;
                $inserted = true;
            }
        }

        if ($offset < $length) {
            $output .= substr($png, $offset);
        }

        return $output;
    }

    /**
     * Handle QR Code scan - redirect ke halaman monitoring
     * Jika belum login, akan redirect ke login dulu
     */
    public function scanRedirect($id)
    {
        abort_unless(auth()->check(), 403);

        $asset = Asset::find($id);

        if (! $asset) {
            // Jika aset tidak ditemukan, redirect ke halaman error
            return redirect()->route('app.monitorings.scan')
                ->with('error', 'Aset tidak ditemukan');
        }

        // Redirect ke halaman monitoring dengan parameter asset
        // Authentication is handled by route middleware.
        return redirect()->route('app.monitorings.scan', [
            'asset' => $asset->assets_number,
        ]);
    }
}
