<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $category = DB::table('master_assets_category')->where('kode', '3101')->first();

        if ($category === null) {
            return;
        }

        DB::table('master_assets_category')
            ->where('id', $category->id)
            ->update(['boundary_enabled' => true, 'updated_at' => now()]);

        $fieldExists = DB::table('asset_category_fields')
            ->where('category_id', $category->id)
            ->where('key', 'luas_tanah')
            ->exists();

        if (! $fieldExists) {
            DB::table('asset_category_fields')->insert([
                'category_id' => $category->id,
                'key' => 'luas_tanah',
                'label' => 'Luas Tanah',
                'type' => 'number',
                'options' => null,
                'unit' => 'm²',
                'help_text' => 'Terisi otomatis dari luas polygon bila dikosongkan.',
                'is_required' => false,
                'show_in_detail' => true,
                'show_in_pdf' => true,
                'sort_order' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        $category = DB::table('master_assets_category')->where('kode', '3101')->first();

        if ($category === null) {
            return;
        }

        DB::table('master_assets_category')
            ->where('id', $category->id)
            ->update(['boundary_enabled' => false, 'updated_at' => now()]);

        DB::table('asset_category_fields')
            ->where('category_id', $category->id)
            ->where('key', 'luas_tanah')
            ->delete();
    }
};
