<?php

namespace Tests\Feature\PettyCash;

use App\Livewire\PettyCash\Dashboard as PettyCashDashboard;
use App\Livewire\PettyCash\DepositForm;
use App\Livewire\PettyCash\ExpenseForm;
use App\Models\PettyCashCategory;
use App\Models\PettyCashDeposit;
use App\Models\PettyCashExpense;
use App\Models\User;
use App\Services\Fuel\PettyCashLedgerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\Concerns\GrantsPettyCashPermissions;
use Tests\TestCase;

class PettyCashPagesTest extends TestCase
{
    use GrantsPettyCashPermissions, RefreshDatabase;

    private User $user;

    private PettyCashCategory $category;

    private PettyCashDeposit $deposit;

    private PettyCashExpense $expense;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->confirmSensitivePassword();

        $this->user = User::factory()->create();
        $this->grantPettyCashPermissions($this->user);

        $this->category = PettyCashCategory::query()->create([
            'name' => 'Operasional Uji',
            'description' => 'Kategori pengujian.',
            'is_active' => true,
        ]);

        $this->deposit = PettyCashLedgerService::createDeposit([
            'date' => now()->toDateString(),
            'amount' => 500_000,
            'description' => 'Pengisian awal kas kecil.',
        ], $this->user);

        $this->expense = PettyCashLedgerService::createExpense([
            'date' => now()->toDateString(),
            'category_id' => $this->category->getKey(),
            'amount' => 100_000,
            'recipient' => 'Toko Uji',
            'description' => 'Pembelian kebutuhan operasional untuk pengujian.',
        ], $this->user);
    }

    public function test_petty_cash_pages_render_for_an_authorized_user(): void
    {
        foreach ([
            'app.petty-cash.deposits.index',
            'app.petty-cash.expenses.index',
            'app.petty-cash.expenses.archive',
            'app.petty-cash.categories',
            'app.petty-cash.deposits.create',
            'app.petty-cash.expenses.create',
        ] as $route) {
            $this->actingAs($this->user)->get(route($route))->assertOk();
        }

        foreach ([
            route('app.petty-cash.deposits.edit', $this->deposit),
            route('app.petty-cash.expenses.edit', $this->expense),
            route('app.petty-cash.expenses.show', $this->expense),
        ] as $url) {
            $this->confirmSensitivePassword();
            $this->actingAs($this->user)->get($url)->assertOk();
        }
    }

    public function test_a_user_without_petty_cash_permissions_is_forbidden(): void
    {
        $plain = User::factory()->create();

        $this->actingAs($plain)->get(route('app.petty-cash.deposits.index'))->assertForbidden();
        $this->actingAs($plain)->get(route('app.petty-cash.expenses.index'))->assertForbidden();
    }

    public function test_the_petty_cash_dashboard_is_available_as_a_dashboard_tab(): void
    {
        $this->actingAs($this->user)
            ->get(route('app.dashboard', ['tab' => 'kas-kecil']))
            ->assertOk()
            ->assertSee('Arus Kas 6 Bulan')
            ->assertSee('Kategori Bulan Ini');

        Livewire::actingAs($this->user)
            ->test(PettyCashDashboard::class, ['embedded' => true])
            ->assertOk()
            ->assertSee('Pengeluaran Terbaru');
    }

    public function test_dashboard_overview_previews_petty_cash(): void
    {
        Livewire::actingAs($this->user)
            ->test(\App\Livewire\Dashboard::class)
            ->assertOk()
            ->assertSee('Ringkasan Semua')
            ->assertSee('Ringkasan Kas Kecil')
            ->assertSee('BON Belum SPJ')
            ->call('setTab', 'kas-kecil')
            ->assertSee('Arus Kas 6 Bulan');
    }

    public function test_petty_cash_reports_generate_pdf_files(): void
    {
        foreach ([
            route('app.petty-cash.reports.cash-book'),
            route('app.petty-cash.reports.deposits'),
            route('app.petty-cash.reports.expenses'),
            route('app.petty-cash.reports.expense-detail', $this->expense),
            route('app.petty-cash.deposits.letter', $this->deposit),
        ] as $url) {
            $response = $this->actingAs($this->user)->get($url);

            $response->assertOk();
            $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
        }
    }

    public function test_a_petty_cash_deposit_can_be_created(): void
    {
        $this->actingAs($this->user);

        Livewire::test(DepositForm::class)
            ->set('form.date', now()->toDateString())
            ->set('form.amount', 100_000)
            ->set('form.description', 'Pengisian tambahan untuk pengujian.')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('petty_cash_deposits', 2);
    }

    public function test_a_petty_cash_expense_can_be_created_when_balance_is_available(): void
    {
        $this->actingAs($this->user);

        Livewire::test(ExpenseForm::class)
            ->set('form.date', now()->toDateString())
            ->set('form.category_id', $this->category->getKey())
            ->set('form.amount', 50_000)
            ->set('form.recipient', 'Toko Tambahan')
            ->set('form.description', 'Pembelian tambahan untuk pengujian form.')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('petty_cash_expenses', 2);
    }

    public function test_an_expense_cannot_be_saved_when_the_balance_is_empty(): void
    {
        PettyCashExpense::query()->forceDelete();
        PettyCashDeposit::query()->forceDelete();

        $this->actingAs($this->user);

        Livewire::test(ExpenseForm::class)
            ->set('form.date', now()->toDateString())
            ->set('form.category_id', $this->category->getKey())
            ->set('form.amount', 50_000)
            ->set('form.recipient', 'Toko Tanpa Saldo')
            ->set('form.description', 'Percobaan pengeluaran tanpa saldo kas kecil.')
            ->call('save')
            ->assertHasErrors('form.amount');

        $this->assertDatabaseCount('petty_cash_expenses', 0);
    }

    public function test_the_legacy_petty_cash_url_redirects_to_the_dashboard_tab(): void
    {
        $this->actingAs($this->user)
            ->get(route('app.petty-cash.dashboard'))
            ->assertRedirect(route('app.dashboard', ['tab' => 'kas-kecil']));
    }

    public function test_the_standalone_spj_menu_is_removed(): void
    {
        $this->actingAs($this->user)
            ->get(route('app.petty-cash.expenses.index'))
            ->assertOk()
            ->assertDontSee(route('app.petty-cash.spj.index'), false);
    }
}
