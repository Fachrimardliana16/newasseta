<?php

namespace Tests\Feature\Fuel;

use App\Livewire\Fuel\VehiclesIndex;
use App\Models\FuelType;
use App\Models\FuelVehicle;
use App\Models\FuelVehicleType;
use App\Models\User;
use App\Support\VehicleSpreadsheetReader;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Livewire\Livewire;
use Tests\Concerns\GrantsFuelPermissions;
use Tests\TestCase;
use ZipArchive;

class FuelVehicleImportTest extends TestCase
{
    use GrantsFuelPermissions, RefreshDatabase;

    private User $user;

    private FuelVehicleType $vehicleType;

    private FuelType $fuelType;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->user = User::factory()->create();
        $this->grantFuelPermissions($this->user);

        $this->vehicleType = FuelVehicleType::query()->create([
            'name' => 'Roda Empat Uji',
            'is_active' => true,
        ]);
        $this->fuelType = FuelType::query()->create([
            'name' => 'Premium Uji',
            'max_deposit' => 1_000_000,
            'is_active' => true,
        ]);
    }

    public function test_a_csv_file_can_be_imported_from_the_vehicle_page(): void
    {
        $csv = "nomor_kendaraan;pemilik;jenis_kendaraan;jenis_bbm;model;merek;detail;kepemilikan;aktif\n"
            ."B 1111 AAA;Unit Satu;Roda Empat Uji;Premium Uji;Pickup;Toyota;Unit operasional;Inventaris;1\n"
            ."B 2222 BBB;Unit Dua;Roda Empat Uji;;Matic;Honda;;Pribadi;0\n";

        $this->actingAs($this->user);

        Livewire::test(VehiclesIndex::class)
            ->call('openImport')
            ->set('importFile', UploadedFile::fake()->createWithContent('kendaraan.csv', $csv))
            ->call('importVehicles')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('fuel_vehicles', [
            'license_plate' => 'B 1111 AAA',
            'owner' => 'Unit Satu',
            'ownership_type' => 'Inventaris',
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('fuel_vehicles', [
            'license_plate' => 'B 2222 BBB',
            'owner' => 'Unit Dua',
            'ownership_type' => 'Pribadi',
            'is_active' => false,
        ]);
    }

    public function test_an_existing_vehicle_is_updated_by_license_plate(): void
    {
        FuelVehicle::query()->create([
            'license_plate' => 'B 3333 CCC',
            'owner' => 'Pemilik Lama',
            'vehicle_type_id' => $this->vehicleType->getKey(),
            'ownership_type' => 'Inventaris',
            'is_active' => true,
        ]);

        $csv = "nomor_kendaraan,pemilik,jenis_kendaraan,kepemilikan,aktif\n"
            ."B 3333 CCC,Pemilik Baru,Roda Empat Uji,Pribadi,0\n";

        $this->actingAs($this->user);

        Livewire::test(VehiclesIndex::class)
            ->set('importFile', UploadedFile::fake()->createWithContent('kendaraan.csv', $csv))
            ->call('importVehicles')
            ->assertHasNoErrors();

        $this->assertSame(1, FuelVehicle::query()->count());
        $this->assertDatabaseHas('fuel_vehicles', [
            'license_plate' => 'B 3333 CCC',
            'owner' => 'Pemilik Baru',
            'ownership_type' => 'Pribadi',
            'is_active' => false,
        ]);
    }

    public function test_unknown_vehicle_type_rejects_the_whole_import(): void
    {
        $csv = "nomor_kendaraan,pemilik,jenis_kendaraan\n"
            ."B 4444 DDD,Unit Tidak Valid,Jenis Tidak Ada\n";

        $this->actingAs($this->user);

        Livewire::test(VehiclesIndex::class)
            ->set('importFile', UploadedFile::fake()->createWithContent('kendaraan.csv', $csv))
            ->call('importVehicles')
            ->assertSet('importErrors', fn (array $errors): bool => $errors !== []);

        $this->assertDatabaseMissing('fuel_vehicles', ['license_plate' => 'B 4444 DDD']);
    }

    public function test_the_xlsx_reader_reads_inline_string_cells(): void
    {
        $path = $this->makeXlsx([
            ['nomor_kendaraan', 'pemilik', 'jenis_kendaraan'],
            ['B 5555 EEE', 'Unit Excel', 'Roda Empat Uji'],
        ]);

        $file = new UploadedFile($path, 'kendaraan.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);
        $rows = VehicleSpreadsheetReader::read($file);

        $this->assertSame('B 5555 EEE', $rows[0]['license_plate']);
        $this->assertSame('Unit Excel', $rows[0]['owner']);

        @unlink($path);
    }

    public function test_an_xlsx_file_can_be_imported_from_the_vehicle_page(): void
    {
        $path = $this->makeXlsx([
            ['nomor_kendaraan', 'pemilik', 'jenis_kendaraan', 'aktif'],
            ['B 6666 FFF', 'Unit XLSX', 'Roda Empat Uji', '1'],
        ]);

        $this->actingAs($this->user);

        Livewire::test(VehiclesIndex::class)
            ->set('importFile', UploadedFile::fake()->createWithContent('kendaraan.xlsx', (string) file_get_contents($path)))
            ->call('importVehicles')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('fuel_vehicles', [
            'license_plate' => 'B 6666 FFF',
            'owner' => 'Unit XLSX',
        ]);

        @unlink($path);
    }

    public function test_the_import_template_is_downloadable(): void
    {
        $response = $this->actingAs($this->user)->get(route('app.fuel.vehicles.import-template'));

        $response->assertOk();
        $this->assertStringContainsString('nomor_kendaraan', (string) $response->streamedContent());
    }

    /**
     * @param  array<int, array<int, string>>  $rows
     */
    private function makeXlsx(array $rows): string
    {
        $path = (string) tempnam(sys_get_temp_dir(), 'vehicle-xlsx-');
        $zip = new ZipArchive;
        $zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        $sheetRows = '';

        foreach ($rows as $rowIndex => $row) {
            $sheetRows .= '<row r="'.($rowIndex + 1).'">';

            foreach ($row as $columnIndex => $value) {
                $column = chr(65 + $columnIndex);
                $escaped = htmlspecialchars((string) $value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $sheetRows .= '<c r="'.$column.($rowIndex + 1).'" t="inlineStr"><is><t>'.$escaped.'</t></is></c>';
            }

            $sheetRows .= '</row>';
        }

        $zip->addFromString('xl/worksheets/sheet1.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>'
            .$sheetRows
            .'</sheetData></worksheet>');
        $zip->close();

        return $path;
    }
}
