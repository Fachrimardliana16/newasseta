<?php

namespace App\Livewire\Operations;

use App\Actions\RecordAtkStockMovementAction;
use App\Models\AtkItem;
use App\Models\AtkStockMovement;
use App\Settings\GeneralSettings;
use App\Support\ImageUpload;
use App\Support\Wib;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Throwable;

#[Layout('layouts.app')]
#[Title('Pengelolaan ATK')]
class AtkItemsIndex extends Component
{
    use WithFileUploads;
    use WithPagination;

    #[Url]
    public string $q = '';

    #[Url]
    public string $category = '';

    #[Url]
    public string $low = '';

    #[Url]
    public string $sort = 'name';

    #[Url]
    public string $direction = 'asc';

    public bool $showModal = false;

    #[Locked]
    public ?string $editingId = null;

    /** @var array<string, mixed> */
    public array $form = [];

    public bool $usageOpen = false;

    /** @var array<string, mixed> */
    public array $usageForm = [];

    public $usagePhoto = null;

    public string $flashMessage = '';

    public string $flashType = 'success';

    /** @var array<int, string> */
    public array $selected = [];

    public bool $selectPage = false;

    /** @var array<int, string> */
    public array $pageIds = [];

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('view_any_atk'), 403);

        $this->resetItemForm();
        $this->resetUsageForm();
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['q', 'category', 'low', 'sort', 'direction'], true)) {
            $this->clearSelection();
            $this->resetPage();
        }
    }

    public function toggleSelectPage(): void
    {
        $this->selectPage = ! $this->selectPage;
        $this->selected = $this->selectPage ? $this->pageIds : [];
    }

    public function clearSelection(): void
    {
        $this->selected = [];
        $this->selectPage = false;
    }

    public function bulkDelete(): void
    {
        abort_unless(auth()->user()?->can('delete_atk'), 403);
        abort_if($this->selected === [], 403);

        $deleted = 0;

        foreach (AtkItem::query()->whereIn('id', $this->selected)->get() as $item) {
            if (($this->usageForm['atk_item_id'] ?? null) === $item->id) {
                $this->cancelUsage();
            }

            $item->movements()
                ->whereNotNull('photo')
                ->pluck('photo')
                ->each(fn (string $photo) => Storage::disk('local')->delete($photo));

            $item->delete();
            $deleted++;
        }

        $this->clearSelection();

        $this->flashType = 'success';
        $this->flashMessage = $deleted.' barang ATK dan riwayat stoknya berhasil dihapus.';
    }

    public function sortBy(string $column): void
    {
        if (! in_array($column, ['name', 'category', 'stock', 'price'], true)) {
            return;
        }

        if ($this->sort === $column) {
            $this->direction = $this->direction === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sort = $column;
            $this->direction = 'asc';
        }

        $this->resetPage();
    }

    public function openCreate(): void
    {
        abort_unless(auth()->user()?->can('create_atk'), 403);

        $this->resetItemForm();
        $this->flashMessage = '';
        $this->showModal = true;
    }

    public function openEdit(string $id): void
    {
        abort_unless(auth()->user()?->can('update_atk'), 403);

        $item = AtkItem::query()->findOrFail($id);

        $this->editingId = $item->id;
        $this->form = [
            'name' => $item->name,
            'barcode' => $item->barcode ?? '',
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

        abort_unless(auth()->user()?->can($isEditing ? 'update_atk' : 'create_atk'), 403);

        $validated = $this->validate([
            'form.name' => ['required', 'string', 'max:255', Rule::unique('atk_items', 'name')->ignore($this->editingId)],
            'form.barcode' => ['nullable', 'string', 'max:100', Rule::unique('atk_items', 'barcode')->ignore($this->editingId)],
            'form.category' => ['nullable', 'string', 'max:100'],
            'form.unit' => ['required', 'string', 'max:20'],
            'form.stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'form.min_stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'form.price' => ['required', 'bail', 'safe_numeric', 'numeric', 'min:0', 'max:9999999999999'],
            'form.notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $data = $validated['form'];
        $data['barcode'] = strtoupper(trim((string) ($data['barcode'] ?? '')));
        $data['category'] = $data['category'] ?: null;
        $data['notes'] = $data['notes'] ?: null;
        $data['users_id'] = auth()->id();

        if ($isEditing) {
            $item = AtkItem::query()->findOrFail($this->editingId);
            unset($data['stock']);

            if ($data['barcode'] === '') {
                $data['barcode'] = $item->barcode ?: AtkItem::generateBarcode();
            }

            $item->update($data);
        } else {
            if ($data['barcode'] === '') {
                $data['barcode'] = AtkItem::generateBarcode();
            }

            $initialStock = (int) $data['stock'];
            $data['stock'] = $initialStock;
            $item = AtkItem::query()->create($data);

            if ($initialStock > 0) {
                AtkStockMovement::query()->create([
                    'atk_item_id' => $item->id,
                    'type' => 'in',
                    'quantity' => $initialStock,
                    'movement_date' => Wib::now()->toDateString(),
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
        abort_unless(auth()->user()?->can('delete_atk'), 403);

        $item = AtkItem::query()->findOrFail($id);

        $item->movements()
            ->whereNotNull('photo')
            ->pluck('photo')
            ->each(fn (string $photo) => Storage::disk('local')->delete($photo));

        $item->delete();

        if (($this->usageForm['atk_item_id'] ?? null) === $id) {
            $this->cancelUsage();
        }

        $this->flashType = 'success';
        $this->flashMessage = 'Barang ATK dan riwayat stoknya berhasil dihapus.';
    }

    public function openUsage(?string $id = null): void
    {
        $this->resetValidation();
        $this->flashMessage = '';

        if ($id !== null) {
            $this->usageForm['atk_item_id'] = $id;
        }

        $this->usageOpen = true;
        $this->dispatch('atk-usage-opened');
    }

    public function cancelUsage(): void
    {
        $this->resetValidation();
        $this->resetUsageForm();
        $this->usageOpen = false;
    }

    public function saveUsage(): void
    {
        abort_unless(auth()->user()?->can('create_atk'), 403);

        $validated = $this->validate([
            'usageForm.atk_item_id' => ['required', 'uuid', Rule::exists('atk_items', 'id')],
            'usageForm.quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'usageForm.recipient_name' => ['required', 'string', 'max:255'],
            'usageForm.movement_date' => ['required', 'date', 'before_or_equal:'.Wib::now()->toDateString()],
            'usageForm.notes' => ['nullable', 'string', 'max:1000'],
            'usagePhoto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $storedPhoto = ImageUpload::store($this->usagePhoto, 'atk-usage-photos', 'local', 1800);

        if (! is_string($storedPhoto) || $storedPhoto === '') {
            $this->addError('usagePhoto', 'Foto verifikasi gagal disimpan. Silakan coba lagi.');

            return;
        }

        try {
            $movement = RecordAtkStockMovementAction::run(
                itemId: $validated['usageForm']['atk_item_id'],
                type: 'out',
                quantity: (int) $validated['usageForm']['quantity'],
                movementDate: $validated['usageForm']['movement_date'],
                recipientName: $validated['usageForm']['recipient_name'],
                notes: $validated['usageForm']['notes'] ?: null,
                photo: $storedPhoto,
                userId: auth()->id(),
            );
        } catch (ValidationException $exception) {
            Storage::disk('local')->delete($storedPhoto);

            foreach ($exception->errors() as $messages) {
                $this->addError('usageForm.quantity', $messages[0]);
            }

            return;
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($storedPhoto);

            throw $exception;
        }

        $name = $movement->item?->name ?? 'Barang ATK';

        $this->flashType = 'success';
        $this->flashMessage = 'Pengambilan '.$name.' berhasil dicatat.';
        $this->cancelUsage();
    }

    public function resetFilters(): void
    {
        $this->reset(['q', 'category', 'low']);
        $this->resetPage();
    }

    public function render()
    {
        abort_unless(auth()->user()?->can('view_any_atk'), 403);

        $lowStockThreshold = (int) app(GeneralSettings::class)->atk_low_stock_threshold;

        $query = AtkItem::query()
            ->when($this->q !== '', function ($query) {
                $term = '%'.$this->q.'%';
                $query->where(fn ($query) => $query
                    ->where('name', 'like', $term)
                    ->orWhere('category', 'like', $term)
                    ->orWhere('notes', 'like', $term));
            })
            ->when($this->category !== '', fn ($query) => $query->where('category', $this->category))
            ->when($this->low === '1', fn ($query) => $query->lowStock($lowStockThreshold));

        $sort = in_array($this->sort, ['name', 'category', 'stock', 'price'], true) ? $this->sort : 'name';
        $direction = in_array($this->direction, ['asc', 'desc'], true) ? $this->direction : 'asc';

        $items = $query->orderBy($sort, $direction)->paginate(10);

        $this->pageIds = $items->getCollection()->map(fn ($item): string => (string) $item->id)->all();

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

        $itemOptions = AtkItem::query()
            ->orderBy('name')
            ->get(['id', 'name', 'unit', 'stock', 'min_stock']);

        $selectedUsageItem = $itemOptions->firstWhere('id', $this->usageForm['atk_item_id'] ?? null);

        $stats = [
            'items' => AtkItem::query()->count(),
            'low' => AtkItem::query()->lowStock($lowStockThreshold)->count(),
            'value' => (float) AtkItem::query()->selectRaw('COALESCE(SUM(stock * price), 0) as total')->value('total'),
        ];

        return view('livewire.operations.atk-items-index', [
            'items' => $items,
            'categories' => $categories,
            'stats' => $stats,
            'editingMovements' => $editingMovements,
            'itemOptions' => $itemOptions,
            'selectedUsageItem' => $selectedUsageItem,
            'lowStockThreshold' => $lowStockThreshold,
        ]);
    }

    private function resetItemForm(): void
    {
        $this->editingId = null;
        $this->form = [
            'name' => '',
            'barcode' => '',
            'category' => '',
            'unit' => 'pcs',
            'stock' => 0,
            'min_stock' => 0,
            'price' => 0,
            'notes' => '',
        ];
    }

    private function resetUsageForm(): void
    {
        $this->usageForm = [
            'atk_item_id' => '',
            'quantity' => 1,
            'recipient_name' => '',
            'movement_date' => Wib::now()->toDateString(),
            'notes' => '',
        ];
        $this->usagePhoto = null;
    }
}
