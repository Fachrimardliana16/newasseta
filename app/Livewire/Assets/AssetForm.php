<?php

namespace App\Livewire\Assets;

use App\Actions\RecordAssetMutationAction;
use App\Data\RecordAssetMutationData;
use App\Models\Asset;
use App\Models\AssetMutation;
use App\Support\MasterOptions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Throwable;

#[Layout('layouts.app')]
#[Title('Form Aset')]
class AssetForm extends Component
{
    use WithFileUploads;

    public ?Asset $asset = null;

    /** @var array<string, mixed> */
    public array $form = [];

    public $photo = null;

    public bool $advancedPlacement = false;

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
            'purchase_date' => $asset?->purchase_date?->format('Y-m-d') ?? now()->toDateString(),
            'price' => $asset?->price ?? '',
            'funding_source' => $asset?->funding_source ?? '',
            'brand' => $asset?->brand ?? '',
            'book_value' => $asset?->book_value ?? '',
            'book_value_expiry' => $asset?->book_value_expiry?->format('Y-m-d') ?? now()->addYears(5)->toDateString(),
            'desc' => $asset?->desc ?? '',
            'location_id' => '',
            'sub_location_id' => '',
            'employees_id' => '',
        ];
        $this->advancedPlacement = false;
    }

    public function updated(string $property): void
    {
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
            'form.purchase_date' => ['required', 'date', 'before_or_equal:today'],
            'form.price' => ['required', 'numeric', 'min:0'],
            'form.funding_source' => ['required', 'string', 'max:255'],
            'form.brand' => ['required', 'string', 'max:255'],
            'form.book_value' => ['required', 'numeric', 'min:0'],
            'form.book_value_expiry' => ['required', 'date', 'after_or_equal:form.purchase_date'],
            'form.desc' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];

        if ($this->advancedPlacement) {
            $rules['form.location_id'] = ['required', 'uuid', 'exists:master_assets_locations,id'];
            $rules['form.sub_location_id'] = [
                'required',
                'uuid',
                Rule::exists('master_assets_sub_locations', 'id')
                    ->where(fn ($query) => $query->where('location_id', $this->form['location_id'] ?? null)),
            ];
            $rules['form.employees_id'] = ['required', 'uuid', 'exists:employees,id'];
        }

        $validated = $this->validate($rules, [
            'form.location_id.required' => 'Lokasi wajib dipilih jika penempatan awal diaktifkan.',
            'form.sub_location_id.required' => 'Sub lokasi wajib dipilih jika penempatan awal diaktifkan.',
            'form.sub_location_id.exists' => 'Sub lokasi tidak sesuai dengan lokasi yang dipilih.',
            'form.employees_id.required' => 'Penanggung jawab wajib dipilih jika penempatan awal diaktifkan.',
        ]);

        $data = $validated['form'];
        $data['desc'] = $data['desc'] ?: null;
        $data['users_id'] = $this->asset?->users_id ?? auth()->id();
        $data['updated_by'] = auth()->id();

        $oldPhotoPaths = $this->asset?->photoPaths() ?? [];
        $newPhoto = null;

        if ($this->photo) {
            $newPhoto = $this->photo->store('asset-photos', 'local');

            if (! is_string($newPhoto) || $newPhoto === '') {
                $this->addError('photo', 'Foto gagal disimpan. Silakan coba lagi.');

                return;
            }

            $data['img'] = $newPhoto;
        }

        try {
            $asset = DB::transaction(function () use ($data): Asset {
                if ($this->asset) {
                    $this->asset->fill($data)->save();

                    return $this->asset;
                }

                $data['created_by'] = auth()->id();

                $asset = Asset::create($data);
                $this->placeInitially($asset);

                return $asset;
            });
        } catch (Throwable $exception) {
            if ($newPhoto !== null) {
                Storage::disk('local')->delete($newPhoto);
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

    public function render()
    {
        return view('livewire.assets.asset-form', [
            'categories' => MasterOptions::categories(),
            'conditions' => MasterOptions::conditions(),
            'statuses' => MasterOptions::statuses(),
            'locations' => MasterOptions::locations(),
            'subLocations' => MasterOptions::subLocations(),
            'employees' => MasterOptions::employees(),
            'title' => $this->asset ? 'Edit Aset' : 'Tambah Aset',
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

        $transactionStatusId = RecordAssetMutationAction::resolveTransactionStatusId(false);

        if (! $transactionStatusId) {
            throw ValidationException::withMessages([
                'form.location_id' => 'Master status transaksi belum lengkap (Transaksi Keluar).',
            ]);
        }

        RecordAssetMutationAction::run(new RecordAssetMutationData(
            assetId: (string) $asset->getKey(),
            mutationsNumber: $this->initialMutationNumber(),
            mutationDate: now()->toDateString(),
            transactionStatusId: $transactionStatusId,
            employeesId: (string) $this->form['employees_id'],
            locationId: $locationId,
            subLocationId: (string) $this->form['sub_location_id'],
            conditionId: $asset->condition_id,
            desc: 'Penempatan awal saat penambahan aset.',
            userId: auth()->id(),
        ));
    }

    private function initialMutationNumber(): string
    {
        do {
            $number = 'MUT-AWAL-'.now()->format('YmdHis').'-'.Str::upper(Str::random(5));
        } while (AssetMutation::query()->where('mutations_number', $number)->exists());

        return $number;
    }
}
