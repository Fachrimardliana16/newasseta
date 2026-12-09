<?php

namespace Tests\Feature\Fuel;

use App\Models\Fuel;
use App\Models\FuelBalance;
use App\Models\FuelTransaction;
use App\Models\FuelType;
use App\Models\FuelVehicle;
use App\Models\FuelVehicleType;
use App\Models\User;
use App\Services\Fuel\FuelLedgerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class FuelLedgerTest extends TestCase
{
    use RefreshDatabase;

    private User $actor;

    private FuelType $fuelType;

    private Fuel $fuel;

    private FuelVehicle $vehicle;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actor = User::factory()->create();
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
    }

    public function test_deposits_accumulate_and_capacity_is_enforced(): void
    {
        $first = FuelLedgerService::createDeposit([
            'fuel_type_id' => $this->fuelType->getKey(),
            'date' => now()->toDateString(),
            'deposit_amount' => 600_000,
        ], $this->actor);

        $this->assertSame(600_000.0, (float) $first->remaining_balance);

        $second = FuelLedgerService::createDeposit([
            'fuel_type_id' => $this->fuelType->getKey(),
            'date' => now()->toDateString(),
            'deposit_amount' => 300_000,
        ], $this->actor);

        $this->assertSame(900_000.0, (float) $second->remaining_balance);

        $this->expectException(ValidationException::class);

        FuelLedgerService::createDeposit([
            'fuel_type_id' => $this->fuelType->getKey(),
            'date' => now()->toDateString(),
            'deposit_amount' => 200_000,
        ], $this->actor);
    }

    public function test_a_transaction_uses_the_latest_balance_and_calculates_volume(): void
    {
        FuelLedgerService::createDeposit([
            'fuel_type_id' => $this->fuelType->getKey(),
            'date' => now()->toDateString(),
            'deposit_amount' => 500_000,
        ], $this->actor);

        $transaction = $this->makeTransaction(150_000);

        $this->assertSame(FuelTransaction::STATUS_BON, $transaction->status);
        $this->assertNull($transaction->fuel_receipt);
        $this->assertNull($transaction->invoice);
        $this->assertSame(15.0, (float) $transaction->volume);
        $this->assertSame(350_000.0, (float) $transaction->balance->refresh()->remaining_balance);
        $this->assertMatchesRegularExpression('#^\d{3}/KRT-BBM/(I|II|III|IV|V|VI|VII|VIII|IX|X|XI|XII)/\d{4}$#', $transaction->transaction_number);
    }

    public function test_a_transaction_cannot_exceed_the_available_balance(): void
    {
        FuelLedgerService::createDeposit([
            'fuel_type_id' => $this->fuelType->getKey(),
            'date' => now()->toDateString(),
            'deposit_amount' => 100_000,
        ], $this->actor);

        $this->expectException(ValidationException::class);

        $this->makeTransaction(150_000);
    }

    public function test_editing_an_older_deposit_recalculates_every_later_balance(): void
    {
        $first = FuelLedgerService::createDeposit([
            'fuel_type_id' => $this->fuelType->getKey(),
            'date' => now()->subDay()->toDateString(),
            'deposit_amount' => 300_000,
        ], $this->actor);

        $this->makeTransaction(100_000);

        $second = FuelLedgerService::createDeposit([
            'fuel_type_id' => $this->fuelType->getKey(),
            'date' => now()->toDateString(),
            'deposit_amount' => 200_000,
        ], $this->actor);

        $this->assertSame(400_000.0, (float) $second->remaining_balance);

        FuelLedgerService::updateDeposit($first, [
            'date' => now()->subDay()->toDateString(),
            'deposit_amount' => 400_000,
        ]);

        $this->assertSame(300_000.0, (float) $first->refresh()->remaining_balance);
        $this->assertSame(500_000.0, (float) $second->refresh()->remaining_balance);
    }

    public function test_editing_a_transaction_recalculates_the_balance(): void
    {
        FuelLedgerService::createDeposit([
            'fuel_type_id' => $this->fuelType->getKey(),
            'date' => now()->toDateString(),
            'deposit_amount' => 500_000,
        ], $this->actor);

        $transaction = $this->makeTransaction(100_000);

        FuelLedgerService::updateTransaction($transaction, [
            'fuel_type_id' => $this->fuelType->getKey(),
            'fuel_id' => $this->fuel->getKey(),
            'fuel_vehicle_id' => $this->vehicle->getKey(),
            'usage_date' => now()->toDateString(),
            'amount' => 250_000,
            'usage_description' => 'Perjalanan dinas untuk pengujian pembaruan transaksi.',
        ]);

        $this->assertSame(25.0, (float) $transaction->refresh()->volume);
        $this->assertSame(250_000.0, (float) $transaction->balance->refresh()->remaining_balance);
    }

    public function test_deleting_a_transaction_archives_it_and_restores_the_balance(): void
    {
        FuelLedgerService::createDeposit([
            'fuel_type_id' => $this->fuelType->getKey(),
            'date' => now()->toDateString(),
            'deposit_amount' => 500_000,
        ], $this->actor);

        $transaction = $this->makeTransaction(100_000);
        $number = $transaction->transaction_number;

        FuelLedgerService::deleteTransaction($transaction, $this->actor, 'Salah input nominal transaksi.');

        $this->assertSoftDeleted('fuel_transactions', ['id' => $transaction->getKey()]);
        $this->assertNull($transaction->refresh()->transaction_number);
        $this->assertDatabaseHas('deleted_fuel_transactions', [
            'original_id' => (string) $transaction->getKey(),
            'transaction_number' => $number,
            'deletion_reason' => 'Salah input nominal transaksi.',
            'status' => FuelTransaction::STATUS_BON,
        ]);
        $this->assertSame(500_000.0, (float) FuelBalance::query()->latest('id')->first()->remaining_balance);
    }

    public function test_a_deposit_used_by_a_transaction_cannot_be_deleted(): void
    {
        $balance = FuelLedgerService::createDeposit([
            'fuel_type_id' => $this->fuelType->getKey(),
            'date' => now()->toDateString(),
            'deposit_amount' => 500_000,
        ], $this->actor);

        $this->makeTransaction(100_000);

        $this->expectException(ValidationException::class);

        FuelLedgerService::deleteDeposit($balance);
    }

    public function test_deleting_a_deposit_that_would_make_a_later_balance_negative_is_blocked(): void
    {
        $first = FuelLedgerService::createDeposit([
            'fuel_type_id' => $this->fuelType->getKey(),
            'date' => now()->subDays(2)->toDateString(),
            'deposit_amount' => 500_000,
        ], $this->actor);

        FuelLedgerService::createDeposit([
            'fuel_type_id' => $this->fuelType->getKey(),
            'date' => now()->subDay()->toDateString(),
            'deposit_amount' => 100_000,
        ], $this->actor);

        $this->makeTransaction(550_000);

        try {
            FuelLedgerService::deleteDeposit($first);
            $this->fail('Deleting this deposit should have been rejected.');
        } catch (ValidationException) {
            // Expected: the ledger cannot be allowed to go negative.
        }

        $this->assertNotSoftDeleted('fuel_balances', ['id' => $first->getKey()]);
        $this->assertSame(50_000.0, (float) FuelBalance::query()->latest('id')->first()->remaining_balance);
    }

    public function test_a_zero_deposit_cap_means_unlimited(): void
    {
        $this->fuelType->update(['max_deposit' => 0]);

        $this->assertNull(FuelLedgerService::depositCapacity($this->fuelType));

        $balance = FuelLedgerService::createDeposit([
            'fuel_type_id' => $this->fuelType->getKey(),
            'date' => now()->toDateString(),
            'deposit_amount' => 5_000_000,
        ], $this->actor);

        $this->assertSame(5_000_000.0, (float) $balance->remaining_balance);
    }

    public function test_a_vehicle_registered_for_another_fuel_type_is_rejected(): void
    {
        FuelLedgerService::createDeposit([
            'fuel_type_id' => $this->fuelType->getKey(),
            'date' => now()->toDateString(),
            'deposit_amount' => 500_000,
        ], $this->actor);

        $otherType = FuelType::query()->create([
            'name' => 'Solar Uji',
            'max_deposit' => 1_000_000,
            'is_active' => true,
        ]);

        $this->vehicle->update(['fuel_type_id' => $otherType->getKey()]);

        $this->expectException(ValidationException::class);

        $this->makeTransaction(50_000);
    }

    public function test_a_number_is_released_when_its_transaction_is_archived(): void
    {
        FuelLedgerService::createDeposit([
            'fuel_type_id' => $this->fuelType->getKey(),
            'date' => now()->toDateString(),
            'deposit_amount' => 500_000,
        ], $this->actor);

        $first = $this->makeTransaction(50_000);
        $number = $first->transaction_number;

        FuelLedgerService::deleteTransaction($first, $this->actor, 'Transaksi pembatalan untuk pengujian nomor.');

        $second = $this->makeTransaction(50_000);

        $this->assertSame($number, $second->transaction_number);
    }

    public function test_a_verified_transaction_cannot_be_updated(): void
    {
        FuelLedgerService::createDeposit([
            'fuel_type_id' => $this->fuelType->getKey(),
            'date' => now()->toDateString(),
            'deposit_amount' => 500_000,
        ], $this->actor);

        $transaction = $this->makeTransaction(100_000);
        $transaction->update(['status' => FuelTransaction::STATUS_SELESAI]);

        $this->expectException(ValidationException::class);

        FuelLedgerService::updateTransaction($transaction, [
            'fuel_type_id' => $this->fuelType->getKey(),
            'fuel_id' => $this->fuel->getKey(),
            'fuel_vehicle_id' => $this->vehicle->getKey(),
            'usage_date' => now()->toDateString(),
            'amount' => 50_000,
            'usage_description' => 'Perubahan yang seharusnya ditolak setelah verifikasi.',
        ]);
    }

    private function makeTransaction(float $amount): FuelTransaction
    {
        return FuelLedgerService::createTransaction([
            'fuel_type_id' => $this->fuelType->getKey(),
            'fuel_id' => $this->fuel->getKey(),
            'fuel_vehicle_id' => $this->vehicle->getKey(),
            'usage_date' => now()->toDateString(),
            'amount' => $amount,
            'usage_description' => 'Perjalanan operasional untuk pengujian BBM.',
        ], $this->actor);
    }
}
