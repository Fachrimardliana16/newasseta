<?php

namespace App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Activitylog\Models\Activity;

#[Layout('layouts.app')]
#[Title('Log Aktivitas')]
class ActivityLogsIndex extends Component
{
    use WithPagination;

    #[Url]
    public string $q = '';

    #[Url]
    public string $log = '';

    #[Url]
    public string $event = '';

    #[Url]
    public string $subject = '';

    #[Url]
    public string $date = '';

    public ?Activity $viewing = null;

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('view_any_activity'), 403);
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['q', 'log', 'event', 'subject', 'date'], true)) {
            $this->resetPage();
        }
    }

    public function openView(int $id): void
    {
        $this->viewing = Activity::query()->with('causer')->findOrFail($id);
    }

    public function closeView(): void
    {
        $this->viewing = null;
    }

    public function resetFilters(): void
    {
        $this->reset(['q', 'log', 'event', 'subject', 'date']);
        $this->resetPage();
    }

    public function render()
    {
        $activities = Activity::query()
            ->with('causer')
            ->when($this->q !== '', function ($query) {
                $term = '%'.$this->q.'%';
                $query->where(fn ($query) => $query
                    ->where('description', 'like', $term)
                    ->orWhere('subject_type', 'like', $term)
                    ->orWhereHasMorph('causer', [\App\Models\User::class], fn ($query) => $query->where('username', 'like', $term)));
            })
            ->when($this->log !== '', fn ($query) => $query->where('log_name', $this->log))
            ->when($this->event !== '', fn ($query) => $query->where('event', $this->event))
            ->when($this->subject !== '', fn ($query) => $query->where('subject_type', $this->subject))
            ->when($this->date !== '', fn ($query) => $query->whereDate('created_at', $this->date))
            ->latest('created_at')
            ->paginate(15);

        $filtersActive = collect([$this->q, $this->log, $this->event, $this->subject, $this->date])
            ->filter(fn ($value) => $value !== '')
            ->count();

        return view('livewire.admin.activity-logs-index', [
            'activities' => $activities,
            'filtersActive' => $filtersActive,
            'logNames' => Activity::query()->whereNotNull('log_name')->distinct()->orderBy('log_name')->pluck('log_name'),
            'events' => Activity::query()->whereNotNull('event')->distinct()->orderBy('event')->pluck('event'),
            'subjects' => Activity::query()->whereNotNull('subject_type')->distinct()->orderBy('subject_type')->pluck('subject_type'),
        ]);
    }
}
