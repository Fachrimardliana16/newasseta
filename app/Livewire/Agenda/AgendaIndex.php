<?php

namespace App\Livewire\Agenda;

use App\Models\Agenda;
use App\Models\User;
use App\Support\AdminActivity;
use App\Support\Wib;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Agenda & Kegiatan')]
class AgendaIndex extends Component
{
    use WithPagination;

    #[Url]
    public string $q = '';

    #[Url]
    public string $category = '';

    #[Url]
    public string $status = '';

    #[Url]
    public string $period = 'month';

    #[Url]
    public string $assignee = '';

    #[Url]
    public string $sort = 'start_date';

    #[Url]
    public string $direction = 'asc';

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('view_any_agenda'), 403);
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['q', 'category', 'status', 'period', 'assignee'], true)) {
            $this->resetPage();
        }
    }

    public function sortBy(string $column): void
    {
        if (! in_array($column, ['start_date', 'title', 'category', 'status', 'priority'], true)) {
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

    public function setPeriod(string $period): void
    {
        if (! in_array($period, $this->periods(), true)) {
            return;
        }

        $this->period = $period;
        $this->resetPage();
    }

    public function focusCategory(string $category): void
    {
        if (! array_key_exists($category, Agenda::CATEGORIES)) {
            return;
        }

        $this->category = $category;
        $this->status = '';
        $this->period = 'all';
        $this->assignee = '';
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset('q', 'category', 'status', 'period', 'assignee');
        $this->resetPage();
    }

    public function complete(string $id): void
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        $agenda = Agenda::query()->findOrFail($id);

        abort_unless($agenda->canBeCompletedBy($user), 403);

        $agenda->forceFill([
            'status' => Agenda::STATUS_COMPLETED,
            'updated_by' => $user->getKey(),
        ])->save();

        AdminActivity::log('completed', 'Agenda ditandai selesai', $agenda, [
            'title' => $agenda->title,
            'start_date' => $agenda->start_date->toDateString(),
        ]);

        $this->flashType = 'success';
        $this->flashMessage = 'Agenda "'.$agenda->title.'" ditandai selesai.';
    }

    public function reopen(string $id): void
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        $agenda = Agenda::query()->findOrFail($id);

        abort_unless($agenda->canBeCompletedBy($user), 403);

        $agenda->forceFill([
            'status' => Agenda::STATUS_PLANNED,
            'updated_by' => $user->getKey(),
        ])->save();

        AdminActivity::log('reopened', 'Agenda dibuka kembali', $agenda, [
            'title' => $agenda->title,
            'start_date' => $agenda->start_date->toDateString(),
        ]);

        $this->flashType = 'success';
        $this->flashMessage = 'Agenda "'.$agenda->title.'" dibuka kembali.';
    }

    public function delete(string $id): void
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        abort_unless($user->can('view_all_agenda') && $user->can('delete_agenda'), 403);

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
            ]);
        }

        $agenda->forceFill(['deleted_by' => $user->getKey()])->saveQuietly();
        $agenda->delete();

        $this->flashType = 'success';
        $this->flashMessage = 'Agenda "'.$agenda->title.'" berhasil dihapus.';
    }

    public function render()
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        $query = Agenda::query()->visibleTo($user);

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

        $this->applyPeriod($query);

        $sort = in_array($this->sort, ['start_date', 'title', 'category', 'status', 'priority'], true)
            ? $this->sort
            : 'start_date';
        $direction = $this->direction === 'desc' ? 'desc' : 'asc';

        $records = $query
            ->with(['assignees:id,firstname,lastname,username', 'related'])
            ->orderBy($sort, $direction)
            ->orderByRaw('start_time is null')
            ->orderBy('start_time')
            ->paginate(12);

        $visible = Agenda::query()->visibleTo($user);

        $nextRealization = (clone $visible)
            ->pending()
            ->where('category', Agenda::CATEGORY_REALISASI_ANGGARAN)
            ->where('start_date', '>=', Wib::now()->toDateString())
            ->orderBy('start_date')
            ->orderByRaw('start_time is null')
            ->orderBy('start_time')
            ->first();

        $canManage = $user->can('view_all_agenda') && $user->can('update_agenda');

        return view('livewire.agenda.agenda-index', [
            'records' => $records,
            'categories' => Agenda::CATEGORIES,
            'statuses' => Agenda::STATUSES,
            'periodOptions' => $this->periodOptions(),
            'summary' => [
                'today' => (clone $visible)->pendingToday()->count(),
                'upcoming' => (clone $visible)->pendingUpcoming(7)->count(),
                'overdue' => (clone $visible)->pendingOverdue()->count(),
            ],
            'nextRealization' => $nextRealization,
            'assigneeOptions' => $user->can('view_all_agenda')
                ? User::query()
                    ->agendaAssignable()
                    ->orderBy('firstname')
                    ->orderBy('lastname')
                    ->get(['id', 'firstname', 'lastname', 'username'])
                : collect(),
            'canCreate' => $user->can('create_agenda') && $user->can('view_all_agenda'),
            'canManage' => $canManage,
            'canDelete' => $user->can('delete_agenda') && $user->can('view_all_agenda'),
        ]);
    }

    /**
     * @return array<int, string>
     */
    private function periods(): array
    {
        return ['today', 'week', 'overdue', 'month', 'all'];
    }

    /**
     * @return array<string, string>
     */
    private function periodOptions(): array
    {
        return [
            'today' => 'Hari Ini',
            'week' => '7 Hari ke Depan',
            'overdue' => 'Terlambat',
            'month' => 'Bulan Ini',
            'all' => 'Semua',
        ];
    }

    /**
     * @param  Builder<Agenda>  $query
     */
    private function applyPeriod(Builder $query): void
    {
        match ($this->period) {
            'today' => $query->activeOn(Wib::now()),
            'week' => $query->whereBetween('start_date', [
                Wib::now()->toDateString(),
                Wib::now()->addDays(6)->toDateString(),
            ]),
            'overdue' => $query->pendingOverdue(),
            'month' => $query->whereBetween('start_date', [
                Wib::now()->startOfMonth()->toDateString(),
                Wib::now()->endOfMonth()->toDateString(),
            ]),
            default => null,
        };
    }
}
