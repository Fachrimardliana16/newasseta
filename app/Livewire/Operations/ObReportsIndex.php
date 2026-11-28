<?php

namespace App\Livewire\Operations;

use App\Models\ObWorkReport;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Laporan Pekerjaan OB')]
class ObReportsIndex extends Component
{
    use WithFileUploads;
    use WithPagination;

    #[Url]
    public string $q = '';

    #[Url]
    public string $status = '';

    public bool $showModal = false;

    public ?string $editingId = null;

    public ?string $editingPhotoUrl = null;

    /** @var array<string, mixed> */
    public array $form = [];

    public $photo = null;

    public string $flashMessage = '';

    public string $flashType = 'success';

    public function mount(): void
    {
        $this->resetForm();
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['q', 'status'], true)) {
            $this->resetPage();
        }
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->flashMessage = '';
        $this->showModal = true;
    }

    public function openEdit(string $id): void
    {
        $report = ObWorkReport::query()->findOrFail($id);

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
        ];
        $this->flashMessage = '';
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetValidation();
        $this->resetForm();
    }

    public function save(): void
    {
        $validated = $this->validate([
            'form.report_date' => ['required', 'date', 'before_or_equal:today'],
            'form.officer_name' => ['required', 'string', 'max:255'],
            'form.location' => ['required', 'string', 'max:255'],
            'form.task' => ['required', 'string', 'max:255'],
            'form.description' => ['nullable', 'string', 'max:2000'],
            'form.status' => ['required', 'in:pending,in_progress,completed'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $data = $validated['form'];
        $data['description'] = $data['description'] ?: null;
        $data['users_id'] = auth()->id();

        $isEditing = $this->editingId !== null;
        $report = $isEditing
            ? ObWorkReport::query()->findOrFail($this->editingId)
            : new ObWorkReport;

        if ($this->photo) {
            if ($report->photo) {
                Storage::disk('public')->delete($report->photo);
            }

            $data['photo'] = $this->photo->store('ob-reports', 'public');
        }

        $report->fill($data)->save();

        $this->flashType = 'success';
        $this->flashMessage = $isEditing ? 'Laporan berhasil diperbarui.' : 'Laporan berhasil ditambahkan.';
        $this->closeModal();
    }

    public function delete(string $id): void
    {
        $report = ObWorkReport::query()->findOrFail($id);

        if ($report->photo) {
            Storage::disk('public')->delete($report->photo);
        }

        $report->delete();
        $this->flashType = 'success';
        $this->flashMessage = 'Laporan berhasil dihapus.';
    }

    public function resetFilters(): void
    {
        $this->reset(['q', 'status']);
        $this->resetPage();
    }

    public function render()
    {
        $reports = ObWorkReport::query()
            ->when($this->q !== '', function ($query) {
                $term = '%'.$this->q.'%';
                $query->where(fn ($query) => $query
                    ->where('officer_name', 'like', $term)
                    ->orWhere('location', 'like', $term)
                    ->orWhere('task', 'like', $term)
                    ->orWhere('description', 'like', $term));
            })
            ->when($this->status !== '', fn ($query) => $query->where('status', $this->status))
            ->orderByDesc('report_date')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('livewire.operations.ob-reports-index', [
            'reports' => $reports,
        ]);
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->editingPhotoUrl = null;
        $this->photo = null;
        $this->form = [
            'report_date' => now()->toDateString(),
            'officer_name' => auth()->user()?->name ?? '',
            'location' => '',
            'task' => '',
            'description' => '',
            'status' => 'pending',
        ];
    }
}
