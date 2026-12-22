<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAssetManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_asset_from_index_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $asset = $this->createAsset();

        $response = $this->actingAs($admin)->put(route('admin.assets.update', $asset), [
            'category_name' => 'Laptop',
            'brand' => 'Lenovo',
            'asset_code' => 'LAP-999',
            'name' => 'Idea Slim 3',
            'location' => 'RPS2',
            'total_stock' => 12,
            'available_stock' => 10,
            'condition' => 'rusak_ringan',
        ]);

        $response->assertRedirect(route('admin.assets.index'));

        $this->assertDatabaseHas('assets', [
            'id' => $asset->id,
            'brand' => 'Lenovo',
            'asset_code' => 'LAP-999',
            'name' => 'Idea Slim 3',
            'total_stock' => 12,
            'available_stock' => 10,
            'condition' => 'rusak_ringan',
        ]);
    }

    public function test_asset_creation_stores_brand_and_series_separately(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.assets.store'), [
            'category_name' => 'Laptop',
            'brand' => 'Lenovo',
            'name' => 'Idea Slim 3',
            'total_stock' => 1,
            'condition' => 'baik',
        ]);

        $response->assertRedirect(route('admin.assets.index'));
        $this->assertDatabaseHas('assets', [
            'brand' => 'Lenovo',
            'name' => 'Idea Slim 3',
        ]);
    }

    public function test_index_page_shows_brand_and_series_columns(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $asset = $this->createAsset();
        $asset->update(['brand' => 'Lenovo', 'name' => 'Idea Slim 3']);

        $response = $this->actingAs($admin)->get(route('admin.assets.index'));

        $response->assertOk();
        $response->assertSee('Merk');
        $response->assertSee('Seri');
        $response->assertSee('Lenovo');
        $response->assertSee('Idea Slim 3');
    }

    public function test_series_name_strips_brand_prefix_and_suffix_from_asset_name(): void
    {
        $prefixed = new Asset(['brand' => 'Lenovo', 'name' => 'Lenovo G475']);
        $this->assertSame('G475', $prefixed->series_name);
        $this->assertSame('Lenovo G475', $prefixed->display_name);

        $suffixed = new Asset(['brand' => 'Rexus', 'name' => 'Keyboard Rexus']);
        $this->assertSame('Keyboard', $suffixed->series_name);
        $this->assertSame('Rexus Keyboard', $suffixed->display_name);

        $plain = new Asset(['brand' => 'TP-Link', 'name' => 'TL-WR840N']);
        $this->assertSame('TL-WR840N', $plain->series_name);
        $this->assertSame('TP-Link TL-WR840N', $plain->display_name);
    }

    public function test_admin_can_add_stock_without_leaving_the_index_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $asset = $this->createAsset(total: 5, available: 4);

        $response = $this->actingAs($admin)->post(route('admin.assets.add-stock', $asset));

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertSame(6, $asset->fresh()->total_stock);
        $this->assertSame(5, $asset->fresh()->available_stock);
    }

    public function test_add_stock_button_has_no_amount_input(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->createAsset();

        $response = $this->actingAs($admin)->get(route('admin.assets.index'));

        $response->assertOk();
        $response->assertDontSee('name="amount"', false);
        $response->assertSee('+ Stok');
    }

    public function test_index_page_shows_slide_navigation_for_asset_categories(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->createAsset();

        $response = $this->actingAs($admin)->get(route('admin.assets.index'));

        $response->assertOk();
        $response->assertSee('Data Aset per Kategori');
        $response->assertSee('Kategori');
        $response->assertSee('Laptop');
        $response->assertSee('unit tersedia');
    }

    public function test_admin_can_create_asset_with_new_category(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.assets.store'), [
            'category_name' => 'Proyektor',
            'name' => 'Proyektor Epson',
            'total_stock' => 2,
            'condition' => 'baik',
        ]);

        $response->assertRedirect(route('admin.assets.index'));

        $category = Category::where('name', 'Proyektor')->first();

        $this->assertNotNull($category);
        $this->assertDatabaseHas('assets', [
            'name' => 'Proyektor Epson',
            'category_id' => $category->id,
            'available_stock' => 2,
            'asset_code' => 'AST-001',
            'location' => 'RPS1',
        ]);
    }

    public function test_location_is_automatically_set_to_rps1(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.assets.store'), [
            'category_name' => 'Laptop',
            'name' => 'Laptop Baru',
            'location' => 'Lab Lain',
            'total_stock' => 1,
            'condition' => 'baik',
        ]);

        $response->assertRedirect(route('admin.assets.index'));
        $this->assertDatabaseHas('assets', [
            'name' => 'Laptop Baru',
            'location' => 'RPS1',
        ]);
    }

    public function test_asset_creation_reuses_existing_category_case_insensitively(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Category::create(['name' => 'Laptop']);

        $response = $this->actingAs($admin)->post(route('admin.assets.store'), [
            'category_name' => 'laptop',
            'name' => 'Laptop Cadangan',
            'total_stock' => 1,
            'condition' => 'baik',
        ]);

        $response->assertRedirect(route('admin.assets.index'));
        $this->assertSame(1, Category::whereRaw('LOWER(name) = ?', ['laptop'])->count());
        $this->assertDatabaseHas('assets', [
            'name' => 'Laptop Cadangan',
            'category_id' => Category::where('name', 'Laptop')->first()->id,
        ]);
    }

    public function test_asset_code_is_generated_from_the_highest_previous_number(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->createAsset(code: 'AST-002');
        $this->createAsset(code: 'AST-010');
        $this->createAsset(code: 'AST-007');

        $response = $this->actingAs($admin)->post(route('admin.assets.store'), [
            'category_name' => 'Laptop',
            'name' => 'Laptop Baru',
            'total_stock' => 1,
            'condition' => 'baik',
        ]);

        $response->assertRedirect(route('admin.assets.index'));
        $this->assertDatabaseHas('assets', [
            'name' => 'Laptop Baru',
            'asset_code' => 'AST-011',
        ]);
    }

    public function test_add_asset_form_is_available_as_modal_on_index_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->createAsset();

        $response = $this->actingAs($admin)->get(route('admin.assets.index'));

        $response->assertOk();
        $response->assertSee('Tambah Aset Baru');
        $response->assertSee('Simpan Aset');
        $response->assertSee(route('admin.assets.store'), false);
    }

    public function test_newly_created_asset_is_highlighted_on_index_page(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $asset = $this->createAsset();

        $response = $this->actingAs($admin)
            ->withSession(['new_asset_id' => $asset->id])
            ->get(route('admin.assets.index'));

        $response->assertOk();
        $response->assertSee('Baru');
        $response->assertSee($asset->asset_code);
    }

    public function test_index_page_shows_summary_panel_of_the_just_added_asset(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $asset = $this->createAsset();

        $response = $this->actingAs($admin)
            ->withSession(['new_asset_id' => $asset->id])
            ->get(route('admin.assets.index'));

        $response->assertOk();
        $response->assertSee('Barang baru berhasil ditambahkan');
        $response->assertSee($asset->name);
        $response->assertSee($asset->asset_code);
        $response->assertSee($asset->location);
    }

    public function test_summary_panel_is_hidden_without_a_new_asset_flash(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->createAsset();

        $response = $this->actingAs($admin)->get(route('admin.assets.index'));

        $response->assertOk();
        $response->assertDontSee('Barang baru berhasil ditambahkan');
    }

    public function test_store_flashes_new_asset_id_for_highlighting(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.assets.store'), [
            'category_name' => 'Laptop',
            'name' => 'Laptop Baru',
            'total_stock' => 1,
            'condition' => 'baik',
        ]);

        $created = Asset::where('name', 'Laptop Baru')->firstOrFail();

        $response->assertRedirect(route('admin.assets.index'));
        $response->assertSessionHas('new_asset_id', $created->id);
    }

    public function test_index_page_shows_delete_button_for_each_asset(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->createAsset();

        $response = $this->actingAs($admin)->get(route('admin.assets.index'));

        $response->assertOk();
        $response->assertSee('Hapus');
        $response->assertSee('Hapus Permanen');
    }

    public function test_admin_can_delete_an_asset(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $asset = $this->createAsset();

        $response = $this->actingAs($admin)->delete(route('admin.assets.destroy', $asset));

        $response->assertRedirect(route('admin.assets.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('assets', ['id' => $asset->id]);
    }

    public function test_deleting_an_asset_removes_its_inactive_borrowing_history(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $asset = $this->createAsset();
        $borrowing = $this->createBorrowing($admin, $asset, 'returned');

        $response = $this->actingAs($admin)->delete(route('admin.assets.destroy', $asset));

        $response->assertRedirect(route('admin.assets.index'));
        $this->assertDatabaseMissing('assets', ['id' => $asset->id]);
        $this->assertDatabaseMissing('borrowings', ['id' => $borrowing->id]);
    }

    public function test_asset_with_active_borrowing_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $asset = $this->createAsset();
        $borrowing = $this->createBorrowing($admin, $asset, 'borrowed');

        $response = $this->actingAs($admin)->delete(route('admin.assets.destroy', $asset));

        $response->assertRedirect(route('admin.assets.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('assets', ['id' => $asset->id]);
        $this->assertDatabaseHas('borrowings', ['id' => $borrowing->id]);
    }

    private function createBorrowing(User $user, Asset $asset, string $status): Borrowing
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

    private function createAsset(int $total = 5, int $available = 5, string $code = 'LAP-001'): Asset
    {
        $category = Category::firstOrCreate(['name' => 'Laptop']);

        return Asset::create([
            'category_id' => $category->id,
            'asset_code' => $code,
            'name' => 'Laptop Siswa',
            'location' => 'Lab Komputer',
            'total_stock' => $total,
            'available_stock' => $available,
            'condition' => 'baik',
        ]);
    }
}
