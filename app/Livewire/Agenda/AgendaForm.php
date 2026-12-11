<?php

namespace App\Livewire\Agenda;

use App\Models\Agenda;
use App\Models\User;
use App\Support\AdminActivity;
use App\Support\AgendaRecurrence;
use App\Support\Wib;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Form Agenda')]
class AgendaForm extends Component
{
    #[Locked]
    public ?Agenda $agenda = null;

    /**
     * @var array<string, mixed>
     */
    public array $form = [];

    /**
     * @var array<int, string>
     */
    public array $assignees = [];

    public string $assigneeSearch = '';

    public function mount(?Agenda $agenda = null): void
    {
        $this->agenda = $agenda?->exists ? $agenda : null;

        $user = auth()->user();

        abort_unless(
            $user instanceof User
                && $user->isAgendaManager()
                && $user->can($this->agenda ? 'update_agenda' : 'create_agenda'),
            403,
        );

        $this->form = [
            'title' => $this->agenda?->title ?? '',
            'category' => $this->agenda?->category ?? 'agenda',
            'description' => $this->agenda?->description ?? '',
            'location' => $this->agenda?->location ?? '',
            'pic' => $this->agenda?->pic ?? '',
            'start_date' => $this->agenda?->start_date?->toDateString() ?? $this->defaultStartDate(),
            'end_date' => $this->agenda?->end_date?->toDateString() ?? '',
            'start_time' => $this->agenda?->start_time !== null ? substr($this->agenda->start_time, 0, 5) : '',
            'end_time' => $this->agenda?->end_time !== null ? substr($this->agenda->end_time, 0, 5) : '',
            'status' => $this->agenda?->status ?? Agenda::STATUS_PLANNED,
            'priority' => $this->agenda?->priority ?? 'normal',
            'reminder_days' => $this->agenda?->reminder_days ?? 1,
            'recurrence' => $this->agenda?->recurrence ?? Agenda::RECURRENCE_NONE,
            'recurrence_interval' => $this->agenda?->recurrence_interval ?? 1,
            'recurrence_unit' => $this->agenda?->recurrence_unit ?? 'week',
            'recurrence_until' => $this->agenda?->recurrence_until?->toDateString() ?? '',
        ];

        if ($this->agenda !== null) {
            $loaded = $this->agenda->assignees()->pluck('users.id')->map(fn ($id): string => (string) $id)->all();
            $assignable = User::query()
                ->agendaAssignable()
                ->whereIn('id', $loaded)
                ->pluck('id')
                ->map(fn ($id): string => (string) $id)
                ->all();

            $this->assignees = array_values(array_intersect($loaded, $assignable));
        } else {
            $this->assignees = [];
        }
    }

    public function save()
    {
        $user = auth()->user();

        abort_unless(
            $user instanceof User
                && $user->isAgendaManager()
                && $user->can($this->agenda ? 'update_agenda' : 'create_agenda'),
            403,
        );

        $this->validate([
            'form.title' => ['required', 'string', 'max:180'],
            'form.category' => ['required', Rule::in(array_keys(Agenda::CATEGORIES))],
            'form.description' => ['nullable', 'string', 'max:2000'],
            'form.location' => ['nullable', 'string', 'max:255'],
            'form.pic' => ['nullable', 'string', 'max:255'],
            'form.start_date' => ['required', 'date'],
            'form.end_date' => ['nullable', 'date', 'after_or_equal:form.start_date'],
            'form.start_time' => ['nullable', 'date_format:H:i'],
            'form.end_time' => ['nullable', 'date_format:H:i'],
            'form.status' => ['required', Rule::in(array_keys(Agenda::STATUSES))],
            'form.priority' => ['required', Rule::in(array_keys(Agenda::PRIORITIES))],
            'form.reminder_days' => ['required', 'integer', 'min:0', 'max:365'],
            'form.recurrence' => ['required', Rule::in(array_keys(Agenda::RECURRENCES))],
            'form.recurrence_interval' => ['nullable', 'integer', 'min:1', 'max:365', 'required_if:form.recurrence,custom'],
            'form.recurrence_unit' => ['nullable', Rule::in(array_keys(Agenda::RECURRENCE_UNITS)), 'required_if:form.recurrence,custom'],
            'form.recurrence_until' => ['nullable', 'date', 'after:form.start_date', Rule::requiredIf(fn (): bool => ($this->form['recurrence'] ?? Agenda::RECURRENCE_NONE) !== Agenda::RECURRENCE_NONE)],
            'assignees' => ['array', 'max:50'],
            'assignees.*' => ['uuid', 'distinct', 'exists:users,id'],
        ], [
            'form.title.required' => 'Judul agenda wajib diisi.',
            'form.title.max' => 'Judul agenda maksimal 180 karakter.',
            'form.category.required' => 'Kategori wajib dipilih.',
            'form.start_date.required' => 'Tanggal mulai wajib diisi.',
            'form.end_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'form.status.required' => 'Status wajib dipilih.',
            'form.priority.required' => 'Prioritas wajib dipilih.',
            'form.reminder_days.required' => 'Pengingat (hari) wajib diisi.',
            'form.reminder_days.max' => 'Pengingat maksimal 365 hari.',
            'form.recurrence_until.required' => 'Tanggal berakhir pengulangan wajib diisi.',
            'form.recurrence_until.after' => 'Tanggal berakhir pengulangan harus setelah tanggal mulai.',
            'form.recurrence_interval.required_if' => 'Interval pengulangan wajib diisi.',
            'form.recurrence_interval.max' => 'Interval pengulangan maksimal 365.',
            'form.recurrence_unit.required_if' => 'Satuan pengulangan wajib dipilih.',
            'assignees.*.exists' => 'Pengguna yang dipilih tidak valid.',
        ]);

        $this->assignees = array_values(array_unique(array_filter($this->assignees)));

        if ($this->assignees !== []
            && User::query()->agendaAssignable()->whereIn('id', $this->assignees)->count() !== count($this->assignees)) {
            $this->addError('assignees', 'Penugasan hanya dapat diberikan kepada staff.');

            return;
        }

        if ($this->form['start_time'] && $this->form['end_time']) {
            $start = Carbon::parse($this->form['start_date'].' '.$this->form['start_time']);
            $endDate = $this->form['end_date'] ?: $this->form['start_date'];
            $end = Carbon::parse($endDate.' '.$this->form['end_time']);

            if ($end->lt($start)) {
                $this->addError('form.end_time', 'Waktu selesai tidak boleh sebelum waktu mulai.');

                return;
            }
        }

        $wasExisting = $this->agenda !== null;
        $recurrence = $this->form['recurrence'];
        $recurrenceUntil = $recurrence !== Agenda::RECURRENCE_NONE
            ? $this->blankToNull($this->form['recurrence_until'])
            : null;
        $occurrenceDates = [];

        if (! $wasExisting && $recurrence !== Agenda::RECURRENCE_NONE) {
            $occurrenceDates = AgendaRecurrence::dates(
                Carbon::parse($this->form['start_date']),
                $recurrence,
                (int) ($this->form['recurrence_interval'] ?? 1),
                (string) ($this->form['recurrence_unit'] ?? 'day'),
                Carbon::parse((string) $recurrenceUntil),
                AgendaRecurrence::MAX_OCCURRENCES + 1,
            );

            if (count($occurrenceDates) > AgendaRecurrence::MAX_OCCURRENCES) {
                $this->addError(
                    'form.recurrence_until',
                    'Rentang pengulangan menghasilkan lebih dari '.AgendaRecurrence::MAX_OCCURRENCES.' agenda. Perpendek tanggal berakhir.',
                );

                return;
            }
        }

        $interval = $recurrence === 'custom' ? (int) ($this->form['recurrence_interval'] ?? 1) : 1;
        $unit = $recurrence === 'custom'
            ? (string) ($this->form['recurrence_unit'] ?? 'day')
            : match ($recurrence) {
                'daily' => 'day',
                'weekly', 'biweekly' => 'week',
                'monthly' => 'month',
                'yearly' => 'year',
                default => 'day',
            };

        $data = [
            'title' => trim($this->form['title']),
            'category' => $this->form['category'],
            'description' => $this->blankToNull($this->form['description']),
            'location' => $this->blankToNull($this->form['location']),
            'pic' => $this->blankToNull($this->form['pic']),
            'start_date' => $this->form['start_date'],
            'end_date' => $this->blankToNull($this->form['end_date']),
            'start_time' => $this->blankToNull($this->form['start_time']),
            'end_time' => $this->blankToNull($this->form['end_time']),
            'status' => $this->form['status'],
            'priority' => $this->form['priority'],
            'reminder_days' => (int) $this->form['reminder_days'],
            'recurrence' => $recurrence,
            'recurrence_interval' => $interval,
            'recurrence_unit' => $unit,
            'recurrence_until' => $recurrenceUntil,
        ];

        if ($wasExisting) {
            $data['updated_by'] = auth()->id();
        } else {
            $data['created_by'] = auth()->id();
            $data['updated_by'] = auth()->id();
        }

        $agenda = $this->agenda ?? new Agenda;

        DB::transaction(function () use ($agenda, $data, $wasExisting, $recurrence, $occurrenceDates): void {
            $agenda->fill($data)->save();
            $agenda->assignees()->sync($this->assignees);
            Agenda::bumpDashboardVersion();

            if (! $wasExisting && $recurrence !== Agenda::RECURRENCE_NONE) {
                $this->createRecurrenceChildren($agenda, $occurrenceDates);
            }
        });

        AdminActivity::log(
            $wasExisting ? 'updated' : 'created',
            $wasExisting ? 'Agenda diperbarui' : 'Agenda dibuat',
            $agenda,
            [
                'title' => $agenda->title,
                'category' => $agenda->category,
                'start_date' => $agenda->start_date->toDateString(),
                'assignees' => count($this->assignees),
                'recurrence' => $recurrence,
                'occurrences' => count($occurrenceDates),
            ],
        );

        session()->flash('status', $wasExisting ? 'Agenda berhasil diperbarui.' : 'Agenda berhasil ditambahkan.');

        return redirect()->route('app.agenda.index', [
            'month' => $agenda->start_date->format('Y-m'),
            'date' => $agenda->start_date->toDateString(),
        ]);
    }

    public function render()
    {
        $assignableUsers = User::query()
            ->agendaAssignable()
            ->with('roles:id,name')
            ->orderBy('firstname')
            ->orderBy('lastname')
            ->get(['id', 'firstname', 'lastname', 'username']);

        $selectedById = $assignableUsers->keyBy('id');
        $selected = collect($this->assignees)
            ->map(fn (string $id) => $selectedById->get($id))
            ->filter()
            ->values();

        $search = trim($this->assigneeSearch);
        $results = $assignableUsers->reject(fn (User $user): bool => in_array($user->getKey(), $this->assignees, true));

        if ($search !== '') {
            $needle = mb_strtolower($search);

            $results = $results->filter(fn (User $user): bool => str_contains(
                mb_strtolower($user->name.' '.$user->username),
                $needle,
            ));
        }

        return view('livewire.agenda.agenda-form', [
            'categories' => Agenda::CATEGORIES,
            'statuses' => Agenda::STATUSES,
            'priorities' => Agenda::PRIORITIES,
            'recurrences' => Agenda::RECURRENCES,
            'recurrenceUnits' => Agenda::RECURRENCE_UNITS,
            'assigneeSelected' => $selected,
            'assigneeResults' => $results->take(8)->values(),
            'assigneeSearchActive' => $search !== '',
        ]);
    }

    public function addAssignee(string $id): void
    {
        if (! in_array($id, $this->assignees, true)
            && User::query()->agendaAssignable()->whereKey($id)->exists()) {
            $this->assignees[] = $id;
        }

        $this->assigneeSearch = '';
    }

    public function removeAssignee(string $id): void
    {
        $this->assignees = array_values(array_filter(
            $this->assignees,
            fn (string $value): bool => $value !== $id,
        ));
    }

    /**
     * @param  array<int, Carbon>  $dates
     */
    private function createRecurrenceChildren(Agenda $parent, array $dates): void
    {
        $durationDays = $parent->end_date !== null
            ? (int) $parent->start_date->diffInDays($parent->end_date)
            : null;

        foreach ($dates as $date) {
            $child = Agenda::query()->create([
                'title' => $parent->title,
                'category' => $parent->category,
                'description' => $parent->description,
                'location' => $parent->location,
                'pic' => $parent->pic,
                'start_date' => $date->toDateString(),
                'end_date' => $durationDays !== null
                    ? $date->copy()->addDays($durationDays)->toDateString()
                    : null,
                'start_time' => $parent->start_time,
                'end_time' => $parent->end_time,
                'status' => Agenda::STATUS_PLANNED,
                'priority' => $parent->priority,
                'reminder_days' => $parent->reminder_days,
                'recurrence' => Agenda::RECURRENCE_NONE,
                'recurrence_interval' => 1,
                'recurrence_unit' => 'day',
                'recurrence_until' => null,
                'recurrence_parent_id' => $parent->getKey(),
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ]);

            $child->assignees()->sync($this->assignees);
            Agenda::bumpDashboardVersion();
        }
    }

    private function blankToNull(mixed $value): mixed
    {
        return $value === '' || $value === null ? null : $value;
    }

    private function defaultStartDate(): string
    {
        $date = (string) request()->query('date', '');

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) === 1 && Carbon::hasFormat($date, 'Y-m-d')) {
            return Carbon::parse($date)->toDateString();
        }

        return Wib::now()->toDateString();
    }
}
