<?php

namespace App\Livewire;

use App\Models\User;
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

    private const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    #[Url]
    public string $start_date = '';

    #[Url]
    public string $end_date = '';

    #[Url]
    public string $q = '';

    #[Url]
    public string $log = '';

    #[Url]
    public string $event = '';

    #[Url]
    public string $subject = '';

    #[Url]
    public string $perPage = '10';

    public bool $searched = false;

    public function updated(string $property): void
    {
        if (in_array($property, ['start_date', 'end_date'], true)) {
            $this->searched = false;

            return;
        }

        if (in_array($property, ['q', 'log', 'event', 'subject', 'perPage'], true)) {
            $this->resetPage();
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

    public function resetFilters(): void
    {
        $this->reset(['q', 'log', 'event', 'subject']);
        $this->resetPage();
    }

    public function render()
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        $baseQuery = fn () => Activity::query()->causedBy($user);

        $logNames = $baseQuery()
            ->whereNotNull('log_name')
            ->distinct()
            ->orderBy('log_name')
            ->pluck('log_name');

        $events = $baseQuery()
            ->whereNotNull('event')
            ->distinct()
            ->orderBy('event')
            ->pluck('event');

        $subjects = $baseQuery()
            ->whereNotNull('subject_type')
            ->distinct()
            ->orderBy('subject_type')
            ->pluck('subject_type');

        $activities = collect();
        $perPage = in_array((int) $this->perPage, self::PER_PAGE_OPTIONS, true)
            ? (int) $this->perPage
            : 10;

        if ($this->searched) {
            [$start, $end] = $this->dateRange();

            $activities = $baseQuery()
                ->whereBetween('created_at', [$start, $end])
                ->when($this->q !== '', function ($query) {
                    $term = '%'.$this->q.'%';
                    $query->where(fn ($query) => $query
                        ->where('description', 'like', $term)
                        ->orWhere('subject_type', 'like', $term)
                        ->orWhere('event', 'like', $term));
                })
                ->when($this->log !== '', fn ($query) => $query->where('log_name', $this->log))
                ->when($this->event !== '', fn ($query) => $query->where('event', $this->event))
                ->when($this->subject !== '', fn ($query) => $query->where('subject_type', $this->subject))
                ->orderByDesc('created_at')
                ->paginate($perPage);
        }

        return view('livewire.user-activity-log', [
            'activities' => $activities,
            'logNames' => $logNames,
            'events' => $events,
            'subjects' => $subjects,
            'perPageOptions' => self::PER_PAGE_OPTIONS,
        ]);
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
