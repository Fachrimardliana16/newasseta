<?php

namespace App\Http\Controllers\Fuel;

use App\Http\Controllers\Controller;
use App\Models\FuelBalance;
use App\Models\FuelCompanySetting;
use App\Models\FuelSignature;
use App\Models\FuelTransaction;
use App\Models\FuelType;
use App\Models\FuelVehicle;
use App\Support\Terbilang;
use App\Support\Wib;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class FuelReportController extends Controller
{
    public function transactions(Request $request)
    {
        abort_unless($request->user()?->can('view_any_fuel::transaction'), 403);

        [$start, $end] = $this->range($request);
        $fuelTypeId = $this->queryString($request, 'fuel_type');
        $vehicleId = $this->queryString($request, 'vehicle');
        $query = $this->transactionQuery($request);

        $transactions = $query
            ->with(['fuel', 'fuelType', 'vehicle.vehicleType', 'user'])
            ->orderBy('usage_date')
            ->orderBy('id')
            ->get();

        $fuelType = $fuelTypeId !== '' ? FuelType::query()->find($fuelTypeId) : null;
        $vehicle = $vehicleId !== '' ? FuelVehicle::query()->find($vehicleId) : null;

        $pdf = $this->pdf('fuel.pdf.transactions', $this->reportData([
            'transactions' => $transactions,
            'start_date' => $start,
            'end_date' => $end,
            'fuelType' => $fuelType,
            'vehicle' => $vehicle,
            'total_amount' => (float) $transactions->sum('amount'),
            'total_volume' => (float) $transactions->sum('volume'),
            'title' => 'Laporan Transaksi Bahan Bakar',
        ]), 'A4', 'landscape');

        return $pdf->download('laporan-transaksi-bbm-'.now()->format('Y-m-d').'.pdf');
    }

    public function cashBook(Request $request)
    {
        abort_unless($request->user()?->can('view_any_fuel::transaction'), 403);

        [$start, $end] = $this->range($request, true);
        $fuelTypeId = $this->queryString($request, 'fuel_type');
        $types = $fuelTypeId !== ''
            ? FuelType::query()->whereKey($fuelTypeId)->get()
            : FuelType::query()->orderBy('name')->get();
        $fuelType = $fuelTypeId !== '' ? $types->first() : null;

        $sections = $types->map(function (FuelType $type) use ($start, $end): array {
            $opening = (float) FuelBalance::query()
                ->where('fuel_type_id', $type->getKey())
                ->whereDate('date', '<', $start)
                ->sum('deposit_amount')
                - (float) FuelTransaction::query()
                    ->where('fuel_type_id', $type->getKey())
                    ->whereDate('usage_date', '<', $start)
                    ->sum('amount');

            $entries = collect();

            FuelBalance::query()
                ->where('fuel_type_id', $type->getKey())
                ->whereBetween('date', [$start, $end])
                ->get()
                ->each(function (FuelBalance $balance) use ($entries): void {
                    $entries->push([
                        'date' => $balance->date?->toDateString() ?? $balance->date,
                        'sort' => 0,
                        'description' => 'Deposit saldo BBM',
                        'reference' => 'DEP-'.$balance->getKey(),
                        'debit' => (float) $balance->deposit_amount,
                        'credit' => 0.0,
                    ]);
                });

            FuelTransaction::query()
                ->with('fuel')
                ->where('fuel_type_id', $type->getKey())
                ->whereBetween('usage_date', [$start, $end])
                ->get()
                ->each(function (FuelTransaction $transaction) use ($entries): void {
                    $entries->push([
                        'date' => $transaction->usage_date?->toDateString() ?? $transaction->usage_date,
                        'sort' => 1,
                        'description' => 'Pemakaian '.$transaction->license_plate.' — '.($transaction->fuel?->name ?? 'BBM'),
                        'reference' => $transaction->transaction_number ?: '#'.$transaction->getKey(),
                        'debit' => 0.0,
                        'credit' => (float) $transaction->amount,
                    ]);
                });

            $entries = $entries
                ->sortBy([['date', 'asc'], ['sort', 'asc'], ['reference', 'asc']])
                ->values();

            $running = $opening;
            $lines = [];

            foreach ($entries as $entry) {
                $running += $entry['debit'] - $entry['credit'];
                $entry['balance'] = $running;
                $lines[] = $entry;
            }

            $entries = collect($lines);

            return [
                'type' => $type,
                'opening' => $opening,
                'entries' => $entries,
                'closing' => $running,
                'deposit_total' => (float) $entries->sum('debit'),
                'usage_total' => (float) $entries->sum('credit'),
            ];
        })->filter(fn (array $section): bool => $section['entries']->isNotEmpty() || $section['opening'] !== 0.0)->values();

        $pdf = $this->pdf('fuel.pdf.cash-book', $this->reportData([
            'sections' => $sections,
            'start_date' => $start,
            'end_date' => $end,
            'fuelTypeId' => $fuelTypeId,
            'fuelType' => $fuelType,
            'title' => 'Buku Kas Bahan Bakar',
        ]), 'A4', 'landscape');

        return $pdf->download('buku-kas-bbm-'.now()->format('Y-m-d').'.pdf');
    }

    public function balances(Request $request)
    {
        abort_unless($request->user()?->can('view_any_fuel::balance'), 403);

        [$start, $end] = $this->range($request);
        $fuelTypeId = $this->queryString($request, 'fuel_type');
        $fuelType = $fuelTypeId !== '' ? FuelType::query()->find($fuelTypeId) : null;

        $balances = FuelBalance::query()
            ->with(['fuelType', 'user'])
            ->when($fuelTypeId !== '', fn (Builder $query) => $query->where('fuel_type_id', $fuelTypeId))
            ->when($start, fn (Builder $query) => $query->whereDate('date', '>=', $start))
            ->when($end, fn (Builder $query) => $query->whereDate('date', '<=', $end))
            ->orderBy('date')
            ->orderBy('id')
            ->get();

        $groups = $balances->groupBy('fuel_type_id')->map(function ($rows): array {
            return [
                'type' => $rows->first()->fuelType,
                'rows' => $rows,
                'deposit_total' => (float) $rows->sum('deposit_amount'),
                'latest' => $rows->sortBy([['date', 'asc'], ['id', 'asc']])->last(),
            ];
        })->sortBy(fn (array $group) => $group['type']?->name)->values();

        $pdf = $this->pdf('fuel.pdf.balances', $this->reportData([
            'groups' => $groups,
            'start_date' => $start,
            'end_date' => $end,
            'fuelType' => $fuelType,
            'title' => 'Laporan Saldo Bahan Bakar',
        ]), 'A4', 'portrait');

        return $pdf->download('laporan-saldo-bbm-'.now()->format('Y-m-d').'.pdf');
    }

    public function balanceSummary(Request $request)
    {
        abort_unless($request->user()?->can('view_any_fuel::balance'), 403);

        [$start, $end] = $this->range($request, true);
        $fuelTypeId = $this->queryString($request, 'fuel_type');
        $types = $fuelTypeId !== ''
            ? FuelType::query()->whereKey($fuelTypeId)->get()
            : FuelType::query()->orderBy('name')->get();
        $fuelType = $fuelTypeId !== '' ? $types->first() : null;

        $summaries = $types->map(function (FuelType $type) use ($start, $end): array {
            $initialBalance = (float) FuelBalance::query()
                ->where('fuel_type_id', $type->getKey())
                ->whereDate('date', '<', $start)
                ->sum('deposit_amount')
                - (float) FuelTransaction::query()
                    ->where('fuel_type_id', $type->getKey())
                    ->whereDate('usage_date', '<', $start)
                    ->sum('amount');

            $deposits = (float) FuelBalance::query()
                ->where('fuel_type_id', $type->getKey())
                ->whereBetween('date', [$start, $end])
                ->sum('deposit_amount');

            $usage = (float) FuelTransaction::query()
                ->where('fuel_type_id', $type->getKey())
                ->whereBetween('usage_date', [$start, $end])
                ->sum('amount');

            return [
                'type' => $type,
                'initial' => $initialBalance,
                'deposit' => $deposits,
                'usage' => $usage,
                'closing' => $initialBalance + $deposits - $usage,
            ];
        })->values();

        $pdf = $this->pdf('fuel.pdf.balance-summary', $this->reportData([
            'summaries' => $summaries,
            'start_date' => $start,
            'end_date' => $end,
            'fuelType' => $fuelType,
            'title' => 'Rekapitulasi Saldo Bahan Bakar',
        ]), 'A4', 'portrait');

        return $pdf->download('rekap-saldo-bbm-'.now()->format('Y-m-d').'.pdf');
    }

    public function transactionDetail(Request $request, FuelTransaction $transaction)
    {
        abort_unless($request->user()?->can('view_fuel::transaction'), 403);

        $transaction->load(['fuel', 'fuelType', 'vehicle.vehicleType', 'user', 'balance', 'verifiedBy']);

        $requestPath = $transaction->spj_request_document;
        $requestIsImage = $requestPath !== null
            && in_array(strtolower(pathinfo($requestPath, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp'], true);

        $pdf = $this->pdf('fuel.pdf.transaction-detail', $this->reportData([
            'transaction' => $transaction,
            'receipt_image' => $this->imageDataUri($transaction->spj_receipt, 'local')
                ?? $this->imageDataUri($transaction->fuel_receipt),
            'request_image' => ($requestIsImage ? $this->imageDataUri($requestPath, 'local') : null)
                ?? $this->imageDataUri($transaction->invoice),
            'request_file_name' => $requestPath !== null ? basename($requestPath) : null,
            'request_is_pdf' => $requestPath !== null && ! $requestIsImage,
            'title' => 'Detail Transaksi Bahan Bakar',
        ]), 'A4', 'portrait');

        return $pdf->download('transaksi-bbm-'.($transaction->transaction_number ? str_replace('/', '-', $transaction->transaction_number) : $transaction->getKey()).'.pdf');
    }

    public function vehicleTransactions(Request $request, FuelVehicle $vehicle)
    {
        abort_unless($request->user()?->can('view_fuel::vehicle'), 403);

        [$start, $end] = $this->range($request);
        $transactions = FuelTransaction::query()
            ->with(['fuel', 'fuelType', 'user'])
            ->where('fuel_vehicle_id', $vehicle->getKey())
            ->when($start, fn (Builder $query) => $query->whereDate('usage_date', '>=', $start))
            ->when($end, fn (Builder $query) => $query->whereDate('usage_date', '<=', $end))
            ->orderBy('usage_date')
            ->orderBy('id')
            ->get();

        $pdf = $this->pdf('fuel.pdf.vehicle-transactions', $this->reportData([
            'vehicle' => $vehicle->load('vehicleType', 'fuelType'),
            'transactions' => $transactions,
            'start_date' => $start,
            'end_date' => $end,
            'total_amount' => (float) $transactions->sum('amount'),
            'total_volume' => (float) $transactions->sum('volume'),
            'title' => 'Riwayat Pemakaian BBM Kendaraan',
        ]), 'A4', 'portrait');

        return $pdf->download('riwayat-bbm-'.str_replace(' ', '-', $vehicle->license_plate).'-'.now()->format('Y-m-d').'.pdf');
    }

    public function fuelRequestLetter(Request $request, FuelBalance $balance)
    {
        abort_unless($request->user()?->can('view_fuel::balance'), 403);

        $balance->load(['fuelType', 'user.employee.position']);
        $roman = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'][Wib::now()->month - 1];

        $pdf = $this->pdf('fuel.pdf.fuel-request-letter', $this->reportData([
            'balance' => $balance,
            'terbilang' => Terbilang::convert((float) $balance->deposit_amount),
            'letter_number' => sprintf('SP-BBM/%03d/%s/%d', $balance->getKey(), $roman, Wib::now()->year),
            'title' => 'Surat Permohonan Pengisian Bahan Bakar',
            'letterhead' => 'asset-profile',
            'hide_signature_date' => true,
            'requester' => $balance->user,
            'signatures' => collect(),
        ]), 'A4', 'portrait');

        return $pdf->download('surat-pengajuan-bbm-'.$balance->getKey().'.pdf');
    }

    private function transactionQuery(Request $request): Builder
    {
        [$start, $end] = $this->range($request);
        $q = $this->queryString($request, 'q');
        $fuelTypeId = $this->queryString($request, 'fuel_type');
        $vehicleId = $this->queryString($request, 'vehicle');
        $vehicleTypeId = $this->queryString($request, 'vehicle_type');

        return FuelTransaction::query()
            ->when($q !== '', function (Builder $query) use ($q): void {
                $term = '%'.$q.'%';
                $query->where(function (Builder $query) use ($term): void {
                    $query->where('transaction_number', 'like', $term)
                        ->orWhere('license_plate', 'like', $term)
                        ->orWhere('owner', 'like', $term)
                        ->orWhere('usage_description', 'like', $term);
                });
            })
            ->when($fuelTypeId !== '', fn (Builder $query) => $query->where('fuel_type_id', $fuelTypeId))
            ->when($vehicleId !== '', fn (Builder $query) => $query->where('fuel_vehicle_id', $vehicleId))
            ->when($vehicleTypeId !== '', fn (Builder $query) => $query->where('fuel_vehicle_type_id', $vehicleTypeId))
            ->when($start, fn (Builder $query) => $query->whereDate('usage_date', '>=', $start))
            ->when($end, fn (Builder $query) => $query->whereDate('usage_date', '<=', $end));
    }

    /**
     * @return array{0: ?string, 1: ?string}
     */
    private function range(Request $request, bool $defaultMonth = false): array
    {
        $start = $this->queryDate($request->query('start_date'));
        $end = $this->queryDate($request->query('end_date'));

        if ($defaultMonth && $start === null) {
            $start = now()->startOfMonth()->toDateString();
        }

        if ($defaultMonth && $end === null) {
            $end = now()->toDateString();
        }

        if ($start && $end && $start > $end) {
            [$start, $end] = [$end, $start];
        }

        return [$start, $end];
    }

    private function queryString(Request $request, string $key): string
    {
        $value = $request->query($key);

        return is_string($value) ? trim($value) : '';
    }

    private function queryDate(mixed $value): ?string
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        try {
            return Carbon::parse($value)->toDateString();
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function reportData(array $data): array
    {
        Carbon::setLocale('id');
        $company = FuelCompanySetting::current();

        return array_merge($data, [
            'company' => $company,
            'company_logo' => $this->imageDataUri($company->company_logo),
            'signatures' => $data['signatures'] ?? FuelSignature::query()->orderBy('order')->orderBy('id')->get(),
            'generated_at' => Wib::now(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function pdf(string $view, array $data, string $paper, string $orientation)
    {
        return Pdf::loadView($view, $data)
            ->setPaper($paper, $orientation)
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isRemoteEnabled', false)
            ->setOption('dpi', 96);
    }

    private function imageDataUri(?string $path, string $disk = 'public'): ?string
    {
        if (! $path || ! Storage::disk($disk)->exists($path)) {
            return null;
        }

        $mime = Storage::disk($disk)->mimeType($path) ?: 'image/jpeg';
        $bytes = Storage::disk($disk)->get($path);

        if ($bytes === null) {
            return null;
        }

        return 'data:'.$mime.';base64,'.base64_encode($bytes);
    }
}
