<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Permission\Models\Role;

#[Layout('layouts.guest')]
#[Title('Daftar Akun — Asseta')]
class Register extends Component
{
    public string $firstname = '';

    public string $lastname = '';

    public string $username = '';

    public string $email = '';

    public string $password = '';

    public string $passwordConfirmation = '';

    /**
     * Honeypot field. Real users never see or fill it.
     */
    public string $website = '';

    public int $formStartedAt = 0;

    public function mount(): void
    {
        abort_unless((bool) config('app.registration_enabled', false), 404);

        if (Auth::check()) {
            $this->redirectRoute('app.dashboard');
        }

        $this->formStartedAt = now()->timestamp;
    }

    public function register()
    {
        abort_unless((bool) config('app.registration_enabled', false), 404);

        $rateKey = 'app-register:'.request()->ip();

        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            throw ValidationException::withMessages([
                'username' => 'Terlalu banyak percobaan pendaftaran. Coba lagi dalam '.max(1, (int) ceil(RateLimiter::availableIn($rateKey) / 60)).' menit.',
            ]);
        }

        RateLimiter::hit($rateKey, 3600);

        if ($this->website !== '' || now()->timestamp - $this->formStartedAt < 1) {
            return $this->accepted();
        }

        $this->firstname = trim($this->firstname);
        $this->lastname = trim($this->lastname);
        $this->username = Str::lower(trim($this->username));
        $this->email = Str::lower(trim($this->email));

        $this->validate([
            'firstname' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL\s.\'-]+$/u'],
            'lastname' => ['nullable', 'string', 'max:100', 'regex:/^[\pL\s.\'-]*$/u'],
            'username' => ['required', 'string', 'min:4', 'max:30', 'regex:/^[a-z0-9._-]+$/', Rule::unique('users', 'username')],
            // Length is capped before the (potentially expensive) RFC email parser.
            'email' => ['required', 'string', 'bail', 'safe_email', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'max:255', 'same:passwordConfirmation', Password::min(8)->letters()->numbers()],
        ], [
            'firstname.regex' => 'Nama hanya boleh berisi huruf, spasi, titik, apostrof, atau tanda hubung.',
            'lastname.regex' => 'Nama hanya boleh berisi huruf, spasi, titik, apostrof, atau tanda hubung.',
            'username.regex' => 'Username hanya boleh berisi huruf kecil, angka, titik, garis bawah, atau tanda hubung.',
            'username.unique' => 'Username sudah digunakan.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.same' => 'Konfirmasi password tidak cocok.',
        ]);

        try {
            $user = User::query()->create([
                'firstname' => $this->firstname,
                'lastname' => $this->lastname,
                'username' => $this->username,
                'email' => $this->email,
                'password' => $this->password,
                'email_verified_at' => null,
            ]);
        } catch (QueryException) {
            throw ValidationException::withMessages([
                'username' => 'Username atau email sudah digunakan.',
            ]);
        }

        $staffRole = Role::query()
            ->where('name', 'staff')
            ->where('guard_name', 'web')
            ->first();

        if ($staffRole !== null) {
            $user->assignRole($staffRole);
        }

        $this->reset('firstname', 'lastname', 'username', 'email', 'password', 'passwordConfirmation');

        return $this->accepted();
    }

    public function render()
    {
        return view('livewire.auth.register');
    }

    private function accepted()
    {
        return redirect()
            ->route('app.login')
            ->with('status', 'Pendaftaran diterima. Akun menunggu verifikasi Super Admin sebelum dapat digunakan.');
    }
}
