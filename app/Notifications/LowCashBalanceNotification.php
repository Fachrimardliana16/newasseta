<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class LowCashBalanceNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $cashType,
        public string $label,
        public float $balance,
        public float $threshold,
        public string $dedupeKey,
        public string $url,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'low_cash_balance',
            'cash_type' => $this->cashType,
            'label' => $this->label,
            'balance' => round($this->balance, 2),
            'threshold' => round($this->threshold, 2),
            'dedupe_key' => $this->dedupeKey,
            'url' => $this->url,
            'message' => 'Saldo '.$this->label.' tinggal Rp '.number_format($this->balance, 0, ',', '.')
                .' (ambang Rp '.number_format($this->threshold, 0, ',', '.').'). Segera lakukan pengisian kas.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        return $this->toArray($notifiable);
    }
}
