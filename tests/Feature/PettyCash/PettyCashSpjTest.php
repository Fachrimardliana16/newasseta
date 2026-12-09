<?php

namespace Tests\Feature\PettyCash;

use App\Livewire\PettyCash\DepositsIndex;
use App\Livewire\PettyCash\ExpenseForm;
use App\Livewire\PettyCash\ExpensesIndex;
use App\Models\PettyCashCategory;
use App\Models\PettyCashExpense;
use App\Models\User;
use App\Services\Fuel\PettyCashLedgerService;
use App\Support\Wib;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\Concerns\GrantsPettyCashPermissions;
use Tests\TestCase;

class PettyCashSpjTest extends TestCase
{
    use GrantsPettyCashPermissions, RefreshDatabase;

    private User $user;

    private PettyCashCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('local');
        Storage::fake('public');

        $this->user = User::factory()->create();
        $this->grantPettyCashPermissions($this->user);
        $this->actingAs($this->user);

        $this->category = PettyCashCategory::query()->create([
            'name' => 'Operasional',
            'is_active' => true,
        ]);

        PettyCashLedgerService::createDeposit([
            'date' => Wib::now()->toDateString(),
            'amount' => 5_000_000,
        ], $this->user);
    }

    public function test_a_new_expense_is_recorded_as_an_unverified_bon(): void
    {
        Livewire::test(ExpenseForm::class)
            ->set('form.date', Wib::now()->toDateString())
            ->set('form.category_id', $this->category->getKey())
            ->set('form.amount', 250_000)
            ->set('form.recipient', 'Petugas Kebersihan')
            ->set('form.description', 'Pembelian perlengkapan kebersihan.')
            ->call('save')
            ->assertHasNoErrors();

        $expense = PettyCashExpense::query()->latest('id')->firstOrFail();

        $this->assertSame(PettyCashExpense::STATUS_BON, $expense->status);
        $this->assertNull($expense->receipt);
        $this->assertNull($expense->request_document);
        $this->assertNull($expense->verified_at);
    }

    public function test_low_balance_warning_is_shown_on_petty_cash_pages(): void
    {
        Livewire::test(ExpensesIndex::class)
            ->assertSee('Saldo Kas Kecil menipis')
            ->assertSee('Segera ajukan deposit');

        Livewire::test(DepositsIndex::class)
            ->assertSee('Saldo Kas Kecil menipis');
    }

    public function test_spj_verification_requires_both_supporting_files(): void
    {
        $expense = $this->bon();

        Livewire::test(ExpensesIndex::class)
            ->call('openVerify', $expense->id)
            ->call('submitVerify')
            ->assertHasErrors(['spjReceipt', 'spjRequestDocument']);

        $this->assertSame(PettyCashExpense::STATUS_BON, $expense->fresh()->status);
    }

    public function test_spj_verification_stores_private_proofs_and_marks_the_expense_done(): void
    {
        $expense = $this->bon();

        Livewire::test(ExpensesIndex::class)
            ->call('openVerify', $expense->id)
            ->set('spjReceipt', UploadedFile::fake()->image('nota.jpg', 800, 600))
            ->set('spjRequestDocument', UploadedFile::fake()->create('form.pdf', 100, 'application/pdf'))
            ->set('verificationNote', 'Dokumen lengkap.')
            ->call('submitVerify')
            ->assertHasNoErrors()
            ->assertDispatched('app-notification', type: 'success', message: 'SPJ '.$expense->expense_number.' berhasil diverifikasi.');

        $expense->refresh();

        $this->assertSame(PettyCashExpense::STATUS_SELESAI, $expense->status);
        $this->assertSame($this->user->getKey(), $expense->verified_by);
        $this->assertNotNull($expense->verified_at);
        $this->assertNotNull($expense->spj_receipt);
        $this->assertNotNull($expense->spj_request_document);
        Storage::disk('local')->assertExists($expense->spj_receipt);
        Storage::disk('local')->assertExists($expense->spj_request_document);
        Storage::disk('public')->assertMissing($expense->spj_receipt);
    }

    public function test_a_verifier_can_open_the_expenses_page_and_verify_a_bon(): void
    {
        $expense = $this->bon();

        $verifier = User::factory()->create();
        $verifier->givePermissionTo('verify_petty_cash::expense');

        $this->actingAs($verifier)
            ->get(route('app.petty-cash.expenses.index'))
            ->assertOk();

        $this->actingAs($verifier)
            ->get('/app')
            ->assertOk()
            ->assertSee('Pengeluaran Kas')
            ->assertDontSee('Verifikasi SPJ');

        Livewire::actingAs($verifier)
            ->test(ExpensesIndex::class)
            ->call('openVerify', $expense->id)
            ->assertHasNoErrors()
            ->assertSet('verifyingId', (string) $expense->getKey());

        $this->actingAs($verifier)
            ->get(route('app.petty-cash.expenses.show', $expense))
            ->assertForbidden();
    }

    public function test_a_user_without_petty_cash_permissions_cannot_open_the_expenses_page(): void
    {
        $plain = User::factory()->create();

        $this->actingAs($plain)
            ->get(route('app.petty-cash.expenses.index'))
            ->assertForbidden();

        Livewire::actingAs($plain)
            ->test(ExpensesIndex::class)
            ->assertForbidden();
    }

    public function test_a_view_only_user_cannot_verify_a_bon(): void
    {
        $expense = $this->bon();

        $viewer = User::factory()->create();
        $viewer->givePermissionTo(['view_any_petty_cash::expense', 'view_petty_cash::expense']);

        $this->actingAs($viewer)
            ->get(route('app.petty-cash.expenses.index'))
            ->assertOk();

        Livewire::actingAs($viewer)
            ->test(ExpensesIndex::class)
            ->call('openVerify', $expense->id)
            ->assertForbidden();
    }

    public function test_the_legacy_spj_url_redirects_to_the_expenses_bon_filter(): void
    {
        $verifier = User::factory()->create();
        $verifier->givePermissionTo('verify_petty_cash::expense');

        $this->actingAs($verifier)
            ->get(route('app.petty-cash.spj.index'))
            ->assertRedirect(route('app.petty-cash.expenses.index', ['status' => 'bon']));

        $plain = User::factory()->create();
        $this->actingAs($plain)
            ->get(route('app.petty-cash.spj.index'))
            ->assertForbidden();
    }

    public function test_the_expense_list_can_be_filtered_by_status(): void
    {
        $bon = $this->bon();
        $done = $this->bon();
        $done->update(['status' => PettyCashExpense::STATUS_SELESAI]);

        Livewire::test(ExpensesIndex::class)
            ->set('status', 'bon')
            ->assertSee($bon->expense_number)
            ->assertDontSee($done->expense_number);

        Livewire::test(ExpensesIndex::class)
            ->set('status', 'selesai')
            ->assertSee($done->expense_number)
            ->assertDontSee($bon->expense_number);
    }

    public function test_the_verify_query_opens_the_modal_for_a_bon_only(): void
    {
        $bon = $this->bon();
        $done = $this->bon();
        $done->update(['status' => PettyCashExpense::STATUS_SELESAI]);

        Livewire::withQueryParams(['verify' => (string) $bon->getKey()])
            ->test(ExpensesIndex::class)
            ->assertSet('verifyingId', (string) $bon->getKey())
            ->assertSeeHtml('id="spj-modal-title"');

        Livewire::withQueryParams(['verify' => (string) $done->getKey()])
            ->test(ExpensesIndex::class)
            ->assertDontSeeHtml('id="spj-modal-title"');

        Livewire::withQueryParams(['verify' => '00000000-0000-0000-0000-000000000000'])
            ->test(ExpensesIndex::class)
            ->assertOk();
    }

    public function test_the_expense_show_deep_link_opens_the_verification_modal(): void
    {
        $expense = $this->bon();

        $this->actingAs($this->user)
            ->get(route('app.petty-cash.expenses.index', ['verify' => $expense->id, 'status' => 'bon']))
            ->assertOk()
            ->assertSee('id="spj-modal-title"', false);
    }

    private function bon(): PettyCashExpense
    {
        return PettyCashLedgerService::createExpense([
            'date' => Wib::now()->toDateString(),
            'category_id' => $this->category->getKey(),
            'amount' => 200_000,
            'recipient' => 'Petugas',
            'description' => 'BON untuk pembelian kebutuhan operasional.',
        ], $this->user);
    }
}
