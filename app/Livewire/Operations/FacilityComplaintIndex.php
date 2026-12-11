<?php

namespace App\Livewire\Operations;

use App\Models\ObWorkReport;
use App\Models\User;
use App\Support\AdminActivity;
use App\Support\FacilityReportAssigner;
use App\Support\ImageUpload;
use App\Support\Wib;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Pengaduan Fasilitas')]
class FacilityComplaintIndex extends Component
{
    use WithFileUploads;
    use WithPagination;

    /** @var array<string, mixed> */
    public array $form = [];

    public $photo = null;

    public string $flashMessage = '';

    public string $flashType = 'success';

    #[Locked]
    public ?ObWorkReport $viewing = null;

    public bool $viewOpen = false;

    public string $assignmentFilter = '';

    public string $assigneeDraft = '';

    public string $assignMessage = '';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('view_any_facility_care'), 403);

        $this->resetForm();
    }

    public function save(): void
    {
        $user = auth()->user();
        abort_unless($user?->can('create_facility_care'), 403);

        $validated = $this->validate([
            'form.location' => ['required', 'string', 'max:255'],
            'form.category' => ['required', Rule::in(array_keys(ObReportsIndex::CATEGORIES))],
            'form.task' => ['required', 'string', 'max:255'],
            'form.description' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $data = $validated['form'];
        $data['description'] = $data['description'] ?: null;
        $data['assigned_to'] = null;
        $data['report_date'] = Wib::now()->toDateString();
        $data['officer_name'] = auth()->user()?->name ?? 'Pengguna';
        $data['report_type'] = 'complaint';
        $data['status'] = 'pending';
        $data['users_id'] = auth()->id();

        if ($this->photo) {
            $data['photo'] = ImageUpload::store($this->photo, 'ob-reports', 'public', 1600);
        }

        $report = ObWorkReport::query()->create($data);

        AdminActivity::log('created', 'Pengaduan fasilitas dibuat', $report, [
            'task' => $report->task,
            'location' => $report->location,
            'category' => $report->category,
        ]);

        $this->resetForm();
        $this->resetPage('complaintsPage');
        $this->flashType = 'success';
        $this->flashMessage = 'Pengaduan fasilitas berhasil dicatat. Silakan tugaskan petugas dari daftar di samping.';
    }

    public function openView(string $id): void
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        $query = ObWorkReport::query()
            ->visibleTo($user)
            ->where('report_type', 'complaint');

        if (! $user->isFacilityManager()) {
            $query->where('assigned_to', $user->getKey());
        }

        $this->viewing = $query
            ->with(['assignee', 'completedBy'])
            ->findOrFail($id);

        $this->assigneeDraft = (string) ($this->viewing->assigned_to ?? '');
        $this->assignMessage = '';
        $this->viewOpen = true;
    }

    public function closeView(): void
    {
        $this->viewOpen = false;
        $this->viewing = null;
        $this->assigneeDraft = '';
        $this->assignMessage = '';
        $this->resetValidation('assigneeDraft');
    }

    public function assignViewed(): void
    {
        $user = auth()->user();
        abort_unless(
            $user instanceof User
            && ($user->isFacilityManager() || $user->can('update_facility_care')),
            403,
        );
        abort_if($this->viewing === null, 404);

        $this->assigneeDraft = trim($this->assigneeDraft);

        $this->validate([
            'assigneeDraft' => ['nullable', 'uuid'],
        ], [
            'assigneeDraft.uuid' => 'Petugas yang dipilih tidak valid.',
        ]);

        $report = ObWorkReport::query()
            ->visibleTo($user)
            ->where('report_type', 'complaint')
            ->findOrFail($this->viewing->getKey());

        $assignee = null;

        if ($this->assigneeDraft !== '') {
            $assignee = User::query()->facilityAssignable()->whereKey($this->assigneeDraft)->first();

            if ($assignee === null) {
                $this->addError('assigneeDraft', 'Petugas yang dipilih tidak dapat ditugaskan.');

                return;
            }
        }

        FacilityReportAssigner::assign($report, $assignee);

        $this->viewing = $report->fresh(['assignee', 'completedBy']);
        $this->assigneeDraft = (string) ($report->assigned_to ?? '');
        $this->assignMessage = $assignee !== null
            ? 'Pengaduan ditugaskan kepada '.$assignee->name.'.'
            : 'Penugasan pengaduan dilepas.';
        $this->resetValidation('assigneeDraft');
    }

    public function updatedAssignmentFilter(): void
    {
        $this->resetPage('complaintsPage');
    }

    public function resetForm(): void
    {
        $this->form = [
            'location' => '',
            'category' => 'kebersihan',
            'task' => '',
            'description' => '',
        ];
        $this->photo = null;
        $this->resetValidation();
    }

    public function render()
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        $query = ObWorkReport::query()
            ->visibleTo($user)
            ->where('report_type', 'complaint')
            ->with(['assignee', 'completedBy']);

        if (! $user->isFacilityManager()) {
            $query->where('assigned_to', $user->getKey());
        }

        if ($this->assignmentFilter === 'unassigned') {
            $query->whereNull('assigned_to');
        } elseif ($this->assignmentFilter === 'assigned') {
            $query->whereNotNull('assigned_to');
        }

        $recentComplaints = $query
            ->latest('report_date')
            ->latest('created_at')
            ->paginate(10, ['*'], 'complaintsPage');

        return view('livewire.operations.facility-complaint-index', [
            'categories' => ObReportsIndex::CATEGORIES,
            'recentComplaints' => $recentComplaints,
            'assigneeOptions' => User::query()->facilityAssignable()->orderBy('firstname')->orderBy('lastname')->get(['id', 'firstname', 'lastname', 'username']),
            'canAssignComplaints' => $user->isFacilityManager() || $user->can('update_facility_care'),
        ]);
    }
}
