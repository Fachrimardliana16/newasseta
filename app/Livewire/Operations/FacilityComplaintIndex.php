<?php

namespace App\Livewire\Operations;

use App\Models\ObWorkReport;
use App\Models\User;
use App\Support\ImageUpload;
use App\Support\Wib;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
#[Title('Pengaduan Fasilitas')]
class FacilityComplaintIndex extends Component
{
    use WithFileUploads;

    /** @var array<string, mixed> */
    public array $form = [];

    public $photo = null;

    public string $flashMessage = '';

    public string $flashType = 'success';

    #[Locked]
    public ?ObWorkReport $viewing = null;

    public bool $viewOpen = false;

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('view_any_facility_care'), 403);

        $this->resetForm();
    }

    public function save(): void
    {
        $user = auth()->user();
        abort_unless($user?->can('create_facility_care'), 403);
        $this->form['assigned_to'] = $this->form['assigned_to'] ?: null;

        $validated = $this->validate([
            'form.location' => ['required', 'string', 'max:255'],
            'form.category' => ['required', Rule::in(array_keys(ObReportsIndex::CATEGORIES))],
            'form.task' => ['required', 'string', 'max:255'],
            'form.description' => ['nullable', 'string', 'max:2000'],
            'form.assigned_to' => ['nullable', 'uuid', 'exists:users,id'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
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
        $data['assigned_to'] = $assigneeId !== '' ? $assigneeId : null;
        $data['report_date'] = Wib::now()->toDateString();
        $data['officer_name'] = auth()->user()?->name ?? 'Pengguna';
        $data['report_type'] = 'complaint';
        $data['status'] = 'pending';
        $data['users_id'] = auth()->id();

        if ($this->photo) {
            $data['photo'] = ImageUpload::store($this->photo, 'ob-reports', 'public', 1600);
        }

        ObWorkReport::query()->create($data);

        session()->flash('status', 'Pengaduan fasilitas berhasil dicatat dan sudah masuk ke Laporan Facility Care.');

        $this->redirectRoute('app.ob-reports', ['type' => 'complaint'], navigate: true);
    }

    public function openView(string $id): void
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        $this->viewing = ObWorkReport::query()
            ->visibleTo($user)
            ->where('report_type', 'complaint')
            ->findOrFail($id);

        $this->viewOpen = true;
    }

    public function closeView(): void
    {
        $this->viewOpen = false;
        $this->viewing = null;
    }

    public function resetForm(): void
    {
        $this->form = [
            'location' => '',
            'category' => 'kebersihan',
            'task' => '',
            'description' => '',
            'assigned_to' => '',
        ];
        $this->photo = null;
        $this->resetValidation();
    }

    public function render()
    {
        $user = auth()->user();
        abort_unless($user instanceof User, 403);

        $recentComplaints = ObWorkReport::query()
            ->visibleTo($user)
            ->where('report_type', 'complaint')
            ->latest('report_date')
            ->latest('created_at')
            ->limit(5)
            ->get();

        return view('livewire.operations.facility-complaint-index', [
            'categories' => ObReportsIndex::CATEGORIES,
            'recentComplaints' => $recentComplaints,
            'assigneeOptions' => User::query()->facilityAssignable()->orderBy('firstname')->orderBy('lastname')->get(['id', 'firstname', 'lastname', 'username']),
        ]);
    }
}
