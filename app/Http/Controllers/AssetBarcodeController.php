<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Support\ExportProgress;
use Illuminate\Http\Request;
use Milon\Barcode\Facades\DNS2DFacade as DNS2D;

class AssetBarcodeController extends Controller
{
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
            ->take(500)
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

        @ini_set('memory_limit', '512M');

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
            [(string) ($asset->categoryAsset->display_name ?? 'Umum'), imagecolorallocate($image, 219, 234, 254), imagecolorallocate($image, 30, 64, 175)],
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
