<?php

namespace App\Livewire\Internal;

use App\Actions\RecordAtkStockMovementAction;
use App\Livewire\Concerns\ProtectsInternalForm;
use App\Models\AtkItem;
use App\Models\AtkStockMovement;
use App\Support\AdminActivity;
use App\Support\ImageUpload;
use App\Support\InternalFormMonitor;
use App\Support\Wib;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Throwable;

#[Layout('layouts.internal-form')]
#[Title('Pengambilan ATK')]
class AtkUsageForm extends Component
{
    use ProtectsInternalForm;
    use WithFileUploads;

    public string $atk_item_id = '';

    public int $quantity = 1;

    public string $recipient_name = '';

    public string $notes = '';

    public $photo = null;

    /** @var array<string, string>|null */
    public ?array $receipt = null;

    public function mount(string $token): void
    {
        $this->initializeInternalForm($token);
        $this->resetUsageForm();
    }

    protected function internalFormKey(): string
    {
        return 'atk';
    }

    public function save(): void
    {
        $this->assertInternalFormAllowed();
        $this->ensureNotRateLimited();
        $this->ensureHumanSubmission();

        $this->recipient_name = trim($this->recipient_name);
        $this->notes = trim($this->notes);

        $maxQuantity = max(1, (int) config('internal-forms.forms.atk.max_quantity', 20));

        $validated = $this->validate([
            'atk_item_id' => [
                'required',
                'uuid',
                Rule::exists('atk_items', 'id')->whereNull('deleted_at'),
            ],
            'quantity' => ['required', 'integer', 'min:1', 'max:'.$maxQuantity],
            'recipient_name' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'atk_item_id.required' => 'Pilih barang ATK terlebih dahulu.',
            'quantity.max' => 'Jumlah pengambilan maksimal '.$maxQuantity.' per pengiriman.',
            'recipient_name.required' => 'Nama pengambil wajib diisi.',
            'photo.required' => 'Foto bukti pengambilan wajib diunggah.',
        ]);

        $item = AtkItem::query()->find($validated['atk_item_id']);

        if ($item === null || (int) $item->stock <= 0) {
            $this->addError('atk_item_id', 'Barang ATK tidak tersedia atau stok habis.');

            return;
        }

        $quantity = (int) $validated['quantity'];

        if ($quantity > (int) $item->stock) {
            $this->addError('quantity', 'Jumlah melebihi stok tersedia ('.$item->stock.' '.$item->unit.').');

            return;
        }

        $dailyCap = (int) config('internal-forms.forms.atk.daily_public_quantity_cap', 0);

        if ($dailyCap > 0) {
            $usedToday = (int) AtkStockMovement::query()
                ->where('source', AtkStockMovement::SOURCE_INTERNAL_FORM)
                ->where('type', 'out')
                ->whereDate('movement_date', Wib::now()->toDateString())
                ->sum('quantity');

            if ($usedToday + $quantity > $dailyCap) {
                $this->addError('quantity', 'Kuota pengambilan ATK internal hari ini sudah tercapai.');

                return;
            }
        }

        $this->claimSubmission();

        $storedPhoto = null;

        try {
            $storedPhoto = ImageUpload::store($this->photo, 'atk-usage-photos', 'local', 1800);
        } catch (Throwable $exception) {
            $this->releaseSubmission();
            report($exception);
            $this->addError('photo', 'Foto gagal diproses. Gunakan JPG, PNG, atau WebP.');

            return;
        }

        $this->markSubmissionAttempted();

        try {
            $movement = RecordAtkStockMovementAction::run(
                itemId: $item->getKey(),
                type: 'out',
                quantity: $quantity,
                movementDate: Wib::now()->toDateString(),
                recipientName: Str::squish($validated['recipient_name']),
                notes: filled($validated['notes'] ?? null) ? Str::squish((string) $validated['notes']) : null,
                photo: $storedPhoto,
                userId: null,
                source: AtkStockMovement::SOURCE_INTERNAL_FORM,
            );
        } catch (ValidationException $exception) {
            $this->releaseSubmission();
            Storage::disk('local')->delete($storedPhoto);

            $message = collect($exception->errors())->flatten()->first()
                ?? 'Pengambilan ATK gagal diproses.';

            $this->addError('quantity', $message);

            return;
        } catch (Throwable $exception) {
            $this->releaseSubmission();
            Storage::disk('local')->delete($storedPhoto);

            report($exception);
            $this->addError('form', 'Pengambilan ATK gagal dikirim. Silakan coba lagi.');

            return;
        }

        $item->refresh();

        $this->receipt = [
            'reference' => strtoupper(substr((string) $movement->getKey(), 0, 8)),
            'item' => $item->name,
            'quantity' => (string) $quantity,
            'unit' => $item->unit,
            'recipient' => Str::squish($validated['recipient_name']),
            'remaining' => (string) $item->stock,
            'time' => Wib::now()->format('d/m/Y H:i'),
        ];

        InternalFormMonitor::submission(
            'atk',
            request(),
            $this->receipt['recipient'],
            (string) $movement->getKey(),
            [
                'item' => $item->name,
                'quantity' => $quantity,
                'unit' => $item->unit,
                'remaining_stock' => $item->stock,
            ],
        );

        try {
            AdminActivity::log('created', 'Pengambilan ATK diterima melalui tautan internal', null, [
                'source' => AtkStockMovement::SOURCE_INTERNAL_FORM,
                'ip' => request()->ip(),
                'user_agent' => Str::limit((string) request()->userAgent(), 300, ''),
                'item' => $item->name,
                'quantity' => $quantity,
                'recipient' => $this->receipt['recipient'],
                'remaining_stock' => $item->stock,
            ]);
        } catch (Throwable $exception) {
            report($exception);
        }

        $this->resetUsageForm();
        $this->resetFormTimer();
    }

    public function sendAnother(): void
    {
        $this->receipt = null;
        $this->resetUsageForm();
        $this->resetFormTimer();
    }

    public function incrementQuantity(): void
    {
        $this->quantity = min(max(1, $this->quantity + 1), $this->maxAllowedQuantity());
    }

    public function decrementQuantity(): void
    {
        $this->quantity = max(1, $this->quantity - 1);
    }

    public function updatedAtkItemId(): void
    {
        $this->quantity = min(max(1, $this->quantity), $this->maxAllowedQuantity());
    }

    private function maxAllowedQuantity(): int
    {
        $max = max(1, (int) config('internal-forms.forms.atk.max_quantity', 20));

        if ($this->atk_item_id === '') {
            return $max;
        }

        $stock = (int) AtkItem::query()->whereKey($this->atk_item_id)->value('stock');

        return $stock > 0 ? max(1, min($max, $stock)) : 1;
    }

    private function resetUsageForm(): void
    {
        $this->atk_item_id = '';
        $this->quantity = 1;
        $this->recipient_name = '';
        $this->notes = '';
        $this->photo = null;
        $this->resetValidation();
    }

    public function render()
    {
        $items = AtkItem::query()
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get(['id', 'name', 'unit', 'stock']);

        return view('livewire.internal.atk-usage-form', [
            'items' => $items,
            'selectedItem' => $items->firstWhere('id', $this->atk_item_id),
            'maxQuantity' => max(1, (int) config('internal-forms.forms.atk.max_quantity', 20)),
        ]);
    }
}
