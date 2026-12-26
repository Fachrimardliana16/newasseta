<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Dummy ATK items for trying QR label printing and scan-based pickup.
     *
     * @var array<int, array{name: string, barcode: string, category: string, unit: string, stock: int, min_stock: int, price: int, notes: string}>
     */
    private array $items = [
        ['name' => 'Kertas HVS A4 70gsm', 'barcode' => 'ATK-00001', 'category' => 'Kertas', 'unit' => 'rim', 'stock' => 25, 'min_stock' => 5, 'price' => 55000, 'notes' => 'Data contoh untuk uji QR'],
        ['name' => 'Pulpen Hitam', 'barcode' => 'ATK-00002', 'category' => 'Alat Tulis', 'unit' => 'pcs', 'stock' => 40, 'min_stock' => 10, 'price' => 3500, 'notes' => 'Data contoh untuk uji QR'],
        ['name' => 'Pulpen Biru', 'barcode' => 'ATK-00003', 'category' => 'Alat Tulis', 'unit' => 'pcs', 'stock' => 6, 'min_stock' => 10, 'price' => 3500, 'notes' => 'Data contoh: stok menipis'],
        ['name' => 'Pensil 2B', 'barcode' => 'ATK-00004', 'category' => 'Alat Tulis', 'unit' => 'pcs', 'stock' => 30, 'min_stock' => 5, 'price' => 4000, 'notes' => 'Data contoh untuk uji QR'],
        ['name' => 'Spidol Whiteboard', 'barcode' => 'ATK-00005', 'category' => 'Alat Tulis', 'unit' => 'pcs', 'stock' => 4, 'min_stock' => 6, 'price' => 12000, 'notes' => 'Data contoh: stok menipis'],
        ['name' => 'Buku Agenda', 'barcode' => 'ATK-00006', 'category' => 'Buku', 'unit' => 'pcs', 'stock' => 15, 'min_stock' => 3, 'price' => 35000, 'notes' => 'Data contoh untuk uji QR'],
        ['name' => 'Map Plastik', 'barcode' => 'ATK-00007', 'category' => 'Perlengkapan', 'unit' => 'pcs', 'stock' => 0, 'min_stock' => 5, 'price' => 2500, 'notes' => 'Data contoh: stok habis'],
        ['name' => 'Stapler', 'barcode' => 'ATK-00008', 'category' => 'Perlengkapan', 'unit' => 'pcs', 'stock' => 8, 'min_stock' => 2, 'price' => 25000, 'notes' => 'Data contoh untuk uji QR'],
        ['name' => 'Isi Stapler', 'barcode' => 'ATK-00009', 'category' => 'Perlengkapan', 'unit' => 'box', 'stock' => 12, 'min_stock' => 3, 'price' => 8000, 'notes' => 'Data contoh untuk uji QR'],
        ['name' => 'Tinta Printer', 'barcode' => 'ATK-00010', 'category' => 'Perlengkapan', 'unit' => 'botol', 'stock' => 3, 'min_stock' => 4, 'price' => 85000, 'notes' => 'Data contoh: stok menipis'],
    ];

    public function up(): void
    {
        if (app()->environment('testing')) {
            return;
        }

        $now = now();

        foreach ($this->items as $item) {
            $exists = DB::table('atk_items')
                ->where('barcode', $item['barcode'])
                ->orWhere('name', $item['name'])
                ->exists();

            if ($exists) {
                continue;
            }

            DB::table('atk_items')->insert([
                'id' => (string) Str::uuid(),
                'name' => $item['name'],
                'barcode' => $item['barcode'],
                'category' => $item['category'],
                'unit' => $item['unit'],
                'stock' => $item['stock'],
                'min_stock' => $item['min_stock'],
                'price' => $item['price'],
                'notes' => $item['notes'],
                'users_id' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('atk_items')
            ->whereIn('barcode', array_column($this->items, 'barcode'))
            ->whereIn('name', array_column($this->items, 'name'))
            ->delete();
    }
};
