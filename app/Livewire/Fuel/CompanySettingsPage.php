<?php

namespace App\Livewire\Fuel;

use App\Models\FuelCompanySetting;
use App\Models\FuelSignature;
use App\Support\AdminActivity;
use App\Support\ImageUpload;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
#[Title('Pengaturan Dokumen')]
class CompanySettingsPage extends Component
{
    use WithFileUploads;

    /** @var array<string, mixed> */
    public array $form = [];

    public $logoUpload = null;

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('view_any_fuel::company'), 403);

        $setting = FuelCompanySetting::current();
        $data = $setting->only($setting->getFillable());

        $this->form = array_merge([
            'government_name' => '',
            'company_type' => 'Perusahaan Daerah Air Minum',
            'company_name' => config('app.name', 'Asseta'),
            'company_logo' => null,
            'street_address' => '',
            'village' => '',
            'district' => '',
            'regency' => '',
            'province' => '',
            'postal_code' => '',
            'phone_number' => '',
            'email' => '',
            'website' => '',
            'facebook' => '',
            'instagram' => '',
            'twitter' => '',
            'youtube' => '',
            'linkedin' => '',
            'description' => '',
            'tax_number' => '',
        ], $data);
    }

    public function removeLogo(): void
    {
        $this->form['company_logo'] = null;
        $this->logoUpload = null;
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->can('update_fuel::company'), 403);

        $this->validate([
            'form.company_name' => ['required', 'string', 'max:255'],
            'form.email' => ['nullable', 'bail', 'safe_email'],
            'form.website' => ['nullable', 'string', 'max:255'],
            'form.postal_code' => ['nullable', 'string', 'max:10'],
            'form.phone_number' => ['nullable', 'string', 'max:50'],
            'form.description' => ['nullable', 'string', 'max:1000'],
            'logoUpload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'form.company_name.required' => 'Nama instansi wajib diisi.',
            'form.email.email' => 'Format email tidak valid.',
        ]);

        $setting = FuelCompanySetting::query()->first() ?? new FuelCompanySetting;
        $oldLogo = $setting->company_logo;
        $newLogo = null;

        if ($this->logoUpload) {
            $newLogo = ImageUpload::store($this->logoUpload, 'fuel/company', 'public', 800, 88);
            $this->form['company_logo'] = $newLogo;
        }

        $setting->fill($this->form)->save();

        if ($oldLogo && $oldLogo !== $setting->company_logo) {
            Storage::disk('public')->delete($oldLogo);
        }

        AdminActivity::log('updated', 'Pengaturan BBM diperbarui', $setting, [
            'company_name' => $setting->company_name,
        ]);

        $this->form['company_logo'] = $setting->company_logo;
        $this->logoUpload = null;
        $this->flashType = 'success';
        $this->flashMessage = 'Pengaturan BBM berhasil disimpan.';
    }

    public function render()
    {
        return view('livewire.fuel.company-settings-page', [
            'signatures' => FuelSignature::query()->orderBy('order')->orderBy('id')->get(),
            'logoUrl' => $this->form['company_logo']
                ? Storage::disk('public')->url($this->form['company_logo'])
                : null,
        ]);
    }
}
