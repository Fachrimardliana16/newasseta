<?php

namespace Tests\Feature\NewUi;

use App\Livewire\Records\AssetPurchasesIndex;
use App\Livewire\Records\AssetRequestsIndex;
use App\Models\AssetRequests;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\Concerns\GrantsAppPermissions;
use Tests\TestCase;

class RecordPagesTest extends TestCase
{
    use GrantsAppPermissions, RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->user = User::factory()->create();

        $this->grantAppPermissions($this->user);
    }

    public function test_every_record_page_renders(): void
    {
        $routes = [
            'app.requests.index',
            'app.purchases.index',
            'app.mutations.index',
            'app.monitorings.index',
            'app.maintenances.index',
            'app.disposals.index',
            'app.taxes.index',
        ];

        foreach ($routes as $route) {
            $this->actingAs($this->user)
                ->get(route($route))
                ->assertOk();
        }
    }

    public function test_record_pages_require_authentication(): void
    {
        $this->get(route('app.requests.index'))->assertRedirect(route('app.login'));
        $this->get(route('app.master.categories'))->assertRedirect(route('app.login'));
    }

    public function test_request_and_purchase_pages_show_summary_widgets(): void
    {
        AssetRequests::create([
            'document_number' => 'REQ-WIDGET-001',
            'date' => '2026-02-01',
            'total_items' => 2,
            'total_quantity' => 3,
            'desc' => 'Permintaan untuk widget',
            'docs' => '',
            'users_id' => $this->user->id,
            'purchase_status' => 'pending',
        ]);

        $this->actingAs($this->user);

        Livewire::test(AssetRequestsIndex::class)
            ->assertSee('Total Permintaan')
            ->assertSee('Belum Dibeli')
            ->assertSee('Dibeli Sebagian')
            ->assertSee('Sudah Dibeli');

        Livewire::test(AssetPurchasesIndex::class)
            ->assertSee('Total Permintaan')
            ->assertSee('Sedang Diproses')
            ->assertSee('Sudah Dibeli');
    }

    public function test_request_page_lists_and_searches_records(): void
    {
        AssetRequests::create([
            'document_number' => 'REQ-2026-001',
            'date' => '2026-02-01',
            'total_items' => 2,
            'total_quantity' => 3,
            'desc' => 'Permintaan laptop',
            'docs' => '',
            'users_id' => $this->user->id,
        ]);

        AssetRequests::create([
            'document_number' => 'REQ-2026-002',
            'date' => '2026-02-02',
            'total_items' => 1,
            'total_quantity' => 1,
            'desc' => 'Permintaan printer',
            'docs' => '',
            'users_id' => $this->user->id,
        ]);

        Livewire::actingAs($this->user)
            ->test(AssetRequestsIndex::class)
            ->assertSee('REQ-2026-001')
            ->assertSee('REQ-2026-002')
            ->set('q', 'printer')
            ->assertSee('REQ-2026-002')
            ->assertDontSee('REQ-2026-001');
    }
}
