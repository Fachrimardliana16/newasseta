<?php

namespace Tests\Feature\PettyCash;

use App\Livewire\PettyCash\ExpenseForm;
use App\Livewire\PettyCash\SpjVerificationIndex;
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

    public function test_spj_verification_requires_both_supporting_files(): void
    {
        $expense = $this->bon();

        Livewire::test(SpjVerificationIndex::class)
            ->call('openVerify', $expense->id)
            ->call('submitVerify')
            ->assertHasErrors(['spjReceipt', 'spjRequestDocument']);

        $this->assertSame(PettyCashExpense::STATUS_BON, $expense->fresh()->status);
    }

    public function test_spj_verification_stores_private_proofs_and_marks_the_expense_done(): void
    {
        $expense = $this->bon();

        Livewire::test(SpjVerificationIndex::class)
            ->call('openVerify', $expense->id)
            ->set('spjReceipt', UploadedFile::fake()->image('nota.jpg', 800, 600))
            ->set('spjRequestDocument', UploadedFile::fake()->create('form.pdf', 100, 'application/pdf'))
            ->set('verificationNote', 'Dokumen lengkap.')
            ->call('submitVerify')
            ->assertHasNoErrors();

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

    public function test_only_a_verifier_can_open_the_spj_page(): void
    {
        $plain = User::factory()->create();
        $plain->givePermissionTo(['view_any_petty_cash', 'view_petty_cash::expense']);
        $this->actingAs($plain);

        Livewire::test(SpjVerificationIndex::class)->assertForbidden();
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
