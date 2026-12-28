<?php

namespace Tests\Feature\NewUi;

use App\Livewire\Admin\EmployeeForm;
use App\Livewire\Admin\UserForm;
use App\Livewire\MasterData\MasterCategoriesIndex;
use App\Models\Employee;
use App\Models\MasterAssetsCategory;
use App\Models\MasterDepartments;
use App\Models\MasterEmployeePosition;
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

        foreach (['update_user', 'create_user', 'view_any_user', 'update_employee', 'update_agenda', 'update_facility_care'] as $permission) {
            Permission::findOrCreate($permission, 'web');
            $this->user->givePermissionTo($permission);
        }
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

    public function test_edit_pages_and_edit_modals_open_without_a_password(): void
    {
        $department = MasterDepartments::query()->create([
            'name' => 'Bagian Gate',
            'users_id' => $this->user->id,
        ]);
        $position = MasterEmployeePosition::query()->create([
            'name' => 'Jabatan Gate',
            'users_id' => $this->user->id,
        ]);
        $employee = Employee::create([
            'nippam' => 'EMP-GATE-01',
            'name' => 'Pegawai Gate',
            'work_location_type' => 'pusat',
            'departments_id' => $department->id,
            'employee_position_id' => $position->id,
        ]);

        $this->actingAs($this->user)
            ->get(route('app.admin.employees.edit', $employee))
            ->assertOk();

        $category = MasterAssetsCategory::create([
            'kode' => 'PG01',
            'name' => 'Kategori Gate',
            'users_id' => $this->user->id,
        ]);

        $this->actingAs($this->user);

        Livewire::test(MasterCategoriesIndex::class)
            ->call('openEdit', $category->id)
            ->assertStatus(200)
            ->assertSet('showModal', true)
            ->assertSet('editingId', (string) $category->id)
            ->assertSee('Kategori Gate')
            ->assertSeeHtml('data-edit-password');
    }

    public function test_edit_saves_require_fresh_password_confirmation_on_the_server(): void
    {
        $category = MasterAssetsCategory::create([
            'kode' => 'PG02',
            'name' => 'Kategori Simpan',
            'users_id' => $this->user->id,
        ]);

        $this->actingAs($this->user);

        Livewire::test(MasterCategoriesIndex::class)
            ->call('openEdit', $category->id)
            ->set('form.name', 'Kategori Ditolak')
            ->call('save')
            ->assertForbidden();

        $this->assertSame('Kategori Simpan', $category->fresh()->name);

        $this->confirmSensitivePassword();

        Livewire::test(MasterCategoriesIndex::class)
            ->call('openEdit', $category->id)
            ->set('form.name', 'Kategori Disimpan')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('Kategori Disimpan', $category->fresh()->name);

        // Creating new records does not require the edit-save password.
        Livewire::test(MasterCategoriesIndex::class)
            ->call('openCreate')
            ->set('form.kode', 'PG03')
            ->set('form.name', 'Kategori Baru')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('master_assets_category', [
            'kode' => 'PG03',
            'name' => 'Kategori Baru',
        ]);
    }

    public function test_edit_page_save_and_modal_update_require_confirmation_but_delete_still_does(): void
    {
        $department = MasterDepartments::query()->create([
            'name' => 'Bagian Simpan',
            'users_id' => $this->user->id,
        ]);
        $position = MasterEmployeePosition::query()->create([
            'name' => 'Jabatan Simpan',
            'users_id' => $this->user->id,
        ]);
        $employee = Employee::create([
            'nippam' => 'EMP-GATE-02',
            'name' => 'Pegawai Simpan',
            'work_location_type' => 'pusat',
            'departments_id' => $department->id,
            'employee_position_id' => $position->id,
        ]);

        $this->actingAs($this->user);

        Livewire::test(EmployeeForm::class, ['employee' => $employee])
            ->set('form.name', 'Pegawai Ditolak')
            ->call('save')
            ->assertForbidden();

        $this->assertSame('Pegawai Simpan', $employee->fresh()->name);

        $this->confirmSensitivePassword();

        Livewire::test(EmployeeForm::class, ['employee' => $employee])
            ->set('form.name', 'Pegawai Disimpan')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('Pegawai Disimpan', $employee->fresh()->name);

        $category = MasterAssetsCategory::create([
            'kode' => 'PG04',
            'name' => 'Kategori Hapus',
            'users_id' => $this->user->id,
        ]);

        $this->confirmSensitivePassword();

        Livewire::test(MasterCategoriesIndex::class)
            ->call('delete', $category->id)
            ->assertStatus(200)
            ->assertHasNoErrors();

        $this->assertSoftDeleted('master_assets_category', ['id' => $category->id]);
    }

    public function test_user_form_edits_and_password_reset_require_password_at_submit(): void
    {
        $target = User::factory()->create(['firstname' => 'Target', 'lastname' => 'Awal']);

        $this->actingAs($this->user);

        Livewire::test(UserForm::class, ['user' => $target])
            ->set('form.firstname', 'Target Diubah')
            ->call('save')
            ->assertSet('showPasswordModal', true)
            ->assertHasNoErrors();

        $this->assertSame('Target', $target->fresh()->firstname);

        Livewire::test(UserForm::class, ['user' => $target])
            ->set('form.firstname', 'Target Diubah')
            ->set('adminPassword', 'wrong-password')
            ->call('save')
            ->assertHasErrors('adminPassword');

        $this->assertSame('Target', $target->fresh()->firstname);

        Livewire::test(UserForm::class, ['user' => $target])
            ->set('form.firstname', 'Target Diubah')
            ->set('adminPassword', 'password')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('Target Diubah', $target->fresh()->firstname);

        Livewire::test(UserForm::class, ['user' => $target])
            ->set('password', 'password-baru-123')
            ->set('passwordConfirmation', 'password-baru-123')
            ->call('updatePassword')
            ->assertForbidden();

        $this->confirmSensitivePassword();

        Livewire::test(UserForm::class, ['user' => $target])
            ->set('password', 'password-baru-123')
            ->set('passwordConfirmation', 'password-baru-123')
            ->call('updatePassword')
            ->assertHasNoErrors();
    }

    public function test_global_password_gate_prompts_on_edit_submit_not_on_edit_open(): void
    {
        $this->actingAs($this->user)
            ->get('/app')
            ->assertOk()
            ->assertSee('id="password-gate-modal"', false)
            ->assertSee('confirm-password', false)
            ->assertSee('delete: true', false)
            ->assertSee('bulkDelete: true', false)
            ->assertSee('save: true', false)
            ->assertSee('saveItem: true', false)
            ->assertSee('updatePassword: true', false)
            ->assertSee('data-edit-password', false)
            ->assertDontSee('openEdit: true', false)
            ->assertDontSee('edit: true', false);
    }
}
