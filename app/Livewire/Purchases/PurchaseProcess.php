<?php

namespace App\Livewire\Purchases;

use App\Actions\ProcessPurchaseAction;
use App\Data\ProcessPurchaseData;
use App\Data\PurchaseItemData;
use App\Data\PurchaseTaxData;
use App\Data\PurchaseUnitData;
use App\Models\AssetRequests;
use App\Models\MasterAssetsCondition;
use App\Models\MasterAssetsStatus;
use App\Support\ImageUpload;
use App\Support\MasterOptions;
use App\Support\Wib;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Throwable;

#[Layout('layouts.app')]
#[Title('Proses Pembelian')]
class PurchaseProcess extends Component
{
    use WithFileUploads;

    #[Locked]
    public AssetRequests $assetRequest;

    /** @var array<string, mixed> */
    public array $form = [];

    /** @var array<string, array<string, mixed>> */
    public array $items = [];

    public function mount(AssetRequests $request): void
    {
        abort_unless(auth()->user()?->can('create_asset::purchase'), 403);
        abort_unless(auth()->user() !== null && $request->isVisibleTo(auth()->user()), 403);

        $this->assetRequest = $request->refresh()->load([
            'items.category',
            'items.location',
            'items.subLocation',
            'items.purchases',
        ]);

        if (! in_array($this->assetRequest->purchase_status, ['pending', 'in_progress'], true)) {
            session()->flash('error', 'Permintaan ini tidak dapat diproses karena sudah selesai atau dibatalkan.');

            $this->redirectRoute('app.purchases.index', navigate: true);

            return;
        }

        if (! $this->assetRequest->status_request) {
            session()->flash('error', 'Permintaan belum disetujui lengkap. Lengkapi persetujuan terlebih dahulu.');

            $this->redirectRoute('app.purchases.index', navigate: true);

            return;
        }

        $conditions = MasterAssetsCondition::query()
            ->whereIn('name', ['Baru', 'Baik'])
            ->pluck('id', 'name');

        $defaultCondition = $conditions['Baru'] ?? $conditions['Baik'] ?? null;

        $defaultStatus = MasterAssetsStatus::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->value('id');

        $this->form = [
            'purchase_date' => Wib::now()->toDateString(),
            'funding_source' => 'RKA '.now()->year,
            'condition_id' => $defaultCondition ?? '',
            'status_id' => $defaultStatus ?? '',
            'book_value_expiry' => now()->addYears(5)->toDateString(),
            'purchase_location' => '',
            'vendor' => '',
            'purchase_notes' => '',
        ];

        foreach ($this->assetRequest->items as $item) {
            $remaining = $item->remaining_quantity;

            if ($remaining <= 0) {
                continue;
            }

            $units = [];

            for ($index = 0; $index < $remaining; $index++) {
                $units[] = [
                    'brand' => '',
                    'price' => '',
                    'book_value' => '',
                    'photo' => null,
                ];
            }

            $this->items[$item->id] = [
                'units' => $units,
                'has_taxes' => false,
                'taxes' => [],
            ];
        }
    }

    public function toggleTaxes(string $itemId, bool $enabled): void
    {
        if (! isset($this->items[$itemId])) {
            return;
        }

        $this->items[$itemId]['has_taxes'] = $enabled;

        if ($enabled && $this->items[$itemId]['taxes'] === []) {
            $this->addTax($itemId);
        }
    }

    public function addTax(string $itemId): void
    {
        if (! isset($this->items[$itemId])) {
            return;
        }

        $this->items[$itemId]['taxes'][] = [
            'tax_type_id' => '',
            'tax_amount' => '',
            'due_date' => now()->addYear()->toDateString(),
            'notes' => '',
        ];
    }

    public function removeTax(string $itemId, int $index): void
    {
        unset($this->items[$itemId]['taxes'][$index]);
        $this->items[$itemId]['taxes'] = array_values($this->items[$itemId]['taxes']);
    }

    public function save()
    {
        abort_unless(auth()->user()?->can('create_asset::purchase'), 403);

        $rules = [
            'form.purchase_date' => ['required', 'date', 'before_or_equal:'.Wib::now()->toDateString()],
            'form.funding_source' => ['required', 'string', 'max:255'],
            'form.condition_id' => ['required', 'uuid', 'exists:master_assets_condition,id'],
            'form.status_id' => ['required', 'uuid', 'exists:master_assets_status,id'],
            'form.book_value_expiry' => ['required', 'date', 'after_or_equal:form.purchase_date'],
            'form.purchase_location' => ['nullable', 'string', 'max:255'],
            'form.vendor' => ['nullable', 'string', 'max:255'],
            'form.purchase_notes' => ['nullable', 'string', 'max:2000'],
            'items.*.units.*.brand' => ['required', 'string', 'max:255'],
            'items.*.units.*.price' => ['required', 'bail', 'safe_numeric', 'numeric', 'min:0.01'],
            'items.*.units.*.book_value' => ['nullable', 'bail', 'safe_numeric', 'numeric', 'min:0'],
            'items.*.units.*.photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];

        foreach ($this->items as $itemId => $item) {
            if (! $item['has_taxes']) {
                continue;
            }

            if ($item['taxes'] === []) {
                $this->addError('items.'.$itemId.'.taxes', 'Tambahkan minimal satu data pajak atau matikan opsi pajak.');

                continue;
            }

            $rules['items.'.$itemId.'.taxes.*.tax_type_id'] = ['required', 'integer', 'exists:master_tax_types,id'];
            $rules['items.'.$itemId.'.taxes.*.tax_amount'] = ['required', 'bail', 'safe_numeric', 'numeric', 'min:0.01'];
            $rules['items.'.$itemId.'.taxes.*.due_date'] = ['required', 'date'];
            $rules['items.'.$itemId.'.taxes.*.notes'] = ['nullable', 'string', 'max:1000'];
        }

        $this->validate($rules);

        $this->assetRequest->refresh();

        abort_unless(auth()->user() !== null && $this->assetRequest->isVisibleTo(auth()->user()), 403);

        if ($this->assetRequest->purchase_status !== 'pending' && $this->assetRequest->purchase_status !== 'in_progress') {
            $this->addError('purchase', 'Permintaan ini tidak dapat diproses karena sudah selesai atau dibatalkan.');

            return;
        }

        if (! $this->assetRequest->status_request) {
            $this->addError('purchase', 'Permintaan belum disetujui lengkap.');

            return;
        }

        $purchaseItems = [];
        $newPhotoPaths = [];

        foreach ($this->items as $itemId => $item) {
            $units = [];

            foreach ($item['units'] as $unit) {
                $photo = $unit['photo'] ?? null;
                $storedPhoto = null;

                if ($photo) {
                    $storedPhoto = ImageUpload::store($photo, 'asset-photos', 'local');

                    if (! is_string($storedPhoto) || $storedPhoto === '') {
                        foreach ($newPhotoPaths as $path) {
                            Storage::disk('local')->delete($path);
                        }

                        $this->addError('purchase', 'Foto aset gagal disimpan. Silakan coba lagi.');

                        return;
                    }

                    $newPhotoPaths[] = $storedPhoto;
                }

                $units[] = new PurchaseUnitData(
                    brand: $unit['brand'] ?: null,
                    price: (float) $unit['price'],
                    bookValue: (float) ($unit['book_value'] ?: $unit['price']),
                    img: $storedPhoto,
                );
            }

            $taxes = [];

            if ($item['has_taxes']) {
                foreach ($item['taxes'] as $tax) {
                    $taxes[] = new PurchaseTaxData(
                        taxTypeId: (int) $tax['tax_type_id'],
                        taxAmount: (float) $tax['tax_amount'],
                        dueDate: (string) $tax['due_date'],
                        notes: $tax['notes'] ?: null,
                    );
                }
            }

            $purchaseItems[] = new PurchaseItemData(
                itemId: (string) $itemId,
                units: $units,
                hasTaxes: (bool) $item['has_taxes'],
                taxes: $taxes,
            );
        }

        try {
            $request = ProcessPurchaseAction::run(new ProcessPurchaseData(
                requestId: $this->assetRequest->id,
                purchaseDate: (string) $this->form['purchase_date'],
                conditionId: (string) $this->form['condition_id'],
                statusId: (string) $this->form['status_id'],
                fundingSource: (string) $this->form['funding_source'],
                bookValueExpiry: $this->form['book_value_expiry'] ?: null,
                purchaseLocation: $this->form['purchase_location'] ?: null,
                vendor: $this->form['vendor'] ?: null,
                purchaseNotes: $this->form['purchase_notes'] ?: null,
                userId: auth()->id(),
                items: $purchaseItems,
            ));
        } catch (ValidationException $exception) {
            foreach ($newPhotoPaths as $path) {
                Storage::disk('local')->delete($path);
            }

            foreach ($exception->errors() as $field => $messages) {
                $this->addError($field, $messages[0]);
            }

            return;
        } catch (Throwable $exception) {
            foreach ($newPhotoPaths as $path) {
                Storage::disk('local')->delete($path);
            }

            throw $exception;
        }

        session()->flash('status', 'Pembelian berhasil diproses. Aset baru sudah masuk Data Aset.');

        return $request->purchase_status === 'purchased'
            ? $this->redirectRoute('app.assets.index', navigate: true)
            : $this->redirectRoute('app.purchases.index', navigate: true);
    }

    public function render()
    {
        $taxTypes = MasterOptions::taxTypes()->groupBy('asset_category_id');

        return view('livewire.purchases.purchase-process', [
            'conditions' => MasterOptions::conditions(),
            'statuses' => MasterOptions::statuses(),
            'taxTypes' => $taxTypes,
        ]);
    }
}
