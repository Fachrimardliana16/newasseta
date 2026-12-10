<?php

namespace App\Livewire\Records;

use App\Models\AssetRequests;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Detail Permintaan')]
class AssetRequestShow extends Component
{
    #[Locked]
    public AssetRequests $assetRequest;

    public function mount(AssetRequests $assetRequest): void
    {
        abort_unless(auth()->user()?->can('view_asset::requests'), 403);
        abort_unless(auth()->user() !== null && $assetRequest->isVisibleTo(auth()->user()), 403);

        $this->assetRequest = $assetRequest->load([
            'department',
            'subDepartment',
            'cabangUnit',
            'requestedBy',
            'items.category',
            'items.location',
            'items.subLocation',
            'items.purchases',
            'purchases.requestItem',
            'purchases.asset',
        ]);
    }

    public function render()
    {
        return view('livewire.records.request-show', [
            'title' => 'Detail '.$this->assetRequest->document_number,
            'approvalStages' => [
                'kepala_sub_bagian' => 'Kepala Sub Bagian',
                'kepala_bagian_umum' => 'Kepala Bagian Umum',
                'kepala_bagian_keuangan' => 'Kepala Bagian Keuangan',
                'direktur_umum' => 'Direktur Umum',
                'direktur_utama' => 'Direktur Utama',
            ],
        ]);
    }
}
