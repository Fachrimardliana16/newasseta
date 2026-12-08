<?php

namespace Tests\Feature\NewUi;

use App\Livewire\Operations\FacilityComplaintIndex;
use App\Livewire\Operations\ObReportsIndex;
use App\Models\ObWorkReport;
use App\Models\User;
use App\Support\Wib;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class FacilityCareAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        foreach ([
            'view_any_facility_care',
            'create_facility_care',
            'update_facility_care',
            'delete_facility_care',
            'complete_facility_care',
            'view_all_facility_care',
        ] as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        Role::findOrCreate('staff_ob', 'web');
    }

    public function test_view_only_staff_cannot_mutate_facility_reports(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo('view_any_facility_care');
        $this->actingAs($user);

        $report = $this->report(['users_id' => $user->getKey()]);

        Livewire::test(ObReportsIndex::class)->call('openCreate')->assertForbidden();
        Livewire::test(ObReportsIndex::class)->call('openEdit', $report->id)->assertForbidden();
        Livewire::test(ObReportsIndex::class)->call('delete', $report->id)->assertForbidden();
        Livewire::test(ObReportsIndex::class)->call('complete', $report->id)->assertForbidden();
    }

    public function test_staff_only_see_reports_they_created_or_are_assigned_to(): void
    {
        $staff = User::factory()->create();
        $staff->assignRole('staff_ob');
        $staff->givePermissionTo(['view_any_facility_care', 'complete_facility_care']);
        $this->actingAs($staff);

        $other = User::factory()->create();

        $this->report(['task' => 'Tugas Saya', 'assigned_to' => $staff->getKey(), 'users_id' => $other->getKey()]);
        $this->report(['task' => 'Tugas Orang Lain', 'assigned_to' => $other->getKey(), 'users_id' => $other->getKey()]);

        Livewire::test(ObReportsIndex::class)
            ->assertSee('Tugas Saya')
            ->assertDontSee('Tugas Orang Lain');
    }

    public function test_assignee_can_complete_their_report(): void
    {
        $staff = User::factory()->create();
        $staff->assignRole('staff_ob');
        $staff->givePermissionTo(['view_any_facility_care', 'complete_facility_care']);
        $this->actingAs($staff);

        $report = $this->report(['assigned_to' => $staff->getKey()]);

        Livewire::test(ObReportsIndex::class)
            ->call('complete', $report->id)
            ->assertHasNoErrors();

        $report->refresh();

        $this->assertSame('completed', $report->status);
        $this->assertSame($staff->getKey(), $report->completed_by);
        $this->assertNotNull($report->completed_at);
    }

    public function test_non_assignee_cannot_complete_a_report(): void
    {
        $staff = User::factory()->create();
        $staff->assignRole('staff_ob');
        $staff->givePermissionTo(['view_any_facility_care', 'complete_facility_care']);
        $this->actingAs($staff);

        $other = User::factory()->create();
        $report = $this->report(['assigned_to' => $other->getKey(), 'users_id' => $other->getKey()]);

        Livewire::test(ObReportsIndex::class)
            ->call('complete', $report->id)
            ->assertForbidden();

        $this->assertSame('pending', $report->fresh()->status);
    }

    public function test_complaint_creation_requires_create_permission_and_assigns_personnel(): void
    {
        $creator = User::factory()->create();
        $creator->givePermissionTo(['view_any_facility_care', 'create_facility_care']);
        $this->actingAs($creator);

        $assignee = User::factory()->create();
        $assignee->assignRole('staff_ob');

        Livewire::test(FacilityComplaintIndex::class)
            ->set('form.location', 'Lobi')
            ->set('form.category', 'kebersihan')
            ->set('form.task', 'Lantai kotor')
            ->set('form.assigned_to', $assignee->getKey())
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('ob_work_reports', [
            'task' => 'Lantai kotor',
            'assigned_to' => $assignee->getKey(),
            'report_type' => 'complaint',
            'status' => 'pending',
        ]);
    }

    public function test_complaint_creation_is_forbidden_without_create_permission(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo('view_any_facility_care');
        $this->actingAs($user);

        Livewire::test(FacilityComplaintIndex::class)
            ->set('form.location', 'Lobi')
            ->set('form.category', 'kebersihan')
            ->set('form.task', 'Lantai kotor')
            ->call('save')
            ->assertForbidden();

        $this->assertDatabaseMissing('ob_work_reports', ['task' => 'Lantai kotor']);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function report(array $overrides = []): ObWorkReport
    {
        return ObWorkReport::query()->create(array_merge([
            'report_date' => Wib::now()->toDateString(),
            'officer_name' => 'Petugas',
            'location' => 'Kantor',
            'task' => 'Pekerjaan',
            'description' => 'Deskripsi pekerjaan.',
            'status' => 'pending',
            'report_type' => 'task',
            'category' => 'kebersihan',
            'users_id' => User::factory()->create()->getKey(),
        ], $overrides));
    }
}
