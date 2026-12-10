<?php

namespace App\Livewire\Records;

use App\Models\AssetTax;
use App\Support\ImageUpload;
use App\Support\Wib;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
#[Title('Pembayaran Pajak')]
class TaxPayForm extends Component
{
    use WithFileUploads;

    #[Locked]
    public AssetTax $tax;

    public string $payment_date = '';

    public string $payment_notes = '';

    public $proof = null;

    public function mount(AssetTax $tax): void
    {
        abort_unless(auth()->user()?->can('update_asset::tax'), 403);

        $this->tax = $tax->load(['asset', 'taxType']);
        $this->payment_date = Wib::now()->toDateString();
    }

    public function save()
    {
        abort_unless(auth()->user()?->can('update_asset::tax'), 403);

        $this->validate([
            'payment_date' => ['required', 'date', 'before_or_equal:'.Wib::now()->toDateString()],
            'payment_notes' => ['nullable', 'string', 'max:1000'],
            'proof' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $notes = $this->tax->notes ?? '';

        if ($this->payment_notes !== '') {
            $notes = trim($notes."\n\nPembayaran: ".$this->payment_notes);
        }

        $this->tax->update([
            'payment_status' => 'paid',
            'payment_date' => $this->payment_date,
            'paid_by' => auth()->id(),
            'notes' => $notes !== '' ? $notes : null,
        ]);

        if ($this->proof) {
            $prepared = ImageUpload::prepareForMedia($this->proof, 1800, 82);

            try {
                $this->tax
                    ->addMedia($prepared['path'])
                    ->usingFileName($prepared['name'])
                    ->toMediaCollection('payment_proofs');
            } finally {
                if ($prepared['cleanup']) {
                    @unlink($prepared['path']);
                }
            }
        }

        session()->flash('status', 'Pembayaran pajak berhasil dicatat.');

        return $this->redirectRoute('app.taxes.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.records.tax-pay-form');
    }
}
