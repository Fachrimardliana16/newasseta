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
use App\Support\TextNormalizer;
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
        $placement = $asset?->latestMutation;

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
            'location_id' => $placement?->location_id ?? '',
            'sub_location_id' => $placement?->sub_location_id ?? '',
            'employees_id' => $placement?->employees_id ?? '',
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
        if ($property === 'form.name') {
            $this->form['name'] = TextNormalizer::uppercase($this->form['name'] ?? '');
        }

        if ($property === 'form.assets_number') {
            $this->form['assets_number'] = TextNormalizer::uppercase($this->form['assets_number'] ?? '');
        }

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
            // Keep the prefilled sub location when the current location is
            // selected again; only reset it when the location actually changes.
            if (($this->form['location_id'] ?? '') !== ($this->asset?->latestMutation?->location_id ?? '')) {
                $this->form['sub_location_id'] = '';
            }

            $this->resetValidation('form.sub_location_id');
        }
    }

    public function save()
    {
        abort_unless(auth()->user()?->can($this->asset ? 'update_asset' : 'create_asset'), 403);

        $this->form['name'] = TextNormalizer::uppercase($this->form['name'] ?? '');
        $this->form['assets_number'] = TextNormalizer::uppercase($this->form['assets_number'] ?? '');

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

        if ($this->asset !== null) {
            $rules['form.location_id'] = [
                'nullable',
                'uuid',
                'exists:master_assets_locations,id',
                'required_with:form.employees_id',
            ];
            $rules['form.sub_location_id'] = [
                'nullable',
                'uuid',
                Rule::exists('master_assets_sub_locations', 'id')
                    ->where(fn ($query) => $query->where('location_id', $this->form['location_id'] ?? null)),
            ];
            $rules['form.employees_id'] = [
                'nullable',
                'uuid',
                'exists:employees,id',
                'required_with:form.location_id',
            ];
        }

        // Samakan nilai kosong menjadi null agar aturan nullable lolos validasi.
        foreach (['location_id', 'sub_location_id', 'employees_id'] as $key) {
            if (($this->form[$key] ?? '') === '') {
                $this->form[$key] = null;
            }
        }

        try {
            $validated = $this->validate($rules, [
                'form.location_id.required' => 'Lokasi wajib dipilih jika penempatan awal diaktifkan.',
                'form.location_id.required_with' => 'Lokasi wajib diisi jika penanggung jawab diisi.',
                'form.sub_location_id.exists' => 'Sub lokasi tidak sesuai dengan lokasi yang dipilih.',
                'form.employees_id.required' => 'Penanggung jawab wajib dipilih jika penempatan awal diaktifkan.',
                'form.employees_id.required_with' => 'Penanggung jawab wajib diisi jika lokasi diisi.',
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

                    // Placement changes are recorded as a new mutation but,
                    // like asset entry, do not create automatic agendas.
                    AgendaAutoCreator::withoutAutoAgenda(function () use ($asset): void {
                        $this->recordPlacementChange($asset);
                        $this->syncAssetTaxes($asset);
                    });
                } else {
                    $data['created_by'] = auth()->id();

                    $asset = Asset::create($data);

                    // Saving an asset is data entry, not an agenda-worthy
                    // activity; skip auto agendas from placement and taxes.
                    AgendaAutoCreator::withoutAutoAgenda(function () use ($asset): void {
                        $this->placeInitially($asset);
                        $this->syncAssetTaxes($asset);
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

    /**
     * Record a new mutation when the placement edited on the asset form
     * differs from the latest known placement.
     */
    private function recordPlacementChange(Asset $asset): void
    {
        $locationId = $this->form['location_id'] ?? null;
        $employeesId = $this->form['employees_id'] ?? null;

        if (! is_string($locationId) || $locationId === '' || ! is_string($employeesId) || $employeesId === '') {
            return;
        }

        $subLocationId = $this->form['sub_location_id'] ?? null;
        $subLocationId = is_string($subLocationId) && $subLocationId !== '' ? $subLocationId : null;
        $latest = $asset->latestMutation()->first();

        $unchanged = $latest !== null
            && (string) $latest->location_id === $locationId
            && (string) ($latest->sub_location_id ?? '') === (string) ($subLocationId ?? '')
            && (string) $latest->employees_id === $employeesId;

        if ($unchanged) {
            return;
        }

        $isCurrentlyOut = RecordAssetMutationAction::isCurrentlyOut($asset);
        $transactionStatusId = RecordAssetMutationAction::resolveTransactionStatusId($isCurrentlyOut);

        if (! $transactionStatusId) {
            throw ValidationException::withMessages([
                'form.location_id' => 'Master status transaksi belum lengkap (Transaksi Masuk / Transaksi Keluar).',
            ]);
        }

        RecordAssetMutationAction::run(new RecordAssetMutationData(
            assetId: (string) $asset->getKey(),
            mutationsNumber: $this->nextMutationNumber(),
            mutationDate: Wib::now()->toDateString(),
            transactionStatusId: $transactionStatusId,
            employeesId: $employeesId,
            locationId: $locationId,
            subLocationId: $subLocationId,
            conditionId: $asset->condition_id,
            desc: 'Perubahan penempatan dari form edit aset.',
            userId: auth()->id(),
        ));
    }

    private function syncTaxes(): void
    {
        $categoryId = $this->form['category_id'] ?? null;

        if (! is_string($categoryId) || $categoryId === '') {
            $this->taxes = [];

            return;
        }

        $existing = collect($this->taxes)->keyBy('tax_type_id');
        $stored = $this->asset !== null
            ? AssetTax::query()->where('asset_id', $this->asset->id)->orderBy('id')->get()->keyBy('tax_type_id')
            : collect();

        $this->taxes = MasterTaxType::query()
            ->where('asset_category_id', $categoryId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(function (MasterTaxType $taxType) use ($existing, $stored): array {
                $current = $existing->get($taxType->id, []);
                $record = $stored->get($taxType->id);

                return [
                    'enabled' => $current['enabled'] ?? true,
                    'tax_type_id' => $taxType->id,
                    'name' => $taxType->name,
                    'code' => $taxType->code,
                    'period_label' => $taxType->period_label,
                    'tax_amount' => $current['tax_amount'] ?? ($record !== null ? (float) $record->tax_amount : ''),
                    'due_date' => $current['due_date'] ?? ($record?->due_date?->format('Y-m-d') ?? now()->addMonths($taxType->period_in_months)->toDateString()),
                ];
            })
            ->values()
            ->all();
    }

    private function syncAssetTaxes(Asset $asset): void
    {
        $categoryId = $this->form['category_id'] ?? null;

        if (! is_string($categoryId) || $categoryId === '') {
            return;
        }

        $records = AssetTax::query()
            ->where('asset_id', $asset->id)
            ->orderBy('id')
            ->get()
            ->keyBy('tax_type_id');

        foreach ($this->taxes as $tax) {
            $taxType = MasterTaxType::query()
                ->whereKey($tax['tax_type_id'] ?? null)
                ->where('asset_category_id', $categoryId)
                ->where('is_active', true)
                ->first();

            if ($taxType === null) {
                continue;
            }

            $record = $records->get($taxType->id);

            if (! ($tax['enabled'] ?? false)) {
                if ($record !== null && $record->payment_status === 'pending' && $record->approval_status === 'pending' && $record->payment_date === null) {
                    $record->delete();
                }

                continue;
            }

            $dueDate = Carbon::parse($tax['due_date']);

            if ($record !== null) {
                if ($record->payment_status !== 'paid') {
                    $record->update([
                        'tax_amount' => (float) $tax['tax_amount'],
                        'due_date' => $dueDate->toDateString(),
                        'tax_year' => (int) $dueDate->format('Y'),
                    ]);
                }

                continue;
            }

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
        return $this->nextMutationNumber('MUT-AWAL');
    }

    private function nextMutationNumber(string $prefix = 'MUT'): string
    {
        do {
            $number = $prefix.'-'.now()->format('YmdHis').'-'.Str::upper(Str::random(5));
        } while (AssetMutation::query()->where('mutations_number', $number)->exists());

        return $number;
    }
}
