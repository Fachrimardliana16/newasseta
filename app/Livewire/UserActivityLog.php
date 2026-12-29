<?php

namespace App\Livewire;

use App\Support\Wib;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Activitylog\Models\Activity;

#[Layout('layouts.app')]
#[Title('Aktivitas Saya')]
class UserActivityLog extends Component
{
    use WithPagination;

    #[Url]
    public string $start_date = '';

    #[Url]
    public string $end_date = '';

    public bool $searched = false;

    public function updated(string $property): void
    {
        if (in_array($property, ['start_date', 'end_date'], true)) {
            $this->searched = false;
        }
    }

    public function search(): void
    {
        $this->validate(
            [
                'start_date' => ['required', 'date'],
                'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            ],
            [
                'start_date.required' => 'Pilih tanggal awal terlebih dahulu.',
                'end_date.required' => 'Pilih tanggal akhir terlebih dahulu.',
                'end_date.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.',
            ],
        );

        $this->searched = true;
        $this->resetPage();
    }

    public function render()
    {
        abort_unless(auth()->user() instanceof \App\Models\User, 403);

        $activities = collect();

        if ($this->searched) {
            [$start, $end] = $this->dateRange();

            $activities = Activity::query()
                ->causedBy(auth()->user())
                ->whereBetween('created_at', [$start, $end])
                ->orderByDesc('created_at')
                ->paginate(20);
        }

        return view('livewire.user-activity-log', ['activities' => $activities]);
    }

    public static function eventLabel(?string $event): string
    {
        return match ($event) {
            'created' => 'Dibuat',
            'updated' => 'Diperbarui',
            'deleted' => 'Dihapus',
            'restored' => 'Dipulihkan',
            'verified' => 'Diverifikasi',
            'imported' => 'Diimpor',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'completed' => 'Diselesaikan',
            default => filled($event) ? ucwords(str_replace(['_', '-'], ' ', $event)) : '-',
        };
    }

    public static function eventTone(?string $event): string
    {
        return match ($event) {
            'created', 'completed' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
            'updated', 'verified', 'approved' => 'bg-blue-50 text-blue-700 ring-blue-200',
            'deleted', 'rejected' => 'bg-rose-50 text-rose-700 ring-rose-200',
            'restored' => 'bg-amber-50 text-amber-800 ring-amber-200',
            default => 'bg-slate-100 text-slate-600 ring-slate-200',
        };
    }

    public static function descriptionLabel(Activity $activity): string
    {
        $description = trim((string) $activity->description);

        if ($description === '' || in_array(strtolower($description), ['created', 'updated', 'deleted', 'restored'], true)) {
            $subject = $activity->subject_type ? class_basename($activity->subject_type) : 'Data';

            return $subject.' '.mb_strtolower(self::eventLabel($activity->event ?: $description));
        }

        return $description;
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function dateRange(): array
    {
        return [
            Carbon::parse($this->start_date, Wib::TIMEZONE)->startOfDay()->utc(),
            Carbon::parse($this->end_date, Wib::TIMEZONE)->endOfDay()->utc(),
        ];
    }
}
