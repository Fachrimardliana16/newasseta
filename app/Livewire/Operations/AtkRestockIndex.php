<?php

namespace App\Livewire\Operations;

use App\Actions\RecordAtkStockMovementAction;
use App\Models\AtkItem;
use App\Models\AtkStockMovement;
use App\Settings\GeneralSettings;
use App\Support\Wib;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Stock ATK')]
class AtkRestockIndex extends Component
{
    use WithPagination;

    #[Url]
    public string $q = '';

    #[Url(as: 'report')]
    public bool $reportOpen = false;

    #[Url]
    public string $reportFrom = '';

    #[Url]
    public string $reportTo = '';

    #[Url]
    public string $reportQ = '';

    /** @var array<string, mixed> */
    public array $form = [];

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('view_any_atk'), 403);

        $this->resetForm();

        if ($this->reportOpen) {
            $this->initializeReportDates();
        }
    }

    public function updated(string $property): void
    {
        if ($property === 'q') {
            $this->resetPage('historyPage');
        }

        if (in_array($property, ['reportFrom', 'reportTo', 'reportQ'], true)) {
            $this->resetPage('reportPage');
        }
    }

    public function openReport(): void
    {
        $this->initializeReportDates();
        $this->reportOpen = true;
        $this->resetValidation();
        $this->dispatch('atk-report-opened');
    }

    public function closeReport(): void
    {
        $this->reportOpen = false;
    }

    public function resetReportFilters(): void
    {
        $this->initializeReportDates();
        $this->reportQ = '';
        $this->resetPage('reportPage');
    }

    public function selectItem(string $id): void
    {
        $this->form['atk_item_id'] = $id;
        $this->resetValidation('form.atk_item_id');
    }

    private function initializeReportDates(): void
    {
        if ($this->reportFrom === '') {
            $this->reportFrom = now()->startOfMonth()->toDateString();
        }

        if ($this->reportTo === '') {
            $this->reportTo = Wib::now()->toDateString();
        }
    }

    public function resetForm(): void
    {
        $this->form = [
            'atk_item_id' => '',
            'quantity' => 1,
            'movement_date' => Wib::now()->toDateString(),
            'notes' => '',
        ];
        $this->resetValidation();
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->can('create_atk'), 403);

        $validated = $this->validate([
            'form.atk_item_id' => ['required', 'uuid', Rule::exists('atk_items', 'id')],
            'form.quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'form.movement_date' => ['required', 'date', 'before_or_equal:'.Wib::now()->toDateString()],
            'form.notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $movement = RecordAtkStockMovementAction::run(
                itemId: $validated['form']['atk_item_id'],
                type: 'in',
                quantity: (int) $validated['form']['quantity'],
                movementDate: $validated['form']['movement_date'],
                notes: $validated['form']['notes'] ?: null,
                userId: auth()->id(),
            );
        } catch (ValidationException $exception) {
            foreach ($exception->errors() as $messages) {
                $this->addError('form.quantity', $messages[0]);
            }

            return;
        }

        $name = $movement->item?->name ?? 'Barang ATK';

        $this->flashType = 'success';
        $this->flashMessage = 'Stock '.$name.' berhasil dicatat.';
        $this->resetForm();
    }

    public function resetFilters(): void
    {
        $this->reset('q');
        $this->resetPage('historyPage');
    }

    public function render()
    {
        abort_unless(auth()->user()?->can('view_any_atk'), 403);

        $lowStockThreshold = (int) app(GeneralSettings::class)->atk_low_stock_threshold;

        $itemOptions = AtkItem::query()
            ->orderBy('name')
            ->get(['id', 'name', 'unit', 'stock', 'min_stock']);

        $selectedItem = $itemOptions->firstWhere('id', $this->form['atk_item_id'] ?? null);

        $history = AtkStockMovement::query()
            ->with(['item', 'user'])
            ->where('type', 'in')
            ->when($this->q !== '', fn ($query) => $query->whereHas('item', fn ($query) => $query->where('name', 'like', '%'.$this->q.'%')))
            ->orderByDesc('movement_date')
            ->orderByDesc('created_at')
            ->paginate(10, ['*'], 'historyPage');

        $usageMovements = collect();
        $usageTransactions = 0;
        $usageUnits = 0;
        $usageRecipients = 0;
        $topRecipient = null;

        if ($this->reportOpen) {
            $reportBase = AtkStockMovement::query()
                ->where('type', 'out')
                ->when($this->reportFrom !== '', fn ($query) => $query->whereDate('movement_date', '>=', $this->reportFrom))
                ->when($this->reportTo !== '', fn ($query) => $query->whereDate('movement_date', '<=', $this->reportTo))
                ->when($this->reportQ !== '', function ($query) {
                    $term = '%'.$this->reportQ.'%';
                    $query->where(fn ($query) => $query
                        ->where('recipient_name', 'like', $term)
                        ->orWhere('notes', 'like', $term)
                        ->orWhereHas('item', fn ($query) => $query->where('name', 'like', $term)));
                });

            $usageTransactions = (clone $reportBase)->count();
            $usageUnits = (int) (clone $reportBase)->sum('quantity');
            $usageRecipients = (clone $reportBase)->whereNotNull('recipient_name')->distinct()->count('recipient_name');
            $topRecipient = (clone $reportBase)
                ->whereNotNull('recipient_name')
                ->where('recipient_name', '!=', '')
                ->select('recipient_name', DB::raw('SUM(quantity) as total'))
                ->groupBy('recipient_name')
                ->orderByDesc('total')
                ->first();

            $usageMovements = $reportBase
                ->with(['item', 'user'])
                ->orderByDesc('movement_date')
                ->orderByDesc('created_at')
                ->paginate(10, ['*'], 'reportPage');
        }

        $stats = [
            'items' => AtkItem::query()->count(),
            'low' => AtkItem::query()->lowStock($lowStockThreshold)->count(),
            'restocked_today' => AtkStockMovement::query()
                ->where('type', 'in')
                ->whereDate('movement_date', Wib::now()->toDateString())
                ->count(),
        ];

        return view('livewire.operations.atk-restock-index', [
            'itemOptions' => $itemOptions,
            'selectedItem' => $selectedItem,
            'history' => $history,
            'stats' => $stats,
            'lowStockThreshold' => $lowStockThreshold,
            'usageMovements' => $usageMovements,
            'usageTransactions' => $usageTransactions,
            'usageUnits' => $usageUnits,
            'usageRecipients' => $usageRecipients,
            'topRecipient' => $topRecipient,
        ]);
    }
}
