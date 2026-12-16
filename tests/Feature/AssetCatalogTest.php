<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssetCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_lists_every_asset_choice_in_a_category(): void
    {
        $this->createLaptop('Lenovo Idea Slim 3', 'AST-001', total: 10, available: 10);
        $this->createLaptop('ACER Z1402-3563', 'AST-003', total: 2, available: 0);
        $this->createLaptop('HP 14-b009AU', 'AST-004', total: 2, available: 0);

        $response = $this->get(route('borrowings.catalog'));

        $response->assertOk();
        $response->assertSee('Lenovo Idea Slim 3');
        $response->assertSee('ACER Z1402-3563');
        $response->assertSee('HP 14-b009AU');
        $response->assertSee('3 Pilihan');
    }

    public function test_out_of_stock_assets_are_marked_and_cannot_be_borrowed(): void
    {
        $this->createLaptop('Lenovo Idea Slim 3', 'AST-001', total: 10, available: 10);
        $this->createLaptop('ACER Z1402-3563', 'AST-003', total: 2, available: 0);

        $response = $this->get(route('borrowings.catalog'));

        $response->assertOk();
        $response->assertSee('Stok Habis');
        $response->assertDontSee('borrow-2', false);
    }

    public function test_assets_with_stock_are_listed_before_out_of_stock_ones(): void
    {
        $this->createLaptop('ACER Z1402-3563', 'AST-003', total: 2, available: 0);
        $this->createLaptop('Lenovo Idea Slim 3', 'AST-001', total: 10, available: 10);

        $response = $this->get(route('borrowings.catalog'));

        $response->assertOk();
        $response->assertSeeInOrder(['Lenovo Idea Slim 3', 'ACER Z1402-3563']);
    }

    private function createLaptop(string $name, string $code, int $total, int $available): Asset
    {
        $category = Category::firstOrCreate(['name' => 'Laptop']);

        return Asset::create([
            'category_id' => $category->id,
            'asset_code' => $code,
            'name' => $name,
            'location' => 'RPS1',
            'total_stock' => $total,
            'available_stock' => $available,
            'condition' => $available > 0 ? 'baik' : 'rusak_berat',
        ]);
    }
}
