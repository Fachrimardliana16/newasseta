<?php

namespace App\Livewire\MasterData;

use App\Models\MasterAssetsCategory;
use App\Models\MasterTaxType;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Jenis Pajak')]
class MasterTaxTypesIndex extends MasterDataIndex
{
    protected function config(): array
    {
        return [
            'title' => 'Jenis Pajak',
            'model' => MasterTaxType::class,
            'permission' => 'master::tax::type',
            'with' => ['assetCategory'],
            'search' => ['name', 'code'],
            'order' => 'name',
            'mobile_title' => 'name',
            'mobile_subtitle' => 'code',
            'columns' => [
                ['key' => 'name', 'label' => 'Nama'],
                ['key' => 'code', 'label' => 'Kode'],
                ['key' => 'assetCategory.name', 'label' => 'Kategori'],
                ['key' => 'period_type', 'label' => 'Periode'],
                ['key' => 'reminder_days', 'label' => 'Pengingat (hari)'],
                ['key' => 'is_active', 'label' => 'Aktif', 'format' => 'bool'],
            ],
            'fields' => [
                ['key' => 'name', 'label' => 'Nama', 'type' => 'text', 'required' => true],
                ['key' => 'code', 'label' => 'Kode', 'type' => 'text'],
                [
                    'key' => 'asset_category_id',
                    'label' => 'Kategori Aset',
                    'type' => 'select',
                    'options_model' => MasterAssetsCategory::class,
                    'options_label' => 'name',
                ],
                [
                    'key' => 'period_type',
                    'label' => 'Periode',
                    'type' => 'select',
                    'required' => true,
                    'options' => ['yearly' => 'Tahunan', '5yearly' => '5 Tahun', 'custom' => 'Custom'],
                    'default' => 'yearly',
                ],
                ['key' => 'period_months', 'label' => 'Bulan (custom)', 'type' => 'number'],
                ['key' => 'has_penalty', 'label' => 'Ada Denda', 'type' => 'toggle', 'default' => false],
                [
                    'key' => 'penalty_type',
                    'label' => 'Tipe Denda',
                    'type' => 'select',
                    'options' => ['percentage' => 'Persentase', 'fixed' => 'Nominal Tetap'],
                    'default' => 'percentage',
                ],
                ['key' => 'penalty_percentage', 'label' => 'Nilai Denda', 'type' => 'number'],
                [
                    'key' => 'penalty_period',
                    'label' => 'Periode Denda',
                    'type' => 'select',
                    'options' => ['daily' => 'Harian', 'monthly' => 'Bulanan'],
                    'default' => 'monthly',
                ],
                ['key' => 'reminder_days', 'label' => 'Pengingat (hari)', 'type' => 'number', 'default' => 30],
                ['key' => 'is_active', 'label' => 'Aktif', 'type' => 'toggle', 'default' => true],
                ['key' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea'],
            ],
        ];
    }
}
