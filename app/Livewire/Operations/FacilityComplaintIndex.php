<?php

namespace App\Livewire\Operations;

use App\Models\ObWorkReport;
use App\Support\ImageUpload;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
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

    public function mount(): void
    {
        $this->resetForm();
    }

    public function save(): void
    {
        $validated = $this->validate([
            'form.location' => ['required', 'string', 'max:255'],
            'form.category' => ['required', Rule::in(array_keys(ObReportsIndex::CATEGORIES))],
            'form.task' => ['required', 'string', 'max:255'],
            'form.description' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $data = $validated['form'];
        $data['description'] = $data['description'] ?: null;
        $data['report_date'] = now()->toDateString();
        $data['officer_name'] = auth()->user()?->name ?? 'Pengguna';
        $data['report_type'] = 'complaint';
        $data['status'] = 'pending';
        $data['users_id'] = auth()->id();

        if ($this->photo) {
            $data['photo'] = ImageUpload::store($this->photo, 'ob-reports', 'public', 1600);
        }

        ObWorkReport::query()->create($data);

        session()->flash('status', 'Pengaduan fasilitas berhasil dicatat dan sudah masuk ke Laporan Fasility Care.');

        $this->redirectRoute('app.ob-reports', ['type' => 'complaint'], navigate: true);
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
        $recentComplaints = ObWorkReport::query()
            ->where('report_type', 'complaint')
            ->latest('report_date')
            ->latest('created_at')
            ->limit(5)
            ->get();

        return view('livewire.operations.facility-complaint-index', [
            'categories' => ObReportsIndex::CATEGORIES,
            'recentComplaints' => $recentComplaints,
        ]);
    }
}
