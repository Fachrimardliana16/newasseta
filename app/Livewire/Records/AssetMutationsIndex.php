<?php

namespace App\Livewire\Records;

use App\Models\Asset;
use App\Models\AssetMutation;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Mutasi Aset')]
class AssetMutationsIndex extends RecordIndex
{
    public function delete(string $id): void
    {
        abort_unless(auth()->user()?->can('delete_asset::mutation'), 403);

        $mutation = AssetMutation::query()->findOrFail($id);
        $assetId = $mutation->assets_id;

        $mutation->delete();

        $latest = AssetMutation::query()
            ->where('assets_id', $assetId)
            ->latest('mutation_date')
            ->first();

        Asset::query()
            ->whereKey($assetId)
            ->update(['transaction_status_id' => $latest?->transaction_status_id]);

        session()->flash('status', 'Mutasi berhasil dihapus dan status aset disesuaikan.');
    }

    protected function config(): array
    {
        return [
            'title' => 'Mutasi Aset',
            'description' => 'Riwayat keluar-masuk aset beserta pemegang dan lokasinya.',
            'model' => AssetMutation::class,
            'permission' => 'asset::mutation',
            'with' => ['AssetsMutationemployee', 'AssetsMutationlocation', 'transactionStatus'],
            'search' => ['mutations_number', 'assets_number', 'name'],
            'search_placeholder' => 'Cari nomor mutasi, nomor aset, atau nama aset…',
            'create_route' => 'app.mutations.create',
            'edit_route' => 'app.mutations.edit',
            'delete' => true,
            'sort' => 'mutation_date',
            'table_min_width' => 920,
            'mobile_title' => 'name',
            'mobile_subtitle' => 'assets_number',
            'asset_key' => 'assets_id',
            'identity' => [
                'label' => 'Aset',
                'title' => 'name',
                'subtitle' => 'assets_number',
                'subtitle_format' => 'code',
                'route_key' => 'assets_id',
            ],
            'columns' => [
                ['key' => 'mutation_date', 'label' => 'Tanggal', 'format' => 'date'],
                ['key' => 'mutations_number', 'label' => 'Nomor Mutasi', 'format' => 'code'],
                ['key' => 'transactionStatus.name', 'label' => 'Jenis', 'format' => 'badge'],
                ['key' => 'AssetsMutationemployee.name', 'label' => 'Pemegang / Lokasi', 'format' => 'stacked', 'secondary_key' => 'AssetsMutationlocation.name', 'full_width' => true],
            ],
        ];
    }
}
