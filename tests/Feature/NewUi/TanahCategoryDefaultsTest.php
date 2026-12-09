<?php

namespace Tests\Feature\NewUi;

use App\Models\AssetCategoryField;
use App\Models\MasterAssetsCategory;
use App\Models\User;
use Database\Seeders\AssetCategoryFieldSeeder;
use Database\Seeders\AssetCategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TanahCategoryDefaultsTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_tanah_category_gets_boundary_support_and_a_luas_field(): void
    {
        User::factory()->create();

        $this->seed(AssetCategorySeeder::class);
        $this->seed(AssetCategoryFieldSeeder::class);

        $category = MasterAssetsCategory::query()->where('kode', '3101')->firstOrFail();

        $this->assertTrue($category->boundary_enabled);

        $field = AssetCategoryField::query()
            ->where('category_id', $category->getKey())
            ->where('key', 'luas_tanah')
            ->firstOrFail();

        $this->assertSame('Luas Tanah', $field->label);
        $this->assertSame('number', $field->type);
        $this->assertSame('m²', $field->unit);
        $this->assertTrue($field->show_in_detail);
        $this->assertTrue($field->show_in_pdf);
    }

    public function test_each_seeded_category_gets_its_detail_fields(): void
    {
        User::factory()->create();

        $this->seed(AssetCategorySeeder::class);
        $this->seed(AssetCategoryFieldSeeder::class);

        $expected = [
            '3101' => ['luas_tanah', 'status_sertifikat', 'nomor_sertifikat', 'tanggal_sertifikat', 'batas_utara', 'batas_selatan', 'batas_timur', 'batas_barat'],
            '3103' => ['kapasitas_pompa', 'head_pompa', 'daya_pompa', 'merek_model', 'nomor_seri'],
            '3104' => ['kapasitas_produksi', 'volume_reservoir', 'jumlah_bak'],
            '3105' => ['diameter_pipa', 'panjang_pipa', 'material_pipa', 'tahun_pemasangan'],
            '3106' => ['luas_bangunan', 'jumlah_lantai', 'tahun_bangun', 'nomor_pbg'],
            '3107' => ['merek_model', 'nomor_seri', 'daya_tegangan', 'jadwal_kalibrasi'],
            '3108' => ['nomor_rangka', 'nomor_mesin', 'tahun_kendaraan', 'nomor_bpkb_stnk', 'pajak_berikutnya', 'odometer'],
            '3109' => ['bahan', 'ukuran', 'warna'],
        ];

        foreach ($expected as $kode => $keys) {
            $category = MasterAssetsCategory::query()->where('kode', $kode)->firstOrFail();
            $actual = AssetCategoryField::query()->where('category_id', $category->getKey())->pluck('key')->all();

            foreach ($keys as $key) {
                $this->assertContains($key, $actual, 'Field '.$key.' tidak ada pada kategori '.$kode.'.');
            }
        }
    }

    public function test_rerunning_the_category_seeder_does_not_reenable_a_disabled_boundary(): void
    {
        User::factory()->create();

        $this->seed(AssetCategorySeeder::class);

        $category = MasterAssetsCategory::query()->where('kode', '3101')->firstOrFail();
        $category->update(['boundary_enabled' => false]);

        $this->seed(AssetCategorySeeder::class);

        $this->assertFalse($category->fresh()->boundary_enabled);
    }
}
