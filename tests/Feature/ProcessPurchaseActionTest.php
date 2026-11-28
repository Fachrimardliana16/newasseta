<?php

namespace Tests\Feature;

use App\Actions\ProcessPurchaseAction;
use App\Data\ProcessPurchaseData;
use App\Data\PurchaseItemData;
use App\Data\PurchaseTaxData;
use App\Data\PurchaseUnitData;
use App\Models\Asset;
use App\Models\AssetPurchase;
use App\Models\AssetRequestItem;
use App\Models\AssetRequests;
use App\Models\AssetTax;
use App\Models\MasterAssetsCategory;
use App\Models\MasterAssetsCondition;
use App\Models\MasterAssetsLocation;
use App\Models\MasterAssetsStatus;
use App\Models\MasterTaxType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ProcessPurchaseActionTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private MasterAssetsCategory $category;

    private MasterAssetsLocation $location;

    private MasterAssetsCondition $condition;

    private MasterAssetsStatus $status;

    private AssetRequests $request;

    private AssetRequestItem $item;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        $this->category = MasterAssetsCategory::create([
            'kode' => '3101',
            'name' => 'Kategori Uji',
            'users_id' => $this->user->id,
        ]);

        $this->location = MasterAssetsLocation::create([
            'kode' => '01',
            'name' => 'Lokasi Uji',
            'users_id' => $this->user->id,
        ]);

        $this->condition = MasterAssetsCondition::create([
            'name' => 'Baru',
            'users_id' => $this->user->id,
        ]);

        $this->status = MasterAssetsStatus::create([
            'name' => 'Active',
            'users_id' => $this->user->id,
        ]);

        $this->request = AssetRequests::create([
            'document_number' => 'REQ-TEST-0001',
            'request_origin_type' => 'pusat',
            'date' => '2026-11-20',
            'total_items' => 0,
            'total_quantity' => 0,
            'users_id' => $this->user->id,
            'docs' => '',
            'purchase_status' => 'pending',
            'kepala_sub_bagian' => true,
            'kepala_bagian_umum' => true,
            'kepala_bagian_keuangan' => true,
            'direktur_umum' => true,
            'direktur_utama' => true,
        ]);

        $this->item = AssetRequestItem::create([
            'asset_request_id' => $this->request->id,
            'asset_name' => 'Laptop Uji',
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'quantity' => 2,
            'purpose' => 'Uji pembelian',
            'notes' => 'Catatan item',
        ]);

        $this->request->updateTotals();
    }

    public function test_it_creates_purchases_and_assets_and_marks_the_request_purchased(): void
    {
        $result = ProcessPurchaseAction::run($this->purchaseData([
            new PurchaseUnitData('Lenovo', 10000000, 0),
            new PurchaseUnitData('Lenovo', 11000000, 1000000),
        ]));

        $this->assertSame('purchased', $result->purchase_status);
        $this->assertSame('2026-11-26', $result->purchase_date->toDateString());
        $this->assertSame('Catatan pembelian', $result->purchase_notes);

        $this->assertSame(2, AssetPurchase::count());
        $this->assertSame(2, Asset::count());
        $this->assertSame(0, AssetTax::count());

        $purchases = AssetPurchase::orderBy('item_index')->get();

        $this->assertSame(
            ['3101.00.01.0001.26.11.2026.a', '3101.00.01.0001.26.11.2026.b'],
            $purchases->pluck('assets_number')->all(),
        );

        $this->assertSame([1, 2], $purchases->pluck('item_index')->all());
        $this->assertSame(10000000.0, (float) $purchases[0]->price);
        $this->assertSame(10000000.0, (float) $purchases[0]->book_value);
        $this->assertSame(1000000.0, (float) $purchases[1]->book_value);
        $this->assertSame($this->user->id, $purchases[0]->users_id);

        $assets = Asset::orderBy('assets_number')->get();
        $this->assertCount(2, $assets);
        $this->assertSame('Catatan item', $assets[0]->desc);
        $this->assertSame($this->user->id, $assets[0]->users_id);
        $this->assertSame(10000000.0, (float) $assets[0]->book_value);
    }

    public function test_it_keeps_the_request_in_progress_for_a_partial_purchase(): void
    {
        $this->item->update(['quantity' => 3]);
        $this->request->updateTotals();

        $result = ProcessPurchaseAction::run($this->purchaseData([
            new PurchaseUnitData('Lenovo', 10000000, 0),
        ]));

        $this->assertSame('in_progress', $result->purchase_status);
        $this->assertSame('2026-11-26', $result->purchase_date->toDateString());
        $this->assertNull($result->purchase_notes);
        $this->assertSame(1, AssetPurchase::count());
        $this->assertSame(1, Asset::count());
    }

    public function test_it_creates_taxes_only_for_the_first_unit(): void
    {
        $taxType = MasterTaxType::create([
            'name' => 'Pajak Uji',
            'code' => 'TAX-UJI',
            'period_type' => 'yearly',
            'has_penalty' => false,
            'penalty_type' => 'percentage',
            'penalty_period' => 'monthly',
            'reminder_days' => 30,
            'is_active' => true,
        ]);

        $result = ProcessPurchaseAction::run($this->purchaseData(
            units: [
                new PurchaseUnitData('Lenovo', 10000000, 0),
                new PurchaseUnitData('Lenovo', 11000000, 0),
            ],
            taxes: [
                new PurchaseTaxData($taxType->id, 500000, '2027-06-30', 'Pajak unit pertama'),
            ],
        ));

        $this->assertSame('purchased', $result->purchase_status);
        $this->assertSame(2, Asset::count());
        $this->assertSame(1, AssetTax::count());

        $asset = Asset::orderBy('assets_number')->firstOrFail();
        $tax = AssetTax::firstOrFail();

        $this->assertSame($asset->id, $tax->asset_id);
        $this->assertSame($taxType->id, (int) $tax->tax_type_id);
        $this->assertSame('2027', (string) $tax->tax_year);
        $this->assertSame('pending', $tax->payment_status);
        $this->assertSame('pending', $tax->approval_status);
        $this->assertSame('0.00', (string) $tax->penalty_amount);
        $this->assertSame('Pajak unit pertama', $tax->notes);
    }

    public function test_it_does_not_duplicate_tax_when_purchasing_in_multiple_batches(): void
    {
        $taxType = MasterTaxType::create([
            'name' => 'Pajak Batch Uji',
            'code' => 'TAX-BATCH',
            'period_type' => 'yearly',
            'has_penalty' => false,
            'penalty_type' => 'percentage',
            'penalty_period' => 'monthly',
            'reminder_days' => 30,
            'is_active' => true,
        ]);

        $tax = new PurchaseTaxData($taxType->id, 250000, '2027-06-30', 'Pajak batch');

        ProcessPurchaseAction::run($this->purchaseData(
            [new PurchaseUnitData('Lenovo', 10000000, 0)],
            [$tax],
        ));

        $this->assertSame(1, AssetTax::count());
        $this->assertSame('in_progress', $this->request->fresh()->purchase_status);

        ProcessPurchaseAction::run($this->purchaseData(
            [new PurchaseUnitData('Lenovo', 11000000, 0)],
            [$tax],
        ));

        $this->assertSame(1, AssetTax::count());
        $this->assertSame(2, AssetPurchase::count());
        $this->assertSame('purchased', $this->request->fresh()->purchase_status);
    }

    public function test_it_rejects_items_that_do_not_belong_to_the_request(): void
    {
        $otherRequest = AssetRequests::create([
            'document_number' => 'REQ-TEST-0002',
            'request_origin_type' => 'pusat',
            'date' => '2026-11-20',
            'total_items' => 0,
            'total_quantity' => 0,
            'users_id' => $this->user->id,
            'docs' => '',
            'purchase_status' => 'pending',
        ]);

        $otherItem = AssetRequestItem::create([
            'asset_request_id' => $otherRequest->id,
            'asset_name' => 'Barang Lain',
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'quantity' => 1,
            'purpose' => 'Lain',
        ]);

        $data = new ProcessPurchaseData(
            requestId: $this->request->id,
            purchaseDate: '2026-11-26',
            conditionId: $this->condition->id,
            statusId: $this->status->id,
            fundingSource: 'RKA 2026',
            bookValueExpiry: '2031-11-26',
            purchaseLocation: null,
            vendor: null,
            purchaseNotes: null,
            userId: $this->user->id,
            items: [
                new PurchaseItemData(
                    itemId: $otherItem->id,
                    units: [new PurchaseUnitData('Lenovo', 10000000, 0)],
                ),
            ],
        );

        try {
            ProcessPurchaseAction::run($data);
            $this->fail('Expected invalid cross-request item to be rejected.');
        } catch (ValidationException) {
            // expected
        }

        $this->assertSame(0, AssetPurchase::count());
        $this->assertSame(0, Asset::count());
        $this->assertSame('pending', $this->request->fresh()->purchase_status);
    }

    public function test_it_rejects_more_units_than_the_remaining_quantity(): void
    {
        try {
            ProcessPurchaseAction::run($this->purchaseData([
                new PurchaseUnitData('Lenovo', 10000000, 0),
                new PurchaseUnitData('Lenovo', 11000000, 0),
                new PurchaseUnitData('Lenovo', 12000000, 0),
            ]));
            $this->fail('Expected over-purchase to be rejected.');
        } catch (ValidationException) {
            // expected
        }

        $this->assertSame(0, AssetPurchase::count());
        $this->assertSame(0, Asset::count());
        $this->assertSame('pending', $this->request->fresh()->purchase_status);
    }

    public function test_it_requires_complete_approval_before_purchase(): void
    {
        $this->request->update([
            'kepala_sub_bagian' => false,
            'kepala_bagian_umum' => false,
            'kepala_bagian_keuangan' => false,
            'direktur_umum' => false,
            'direktur_utama' => false,
        ]);

        try {
            ProcessPurchaseAction::run($this->purchaseData([
                new PurchaseUnitData('Lenovo', 10000000, 0),
            ]));
            $this->fail('Expected unapproved purchase to be rejected.');
        } catch (ValidationException) {
            // expected
        }

        $this->assertSame(0, AssetPurchase::count());
        $this->assertSame('pending', $this->request->fresh()->purchase_status);
    }

    public function test_asset_numbers_are_unique_when_multiple_items_share_category_and_location(): void
    {
        $secondItem = AssetRequestItem::create([
            'asset_request_id' => $this->request->id,
            'asset_name' => 'Printer Uji',
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'quantity' => 1,
            'purpose' => 'Uji nomor unik',
        ]);

        $this->request->updateTotals();

        $data = new ProcessPurchaseData(
            requestId: $this->request->id,
            purchaseDate: '2026-11-26',
            conditionId: $this->condition->id,
            statusId: $this->status->id,
            fundingSource: 'RKA 2026',
            bookValueExpiry: '2031-11-26',
            purchaseLocation: null,
            vendor: null,
            purchaseNotes: null,
            userId: $this->user->id,
            items: [
                new PurchaseItemData(
                    itemId: $this->item->id,
                    units: [
                        new PurchaseUnitData('Lenovo', 10000000, 0),
                        new PurchaseUnitData('Lenovo', 11000000, 0),
                    ],
                ),
                new PurchaseItemData(
                    itemId: $secondItem->id,
                    units: [new PurchaseUnitData('Canon', 2000000, 0)],
                ),
            ],
        );

        ProcessPurchaseAction::run($data);

        $numbers = AssetPurchase::orderBy('id')->pluck('assets_number');
        $this->assertCount(3, $numbers);
        $this->assertSame(3, $numbers->unique()->count());
        $this->assertSame(3, Asset::query()->distinct()->count('assets_number'));
    }

    public function test_it_rejects_a_completed_request(): void
    {
        $this->request->update(['purchase_status' => 'purchased']);

        try {
            ProcessPurchaseAction::run($this->purchaseData([
                new PurchaseUnitData('Lenovo', 10000000, 0),
            ]));
            $this->fail('Expected completed request to be rejected.');
        } catch (ValidationException) {
            // expected
        }

        $this->assertSame(0, AssetPurchase::count());
        $this->assertSame(0, Asset::count());
    }

    /**
     * @param  PurchaseUnitData[]  $units
     * @param  PurchaseTaxData[]  $taxes
     */
    private function purchaseData(
        array $units,
        array $taxes = [],
        bool $hasTaxes = false,
    ): ProcessPurchaseData {
        return new ProcessPurchaseData(
            requestId: $this->request->id,
            purchaseDate: '2026-11-26',
            conditionId: $this->condition->id,
            statusId: $this->status->id,
            fundingSource: 'RKA 2026',
            bookValueExpiry: '2031-11-26',
            purchaseLocation: 'Purbolinggo',
            vendor: 'PT Uji',
            purchaseNotes: 'Catatan pembelian',
            userId: $this->user->id,
            items: [
                new PurchaseItemData(
                    itemId: $this->item->id,
                    units: $units,
                    hasTaxes: $hasTaxes || $taxes !== [],
                    taxes: $taxes,
                ),
            ],
        );
    }
}
