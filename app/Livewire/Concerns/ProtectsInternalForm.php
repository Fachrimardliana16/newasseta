<?php

namespace App\Livewire\Concerns;

use App\Support\InternalFormAccess;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;

trait ProtectsInternalForm
{
    #[Locked]
    public string $token = '';

    #[Locked]
    public int $formStartedAt = 0;

    /** Honeypot: must stay empty. */
    public string $website = '';

    abstract protected function internalFormKey(): string;

    protected function initializeInternalForm(string $token): void
    {
        $this->token = $token;
        $this->formStartedAt = now()->timestamp;

        $this->assertInternalFormAllowed();
    }

    public function hydrate(): void
    {
        $this->assertInternalFormAllowed();
    }

    protected function assertInternalFormAllowed(): void
    {
        if (! InternalFormAccess::ipIsAllowed()
            || ! InternalFormAccess::isTokenValid($this->internalFormKey(), $this->token)) {
            abort(404);
        }
    }

    protected function ensureNotRateLimited(): void
    {
        $key = $this->rateLimitKey();
        $max = $this->rateLimit();

        if (RateLimiter::tooManyAttempts($key, $max)) {
            $minutes = max(1, (int) ceil(RateLimiter::availableIn($key) / 60));

            throw ValidationException::withMessages([
                'form' => 'Terlalu banyak pengiriman. Silakan coba lagi dalam '.$minutes.' menit.',
            ]);
        }
    }

    protected function ensureHumanSubmission(): void
    {
        $minSeconds = (int) config(
            'internal-forms.forms.'.$this->internalFormKey().'.min_fill_seconds',
            2,
        );

        $tooFast = $this->formStartedAt === 0
            || (now()->timestamp - $this->formStartedAt) < $minSeconds;

        if ($this->website !== '' || $tooFast) {
            $this->hitRateLimit();

            throw ValidationException::withMessages([
                'form' => 'Pengiriman tidak valid. Muat ulang halaman lalu coba lagi.',
            ]);
        }
    }

    protected function markSubmissionAttempted(): void
    {
        $this->hitRateLimit();
    }

    protected function resetFormTimer(): void
    {
        $this->formStartedAt = now()->timestamp;
    }

    private function hitRateLimit(): void
    {
        RateLimiter::hit(
            $this->rateLimitKey(),
            (int) config('internal-forms.forms.'.$this->internalFormKey().'.rate_window', 3600),
        );
    }

    private function rateLimit(): int
    {
        return max(1, (int) config(
            'internal-forms.forms.'.$this->internalFormKey().'.rate_limit',
            20,
        ));
    }

    private function rateLimitKey(): string
    {
        return 'internal-form:'.$this->internalFormKey().':'.hash('sha256', (string) request()->ip());
    }
}
