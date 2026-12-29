<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileIdentityTest extends TestCase
{
    use RefreshDatabase;

    public function test_identity_page_shows_placeholder_name_when_identity_is_incomplete(): void
    {
        $user = User::factory()->create(['role' => 'siswa', 'name' => 'Raka Pratama']);

        $response = $this->actingAs($user)->get(route('profile.identity.edit'));

        $response->assertOk();
        $response->assertSee('Profil Anda');
    }

    public function test_identity_page_shows_real_name_when_identity_is_complete(): void
    {
        $user = User::factory()->create([
            'role' => 'siswa',
            'name' => 'Raka Pratama',
            'identifier_number' => 'SIS001',
            'kelas' => 'XII TKJ 1',
            'jurusan' => 'Teknik Komputer & Jaringan',
        ]);

        $response = $this->actingAs($user)->get(route('profile.identity.edit'));

        $response->assertOk();
        $response->assertSee('Raka Pratama');
        $response->assertDontSee('Profil Anda');
    }

    public function test_admin_is_redirected_away_from_identity_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('profile.identity.edit'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_student_can_access_identity_page(): void
    {
        $student = User::factory()->create(['role' => 'siswa']);

        $this->actingAs($student)
            ->get(route('profile.identity.edit'))
            ->assertOk();
    }
}
