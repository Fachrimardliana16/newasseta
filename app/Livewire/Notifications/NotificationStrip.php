<?php

namespace App\Livewire\Notifications;

use Livewire\Component;

class NotificationStrip extends Component
{
    public function markAsRead(string $id): void
    {
        auth()->user()?->unreadNotifications()->where('id', $id)->first()?->markAsRead();
    }

    public function markAllAsRead(): void
    {
        auth()->user()?->unreadNotifications()->update(['read_at' => now()]);
    }

    public function render()
    {
        $user = auth()->user();

        if ($user === null) {
            return view('livewire.notifications.notification-strip', [
                'notifications' => collect(),
                'unreadCount' => 0,
            ]);
        }

        $unreadCount = $user->unreadNotifications()->count();

        $notifications = $user->unreadNotifications()
            ->latest()
            ->limit(3)
            ->get()
            ->map(function ($notification): array {
                $data = $notification->data ?? [];

                return [
                    'id' => $notification->id,
                    'message' => (string) ($data['message'] ?? 'Notifikasi baru'),
                    'url' => $this->safeUrl($data['url'] ?? null),
                    'type' => (string) ($data['type'] ?? 'default'),
                    'created_at' => $notification->created_at,
                ];
            });

        return view('livewire.notifications.notification-strip', [
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
        ]);
    }

    private function safeUrl(mixed $url): ?string
    {
        if (! is_string($url) || $url === '') {
            return null;
        }

        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return $url;
        }

        $host = parse_url($url, PHP_URL_HOST);

        return $host !== null && $host === request()->getHost() ? $url : null;
    }
}
