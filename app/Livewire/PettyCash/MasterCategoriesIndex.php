<?php

namespace App\Livewire\PettyCash;

use App\Livewire\MasterData\MasterDataIndex;
use App\Models\DeletedPettyCashExpense;
use App\Models\PettyCashCategory;
use App\Models\PettyCashExpense;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Kategori Kas Kecil')]
class MasterCategoriesIndex extends MasterDataIndex
{
    protected function deletionBlocked(Model $record): ?string
    {
        $used = PettyCashExpense::query()->where('category_id', $record->getKey())->exists()
            || DeletedPettyCashExpense::query()->where('category_id', $record->getKey())->exists();

        return $used
            ? 'Kategori tidak bisa dihapus karena sudah dipakai pengeluaran kas kecil. Nonaktifkan saja.'
            : null;
    }

    protected function config(): array
    {
        return [
            'title' => 'Kategori Kas Kecil',
            'model' => PettyCashCategory::class,
            'permission' => 'petty_cash::category',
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
                ['key' => 'name', 'label' => 'Nama Kategori', 'type' => 'text', 'required' => true, 'max' => 255, 'case' => 'title'],
                ['key' => 'description', 'label' => 'Keterangan', 'type' => 'textarea'],
                ['key' => 'is_active', 'label' => 'Aktif', 'type' => 'toggle', 'default' => true],
            ],
        ];
    }
}
