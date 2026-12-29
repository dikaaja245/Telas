<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
            'identifier_number' => 'NISN-12345',
            'kelas' => '10 RPL',
            'jurusan' => 'Rekayasa Perangkat Lunak',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_student_login_redirects_to_identity_edit(): void
    {
        $user = User::factory()->create([
            'role' => 'siswa',
            'identifier_number' => 'NISN-12345',
            'kelas' => '10 RPL',
            'jurusan' => 'Rekayasa Perangkat Lunak',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('profile.identity.edit', absolute: false));
    }

    public function test_guest_visiting_protected_page_returns_to_landing_before_login(): void
    {
        $this->get('/admin/maintenance')->assertRedirect(route('login'));

        $this->get('/login')->assertRedirect(route('landing'));

        $this->get('/login')->assertOk();
    }

    public function test_root_always_shows_landing_page(): void
    {
        $this->get('/')->assertOk()->assertViewIs('landing');

        $user = User::factory()->create();

        $this->actingAs($user)->get('/')->assertOk()->assertViewIs('landing');
    }

    public function test_guru_incomplete_profile_does_not_redirect_to_identity_edit(): void
    {
        $user = User::factory()->create([
            'role' => 'guru',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
