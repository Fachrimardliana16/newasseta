<?php

namespace App\Livewire\Fuel;

use App\Livewire\MasterData\MasterDataIndex;
use App\Models\Fuel;
use App\Models\FuelBalance;
use App\Models\FuelTransaction;
use App\Models\FuelType;
use App\Models\FuelVehicle;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Jenis BBM')]
class MasterFuelTypesIndex extends MasterDataIndex
{
    protected function deletionBlocked(Model $record): ?string
    {
        $used = Fuel::query()->where('fuel_type_id', $record->getKey())->exists()
            || FuelBalance::query()->where('fuel_type_id', $record->getKey())->exists()
            || FuelTransaction::query()->where('fuel_type_id', $record->getKey())->exists()
            || FuelVehicle::query()->where('fuel_type_id', $record->getKey())->exists();

        return $used
            ? 'Jenis BBM tidak bisa dihapus karena masih dipakai produk, saldo, atau transaksi.'
            : null;
    }

    protected function config(): array
    {
        return [
            'title' => 'Jenis BBM',
            'model' => FuelType::class,
            'permission' => 'fuel::type',
            'search' => ['name', 'desc'],
            'order' => 'name',
            'mobile_title' => 'name',
            'mobile_subtitle' => 'desc',
            'columns' => [
                ['key' => 'name', 'label' => 'Nama'],
                ['key' => 'max_deposit', 'label' => 'Batas Deposit', 'format' => 'money'],
                ['key' => 'desc', 'label' => 'Keterangan'],
                ['key' => 'is_active', 'label' => 'Aktif', 'format' => 'bool'],
            ],
            'fields' => [
                ['key' => 'name', 'label' => 'Nama Jenis BBM', 'type' => 'text', 'required' => true, 'max' => 255],
                ['key' => 'max_deposit', 'label' => 'Batas Maksimal Deposit (Rp)', 'type' => 'number', 'required' => true, 'min' => 1],
                ['key' => 'desc', 'label' => 'Keterangan', 'type' => 'textarea'],
                ['key' => 'is_active', 'label' => 'Aktif', 'type' => 'toggle', 'default' => true],
            ],
        ];
    }
}
