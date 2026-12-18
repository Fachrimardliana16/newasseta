<?php

namespace App\Livewire\Fuel;

use App\Models\FuelType;
use App\Models\FuelVehicle;
use App\Models\FuelVehicleType;
use App\Support\AdminActivity;
use App\Support\TextNormalizer;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Form Kendaraan BBM')]
class VehicleForm extends Component
{
    #[Locked]
    public ?FuelVehicle $vehicle = null;

    /** @var array<string, mixed> */
    public array $form = [];

    public function mount(?FuelVehicle $vehicle = null): void
    {
        $this->vehicle = $vehicle?->exists ? $vehicle : null;

        abort_unless(
            auth()->user()?->can($this->vehicle ? 'update_fuel::vehicle' : 'create_fuel::vehicle'),
            403,
        );

        $this->form = [
            'license_plate' => $this->vehicle?->license_plate ?? '',
            'owner' => $this->vehicle?->owner ?? '',
            'vehicle_type_id' => $this->vehicle?->vehicle_type_id ?? '',
            'fuel_type_id' => $this->vehicle?->fuel_type_id ?? '',
            'vehicle_model' => $this->vehicle?->vehicle_model ?? '',
            'brand' => $this->vehicle?->brand ?? '',
            'detail' => $this->vehicle?->detail ?? '',
            'ownership_type' => $this->vehicle?->ownership_type ?? 'Inventaris',
            'is_active' => $this->vehicle?->is_active ?? true,
        ];
    }

    public function updated(string $property): void
    {
        if ($property === 'form.license_plate') {
            $this->form['license_plate'] = TextNormalizer::licensePlate($this->form['license_plate'] ?? '');
        }

        if ($property === 'form.owner') {
            $this->form['owner'] = TextNormalizer::titleCase($this->form['owner'] ?? '');
        }
    }

    public function toggleActive(): void
    {
        $this->form['is_active'] = ! (bool) ($this->form['is_active'] ?? false);
    }

    public function save()
    {
        abort_unless(
            auth()->user()?->can($this->vehicle ? 'update_fuel::vehicle' : 'create_fuel::vehicle'),
            403,
        );

        $this->form['license_plate'] = TextNormalizer::licensePlate($this->form['license_plate'] ?? '');
        $this->form['owner'] = TextNormalizer::titleCase($this->form['owner'] ?? '');

        $rules = [
            'form.license_plate' => [
                'required',
                'string',
                'max:20',
                'regex:/^[A-Z]{1,2} \\d{1,4} [A-Z]{1,3}$/',
                Rule::unique('fuel_vehicles', 'license_plate')->ignore($this->vehicle?->getKey()),
            ],
            'form.owner' => ['required', 'string', 'max:255'],
            'form.vehicle_type_id' => ['required', 'integer', 'exists:fuel_vehicle_types,id'],
            'form.fuel_type_id' => ['nullable', 'integer', 'exists:fuel_types,id'],
            'form.vehicle_model' => ['nullable', 'string', 'max:255'],
            'form.brand' => ['nullable', 'string', 'max:255'],
            'form.detail' => ['nullable', 'string', 'max:255'],
            'form.ownership_type' => ['required', 'in:Inventaris,Pribadi'],
            'form.is_active' => ['boolean'],
        ];

        $this->validate($rules, [
            'form.license_plate.regex' => 'Format nomor kendaraan tidak valid. Gunakan format XX YYYY ZZZ, contoh: B 1234 ABC.',
            'form.license_plate.unique' => 'Nomor kendaraan sudah terdaftar.',
            'form.owner.required' => 'Pemilik kendaraan wajib diisi.',
            'form.vehicle_type_id.required' => 'Jenis kendaraan wajib dipilih.',
            'form.fuel_type_id.exists' => 'Jenis BBM tidak valid.',
        ]);

        $data = $this->form;
        $data['fuel_type_id'] = $data['fuel_type_id'] ?: null;
        $data['is_active'] = (bool) $data['is_active'];

        if ($this->vehicle) {
            $this->vehicle->fill($data)->save();
            $vehicle = $this->vehicle;
            $action = 'updated';
            $message = 'Kendaraan berhasil diperbarui.';
        } else {
            $vehicle = FuelVehicle::query()->create($data);
            $action = 'created';
            $message = 'Kendaraan berhasil ditambahkan.';
        }

        AdminActivity::log($action, 'Kendaraan BBM '.$action, $vehicle, [
            'license_plate' => $vehicle->license_plate,
            'owner' => $vehicle->owner,
            'is_active' => $vehicle->is_active,
        ]);

        session()->flash('status', $message);

        return redirect()->route('app.fuel.vehicles.show', $vehicle);
    }

    public function render()
    {
        return view('livewire.fuel.vehicle-form', [
            'vehicleTypes' => FuelVehicleType::query()->orderBy('name')->get(),
            'fuelTypes' => FuelType::query()->orderBy('name')->get(),
        ]);
    }
}
