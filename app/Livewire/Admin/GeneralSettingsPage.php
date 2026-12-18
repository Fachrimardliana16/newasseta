<?php

namespace App\Livewire\Admin;

use App\Settings\GeneralSettings;
use App\Support\AdminActivity;
use App\Support\ImageUpload;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
#[Title('Pengaturan Umum')]
class GeneralSettingsPage extends Component
{
    use WithFileUploads;

    /** @var array<string, mixed> */
    public array $form = [];

    public $logoUpload = null;

    #[Locked]
    public ?string $brandLogo = null;

    public bool $showPasswordModal = false;

    public string $adminPassword = '';

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('page_ManageGeneral'), 403);

        $settings = app(GeneralSettings::class);
        $theme = $settings->site_theme;
        $brandLogo = $settings->brand_logo;

        if (! is_string($brandLogo) || $brandLogo === '' || ! Storage::disk('public')->exists($brandLogo)) {
            $brandLogo = null;
        }

        $this->brandLogo = $brandLogo;

        $this->form = [
            'brand_name' => $settings->brand_name,
            'site_active' => $settings->site_active ? '1' : '0',
            'atk_low_stock_threshold' => $settings->atk_low_stock_threshold,
            'petty_cash_max_balance' => $settings->petty_cash_max_balance,
            'petty_cash_low_balance_threshold' => $settings->petty_cash_low_balance_threshold,
            'fuel_low_balance_threshold' => $settings->fuel_low_balance_threshold,
            'site_theme' => [
                'primary' => $theme['primary'] ?? 'rgb(19, 83, 196)',
                'secondary' => $theme['secondary'] ?? 'rgb(255, 137, 84)',
                'gray' => $theme['gray'] ?? 'rgb(60, 61, 64)',
                'success' => $theme['success'] ?? 'rgb(12, 195, 178)',
                'danger' => $theme['danger'] ?? 'rgb(199, 29, 81)',
                'info' => $theme['info'] ?? 'rgb(113, 12, 195)',
                'warning' => $theme['warning'] ?? 'rgb(255, 186, 93)',
            ],
        ];
    }

    public function updatedLogoUpload(): void
    {
        abort_unless(auth()->user()?->can('page_ManageGeneral'), 403);

        $this->validate([
            'logoUpload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if (! $this->logoUpload) {
            return;
        }

        $newLogo = ImageUpload::store($this->logoUpload, 'brand', 'public', 512, 90);

        $this->logoUpload = null;
        $this->persistLogo($newLogo);

        $this->flashType = 'success';
        $this->flashMessage = 'Logo aplikasi berhasil diperbarui.';
    }

    public function removeLogo(): void
    {
        abort_unless(auth()->user()?->can('page_ManageGeneral'), 403);

        $this->logoUpload = null;
        $this->persistLogo(null);

        $this->flashType = 'success';
        $this->flashMessage = 'Logo aplikasi dihapus.';
    }

    private function persistLogo(?string $newLogo): void
    {
        $settings = app(GeneralSettings::class);
        $oldLogo = $settings->brand_logo;

        $settings->brand_logo = $newLogo;
        $settings->save();

        if ($oldLogo && $oldLogo !== $newLogo && Storage::disk('public')->exists($oldLogo)) {
            Storage::disk('public')->delete($oldLogo);
        }

        $this->brandLogo = $newLogo;

        AdminActivity::log('updated', 'Logo aplikasi diperbarui', null, [
            'brand_logo' => $newLogo,
        ]);

        $this->dispatch(
            'brand-logo-updated',
            url: $newLogo !== null ? Storage::disk('public')->url($newLogo) : null,
        );
    }

    public function closePasswordModal(): void
    {
        $this->showPasswordModal = false;
        $this->adminPassword = '';
        $this->resetValidation('adminPassword');
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->can('page_ManageGeneral'), 403);

        $rules = [
            'form.brand_name' => ['required', 'string', 'max:255'],
            'logoUpload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'form.site_active' => ['required', 'in:0,1'],
            'form.atk_low_stock_threshold' => ['required', 'integer', 'min:0', 'max:1000000'],
            'form.petty_cash_max_balance' => ['required', 'integer', 'min:0', 'max:999999999999'],
            'form.petty_cash_low_balance_threshold' => ['required', 'integer', 'min:0', 'max:999999999999'],
            'form.fuel_low_balance_threshold' => ['required', 'integer', 'min:0', 'max:999999999999'],
            'form.site_theme.primary' => ['nullable', 'string', 'max:50'],
            'form.site_theme.secondary' => ['nullable', 'string', 'max:50'],
            'form.site_theme.gray' => ['nullable', 'string', 'max:50'],
            'form.site_theme.success' => ['nullable', 'string', 'max:50'],
            'form.site_theme.danger' => ['nullable', 'string', 'max:50'],
            'form.site_theme.info' => ['nullable', 'string', 'max:50'],
            'form.site_theme.warning' => ['nullable', 'string', 'max:50'],
        ];

        if ($this->adminPassword === '') {
            $this->validate($rules);
            $this->showPasswordModal = true;

            return;
        }

        $validated = $this->validate($rules + [
            'adminPassword' => ['required', 'current_password'],
        ]);

        $settings = app(GeneralSettings::class);
        $oldLogo = $settings->brand_logo;
        $newLogo = $this->brandLogo;

        if ($this->logoUpload) {
            $newLogo = ImageUpload::store($this->logoUpload, 'brand', 'public', 512, 90);
        }

        $settings->fill([
            'brand_name' => $validated['form']['brand_name'],
            'brand_logo' => $newLogo,
            'site_active' => $validated['form']['site_active'] === '1',
            'atk_low_stock_threshold' => (int) $validated['form']['atk_low_stock_threshold'],
            'petty_cash_max_balance' => (int) $validated['form']['petty_cash_max_balance'],
            'petty_cash_low_balance_threshold' => (int) $validated['form']['petty_cash_low_balance_threshold'],
            'fuel_low_balance_threshold' => (int) $validated['form']['fuel_low_balance_threshold'],
            'site_theme' => array_filter($validated['form']['site_theme'] ?? [], fn ($value) => $value !== null && $value !== ''),
        ]);
        $settings->save();

        if ($oldLogo && $oldLogo !== $newLogo && Storage::disk('public')->exists($oldLogo)) {
            Storage::disk('public')->delete($oldLogo);
        }

        $this->brandLogo = $newLogo;
        $this->logoUpload = null;

        AdminActivity::log('updated', 'Pengaturan umum diperbarui', null, [
            'brand_name' => $settings->brand_name,
            'brand_logo' => $newLogo,
            'site_active' => $settings->site_active,
            'atk_low_stock_threshold' => $settings->atk_low_stock_threshold,
            'petty_cash_max_balance' => $settings->petty_cash_max_balance,
            'petty_cash_low_balance_threshold' => $settings->petty_cash_low_balance_threshold,
            'fuel_low_balance_threshold' => $settings->fuel_low_balance_threshold,
        ]);

        $this->adminPassword = '';
        $this->showPasswordModal = false;
        $this->flashType = 'success';
        $this->flashMessage = 'Pengaturan umum berhasil disimpan.';
    }

    public function render()
    {
        $logoPath = $this->brandLogo;

        return view('livewire.admin.general-settings-page', [
            'logoUrl' => is_string($logoPath) && $logoPath !== '' && Storage::disk('public')->exists($logoPath)
                ? Storage::disk('public')->url($logoPath)
                : null,
        ]);
    }
}
