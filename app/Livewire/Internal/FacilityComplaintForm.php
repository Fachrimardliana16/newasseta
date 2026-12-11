<?php

namespace App\Livewire\Internal;

use App\Livewire\Concerns\ProtectsInternalForm;
use App\Livewire\Operations\ObReportsIndex;
use App\Models\ObWorkReport;
use App\Support\AdminActivity;
use App\Support\ImageUpload;
use App\Support\InternalFormMonitor;
use App\Support\Wib;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Throwable;

#[Layout('layouts.internal-form')]
#[Title('Pengaduan Fasilitas')]
class FacilityComplaintForm extends Component
{
    use ProtectsInternalForm;
    use WithFileUploads;

    public string $reporter_name = '';

    public string $location = '';

    public string $category = 'kebersihan';

    public string $task = '';

    public string $description = '';

    public $photo = null;

    /** @var array<string, string>|null */
    public ?array $receipt = null;

    public function mount(string $token): void
    {
        $this->initializeInternalForm($token);
        $this->resetComplaintForm();
    }

    protected function internalFormKey(): string
    {
        return 'complaint';
    }

    public function save(): void
    {
        $this->assertInternalFormAllowed();
        $this->ensureNotRateLimited();
        $this->ensureHumanSubmission();

        $this->reporter_name = trim($this->reporter_name);
        $this->location = trim($this->location);
        $this->task = trim($this->task);
        $this->description = trim($this->description);

        $validated = $this->validate([
            'reporter_name' => ['required', 'string', 'min:2', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(array_keys(ObReportsIndex::CATEGORIES))],
            'task' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'reporter_name.required' => 'Nama pelapor wajib diisi.',
            'location.required' => 'Lokasi wajib diisi.',
            'task.required' => 'Judul pengaduan wajib diisi.',
        ]);

        $this->claimSubmission();
        $this->markSubmissionAttempted();

        $storedPhoto = null;

        try {
            if ($this->photo !== null) {
                $storedPhoto = ImageUpload::store($this->photo, 'ob-reports', 'public', 1600);
            }

            $report = ObWorkReport::query()->create([
                'report_date' => Wib::now()->toDateString(),
                'officer_name' => Str::squish($validated['reporter_name']),
                'location' => Str::squish($validated['location']),
                'task' => Str::squish($validated['task']),
                'description' => filled($validated['description'] ?? null)
                    ? Str::squish((string) $validated['description'])
                    : null,
                'status' => 'pending',
                'report_type' => 'complaint',
                'category' => $validated['category'],
                'photo' => $storedPhoto,
                'users_id' => null,
                'assigned_to' => null,
                'source' => ObWorkReport::SOURCE_INTERNAL_FORM,
            ]);

            $this->receipt = [
                'reference' => strtoupper(substr((string) $report->getKey(), 0, 8)),
                'reporter' => $report->officer_name,
                'location' => $report->location,
                'category' => ObReportsIndex::CATEGORIES[$report->category] ?? $report->category,
                'task' => $report->task,
                'time' => Wib::now()->format('d/m/Y H:i'),
            ];

            InternalFormMonitor::submission(
                'complaint',
                request(),
                $report->officer_name,
                (string) $report->getKey(),
                [
                    'category' => $report->category,
                    'task' => $report->task,
                    'location' => $report->location,
                    'has_photo' => $storedPhoto !== null,
                ],
            );

            try {
                AdminActivity::log('created', 'Pengaduan fasilitas diterima melalui tautan internal', $report, [
                    'source' => ObWorkReport::SOURCE_INTERNAL_FORM,
                    'ip' => request()->ip(),
                    'user_agent' => Str::limit((string) request()->userAgent(), 300, ''),
                    'reporter' => $report->officer_name,
                    'category' => $report->category,
                    'has_photo' => $storedPhoto !== null,
                ]);
            } catch (Throwable $exception) {
                report($exception);
            }

            $this->resetComplaintForm();
            $this->resetFormTimer();
        } catch (Throwable $exception) {
            $this->releaseSubmission();

            if (is_string($storedPhoto) && $storedPhoto !== '') {
                Storage::disk('public')->delete($storedPhoto);
            }

            report($exception);
            $this->addError('form', 'Pengaduan gagal dikirim. Silakan coba lagi.');
        }
    }

    public function sendAnother(): void
    {
        $this->receipt = null;
        $this->resetComplaintForm();
        $this->resetFormTimer();
    }

    private function resetComplaintForm(): void
    {
        $this->reporter_name = '';
        $this->location = '';
        $this->category = 'kebersihan';
        $this->task = '';
        $this->description = '';
        $this->photo = null;
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.internal.facility-complaint-form', [
            'categories' => ObReportsIndex::CATEGORIES,
        ]);
    }
}
