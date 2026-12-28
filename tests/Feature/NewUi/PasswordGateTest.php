<?php

namespace Tests\Feature\NewUi;

use App\Livewire\Agenda\AgendaForm;
use App\Livewire\MasterData\AssetCategoryFieldsIndex;
use App\Livewire\MasterData\MasterCategoriesIndex;
use App\Models\Employee;
use App\Models\MasterAssetsCategory;
use App\Models\User;
use App\Support\PasswordConfirmation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\Concerns\GrantsAppPermissions;
use Tests\TestCase;

class PasswordGateTest extends TestCase
{
    use GrantsAppPermissions, RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->user = User::factory()->create();
        $this->user->assignRole(Role::findOrCreate('super_admin', 'web'));
        $this->grantAppPermissions($this->user);
        $this->enableTwoFactorFor($this->user);
    }

    public function test_password_confirmation_endpoint_validates_password_and_marks_session_fresh(): void
    {
        $this->actingAs($this->user)
            ->postJson(route('app.password.confirm'), ['password' => 'wrong-password'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('password');

        $this->assertFalse(PasswordConfirmation::isFresh());

        $this->actingAs($this->user)
            ->postJson(route('app.password.confirm'), ['password' => 'password'])
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->assertTrue(PasswordConfirmation::isFresh());
    }

    public function test_edit_and_delete_livewire_actions_require_fresh_password_confirmation(): void
    {
        $category = MasterAssetsCategory::create([
            'kode' => 'PG01',
            'name' => 'Kategori Gate',
            'users_id' => $this->user->id,
        ]);

        $this->actingAs($this->user);

        Livewire::test(MasterCategoriesIndex::class)
            ->call('openEdit', $category->id)
            ->assertForbidden();

        Livewire::test(MasterCategoriesIndex::class)
            ->call('delete', $category->id)
            ->assertForbidden();

        Livewire::test(AssetCategoryFieldsIndex::class)
            ->call('edit', 999)
            ->assertForbidden();

        Permission::findOrCreate('create_agenda', 'web');
        $this->user->givePermissionTo('create_agenda');

        Livewire::test(AgendaForm::class)
            ->call('removeAssignee', 'any-user')
            ->assertForbidden();

        $this->assertDatabaseHas('master_assets_category', ['id' => $category->id, 'deleted_at' => null]);

        $this->confirmSensitivePassword();

        Livewire::test(MasterCategoriesIndex::class)
            ->call('openEdit', $category->id)
            ->assertStatus(200)
            ->assertSet('showModal', true)
            ->assertSee('Kategori Gate');

        $this->confirmSensitivePassword();

        Livewire::test(MasterCategoriesIndex::class)
            ->call('delete', $category->id)
            ->assertStatus(200)
            ->assertHasNoErrors();

        $this->assertSoftDeleted('master_assets_category', ['id' => $category->id]);
    }

    public function test_edit_pages_require_fresh_password_confirmation(): void
    {
        foreach (['update_employee'] as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $this->user->givePermissionTo('update_employee');

        $employee = Employee::create([
            'nippam' => 'EMP-GATE-01',
            'name' => 'Pegawai Gate',
            'work_location_type' => 'pusat',
        ]);

        $this->actingAs($this->user)
            ->get(route('app.admin.employees.edit', $employee))
            ->assertForbidden();

        $this->confirmSensitivePassword();

        $this->actingAs($this->user)
            ->get(route('app.admin.employees.edit', $employee))
            ->assertOk();
    }

    public function test_global_password_gate_is_rendered_on_app_layout(): void
    {
        $this->actingAs($this->user)
            ->get('/app')
            ->assertOk()
            ->assertSee('id="password-gate-modal"', false)
            ->assertSee('confirm-password', false)
            ->assertSee('openEdit: true', false)
            ->assertSee('bulkDelete: true', false)
            ->assertSee('edit: true', false)
            ->assertSee('removeItem: true', false)
            ->assertSee('updatePassword: true', false);
    }
}
