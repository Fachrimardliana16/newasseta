<?php

namespace Tests\Feature\Fuel;

use App\Livewire\Fuel\BalanceForm;
use App\Livewire\Fuel\BalancesIndex;
use App\Livewire\Fuel\Dashboard;
use App\Livewire\Fuel\TransactionForm;
use App\Livewire\Fuel\TransactionsIndex;
use App\Livewire\Fuel\VehicleForm;
use App\Livewire\Fuel\VehiclesIndex;
use App\Models\Fuel;
use App\Models\FuelBalance;
use App\Models\FuelCompanySetting;
use App\Models\FuelSignature;
use App\Models\FuelTransaction;
use App\Models\FuelType;
use App\Models\FuelVehicle;
use App\Models\FuelVehicleType;
use App\Models\User;
use App\Services\Fuel\FuelLedgerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\Concerns\GrantsFuelPermissions;
use Tests\TestCase;

class FuelPagesTest extends TestCase
{
    use GrantsFuelPermissions, RefreshDatabase;

    private User $user;

    private FuelType $fuelType;

    private Fuel $fuel;

    private FuelVehicle $vehicle;

    private FuelBalance $balance;

    private FuelTransaction $transaction;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->confirmSensitivePassword();

        $this->user = User::factory()->create();
        $this->grantFuelPermissions($this->user);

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

        $this->balance = FuelLedgerService::createDeposit([
            'fuel_type_id' => $this->fuelType->getKey(),
            'date' => now()->toDateString(),
            'deposit_amount' => 500_000,
        ], $this->user);

        $this->transaction = FuelLedgerService::createTransaction([
            'fuel_type_id' => $this->fuelType->getKey(),
            'fuel_id' => $this->fuel->getKey(),
            'fuel_vehicle_id' => $this->vehicle->getKey(),
            'usage_date' => now()->toDateString(),
            'amount' => 100_000,
            'usage_description' => 'Perjalanan dinas untuk pengujian halaman BBM.',
        ], $this->user);

        FuelCompanySetting::query()->create([
            'company_name' => 'PDAM Uji',
            'company_type' => 'Perusahaan Daerah Air Minum',
            'regency' => 'Purbalingga',
            'email' => 'uji@example.test',
        ]);

        FuelSignature::query()->create([
            'position' => 'Kasubag Umum',
            'title' => 'Mengetahui',
            'name' => 'Pejabat Uji',
            'order' => 1,
        ]);
    }

    public function test_fuel_pages_render_for_an_authorized_user(): void
    {
        foreach ([
            'app.fuel.balances.index',
            'app.fuel.transactions.index',
            'app.fuel.transactions.archive',
            'app.fuel.vehicles.index',
            'app.fuel.settings',
            'app.fuel.signatures.index',
            'app.fuel.master.vehicle-types',
            'app.fuel.master.fuel-types',
            'app.fuel.master.fuels',
        ] as $route) {
            $this->actingAs($this->user)->get(route($route))->assertOk();
        }
    }

    public function test_fuel_show_and_form_pages_render(): void
    {
        foreach ([
            route('app.fuel.balances.show', $this->balance),
            route('app.fuel.balances.edit', $this->balance),
            route('app.fuel.transactions.show', $this->transaction),
            route('app.fuel.transactions.edit', $this->transaction),
            route('app.fuel.vehicles.show', $this->vehicle),
            route('app.fuel.vehicles.edit', $this->vehicle),
            route('app.fuel.balances.create'),
            route('app.fuel.transactions.create'),
            route('app.fuel.vehicles.create'),
        ] as $url) {
            $this->confirmSensitivePassword();
            $this->actingAs($this->user)->get($url)->assertOk();
        }
    }

    public function test_low_balance_warning_is_shown_on_fuel_pages(): void
    {
        $this->actingAs($this->user);

        Livewire::test(BalancesIndex::class)
            ->assertSee('Saldo BBM Premium Uji menipis')
            ->assertSee('Segera ajukan deposit');

        Livewire::test(TransactionsIndex::class)
            ->assertSee('Saldo BBM Premium Uji menipis');

        FuelType::query()->create([
            'name' => 'Solar Kosong',
            'max_deposit' => 1_000_000,
            'is_active' => true,
        ]);

        Livewire::test(BalancesIndex::class)
            ->assertSee('Saldo BBM Solar Kosong habis');
    }

    public function test_a_user_without_fuel_permissions_is_forbidden(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('app.fuel.dashboard'))->assertForbidden();
        $this->actingAs($user)->get(route('app.fuel.balances.index'))->assertForbidden();
        $this->actingAs($user)->get(route('app.fuel.transactions.index'))->assertForbidden();
    }

    public function test_the_legacy_fuel_dashboard_url_redirects_to_the_bbm_tab(): void
    {
        $this->actingAs($this->user)
            ->get(route('app.fuel.dashboard'))
            ->assertRedirect(route('app.dashboard', ['tab' => 'bbm']));
    }

    public function test_the_unified_dashboard_shows_the_bbm_tab(): void
    {
        Permission::findOrCreate('view_any_asset', 'web');
        $this->user->givePermissionTo('view_any_asset');

        $this->actingAs($this->user);

        Livewire::test(\App\Livewire\Dashboard::class)
            ->set('tab', 'bbm')
            ->assertOk()
            ->assertSee('Dashboard Aset')
            ->assertSee('Dashboard BBM')
            ->assertSee('Saldo per Jenis BBM');
    }

    public function test_the_dashboard_route_opens_the_bbm_tab_from_the_query_string(): void
    {
        $this->actingAs($this->user)
            ->get(route('app.dashboard', ['tab' => 'bbm']))
            ->assertOk()
            ->assertSee('Saldo per Jenis BBM');
    }

    public function test_dashboard_overview_previews_fuel(): void
    {
        Livewire::actingAs($this->user)
            ->test(\App\Livewire\Dashboard::class)
            ->assertOk()
            ->assertSee('Ringkasan Semua')
            ->assertSee('Ringkasan BBM')
            ->assertSee('Total Saldo')
            ->call('setTab', 'bbm')
            ->assertSee('Saldo per Jenis BBM');
    }

    public function test_livewire_pages_render(): void
    {
        Livewire::actingAs($this->user)->test(Dashboard::class)->assertOk()->assertSee('Dashboard BBM');
        Livewire::actingAs($this->user)->test(BalancesIndex::class)->assertOk()->assertSee('Premium Uji');
        Livewire::actingAs($this->user)->test(TransactionsIndex::class)->assertOk()->assertSee('B 1234 TEST');
        Livewire::actingAs($this->user)->test(VehiclesIndex::class)->assertOk()->assertSee('B 1234 TEST');
    }

    public function test_a_deposit_can_be_created_from_the_form(): void
    {
        $this->actingAs($this->user);

        Livewire::test(BalanceForm::class)
            ->set('form.fuel_type_id', $this->fuelType->getKey())
            ->set('form.date', now()->toDateString())
            ->set('form.deposit_amount', 100_000)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('fuel_balances', 2);
    }

    public function test_a_transaction_can_be_created_from_the_form(): void
    {
        $this->actingAs($this->user);

        Livewire::test(TransactionForm::class)
            ->set('form.fuel_type_id', $this->fuelType->getKey())
            ->set('form.fuel_id', $this->fuel->getKey())
            ->set('form.fuel_vehicle_id', $this->vehicle->getKey())
            ->set('form.usage_date', now()->toDateString())
            ->set('form.amount', 50_000)
            ->set('form.usage_description', 'Perjalanan tambahan untuk pengujian form transaksi.')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('fuel_transactions', 2);
        $this->assertSame(350_000.0, (float) $this->balance->refresh()->remaining_balance);

        $created = FuelTransaction::query()
            ->where('usage_description', 'Perjalanan tambahan untuk pengujian form transaksi.')
            ->firstOrFail();

        $this->assertSame(FuelTransaction::STATUS_BON, $created->status);
        $this->assertNull($created->fuel_receipt);
        $this->assertNull($created->invoice);
    }

    public function test_the_transaction_form_explains_the_bon_and_spj_workflow(): void
    {
        $this->actingAs($this->user);

        Livewire::test(TransactionForm::class)
            ->assertSee('disimpan sebagai BON')
            ->assertSee('verifikasi SPJ')
            ->assertDontSeeHtml('type="file"');
    }

    public function test_a_vehicle_can_be_created_from_the_form(): void
    {
        $this->actingAs($this->user);

        Livewire::test(VehicleForm::class)
            ->set('form.license_plate', 'B 9999 ABC')
            ->set('form.owner', 'Unit Baru')
            ->set('form.vehicle_type_id', $this->vehicle->vehicle_type_id)
            ->set('form.ownership_type', 'Inventaris')
            ->set('form.is_active', true)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('fuel_vehicles', ['license_plate' => 'B 9999 ABC']);
    }

    public function test_a_transaction_cannot_be_saved_when_the_fuel_type_has_no_deposit(): void
    {
        $emptyType = FuelType::query()->create([
            'name' => 'Jenis Tanpa Deposit',
            'max_deposit' => 1_000_000,
            'is_active' => true,
        ]);
        $emptyFuel = Fuel::query()->create([
            'fuel_type_id' => $emptyType->getKey(),
            'name' => 'Produk Tanpa Deposit',
            'price' => 10_000,
            'unit' => 'Liter',
            'is_active' => true,
        ]);
        $emptyVehicle = FuelVehicle::query()->create([
            'license_plate' => 'B 7777 EMPTY',
            'owner' => 'Unit Tanpa Deposit',
            'vehicle_type_id' => $this->vehicle->vehicle_type_id,
            'fuel_type_id' => $emptyType->getKey(),
            'ownership_type' => 'Inventaris',
            'is_active' => true,
        ]);

        $this->actingAs($this->user);

        Livewire::test(TransactionForm::class)
            ->set('form.fuel_type_id', $emptyType->getKey())
            ->set('form.fuel_id', $emptyFuel->getKey())
            ->set('form.fuel_vehicle_id', $emptyVehicle->getKey())
            ->set('form.usage_date', now()->toDateString())
            ->set('form.amount', 50_000)
            ->set('form.usage_description', 'Percobaan transaksi tanpa deposit sama sekali.')
            ->call('save')
            ->assertHasErrors('form.fuel_type_id');

        $this->assertDatabaseCount('fuel_transactions', 1);
    }

    public function test_fuel_reports_generate_pdf_files(): void
    {
        $routes = [
            route('app.fuel.reports.transactions'),
            route('app.fuel.reports.cash-book', ['fuel_type' => $this->fuelType->getKey()]),
            route('app.fuel.reports.balances'),
            route('app.fuel.reports.balance-summary'),
            route('app.fuel.reports.transaction-detail', $this->transaction),
            route('app.fuel.reports.vehicle-transactions', $this->vehicle),
            route('app.fuel.reports.fuel-request-letter', $this->balance),
        ];

        foreach ($routes as $url) {
            $response = $this->actingAs($this->user)->get($url);

            $response->assertOk();
            $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
        }
    }
}
