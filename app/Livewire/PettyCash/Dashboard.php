<?php

namespace App\Livewire\PettyCash;

use App\Models\PettyCashCategory;
use App\Models\PettyCashDeposit;
use App\Models\PettyCashExpense;
use App\Services\Fuel\PettyCashLedgerService;
use App\Settings\GeneralSettings;
use App\Support\Wib;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard Kas Kecil')]
class Dashboard extends Component
{
    public bool $embedded = false;

    public function mount(bool $embedded = false): void
    {
        $this->embedded = $embedded;
        abort_unless(auth()->user()?->can('view_any_petty_cash'), 403);
    }

    public function render()
    {
        $startOfMonth = Wib::now()->startOfMonth();
        $balance = PettyCashLedgerService::balance();
        $summary = PettyCashLedgerService::summary();
        $lowThreshold = (int) app(GeneralSettings::class)->petty_cash_low_balance_threshold;
        $isLowBalance = $lowThreshold > 0 && $summary['cash'] <= $lowThreshold;

        $depositsMonth = (float) PettyCashDeposit::query()
            ->whereBetween('date', [$startOfMonth->toDateString(), Wib::now()->toDateString()])
            ->sum('amount');
        $expensesMonth = (float) PettyCashExpense::query()
            ->whereBetween('date', [$startOfMonth->toDateString(), Wib::now()->toDateString()])
            ->sum('amount');
        $expenseCount = (int) PettyCashExpense::query()
            ->whereBetween('date', [$startOfMonth->toDateString(), Wib::now()->toDateString()])
            ->count();

        $months = collect(range(5, 0))->map(function (int $offset): array {
            $month = Wib::now()->startOfMonth()->subMonths($offset);

            return [
                'label' => $month->translatedFormat('M'),
                'deposit' => (float) PettyCashDeposit::query()
                    ->whereBetween('date', [$month->copy()->startOfMonth()->toDateString(), $month->copy()->endOfMonth()->toDateString()])
                    ->sum('amount'),
                'expense' => (float) PettyCashExpense::query()
                    ->whereBetween('date', [$month->copy()->startOfMonth()->toDateString(), $month->copy()->endOfMonth()->toDateString()])
                    ->sum('amount'),
            ];
        });

        $chartMax = max(1, (float) $months->max(fn (array $month): float => max($month['deposit'], $month['expense'])));

        $categoryTotals = PettyCashExpense::query()
            ->whereBetween('date', [$startOfMonth->toDateString(), Wib::now()->toDateString()])
            ->selectRaw('category_id, count(*) as expenses_count, sum(amount) as amount_total')
            ->groupBy('category_id')
            ->orderByDesc('amount_total')
            ->get();

        $categories = PettyCashCategory::query()
            ->whereIn('id', $categoryTotals->pluck('category_id'))
            ->get()
            ->keyBy('id');

        $recentExpenses = PettyCashExpense::query()
            ->with(['category', 'user'])
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        return view('livewire.petty-cash.dashboard', [
            'balance' => $balance,
            'summary' => $summary,
            'lowThreshold' => $lowThreshold,
            'isLowBalance' => $isLowBalance,
            'depositsMonth' => $depositsMonth,
            'expensesMonth' => $expensesMonth,
            'expenseCount' => $expenseCount,
            'months' => $months,
            'chartMax' => $chartMax,
            'categoryTotals' => $categoryTotals,
            'categories' => $categories,
            'recentExpenses' => $recentExpenses,
            'depositCount' => PettyCashDeposit::query()->count(),
            'expenseTotalCount' => PettyCashExpense::query()->count(),
        ]);
    }
}
