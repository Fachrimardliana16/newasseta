<?php

namespace App\Livewire\Fuel;

use App\Livewire\MasterData\MasterDataIndex;
use App\Models\DeletedFuelTransaction;
use App\Models\Fuel;
use App\Models\FuelTransaction;
use App\Models\FuelType;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Produk BBM')]
class MasterFuelsIndex extends MasterDataIndex
{
    protected function deletionBlocked(Model $record): ?string
    {
        $used = FuelTransaction::query()->where('fuel_id', $record->getKey())->exists()
            || DeletedFuelTransaction::query()->where('fuel_id', $record->getKey())->exists();

        return $used
            ? 'Produk BBM tidak bisa dihapus karena sudah dipakai transaksi. Nonaktifkan saja.'
            : null;
    }

    protected function config(): array
    {
        return [
            'title' => 'Produk BBM',
            'model' => Fuel::class,
            'permission' => 'fuel',
            'with' => ['fuelType'],
            'search' => ['name', 'unit'],
            'order' => 'name',
            'mobile_title' => 'name',
            'mobile_subtitle' => 'fuelType.name',
            'columns' => [
                ['key' => 'name', 'label' => 'Produk'],
                ['key' => 'fuelType.name', 'label' => 'Jenis BBM'],
                ['key' => 'price', 'label' => 'Harga', 'format' => 'money'],
                ['key' => 'unit', 'label' => 'Satuan'],
                ['key' => 'is_active', 'label' => 'Aktif', 'format' => 'bool'],
            ],
            'fields' => [
                ['key' => 'fuel_type_id', 'label' => 'Jenis BBM', 'type' => 'select', 'required' => true, 'options_model' => FuelType::class, 'options_label' => 'name'],
                ['key' => 'name', 'label' => 'Nama Produk', 'type' => 'text', 'required' => true, 'max' => 255],
                ['key' => 'price', 'label' => 'Harga per Satuan (Rp)', 'type' => 'number', 'required' => true, 'min' => 1],
                ['key' => 'unit', 'label' => 'Satuan', 'type' => 'text', 'max' => 20, 'default' => 'Liter'],
                ['key' => 'is_active', 'label' => 'Aktif', 'type' => 'toggle', 'default' => true],
            ],
        ];
    }
}
