<?php

namespace Tests\Feature;

use App\Actions\RecordAssetDisposalAction;
use App\Data\RecordAssetDisposalData;
use App\Models\Asset;
use App\Models\AssetDisposal;
use App\Models\Employee;
use App\Models\MasterAssetsCategory;
use App\Models\MasterAssetsCondition;
use App\Models\MasterAssetsLocation;
use App\Models\MasterAssetsStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecordAssetDisposalActionTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Asset $asset;

    private Employee $employee;

    private MasterAssetsStatus $active;

    private MasterAssetsStatus $inactive;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        $category = MasterAssetsCategory::create([
            'kode' => '3101',
            'name' => 'Kategori Uji',
            'users_id' => $this->user->id,
        ]);

        $location = MasterAssetsLocation::create([
            'kode' => '01',
            'name' => 'Lokasi Uji',
            'users_id' => $this->user->id,
        ]);

        $condition = MasterAssetsCondition::create([
            'name' => 'Rusak',
            'users_id' => $this->user->id,
        ]);

        $this->active = MasterAssetsStatus::create([
            'name' => 'Active',
            'users_id' => $this->user->id,
        ]);

        $this->inactive = MasterAssetsStatus::create([
            'name' => 'Inactive',
            'users_id' => $this->user->id,
        ]);

        $this->employee = Employee::create([
            'name' => 'Pegawai Uji',
            'users_id' => $this->user->id,
        ]);

        $this->asset = Asset::create([
            'assets_number' => 'AST-TEST-0002',
            'name' => 'Printer Uji',
            'category_id' => $category->id,
            'purchase_date' => '2024-01-10',
            'condition_id' => $condition->id,
            'price' => 2000000,
            'funding_source' => 'RKA 2024',
            'brand' => 'Canon',
            'book_value' => '500000',
            'book_value_expiry' => '2029-01-10',
            'status_id' => $this->active->id,
            'users_id' => $this->user->id,
        ]);
    }

    public function test_it_creates_a_disposal_and_marks_the_asset_inactive(): void
    {
        $disposal = RecordAssetDisposalAction::run(new RecordAssetDisposalData(
            assetId: $this->asset->id,
            disposalsNumber: 'DSP-TEST-0001',
            disposalDate: '2026-11-26',
            bookValue: 500000,
            disposalValue: 100000,
            disposalReason: 'Rusak berat',
            disposalProcess: 'dimusnahkan',
            employeeId: $this->employee->id,
            disposalNotes: 'Catatan penghapusan',
            userId: $this->user->id,
        ));

        $this->assertSame($this->asset->id, $disposal->assets_id);
        $this->assertSame('DSP-TEST-0001', $disposal->disposals_number);
        $this->assertSame('dimusnahkan', $disposal->disposal_process);
        $this->assertSame('Rusak berat', $disposal->disposal_reason);
        $this->assertSame($this->employee->id, $disposal->employee_id);
        $this->assertSame('Catatan penghapusan', $disposal->disposal_notes);
        $this->assertSame($this->user->id, $disposal->users_id);
        $this->assertSame(500000.0, (float) $disposal->book_value);
        $this->assertSame(100000.0, (float) $disposal->disposal_value);

        $this->assertSame(
            $this->inactive->id,
            $this->asset->fresh()->status_id,
        );
    }

    public function test_it_accepts_the_approval_fields_from_the_full_form(): void
    {
        $petugas = Employee::create([
            'name' => 'Petugas Uji',
            'users_id' => $this->user->id,
        ]);

        $kepala = Employee::create([
            'name' => 'Kepala Uji',
            'users_id' => $this->user->id,
        ]);

        $direktur = Employee::create([
            'name' => 'Direktur Uji',
            'users_id' => $this->user->id,
        ]);

        $disposal = RecordAssetDisposalAction::run(new RecordAssetDisposalData(
            assetId: $this->asset->id,
            disposalsNumber: 'DSP-TEST-0002',
            disposalDate: '2026-11-26',
            bookValue: 500000,
            disposalValue: 0,
            disposalReason: 'Dihibahkan',
            disposalProcess: 'dihibahkan',
            petugasId: $petugas->id,
            kepalaSubBagianId: $kepala->id,
            direkturId: $direktur->id,
            docs: 'disposals/berita-acara.pdf',
            userId: $this->user->id,
        ));

        $this->assertSame($petugas->id, $disposal->petugas_id);
        $this->assertSame($kepala->id, $disposal->kepala_sub_bagian_id);
        $this->assertSame($direktur->id, $disposal->direktur_id);
        $this->assertSame('disposals/berita-acara.pdf', $disposal->docs);
        $this->assertNull($disposal->employee_id);
    }

    public function test_it_still_records_the_disposal_when_the_inactive_status_is_missing(): void
    {
        $this->inactive->delete();

        $disposal = RecordAssetDisposalAction::run(new RecordAssetDisposalData(
            assetId: $this->asset->id,
            disposalsNumber: 'DSP-TEST-0003',
            disposalDate: '2026-11-26',
            bookValue: 500000,
            disposalValue: 0,
            disposalReason: 'Rusak',
            disposalProcess: 'dihapus dari inventaris',
            userId: $this->user->id,
        ));

        $this->assertSame(1, AssetDisposal::count());
        $this->assertSame($this->asset->id, $disposal->assets_id);
        $this->assertSame($this->active->id, $this->asset->fresh()->status_id);
    }
}
