<?php

namespace App\Livewire\Admin;

use App\Settings\InternalFormSettings;
use App\Support\AdminActivity;
use App\Support\InternalFormAccess;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\LaravelSettings\Support\SettingsCacheFactory;

#[Layout('layouts.app')]
#[Title('Tautan Internal')]
class InternalFormsSettingsPage extends Component
{
    /** @var array<string, bool> */
    public array $form = [
        'complaint_enabled' => true,
        'complaint_expires_at' => '',
        'atk_enabled' => true,
        'atk_expires_at' => '',
    ];

    public bool $showPasswordModal = false;

    #[Locked]
    public string $passwordAction = 'save';

    public string $adminPassword = '';

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('page_ManageGeneral'), 403);

        $settings = app(InternalFormSettings::class);
        $this->form = [
            'complaint_enabled' => (bool) $settings->complaint_enabled,
            'complaint_expires_at' => $this->toDateTimeInput($settings->complaint_expires_at),
            'atk_enabled' => (bool) $settings->atk_enabled,
            'atk_expires_at' => $this->toDateTimeInput($settings->atk_expires_at),
        ];
    }

    public function closePasswordModal(): void
    {
        $this->showPasswordModal = false;
        $this->passwordAction = 'save';
        $this->adminPassword = '';
        $this->resetValidation('adminPassword');
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->can('page_ManageGeneral'), 403);

        $rules = [
            'form.complaint_enabled' => ['boolean'],
            'form.complaint_expires_at' => ['nullable', 'date', 'after:now'],
            'form.atk_enabled' => ['boolean'],
            'form.atk_expires_at' => ['nullable', 'date', 'after:now'],
        ];

        if ($this->adminPassword === '') {
            $this->validate($rules);
            $this->passwordAction = 'save';
            $this->showPasswordModal = true;

            return;
        }

        $validated = $this->validate($rules + [
            'adminPassword' => ['required', 'current_password'],
        ], [
            'adminPassword.required' => 'Password wajib diisi untuk menyimpan pengaturan.',
            'adminPassword.current_password' => 'Password yang Anda masukkan salah.',
        ]);

        $settings = app(InternalFormSettings::class);
        $settings->complaint_enabled = (bool) $validated['form']['complaint_enabled'];
        $settings->complaint_expires_at = $this->normalizeExpiry($validated['form']['complaint_expires_at'] ?? null);
        $settings->atk_enabled = (bool) $validated['form']['atk_enabled'];
        $settings->atk_expires_at = $this->normalizeExpiry($validated['form']['atk_expires_at'] ?? null);
        $settings->save();

        AdminActivity::log('updated', 'Pengaturan tautan internal diperbarui', null, [
            'complaint_enabled' => $settings->complaint_enabled,
            'complaint_expires_at' => $settings->complaint_expires_at,
            'atk_enabled' => $settings->atk_enabled,
            'atk_expires_at' => $settings->atk_expires_at,
        ]);

        $this->adminPassword = '';
        $this->showPasswordModal = false;
        $this->passwordAction = 'save';
        $this->flashType = 'success';
        $this->flashMessage = 'Pengaturan tautan internal disimpan.';
    }

    public function rotateComplaint(): void
    {
        $this->rotateToken('complaint');
    }

    public function rotateAtk(): void
    {
        $this->rotateToken('atk');
    }

    private function rotateToken(string $form): void
    {
        abort_unless(auth()->user()?->can('page_ManageGeneral'), 403);

        if ($this->adminPassword === '') {
            $this->passwordAction = $form === 'complaint' ? 'rotateComplaint' : 'rotateAtk';
            $this->showPasswordModal = true;

            return;
        }

        $this->validate([
            'adminPassword' => ['required', 'current_password'],
        ], [
            'adminPassword.required' => 'Password wajib diisi untuk mengacak tautan.',
            'adminPassword.current_password' => 'Password yang Anda masukkan salah.',
        ]);

        $settings = app(InternalFormSettings::class);

        if ($form === 'complaint') {
            $settings->complaint_token = Str::random(64);
            $settings->complaint_expires_at = '';
        } else {
            $settings->atk_token = Str::random(64);
            $settings->atk_expires_at = '';
        }

        $settings->save();
        app(SettingsCacheFactory::class)->build()->clear();

        AdminActivity::log('rotated', 'Token tautan internal diacak ulang', null, [
            'form' => $form,
        ]);

        $this->adminPassword = '';
        $this->showPasswordModal = false;
        $this->passwordAction = 'save';
        $this->flashType = 'success';
        $this->flashMessage = 'Token '.$form.' sudah diacak. Tautan lama tidak berlaku lagi.';
    }

    private function toDateTimeInput(string $value): string
    {
        if (trim($value) === '') {
            return '';
        }

        try {
            return Carbon::parse($value)->format('Y-m-d\TH:i');
        } catch (\Throwable) {
            return '';
        }
    }

    private function normalizeExpiry(?string $value): string
    {
        if ($value === null || trim($value) === '') {
            return '';
        }

        return Carbon::parse($value)->format('Y-m-d H:i:s');
    }

    public function render()
    {
        return view('livewire.admin.internal-forms-settings-page', [
            'complaintUrl' => InternalFormAccess::url('complaint'),
            'atkUrl' => InternalFormAccess::url('atk'),
        ]);
    }
}
