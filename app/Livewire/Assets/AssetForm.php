<?php

namespace App\Livewire\Assets;

use App\Models\Asset;
use App\Support\MasterOptions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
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

    public function mount(?Asset $asset = null): void
    {
        $this->asset = $asset;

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
        ];
    }

    public function save()
    {
        abort_unless(auth()->user()?->can($this->asset ? 'update_asset' : 'create_asset'), 403);

        $validated = $this->validate([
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
            'photo' => ['nullable', 'image', 'max:2048'],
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

                return Asset::create($data);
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
            'title' => $this->asset ? 'Edit Aset' : 'Tambah Aset',
        ]);
    }
}
