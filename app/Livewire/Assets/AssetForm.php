<?php

namespace App\Livewire\Assets;

use App\Actions\RecordAssetMutationAction;
use App\Data\RecordAssetMutationData;
use App\Models\Asset;
use App\Models\AssetCategoryField;
use App\Models\AssetDocument;
use App\Models\AssetMutation;
use App\Models\AssetTax;
use App\Models\Employee;
use App\Models\MasterTaxType;
use App\Rules\ValidBoundary;
use App\Services\AssetDocumentService;
use App\Support\AgendaAutoCreator;
use App\Support\GeoBoundary;
use App\Support\ImageUpload;
use App\Support\MasterOptions;
use App\Support\Wib;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Throwable;

#[Layout('layouts.app')]
#[Title('Form Aset')]
class AssetForm extends Component
{
    use WithFileUploads;

    #[Locked]
    public ?Asset $asset = null;

    /** @var array<string, mixed> */
    public array $form = [];

    public $photo = null;

    /** @var array<int, TemporaryUploadedFile> */
    public array $documentUploads = [];

    public bool $advancedPlacement = false;

    /** @var array<int, array<string, mixed>> */
    public array $taxes = [];

    public bool $mapPickerEnabled = false;

    /** @var array<int, array<string, mixed>> */
    public array $categoryFields = [];

    /** @var array<int, array{lat: float, lng: float}> */
    public array $boundaryPoints = [];

    public string $boundaryMode = 'point';

    public function mount(?Asset $asset = null): void
    {
        // Livewire may resolve an empty model for the optional parameter on the
        // create route. Only an existing row means this is an edit form.
        $this->asset = $asset?->exists ? $asset : null;
        $asset = $this->asset;

        $this->form = [
            'assets_number' => $asset?->assets_number ?? '',
            'name' => $asset?->name ?? '',
            'category_id' => $asset?->category_id ?? '',
            'status_id' => $asset?->status_id ?? '',
            'condition_id' => $asset?->condition_id ?? '',
            'purchase_date' => $asset?->purchase_date?->format('Y-m-d') ?? Wib::now()->toDateString(),
            'price' => $asset?->price ?? '',
            'funding_source' => $asset?->funding_source ?? '',
            'brand' => $asset?->brand ?? '',
            'book_value' => $asset?->book_value ?? '',
            'book_value_expiry' => $asset?->book_value_expiry?->format('Y-m-d') ?? now()->addYears(5)->toDateString(),
            'account_number' => $asset?->account_number ?? '',
            'accounting_transaction_date' => $asset?->accounting_transaction_date?->format('Y-m-d') ?? '',
            'accounting_proof' => $asset?->accounting_proof ?? '',
            'desc' => $asset?->desc ?? '',
            'latitude' => $asset?->latitude ?? '',
            'longitude' => $asset?->longitude ?? '',
            'map_address' => $asset?->map_address ?? '',
            'location_id' => '',
            'sub_location_id' => '',
            'employees_id' => '',
            'metadata' => is_array($asset?->metadata) ? $asset->metadata : [],
        ];
        $this->advancedPlacement = false;
        $this->mapPickerEnabled = $this->asset !== null
            && ($this->asset->getAttribute('latitude') !== null || $this->asset->getAttribute('longitude') !== null);
        $this->syncTaxes();
        $this->syncCategoryFields();
        $this->syncBoundary(loadExisting: true);
        $this->boundaryMode = count($this->boundaryPoints) >= 3 ? 'polygon' : 'point';

        if ($this->boundaryMode === 'polygon') {
            $this->mapPickerEnabled = true;
        }
    }

    public function updatedBoundaryMode(string $mode): void
    {
        $this->mapPickerEnabled = true;

        if ($mode === 'point') {
            $this->boundaryPoints = [];
        } else {
            $this->form['latitude'] = '';
            $this->form['longitude'] = '';
            $this->form['map_address'] = '';
        }

        $this->resetValidation(['boundaryPoints', 'form.latitude', 'form.longitude', 'form.map_address']);
    }

    public function updated(string $property): void
    {
        if ($property === 'form.category_id') {
            $this->syncTaxes();
            $this->syncCategoryFields();
            $this->syncBoundary();
        }

        if ($property === 'mapPickerEnabled' && ! $this->mapPickerEnabled) {
            $this->form['latitude'] = '';
            $this->form['longitude'] = '';
            $this->form['map_address'] = '';
            $this->boundaryPoints = [];
            $this->resetValidation([
                'form.latitude',
                'form.longitude',
                'form.map_address',
                'boundaryPoints',
            ]);

            return;
        }

        if ($property === 'advancedPlacement' && ! $this->advancedPlacement) {
            $this->form['location_id'] = '';
            $this->form['sub_location_id'] = '';
            $this->form['employees_id'] = '';
            $this->resetValidation([
                'form.location_id',
                'form.sub_location_id',
                'form.employees_id',
            ]);

            return;
        }

        if ($property === 'form.location_id') {
            $this->form['sub_location_id'] = '';
            $this->resetValidation('form.sub_location_id');
        }
    }

    public function save()
    {
        abort_unless(auth()->user()?->can($this->asset ? 'update_asset' : 'create_asset'), 403);

        $rules = [
            'form.assets_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('assets', 'assets_number')->ignore($this->asset?->id),
            ],
            'form.name' => ['required', 'string', 'max:255'],
            'form.category_id' => ['required', 'uuid', 'exists:master_assets_category,id'],
            'form.status_id' => ['required', 'uuid', 'exists:master_assets_status,id'],
            'form.condition_id' => ['required', 'uuid', 'exists:master_assets_condition,id'],
            'form.purchase_date' => ['required', 'date', 'before_or_equal:'.Wib::now()->toDateString()],
            'form.price' => ['required', 'bail', 'safe_numeric', 'numeric', 'min:0'],
            'form.funding_source' => ['required', 'string', 'max:255'],
            'form.brand' => ['required', 'string', 'max:255'],
            'form.book_value' => ['required', 'bail', 'safe_numeric', 'numeric', 'min:0'],
            'form.book_value_expiry' => ['required', 'date', 'after_or_equal:form.purchase_date'],
            'form.account_number' => ['nullable', 'string', 'max:255'],
            'form.accounting_transaction_date' => ['nullable', 'date'],
            'form.accounting_proof' => ['nullable', 'string', 'max:255'],
            'form.desc' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'documentUploads' => ['array', 'max:10'],
            'documentUploads.*' => ['file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ];

        if ($this->mapPickerEnabled) {
            $rules['form.latitude'] = ['nullable', 'bail', 'safe_numeric', 'numeric', 'between:-90,90', 'required_with:form.longitude'];
            $rules['form.longitude'] = ['nullable', 'bail', 'safe_numeric', 'numeric', 'between:-180,180', 'required_with:form.latitude'];
            $rules['form.map_address'] = ['nullable', 'string', 'max:255'];
        }

        foreach ($this->categoryFields as $field) {
            $path = 'form.metadata.'.$field['key'];
            $rules[$path] = [$field['is_required'] ? 'required' : 'nullable'];

            foreach ((array) match ($field['type']) {
                'number' => ['bail', 'safe_numeric', 'numeric'],
                'date' => 'date',
                'select' => Rule::in($field['options'] ?? []),
                default => 'string',
            } as $rule) {
                $rules[$path][] = $rule;
            }

            if ($field['type'] === 'text') {
                $rules[$path][] = 'max:2000';
            }
        }

        if ($this->mapPickerEnabled && $this->boundaryMode === 'polygon') {
            $rules['boundaryPoints'] = ['array', 'max:'.GeoBoundary::MAX_POINTS, new ValidBoundary];
        }

        foreach ($this->taxes as $index => $tax) {
            if (! ($tax['enabled'] ?? false)) {
                continue;
            }

            $rules['taxes.'.$index.'.tax_type_id'] = [
                'required',
                'integer',
                Rule::exists('master_tax_types', 'id')->where(
                    fn ($query) => $query
                        ->where('asset_category_id', $this->form['category_id'] ?? null)
                        ->where('is_active', true),
                ),
            ];
            $rules['taxes.'.$index.'.tax_amount'] = ['required', 'bail', 'safe_numeric', 'numeric', 'min:0.01'];
            $rules['taxes.'.$index.'.due_date'] = ['required', 'date'];
        }

        if ($this->advancedPlacement) {
            $rules['form.location_id'] = ['required', 'uuid', 'exists:master_assets_locations,id'];
            $rules['form.sub_location_id'] = [
                'nullable',
                'uuid',
                Rule::exists('master_assets_sub_locations', 'id')
                    ->where(fn ($query) => $query->where('location_id', $this->form['location_id'] ?? null)),
            ];
            $rules['form.employees_id'] = ['required', 'uuid', 'exists:employees,id'];
        }

        // Sub lokasi opsional: samakan nilai kosong menjadi null agar lolos validasi.
        if (($this->form['sub_location_id'] ?? '') === '') {
            $this->form['sub_location_id'] = null;
        }

        try {
            $validated = $this->validate($rules, [
                'form.location_id.required' => 'Lokasi wajib dipilih jika penempatan awal diaktifkan.',
                'form.sub_location_id.exists' => 'Sub lokasi tidak sesuai dengan lokasi yang dipilih.',
                'form.employees_id.required' => 'Penanggung jawab wajib dipilih jika penempatan awal diaktifkan.',
                'taxes.*.tax_amount.required' => 'Nilai pajak wajib diisi untuk pajak yang dicentang.',
                'taxes.*.due_date.required' => 'Jatuh tempo pajak wajib diisi untuk pajak yang dicentang.',
            ]);
        } catch (ValidationException $exception) {
            $firstErrorKey = array_key_first($exception->errors());

            if (is_string($firstErrorKey)) {
                $this->dispatch('asset-form-validation-failed', tab: $this->tabForErrorKey($firstErrorKey));
            }

            throw $exception;
        }

        $data = $validated['form'];

        $accountNumber = trim((string) ($data['account_number'] ?? ''));
        $data['account_number'] = $accountNumber !== '' ? $accountNumber : null;

        // MySQL rejects an empty string for DATE columns, so store null instead.
        $accountingDate = is_string($data['accounting_transaction_date'] ?? null)
            ? trim($data['accounting_transaction_date'])
            : null;
        $data['accounting_transaction_date'] = $accountingDate !== '' ? $accountingDate : null;

        $accountingProof = trim((string) ($data['accounting_proof'] ?? ''));
        $data['accounting_proof'] = $accountingProof !== '' ? $accountingProof : null;

        $metadata = [];

        foreach ($this->categoryFields as $field) {
            $value = $data['metadata'][$field['key']] ?? null;
            $value = is_string($value) ? trim($value) : $value;

            if ($value !== null && $value !== '') {
                $metadata[$field['key']] = $value;
            }
        }

        $polygonMode = $this->mapPickerEnabled && $this->boundaryMode === 'polygon';
        $boundaryPoints = $polygonMode ? $this->boundaryPoints : [];
        $hasLuasTanah = collect($this->categoryFields)->contains(
            fn (array $field): bool => $field['key'] === 'luas_tanah',
        );

        if ($polygonMode && $hasLuasTanah && ! array_key_exists('luas_tanah', $metadata) && count($boundaryPoints) >= 3) {
            $metadata['luas_tanah'] = (string) round(GeoBoundary::areaSquareMeters($boundaryPoints), 2);
        }

        $data['metadata'] = $metadata !== [] ? $metadata : null;
        $data['boundary_geojson'] = $polygonMode
            ? GeoBoundary::toGeoJson($this->boundaryPoints)
            : null;
        $data['desc'] = $data['desc'] ?: null;
        $pointMode = $this->mapPickerEnabled && $this->boundaryMode === 'point';
        $data['latitude'] = $pointMode && ($data['latitude'] ?? '') !== '' ? $data['latitude'] : null;
        $data['longitude'] = $pointMode && ($data['longitude'] ?? '') !== '' ? $data['longitude'] : null;
        $data['map_address'] = $pointMode ? (($data['map_address'] ?? '') ?: null) : null;
        $data['users_id'] = $this->asset?->users_id ?? auth()->id();
        $data['updated_by'] = auth()->id();

        $oldPhotoPaths = $this->asset?->photoPaths() ?? [];
        $newPhoto = null;

        if ($this->photo) {
            $newPhoto = ImageUpload::store($this->photo, 'asset-photos', 'local');

            if (! is_string($newPhoto) || $newPhoto === '') {
                $this->addError('photo', 'Foto gagal disimpan. Silakan coba lagi.');

                return;
            }

            $data['img'] = $newPhoto;
        }

        /** @var array<int, AssetDocument> $storedDocuments */
        $storedDocuments = [];

        try {
            $asset = DB::transaction(function () use ($data, &$storedDocuments): Asset {
                if ($this->asset) {
                    $this->asset->fill($data)->save();
                    $asset = $this->asset;
                } else {
                    $data['created_by'] = auth()->id();

                    $asset = Asset::create($data);

                    // Saving an asset is data entry, not an agenda-worthy
                    // activity; skip auto agendas from placement and taxes.
                    AgendaAutoCreator::withoutAutoAgenda(function () use ($asset): void {
                        $this->placeInitially($asset);
                        $this->createAssetTaxes($asset);
                    });
                }

                if ($this->documentUploads !== []) {
                    $storedDocuments = app(AssetDocumentService::class)
                        ->storeMany($asset, $this->documentUploads, auth()->user());
                }

                return $asset;
            });
        } catch (Throwable $exception) {
            if ($newPhoto !== null) {
                Storage::disk('local')->delete($newPhoto);
            }

            foreach ($storedDocuments as $document) {
                Storage::disk($document->disk)->delete($document->file_path);
            }

            throw $exception;
        }

        // Only remove the previous file after the database transaction commits.
        if ($newPhoto !== null) {
            foreach ($oldPhotoPaths as $oldPath) {
                if ($oldPath === $newPhoto) {
                    continue;
                }

                Storage::disk('local')->delete($oldPath);
                Storage::disk('public')->delete($oldPath);
            }
        }

        session()->flash('status', $this->asset ? 'Aset berhasil diperbarui.' : 'Aset berhasil ditambahkan.');

        return $this->redirectRoute('app.assets.show', ['asset' => $asset], navigate: true);
    }

    /**
     * Map a validation error key to the form tab that renders it, so the
     * browser can switch to the tab containing the first error.
     */
    private function tabForErrorKey(string $key): string
    {
        $nilaiFields = [
            'form.purchase_date',
            'form.price',
            'form.funding_source',
            'form.brand',
            'form.book_value',
            'form.book_value_expiry',
        ];

        $lokasiFields = [
            'form.latitude',
            'form.longitude',
            'form.map_address',
            'boundaryPoints',
        ];

        return match (true) {
            str_starts_with($key, 'taxes.'),
            in_array($key, $nilaiFields, true) => 'nilai',
            in_array($key, $lokasiFields, true) => 'lokasi',
            $key === 'form.desc',
            $key === 'photo',
            str_starts_with($key, 'documentUploads') => 'dokumen',
            default => 'utama',
        };
    }

    private function syncCategoryFields(): void
    {
        $categoryId = $this->form['category_id'] ?? null;
        $existing = is_array($this->form['metadata'] ?? null) ? $this->form['metadata'] : [];

        $this->categoryFields = is_string($categoryId) && $categoryId !== ''
            ? AssetCategoryField::query()
                ->where('category_id', $categoryId)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(fn (AssetCategoryField $field): array => [
                    'key' => $field->key,
                    'label' => $field->label,
                    'type' => $field->type,
                    'unit' => $field->unit,
                    'help_text' => $field->help_text,
                    'options' => $field->options ?? [],
                    'is_required' => $field->is_required,
                ])
                ->all()
            : [];

        $values = [];

        foreach ($this->categoryFields as $field) {
            $values[$field['key']] = $existing[$field['key']] ?? null;
        }

        $this->form['metadata'] = $values;
    }

    private function syncBoundary(bool $loadExisting = false): void
    {
        $this->boundaryPoints = $loadExisting
            ? $this->asset?->boundaryPoints() ?? []
            : [];
    }

    public function render()
    {
        return view('livewire.assets.asset-form', [
            'categories' => MasterOptions::categories(),
            'conditions' => MasterOptions::conditions(),
            'statuses' => MasterOptions::statuses(),
            'locations' => MasterOptions::locations(),
            'subLocations' => MasterOptions::subLocations(),
            'employees' => Employee::query()->with('position')->orderBy('name')->get(),
            'title' => $this->asset ? 'Edit Aset' : 'Tambah Aset',
            'categoryFields' => $this->categoryFields,
        ]);
    }

    /**
     * Place a newly created asset by recording its first outgoing mutation.
     * This keeps the mutation history consistent while removing the extra
     * manual mutation step for assets added directly at their location.
     */
    private function placeInitially(Asset $asset): void
    {
        if (! $this->advancedPlacement) {
            return;
        }

        $locationId = $this->form['location_id'] ?? null;

        if (! is_string($locationId) || $locationId === '') {
            return;
        }

        $subLocationId = $this->form['sub_location_id'] ?? null;

        $transactionStatusId = RecordAssetMutationAction::resolveTransactionStatusId(false);

        if (! $transactionStatusId) {
            throw ValidationException::withMessages([
                'form.location_id' => 'Master status transaksi belum lengkap (Transaksi Keluar).',
            ]);
        }

        RecordAssetMutationAction::run(new RecordAssetMutationData(
            assetId: (string) $asset->getKey(),
            mutationsNumber: $this->initialMutationNumber(),
            mutationDate: Wib::now()->toDateString(),
            transactionStatusId: $transactionStatusId,
            employeesId: (string) $this->form['employees_id'],
            locationId: $locationId,
            subLocationId: is_string($subLocationId) && $subLocationId !== '' ? $subLocationId : null,
            conditionId: $asset->condition_id,
            desc: 'Penempatan awal saat penambahan aset.',
            userId: auth()->id(),
        ));
    }

    private function syncTaxes(): void
    {
        if ($this->asset !== null) {
            $this->taxes = [];

            return;
        }

        $categoryId = $this->form['category_id'] ?? null;

        if (! is_string($categoryId) || $categoryId === '') {
            $this->taxes = [];

            return;
        }

        $existing = collect($this->taxes)->keyBy('tax_type_id');

        $this->taxes = MasterTaxType::query()
            ->where('asset_category_id', $categoryId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(function (MasterTaxType $taxType) use ($existing): array {
                $current = $existing->get($taxType->id, []);

                return [
                    'enabled' => $current['enabled'] ?? true,
                    'tax_type_id' => $taxType->id,
                    'name' => $taxType->name,
                    'code' => $taxType->code,
                    'period_label' => $taxType->period_label,
                    'tax_amount' => $current['tax_amount'] ?? '',
                    'due_date' => $current['due_date'] ?? now()->addMonths($taxType->period_in_months)->toDateString(),
                ];
            })
            ->values()
            ->all();
    }

    private function createAssetTaxes(Asset $asset): void
    {
        $categoryId = $this->form['category_id'] ?? null;

        if (! is_string($categoryId) || $categoryId === '') {
            return;
        }

        foreach ($this->taxes as $tax) {
            if (! ($tax['enabled'] ?? false)) {
                continue;
            }

            $taxType = MasterTaxType::query()
                ->whereKey($tax['tax_type_id'] ?? null)
                ->where('asset_category_id', $categoryId)
                ->where('is_active', true)
                ->first();

            if ($taxType === null) {
                continue;
            }

            $dueDate = Carbon::parse($tax['due_date']);

            AssetTax::create([
                'asset_id' => $asset->id,
                'tax_type_id' => $taxType->id,
                'tax_year' => (int) $dueDate->format('Y'),
                'tax_amount' => (float) $tax['tax_amount'],
                'due_date' => $dueDate->toDateString(),
                'payment_status' => 'pending',
                'approval_status' => 'pending',
                'penalty_amount' => 0,
                'overdue_days' => 0,
                'notes' => 'Dibuat otomatis saat penambahan aset.',
            ]);
        }
    }

    private function initialMutationNumber(): string
    {
        do {
            $number = 'MUT-AWAL-'.now()->format('YmdHis').'-'.Str::upper(Str::random(5));
        } while (AssetMutation::query()->where('mutations_number', $number)->exists());

        return $number;
    }
}
