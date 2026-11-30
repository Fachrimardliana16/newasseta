<?php

namespace App\Services\Fuel;

use App\Models\FuelType;
use App\Models\FuelVehicle;
use App\Models\FuelVehicleType;
use Illuminate\Support\Facades\DB;

final class FuelVehicleImporter
{
    private const MAX_ROWS = 1000;

    /**
     * @param  array<int, array<string, string>>  $rows
     * @return array{created: int, updated: int, errors: array<int, string>}
     */
    public function import(array $rows): array
    {
        if ($rows === []) {
            return ['created' => 0, 'updated' => 0, 'errors' => ['File tidak berisi baris data.']];
        }

        if (count($rows) > self::MAX_ROWS) {
            return ['created' => 0, 'updated' => 0, 'errors' => ['Maksimal '.self::MAX_ROWS.' baris per impor.']];
        }

        $vehicleTypes = FuelVehicleType::query()->get()
            ->mapWithKeys(fn (FuelVehicleType $type): array => [mb_strtolower(trim($type->name)) => $type]);
        $fuelTypes = FuelType::query()->get()
            ->mapWithKeys(fn (FuelType $type): array => [mb_strtolower(trim($type->name)) => $type]);

        $errors = [];
        $prepared = [];
        $seenPlates = [];

        foreach ($rows as $index => $row) {
            $line = $index + 2;
            $plate = strtoupper(preg_replace('/\s+/', ' ', trim((string) ($row['license_plate'] ?? ''))) ?? '');
            $owner = trim((string) ($row['owner'] ?? ''));
            $vehicleTypeName = trim((string) ($row['vehicle_type'] ?? ''));
            $fuelTypeName = trim((string) ($row['fuel_type'] ?? ''));

            if ($plate === '') {
                $errors[] = 'Baris '.$line.': nomor kendaraan wajib diisi.';

                continue;
            }

            if (mb_strlen($plate) > 20 || preg_match('/^[A-Z]{1,2}\s*\d{1,4}\s*[A-Z]{0,3}$/', $plate) !== 1) {
                $errors[] = 'Baris '.$line.': format nomor kendaraan "'.$plate.'" tidak valid.';
            }

            if (isset($seenPlates[$plate])) {
                $errors[] = 'Baris '.$line.': nomor kendaraan '.$plate.' duplikat di dalam file.';
            }

            $seenPlates[$plate] = true;

            if ($owner === '') {
                $errors[] = 'Baris '.$line.': pemilik wajib diisi.';
            } elseif (mb_strlen($owner) > 255) {
                $errors[] = 'Baris '.$line.': nama pemilik maksimal 255 karakter.';
            }

            if ($vehicleTypeName === '') {
                $errors[] = 'Baris '.$line.': jenis kendaraan wajib diisi.';
            }

            $vehicleType = $vehicleTypes->get(mb_strtolower($vehicleTypeName));
            $fuelType = $fuelTypeName !== '' ? $fuelTypes->get(mb_strtolower($fuelTypeName)) : null;

            if ($vehicleTypeName !== '' && ! $vehicleType) {
                $errors[] = 'Baris '.$line.': jenis kendaraan "'.$vehicleTypeName.'" tidak ditemukan.';
            }

            if ($fuelTypeName !== '' && ! $fuelType) {
                $errors[] = 'Baris '.$line.': jenis BBM "'.$fuelTypeName.'" tidak ditemukan.';
            }

            $ownership = ucfirst(mb_strtolower(trim((string) ($row['ownership_type'] ?? ''))));
            $ownership = $ownership === '' ? 'Inventaris' : $ownership;

            if (! in_array($ownership, ['Inventaris', 'Pribadi'], true)) {
                $errors[] = 'Baris '.$line.': kepemilikan harus Inventaris atau Pribadi.';
            }

            $activeValue = mb_strtolower(trim((string) ($row['is_active'] ?? '')));
            $isActive = match ($activeValue) {
                '', '1', 'ya', 'yes', 'true', 'aktif', 'active', 'y' => true,
                '0', 'tidak', 'no', 'false', 'nonaktif', 'inactive', 'n' => false,
                default => null,
            };

            if ($isActive === null) {
                $errors[] = 'Baris '.$line.': status aktif tidak valid. Gunakan 1/0, ya/tidak, atau aktif/nonaktif.';
            }

            if ($errors !== [] && collect($errors)->contains(fn (string $error): bool => str_starts_with($error, 'Baris '.$line.':'))) {
                continue;
            }

            $prepared[] = [
                'license_plate' => $plate,
                'owner' => $owner,
                'vehicle_type_id' => $vehicleType?->getKey(),
                'fuel_type_id' => $fuelType?->getKey(),
                'vehicle_model' => $this->nullableText($row['vehicle_model'] ?? null, 255),
                'brand' => $this->nullableText($row['brand'] ?? null, 255),
                'detail' => $this->nullableText($row['detail'] ?? null, 255),
                'ownership_type' => $ownership,
                'is_active' => (bool) $isActive,
            ];
        }

        if ($errors !== []) {
            return ['created' => 0, 'updated' => 0, 'errors' => array_slice($errors, 0, 100)];
        }

        $created = 0;
        $updated = 0;

        DB::transaction(function () use ($prepared, &$created, &$updated): void {
            foreach ($prepared as $data) {
                $vehicle = FuelVehicle::query()->withTrashed()->where('license_plate', $data['license_plate'])->first();

                if ($vehicle) {
                    if ($vehicle->trashed()) {
                        $vehicle->restore();
                    }

                    $vehicle->fill($data)->save();
                    $updated++;
                } else {
                    FuelVehicle::query()->create($data);
                    $created++;
                }
            }
        });

        return ['created' => $created, 'updated' => $updated, 'errors' => []];
    }

    private function nullableText(mixed $value, int $maxLength): ?string
    {
        $value = trim((string) ($value ?? ''));

        if ($value === '') {
            return null;
        }

        return mb_substr($value, 0, $maxLength);
    }
}
