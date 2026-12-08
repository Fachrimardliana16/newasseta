<?php

namespace App\Http\Controllers\PettyCash;

use App\Http\Controllers\Controller;
use App\Models\FuelCompanySetting;
use App\Models\FuelSignature;
use App\Models\PettyCashCategory;
use App\Models\PettyCashDeposit;
use App\Models\PettyCashExpense;
use App\Services\Fuel\PettyCashLedgerService;
use App\Support\Terbilang;
use App\Support\Wib;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class PettyCashReportController extends Controller
{
    public function cashBook(Request $request)
    {
        abort_unless($request->user()?->can('view_any_petty_cash'), 403);

        [$start, $end] = $this->range($request, true);

        $opening = PettyCashLedgerService::balanceBefore($start);
        $entries = collect();

        PettyCashDeposit::query()
            ->whereBetween('date', [$start, $end])
            ->get()
            ->each(function (PettyCashDeposit $deposit) use ($entries): void {
                $entries->push([
                    'date' => $deposit->date?->toDateString() ?? (string) $deposit->date,
                    'sort' => 0,
                    'reference' => $deposit->deposit_number,
                    'description' => 'Pengisian kas kecil'.($deposit->description ? ' — '.$deposit->description : ''),
                    'debit' => (float) $deposit->amount,
                    'credit' => 0.0,
                ]);
            });

        PettyCashExpense::query()
            ->with('category')
            ->whereBetween('date', [$start, $end])
            ->get()
            ->each(function (PettyCashExpense $expense) use ($entries): void {
                $entries->push([
                    'date' => $expense->date?->toDateString() ?? (string) $expense->date,
                    'sort' => 1,
                    'reference' => $expense->expense_number,
                    'description' => 'Pengeluaran '.($expense->category?->name ?? 'kas kecil').' — '.$expense->recipient,
                    'debit' => 0.0,
                    'credit' => (float) $expense->amount,
                ]);
            });

        $entries = $entries
            ->sortBy(fn (array $entry): string => $entry['date'].'|'.$entry['sort'].'|'.$entry['reference'])
            ->values();

        $running = $opening;
        $lines = [];

        foreach ($entries as $entry) {
            $running += $entry['debit'] - $entry['credit'];
            $entry['balance'] = $running;
            $lines[] = $entry;
        }

        $entries = collect($lines);

        $pdf = $this->pdf('petty-cash.pdf.cash-book', $this->reportData([
            'title' => 'Buku Kas Kecil',
            'start_date' => $start,
            'end_date' => $end,
            'opening' => $opening,
            'entries' => $entries,
            'deposit_total' => (float) $entries->sum('debit'),
            'expense_total' => (float) $entries->sum('credit'),
            'closing' => $running,
        ]), 'A4', 'landscape');

        return $pdf->download('buku-kas-kecil-'.now()->format('Y-m-d').'.pdf');
    }

    public function deposits(Request $request)
    {
        abort_unless($request->user()?->can('view_any_petty_cash::deposit'), 403);

        [$start, $end] = $this->range($request);
        $q = $this->queryString($request, 'q');

        $deposits = PettyCashDeposit::query()
            ->with('user')
            ->when($start, fn (Builder $query) => $query->whereDate('date', '>=', $start))
            ->when($end, fn (Builder $query) => $query->whereDate('date', '<=', $end))
            ->when($q !== '', function (Builder $query) use ($q): void {
                $term = '%'.$q.'%';
                $query->where(function (Builder $query) use ($term): void {
                    $query->where('deposit_number', 'like', $term)->orWhere('description', 'like', $term);
                });
            })
            ->orderBy('date')
            ->orderBy('id')
            ->get();

        $pdf = $this->pdf('petty-cash.pdf.deposits', $this->reportData([
            'title' => 'Laporan Pengisian Kas Kecil',
            'start_date' => $start,
            'end_date' => $end,
            'deposits' => $deposits,
            'total' => (float) $deposits->sum('amount'),
        ]), 'A4', 'portrait');

        return $pdf->download('laporan-pengisian-kas-kecil-'.now()->format('Y-m-d').'.pdf');
    }

    public function depositRequestLetter(Request $request, PettyCashDeposit $deposit)
    {
        abort_unless($request->user()?->can('view_petty_cash::deposit'), 403);

        $deposit->load(['user.employee.position']);
        $roman = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'][Wib::now()->month - 1];

        $pdf = $this->pdf('petty-cash.pdf.deposit-request-letter', $this->reportData([
            'deposit' => $deposit,
            'terbilang' => Terbilang::convert((float) $deposit->amount),
            'letter_number' => sprintf('SP-KAS/%03d/%s/%d', $deposit->getKey(), $roman, Wib::now()->year),
            'title' => 'Surat Permohonan Pengisian Kas Kecil',
            'requester' => $deposit->user,
            'signatures' => collect(),
        ]), 'A4', 'portrait');

        return $pdf->download('surat-pengajuan-kas-kecil-'.$deposit->getKey().'.pdf');
    }

    public function expenses(Request $request)
    {
        abort_unless($request->user()?->can('view_any_petty_cash::expense'), 403);

        [$start, $end] = $this->range($request);
        $q = $this->queryString($request, 'q');
        $categoryId = $this->queryString($request, 'category');

        $expenses = PettyCashExpense::query()
            ->with(['category', 'user'])
            ->when($start, fn (Builder $query) => $query->whereDate('date', '>=', $start))
            ->when($end, fn (Builder $query) => $query->whereDate('date', '<=', $end))
            ->when($categoryId !== '', fn (Builder $query) => $query->where('category_id', $categoryId))
            ->when($q !== '', function (Builder $query) use ($q): void {
                $term = '%'.$q.'%';
                $query->where(function (Builder $query) use ($term): void {
                    $query->where('expense_number', 'like', $term)
                        ->orWhere('recipient', 'like', $term)
                        ->orWhere('description', 'like', $term);
                });
            })
            ->orderBy('date')
            ->orderBy('id')
            ->get();

        $category = $categoryId !== '' ? PettyCashCategory::query()->find($categoryId) : null;

        $pdf = $this->pdf('petty-cash.pdf.expenses', $this->reportData([
            'title' => 'Laporan Pengeluaran Kas Kecil',
            'start_date' => $start,
            'end_date' => $end,
            'expenses' => $expenses,
            'category' => $category,
            'total' => (float) $expenses->sum('amount'),
        ]), 'A4', 'landscape');

        return $pdf->download('laporan-pengeluaran-kas-kecil-'.now()->format('Y-m-d').'.pdf');
    }

    public function expenseDetail(Request $request, PettyCashExpense $expense)
    {
        abort_unless($request->user()?->can('view_petty_cash::expense'), 403);

        $expense->load(['category', 'user']);

        $pdf = $this->pdf('petty-cash.pdf.expense-detail', $this->reportData([
            'title' => 'Detail Pengeluaran Kas Kecil',
            'expense' => $expense,
            'receipt_image' => $this->imageDataUri($expense->spj_receipt ?: $expense->receipt),
            'document_image' => $this->imageDataUri($expense->spj_request_document ?: $expense->request_document),
        ]), 'A4', 'portrait');

        return $pdf->download('pengeluaran-kas-kecil-'.$expense->expense_number.'.pdf');
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function range(Request $request, bool $defaultMonth = false): array
    {
        $start = $this->queryDate($request->query('start_date'));
        $end = $this->queryDate($request->query('end_date'));

        if ($defaultMonth) {
            $start ??= now()->startOfMonth()->toDateString();
            $end ??= now()->toDateString();
        }

        if ($start === null && $end === null) {
            $start = now()->startOfMonth()->toDateString();
            $end = now()->toDateString();
        } elseif ($start === null) {
            $start = $end;
        } elseif ($end === null) {
            $end = $start;
        }

        return [(string) $start, (string) $end];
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

    private function imageDataUri(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $disk = Storage::disk('public')->exists($path)
            ? Storage::disk('public')
            : (Storage::disk('local')->exists($path) ? Storage::disk('local') : null);

        if ($disk === null) {
            return null;
        }

        $mime = $disk->mimeType($path) ?: 'image/jpeg';
        $bytes = $disk->get($path);

        return $bytes === null ? null : 'data:'.$mime.';base64,'.base64_encode($bytes);
    }
}
