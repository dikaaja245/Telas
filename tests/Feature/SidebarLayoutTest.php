<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidebarLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_layout_has_hamburger_toggle_controlling_the_sidebar(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.assets.index'));

        $response->assertOk();
        $response->assertSee('id="app-sidebar"', false);
        $response->assertSee('aria-controls="app-sidebar"', false);
    }

    public function test_sidebar_does_not_open_when_a_menu_link_is_clicked(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.assets.index'));

        $response->assertOk();
        $response->assertSee('@click="if (window.innerWidth < 768) { sidebarOpen = false; }"', false);
        $response->assertDontSee('else if (!sidebarOpen) { sidebarOpen = true; }', false);
    }

    public function test_sidebar_state_is_persisted_between_page_loads(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.assets.index'));

        $response->assertOk();
        $response->assertSee('telasSidebarOpen', false);
    }
}
