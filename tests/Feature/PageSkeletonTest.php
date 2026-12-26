<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\GrantsAppPermissions;
use Tests\TestCase;

class PageSkeletonTest extends TestCase
{
    use GrantsAppPermissions, RefreshDatabase;

    public function test_list_pages_include_the_shared_page_loading_skeleton(): void
    {
        $this->withoutVite();
        $user = User::factory()->create();
        $this->grantAppPermissions($user);

        $this->actingAs($user)
            ->get(route('app.master.conditions'))
            ->assertOk()
            ->assertSeeHtml('id="page-loading-skeleton"')
            ->assertSeeHtml('page-loading-skeleton');
    }

    public function test_the_asset_list_keeps_its_own_inline_skeleton(): void
    {
        $this->withoutVite();
        $user = User::factory()->create();
        $this->grantAppPermissions($user);

        $this->actingAs($user)
            ->get(route('app.assets.index'))
            ->assertOk()
            ->assertSeeHtml('wire:loading.delay.grid')
            ->assertDontSeeHtml('id="page-loading-skeleton"');
    }
}
