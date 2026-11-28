<?php

namespace App\Livewire\Operations;

use App\Models\AtkItem;
use App\Models\AtkStockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Pengelolaan ATK')]
class AtkItemsIndex extends Component
{
    use WithPagination;

    #[Url]
    public string $q = '';

    #[Url]
    public string $category = '';

    #[Url]
    public string $low = '';

    public bool $showModal = false;

    public ?string $editingId = null;

    /** @var array<string, mixed> */
    public array $form = [];

    public bool $showStockModal = false;

    public ?string $stockItemId = null;

    public string $stockItemName = '';

    public int $stockItemStock = 0;

    /** @var array<string, mixed> */
    public array $stockForm = [];

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(): void
    {
        $this->resetItemForm();
        $this->resetStockForm();
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['q', 'category', 'low'], true)) {
            $this->resetPage();
        }
    }

    public function openCreate(): void
    {
        $this->resetItemForm();
        $this->flashMessage = '';
        $this->showModal = true;
    }

    public function openEdit(string $id): void
    {
        $item = AtkItem::query()->findOrFail($id);

        $this->editingId = $item->id;
        $this->form = [
            'name' => $item->name,
            'category' => $item->category ?? '',
            'unit' => $item->unit,
            'stock' => $item->stock,
            'min_stock' => $item->min_stock,
            'price' => $item->price,
            'notes' => $item->notes ?? '',
        ];
        $this->flashMessage = '';
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetValidation();
        $this->resetItemForm();
    }

    public function saveItem(): void
    {
        $isEditing = $this->editingId !== null;

        $validated = $this->validate([
            'form.name' => ['required', 'string', 'max:255', Rule::unique('atk_items', 'name')->ignore($this->editingId)],
            'form.category' => ['nullable', 'string', 'max:100'],
            'form.unit' => ['required', 'string', 'max:20'],
            'form.stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'form.min_stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'form.price' => ['required', 'numeric', 'min:0', 'max:9999999999999'],
            'form.notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $data = $validated['form'];
        $data['category'] = $data['category'] ?: null;
        $data['notes'] = $data['notes'] ?: null;
        $data['users_id'] = auth()->id();

        if ($isEditing) {
            $item = AtkItem::query()->findOrFail($this->editingId);
            unset($data['stock']);
            $item->update($data);
        } else {
            $initialStock = (int) $data['stock'];
            $data['stock'] = $initialStock;
            $item = AtkItem::query()->create($data);

            if ($initialStock > 0) {
                AtkStockMovement::query()->create([
                    'atk_item_id' => $item->id,
                    'type' => 'in',
                    'quantity' => $initialStock,
                    'movement_date' => now()->toDateString(),
                    'notes' => 'Saldo awal barang',
                    'users_id' => auth()->id(),
                ]);
            }
        }

        $this->flashType = 'success';
        $this->flashMessage = $isEditing ? 'Data ATK berhasil diperbarui.' : 'Barang ATK berhasil ditambahkan.';
        $this->closeModal();
    }

    public function delete(string $id): void
    {
        $item = AtkItem::query()->findOrFail($id);
        $item->delete();

        $this->flashType = 'success';
        $this->flashMessage = 'Barang ATK dan riwayat stoknya berhasil dihapus.';
    }

    public function openStock(string $id): void
    {
        $item = AtkItem::query()->findOrFail($id);

        $this->stockItemId = $item->id;
        $this->stockItemName = $item->name;
        $this->stockItemStock = (int) $item->stock;
        $this->resetStockForm();
        $this->resetValidation();
        $this->showStockModal = true;
    }

    public function closeStockModal(): void
    {
        $this->showStockModal = false;
        $this->stockItemId = null;
        $this->stockItemName = '';
        $this->stockItemStock = 0;
        $this->resetStockForm();
        $this->resetValidation();
    }

    public function saveStock(): void
    {
        if (! $this->stockItemId) {
            return;
        }

        $validated = $this->validate([
            'stockForm.type' => ['required', 'in:in,out'],
            'stockForm.quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'stockForm.movement_date' => ['required', 'date', 'before_or_equal:today'],
            'stockForm.notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $movement = $validated['stockForm'];
        $item = null;

        DB::transaction(function () use ($movement, &$item) {
            $item = AtkItem::query()->lockForUpdate()->findOrFail($this->stockItemId);

            if ($movement['type'] === 'out' && (int) $movement['quantity'] > (int) $item->stock) {
                $this->addError('stockForm.quantity', 'Jumlah keluar melebihi stok tersedia ('.$item->stock.' '.$item->unit.').');

                return;
            }

            $item->stock = $movement['type'] === 'in'
                ? (int) $item->stock + (int) $movement['quantity']
                : (int) $item->stock - (int) $movement['quantity'];
            $item->save();

            AtkStockMovement::query()->create([
                'atk_item_id' => $item->id,
                'type' => $movement['type'],
                'quantity' => (int) $movement['quantity'],
                'movement_date' => $movement['movement_date'],
                'notes' => $movement['notes'] ?: null,
                'users_id' => auth()->id(),
            ]);
        });

        if ($this->getErrorBag()->has('stockForm.quantity')) {
            return;
        }

        $this->flashType = 'success';
        $this->flashMessage = 'Stok '.$item->name.' berhasil '.($movement['type'] === 'in' ? 'ditambah' : 'dikurangi').'.';
        $this->closeStockModal();
    }

    public function resetFilters(): void
    {
        $this->reset(['q', 'category', 'low']);
        $this->resetPage();
    }

    public function render()
    {
        $items = AtkItem::query()
            ->when($this->q !== '', function ($query) {
                $term = '%'.$this->q.'%';
                $query->where(fn ($query) => $query
                    ->where('name', 'like', $term)
                    ->orWhere('category', 'like', $term)
                    ->orWhere('notes', 'like', $term));
            })
            ->when($this->category !== '', fn ($query) => $query->where('category', $this->category))
            ->when($this->low === '1', fn ($query) => $query->whereColumn('stock', '<=', 'min_stock'))
            ->orderBy('name')
            ->paginate(10);

        $editingMovements = $this->editingId
            ? AtkStockMovement::query()
                ->with('user')
                ->where('atk_item_id', $this->editingId)
                ->orderByDesc('movement_date')
                ->orderByDesc('created_at')
                ->limit(5)
                ->get()
            : collect();

        $categories = AtkItem::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $stats = [
            'items' => AtkItem::query()->count(),
            'low' => AtkItem::query()->whereColumn('stock', '<=', 'min_stock')->count(),
            'value' => (float) AtkItem::query()->selectRaw('COALESCE(SUM(stock * price), 0) as total')->value('total'),
        ];

        return view('livewire.operations.atk-items-index', [
            'items' => $items,
            'categories' => $categories,
            'stats' => $stats,
            'editingMovements' => $editingMovements,
        ]);
    }

    private function resetItemForm(): void
    {
        $this->editingId = null;
        $this->form = [
            'name' => '',
            'category' => '',
            'unit' => 'pcs',
            'stock' => 0,
            'min_stock' => 0,
            'price' => 0,
            'notes' => '',
        ];
    }

    private function resetStockForm(): void
    {
        $this->stockForm = [
            'type' => 'in',
            'quantity' => 1,
            'movement_date' => now()->toDateString(),
            'notes' => '',
        ];
    }
}
