<?php

namespace App\Livewire\Records;

use App\Models\AssetRequests;
use App\Support\MasterOptions;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Pembelian Barang')]
class AssetPurchasesIndex extends RecordIndex
{
    public function delete(string $id): void
    {
        abort_unless(auth()->user()?->can('delete_asset::purchase'), 403);

        /** @var AssetRequests $record */
        $record = $this->scopedQuery()->findOrFail($id);

        if ($record->purchases()->exists()) {
            $this->notify('Data tidak bisa dihapus karena sudah memiliki data pembelian.', 'error');

            return;
        }

        $record->delete();
        $this->notify('Data berhasil dihapus.');
    }

    protected function deleteForBulk($record): bool
    {
        /** @var AssetRequests $record */
        if ($record->purchases()->exists()) {
            return false;
        }

        $record->delete();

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
            ['label' => 'Sedang Diproses', 'value' => number_format((int) ($row->in_progress ?? 0), 0, ',', '.'), 'hint' => 'Pembelian belum lengkap', 'tone' => 'indigo'],
            ['label' => 'Sudah Dibeli', 'value' => number_format((int) ($row->purchased ?? 0), 0, ',', '.'), 'hint' => 'Pembelian selesai', 'tone' => 'emerald'],
        ];
    }

    protected function config(): array
    {
        return [
            'title' => 'Pembelian Barang',
            'description' => 'Daftar permintaan, status pembelian, dan pemrosesan menjadi aset.',
            'model' => AssetRequests::class,
            'scope_to_user' => true,
            'permission' => 'asset::purchase',
            'process_route' => 'app.purchases.process',
            'detail_route' => 'app.requests.show',
            'delete' => true,
            'process_allowed_statuses' => ['pending', 'in_progress'],
            'process_requires_approval' => true,
            'report' => [
                'route' => 'export.asset-purchase',
                'title' => 'Laporan Pembelian Barang',
                'description' => 'Cetak laporan pembelian berdasarkan periode, status, dan lokasi aset.',
                'fields' => [
                    ['name' => 'start_date', 'label' => 'Dari Tanggal', 'type' => 'date'],
                    ['name' => 'end_date', 'label' => 'Sampai Tanggal', 'type' => 'date'],
                    [
                        'name' => 'status_id',
                        'label' => 'Status Aset',
                        'type' => 'select',
                        'placeholder' => 'Semua status',
                        'options' => MasterOptions::statuses()->pluck('name', 'id')->all(),
                    ],
                    [
                        'name' => 'location_id',
                        'label' => 'Lokasi',
                        'type' => 'select',
                        'placeholder' => 'Semua lokasi',
                        'options' => MasterOptions::locations()->pluck('name', 'id')->all(),
                    ],
                ],
            ],
            'with' => ['department', 'requestedBy'],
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
            'with_count' => ['purchases'],
            'sort' => 'date',
            'table_min_width' => 1000,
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
