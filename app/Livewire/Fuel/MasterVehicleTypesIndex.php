<?php

namespace App\Livewire\Fuel;

use App\Livewire\MasterData\MasterDataIndex;
use App\Models\DeletedFuelTransaction;
use App\Models\FuelTransaction;
use App\Models\FuelVehicle;
use App\Models\FuelVehicleType;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Jenis Kendaraan BBM')]
class MasterVehicleTypesIndex extends MasterDataIndex
{
    protected function deletionBlocked(Model $record): ?string
    {
        $used = FuelVehicle::query()->where('vehicle_type_id', $record->getKey())->exists()
            || FuelTransaction::query()->where('fuel_vehicle_type_id', $record->getKey())->exists()
            || DeletedFuelTransaction::query()->where('fuel_vehicle_type_id', $record->getKey())->exists();

        return $used
            ? 'Jenis kendaraan tidak bisa dihapus karena masih dipakai kendaraan atau transaksi.'
            : null;
    }

    protected function config(): array
    {
        return [
            'title' => 'Jenis Kendaraan BBM',
            'model' => FuelVehicleType::class,
            'permission' => 'fuel::vehicle::type',
            'search' => ['name', 'description'],
            'order' => 'name',
            'mobile_title' => 'name',
            'mobile_subtitle' => 'description',
            'columns' => [
                ['key' => 'name', 'label' => 'Nama'],
                ['key' => 'description', 'label' => 'Keterangan'],
                ['key' => 'is_active', 'label' => 'Aktif', 'format' => 'bool'],
            ],
            'fields' => [
                ['key' => 'name', 'label' => 'Nama Jenis', 'type' => 'text', 'required' => true, 'max' => 255],
                ['key' => 'description', 'label' => 'Keterangan', 'type' => 'textarea'],
                ['key' => 'is_active', 'label' => 'Aktif', 'type' => 'toggle', 'default' => true],
            ],
        ];
    }
}
