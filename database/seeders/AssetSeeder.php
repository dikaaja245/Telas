<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\Borrowing;
use App\Models\BorrowingEvidence;
use App\Models\Category;
use App\Models\MaintenanceLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class AssetSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks to allow cleaning categories and assets
        Schema::disableForeignKeyConstraints();

        MaintenanceLog::query()->delete();
        BorrowingEvidence::query()->delete();
        Borrowing::query()->delete();
        Asset::query()->delete();
        Category::query()->delete();

        Schema::enableForeignKeyConstraints();

        // --- Kategori ---
        $laptop = Category::create(['name' => 'Laptop', 'description' => 'Komputer Laptop']);
        $wirelessAp = Category::create(['name' => 'Wireless AP', 'description' => 'Access Point Nirkabel']);
        $router = Category::create(['name' => 'Router', 'description' => 'Perangkat Router Jaringan']);
        $switch = Category::create(['name' => 'Switch', 'description' => 'Network Switch']);
        $kabelTester = Category::create(['name' => 'Kabel & Tester', 'description' => 'Kabel LAN dan Alat Uji']);
        $keyboard = Category::create(['name' => 'Keyboard', 'description' => 'Keyboard Komputer']);

        // --- Laptop ---
        Asset::create(['category_id' => $laptop->id, 'asset_code' => 'LAP-001', 'brand' => 'Lenovo', 'name' => 'Idea Slim 3', 'location' => 'RPS1', 'total_stock' => 21, 'available_stock' => 21, 'condition' => 'baik']);
        Asset::create(['category_id' => $laptop->id, 'asset_code' => 'LAP-002', 'brand' => 'ZYREX', 'name' => 'SKY232 mini', 'location' => 'RPS1', 'total_stock' => 4, 'available_stock' => 4, 'condition' => 'rusak_ringan']);
        Asset::create(['category_id' => $laptop->id, 'asset_code' => 'LAP-003', 'brand' => 'ACER', 'name' => 'Z1402-3563', 'location' => 'RPS1', 'total_stock' => 2, 'available_stock' => 2, 'condition' => 'rusak_berat']);
        Asset::create(['category_id' => $laptop->id, 'asset_code' => 'LAP-004', 'brand' => 'HP', 'name' => '14-b009AU', 'location' => 'RPS1', 'total_stock' => 2, 'available_stock' => 2, 'condition' => 'rusak_berat']);
        Asset::create(['category_id' => $laptop->id, 'asset_code' => 'LAP-005', 'brand' => 'TELSA', 'name' => 'Laptop', 'location' => 'RPS1', 'total_stock' => 1, 'available_stock' => 1, 'condition' => 'rusak_ringan']);

        // --- Wireless AP ---
        Asset::create(['category_id' => $wirelessAp->id, 'asset_code' => 'AP-006', 'brand' => 'TP-Link', 'name' => 'TL-WA801', 'location' => 'RPS1', 'total_stock' => 5, 'available_stock' => 5, 'condition' => 'baik']);
        Asset::create(['category_id' => $wirelessAp->id, 'asset_code' => 'AP-007', 'brand' => 'TP-Link', 'name' => 'TL-WR820N', 'location' => 'RPS1', 'total_stock' => 8, 'available_stock' => 8, 'condition' => 'baik']);
        Asset::create(['category_id' => $wirelessAp->id, 'asset_code' => 'AP-012', 'brand' => 'TP-Link', 'name' => 'TL-WR840N', 'location' => 'RPS1', 'total_stock' => 3, 'available_stock' => 3, 'condition' => 'baik']);
        Asset::create(['category_id' => $wirelessAp->id, 'asset_code' => 'AP-013', 'brand' => 'Tenda', 'name' => 'N300', 'location' => 'RPS1', 'total_stock' => 5, 'available_stock' => 5, 'condition' => 'baik']);
        Asset::create(['category_id' => $wirelessAp->id, 'asset_code' => 'AP-014', 'brand' => 'Mecusy', 'name' => 'MW302R', 'location' => 'RPS1', 'total_stock' => 5, 'available_stock' => 5, 'condition' => 'baik']);

        // --- Router ---
        Asset::create(['category_id' => $router->id, 'asset_code' => 'RT-008', 'brand' => 'Mikrotik', 'name' => '951-2n', 'location' => 'RPS1', 'total_stock' => 55, 'available_stock' => 55, 'condition' => 'baik']);
        Asset::create(['category_id' => $router->id, 'asset_code' => 'RT-009', 'brand' => 'Mikrotik', 'name' => 'HAP Lite', 'location' => 'RPS1', 'total_stock' => 15, 'available_stock' => 15, 'condition' => 'baik']);

        // --- Switch ---
        Asset::create(['category_id' => $switch->id, 'asset_code' => 'SW-010', 'brand' => 'D-link', 'name' => 'DGS-1100-05V2', 'location' => 'RPS1', 'total_stock' => 22, 'available_stock' => 22, 'condition' => 'baik']);

        // --- Kabel & Tester ---
        Asset::create(['category_id' => $kabelTester->id, 'asset_code' => 'CBL-011', 'brand' => 'UTP Cat6', 'name' => 'Kabel LAN', 'location' => 'RPS1', 'total_stock' => 98, 'available_stock' => 98, 'condition' => 'baik']);
        Asset::create(['category_id' => $kabelTester->id, 'asset_code' => 'TST-015', 'brand' => 'UGreen', 'name' => 'Network Cable Tester NW167', 'location' => 'RPS1', 'total_stock' => 2, 'available_stock' => 2, 'condition' => 'baik']);

        // --- Keyboard ---
        Asset::create(['category_id' => $keyboard->id, 'asset_code' => 'KBD-016', 'brand' => 'REXUS', 'name' => 'Keyboard', 'location' => 'RPS1', 'total_stock' => 7, 'available_stock' => 7, 'condition' => 'baik']);
    }
}
