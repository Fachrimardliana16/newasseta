<?php

namespace App\Livewire\Agenda;

use App\Models\Agenda;
use App\Models\User;
use App\Support\AdminActivity;
use App\Support\ImageUpload;
use App\Support\Wib;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
#[Title('Agenda & Kegiatan')]
class AgendaIndex extends Component
{
    use WithFileUploads;

    private const WEEKDAYS = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    private const WEEKDAY_SHORT = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];

    private const MONTHS = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    #[Url]
    public string $q = '';

    #[Url]
    public string $category = '';

    #[Url]
    public string $status = '';

    #[Url]
    public string $assignee = '';

    #[Url]
    public string $month = '';

    public string $selectedDate = '';

    public string $quickList = '';

    public bool $showFilters = false;

    public bool $completionOpen = false;

    public ?string $completingId = null;

    public string $completionNotes = '';

    public $completionPhoto = null;

    public bool $shareOpen = false;

    public ?string $shareAgendaId = null;

    public string $shareUrl = '';

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('view_any_agenda'), 403);

        $this->showFilters = $this->hasActiveFilters();

        if ($this->month === '') {
            $this->month = Wib::now()->format('Y-m');
        }

        $period = (string) request()->query('period', '');

        if ($period === 'today') {
            $this->selectedDate = Wib::now()->toDateString();
            $this->month = Wib::now()->format('Y-m');
        } elseif ($period === 'week') {
            $this->quickList = 'upcoming';
        } elseif ($period === 'overdue') {
            $this->quickList = 'overdue';
        }

        $date = (string) request()->query('date', '');

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) === 1 && Carbon::hasFormat($date, 'Y-m-d')) {
            $this->selectedDate = $date;
            $this->month = Carbon::parse($date)->format('Y-m');
        }
    }

    public function toggleFilters(): void
    {
        $this->showFilters = ! $this->showFilters;
    }

    public function previousMonth(): void
    {
        $this->shiftMonth(-1);
    }

    public function nextMonth(): void
    {
        $this->shiftMonth(1);
    }

    public function currentMonth(): void
    {
        $this->month = Wib::now()->format('Y-m');
        $this->closeModal();
    }

    public function openDay(string $date): void
    {
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) !== 1) {
            return;
        }

        $this->selectedDate = $date;
        $this->quickList = '';
        $this->month = Carbon::parse($date)->format('Y-m');
    }

    public function openUpcoming(): void
    {
        $this->selectedDate = '';
        $this->quickList = 'upcoming';
    }

    public function openOverdue(): void
    {
        $this->selectedDate = '';
        $this->quickList = 'overdue';
    }

    public function closeModal(): void
    {
        $this->selectedDate = '';
        $this->quickList = '';
    }

    public function focusCategory(string $category): void
    {
        if (! array_key_exists($category, Agenda::CATEGORIES)) {
            return;
        }

        $this->category = $category;
        $this->status = '';
        $this->assignee = '';

        if ($category === Agenda::CATEGORY_REALISASI_ANGGARAN) {
            $user = auth()->user();

            if ($user instanceof User) {
                $next = Agenda::query()
                    ->visibleTo($user)
                    ->pending()
                    ->where('category', $category)
                    ->where('start_date', '>=', Wib::now()->toDateString())
                    ->orderBy('start_date')
                    ->first();

                if ($next !== null) {
                    $this->month = $next->start_date->format('Y-m');
                }
            }
        }

        $this->closeModal();
    }

    public function resetFilters(): void
    {
        $this->reset('q', 'category', 'status', 'assignee');
        $this->showFilters = false;
        $this->closeModal();
    }

    public function openCompletion(string $id): void
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        $agenda = Agenda::query()->findOrFail($id);
        abort_unless($agenda->canBeCompletedBy($user), 403);
        abort_if($agenda->status === Agenda::STATUS_COMPLETED, 403);

        $this->completingId = (string) $agenda->getKey();
        $this->completionNotes = '';
        $this->completionPhoto = null;
        $this->completionOpen = true;

        $this->closeModal();
        $this->resetValidation();
    }

    public function cancelCompletion(): void
    {
        $this->completionOpen = false;
        $this->completingId = null;
        $this->completionNotes = '';
        $this->completionPhoto = null;
        $this->resetValidation();
    }

    public function submitCompletion(): void
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);
        abort_if($this->completingId === null, 403);

        $agenda = Agenda::query()->findOrFail($this->completingId);
        abort_unless($agenda->canBeCompletedBy($user), 403);
        abort_if($agenda->status === Agenda::STATUS_COMPLETED, 403);

        $this->validate([
            'completionNotes' => ['required', 'string', 'min:10', 'max:2000'],
            'completionPhoto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'completionNotes.required' => 'Data/catatan penyelesaian wajib diisi.',
            'completionNotes.min' => 'Catatan penyelesaian minimal 10 karakter.',
            'completionPhoto.required' => 'Foto pendukung wajib diunggah.',
            'completionPhoto.image' => 'Foto pendukung harus berupa gambar.',
            'completionPhoto.mimes' => 'Foto pendukung harus berformat JPG, PNG, atau WebP.',
            'completionPhoto.max' => 'Ukuran foto pendukung maksimal 5 MB.',
        ]);

        $storedPhoto = ImageUpload::store($this->completionPhoto, 'agenda/completions', 'public', 1800);
        $oldPhoto = $agenda->completion_photo;

        $agenda->forceFill([
            'status' => Agenda::STATUS_COMPLETED,
            'completion_notes' => trim($this->completionNotes),
            'completion_photo' => $storedPhoto,
            'completed_at' => Wib::now(),
            'updated_by' => $user->getKey(),
        ])->save();

        if ($oldPhoto !== null && $oldPhoto !== $storedPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        AdminActivity::log('completed', 'Agenda diselesaikan dengan bukti', $agenda, [
            'title' => $agenda->title,
            'start_date' => $agenda->start_date->toDateString(),
            'has_photo' => true,
        ]);

        $this->cancelCompletion();

        $this->flashType = 'success';
        $this->flashMessage = 'Agenda "'.$agenda->title.'" diselesaikan.';
    }

    public function reopen(string $id): void
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        abort_unless($user->isAgendaManager() && $user->can('update_agenda'), 403);

        $agenda = Agenda::query()->findOrFail($id);

        abort_unless($agenda->status === Agenda::STATUS_COMPLETED, 403);

        $proofPhoto = $agenda->completion_photo;

        $agenda->forceFill([
            'status' => Agenda::STATUS_PLANNED,
            'completion_notes' => null,
            'completion_photo' => null,
            'completed_at' => null,
            'updated_by' => $user->getKey(),
        ])->save();

        if ($proofPhoto !== null) {
            Storage::disk('public')->delete($proofPhoto);
        }

        AdminActivity::log('reopened', 'Agenda dibuka kembali', $agenda, [
            'title' => $agenda->title,
            'start_date' => $agenda->start_date->toDateString(),
            'had_completion_proof' => $proofPhoto !== null,
        ]);

        $this->flashType = 'success';
        $this->flashMessage = 'Agenda "'.$agenda->title.'" dibuka kembali.';
    }

    public function openShare(string $id): void
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        abort_unless($user->isAgendaManager() && $user->can('update_agenda'), 403);

        $agenda = Agenda::query()->findOrFail($id);

        if ($agenda->share_token === null) {
            $agenda->forceFill(['share_token' => $this->newShareToken()])->save();

            AdminActivity::log('shared', 'Tautan publik agenda dibuat', $agenda, [
                'title' => $agenda->title,
                'start_date' => $agenda->start_date->toDateString(),
            ]);
        }

        $this->shareAgendaId = (string) $agenda->getKey();
        $this->shareUrl = route('agenda.public', $agenda->share_token);
        $this->shareOpen = true;

        $this->closeModal();
        $this->resetValidation();
    }

    public function closeShare(): void
    {
        $this->shareOpen = false;
        $this->shareAgendaId = null;
        $this->shareUrl = '';
        $this->resetValidation();
    }

    public function revokeShare(): void
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        abort_unless($user->isAgendaManager() && $user->can('update_agenda'), 403);
        abort_if($this->shareAgendaId === null, 403);

        $agenda = Agenda::query()->findOrFail($this->shareAgendaId);
        $agenda->forceFill(['share_token' => null])->save();

        AdminActivity::log('share_revoked', 'Tautan publik agenda dicabut', $agenda, [
            'title' => $agenda->title,
            'start_date' => $agenda->start_date->toDateString(),
        ]);

        $this->closeShare();

        $this->flashType = 'success';
        $this->flashMessage = 'Tautan publik agenda "'.$agenda->title.'" dicabut.';
    }

    public function delete(string $id): void
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        abort_unless($user->isAgendaManager() && $user->can('delete_agenda'), 403);

        $agenda = Agenda::query()->findOrFail($id);

        AdminActivity::log('deleted', 'Agenda dihapus', $agenda, [
            'title' => $agenda->title,
            'category' => $agenda->category,
            'start_date' => $agenda->start_date->toDateString(),
            'series' => $agenda->recurrence !== Agenda::RECURRENCE_NONE,
        ]);

        if ($agenda->recurrence !== Agenda::RECURRENCE_NONE) {
            $agenda->recurrenceChildren()->update([
                'deleted_by' => $user->getKey(),
                'deleted_at' => now(),
                'share_token' => null,
            ]);
        }

        $agenda->forceFill(['deleted_by' => $user->getKey(), 'share_token' => null])->saveQuietly();
        $agenda->delete();
        Agenda::bumpDashboardVersion();

        $this->flashType = 'success';
        $this->flashMessage = 'Agenda "'.$agenda->title.'" berhasil dihapus.';
    }

    public function render()
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        $monthStart = $this->monthStart();
        $monthEnd = $monthStart->copy()->endOfMonth();
        $gridStart = $monthStart->copy()->startOfWeek(Carbon::MONDAY);
        $gridEnd = $monthEnd->copy()->endOfWeek(Carbon::SUNDAY);

        $monthEvents = $this->filteredQuery($user)
            ->where('start_date', '<=', $gridEnd->toDateString())
            ->where(function (Builder $query) use ($gridStart): void {
                $query->where(function (Builder $query) use ($gridStart): void {
                    $query->whereNull('end_date')->where('start_date', '>=', $gridStart->toDateString());
                })->orWhere('end_date', '>=', $gridStart->toDateString());
            })
            ->orderByRaw('start_time is null')
            ->orderBy('start_time')
            ->orderBy('title')
            ->get();

        $days = [];
        $dayEventsByDate = [];
        $cursor = $gridStart->copy();

        while ($cursor->lte($gridEnd)) {
            $dayEvents = $monthEvents
                ->filter(fn (Agenda $agenda): bool => $agenda->start_date->lte($cursor)
                    && ($agenda->end_date === null
                        ? $agenda->start_date->isSameDay($cursor)
                        : $agenda->end_date->gte($cursor)))
                ->values();

            $days[] = [
                'date' => $cursor->copy(),
                'in_month' => $cursor->month === $monthStart->month,
                'is_today' => $cursor->isSameDay(Wib::now()),
                'events' => $dayEvents,
            ];

            $dayEventsByDate[$cursor->toDateString()] = $dayEvents;

            $cursor->addDay();
        }

        $weeks = array_chunk($days, 7);

        $monthList = $monthEvents
            ->filter(fn (Agenda $agenda): bool => $agenda->start_date->lte($monthEnd)
                && ($agenda->end_date === null
                    ? $agenda->start_date->gte($monthStart)
                    : $agenda->end_date->gte($monthStart)))
            ->sortBy(fn (Agenda $agenda): string => $agenda->start_date->format('Y-m-d').' '.($agenda->start_time ?? '00:00:00'))
            ->values();

        $monthAgendaCount = $monthList->count();

        $showModal = $this->selectedDate !== '' || $this->quickList !== '';
        $modalTitle = '';
        $modalAgendas = collect();

        if ($this->selectedDate !== '') {
            $selected = Carbon::parse($this->selectedDate);
            $modalTitle = self::WEEKDAYS[$selected->dayOfWeekIso].', '.$selected->day.' '.self::MONTHS[$selected->month].' '.$selected->year;

            $modalAgendas = $dayEventsByDate[$this->selectedDate]
                ?? $this->agendasOnDate($user, $this->selectedDate);
        } elseif ($this->quickList === 'upcoming') {
            $modalTitle = 'Agenda 7 Hari ke Depan';
            $modalAgendas = $this->filteredQuery($user)
                ->pendingUpcoming(7)
                ->orderBy('start_date')
                ->orderByRaw('start_time is null')
                ->orderBy('start_time')
                ->get();
        } elseif ($this->quickList === 'overdue') {
            $modalTitle = 'Agenda Terlambat';
            $modalAgendas = $this->filteredQuery($user)
                ->pendingOverdue()
                ->orderBy('start_date')
                ->orderByRaw('start_time is null')
                ->orderBy('start_time')
                ->get();
        }

        $visible = Agenda::query()->visibleTo($user);
        $today = Wib::now()->toDateString();
        $todayTotal = (clone $visible)
            ->activeOn($today)
            ->where('status', '!=', Agenda::STATUS_CANCELLED)
            ->count();
        $todayCompleted = (clone $visible)
            ->activeOn($today)
            ->where('status', Agenda::STATUS_COMPLETED)
            ->count();

        $nextRealization = (clone $visible)
            ->pending()
            ->where('category', Agenda::CATEGORY_REALISASI_ANGGARAN)
            ->where('start_date', '>=', Wib::now()->toDateString())
            ->orderBy('start_date')
            ->orderByRaw('start_time is null')
            ->orderBy('start_time')
            ->first();

        $canManage = $user->isAgendaManager() && $user->can('update_agenda');
        $activeFilterCount = (int) ($this->q !== '')
            + (int) ($this->category !== '')
            + (int) ($this->status !== '')
            + (int) ($this->assignee !== '');

        $completionAgenda = $this->completionOpen && $this->completingId !== null
            ? Agenda::query()->find($this->completingId)
            : null;

        $shareAgenda = $this->shareOpen && $this->shareAgendaId !== null
            ? Agenda::query()->find($this->shareAgendaId)
            : null;

        return view('livewire.agenda.agenda-index', [
            'weeks' => $weeks,
            'weekdayLabels' => self::WEEKDAY_SHORT,
            'monthLabel' => self::MONTHS[$monthStart->month].' '.$monthStart->year,
            'monthNames' => self::MONTHS,
            'monthAgendaCount' => $monthAgendaCount,
            'monthList' => $monthList,
            'today' => Wib::now()->toDateString(),
            'showFilters' => $this->showFilters,
            'activeFilterCount' => $activeFilterCount,
            'categories' => Agenda::CATEGORIES,
            'statuses' => Agenda::STATUSES,
            'summary' => [
                'today' => $todayTotal,
                'today_completed' => $todayCompleted,
                'today_pending' => $todayTotal - $todayCompleted,
                'upcoming' => (clone $visible)->pendingUpcoming(7)->count(),
                'overdue' => (clone $visible)->pendingOverdue()->count(),
            ],
            'nextRealization' => $nextRealization,
            'assigneeOptions' => $user->isAgendaManager()
                ? User::query()
                    ->agendaAssignable()
                    ->orderBy('firstname')
                    ->orderBy('lastname')
                    ->get(['id', 'firstname', 'lastname', 'username'])
                : collect(),
            'canCreate' => $user->can('create_agenda') && $user->isAgendaManager(),
            'canManage' => $canManage,
            'canDelete' => $user->can('delete_agenda') && $user->isAgendaManager(),
            'showModal' => $showModal,
            'modalTitle' => $modalTitle,
            'modalAgendas' => $modalAgendas,
            'completionAgenda' => $completionAgenda,
            'shareAgenda' => $shareAgenda,
        ]);
    }

    private function newShareToken(): string
    {
        do {
            $token = Str::random(64);
        } while (Agenda::withTrashed()->where('share_token', $token)->exists());

        return $token;
    }

    /**
     * @return Collection<int, Agenda>
     */
    private function agendasOnDate(User $user, string $date): Collection
    {
        return $this->filteredQuery($user)
            ->where('start_date', '<=', $date)
            ->where(function (Builder $query) use ($date): void {
                $query->where(function (Builder $query) use ($date): void {
                    $query->whereNull('end_date')->where('start_date', $date);
                })->orWhere('end_date', '>=', $date);
            })
            ->orderByRaw('start_time is null')
            ->orderBy('start_time')
            ->orderBy('title')
            ->get();
    }

    private function shiftMonth(int $delta): void
    {
        $this->month = $this->monthStart()->addMonthsNoOverflow($delta)->format('Y-m');
        $this->closeModal();
    }

    private function hasActiveFilters(): bool
    {
        return $this->q !== ''
            || $this->category !== ''
            || $this->status !== ''
            || $this->assignee !== '';
    }

    private function monthStart(): Carbon
    {
        if (preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $this->month) !== 1) {
            return Wib::now()->startOfMonth();
        }

        return Carbon::parse($this->month.'-01')->startOfMonth();
    }

    /**
     * @return Builder<Agenda>
     */
    private function filteredQuery(User $user): Builder
    {
        $query = Agenda::query()
            ->visibleTo($user)
            ->with(['assignees:id,firstname,lastname,username', 'related']);

        if ($this->q !== '') {
            $term = '%'.$this->q.'%';

            $query->where(function (Builder $query) use ($term): void {
                $query
                    ->where('title', 'like', $term)
                    ->orWhere('description', 'like', $term)
                    ->orWhere('location', 'like', $term)
                    ->orWhere('pic', 'like', $term);
            });
        }

        if (array_key_exists($this->category, Agenda::CATEGORIES)) {
            $query->where('category', $this->category);
        }

        if (array_key_exists($this->status, Agenda::STATUSES)) {
            $query->where('status', $this->status);
        }

        if ($this->assignee !== '') {
            $query->whereHas('assignees', function (Builder $query): void {
                $query->where('users.id', $this->assignee);
            });
        }

        return $query;
    }
}
