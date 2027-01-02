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

    public function test_catalog_search_filters_assets_by_name_and_code(): void
    {
        $this->createLaptop('Lenovo Idea Slim 3', 'AST-001', total: 10, available: 10);
        $this->createLaptop('HP 14-b009AU', 'AST-004', total: 2, available: 2);

        $byName = $this->get(route('borrowings.catalog', ['search' => 'lenovo']));
        $byName->assertOk();
        $byName->assertSee('Lenovo Idea Slim 3');
        $byName->assertDontSee('HP 14-b009AU');
        $byName->assertSee('Ditemukan');

        $byCode = $this->get(route('borrowings.catalog', ['search' => 'ast-004']));
        $byCode->assertOk();
        $byCode->assertSee('HP 14-b009AU');
        $byCode->assertDontSee('Lenovo Idea Slim 3');
    }

    public function test_catalog_search_matches_brand_and_specification(): void
    {
        $this->createLaptop('Lenovo Idea Slim 3', 'AST-001', total: 10, available: 10);
        $this->createLaptop('HP 14-b009AU', 'AST-004', total: 2, available: 2);

        Asset::where('asset_code', 'AST-004')->update([
            'brand' => 'Hewlett-Packard',
            'specification' => 'Intel Core i3 RAM 8GB',
        ]);

        $byBrand = $this->get(route('borrowings.catalog', ['search' => 'hewlett']));
        $byBrand->assertOk();
        $byBrand->assertSee('HP 14-b009AU');
        $byBrand->assertDontSee('Lenovo Idea Slim 3');

        $bySpec = $this->get(route('borrowings.catalog', ['search' => 'ram 8gb']));
        $bySpec->assertOk();
        $bySpec->assertSee('HP 14-b009AU');
        $bySpec->assertDontSee('Lenovo Idea Slim 3');
    }

    public function test_catalog_search_matching_category_name_shows_all_category_assets(): void
    {
        $this->createLaptop('Lenovo Idea Slim 3', 'AST-001', total: 10, available: 10);
        $this->createLaptop('HP 14-b009AU', 'AST-004', total: 2, available: 2);

        $response = $this->get(route('borrowings.catalog', ['search' => 'laptop']));

        $response->assertOk();
        $response->assertSee('Lenovo Idea Slim 3');
        $response->assertSee('HP 14-b009AU');
    }

    public function test_catalog_search_without_matches_shows_empty_state(): void
    {
        $this->createLaptop('Lenovo Idea Slim 3', 'AST-001', total: 10, available: 10);

        $response = $this->get(route('borrowings.catalog', ['search' => 'proyektor']));

        $response->assertOk();
        $response->assertSee('Aset tidak ditemukan');
        $response->assertSee('Lihat Semua Aset');
        $response->assertDontSee('Lenovo Idea Slim 3');
    }

    public function test_catalog_suggestions_match_asset_names_for_a_single_letter(): void
    {
        $this->createLaptop('Lenovo Idea Slim 3', 'AST-001', total: 10, available: 10);
        $this->createLaptop('HP 14-b009AU', 'AST-004', total: 2, available: 2);

        $response = $this->getJson(route('borrowings.catalog.suggestions', ['search' => 'l']));

        $response->assertOk();
        $response->assertJsonCount(1, 'suggestions');
        $response->assertJsonPath('suggestions.0.name', 'Lenovo Idea Slim 3');
        $response->assertJsonPath('suggestions.0.asset_code', 'AST-001');
        $response->assertJsonPath('suggestions.0.category', 'Laptop');
        $response->assertJsonPath('suggestions.0.available_stock', 10);
        $response->assertJsonPath('suggestions.0.url', route('borrowings.catalog', ['search' => 'Lenovo Idea Slim 3']).'#asset-'.$response->json('suggestions.0.id'));
    }

    public function test_catalog_suggestions_match_brand_name(): void
    {
        $this->createLaptop('Lenovo Idea Slim 3', 'AST-001', total: 10, available: 10);
        $this->createLaptop('HP 14-b009AU', 'AST-004', total: 2, available: 2);

        Asset::where('asset_code', 'AST-004')->update(['brand' => 'Hewlett-Packard']);

        $response = $this->getJson(route('borrowings.catalog.suggestions', ['search' => 'hewlett']));

        $response->assertOk();
        $response->assertJsonCount(1, 'suggestions');
        $response->assertJsonPath('suggestions.0.name', 'HP 14-b009AU');
        $response->assertJsonPath('suggestions.0.brand', 'Hewlett-Packard');
    }

    public function test_catalog_suggestions_are_case_insensitive_and_updated_per_query(): void
    {
        $this->createLaptop('Lenovo Idea Slim 3', 'AST-001', total: 10, available: 10);
        $this->createLaptop('HP 14-b009AU', 'AST-004', total: 2, available: 2);

        $lower = $this->getJson(route('borrowings.catalog.suggestions', ['search' => 'lenovo']));
        $upper = $this->getJson(route('borrowings.catalog.suggestions', ['search' => 'LENOVO']));
        $other = $this->getJson(route('borrowings.catalog.suggestions', ['search' => 'hp']));

        $lower->assertOk()->assertJsonPath('suggestions.0.name', 'Lenovo Idea Slim 3');
        $upper->assertOk()->assertJsonPath('suggestions.0.name', 'Lenovo Idea Slim 3');
        $other->assertOk()->assertJsonPath('suggestions.0.name', 'HP 14-b009AU');
        $other->assertJsonCount(1, 'suggestions');
    }

    public function test_catalog_suggestions_return_empty_list_when_no_name_matches(): void
    {
        $this->createLaptop('Lenovo Idea Slim 3', 'AST-001', total: 10, available: 10);

        $response = $this->getJson(route('borrowings.catalog.suggestions', ['search' => 'proyektor']));

        $response->assertOk();
        $response->assertJsonCount(0, 'suggestions');
    }

    public function test_catalog_suggestions_return_empty_list_for_blank_query(): void
    {
        $this->createLaptop('Lenovo Idea Slim 3', 'AST-001', total: 10, available: 10);

        $response = $this->getJson(route('borrowings.catalog.suggestions'));

        $response->assertOk();
        $response->assertJsonCount(0, 'suggestions');
    }

    public function test_catalog_page_renders_autocomplete_search_markup(): void
    {
        $response = $this->get(route('borrowings.catalog'));

        $response->assertOk();
        $response->assertSee('catalogSearch', false);
        $response->assertSee('Barang tidak ditemukan');
        $response->assertSee(route('borrowings.catalog.suggestions'), false);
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
