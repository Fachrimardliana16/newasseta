<?php

namespace App\Livewire\Operations;

use App\Actions\DeleteAtkStockMovementAction;
use App\Actions\RecordAtkStockMovementAction;
use App\Models\AtkItem;
use App\Models\AtkStockLot;
use App\Models\AtkStockMovement;
use App\Models\Employee;
use App\Settings\GeneralSettings;
use App\Support\ImageUpload;
use App\Support\Wib;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Throwable;

#[Layout('layouts.app')]
#[Title('Stok & Pengambilan ATK')]
class AtkRestockIndex extends Component
{
    use WithFileUploads;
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

    #[Url(as: 'stock_report')]
    public bool $stockReportOpen = false;

    #[Url]
    public string $stockReportQ = '';

    #[Url]
    public string $stockReportCategory = '';

    #[Url]
    public string $stockReportStatus = '';

    #[Url(as: 'in_report')]
    public bool $inReportOpen = false;

    #[Url]
    public string $inReportFrom = '';

    #[Url]
    public string $inReportTo = '';

    #[Url]
    public string $inReportQ = '';

    /** @var array<string, mixed> */
    public array $form = [];

    public string $flashMessage = '';

    public string $flashType = 'success';

    /** @var array<int, string> */
    public array $selectedHistory = [];

    public bool $selectHistoryPage = false;

    /** @var array<int, string> */
    public array $historyPageIds = [];

    /** @var array<int, string> */
    public array $selectedUsage = [];

    public bool $selectUsagePage = false;

    /** @var array<int, string> */
    public array $usagePageIds = [];

    public bool $usageOpen = false;

    public string $scanCode = '';

    public string $manualItemId = '';

    /** @var array<int, array{id: string, name: string, barcode: ?string, unit: string, stock: int, min_stock: int, quantity: int}> */
    public array $usageCart = [];

    /** @var array<string, mixed> */
    public array $usageForm = [];

    public $usagePhoto = null;

    public string $usageMessage = '';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('view_any_atk'), 403);

        $this->resetForm();
        $this->resetUsageForm();

        if ($this->reportOpen) {
            $this->initializeReportDates();
        }

        if ($this->inReportOpen) {
            $this->initializeInReportDates();
        }
    }

    public function updated(string $property, $value = null): void
    {
        if ($property === 'q') {
            $this->clearHistorySelection();
            $this->resetPage('historyPage');
        }

        if (in_array($property, ['reportFrom', 'reportTo', 'reportQ'], true)) {
            $this->resetPage('reportPage');
        }

        if (in_array($property, ['stockReportQ', 'stockReportCategory', 'stockReportStatus'], true)) {
            $this->resetPage('stockReportPage');
        }

        if (in_array($property, ['inReportFrom', 'inReportTo', 'inReportQ'], true)) {
            $this->resetPage('inReportPage');
        }

        if ($property === 'usageForm.employee_id') {
            $this->syncEmployeeSelection();
        }
    }

    public function updatedSelectHistoryPage($value = null): void
    {
        $checked = $value === null ? (bool) $this->selectHistoryPage : (bool) $value;
        $this->selectHistoryPage = $checked;
        $this->selectedHistory = $checked ? array_values(array_map('strval', $this->historyPageIds)) : [];
    }

    public function updatedSelectedHistory($value = null): void
    {
        $selected = array_map('strval', is_array($this->selectedHistory) ? $this->selectedHistory : []);
        $pageIds = array_map('strval', $this->historyPageIds);

        $this->selectHistoryPage = $pageIds !== [] && array_diff($pageIds, $selected) === [];
    }

    public function updatedSelectUsagePage($value = null): void
    {
        $checked = $value === null ? (bool) $this->selectUsagePage : (bool) $value;
        $this->selectUsagePage = $checked;
        $this->selectedUsage = $checked ? array_values(array_map('strval', $this->usagePageIds)) : [];
    }

    public function updatedSelectedUsage($value = null): void
    {
        $selected = array_map('strval', is_array($this->selectedUsage) ? $this->selectedUsage : []);
        $pageIds = array_map('strval', $this->usagePageIds);

        $this->selectUsagePage = $pageIds !== [] && array_diff($pageIds, $selected) === [];
    }

    public function updatedHistoryPage($page = null, $pageName = null): void
    {
        $this->clearHistorySelection();
    }

    public function updatedUsagePage($page = null, $pageName = null): void
    {
        $this->clearUsageSelection();
    }

    public function clearHistorySelection(): void
    {
        $this->selectedHistory = [];
        $this->selectHistoryPage = false;
    }

    public function clearUsageSelection(): void
    {
        $this->selectedUsage = [];
        $this->selectUsagePage = false;
    }

    public function bulkDeleteHistory(): void
    {
        $this->bulkDeleteMovements('in', $this->selectedHistory);
    }

    public function bulkDeleteUsage(): void
    {
        $this->bulkDeleteMovements('out', $this->selectedUsage);
    }

    /**
     * @param  array<int, string>  $ids
     */
    private function bulkDeleteMovements(string $type, array $ids): void
    {
        abort_unless(auth()->user()?->can('delete_atk'), 403);

        $ids = array_values(array_unique(array_filter(
            array_map('strval', $ids),
            fn (string $id): bool => $id !== '',
        )));

        if ($ids === []) {
            return;
        }

        $movements = AtkStockMovement::query()
            ->with('item')
            ->whereIn('id', $ids)
            ->where('type', $type)
            ->orderBy('movement_date')
            ->orderBy('created_at')
            ->get();

        if ($movements->isEmpty()) {
            $type === 'out' ? $this->clearUsageSelection() : $this->clearHistorySelection();

            return;
        }

        $photos = $movements->pluck('photo')->filter()->values();

        try {
            DB::transaction(function () use ($movements): void {
                foreach ($movements as $movement) {
                    DeleteAtkStockMovementAction::run($movement);
                }
            });
        } catch (ValidationException $exception) {
            $this->flashType = 'error';
            $this->flashMessage = collect($exception->errors())->flatten()->first() ?? 'Riwayat stok gagal dihapus.';

            return;
        }

        foreach ($photos as $photo) {
            Storage::disk('local')->delete($photo);
        }

        $count = $movements->count();
        $quantityLabel = number_format((int) $movements->sum('quantity'), 0, ',', '.');

        $this->flashType = 'success';

        if ($type === 'out') {
            $this->clearUsageSelection();
            $this->flashMessage = 'Riwayat pengambilan '.$count.' transaksi ('.$quantityLabel.' unit) dihapus. Stok sudah dikembalikan.';
        } else {
            $this->clearHistorySelection();
            $this->flashMessage = 'Riwayat stok masuk '.$count.' transaksi ('.$quantityLabel.' unit) dihapus. Stok sudah dikurangi.';
        }

        $this->resetPage('historyPage');
        $this->resetPage('usagePage');
        $this->resetPage('reportPage');
        $this->resetPage('inReportPage');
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

    public function openStockReport(): void
    {
        $this->stockReportOpen = true;
        $this->resetValidation();
        $this->dispatch('atk-stock-report-opened');
    }

    public function closeStockReport(): void
    {
        $this->stockReportOpen = false;
    }

    public function resetStockReportFilters(): void
    {
        $this->stockReportQ = '';
        $this->stockReportCategory = '';
        $this->stockReportStatus = '';
        $this->resetPage('stockReportPage');
    }

    public function openInReport(): void
    {
        $this->initializeInReportDates();
        $this->inReportOpen = true;
        $this->resetValidation();
        $this->dispatch('atk-in-report-opened');
    }

    public function closeInReport(): void
    {
        $this->inReportOpen = false;
    }

    public function resetInReportFilters(): void
    {
        $this->initializeInReportDates();
        $this->inReportQ = '';
        $this->resetPage('inReportPage');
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

    private function initializeInReportDates(): void
    {
        if ($this->inReportFrom === '') {
            $this->inReportFrom = now()->startOfMonth()->toDateString();
        }

        if ($this->inReportTo === '') {
            $this->inReportTo = Wib::now()->toDateString();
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

        $itemBefore = AtkItem::query()->find($validated['form']['atk_item_id']);
        $previousStock = (int) ($itemBefore?->stock ?? 0);
        $unit = $itemBefore?->unit ?? 'unit';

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

        if ($previousStock > 0) {
            $this->flashType = 'warning';
            $this->flashMessage = 'Stok '.$name.' berhasil ditambah, tetapi stok lama masih tersisa '
                .number_format($previousStock, 0, ',', '.').' '.$unit
                .'. Utamakan mengambil stok lama dulu (FIFO) untuk clearing stok.';
        } else {
            $this->flashType = 'success';
            $this->flashMessage = 'Stok '.$name.' berhasil dicatat.';
        }

        $this->resetForm();
    }

    public function deleteMovement(string $id): void
    {
        abort_unless(auth()->user()?->can('delete_atk'), 403);

        $movement = AtkStockMovement::query()->with('item')->findOrFail($id);
        $item = $movement->item;
        $type = $movement->type;
        $quantity = (int) $movement->quantity;
        $photo = $movement->photo;

        try {
            DeleteAtkStockMovementAction::run($movement);
        } catch (ValidationException $exception) {
            $this->flashType = 'error';
            $this->flashMessage = collect($exception->errors())->flatten()->first() ?? 'Riwayat stok gagal dihapus.';

            return;
        }

        if ($photo) {
            Storage::disk('local')->delete($photo);
        }

        $name = $item?->name ?? 'Barang ATK';
        $unit = $item?->unit ?? 'unit';
        $quantityLabel = number_format($quantity, 0, ',', '.').' '.$unit;
        $remaining = (int) AtkItem::withTrashed()->whereKey($movement->atk_item_id)->value('stock');

        $this->flashType = 'success';
        $this->flashMessage = $type === 'out'
            ? 'Riwayat pengambilan '.$name.' ('.$quantityLabel.') dihapus. Stok dikembalikan, sisa stok '.number_format($remaining, 0, ',', '.').' '.$unit.'.'
            : 'Riwayat stok masuk '.$name.' ('.$quantityLabel.') dihapus. Stok dikurangi, sisa stok '.number_format($remaining, 0, ',', '.').' '.$unit.'.';

        if ($type === 'out') {
            $this->clearUsageSelection();
        } else {
            $this->clearHistorySelection();
        }

        $this->resetPage('historyPage');
        $this->resetPage('usagePage');
        $this->resetPage('reportPage');
        $this->resetPage('inReportPage');
    }

    public function openUsage(): void
    {
        $this->resetValidation();
        $this->flashMessage = '';
        $this->resetUsageForm();
        $this->usageOpen = true;
        $this->dispatch('atk-pos-opened');
    }

    public function closeUsage(): void
    {
        $this->usageOpen = false;
        $this->resetValidation();
        $this->resetUsageForm();
        $this->dispatch('atk-pos-closed');
    }

    public function addScan(): void
    {
        $this->resetValidation('scanCode');
        $this->usageMessage = '';
        $code = trim($this->scanCode);

        if ($code === '') {
            return;
        }

        $item = AtkItem::query()
            ->where('barcode', $code)
            ->orWhere('barcode', strtoupper($code))
            ->first();

        if ($item === null) {
            $this->addError('scanCode', 'Barcode "'.$code.'" tidak ditemukan.');

            return;
        }

        $this->scanCode = '';
        $this->pushItemToCart($item);
    }

    public function addManualItem(): void
    {
        $this->resetValidation('scanCode');
        $this->usageMessage = '';

        if ($this->manualItemId === '') {
            return;
        }

        $item = AtkItem::query()->find($this->manualItemId);
        $this->manualItemId = '';

        if ($item === null) {
            $this->addError('scanCode', 'Barang tidak ditemukan.');

            return;
        }

        $this->pushItemToCart($item);
    }

    public function changeCartQuantity(int $index, int $delta): void
    {
        if (! isset($this->usageCart[$index])) {
            return;
        }

        $quantity = (int) $this->usageCart[$index]['quantity'] + $delta;

        if ($quantity <= 0) {
            unset($this->usageCart[$index]);
            $this->usageCart = array_values($this->usageCart);

            return;
        }

        $this->usageCart[$index]['quantity'] = min($quantity, max(1, (int) $this->usageCart[$index]['stock']));
    }

    public function removeCartItem(int $index): void
    {
        unset($this->usageCart[$index]);
        $this->usageCart = array_values($this->usageCart);
    }

    public function saveUsage(): void
    {
        abort_unless(auth()->user()?->can('create_atk'), 403);

        $this->usageForm['purpose'] = trim((string) ($this->usageForm['purpose'] ?? ''));

        $validated = $this->validate([
            'usageForm.employee_id' => ['required', 'uuid', Rule::exists('employees', 'id')->whereNull('deleted_at')],
            'usageForm.movement_date' => ['required', 'date', 'before_or_equal:'.Wib::now()->toDateString()],
            'usageForm.purpose' => ['required', 'string', 'max:1000'],
            'usagePhoto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'usageForm.employee_id.required' => 'Pilih pegawai yang mengambil ATK.',
            'usageForm.purpose.required' => 'Keperluan pengambilan wajib diisi.',
            'usagePhoto.required' => 'Foto bukti pengambilan wajib diunggah.',
        ]);

        if (count($this->usageCart) === 0) {
            $this->addError('scanCode', 'Tambahkan minimal satu barang dengan scan barcode.');

            return;
        }

        $employee = Employee::query()->with(['department', 'subDepartment'])->find($validated['usageForm']['employee_id']);

        if ($employee === null) {
            $this->addError('usageForm.employee_id', 'Pegawai tidak ditemukan.');

            return;
        }

        $department = collect([$employee->department?->name, $employee->subDepartment?->name])
            ->filter()
            ->implode(' / ');

        $items = AtkItem::query()
            ->whereIn('id', array_column($this->usageCart, 'id'))
            ->get()
            ->keyBy('id');

        $lines = [];

        foreach ($this->usageCart as $line) {
            $item = $items->get($line['id']);

            if ($item === null) {
                $this->addError('scanCode', 'Ada barang yang sudah tidak tersedia.');

                return;
            }

            $quantity = (int) $line['quantity'];

            if ($quantity < 1 || $quantity > (int) $item->stock) {
                $this->addError('scanCode', 'Stok '.$item->name.' tidak cukup (sisa '.$item->stock.' '.$item->unit.').');

                return;
            }

            $lines[] = ['item' => $item, 'quantity' => $quantity];
        }

        try {
            $storedPhoto = ImageUpload::store($this->usagePhoto, 'atk-usage-photos', 'local', 1800);
        } catch (Throwable $exception) {
            report($exception);
            $this->addError('usagePhoto', 'Foto gagal diproses. Gunakan JPG, PNG, atau WebP.');

            return;
        }

        if (! is_string($storedPhoto) || $storedPhoto === '') {
            $this->addError('usagePhoto', 'Foto bukti gagal disimpan. Silakan coba lagi.');

            return;
        }

        try {
            DB::transaction(function () use ($lines, $employee, $department, $validated, $storedPhoto): void {
                foreach ($lines as $line) {
                    RecordAtkStockMovementAction::run(
                        itemId: $line['item']->id,
                        type: 'out',
                        quantity: $line['quantity'],
                        movementDate: $validated['usageForm']['movement_date'],
                        recipientName: $employee->name,
                        employeeId: $employee->id,
                        departmentName: $department ?: null,
                        purpose: $validated['usageForm']['purpose'],
                        photo: $storedPhoto,
                        userId: auth()->id(),
                    );
                }
            });
        } catch (ValidationException $exception) {
            Storage::disk('local')->delete($storedPhoto);
            $this->addError('scanCode', collect($exception->errors())->flatten()->first() ?? 'Stok tidak cukup.');

            return;
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($storedPhoto);
            report($exception);
            $this->addError('scanCode', 'Pengambilan gagal disimpan. Silakan coba lagi.');

            return;
        }

        $count = count($lines);
        $this->usageOpen = false;
        $this->resetUsageForm();
        $this->resetPage('usagePage');
        $this->dispatch('atk-pos-closed');

        $this->flashType = 'success';
        $this->flashMessage = 'Pengambilan '.$count.' item ATK berhasil dicatat.';
    }

    private function pushItemToCart(AtkItem $item): void
    {
        $this->resetValidation('scanCode');

        foreach ($this->usageCart as $index => $line) {
            if ($line['id'] === $item->id) {
                if ((int) $line['quantity'] + 1 > (int) $item->stock) {
                    $this->addError('scanCode', 'Stok '.$item->name.' tidak cukup (sisa '.$item->stock.' '.$item->unit.').');

                    return;
                }

                $this->usageCart[$index]['quantity'] = (int) $line['quantity'] + 1;
                $this->usageMessage = $item->name.' ditambahkan ke daftar.';

                return;
            }
        }

        if ((int) $item->stock < 1) {
            $this->addError('scanCode', 'Stok habis: '.$item->name.' tidak dapat diambil.');

            return;
        }

        $this->usageCart[] = [
            'id' => $item->id,
            'name' => $item->name,
            'barcode' => $item->barcode,
            'unit' => $item->unit,
            'stock' => (int) $item->stock,
            'min_stock' => (int) $item->min_stock,
            'quantity' => 1,
        ];

        $this->usageMessage = $item->name.' ditambahkan ke daftar.';
        $this->dispatch('atk-pos-scanned');
    }

    private function syncEmployeeSelection(): void
    {
        $employeeId = (string) ($this->usageForm['employee_id'] ?? '');

        if ($employeeId === '') {
            $this->usageForm['recipient_name'] = '';
            $this->usageForm['department_name'] = '';

            return;
        }

        $employee = Employee::query()->with(['department', 'subDepartment'])->find($employeeId);

        if ($employee === null) {
            return;
        }

        $this->usageForm['recipient_name'] = $employee->name;
        $this->usageForm['department_name'] = collect([$employee->department?->name, $employee->subDepartment?->name])
            ->filter()
            ->implode(' / ');
    }

    private function resetUsageForm(): void
    {
        $this->scanCode = '';
        $this->manualItemId = '';
        $this->usageCart = [];
        $this->usagePhoto = null;
        $this->usageMessage = '';
        $this->usageForm = [
            'employee_id' => '',
            'recipient_name' => '',
            'department_name' => '',
            'movement_date' => Wib::now()->toDateString(),
            'purpose' => '',
        ];
        $this->resetValidation();
    }

    public function resetFilters(): void
    {
        $this->reset('q');
        $this->resetPage('historyPage');
    }

    private function stockReportQuery(int $threshold): Builder
    {
        return AtkItem::query()
            ->when($this->stockReportQ !== '', function (Builder $query): void {
                $term = '%'.$this->stockReportQ.'%';
                $query->where(fn (Builder $query) => $query
                    ->where('name', 'like', $term)
                    ->orWhere('barcode', 'like', $term)
                    ->orWhere('category', 'like', $term)
                    ->orWhere('notes', 'like', $term));
            })
            ->when($this->stockReportCategory !== '', fn (Builder $query) => $query->where('category', $this->stockReportCategory))
            ->when($this->stockReportStatus === 'out', fn (Builder $query) => $query->where('stock', '<=', 0))
            ->when($this->stockReportStatus === 'low', fn (Builder $query) => $query->where('stock', '>', 0)->lowStock($threshold))
            ->when($this->stockReportStatus === 'safe', fn (Builder $query) => $query
                ->where('stock', '>', 0)
                ->whereRaw('stock > case when min_stock > 0 then min_stock else ? end', [$threshold]));
    }

    private function inReportQuery(): Builder
    {
        return AtkStockMovement::query()
            ->where('type', 'in')
            ->when($this->inReportFrom !== '', fn (Builder $query) => $query->whereDate('movement_date', '>=', $this->inReportFrom))
            ->when($this->inReportTo !== '', fn (Builder $query) => $query->whereDate('movement_date', '<=', $this->inReportTo))
            ->when($this->inReportQ !== '', function (Builder $query): void {
                $term = '%'.$this->inReportQ.'%';
                $query->where(fn (Builder $query) => $query
                    ->where('notes', 'like', $term)
                    ->orWhereHas('item', fn (Builder $query) => $query
                        ->where('name', 'like', $term)
                        ->orWhere('barcode', 'like', $term)
                        ->orWhere('category', 'like', $term))
                    ->orWhereHas('user', fn (Builder $query) => $query->where(fn (Builder $query) => $query
                        ->where('firstname', 'like', $term)
                        ->orWhere('lastname', 'like', $term)
                        ->orWhere('username', 'like', $term))));
            });
    }

    public function render()
    {
        abort_unless(auth()->user()?->can('view_any_atk'), 403);

        $lowStockThreshold = (int) app(GeneralSettings::class)->atk_low_stock_threshold;

        $itemOptions = AtkItem::query()
            ->orderBy('name')
            ->get(['id', 'name', 'barcode', 'unit', 'stock', 'min_stock']);

        $selectedItem = $itemOptions->firstWhere('id', $this->form['atk_item_id'] ?? null);

        $history = AtkStockMovement::query()
            ->with(['item', 'user', 'lot'])
            ->where('type', 'in')
            ->when($this->q !== '', fn ($query) => $query->whereHas('item', fn ($query) => $query->where('name', 'like', '%'.$this->q.'%')))
            ->orderByDesc('movement_date')
            ->orderByDesc('created_at')
            ->paginate(10, ['*'], 'historyPage');

        $this->historyPageIds = $history->getCollection()
            ->map(fn (AtkStockMovement $movement): string => (string) $movement->id)
            ->all();

        $selectedItemLots = $selectedItem
            ? AtkStockLot::query()
                ->where('atk_item_id', $selectedItem->id)
                ->where('remaining', '>', 0)
                ->orderBy('received_date')
                ->orderBy('created_at')
                ->get()
            : collect();

        $usageLotInfo = [];

        if ($this->usageCart !== []) {
            $cartLots = AtkStockLot::query()
                ->whereIn('atk_item_id', array_column($this->usageCart, 'id'))
                ->where('remaining', '>', 0)
                ->orderBy('received_date')
                ->orderBy('created_at')
                ->orderBy('id')
                ->get()
                ->groupBy('atk_item_id');

            foreach ($cartLots as $cartItemId => $lots) {
                $oldest = $lots->first();

                $usageLotInfo[$cartItemId] = [
                    'count' => $lots->count(),
                    'oldest_date' => $oldest?->received_date?->format('d/m/Y') ?? '-',
                    'oldest_remaining' => (int) ($oldest?->remaining ?? 0),
                ];
            }
        }

        $latestUsage = AtkStockMovement::query()
            ->with(['item', 'user'])
            ->where('type', 'out')
            ->orderByDesc('movement_date')
            ->orderByDesc('created_at')
            ->paginate(5, ['*'], 'usagePage');

        $this->usagePageIds = $latestUsage->getCollection()
            ->map(fn (AtkStockMovement $movement): string => (string) $movement->id)
            ->all();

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
                        ->orWhere('department_name', 'like', $term)
                        ->orWhere('purpose', 'like', $term)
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

        $manualItemOptions = $itemOptions
            ->mapWithKeys(function (AtkItem $option) use ($lowStockThreshold): array {
                $stock = (int) $option->stock;
                $out = $stock <= 0;
                $label = ($option->barcode ? '['.$option->barcode.'] ' : '')
                    .$option->name.' — '
                    .($out
                        ? 'STOK HABIS'
                        : number_format($stock, 0, ',', '.').' '.$option->unit.($option->isLowStock($lowStockThreshold) ? ' (menipis)' : ''));

                return [$option->id => $label];
            })
            ->all();

        $employeeOptions = Employee::query()
            ->with(['department', 'subDepartment'])
            ->orderBy('name')
            ->get()
            ->mapWithKeys(fn (Employee $employee): array => [
                $employee->id => trim($employee->name.($employee->department ? ' — '.$employee->department->name : '')),
            ])
            ->all();

        $stockReportCategories = AtkItem::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $stockReportItems = collect();
        $stockReportStats = [
            'items_total' => 0,
            'stock_total' => 0,
            'stock_value' => 0.0,
            'out_count' => 0,
            'low_count' => 0,
        ];

        if ($this->stockReportOpen) {
            $stockBase = $this->stockReportQuery($lowStockThreshold);
            $stockStatsRow = (clone $stockBase)
                ->selectRaw(
                    'count(*) as items_total,
                    coalesce(sum(stock), 0) as stock_total,
                    coalesce(sum(stock * price), 0) as stock_value,
                    sum(case when stock <= 0 then 1 else 0 end) as out_count,
                    sum(case when stock > 0 and stock <= case when min_stock > 0 then min_stock else ? end then 1 else 0 end) as low_count',
                    [$lowStockThreshold],
                )
                ->first();

            $stockReportStats = [
                'items_total' => (int) ($stockStatsRow?->items_total ?? 0),
                'stock_total' => (int) ($stockStatsRow?->stock_total ?? 0),
                'stock_value' => (float) ($stockStatsRow?->stock_value ?? 0),
                'out_count' => (int) ($stockStatsRow?->out_count ?? 0),
                'low_count' => (int) ($stockStatsRow?->low_count ?? 0),
            ];

            $stockReportItems = $stockBase
                ->orderBy('name')
                ->paginate(10, ['*'], 'stockReportPage');
        }

        $inReportMovements = collect();
        $inReportSummary = [
            'transactions' => 0,
            'units' => 0,
            'items' => 0,
            'active_lots' => 0,
        ];

        if ($this->inReportOpen) {
            $inBase = $this->inReportQuery();

            $inReportSummary = [
                'transactions' => (clone $inBase)->count(),
                'units' => (int) (clone $inBase)->sum('quantity'),
                'items' => (clone $inBase)->distinct()->count('atk_item_id'),
                'active_lots' => (clone $inBase)->whereHas('lot', fn (Builder $query) => $query->where('remaining', '>', 0))->count(),
            ];

            $inReportMovements = $inBase
                ->with(['item', 'user', 'lot'])
                ->orderByDesc('movement_date')
                ->orderByDesc('created_at')
                ->paginate(10, ['*'], 'inReportPage');
        }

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
            'employeeOptions' => $employeeOptions,
            'manualItemOptions' => $manualItemOptions,
            'selectedItemLots' => $selectedItemLots,
            'usageLotInfo' => $usageLotInfo,
            'latestUsage' => $latestUsage,
            'stockReportItems' => $stockReportItems,
            'stockReportStats' => $stockReportStats,
            'stockReportCategories' => $stockReportCategories,
            'inReportMovements' => $inReportMovements,
            'inReportSummary' => $inReportSummary,
        ]);
    }
}
