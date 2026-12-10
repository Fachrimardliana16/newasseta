<?php

namespace App\Livewire\Records;

use App\Models\AssetRequests;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Permintaan Barang')]
class AssetRequestsIndex extends RecordIndex
{
    #[Locked]
    public ?string $deletingId = null;

    #[Locked]
    public ?string $deletingNumber = null;

    public string $deletePassword = '';

    public function delete(string $id): void
    {
        $this->requestDelete($id);
    }

    public function requestDelete(string $id): void
    {
        abort_unless(auth()->user()?->can('delete_asset::requests'), 403);

        $request = AssetRequests::query()
            ->visibleTo(auth()->user())
            ->findOrFail($id);

        if ($request->purchases()->exists()) {
            $this->notify('Permintaan tidak bisa dihapus karena sudah memiliki data pembelian.', 'error');

            return;
        }

        $this->deletingId = (string) $request->getKey();
        $this->deletingNumber = $request->document_number;
        $this->deletePassword = '';
        $this->resetValidation('deletePassword');
    }

    public function cancelDelete(): void
    {
        $this->reset('deletingId', 'deletingNumber', 'deletePassword');
        $this->resetValidation('deletePassword');
    }

    public function confirmDelete(): void
    {
        abort_unless(auth()->user()?->can('delete_asset::requests'), 403);

        $this->validate(
            ['deletePassword' => ['required', 'current_password']],
            [
                'deletePassword.required' => 'Password wajib diisi untuk menghapus permintaan.',
                'deletePassword.current_password' => 'Password yang Anda masukkan salah.',
            ],
        );

        if ($this->deletingId === null) {
            return;
        }

        $request = AssetRequests::query()
            ->visibleTo(auth()->user())
            ->findOrFail($this->deletingId);

        if ($request->purchases()->exists()) {
            $this->cancelDelete();
            $this->notify('Permintaan tidak bisa dihapus karena sudah memiliki data pembelian.', 'error');

            return;
        }

        if (! in_array($request->purchase_status, ['pending', 'cancelled'], true)) {
            $this->cancelDelete();
            $this->notify('Permintaan yang sedang diproses tidak dapat dihapus.', 'error');

            return;
        }

        $docs = $request->docs;
        $number = $request->document_number;

        $request->forceFill(['deleted_by' => auth()->id()])->saveQuietly();
        $request->delete();

        if ($docs) {
            Storage::disk('local')->delete($docs);
            Storage::disk('public')->delete($docs);
        }

        activity('request')
            ->causedBy(auth()->user())
            ->withProperties(['document_number' => $number])
            ->event('deleted')
            ->log('Permintaan dihapus');

        $this->cancelDelete();
        $this->notify('Permintaan '.$number.' berhasil dihapus.');
    }

    protected function deleteForBulk($record): bool
    {
        if ($record->purchases()->exists()) {
            return false;
        }

        if (! in_array($record->purchase_status, ['pending', 'cancelled'], true)) {
            return false;
        }

        $docs = $record->docs;

        $record->forceFill(['deleted_by' => auth()->id()])->saveQuietly();
        $record->delete();

        if ($docs) {
            Storage::disk('local')->delete($docs);
            Storage::disk('public')->delete($docs);
        }

        activity('request')
            ->causedBy(auth()->user())
            ->withProperties(['document_number' => $record->document_number])
            ->event('deleted')
            ->log('Permintaan dihapus');

        return true;
    }

    protected function statsForQuery(Builder $query): array
    {
        $row = (clone $query)
            ->reorder()
            ->selectRaw("count(*) as total,
                coalesce(sum(case when purchase_status = 'pending' then 1 else 0 end), 0) as pending,
                coalesce(sum(case when purchase_status = 'in_progress' then 1 else 0 end), 0) as in_progress,
                coalesce(sum(case when purchase_status = 'purchased' then 1 else 0 end), 0) as purchased,
                coalesce(sum(total_quantity), 0) as quantity_total")
            ->first();

        $total = (int) ($row->total ?? 0);
        $quantity = (int) ($row->quantity_total ?? 0);

        return [
            ['label' => 'Total Permintaan', 'value' => number_format($total, 0, ',', '.'), 'hint' => number_format($quantity, 0, ',', '.').' unit barang', 'tone' => 'blue'],
            ['label' => 'Belum Dibeli', 'value' => number_format((int) ($row->pending ?? 0), 0, ',', '.'), 'hint' => 'Menunggu proses pembelian', 'tone' => 'amber'],
            ['label' => 'Dibeli Sebagian', 'value' => number_format((int) ($row->in_progress ?? 0), 0, ',', '.'), 'hint' => 'Pembelian belum lengkap', 'tone' => 'indigo'],
            ['label' => 'Sudah Dibeli', 'value' => number_format((int) ($row->purchased ?? 0), 0, ',', '.'), 'hint' => 'Pembelian selesai', 'tone' => 'emerald'],
        ];
    }

    protected function config(): array
    {
        return [
            'title' => 'Permintaan Barang',
            'description' => 'Daftar permintaan barang beserta status pembeliannya.',
            'model' => AssetRequests::class,
            'scope_to_user' => true,
            'permission' => 'asset::requests',
            'with' => ['department', 'requestedBy'],
            'with_count' => ['purchases'],
            'search' => ['document_number', 'desc'],
            'search_scope' => 'searchText',
            'search_placeholder' => 'Cari nomor permintaan atau keterangan…',
            'status_filter_field' => 'purchase_status',
            'status_filter_options' => [
                'pending' => 'Belum Dibeli',
                'in_progress' => 'Dibeli Sebagian',
                'purchased' => 'Sudah Dibeli',
                'cancelled' => 'Dibatalkan',
            ],
            'create_route' => 'app.requests.create',
            'edit_route' => 'app.requests.edit',
            'edit_allowed_statuses' => ['pending'],
            'delete_allowed_statuses' => ['pending', 'cancelled'],
            'approval_route' => 'app.requests.approve',
            'approval_permission' => 'approve_asset::requests',
            'approval_allowed_statuses' => ['pending', 'in_progress'],
            'report' => [
                'route' => 'export.asset-requests',
                'title' => 'Laporan Permintaan Barang',
                'description' => 'Cetak laporan permintaan barang berdasarkan periode dan status pembelian.',
                'fields' => [
                    ['name' => 'start_date', 'label' => 'Dari Tanggal', 'type' => 'date'],
                    ['name' => 'end_date', 'label' => 'Sampai Tanggal', 'type' => 'date'],
                    [
                        'name' => 'purchase_status',
                        'label' => 'Status Pembelian',
                        'type' => 'select',
                        'placeholder' => 'Semua status',
                        'options' => [
                            'pending' => 'Belum Dibeli',
                            'in_progress' => 'Dibeli Sebagian',
                            'purchased' => 'Sudah Dibeli',
                            'cancelled' => 'Dibatalkan',
                        ],
                        'full' => true,
                    ],
                ],
            ],
            'detail_route' => 'app.requests.show',
            'delete' => true,
            'delete_method' => 'requestDelete',
            'delete_requires_password' => true,
            'sort' => 'date',
            'table_min_width' => 1040,
            'mobile_title' => 'document_number',
            'mobile_subtitle' => 'requestedBy.name',
            'identity' => [
                'detail_route' => 'app.requests.show',
                'label' => 'Permintaan',
                'title' => 'document_number',
                'subtitle' => 'requestedBy.name',
                'subtitle_format' => 'text',
            ],
            'columns' => [
                ['key' => 'document_number', 'label' => 'Nomor', 'width' => '140px'],
                ['key' => 'date', 'label' => 'Tanggal', 'format' => 'date', 'width' => '105px'],
                ['key' => 'department.name', 'label' => 'Bagian', 'width' => '160px'],
                ['key' => 'requestedBy.name', 'label' => 'Pemohon'],
                ['key' => 'total_items', 'label' => 'Jenis', 'width' => '60px'],
                ['key' => 'purchases_count', 'label' => 'Progres', 'format' => 'progress', 'secondary_key' => 'total_quantity'],
                ['key' => 'status_request', 'label' => 'Persetujuan', 'format' => 'approval'],
                [
                    'key' => 'purchase_status',
                    'label' => 'Status',
                    'format' => 'badge',
                    'labels' => [
                        'pending' => 'Belum Dibeli',
                        'in_progress' => 'Dibeli Sebagian',
                        'purchased' => 'Sudah Dibeli',
                        'cancelled' => 'Dibatalkan',
                    ],
                    'width' => '130px',
                ],
            ],
        ];
    }
}
