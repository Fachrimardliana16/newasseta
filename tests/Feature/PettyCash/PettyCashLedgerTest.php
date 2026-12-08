<?php

namespace Tests\Feature\PettyCash;

use App\Models\PettyCashCategory;
use App\Models\PettyCashExpense;
use App\Models\User;
use App\Services\Fuel\PettyCashLedgerService;
use App\Settings\GeneralSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class PettyCashLedgerTest extends TestCase
{
    use RefreshDatabase;

    private User $actor;

    private PettyCashCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actor = User::factory()->create();
        $this->category = PettyCashCategory::query()->create([
            'name' => 'Operasional Uji',
            'is_active' => true,
        ]);
    }

    public function test_deposits_and_expenses_form_a_running_balance(): void
    {
        PettyCashLedgerService::createDeposit([
            'date' => now()->toDateString(),
            'amount' => 500_000,
            'description' => 'Pengisian awal kas kecil.',
        ], $this->actor);

        $expense = $this->makeExpense(200_000);

        $this->assertMatchesRegularExpression('/^PKK-\d{8}-001$/', $expense->expense_number);
        $this->assertSame(300_000.0, PettyCashLedgerService::balance());
    }

    public function test_deposit_cap_is_based_on_the_remaining_balance(): void
    {
        $settings = app(GeneralSettings::class);
        $settings->petty_cash_max_balance = 1_000_000;
        $settings->save();

        PettyCashLedgerService::createDeposit([
            'date' => now()->toDateString(),
            'amount' => 600_000,
        ], $this->actor);

        $this->assertSame(400_000.0, PettyCashLedgerService::depositCapacity());

        $this->expectException(ValidationException::class);

        PettyCashLedgerService::createDeposit([
            'date' => now()->toDateString(),
            'amount' => 500_000,
        ], $this->actor);
    }

    public function test_a_zero_deposit_cap_means_unlimited(): void
    {
        $settings = app(GeneralSettings::class);
        $settings->petty_cash_max_balance = 0;
        $settings->save();

        $this->assertNull(PettyCashLedgerService::depositCapacity());

        PettyCashLedgerService::createDeposit([
            'date' => now()->toDateString(),
            'amount' => 5_000_000,
        ], $this->actor);

        $this->assertSame(5_000_000.0, PettyCashLedgerService::balance());
    }

    public function test_an_expense_cannot_exceed_the_available_balance(): void
    {
        PettyCashLedgerService::createDeposit([
            'date' => now()->toDateString(),
            'amount' => 100_000,
        ], $this->actor);

        $this->expectException(ValidationException::class);

        $this->makeExpense(150_000);
    }

    public function test_editing_an_expense_returns_the_original_amount_to_the_available_balance(): void
    {
        PettyCashLedgerService::createDeposit([
            'date' => now()->toDateString(),
            'amount' => 500_000,
        ], $this->actor);

        $expense = $this->makeExpense(400_000);

        PettyCashLedgerService::updateExpense($expense, [
            'date' => now()->toDateString(),
            'category_id' => $this->category->getKey(),
            'amount' => 450_000,
            'recipient' => 'Toko Uji',
            'description' => 'Perubahan nominal pengeluaran untuk pengujian.',
        ]);

        $this->assertSame(50_000.0, PettyCashLedgerService::balance());
    }

    public function test_deleting_an_expense_archives_it_and_restores_the_balance(): void
    {
        PettyCashLedgerService::createDeposit([
            'date' => now()->toDateString(),
            'amount' => 500_000,
        ], $this->actor);

        $expense = $this->makeExpense(125_000);
        $number = $expense->expense_number;

        PettyCashLedgerService::deleteExpense($expense, $this->actor, 'Salah input pengeluaran kas kecil.');

        $this->assertSoftDeleted('petty_cash_expenses', ['id' => $expense->getKey()]);
        $this->assertStringStartsWith('DELETED-', $expense->refresh()->expense_number);
        $this->assertDatabaseHas('deleted_petty_cash_expenses', [
            'original_id' => (string) $expense->getKey(),
            'expense_number' => $number,
            'deletion_reason' => 'Salah input pengeluaran kas kecil.',
        ]);
        $this->assertSame(500_000.0, PettyCashLedgerService::balance());
    }

    public function test_a_deposit_cannot_be_deleted_when_it_would_make_the_balance_negative(): void
    {
        $deposit = PettyCashLedgerService::createDeposit([
            'date' => now()->subDay()->toDateString(),
            'amount' => 100_000,
        ], $this->actor);

        PettyCashLedgerService::createDeposit([
            'date' => now()->toDateString(),
            'amount' => 100_000,
        ], $this->actor);

        $this->makeExpense(150_000);

        $this->expectException(ValidationException::class);

        PettyCashLedgerService::deleteDeposit($deposit);
    }

    private function makeExpense(float $amount): PettyCashExpense
    {
        return PettyCashLedgerService::createExpense([
            'date' => now()->toDateString(),
            'category_id' => $this->category->getKey(),
            'amount' => $amount,
            'recipient' => 'Toko Uji',
            'description' => 'Pembelian kebutuhan operasional untuk pengujian.',
        ], $this->actor);
    }
}
