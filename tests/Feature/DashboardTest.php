<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_renders_animated_summary(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::create(['name' => 'Laptop']);
        Asset::create([
            'category_id' => $category->id,
            'asset_code' => 'AST-001',
            'name' => 'Laptop Siswa',
            'location' => 'RPS1',
            'total_stock' => 10,
            'available_stock' => 6,
            'condition' => 'baik',
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard Utama');
        $response->assertSee('Total Jenis Aset');
        $response->assertSee('Stok Unit Tersedia');
        $response->assertSee('Statistik Kategori Peralatan');
        $response->assertSee('60% unit siap dipinjam');
        $response->assertSee('animate-fade-up', false);
        $response->assertSee('animate-aurora', false);
        $response->assertSee('animate-sheen', false);
        $response->assertSee('countUp(', false);
    }

    public function test_student_dashboard_renders_animated_summary(): void
    {
        $student = User::factory()->create(['role' => 'siswa']);

        $response = $this->actingAs($student)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Total Peminjaman Saya');
        $response->assertSee('Peminjaman Terlambat');
        $response->assertSee('countUp(', false);
    }
}
