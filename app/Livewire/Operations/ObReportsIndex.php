<?php

namespace App\Livewire\Operations;

use App\Models\ObWorkReport;
use App\Support\ImageUpload;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Laporan Fasility Care')]
class ObReportsIndex extends Component
{
    use WithFileUploads;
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
    public string $sort = 'report_date';

    #[Url]
    public string $direction = 'desc';

    public bool $formOpen = false;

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
        $this->resetForm();
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['q', 'status', 'type', 'category', 'sort', 'direction'], true)) {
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
        abort_unless(auth()->user()?->can('delete_facility_care'), 403);
        abort_if($this->selected === [], 403);

        $deleted = 0;

        foreach (ObWorkReport::query()->whereIn('id', $this->selected)->get() as $report) {
            if ($report->photo) {
                Storage::disk('public')->delete($report->photo);
            }

            if ($this->editingId === $report->id) {
                $this->cancelForm();
            }

            $report->delete();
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
        $this->resetForm();
        $this->flashMessage = '';
        $this->formOpen = true;
        $this->dispatch('facility-form-opened');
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
            'report_type' => $report->report_type ?? 'task',
            'category' => $report->category ?? '',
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
        $validated = $this->validate([
            'form.report_date' => ['required', 'date', 'before_or_equal:today'],
            'form.officer_name' => ['required', 'string', 'max:255'],
            'form.location' => ['required', 'string', 'max:255'],
            'form.task' => ['required', 'string', 'max:255'],
            'form.description' => ['nullable', 'string', 'max:2000'],
            'form.status' => ['required', 'in:pending,in_progress,completed'],
            'form.report_type' => ['required', Rule::in(array_keys(self::REPORT_TYPES))],
            'form.category' => ['nullable', Rule::in(array_keys(self::CATEGORIES))],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $data = $validated['form'];
        $data['description'] = $data['description'] ?: null;
        $data['category'] = $data['category'] ?: null;
        $data['users_id'] = auth()->id();

        $isEditing = $this->editingId !== null;

        if (! $isEditing) {
            $data['officer_name'] = auth()->user()?->name ?? $data['officer_name'];
        }

        $report = $isEditing
            ? ObWorkReport::query()->findOrFail($this->editingId)
            : new ObWorkReport;

        if ($this->photo) {
            if ($report->photo) {
                Storage::disk('public')->delete($report->photo);
            }

            $data['photo'] = ImageUpload::store($this->photo, 'ob-reports', 'public', 1600);
        }

        $report->fill($data)->save();

        $this->flashType = 'success';
        $this->flashMessage = $isEditing ? 'Laporan berhasil diperbarui.' : 'Laporan berhasil ditambahkan.';
        $this->resetValidation();
        $this->resetForm();
        $this->formOpen = false;
    }

    public function delete(string $id): void
    {
        $report = ObWorkReport::query()->findOrFail($id);

        if ($report->photo) {
            Storage::disk('public')->delete($report->photo);
        }

        $report->delete();

        if ($this->editingId === $id) {
            $this->cancelForm();
        }

        $this->flashType = 'success';
        $this->flashMessage = 'Laporan berhasil dihapus.';
    }

    public function resetFilters(): void
    {
        $this->reset(['q', 'status', 'type', 'category']);
        $this->clearSelection();
        $this->resetPage();
    }

    public function render()
    {
        $query = ObWorkReport::query()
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
            ->when($this->category !== '', fn ($query) => $query->where('category', $this->category));

        $sort = in_array($this->sort, ['report_date', 'officer_name', 'task', 'location', 'status'], true) ? $this->sort : 'report_date';
        $direction = in_array($this->direction, ['asc', 'desc'], true) ? $this->direction : 'desc';

        $reports = $query
            ->orderBy($sort, $direction)
            ->orderByDesc('created_at')
            ->paginate(10);

        $this->pageIds = $reports->getCollection()->map(fn ($report): string => (string) $report->id)->all();

        return view('livewire.operations.ob-reports-index', [
            'reports' => $reports,
            'reportTypes' => self::REPORT_TYPES,
            'categories' => self::CATEGORIES,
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
            'report_type' => 'task',
            'category' => 'kebersihan',
        ];
    }
}
