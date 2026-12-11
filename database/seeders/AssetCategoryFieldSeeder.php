<?php

namespace Database\Seeders;

use App\Models\AssetCategoryField;
use App\Models\MasterAssetsCategory;
use Illuminate\Database\Seeder;

class AssetCategoryFieldSeeder extends Seeder
{
    public function run(): void
    {
        $fields = [
            '3101' => [
                ['key' => 'luas_tanah', 'label' => 'Luas Tanah', 'type' => 'number', 'unit' => 'm²', 'help_text' => 'Terisi otomatis dari luas polygon bila dikosongkan.'],
                ['key' => 'status_sertifikat', 'label' => 'Status Sertifikat', 'type' => 'text', 'help_text' => 'Contoh: SHM, HGB, Hak Pakai.'],
                ['key' => 'nomor_sertifikat', 'label' => 'Nomor Sertifikat', 'type' => 'text'],
                ['key' => 'tanggal_sertifikat', 'label' => 'Tanggal Sertifikat', 'type' => 'date'],
                ['key' => 'batas_utara', 'label' => 'Batas Utara', 'type' => 'text'],
                ['key' => 'batas_selatan', 'label' => 'Batas Selatan', 'type' => 'text'],
                ['key' => 'batas_timur', 'label' => 'Batas Timur', 'type' => 'text'],
                ['key' => 'batas_barat', 'label' => 'Batas Barat', 'type' => 'text'],
            ],
            '3103' => [
                ['key' => 'kapasitas_pompa', 'label' => 'Kapasitas Pompa', 'type' => 'number', 'unit' => 'm³/jam'],
                ['key' => 'head_pompa', 'label' => 'Head Pompa', 'type' => 'number', 'unit' => 'm'],
                ['key' => 'daya_pompa', 'label' => 'Daya Pompa', 'type' => 'number', 'unit' => 'kW'],
                ['key' => 'merek_model', 'label' => 'Merek / Model', 'type' => 'text'],
                ['key' => 'nomor_seri', 'label' => 'Nomor Seri', 'type' => 'text'],
            ],
            '3104' => [
                ['key' => 'kapasitas_produksi', 'label' => 'Kapasitas Produksi', 'type' => 'number', 'unit' => 'L/detik'],
                ['key' => 'volume_reservoir', 'label' => 'Volume Reservoir', 'type' => 'number', 'unit' => 'm³'],
                ['key' => 'jumlah_bak', 'label' => 'Jumlah Bak', 'type' => 'number', 'unit' => 'unit'],
            ],
            '3105' => [
                ['key' => 'diameter_pipa', 'label' => 'Diameter Pipa', 'type' => 'number', 'unit' => 'mm'],
                ['key' => 'panjang_pipa', 'label' => 'Panjang Pipa', 'type' => 'number', 'unit' => 'm'],
                ['key' => 'material_pipa', 'label' => 'Material Pipa', 'type' => 'text'],
                ['key' => 'tahun_pemasangan', 'label' => 'Tahun Pemasangan', 'type' => 'number', 'unit' => 'tahun'],
            ],
            '3106' => [
                ['key' => 'luas_bangunan', 'label' => 'Luas Bangunan', 'type' => 'number', 'unit' => 'm²'],
                ['key' => 'jumlah_lantai', 'label' => 'Jumlah Lantai', 'type' => 'number', 'unit' => 'lantai'],
                ['key' => 'tahun_bangun', 'label' => 'Tahun Bangun / Renovasi', 'type' => 'number', 'unit' => 'tahun'],
                ['key' => 'nomor_pbg', 'label' => 'Nomor PBG / IMB', 'type' => 'text'],
            ],
            '3107' => [
                ['key' => 'merek_model', 'label' => 'Merek / Model', 'type' => 'text'],
                ['key' => 'nomor_seri', 'label' => 'Nomor Seri', 'type' => 'text'],
                ['key' => 'daya_tegangan', 'label' => 'Daya / Tegangan', 'type' => 'text', 'help_text' => 'Contoh: 220 V / 1.500 W.'],
                ['key' => 'jadwal_kalibrasi', 'label' => 'Jadwal Kalibrasi Berikutnya', 'type' => 'date'],
            ],
            '3108' => [
                ['key' => 'nomor_rangka', 'label' => 'Nomor Rangka', 'type' => 'text'],
                ['key' => 'nomor_mesin', 'label' => 'Nomor Mesin', 'type' => 'text'],
                ['key' => 'tahun_kendaraan', 'label' => 'Tahun Kendaraan', 'type' => 'number', 'unit' => 'tahun'],
                ['key' => 'nomor_bpkb_stnk', 'label' => 'Nomor BPKB / STNK', 'type' => 'text'],
                ['key' => 'pajak_berikutnya', 'label' => 'Pajak Berikutnya', 'type' => 'date'],
                ['key' => 'odometer', 'label' => 'Odometer', 'type' => 'number', 'unit' => 'km'],
            ],
            '3109' => [
                ['key' => 'bahan', 'label' => 'Bahan', 'type' => 'text'],
                ['key' => 'ukuran', 'label' => 'Ukuran', 'type' => 'text'],
                ['key' => 'warna', 'label' => 'Warna', 'type' => 'text'],
            ],
        ];

        foreach ($fields as $kode => $categoryFields) {
            $category = MasterAssetsCategory::withoutGlobalScopes()->where('kode', $kode)->first();

            if ($category === null) {
                continue;
            }

            foreach ($categoryFields as $index => $field) {
                AssetCategoryField::withoutGlobalScopes()->firstOrCreate(
                    [
                        'category_id' => $category->getKey(),
                        'key' => $field['key'],
                    ],
                    [
                        'label' => $field['label'],
                        'type' => $field['type'],
                        'unit' => $field['unit'] ?? null,
                        'help_text' => $field['help_text'] ?? null,
                        'is_required' => false,
                        'show_in_detail' => true,
                        'show_in_pdf' => true,
                        'sort_order' => $index,
                    ],
                );
            }
        }
    }
}
