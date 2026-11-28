<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AssetDisposal;
use App\Models\AssetMaintenance;
use App\Models\AssetMonitoring;
use App\Models\AssetMutation;
use App\Models\AssetPurchase;
use App\Models\AssetRequestItem;
use App\Models\AssetRequests;
use App\Models\AssetTax;
use App\Models\Employee;
use App\Models\MasterAssetsCategory;
use App\Models\MasterAssetsCondition;
use App\Models\MasterAssetsLocation;
use App\Models\MasterAssetsStatus;
use App\Models\MasterAssetsSubLocation;
use App\Models\MasterAssetsTransactionStatus;
use App\Models\MasterTaxType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Local development dataset only. Never include this in DatabaseSeeder for
 * production environments.
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        fake()->seed(20261126);

        $userIds = User::query()->pluck('id')->all();
        $employeeIds = Employee::query()->pluck('id')->all();
        $departmentIds = Employee::query()->pluck('departments_id')->filter()->unique()->values()->all();

        $categories = MasterAssetsCategory::query()->get()->keyBy('name');
        $conditions = MasterAssetsCondition::query()->get()->keyBy('name');
        $statuses = MasterAssetsStatus::query()->get()->keyBy('name');
        $locations = MasterAssetsLocation::query()->get();
        $subLocations = MasterAssetsSubLocation::query()->get();
        $transactionStatuses = MasterAssetsTransactionStatus::query()->get()->keyBy('name');

        $catalog = [
            'Instalasi Pompa' => [
                ['Pompa Submersible 5 HP', 'Grundfos', 12500000],
                ['Pompa Booster 3 HP', 'DAB', 8500000],
                ['Panel Pompa Otomatis', 'Schneider', 4500000],
            ],
            'Instalasi Transmisi dan Distribusi' => [
                ['Pipa HDPE 4 inch', 'Wavin', 1200000],
                ['Water Meter 2 inch', 'Itron', 2100000],
                ['Gate Valve 4 inch', 'Kitz', 1800000],
            ],
            'Inventaris / Perabot Kantor' => [
                ['Meja Kerja Staff', 'Olympic', 1850000],
                ['Kursi Kerja Ergonomis', 'Chairman', 1450000],
                ['Lemari Arsip Besi', 'Lion', 2300000],
                ['AC Split 1.5 PK', 'Daikin', 5200000],
            ],
            'Peralatan dan Perlengkapan' => [
                ['Laptop Lenovo ThinkPad', 'Lenovo', 14500000],
                ['Printer Laser Multifungsi', 'Canon', 3800000],
                ['Proyektor Ruang Rapat', 'Epson', 7200000],
                ['Genset 5000 Watt', 'Honda', 11000000],
            ],
            'Bangunan dan Gedung' => [
                ['Gedung Kantor Unit IKK', '-', 450000000],
                ['Rumah Dinas Operator', '-', 180000000],
            ],
            'Instalasi Pengolahan Air (IPA/IPAM)' => [
                ['Unit IPA Kapasitas 20 L/s', '-', 750000000],
                ['Clarifier IPA', '-', 320000000],
            ],
            'Kendaraan / Alat Angkut' => [
                ['Motor Operasional', 'Honda', 18500000],
                ['Mobil Pick Up', 'Mitsubishi', 185000000],
                ['Truk Tangki Air', 'Hino', 420000000],
            ],
            'Tanah dan Penyempurnaan Tanah' => [
                ['Tanah Kavling Kantor', '-', 950000000],
            ],
            'Instalasi Sumber Air' => [
                ['Sumur Bor Dalam', '-', 150000000],
                ['Mata Air Broncaptering', '-', 275000000],
            ],
        ];

        $conditionPool = ['Baik', 'Baik', 'Baik', 'Baru', 'Perlu Perbaikan', 'Rusak'];
        $serviceTypes = ['Perbaikan Ringan', 'Perbaikan Sedang', 'Perbaikan Berat', 'Perawatan Berkala'];
        $fundingSources = ['APBD', 'APBN', 'Dana Internal', 'Hibah'];

        $assets = collect();
        $categoryNames = $categories->keys()->all();

        for ($i = 0; $i < 60; $i++) {
            $categoryName = $categoryNames[$i % count($categoryNames)];
            $category = $categories[$categoryName];
            $items = $catalog[$categoryName] ?? [['Aset '.$categoryName, '-', 1000000]];
            [$itemName, $brand, $basePrice] = $items[$i % count($items)];

            $purchaseDate = Carbon::now()->subDays(fake()->numberBetween(60, 2200));
            $conditionName = $conditionPool[array_rand($conditionPool)];
            $statusName = fake()->boolean(88) ? 'Active' : 'Inactive';
            $price = round($basePrice * fake()->randomFloat(2, 0.9, 1.1), 2);

            $assets->push(Asset::create([
                'assets_number' => sprintf('AST-%s-%04d', $purchaseDate->format('Y'), $i + 1),
                'name' => $itemName,
                'category_id' => $category->id,
                'purchase_date' => $purchaseDate->toDateString(),
                'condition_id' => $conditions[$conditionName]->id,
                'price' => $price,
                'funding_source' => $fundingSources[array_rand($fundingSources)],
                'brand' => $brand,
                'book_value' => (string) round($price * fake()->randomFloat(2, 0.02, 0.15), 2),
                'book_value_expiry' => $purchaseDate->copy()->addYears(5)->toDateString(),
                'status_id' => $statuses[$statusName]->id,
                'desc' => 'Data demo untuk pengujian lokal.',
                'users_id' => $userIds[array_rand($userIds)],
            ]));
        }

        // Mutations: 35 assets, one or two mutations each.
        $mutationCounter = 0;
        $mutatedAssets = $assets->shuffle()->take(35);

        foreach ($mutatedAssets as $asset) {
            $rounds = fake()->boolean(35) ? 2 : 1;

            for ($round = 1; $round <= $rounds; $round++) {
                $mutationCounter++;
                $typeName = $round === 1 || fake()->boolean(50) ? 'Transaksi Keluar' : 'Transaksi Masuk';
                $type = $transactionStatuses[$typeName];
                $date = Carbon::now()->subDays(fake()->numberBetween(5, 900));

                AssetMutation::create([
                    'mutations_number' => sprintf('MUT-%s-%04d', $date->format('Y'), $mutationCounter),
                    'mutation_date' => $date->toDateString(),
                    'assets_id' => $asset->id,
                    'assets_number' => $asset->assets_number,
                    'name' => $asset->name,
                    'condition_id' => $asset->condition_id,
                    'employees_id' => $employeeIds[array_rand($employeeIds)],
                    'location_id' => $locations->random()->id,
                    'sub_location_id' => $subLocations->random()->id,
                    'transaction_status_id' => $type->id,
                    'desc' => $typeName === 'Transaksi Keluar'
                        ? 'Serah terima aset kepada pegawai.'
                        : 'Pengembalian aset ke gudang.',
                    'users_id' => $userIds[array_rand($userIds)],
                ]);

                $asset->update(['transaction_status_id' => $type->id]);
            }
        }

        // Maintenance: 18 assets.
        foreach ($assets->shuffle()->take(18) as $asset) {
            $date = Carbon::now()->subDays(fake()->numberBetween(10, 700));

            AssetMaintenance::create([
                'maintenance_date' => $date->toDateString(),
                'location_service' => fake()->randomElement(['Bengkel Mitra Teknik', 'Vendor Resmi', 'Tim Internal']),
                'assets_id' => $asset->id,
                'service_type' => $serviceTypes[array_rand($serviceTypes)],
                'service_cost' => fake()->randomFloat(2, 150000, 7500000),
                'desc' => 'Perawatan berkala dan pengecekan komponen.',
                'users_id' => $userIds[array_rand($userIds)],
            ]);
        }

        // Monitoring: 24 records, condition transitions.
        foreach ($assets->shuffle()->take(24) as $asset) {
            $date = Carbon::now()->subDays(fake()->numberBetween(3, 500));
            $newCondition = $conditions->random();

            AssetMonitoring::create([
                'monitoring_date' => $date->toDateString(),
                'assets_id' => $asset->id,
                'assets_number' => $asset->assets_number,
                'name' => $asset->name,
                'old_condition_id' => $asset->condition_id,
                'new_condition_id' => $newCondition->id,
                'user_id' => $userIds[array_rand($userIds)],
                'desc' => 'Hasil monitoring kondisi aset.',
                'users_id' => $userIds[array_rand($userIds)],
            ]);
        }

        // Disposals: 5 inactive/damaged assets.
        $disposalCounter = 0;
        $disposalCandidates = $assets->filter(
            fn (Asset $asset) => $asset->condition_id === ($conditions['Rusak']->id ?? null)
                || $asset->status_id === ($statuses['Inactive']->id ?? null)
        )->take(5);

        foreach ($disposalCandidates as $asset) {
            $disposalCounter++;
            $date = Carbon::now()->subDays(fake()->numberBetween(5, 300));
            $process = fake()->randomElement(['Dimusnahkan', 'Dijual', 'Dihibahkan', 'Dihapus dari Inventaris']);

            AssetDisposal::create([
                'disposal_date' => $date->toDateString(),
                'disposals_number' => sprintf('DSP-%s-%04d', $date->format('Y'), $disposalCounter),
                'assets_id' => $asset->id,
                'book_value' => (float) $asset->book_value,
                'disposal_reason' => 'Aset sudah tidak layak operasional.',
                'disposal_value' => fake()->randomFloat(2, 0, 1500000),
                'disposal_process' => $process,
                'employee_id' => $employeeIds[array_rand($employeeIds)],
                'petugas_id' => $employeeIds[array_rand($employeeIds)],
                'kepala_sub_bagian_id' => $employeeIds[array_rand($employeeIds)],
                'direktur_id' => $employeeIds[array_rand($employeeIds)],
                'disposal_notes' => 'Disetujui melalui rapat penghapusan aset.',
                'users_id' => $userIds[array_rand($userIds)],
            ]);
        }

        // Requests + items + purchases.
        $requestStatuses = ['pending', 'in_progress', 'purchased', 'cancelled'];

        for ($r = 1; $r <= 4; $r++) {
            $requestDate = Carbon::now()->subDays(fake()->numberBetween(10, 240));
            $status = $requestStatuses[$r - 1];
            $approvedLayers = match ($status) {
                'purchased' => 5,
                'in_progress' => 3,
                default => 0,
            };

            $request = AssetRequests::create([
                'document_number' => sprintf('REQ-%s-%04d', $requestDate->format('Y'), $r),
                'request_origin_type' => fake()->boolean(70) ? 'pusat' : 'cabang',
                'date' => $requestDate->toDateString(),
                'total_items' => 0,
                'total_quantity' => 0,
                'department_id' => $departmentIds[array_rand($departmentIds)],
                'requested_by' => $employeeIds[array_rand($employeeIds)],
                'desc' => 'Permintaan pengadaan kebutuhan operasional.',
                'docs' => '',
                'users_id' => $userIds[array_rand($userIds)],
                'kepala_sub_bagian' => $approvedLayers >= 1,
                'kepala_bagian_umum' => $approvedLayers >= 2,
                'kepala_bagian_keuangan' => $approvedLayers >= 3,
                'direktur_umum' => $approvedLayers >= 4,
                'direktur_utama' => $approvedLayers >= 5,
                'purchase_status' => $status,
                'purchase_date' => $status === 'purchased' ? $requestDate->copy()->addDays(14)->toDateString() : null,
            ]);

            $itemCount = fake()->numberBetween(2, 4);

            for ($itemIndex = 0; $itemIndex < $itemCount; $itemIndex++) {
                $category = $categories->random();
                $items = $catalog[$category->name] ?? [['Aset '.$category->name, '-', 1000000]];
                [$itemName] = $items[array_rand($items)];
                $quantity = fake()->numberBetween(1, 3);
                $location = $locations->random();

                $item = AssetRequestItem::create([
                    'asset_request_id' => $request->id,
                    'asset_name' => $itemName,
                    'category_id' => $category->id,
                    'location_id' => $location->id,
                    'sub_location_id' => $subLocations->where('location_id', $location->id)->first()?->id
                        ?? $subLocations->random()->id,
                    'quantity' => $quantity,
                    'purpose' => 'Kebutuhan operasional unit kerja.',
                ]);

                if ($status === 'purchased') {
                    for ($unit = 1; $unit <= $quantity; $unit++) {
                        AssetPurchase::create([
                            'assetrequest_id' => $request->id,
                            'asset_request_item_id' => $item->id,
                            'document_number' => sprintf('PO-%s-%04d', $requestDate->format('Y'), $r),
                            'assets_number' => sprintf('AST-PO-%s-%04d%02d', $requestDate->format('Y'), $r, $unit),
                            'asset_name' => $itemName,
                            'category_id' => $category->id,
                            'employee_id' => $employeeIds[array_rand($employeeIds)],
                            'location_id' => $location->id,
                            'sub_location_id' => $item->sub_location_id,
                            'purchase_date' => $requestDate->copy()->addDays(14)->toDateString(),
                            'condition_id' => $conditions['Baru']->id,
                            'status_id' => $statuses['Active']->id,
                            'price' => fake()->randomFloat(2, 500000, 20000000),
                            'book_value' => fake()->randomFloat(2, 500000, 20000000),
                            'book_value_expiry' => $requestDate->copy()->addYears(5)->toDateString(),
                            'funding_source' => $fundingSources[array_rand($fundingSources)],
                            'vendor' => fake()->randomElement(['PT Sinar Abadi', 'CV Mitra Teknik', 'Toko Sumber Rejeki']),
                            'brand' => fake()->randomElement(['-', 'Samsung', 'Honda', 'Lenovo']),
                            'purchase_location' => 'Purbolinggo',
                            'item_index' => $itemIndex + 1,
                            'users_id' => $userIds[array_rand($userIds)],
                        ]);
                    }
                }
            }

            $request->updateTotals();
        }

        // Taxes: 25 records across asset/tax-type pairs.
        $taxTypes = MasterTaxType::query()->where('is_active', true)->get();

        if ($taxTypes->isNotEmpty()) {
            foreach ($assets->shuffle()->take(25) as $asset) {
                $taxType = $taxTypes->random();
                $dueDate = fake()->boolean(35)
                    ? Carbon::now()->subDays(fake()->numberBetween(3, 120))
                    : Carbon::now()->addDays(fake()->numberBetween(5, 180));

                $isPaid = $dueDate->isPast() && fake()->boolean(60);
                $status = $isPaid ? 'paid' : ($dueDate->isPast() ? 'overdue' : 'pending');

                AssetTax::create([
                    'asset_id' => $asset->id,
                    'tax_type_id' => $taxType->id,
                    'tax_year' => (int) $dueDate->format('Y'),
                    'tax_amount' => fake()->randomFloat(2, 250000, 25000000),
                    'due_date' => $dueDate->toDateString(),
                    'payment_date' => $isPaid ? $dueDate->copy()->subDays(fake()->numberBetween(1, 10))->toDateString() : null,
                    'payment_status' => $status,
                    'approval_status' => $isPaid ? 'approved' : 'pending',
                    'approved_at' => $isPaid ? $dueDate->copy()->subDays(2) : null,
                    'notes' => 'Data demo pembayaran pajak aset.',
                ]);
            }
        }

        $this->command?->info(sprintf(
            'Demo data created: %d assets, %d mutations, %d requests.',
            $assets->count(),
            $mutationCounter,
            4
        ));
    }
}
