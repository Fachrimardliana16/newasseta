<?php

namespace App\Livewire\Admin;

use App\Mail\TestMail;
use App\Settings\MailSettings;
use App\Support\AdminActivity;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Pengaturan Mail')]
class MailSettingsPage extends Component
{
    /** @var array<string, mixed> */
    public array $form = [];

    public bool $showPasswordModal = false;

    public string $adminPassword = '';

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('page_ManageMail'), 403);

        $settings = app(MailSettings::class);

        $this->form = [
            'driver' => $settings->driver ?: 'smtp',
            'host' => $settings->host,
            'port' => $settings->port,
            'encryption' => $settings->encryption,
            'timeout' => $settings->timeout,
            'username' => $settings->username,
            'password' => $settings->password,
            'from_address' => $settings->from_address,
            'from_name' => $settings->from_name,
            'mail_to' => '',
        ];
    }

    public function closePasswordModal(): void
    {
        $this->showPasswordModal = false;
        $this->adminPassword = '';
        $this->resetValidation('adminPassword');
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->can('page_ManageMail'), 403);

        $rules = $this->rules();

        if ($this->adminPassword === '') {
            $this->validate($rules);
            $this->showPasswordModal = true;

            return;
        }

        $validated = $this->validate($rules + [
            'adminPassword' => ['required', 'current_password'],
        ]);

        $settings = app(MailSettings::class);
        $settings->fill(collect($validated['form'])->except('mail_to')->all());
        $settings->save();

        AdminActivity::log('updated', 'Pengaturan mail diperbarui', null, [
            'driver' => $settings->driver,
            'host' => $settings->host,
            'from_address' => $settings->from_address,
        ]);

        $this->adminPassword = '';
        $this->showPasswordModal = false;
        $this->flashType = 'success';
        $this->flashMessage = 'Pengaturan mail berhasil disimpan.';
    }

    public function sendTestMail(): void
    {
        abort_unless(auth()->user()?->can('page_ManageMail'), 403);

        $validated = $this->validate($this->rules() + [
            'form.mail_to' => ['required', 'bail', 'safe_email', 'max:255'],
        ]);

        $settings = app(MailSettings::class);
        $settings->loadMailSettingsToConfig($validated['form']);

        try {
            Mail::to($validated['form']['mail_to'])->send(new TestMail([
                'title' => 'Test email dari panel Asseta',
                'body' => 'Konfigurasi SMTP berhasil digunakan untuk mengirim email ini.',
            ]));

            $this->flashType = 'success';
            $this->flashMessage = 'Email uji berhasil dikirim ke '.$validated['form']['mail_to'].'.';
        } catch (\Throwable $exception) {
            report($exception);

            // SMTP errors can echo credentials or internal hostnames, so the
            // details stay in the log and only a generic message is shown.
            $this->flashType = 'error';
            $this->flashMessage = 'Email uji gagal dikirim. Periksa konfigurasi SMTP dan lihat log aplikasi untuk detailnya.';
        }
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function rules(): array
    {
        return [
            'form.driver' => ['required', 'in:smtp,mailgun,ses,postmark'],
            'form.host' => ['required', 'string', 'max:255'],
            'form.port' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'form.encryption' => ['nullable', 'in:ssl,tls'],
            'form.timeout' => ['nullable', 'integer', 'min:1', 'max:300'],
            'form.username' => ['nullable', 'string', 'max:255'],
            'form.password' => ['nullable', 'string', 'max:255'],
            'form.from_address' => ['required', 'bail', 'safe_email', 'max:255'],
            'form.from_name' => ['required', 'string', 'max:255'],
        ];
    }

    public function render()
    {
        return view('livewire.admin.mail-settings-page');
    }
}
