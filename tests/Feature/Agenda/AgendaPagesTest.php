<?php

namespace Tests\Feature\Agenda;

use App\Livewire\Agenda\AgendaForm;
use App\Livewire\Agenda\AgendaIndex;
use App\Livewire\Dashboard;
use App\Models\Agenda;
use App\Models\AssetRequests;
use App\Models\AtkItem;
use App\Models\AtkStockMovement;
use App\Models\ObWorkReport;
use App\Models\PettyCashDeposit;
use App\Models\User;
use App\Support\AgendaRecurrence;
use App\Support\Wib;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AgendaPagesTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->confirmSensitivePassword();

        $permissions = [
            'view_any_agenda',
            'view_agenda',
            'create_agenda',
            'update_agenda',
            'delete_agenda',
            'delete_any_agenda',
            'view_all_agenda',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $this->user = User::factory()->create();
        $this->user->givePermissionTo($permissions);

        $this->actingAs($this->user);
    }

    public function test_agenda_pages_render_for_an_authorized_user(): void
    {
        $agenda = $this->createAgenda();

        $this->get(route('app.agenda.index'))->assertOk()->assertSee('Agenda & Kegiatan');
        $this->get(route('app.agenda.create'))->assertOk()->assertSee('Tambah Agenda');
        $this->confirmSensitivePassword();
        $this->get(route('app.agenda.edit', $agenda))->assertOk()->assertSee('Ubah Agenda');
    }

    public function test_user_without_permission_cannot_access_agenda_pages(): void
    {
        $agenda = $this->createAgenda();

        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get(route('app.agenda.index'))->assertForbidden();
        $this->get(route('app.agenda.create'))->assertForbidden();
        $this->get(route('app.agenda.edit', $agenda))->assertForbidden();
    }

    public function test_user_can_create_an_agenda_and_assign_multiple_staff(): void
    {
        $staffA = $this->staffUser();
        $staffB = $this->staffUser('staff_ob');

        Livewire::test(AgendaForm::class)
            ->set('form.title', 'Sosialisasi Pajak Aset')
            ->set('form.category', 'pajak')
            ->set('form.start_date', Wib::now()->toDateString())
            ->set('form.status', Agenda::STATUS_PLANNED)
            ->set('form.priority', 'high')
            ->set('form.reminder_days', 3)
            ->set('assignees', [$staffA->getKey(), $staffB->getKey()])
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('app.agenda.index', [
                'month' => Wib::now()->format('Y-m'),
                'date' => Wib::now()->toDateString(),
            ]));

        $agenda = Agenda::query()->where('title', 'Sosialisasi Pajak Aset')->firstOrFail();

        $this->assertSame($this->user->getKey(), $agenda->created_by);
        $this->assertEqualsCanonicalizing(
            [$staffA->getKey(), $staffB->getKey()],
            $agenda->assignees()->pluck('users.id')->all(),
        );
    }

    public function test_assignment_rejects_admin_and_super_admin_users(): void
    {
        $this->user->assignRole(Role::findOrCreate('super_admin', 'web'));

        Livewire::test(AgendaForm::class)
            ->set('form.title', 'Agenda Uji Penugasan')
            ->set('form.start_date', Wib::now()->toDateString())
            ->set('assignees', [$this->user->getKey()])
            ->call('save')
            ->assertHasErrors(['assignees']);
    }

    public function test_assignee_search_filters_staff_and_adds_them(): void
    {
        $staffA = $this->staffUser();
        $staffA->update(['firstname' => 'Andi', 'lastname' => 'Saputra']);

        $staffB = $this->staffUser('staff_ob');
        $staffB->update(['firstname' => 'Budi', 'lastname' => 'Santoso']);

        $this->confirmSensitivePassword();

        Livewire::test(AgendaForm::class)
            ->set('assigneeSearch', 'Andi')
            ->assertSee('Andi Saputra')
            ->assertDontSee('Budi Santoso')
            ->call('addAssignee', $staffA->getKey())
            ->assertSet('assignees', [$staffA->getKey()])
            ->assertSet('assigneeSearch', '')
            ->call('removeAssignee', $staffA->getKey())
            ->assertSet('assignees', []);
    }

    public function test_agenda_form_rejects_an_end_date_before_the_start_date(): void
    {
        Livewire::test(AgendaForm::class)
            ->set('form.title', 'Agenda Uji')
            ->set('form.start_date', '2026-12-10')
            ->set('form.end_date', '2026-12-09')
            ->call('save')
            ->assertHasErrors(['form.end_date']);
    }

    public function test_agenda_can_be_completed_and_reopened(): void
    {
        Storage::fake('public');

        $agenda = $this->createAgenda();

        Livewire::test(AgendaIndex::class)
            ->call('openCompletion', $agenda->getKey())
            ->assertSet('completionOpen', true)
            ->assertSet('completingId', (string) $agenda->getKey())
            ->set('completionNotes', 'Kegiatan sudah dilaksanakan dan dokumentasi lengkap.')
            ->set('completionPhoto', UploadedFile::fake()->image('bukti.jpg', 800, 600))
            ->call('submitCompletion')
            ->assertHasNoErrors()
            ->assertSet('completionOpen', false);

        $agenda->refresh();

        $this->assertSame(Agenda::STATUS_COMPLETED, $agenda->status);
        $this->assertSame('Kegiatan sudah dilaksanakan dan dokumentasi lengkap.', $agenda->completion_notes);
        $this->assertNotNull($agenda->completion_photo);
        $this->assertNotNull($agenda->completed_at);
        Storage::disk('public')->assertExists($agenda->completion_photo);

        if (function_exists('imagewebp')) {
            $this->assertStringEndsWith('.webp', $agenda->completion_photo);
        }

        $proofPhoto = $agenda->completion_photo;

        Livewire::test(AgendaIndex::class)
            ->call('reopen', $agenda->getKey())
            ->assertHasNoErrors();

        $agenda->refresh();

        $this->assertSame(Agenda::STATUS_PLANNED, $agenda->status);
        $this->assertNull($agenda->completion_notes);
        $this->assertNull($agenda->completion_photo);
        $this->assertNull($agenda->completed_at);
        Storage::disk('public')->assertMissing($proofPhoto);
    }

    public function test_assigned_staff_cannot_reopen_a_completed_agenda(): void
    {
        Storage::fake('public');

        $staff = $this->staffUser();
        $staff->givePermissionTo(['view_any_agenda', 'view_agenda']);

        $agenda = $this->createAgenda([], [$staff->getKey()]);

        $this->actingAs($staff);

        Livewire::test(AgendaIndex::class)
            ->call('openCompletion', $agenda->getKey())
            ->set('completionNotes', 'Tugas sudah dikerjakan sesuai instruksi.')
            ->set('completionPhoto', UploadedFile::fake()->image('bukti.jpg', 800, 600))
            ->call('submitCompletion')
            ->assertHasNoErrors();

        $this->assertSame(Agenda::STATUS_COMPLETED, $agenda->fresh()->status);

        Livewire::test(AgendaIndex::class)
            ->call('openDay', Wib::now()->toDateString())
            ->assertDontSee('Buka Kembali');

        Livewire::test(AgendaIndex::class)
            ->call('reopen', $agenda->getKey())
            ->assertForbidden();

        $this->assertSame(Agenda::STATUS_COMPLETED, $agenda->fresh()->status);
    }

    public function test_completing_an_agenda_requires_notes_and_a_supporting_photo(): void
    {
        Storage::fake('public');

        $agenda = $this->createAgenda();

        Livewire::test(AgendaIndex::class)
            ->call('openCompletion', $agenda->getKey())
            ->call('submitCompletion')
            ->assertHasErrors(['completionNotes', 'completionPhoto'])
            ->assertSet('completionOpen', true);

        $this->assertSame(Agenda::STATUS_PLANNED, $agenda->fresh()->status);
        $this->assertNull($agenda->fresh()->completion_photo);
    }

    public function test_completion_proof_is_shown_in_the_agenda_detail_modal(): void
    {
        Storage::fake('public');

        $agenda = $this->createAgenda(['start_date' => '2026-12-07', 'end_date' => '2026-12-07']);
        $notes = 'Pengecekan selesai, seluruh unit dalam kondisi baik.';

        Livewire::test(AgendaIndex::class)
            ->call('openCompletion', $agenda->getKey())
            ->set('completionNotes', $notes)
            ->set('completionPhoto', UploadedFile::fake()->image('bukti.png', 640, 480))
            ->call('submitCompletion')
            ->assertHasNoErrors();

        $agenda->refresh();

        Livewire::test(AgendaIndex::class)
            ->call('openDay', '2026-12-07')
            ->assertSee('Bukti Penyelesaian')
            ->assertSee($notes)
            ->assertSee($agenda->completion_photo_url);
    }

    public function test_agenda_index_hides_management_actions_for_a_staff_user(): void
    {
        $staff = $this->staffUser();
        $staff->givePermissionTo(['view_any_agenda', 'view_agenda']);

        $this->actingAs($staff)
            ->get(route('app.agenda.index'))
            ->assertOk()
            ->assertDontSee(route('app.agenda.create'));

        $this->actingAs($staff)
            ->get(route('app.agenda.create'))
            ->assertForbidden();
    }

    public function test_staff_only_sees_agendas_assigned_to_them(): void
    {
        $staff = $this->staffUser();
        $staff->givePermissionTo(['view_any_agenda', 'view_agenda']);

        $this->createAgenda(['title' => 'Tugas Staff'], [$staff->getKey()]);
        $this->createAgenda(['title' => 'Tugas Manajer']);

        $this->actingAs($staff);

        Livewire::test(AgendaIndex::class)
            ->assertSee('Tugas Staff')
            ->assertDontSee('Tugas Manajer');

        Livewire::test(Dashboard::class)
            ->assertSee('Tugas Staff')
            ->assertDontSee('Tugas Manajer');

        $this->get(route('app.dashboard'))
            ->assertOk()
            ->assertSee('1 agenda hari ini');
    }

    public function test_assigned_staff_can_complete_their_agenda_only(): void
    {
        Storage::fake('public');

        $staff = $this->staffUser();
        $staff->givePermissionTo(['view_any_agenda', 'view_agenda']);

        $assigned = $this->createAgenda(['title' => 'Tugas Saya'], [$staff->getKey()]);
        $other = $this->createAgenda(['title' => 'Tugas Lain']);

        $this->assertTrue($assigned->canBeCompletedBy($staff));
        $this->assertFalse($other->canBeCompletedBy($staff));

        $this->actingAs($staff);

        Livewire::test(AgendaIndex::class)
            ->call('openCompletion', $assigned->getKey())
            ->set('completionNotes', 'Tugas sudah dikerjakan sesuai instruksi.')
            ->set('completionPhoto', UploadedFile::fake()->image('bukti.jpg', 800, 600))
            ->call('submitCompletion')
            ->assertHasNoErrors();

        $this->assertSame(Agenda::STATUS_COMPLETED, $assigned->fresh()->status);
    }

    public function test_agenda_can_be_deleted_by_a_manager(): void
    {
        $agenda = $this->createAgenda();

        $this->confirmSensitivePassword();

        Livewire::test(AgendaIndex::class)
            ->call('delete', $agenda->getKey())
            ->assertHasNoErrors();

        $this->assertSoftDeleted('agendas', ['id' => $agenda->getKey()]);
    }

    public function test_recurring_agenda_generates_the_following_occurrences(): void
    {
        Livewire::test(AgendaForm::class)
            ->set('form.title', 'Rapat Mingguan')
            ->set('form.start_date', '2026-12-10')
            ->set('form.recurrence', 'weekly')
            ->set('form.recurrence_until', '2026-12-31')
            ->call('save')
            ->assertHasNoErrors();

        $agendas = Agenda::query()
            ->where('title', 'Rapat Mingguan')
            ->orderBy('start_date')
            ->get();

        $this->assertCount(4, $agendas);
        $this->assertSame(
            ['2026-12-10', '2026-12-17', '2026-12-24', '2026-12-31'],
            $agendas->map(fn (Agenda $agenda): string => $agenda->start_date->toDateString())->all(),
        );
        $this->assertSame('weekly', $agendas->first()->recurrence);
        $this->assertNull($agendas->first()->recurrence_parent_id);
        $this->assertSame('none', $agendas->last()->recurrence);

        foreach ($agendas->slice(1) as $occurrence) {
            $this->assertSame((int) $agendas->first()->getKey(), (int) $occurrence->recurrence_parent_id);
        }
    }

    public function test_recurring_agenda_requires_an_end_date(): void
    {
        Livewire::test(AgendaForm::class)
            ->set('form.title', 'Agenda Berulang')
            ->set('form.start_date', '2026-12-10')
            ->set('form.recurrence', 'daily')
            ->set('form.recurrence_until', '')
            ->call('save')
            ->assertHasErrors(['form.recurrence_until']);
    }

    public function test_deleting_a_recurring_parent_removes_its_occurrences(): void
    {
        Livewire::test(AgendaForm::class)
            ->set('form.title', 'Agenda Seri')
            ->set('form.start_date', '2026-12-10')
            ->set('form.recurrence', 'weekly')
            ->set('form.recurrence_until', '2026-12-31')
            ->call('save')
            ->assertHasNoErrors();

        $parent = Agenda::query()
            ->where('title', 'Agenda Seri')
            ->whereNull('recurrence_parent_id')
            ->firstOrFail();
        $occurrences = Agenda::query()->where('recurrence_parent_id', $parent->getKey())->get();

        $this->assertCount(3, $occurrences);

        $this->confirmSensitivePassword();

        Livewire::test(AgendaIndex::class)
            ->call('delete', $parent->getKey())
            ->assertHasNoErrors();

        $this->assertSoftDeleted('agendas', ['id' => $parent->getKey()]);

        foreach ($occurrences as $occurrence) {
            $this->assertSoftDeleted('agendas', ['id' => $occurrence->getKey()]);
        }
    }

    public function test_recurrence_dates_support_common_frequencies(): void
    {
        $monthly = AgendaRecurrence::dates(
            Carbon::parse('2026-01-31'),
            'monthly',
            1,
            'month',
            Carbon::parse('2026-03-31'),
        );

        $this->assertSame(
            ['2026-02-28', '2026-03-31'],
            collect($monthly)->map(fn (Carbon $date): string => $date->toDateString())->all(),
        );

        $custom = AgendaRecurrence::dates(
            Carbon::parse('2026-12-01'),
            'custom',
            2,
            'week',
            Carbon::parse('2026-12-31'),
        );

        $this->assertSame(
            ['2026-12-15', '2026-12-29'],
            collect($custom)->map(fn (Carbon $date): string => $date->toDateString())->all(),
        );
    }

    public function test_agenda_index_shows_todays_agenda_summary(): void
    {
        $this->createAgenda(['title' => 'Rapat Hari Ini']);

        Livewire::test(AgendaIndex::class)
            ->assertSee('Agenda Hari Ini')
            ->assertSee('Rapat Hari Ini');
    }

    public function test_completed_agenda_today_is_counted_in_the_summary(): void
    {
        $this->createAgenda([
            'title' => 'Rapat Selesai Hari Ini',
            'status' => Agenda::STATUS_COMPLETED,
        ]);

        Livewire::test(AgendaIndex::class)
            ->assertSee('Rapat Selesai Hari Ini')
            ->assertSee('1 selesai');

        Livewire::test(Dashboard::class)
            ->assertSee('Rapat Selesai Hari Ini')
            ->assertSee('1 selesai');
    }

    public function test_agenda_without_end_date_only_occurs_on_its_start_date(): void
    {
        $this->createAgenda([
            'title' => 'Agenda Kemarin',
            'start_date' => Wib::now()->subDay()->toDateString(),
        ]);

        $this->assertSame(0, Agenda::query()->pendingToday()->count());
        $this->assertSame(1, Agenda::query()->pendingOverdue()->count());
    }

    public function test_pending_upcoming_does_not_double_count_todays_agendas(): void
    {
        $this->createAgenda(['title' => 'Agenda Hari Ini']);

        $this->assertSame(1, Agenda::query()->pendingToday()->count());
        $this->assertSame(0, Agenda::query()->pendingUpcoming(7)->count());

        $this->createAgenda([
            'title' => 'Agenda Besok',
            'start_date' => Wib::now()->addDay()->toDateString(),
        ]);

        $this->assertSame(1, Agenda::query()->pendingUpcoming(7)->count());
    }

    public function test_multi_day_agenda_started_yesterday_is_counted_today_and_upcoming(): void
    {
        $this->createAgenda([
            'title' => 'Agenda Multi Hari',
            'start_date' => Wib::now()->subDay()->toDateString(),
            'end_date' => Wib::now()->addDay()->toDateString(),
        ]);

        $this->assertSame(1, Agenda::query()->pendingToday()->count());
        $this->assertSame(1, Agenda::query()->pendingUpcoming(7)->count());
    }

    public function test_super_admin_and_admin_roles_see_unassigned_agendas(): void
    {
        $this->createAgenda(['title' => 'Agenda Tanpa Penugasan']);

        foreach (['super_admin', 'admin'] as $roleName) {
            $manager = User::factory()->create();
            $manager->assignRole(Role::findOrCreate($roleName, 'web'));
            $manager->givePermissionTo(['view_any_agenda', 'view_agenda']);

            $this->actingAs($manager);

            Livewire::test(AgendaIndex::class)
                ->assertSee('Agenda Tanpa Penugasan');
        }
    }

    public function test_agenda_index_opens_the_selected_date_modal(): void
    {
        $this->createAgenda(['title' => 'Agenda Tanggal']);

        $this->get(route('app.agenda.index', ['date' => Wib::now()->toDateString()]))
            ->assertOk()
            ->assertSee('Tutup')
            ->assertSee('Agenda Tanggal');
    }

    public function test_date_modal_shows_a_single_day_agenda_with_an_end_date(): void
    {
        $this->createAgenda([
            'title' => 'Konsumsi rapat',
            'start_date' => '2026-12-13',
            'end_date' => '2026-12-13',
        ]);

        Livewire::test(AgendaIndex::class)
            ->call('openDay', '2026-12-13')
            ->assertSee('Tutup')
            ->assertSee('Tandai Selesai')
            ->assertSee('Konsumsi rapat');
    }

    public function test_month_agenda_list_is_shown_below_the_calendar(): void
    {
        $this->createAgenda(['title' => 'Agenda Desember', 'start_date' => '2026-12-13']);
        $this->createAgenda(['title' => 'Agenda Februari', 'start_date' => '2027-02-20']);

        Livewire::test(AgendaIndex::class)
            ->set('month', '2026-12')
            ->assertSee('Agenda Bulan Ini')
            ->assertSee('Agenda Desember')
            ->assertDontSee('Agenda Februari');
    }

    public function test_agenda_status_colors_are_red_for_incomplete_and_green_for_completed(): void
    {
        $this->createAgenda(['title' => 'Belum Selesai', 'status' => Agenda::STATUS_PLANNED]);
        $this->createAgenda(['title' => 'Sudah Selesai', 'status' => Agenda::STATUS_COMPLETED]);

        Livewire::test(AgendaIndex::class)
            ->assertSeeHtml('bg-rose-50 text-rose-700')
            ->assertSeeHtml('bg-emerald-50 text-emerald-700');
    }

    public function test_calendar_opens_day_and_upcoming_modals(): void
    {
        $this->createAgenda(['title' => 'Agenda Hari Ini']);

        Livewire::test(AgendaIndex::class)
            ->call('openDay', Wib::now()->toDateString())
            ->assertSee('Agenda Hari Ini')
            ->assertSee('Tutup')
            ->call('closeModal')
            ->call('openUpcoming')
            ->assertSee('Agenda 7 Hari ke Depan');
    }

    public function test_filters_are_hidden_behind_the_filter_button(): void
    {
        Livewire::test(AgendaIndex::class)
            ->assertSet('showFilters', false)
            ->assertDontSee('agenda-search')
            ->call('toggleFilters')
            ->assertSet('showFilters', true)
            ->assertSee('agenda-search');
    }

    public function test_empty_day_modal_offers_to_create_an_agenda_with_that_date(): void
    {
        Livewire::test(AgendaIndex::class)
            ->call('openDay', '2026-12-20')
            ->assertSee('Tidak ada agenda')
            ->assertSee(route('app.agenda.create', ['date' => '2026-12-20']));
    }

    public function test_create_form_prefills_date_from_the_calendar_but_not_from_the_normal_button(): void
    {
        Livewire::test(AgendaForm::class)
            ->assertSet('form.start_date', Wib::now()->toDateString());

        $this->get(route('app.agenda.create', ['date' => '2026-12-20']))
            ->assertOk()
            ->assertSee('2026-12-20');
    }

    public function test_dashboard_shows_today_agenda_and_menu_badge(): void
    {
        $this->createAgenda(['title' => 'Kegiatan Hari Ini']);

        Livewire::test(Dashboard::class)
            ->assertSee('Agenda Hari Ini')
            ->assertSee('Kegiatan Hari Ini');

        $this->get(route('app.dashboard'))
            ->assertOk()
            ->assertSee('1 agenda hari ini');
    }

    public function test_dashboard_refreshes_agenda_counts_after_an_agenda_is_created(): void
    {
        Livewire::test(Dashboard::class)
            ->assertDontSee('Agenda Baru Setelah Render');

        $this->createAgenda(['title' => 'Agenda Baru Setelah Render']);

        Livewire::test(Dashboard::class)
            ->assertSee('Agenda Baru Setelah Render');
    }

    public function test_next_realization_agenda_is_shown_on_index_and_dashboard(): void
    {
        $this->createAgenda([
            'title' => 'Realisasi RKA Triwulan IV',
            'category' => Agenda::CATEGORY_REALISASI_ANGGARAN,
            'start_date' => Wib::now()->toDateString(),
        ]);

        Livewire::test(AgendaIndex::class)
            ->assertSee('Realisasi Anggaran')
            ->assertSee('Realisasi RKA Triwulan IV');

        Livewire::test(Dashboard::class)
            ->assertSee('Realisasi Anggaran Berikutnya')
            ->assertSee('Realisasi RKA Triwulan IV');
    }

    public function test_petty_cash_deposits_no_longer_create_a_linked_agenda(): void
    {
        $staff = $this->staffUser();

        $deposit = PettyCashDeposit::query()->create([
            'deposit_number' => 'KAS-UJI-001',
            'date' => Wib::now()->toDateString(),
            'amount' => 500000,
            'description' => 'Pengisian kas kecil untuk pengujian.',
            'user_id' => $staff->getKey(),
        ]);

        $this->assertNull(Agenda::query()
            ->where('related_type', PettyCashDeposit::class)
            ->where('related_id', (string) $deposit->getKey())
            ->first());
    }

    public function test_auto_agenda_does_not_assign_admin_users(): void
    {
        $this->user->assignRole(Role::findOrCreate('super_admin', 'web'));

        $report = ObWorkReport::query()->create([
            'report_date' => Wib::now()->toDateString(),
            'officer_name' => 'Petugas',
            'location' => 'Lobi',
            'task' => 'Pemeriksaan rutin',
            'status' => 'pending',
            'report_type' => 'complaint',
            'users_id' => $this->user->getKey(),
        ]);

        $agenda = Agenda::query()
            ->where('related_type', ObWorkReport::class)
            ->where('related_id', (string) $report->getKey())
            ->first();

        $this->assertNotNull($agenda);
        $this->assertTrue($agenda->assignees->isEmpty());
    }

    public function test_asset_request_creates_a_linked_agenda(): void
    {
        $this->user->assignRole(Role::findOrCreate('super_admin', 'web'));

        $request = AssetRequests::query()->create([
            'document_number' => 'PR-UJI-001',
            'date' => Wib::now()->toDateString(),
            'total_items' => 1,
            'total_quantity' => 1,
            'desc' => 'Permintaan pengujian.',
            'docs' => 'documents/request-uji.pdf',
            'users_id' => $this->user->getKey(),
        ]);

        $agenda = Agenda::query()
            ->where('related_type', AssetRequests::class)
            ->where('related_id', (string) $request->getKey())
            ->first();

        $this->assertNotNull($agenda);
        $this->assertSame('Permintaan Barang: PR-UJI-001', $agenda->title);
        $this->assertTrue($agenda->assignees->isEmpty());
    }

    public function test_facility_records_are_added_to_agenda_but_atk_stock_is_not(): void
    {
        $report = ObWorkReport::query()->create([
            'report_date' => Wib::now()->toDateString(),
            'officer_name' => 'Petugas',
            'location' => 'Lobi',
            'task' => 'Perbaikan lampu',
            'status' => 'pending',
            'report_type' => 'task',
            'users_id' => $this->user->getKey(),
        ]);

        $item = AtkItem::query()->create([
            'name' => 'Kertas HVS',
            'unit' => 'rim',
            'stock' => 10,
            'min_stock' => 2,
            'price' => 50000,
            'users_id' => $this->user->getKey(),
        ]);

        $movement = AtkStockMovement::query()->create([
            'atk_item_id' => $item->getKey(),
            'type' => 'in',
            'quantity' => 5,
            'recipient_name' => 'Petugas',
            'movement_date' => Wib::now()->toDateString(),
            'users_id' => $this->user->getKey(),
        ]);

        $reportAgenda = Agenda::query()
            ->where('related_type', ObWorkReport::class)
            ->where('related_id', (string) $report->getKey())
            ->first();

        $atkAgenda = Agenda::query()
            ->where('related_type', AtkStockMovement::class)
            ->where('related_id', (string) $movement->getKey())
            ->first();

        $this->assertNotNull($reportAgenda);
        $this->assertSame('Facility Care: Perbaikan lampu', $reportAgenda->title);
        $this->assertNull($atkAgenda);
    }

    public function test_agenda_scopes_separate_today_upcoming_and_overdue_items(): void
    {
        $this->createAgenda([
            'title' => 'Terlambat',
            'start_date' => Wib::now()->subDays(2)->toDateString(),
            'end_date' => Wib::now()->subDay()->toDateString(),
        ]);

        $this->createAgenda([
            'title' => 'Mendatang',
            'start_date' => Wib::now()->addDays(2)->toDateString(),
        ]);

        $this->createAgenda([
            'title' => 'Selesai',
            'status' => Agenda::STATUS_COMPLETED,
        ]);

        $this->assertSame(1, Agenda::query()->pendingOverdue()->count());
        $this->assertSame(1, Agenda::query()->pendingUpcoming(7)->count());
        $this->assertSame(0, Agenda::query()->pendingToday()->count());
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @param  array<int, string>  $assigneeIds
     */
    private function createAgenda(array $overrides = [], array $assigneeIds = []): Agenda
    {
        $agenda = Agenda::query()->create(array_merge([
            'title' => 'Rapat Koordinasi',
            'category' => 'agenda',
            'start_date' => Wib::now()->toDateString(),
            'status' => Agenda::STATUS_PLANNED,
            'priority' => 'normal',
            'reminder_days' => 1,
            'created_by' => $this->user->getKey(),
        ], $overrides));

        if ($assigneeIds !== []) {
            $agenda->assignees()->sync($assigneeIds);
        }

        return $agenda;
    }

    private function staffUser(string $role = 'staff_administrasi'): User
    {
        $staff = User::factory()->create();
        $staff->assignRole(Role::findOrCreate($role, 'web'));

        return $staff;
    }
}
