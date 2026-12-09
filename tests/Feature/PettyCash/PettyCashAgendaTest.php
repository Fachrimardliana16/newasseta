<?php

namespace Tests\Feature\PettyCash;

use App\Models\PettyCashCategory;
use App\Models\User;
use App\Services\Fuel\PettyCashLedgerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PettyCashAgendaTest extends TestCase
{
    use RefreshDatabase;

    public function test_petty_cash_deposits_and_expenses_do_not_create_agendas(): void
    {
        $user = User::factory()->create();
        $category = PettyCashCategory::query()->create([
            'name' => 'Operasional',
            'is_active' => true,
        ]);

        PettyCashLedgerService::createDeposit([
            'date' => now()->toDateString(),
            'amount' => 1_000_000,
            'description' => 'Pengisian kas untuk pengujian agenda.',
        ], $user);

        PettyCashLedgerService::createExpense([
            'date' => now()->toDateString(),
            'category_id' => $category->getKey(),
            'amount' => 100_000,
            'recipient' => 'Petugas Uji',
            'description' => 'Pengeluaran untuk pengujian agenda.',
        ], $user);

        $this->assertDatabaseCount('agendas', 0);
    }
}
