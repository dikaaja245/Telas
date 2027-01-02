<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BorrowingIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_only_sees_their_own_borrowings(): void
    {
        $student = User::factory()->create();
        $otherStudent = User::factory()->create();

        $this->createBorrowing($student, $this->createAsset('Laptop Sendiri', 'OWN-001'));
        $this->createBorrowing($otherStudent, $this->createAsset('Router Orang Lain', 'OTH-001'), 'returned');

        $response = $this->actingAs($student)->get(route('borrowings.index'));

        $response->assertOk();
        $response->assertSee('Laptop Sendiri');
        $response->assertDontSee('Router Orang Lain');
    }

    public function test_manager_sees_all_borrowings_with_status_summary(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create();

        $this->createBorrowing($student, $this->createAsset('Laptop Siswa', 'LAP-001'));
        $this->createBorrowing($student, $this->createAsset('Proyektor Kelas', 'PRJ-001'), 'returned');

        $response = $this->actingAs($admin)->get(route('borrowings.index'));

        $response->assertOk();
        $response->assertSee('Laptop Siswa');
        $response->assertSee('Proyektor Kelas');
        $response->assertSee('Menunggu');
        $response->assertSee('Selesai');
        $response->assertSee('Review');
    }

    public function test_borrowing_index_shows_status_tracking_timeline(): void
    {
        $student = User::factory()->create();
        $this->createBorrowing($student, $this->createAsset('Laptop Lacak', 'TRK-001'), 'borrowed');

        $response = $this->actingAs($student)->get(route('borrowings.index'));

        $response->assertOk();
        $response->assertSee('Lacak Status');
        $response->assertSee('Lacak Status Peminjaman');
        $response->assertSee('Pengajuan Dikirim');
        $response->assertSee('Aset Dipinjam');
    }

    private function createAsset(string $name, string $code): Asset
    {
        $category = Category::firstOrCreate(['name' => 'Laptop']);

        return Asset::create([
            'category_id' => $category->id,
            'asset_code' => $code,
            'name' => $name,
            'location' => 'Lab Komputer',
            'total_stock' => 1,
            'available_stock' => 1,
            'condition' => 'baik',
        ]);
    }

    private function createBorrowing(User $user, Asset $asset, string $status = 'pending'): Borrowing
    {
        return Borrowing::create([
            'user_id' => $user->id,
            'asset_id' => $asset->id,
            'quantity' => 1,
            'borrow_date' => now()->toDateString(),
            'return_plan_date' => now()->addDays(3)->toDateString(),
            'purpose' => 'Praktikum',
            'status' => $status,
        ]);
    }
}
