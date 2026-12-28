<?php

namespace Tests\Feature\Fuel;

use App\Livewire\Fuel\TransactionsIndex;
use App\Models\Fuel;
use App\Models\FuelTransaction;
use App\Models\FuelType;
use App\Models\FuelVehicle;
use App\Models\FuelVehicleType;
use App\Models\User;
use App\Services\Fuel\FuelLedgerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\Concerns\GrantsFuelPermissions;
use Tests\TestCase;

class FuelSpjTest extends TestCase
{
    use GrantsFuelPermissions, RefreshDatabase;

    private User $user;

    private FuelType $fuelType;

    private Fuel $fuel;

    private FuelVehicle $vehicle;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('local');
        Storage::fake('public');

        $this->user = User::factory()->create();
        $this->grantFuelPermissions($this->user);
        $this->actingAs($this->user);

        $this->fuelType = FuelType::query()->create([
            'name' => 'Premium Uji',
            'max_deposit' => 1_000_000,
            'is_active' => true,
        ]);
        $this->fuel = Fuel::query()->create([
            'fuel_type_id' => $this->fuelType->getKey(),
            'name' => 'Pertalite Uji',
            'price' => 10_000,
            'unit' => 'Liter',
            'is_active' => true,
        ]);
        $vehicleType = FuelVehicleType::query()->create([
            'name' => 'Roda Empat Uji',
            'is_active' => true,
        ]);
        $this->vehicle = FuelVehicle::query()->create([
            'license_plate' => 'B 1234 TEST',
            'owner' => 'Unit Uji',
            'vehicle_type_id' => $vehicleType->getKey(),
            'fuel_type_id' => $this->fuelType->getKey(),
            'ownership_type' => 'Inventaris',
            'is_active' => true,
        ]);

        FuelLedgerService::createDeposit([
            'fuel_type_id' => $this->fuelType->getKey(),
            'date' => now()->toDateString(),
            'deposit_amount' => 500_000,
        ], $this->user);
    }

    public function test_a_new_transaction_is_recorded_as_a_bon_without_legacy_documents(): void
    {
        $transaction = $this->transaction();

        $this->assertSame(FuelTransaction::STATUS_BON, $transaction->status);
        $this->assertNull($transaction->fuel_receipt);
        $this->assertNull($transaction->invoice);
        $this->assertNull($transaction->verified_at);
    }

    public function test_spj_verification_requires_both_supporting_files(): void
    {
        $transaction = $this->transaction();

        Livewire::test(TransactionsIndex::class)
            ->call('openVerify', $transaction->id)
            ->call('submitVerify')
            ->assertHasErrors(['spjReceipt', 'spjRequestDocument']);

        $this->assertSame(FuelTransaction::STATUS_BON, $transaction->fresh()->status);
    }

    public function test_spj_verification_stores_private_proofs_and_marks_the_transaction_done(): void
    {
        $transaction = $this->transaction();

        Livewire::test(TransactionsIndex::class)
            ->call('openVerify', $transaction->id)
            ->set('spjReceipt', UploadedFile::fake()->image('nota.jpg', 800, 600))
            ->set('spjRequestDocument', UploadedFile::fake()->create('form.pdf', 100, 'application/pdf'))
            ->set('verificationNote', 'Dokumen lengkap.')
            ->call('submitVerify')
            ->assertHasNoErrors()
            ->assertDispatched('app-notification', type: 'success', message: 'SPJ '.$transaction->transaction_number.' berhasil diverifikasi.');

        $transaction->refresh();

        $this->assertSame(FuelTransaction::STATUS_SELESAI, $transaction->status);
        $this->assertSame($this->user->getKey(), $transaction->verified_by);
        $this->assertNotNull($transaction->verified_at);
        $this->assertNotNull($transaction->spj_receipt);
        $this->assertNotNull($transaction->spj_request_document);
        Storage::disk('local')->assertExists($transaction->spj_receipt);
        Storage::disk('local')->assertExists($transaction->spj_request_document);
        Storage::disk('public')->assertMissing($transaction->spj_receipt);
    }

    public function test_the_transaction_detail_pdf_renders_with_private_spj_documents(): void
    {
        $transaction = $this->transaction();

        Livewire::test(TransactionsIndex::class)
            ->call('openVerify', $transaction->id)
            ->set('spjReceipt', UploadedFile::fake()->image('nota.jpg', 600, 400))
            ->set('spjRequestDocument', UploadedFile::fake()->image('form.jpg', 600, 400))
            ->call('submitVerify')
            ->assertHasNoErrors();

        $response = $this->actingAs($this->user)
            ->get(route('app.fuel.reports.transaction-detail', $transaction->fresh()));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
    }

    public function test_a_verifier_can_open_the_transactions_page_and_verify_a_bon(): void
    {
        $transaction = $this->transaction();

        $verifier = User::factory()->create();
        $verifier->givePermissionTo('verify_fuel::transaction');

        $this->actingAs($verifier)
            ->get(route('app.fuel.transactions.index'))
            ->assertOk();

        $this->actingAs($verifier)
            ->get('/app')
            ->assertOk()
            ->assertSee('Transaksi BBM');

        Livewire::actingAs($verifier)
            ->test(TransactionsIndex::class)
            ->call('openVerify', $transaction->id)
            ->assertHasNoErrors()
            ->assertSet('verifyingId', (string) $transaction->getKey());

        $this->actingAs($verifier)
            ->get(route('app.fuel.transactions.show', $transaction))
            ->assertForbidden();
    }

    public function test_a_user_without_fuel_permissions_cannot_open_the_transactions_page(): void
    {
        $plain = User::factory()->create();

        $this->actingAs($plain)
            ->get(route('app.fuel.transactions.index'))
            ->assertForbidden();

        Livewire::actingAs($plain)
            ->test(TransactionsIndex::class)
            ->assertForbidden();
    }

    public function test_a_view_only_user_cannot_verify_a_bon(): void
    {
        $transaction = $this->transaction();

        $viewer = User::factory()->create();
        $viewer->givePermissionTo(['view_any_fuel::transaction', 'view_fuel::transaction']);

        $this->actingAs($viewer)
            ->get(route('app.fuel.transactions.index'))
            ->assertOk();

        Livewire::actingAs($viewer)
            ->test(TransactionsIndex::class)
            ->call('openVerify', $transaction->id)
            ->assertForbidden();
    }

    public function test_the_transaction_list_can_be_filtered_by_status(): void
    {
        $bon = $this->transaction();
        $done = $this->transaction();
        $done = $this->verify($done);

        Livewire::test(TransactionsIndex::class)
            ->set('status', 'bon')
            ->assertSee($bon->transaction_number)
            ->assertDontSee($done->transaction_number);

        Livewire::test(TransactionsIndex::class)
            ->set('status', 'selesai')
            ->assertSee($done->transaction_number)
            ->assertDontSee($bon->transaction_number);
    }

    public function test_the_verify_query_opens_the_modal_for_a_bon_only(): void
    {
        $bon = $this->transaction();
        $done = $this->verify($this->transaction());

        Livewire::withQueryParams(['verify' => (string) $bon->getKey()])
            ->test(TransactionsIndex::class)
            ->assertSet('verifyingId', (string) $bon->getKey())
            ->assertSeeHtml('id="fuel-spj-modal-title"');

        Livewire::withQueryParams(['verify' => (string) $done->getKey()])
            ->test(TransactionsIndex::class)
            ->assertDontSeeHtml('id="fuel-spj-modal-title"');

        Livewire::withQueryParams(['verify' => '999999'])
            ->test(TransactionsIndex::class)
            ->assertOk();
    }

    public function test_a_verified_transaction_cannot_be_edited(): void
    {
        $transaction = $this->verify($this->transaction());

        $blocked = false;

        try {
            FuelLedgerService::updateTransaction($transaction, [
                'fuel_type_id' => $this->fuelType->getKey(),
                'fuel_id' => $this->fuel->getKey(),
                'fuel_vehicle_id' => $this->vehicle->getKey(),
                'usage_date' => now()->toDateString(),
                'amount' => 50_000,
                'usage_description' => 'Perubahan setelah verifikasi.',
            ]);
        } catch (ValidationException) {
            $blocked = true;
        }

        $this->assertTrue($blocked);

        $this->confirmSensitivePassword();

        $this->actingAs($this->user)
            ->get(route('app.fuel.transactions.edit', $transaction))
            ->assertForbidden();
    }

    public function test_deleting_a_verified_transaction_archives_its_status_and_spj_paths(): void
    {
        $transaction = $this->verify($this->transaction());

        FuelLedgerService::deleteTransaction($transaction, $this->user, 'Penghapusan untuk pengujian arsip transaksi.');

        $this->assertDatabaseHas('deleted_fuel_transactions', [
            'original_id' => (string) $transaction->getKey(),
            'status' => FuelTransaction::STATUS_SELESAI,
            'spj_receipt' => 'fuel/spj/receipt.webp',
            'spj_request_document' => 'fuel/spj/form.pdf',
        ]);
    }

    private function transaction(float $amount = 100_000): FuelTransaction
    {
        return FuelLedgerService::createTransaction([
            'fuel_type_id' => $this->fuelType->getKey(),
            'fuel_id' => $this->fuel->getKey(),
            'fuel_vehicle_id' => $this->vehicle->getKey(),
            'usage_date' => now()->toDateString(),
            'amount' => $amount,
            'usage_description' => 'Perjalanan dinas untuk pengujian SPJ BBM.',
        ], $this->user);
    }

    private function verify(FuelTransaction $transaction): FuelTransaction
    {
        Storage::disk('local')->put('fuel/spj/receipt.webp', 'receipt');
        Storage::disk('local')->put('fuel/spj/form.pdf', 'form');

        return FuelLedgerService::verifyTransaction($transaction, [
            'spj_receipt' => 'fuel/spj/receipt.webp',
            'spj_request_document' => 'fuel/spj/form.pdf',
            'verification_note' => 'Dokumen lengkap.',
        ], $this->user);
    }
}
