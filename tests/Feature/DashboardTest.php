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

    public function test_admin_dashboard_renders_static_summary(): void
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
    }

    public function test_student_dashboard_renders_static_summary(): void
    {
        $student = User::factory()->create(['role' => 'siswa']);

        $response = $this->actingAs($student)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Total Peminjaman Saya');
        $response->assertSee('Peminjaman Terlambat');
    }

    public function test_admin_dashboard_supports_period_filter(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Filter Waktu');
        $response->assertSee('Hari Ini');
        $response->assertSee('Minggu Ini');
        $response->assertSee('Bulan Ini');
        $response->assertSee('Semua Waktu');

        $filtered = $this->actingAs($admin)->get(route('dashboard', ['period' => 'today']));
        $filtered->assertOk();
        $filtered->assertSee('Menampilkan aktivitas peminjaman sejak');

        $fallback = $this->actingAs($admin)->get(route('dashboard', ['period' => 'invalid']));
        $fallback->assertOk();
        $fallback->assertSee('Menampilkan ringkasan seluruh periode peminjaman');
    }
}
