<?php

namespace App\Livewire\Operations;

use App\Livewire\Concerns\HandlesPageSelection;
use App\Models\Agenda;
use App\Models\ObWorkReport;
use App\Models\User;
use App\Support\AdminActivity;
use App\Support\ImageUpload;
use App\Support\Wib;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Laporan Facility Care')]
class ObReportsIndex extends Component
{
    use WithFileUploads;
    use HandlesPageSelection;
    use WithPagination;

    public const REPORT_TYPES = [
        'task' => 'Pekerjaan',
        'complaint' => 'Pengaduan',
    ];

    public const CATEGORIES = [
        'kebersihan' => 'Kebersihan',
        'pemeliharaan' => 'Pemeliharaan',
        'konsumsi' => 'Konsumsi',
        'keamanan' => 'Keamanan',
        'administrasi' => 'Administrasi',
        'lainnya' => 'Lainnya',
    ];

    #[Url]
    public string $q = '';

    #[Url]
    public string $status = '';

    #[Url]
    public string $type = '';

    #[Url]
    public string $category = '';

    #[Url]
    public string $assignedTo = '';

    #[Url]
    public string $reportId = '';

    #[Url]
    public string $sort = 'report_date';

    #[Url]
    public string $direction = 'desc';

    public bool $formOpen = false;

    public bool $completionOpen = false;

    #[Locked]
    public ?string $completingId = null;

    public string $completingTask = '';

    public string $completionNotes = '';

    #[Locked]
    public ?string $editingId = null;

    public ?string $editingPhotoUrl = null;

    /** @var array<string, mixed> */
    public array $form = [];

    public $photo = null;

    public string $flashMessage = '';

    public string $flashType = 'success';

    /** @var array<int, string> */
    public array $selected = [];

    public bool $selectPage = false;

    /** @var array<int, string> */
    public array $pageIds = [];

    public function mount(): void
    {
        $user = auth()->user();

        abort_unless($user?->can('view_any_facility_care'), 403);

        if ($user->hasRole('staff_ob') && $this->assignedTo === '') {
            $this->assignedTo = $user->getKey();
        }

        $this->resetForm();
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['q', 'status', 'type', 'category', 'assignedTo', 'reportId', 'sort', 'direction'], true)) {
            $this->clearSelection();
            $this->resetPage();
        }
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
        $user = auth()->user();
        abort_unless($user instanceof User && $user->can('delete_facility_care'), 403);
        abort_if($this->selected === [], 403);

        $deleted = 0;

        foreach (ObWorkReport::query()->visibleTo($user)->whereIn('id', $this->selected)->get() as $report) {
            if (! $this->canManageReport($report)) {
                continue;
            }

            if ($report->photo) {
                $report->deletePhoto();
            }

            if ($this->editingId === $report->id) {
                $this->cancelForm();
            }

            $report->delete();
            Agenda::query()->where('related_type', ObWorkReport::class)->where('related_id', $report->getKey())->delete();
            $deleted++;
        }

        $this->clearSelection();

        $this->flashType = 'success';
        $this->flashMessage = $deleted.' laporan berhasil dihapus.';
    }

    public function sortBy(string $column): void
    {
        if (! in_array($column, ['report_date', 'officer_name', 'task', 'location', 'status'], true)) {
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

    public function openCreate(): void
    {
        abort_unless(auth()->user()?->can('create_facility_care'), 403);

        $this->resetForm();
        $this->flashMessage = '';
        $this->formOpen = true;
        $this->dispatch('facility-form-opened');
    }

    public function openEdit(string $id): void
    {
        abort_unless(auth()->user()?->can('update_facility_care'), 403);

        $report = ObWorkReport::query()->findOrFail($id);
        abort_unless($this->canManageReport($report), 403);

        $this->editingId = $report->id;
        $this->editingPhotoUrl = $report->photo_url;
        $this->photo = null;
        $this->form = [
            'report_date' => $report->report_date->format('Y-m-d'),
            'officer_name' => $report->officer_name,
            'location' => $report->location,
            'task' => $report->task,
            'description' => $report->description ?? '',
            'status' => $report->status,
            'report_type' => $report->report_type ?? 'task',
            'category' => $report->category ?? '',
            'assigned_to' => $report->assigned_to ?? '',
        ];
        $this->flashMessage = '';
        $this->formOpen = true;
        $this->dispatch('facility-form-opened');
    }

    public function cancelForm(): void
    {
        $this->resetValidation();
        $this->resetForm();
        $this->formOpen = false;
    }

    public function save(): void
    {
        $user = auth()->user();
        $isEditing = $this->editingId !== null;

        abort_unless($user?->can($isEditing ? 'update_facility_care' : 'create_facility_care'), 403);

        $report = $isEditing
            ? ObWorkReport::query()->findOrFail($this->editingId)
            : new ObWorkReport;

        if ($isEditing) {
            abort_unless($this->canManageReport($report), 403);
        }

        $this->form['assigned_to'] = $this->form['assigned_to'] ?: null;

        $validated = $this->validate([
            'form.report_date' => ['required', 'date', 'before_or_equal:'.Wib::now()->toDateString()],
            'form.officer_name' => ['required', 'string', 'max:255'],
            'form.location' => ['required', 'string', 'max:255'],
            'form.task' => ['required', 'string', 'max:255'],
            'form.description' => ['nullable', 'string', 'max:2000'],
            'form.status' => ['required', 'in:pending,in_progress,completed'],
            'form.report_type' => ['required', Rule::in(array_keys(self::REPORT_TYPES))],
            'form.category' => ['nullable', Rule::in(array_keys(self::CATEGORIES))],
            'form.assigned_to' => ['nullable', 'uuid', 'exists:users,id'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,webp,png', 'max:4096'],
        ]);

        $assigneeId = $validated['form']['assigned_to'] ?? null;

        if ($assigneeId !== null && $assigneeId !== '') {
            $isAssignable = User::query()->facilityAssignable()->whereKey($assigneeId)->exists();

            if (! $isAssignable) {
                $this->addError('form.assigned_to', 'Petugas yang dipilih tidak dapat ditugaskan.');

                return;
            }
        }

        $data = $validated['form'];
        $data['description'] = $data['description'] ?: null;
        $data['category'] = $data['category'] ?: null;
        $data['assigned_to'] = $assigneeId !== '' ? $assigneeId : null;

        if (! $isEditing) {
            if (! $user->hasAnyRole(['super_admin', 'admin'])) {
                $data['officer_name'] = $user->name ?? $data['officer_name'];
            }

            $data['users_id'] = $user->getKey();
            $data['status'] = 'pending';
        } elseif (! $user->isFacilityManager()) {
            $data['status'] = $report->status;
        }

        if ($isEditing && $user->isFacilityManager() && ($data['status'] ?? null) === 'completed' && $report->status !== 'completed') {
            $data['completed_at'] = Wib::now();
            $data['completed_by'] = $user->getKey();
        }

        if ($this->photo) {
            if ($report->photo) {
                $report->deletePhoto();
            }

            $data['photo'] = ImageUpload::store($this->photo, 'ob-reports', 'local', 1600);
        }

        $report->fill($data)->save();

        AdminActivity::log(
            $isEditing ? 'updated' : 'created',
            $isEditing ? 'Laporan Facility Care diperbarui' : 'Laporan Facility Care dibuat',
            $report,
            ['task' => $report->task, 'assigned_to' => $report->assigned_to],
        );

        $this->flashType = 'success';
        $this->flashMessage = $isEditing ? 'Laporan berhasil diperbarui.' : 'Laporan berhasil ditambahkan.';
        $this->resetValidation();
        $this->resetForm();
        $this->formOpen = false;
    }

    public function openComplete(string $id): void
    {
        $user = auth()->user();

        abort_unless($user instanceof User, 403);

        $report = ObWorkReport::query()->findOrFail($id);

        abort_unless($report->canBeCompletedBy($user), 403);

        $this->completingId = $report->getKey();
        $this->completingTask = $report->task;
        $this->completionNotes = '';
        $this->resetValidation();
        $this->completionOpen = true;
    }

    public function cancelComplete(): void
    {
        $this->completionOpen = false;
        $this->completingId = null;
        $this->completingTask = '';
        $this->completionNotes = '';
        $this->resetValidation();
    }

    public function confirmComplete(): void
    {
        $user = auth()->user();

        abort_unless($user instanceof User, 403);
        abort_unless($this->completingId !== null, 403);

        $report = ObWorkReport::query()->findOrFail($this->completingId);

        abort_unless($report->canBeCompletedBy($user), 403);

        $validated = $this->validate([
            'completionNotes' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'completionNotes.required' => 'Catatan penyelesaian wajib diisi.',
            'completionNotes.min' => 'Catatan penyelesaian minimal 3 karakter.',
            'completionNotes.max' => 'Catatan penyelesaian maksimal 1000 karakter.',
        ]);

        $this->markCompleted($report, $user, trim($validated['completionNotes']));

        $this->flashType = 'success';
        $this->flashMessage = 'Laporan "'.$report->task.'" berhasil diselesaikan.';
        $this->cancelComplete();
    }

    /**
     * Direct completion kept for callers that do not need completion notes.
     */
    public function complete(string $id): void
    {
        $user = auth()->user();

        abort_unless($user instanceof User, 403);

        $report = ObWorkReport::query()->findOrFail($id);

        abort_unless($report->canBeCompletedBy($user), 403);

        $this->markCompleted($report, $user);

        $this->flashType = 'success';
        $this->flashMessage = 'Laporan "'.$report->task.'" ditandai selesai.';
    }

    private function markCompleted(ObWorkReport $report, User $user, ?string $notes = null): void
    {
        $report->forceFill([
            'status' => 'completed',
            'completed_at' => Wib::now(),
            'completed_by' => $user->getKey(),
            'completion_notes' => $notes,
        ])->save();

        AdminActivity::log('completed', 'Laporan Facility Care diselesaikan', $report, [
            'task' => $report->task,
            'assigned_to' => $report->assigned_to,
            'completion_notes' => $notes,
        ]);
    }

    public function delete(string $id): void
    {
        $user = auth()->user();
        abort_unless($user?->can('delete_facility_care'), 403);

        $report = ObWorkReport::query()->findOrFail($id);
        abort_unless($this->canManageReport($report), 403);

        if ($report->photo) {
            $report->deletePhoto();
        }

        AdminActivity::log('deleted', 'Laporan Facility Care dihapus', $report, [
            'task' => $report->task,
        ]);

        $report->delete();
        Agenda::query()->where('related_type', ObWorkReport::class)->where('related_id', $report->getKey())->delete();

        if ($this->editingId === $id) {
            $this->cancelForm();
        }

        $this->flashType = 'success';
        $this->flashMessage = 'Laporan berhasil dihapus.';
    }

    public function resetFilters(): void
    {
        $this->reset(['q', 'status', 'type', 'category', 'assignedTo', 'reportId']);
        $this->clearSelection();
        $this->resetPage();
    }

    public function render()
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        $query = ObWorkReport::query()
            ->visibleTo($user)
            ->when($this->q !== '', function ($query) {
                $term = '%'.$this->q.'%';
                $query->where(fn ($query) => $query
                    ->where('officer_name', 'like', $term)
                    ->orWhere('location', 'like', $term)
                    ->orWhere('task', 'like', $term)
                    ->orWhere('description', 'like', $term));
            })
            ->when($this->status !== '', fn ($query) => $query->where('status', $this->status))
            ->when($this->type !== '', fn ($query) => $query->where('report_type', $this->type))
            ->when($this->category !== '', fn ($query) => $query->where('category', $this->category))
            ->when($this->assignedTo !== '', fn ($query) => $query->where('assigned_to', $this->assignedTo))
            ->when($this->reportId !== '', fn ($query) => $query->whereKey($this->reportId));

        $sort = in_array($this->sort, ['report_date', 'officer_name', 'task', 'location', 'status'], true) ? $this->sort : 'report_date';
        $direction = in_array($this->direction, ['asc', 'desc'], true) ? $this->direction : 'desc';

        $reports = $query
            ->with(['assignee:id,firstname,lastname,username', 'completedBy:id,firstname,lastname,username'])
            ->orderBy($sort, $direction)
            ->orderByDesc('created_at')
            ->paginate(10);

        $this->pageIds = $reports->getCollection()->map(fn ($report): string => (string) $report->id)->all();

        $assigneeOptions = User::query()
            ->facilityAssignable()
            ->orderBy('firstname')
            ->orderBy('lastname')
            ->get(['id', 'firstname', 'lastname', 'username']);

        return view('livewire.operations.ob-reports-index', [
            'reports' => $reports,
            'reportTypes' => self::REPORT_TYPES,
            'categories' => self::CATEGORIES,
            'assigneeOptions' => $assigneeOptions,
            'officerOptions' => $assigneeOptions,
            'canChooseOfficer' => $user->hasAnyRole(['super_admin', 'admin']),
        ]);
    }

    private function canManageReport(ObWorkReport $report): bool
    {
        $user = auth()->user();

        if (! $user instanceof User) {
            return false;
        }

        return $report->canBeManagedBy($user);
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->editingPhotoUrl = null;
        $this->photo = null;
        $this->form = [
            'report_date' => Wib::now()->toDateString(),
            'officer_name' => auth()->user()?->name ?? '',
            'location' => '',
            'task' => '',
            'description' => '',
            'status' => 'pending',
            'report_type' => 'task',
            'category' => 'kebersihan',
            'assigned_to' => '',
        ];
    }
}
