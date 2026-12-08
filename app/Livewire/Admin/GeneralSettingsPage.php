<?php

namespace App\Livewire\Admin;

use App\Settings\GeneralSettings;
use App\Support\AdminActivity;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Pengaturan Umum')]
class GeneralSettingsPage extends Component
{
    /** @var array<string, mixed> */
    public array $form = [];

    public string $adminPassword = '';

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('page_ManageGeneral'), 403);

        $settings = app(GeneralSettings::class);
        $theme = $settings->site_theme;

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

    public function save(): void
    {
        abort_unless(auth()->user()?->can('page_ManageGeneral'), 403);

        $validated = $this->validate([
            'adminPassword' => ['required', 'current_password'],
            'form.brand_name' => ['required', 'string', 'max:255'],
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
        ]);

        $settings = app(GeneralSettings::class);
        $settings->fill([
            'brand_name' => $validated['form']['brand_name'],
            'site_active' => $validated['form']['site_active'] === '1',
            'atk_low_stock_threshold' => (int) $validated['form']['atk_low_stock_threshold'],
            'petty_cash_max_balance' => (int) $validated['form']['petty_cash_max_balance'],
            'petty_cash_low_balance_threshold' => (int) $validated['form']['petty_cash_low_balance_threshold'],
            'fuel_low_balance_threshold' => (int) $validated['form']['fuel_low_balance_threshold'],
            'site_theme' => array_filter($validated['form']['site_theme'] ?? [], fn ($value) => $value !== null && $value !== ''),
        ]);
        $settings->save();

        AdminActivity::log('updated', 'Pengaturan umum diperbarui', null, [
            'brand_name' => $settings->brand_name,
            'site_active' => $settings->site_active,
            'atk_low_stock_threshold' => $settings->atk_low_stock_threshold,
            'petty_cash_max_balance' => $settings->petty_cash_max_balance,
            'petty_cash_low_balance_threshold' => $settings->petty_cash_low_balance_threshold,
            'fuel_low_balance_threshold' => $settings->fuel_low_balance_threshold,
        ]);

        $this->adminPassword = '';
        $this->flashType = 'success';
        $this->flashMessage = 'Pengaturan umum berhasil disimpan.';
    }

    public function render()
    {
        return view('livewire.admin.general-settings-page');
    }
}
