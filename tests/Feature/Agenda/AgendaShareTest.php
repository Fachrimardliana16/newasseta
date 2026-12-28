<?php

namespace Tests\Feature\Agenda;

use App\Livewire\Agenda\AgendaIndex;
use App\Models\Agenda;
use App\Models\User;
use App\Support\Wib;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class AgendaShareTest extends TestCase
{
    use RefreshDatabase;

    private User $manager;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $permissions = [
            'view_any_agenda',
            'view_agenda',
            'update_agenda',
            'view_all_agenda',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $this->manager = User::factory()->create();
        $this->manager->givePermissionTo($permissions);

        $this->actingAs($this->manager);
    }

    public function test_manager_can_create_a_public_share_link(): void
    {
        $agenda = $this->makeAgenda();

        Livewire::test(AgendaIndex::class)
            ->call('openShare', $agenda->getKey())
            ->assertHasNoErrors()
            ->assertSet('shareOpen', true)
            ->assertSet('shareAgendaId', (string) $agenda->getKey())
            ->assertSee(route('agenda.public', $agenda->fresh()->share_token));

        $token = $agenda->fresh()->share_token;

        $this->assertNotNull($token);
        $this->assertSame(64, strlen($token));
        $this->assertMatchesRegularExpression('/^[A-Za-z0-9]{64}$/', $token);

        $this->get(route('agenda.public', $token))
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee($agenda->title)
            ->assertSee($agenda->category_label);
    }

    public function test_public_share_page_does_not_expose_proof_or_assignees(): void
    {
        $staff = User::factory()->create(['firstname' => 'Rahasia', 'lastname' => 'Karyawan']);

        $agenda = $this->makeAgenda([
            'status' => Agenda::STATUS_COMPLETED,
            'completion_notes' => 'Catatan internal yang tidak boleh tampil.',
            'completion_photo' => 'agenda/completions/proof-rahasia.webp',
        ], [$staff->getKey()]);

        Livewire::test(AgendaIndex::class)
            ->call('openShare', $agenda->getKey())
            ->assertHasNoErrors();

        $this->actingAs($staff);

        $this->get(route('agenda.public', $agenda->fresh()->share_token))
            ->assertOk()
            ->assertSee($agenda->title)
            ->assertDontSee('Catatan internal yang tidak boleh tampil.')
            ->assertDontSee('Bukti Penyelesaian')
            ->assertDontSee('proof-rahasia.webp')
            ->assertDontSee('Rahasia Karyawan');
    }

    public function test_revoking_a_share_link_disables_the_public_page(): void
    {
        $agenda = $this->makeAgenda();

        $this->confirmSensitivePassword();

        Livewire::test(AgendaIndex::class)
            ->call('openShare', $agenda->getKey())
            ->call('revokeShare')
            ->assertHasNoErrors()
            ->assertSet('shareOpen', false);

        $this->assertNull($agenda->fresh()->share_token);
    }

    public function test_unknown_tokens_and_deleted_agendas_return_not_found(): void
    {
        $this->get('/agenda/'.str_repeat('a', 64))->assertNotFound();
        $this->get('/agenda/'.str_repeat('a', 63))->assertNotFound();

        $agenda = $this->makeAgenda();

        Livewire::test(AgendaIndex::class)
            ->call('openShare', $agenda->getKey())
            ->assertHasNoErrors();

        $token = $agenda->fresh()->share_token;

        $agenda->delete();

        $this->get(route('agenda.public', $token))->assertNotFound();
    }

    public function test_staff_cannot_create_or_revoke_share_links(): void
    {
        $staff = User::factory()->create();
        $staff->givePermissionTo(['view_any_agenda', 'view_agenda']);

        $agenda = $this->makeAgenda([], [$staff->getKey()]);

        $this->actingAs($staff);

        Livewire::test(AgendaIndex::class)
            ->call('openDay', Wib::now()->toDateString())
            ->assertDontSee('Bagikan');

        Livewire::test(AgendaIndex::class)
            ->call('openShare', $agenda->getKey())
            ->assertForbidden();

        $this->assertNull($agenda->fresh()->share_token);

        Livewire::test(AgendaIndex::class)
            ->call('revokeShare')
            ->assertForbidden();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @param  array<int, string>  $assigneeIds
     */
    private function makeAgenda(array $overrides = [], array $assigneeIds = []): Agenda
    {
        $agenda = Agenda::query()->create(array_merge([
            'title' => 'Rapat Koordinasi Bulanan',
            'category' => 'agenda',
            'description' => 'Rapat rutin seluruh unit kerja.',
            'location' => 'Ruang Rapat Utama',
            'pic' => 'Sekretariat',
            'start_date' => Wib::now()->toDateString(),
            'status' => Agenda::STATUS_PLANNED,
            'priority' => 'normal',
            'reminder_days' => 1,
            'recurrence' => Agenda::RECURRENCE_NONE,
            'created_by' => $this->manager->getKey(),
            'updated_by' => $this->manager->getKey(),
        ], $overrides));

        if ($assigneeIds !== []) {
            $agenda->assignees()->sync($assigneeIds);
        }

        return $agenda;
    }
}
