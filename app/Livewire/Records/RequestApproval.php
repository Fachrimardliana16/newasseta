<?php

namespace App\Livewire\Records;

use App\Models\AssetRequests;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Persetujuan Permintaan')]
class RequestApproval extends Component
{
    private const STAGES = [
        'kepala_sub_bagian' => 'Kepala Sub Bagian',
        'kepala_bagian_umum' => 'Kepala Bagian Umum',
        'kepala_bagian_keuangan' => 'Kepala Bagian Keuangan',
        'direktur_umum' => 'Direktur Umum',
        'direktur_utama' => 'Direktur Utama',
    ];

    #[Locked]
    public AssetRequests $request;

    /** @var array<string, bool> */
    public array $approvals = [];

    public function mount(AssetRequests $assetRequest): void
    {
        abort_unless(auth()->user()?->can('approve_asset::requests'), 403);
        abort_unless(auth()->user() !== null && $assetRequest->isVisibleTo(auth()->user()), 403);

        $this->request = $assetRequest->refresh();

        if (! in_array($this->request->purchase_status, ['pending', 'in_progress'], true)) {
            session()->flash('error', 'Persetujuan hanya dapat diubah selama pembelian belum selesai.');

            $this->redirectRoute('app.requests.index', navigate: true);

            return;
        }

        foreach (array_keys(self::STAGES) as $stage) {
            $this->approvals[$stage] = (bool) $this->request->{$stage};
        }
    }

    public function save()
    {
        abort_unless(auth()->user()?->can('approve_asset::requests'), 403);

        $this->validate([
            'approvals.*' => ['boolean'],
        ]);

        $this->request->refresh();

        abort_unless(auth()->user() !== null && $this->request->isVisibleTo(auth()->user()), 403);

        if (! in_array($this->request->purchase_status, ['pending', 'in_progress'], true)) {
            $this->addError('approvals', 'Permintaan sudah tidak berada pada tahap persetujuan.');

            return;
        }

        $before = [];

        foreach (array_keys(self::STAGES) as $stage) {
            $before[$stage] = (bool) $this->request->{$stage};
        }

        $this->request->fill($this->approvals)->save();

        activity('request')
            ->causedBy(auth()->user())
            ->performedOn($this->request)
            ->event('approval_updated')
            ->withProperties([
                'before' => $before,
                'after' => $this->approvals,
                'status_request' => (bool) $this->request->status_request,
            ])
            ->log('Persetujuan permintaan diperbarui');

        session()->flash('status', $this->request->status_request
            ? 'Seluruh persetujuan lengkap. Permintaan siap diproses di Pembelian Barang.'
            : 'Persetujuan disimpan. Permintaan masih menunggu persetujuan lengkap.');

        return $this->redirectRoute('app.requests.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.records.request-approval', [
            'stages' => self::STAGES,
            'title' => 'Persetujuan '.$this->request->document_number,
        ]);
    }
}
