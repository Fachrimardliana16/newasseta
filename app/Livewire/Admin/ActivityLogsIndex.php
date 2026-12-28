<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\HandlesPageSelection;
use App\Models\User;
use App\Support\AdminActivity;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Activitylog\Models\Activity;

#[Layout('layouts.app')]
#[Title('Log Aktivitas')]
class ActivityLogsIndex extends Component
{
    use HandlesPageSelection;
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

    public bool $searched = false;

    #[Url]
    public string $sort = 'created_at';

    #[Url]
    public string $direction = 'desc';

    /** @var array<int, string> */
    public array $selected = [];

    public bool $selectPage = false;

    /** @var array<int, string> */
    public array $pageIds = [];

    #[Locked]
    public ?Activity $viewing = null;

    public string $flashMessage = '';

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

    public function search(): void
    {
        $this->validate([
            'date' => ['required', 'date'],
        ], [
            'date.required' => 'Pilih tanggal terlebih dahulu untuk menampilkan log.',
        ]);

        $this->searched = true;
        $this->resetPage();
    }

    public function sortBy(string $column): void
    {
        if (! array_key_exists($column, $this->sortableColumns())) {
            return;
        }

        if ($this->sort === $column) {
            $this->direction = $this->direction === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sort = $column;
            $this->direction = 'asc';
        }

        $this->resetPage();
    }

    public function toggleSelectPage(): void
    {
        $this->selectPage = ! $this->selectPage;
        $this->selected = $this->selectPage ? $this->pageIds : [];
    }

    public function clearSelection(): void
    {
        $this->selected = [];
        $this->selectPage = false;
    }

    public function bulkDelete(): void
    {
        abort_unless(auth()->user()?->can('delete_activity'), 403);
        abort_if($this->selected === [], 403);

        $activities = Activity::query()->whereIn('id', $this->selected)->get();

        foreach ($activities as $activity) {
            $activity->delete();
        }

        AdminActivity::log('deleted', 'Log aktivitas dihapus (massal)', null, ['count' => $activities->count()]);
        $this->clearSelection();
        $this->flashMessage = $activities->count().' log aktivitas dihapus.';
    }

    public function openView(int $id): void
    {
        abort_unless(auth()->user()?->can('view_any_activity'), 403);

        $this->viewing = Activity::query()->with('causer')->findOrFail($id);
    }

    public function closeView(): void
    {
        $this->viewing = null;
    }

    public function resetFilters(): void
    {
        $this->reset(['q', 'log', 'event', 'subject', 'date', 'sort', 'direction']);
        $this->searched = false;
        $this->clearSelection();
        $this->resetPage();
    }

    public function render()
    {
        if (! $this->searched) {
            return view('livewire.admin.activity-logs-index', [
                'activities' => collect(),
                'filtersActive' => 0,
                'searched' => false,
                'logNames' => collect(),
                'events' => collect(),
                'subjects' => collect(),
            ]);
        }

        $activities = Activity::query()
            ->with('causer')
            ->when($this->q !== '', function ($query) {
                $term = '%'.$this->q.'%';
                $query->where(fn ($query) => $query
                    ->where('description', 'like', $term)
                    ->orWhere('subject_type', 'like', $term)
                    ->orWhereHasMorph('causer', [User::class], fn ($query) => $query->where('username', 'like', $term)));
            })
            ->when($this->log !== '', fn ($query) => $query->where('log_name', $this->log))
            ->when($this->event !== '', fn ($query) => $query->where('event', $this->event))
            ->when($this->subject !== '', fn ($query) => $query->where('subject_type', $this->subject))
            ->when($this->date !== '', fn ($query) => $query->whereDate('created_at', $this->date));

        $sort = array_key_exists($this->sort, $this->sortableColumns()) ? $this->sort : 'created_at';
        $direction = in_array($this->direction, ['asc', 'desc'], true) ? $this->direction : 'desc';

        $activities = $activities->orderBy($sort, $direction)->paginate(15);

        $this->pageIds = $activities->getCollection()->pluck('id')->map(fn ($id): string => (string) $id)->all();

        $filtersActive = collect([$this->q, $this->log, $this->event, $this->subject, $this->date])
            ->filter(fn ($value) => $value !== '')
            ->count();

        return view('livewire.admin.activity-logs-index', [
            'activities' => $activities,
            'filtersActive' => $filtersActive,
            'searched' => true,
            'logNames' => Activity::query()->whereNotNull('log_name')->distinct()->orderBy('log_name')->pluck('log_name'),
            'events' => Activity::query()->whereNotNull('event')->distinct()->orderBy('event')->pluck('event'),
            'subjects' => Activity::query()->whereNotNull('subject_type')->distinct()->orderBy('subject_type')->pluck('subject_type'),
            'sortable' => $this->sortableColumns(),
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function sortableColumns(): array
    {
        return [
            'log_name' => 'Jenis',
            'event' => 'Event',
            'description' => 'Deskripsi',
            'created_at' => 'Waktu',
        ];
    }
}
