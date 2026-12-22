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
        Schema::disableForeignKeyConstraints();

        MaintenanceLog::query()->delete();
        BorrowingEvidence::query()->delete();
        Borrowing::query()->delete();
        Asset::query()->delete();
        Category::query()->delete();

        Schema::enableForeignKeyConstraints();

        // --- Kategori Sesuai Foto Perangkat ---
        $laptop = Category::create(['name' => 'Laptop', 'description' => 'Komputer Laptop']);
        $wireless = Category::create(['name' => 'Wireless', 'description' => 'Wireless Access Point']);
        $router = Category::create(['name' => 'Router', 'description' => 'Perangkat Router Jaringan']);
        $switch = Category::create(['name' => 'Switch', 'description' => 'Network Switch']);
        $kabelLan = Category::create(['name' => 'Kabel LAN', 'description' => 'Kabel LAN UTP']);
        $lanTester = Category::create(['name' => 'LAN Tester', 'description' => 'Alat Uji Kabel LAN']);
        $keyboard = Category::create(['name' => 'Keyboard', 'description' => 'Keyboard Komputer']);

        // --- Laptop ---
        $laptops = [
            ['code' => 'LAP-001', 'brand' => 'HP', 'name' => 'Laptop HP', 'spec' => null, 'stock' => 2, 'cond' => 'rusak_berat'],
            ['code' => 'LAP-002', 'brand' => 'Lenovo', 'name' => 'Lenovo G475', 'spec' => 'RAM 2 GB', 'stock' => 1, 'cond' => 'rusak_ringan'],
            ['code' => 'LAP-003', 'brand' => 'Lenovo', 'name' => 'Lenovo B40-80', 'spec' => 'RAM 4 GB', 'stock' => 2, 'cond' => 'rusak_berat'],
            ['code' => 'LAP-004', 'brand' => 'Lenovo', 'name' => 'Lenovo 81D0', 'spec' => 'RAM 4 GB', 'stock' => 2, 'cond' => 'rusak_ringan'],
            ['code' => 'LAP-005', 'brand' => 'ACER', 'name' => 'ACER ONE 14', 'spec' => 'RAM 2 GB', 'stock' => 2, 'cond' => 'rusak_ringan'],
            ['code' => 'LAP-006', 'brand' => 'TELSA', 'name' => 'TELSA N1996', 'spec' => null, 'stock' => 1, 'cond' => 'rusak_ringan'],
            ['code' => 'LAP-007', 'brand' => 'Lenovo', 'name' => 'Lenovo S215', 'spec' => 'RAM 2 GB', 'stock' => 1, 'cond' => 'rusak_berat'],
            ['code' => 'LAP-008', 'brand' => 'Lenovo', 'name' => 'Lenovo China', 'spec' => 'RAM 2 GB', 'stock' => 7, 'cond' => 'baik'],
            ['code' => 'LAP-009', 'brand' => 'Lenovo', 'name' => 'Lenovo China', 'spec' => 'RAM 2 GB', 'stock' => 2, 'cond' => 'rusak_ringan'],
            ['code' => 'LAP-010', 'brand' => 'Lenovo', 'name' => 'Lenovo 14IGL7', 'spec' => 'RAM 4 GB', 'stock' => 1, 'cond' => 'baik'],
            ['code' => 'LAP-011', 'brand' => 'Lenovo', 'name' => 'Lenovo GISA1EN', 'spec' => 'RAM 8 GB', 'stock' => 2, 'cond' => 'baik'],
            ['code' => 'LAP-012', 'brand' => 'Lenovo', 'name' => 'Lenovo 81WH', 'spec' => 'RAM 4 GB', 'stock' => 1, 'cond' => 'baik'],
            ['code' => 'LAP-013', 'brand' => 'Lenovo', 'name' => 'Lenovo B40-80', 'spec' => 'RAM 4 GB', 'stock' => 1, 'cond' => 'baik'],
            ['code' => 'LAP-014', 'brand' => 'Zyrex', 'name' => 'Zyrex Notebook', 'spec' => 'RAM 4 GB', 'stock' => 2, 'cond' => 'rusak_ringan'],
            ['code' => 'LAP-015', 'brand' => 'Zyrex', 'name' => 'Zyrex Notebook', 'spec' => 'RAM 4 GB', 'stock' => 2, 'cond' => 'rusak_ringan'],
        ];

        foreach ($laptops as $l) {
            Asset::create([
                'category_id' => $laptop->id,
                'asset_code' => $l['code'],
                'brand' => $l['brand'],
                'name' => $l['name'],
                'specification' => $l['spec'],
                'location' => 'RPS1',
                'total_stock' => $l['stock'],
                'available_stock' => $l['stock'],
                'condition' => $l['cond'],
            ]);
        }

        // --- Wireless ---
        Asset::create(['category_id' => $wireless->id, 'asset_code' => 'AP-006', 'brand' => 'TP-Link', 'name' => 'TL-WA801', 'location' => 'RPS1', 'total_stock' => 5, 'available_stock' => 5, 'condition' => 'baik']);
        Asset::create(['category_id' => $wireless->id, 'asset_code' => 'AP-007', 'brand' => 'TP-Link', 'name' => 'TL-WR820N', 'location' => 'RPS1', 'total_stock' => 8, 'available_stock' => 8, 'condition' => 'baik']);
        Asset::create(['category_id' => $wireless->id, 'asset_code' => 'AP-012', 'brand' => 'TP-Link', 'name' => 'TL-WR840N', 'location' => 'RPS1', 'total_stock' => 3, 'available_stock' => 3, 'condition' => 'baik']);
        Asset::create(['category_id' => $wireless->id, 'asset_code' => 'AP-013', 'brand' => 'Tenda', 'name' => 'N300', 'location' => 'RPS1', 'total_stock' => 5, 'available_stock' => 5, 'condition' => 'baik']);
        Asset::create(['category_id' => $wireless->id, 'asset_code' => 'AP-014', 'brand' => 'Mecusy', 'name' => 'MW302R', 'location' => 'RPS1', 'total_stock' => 5, 'available_stock' => 5, 'condition' => 'baik']);

        // --- Router ---
        Asset::create(['category_id' => $router->id, 'asset_code' => 'RT-008', 'brand' => 'Mikrotik', 'name' => '951-2n', 'location' => 'RPS1', 'total_stock' => 55, 'available_stock' => 55, 'condition' => 'baik']);
        Asset::create(['category_id' => $router->id, 'asset_code' => 'RT-009', 'brand' => 'Mikrotik', 'name' => 'HAP Lite', 'location' => 'RPS1', 'total_stock' => 15, 'available_stock' => 15, 'condition' => 'baik']);

        // --- Switch ---
        Asset::create(['category_id' => $switch->id, 'asset_code' => 'SW-010', 'brand' => 'D-link', 'name' => 'DGS-1100-05V2', 'location' => 'RPS1', 'total_stock' => 22, 'available_stock' => 22, 'condition' => 'baik']);

        // --- Kabel LAN ---
        Asset::create(['category_id' => $kabelLan->id, 'asset_code' => 'CBL-011', 'brand' => 'UTP Cat6', 'name' => 'Kabel LAN UTP', 'location' => 'RPS1', 'total_stock' => 98, 'available_stock' => 98, 'condition' => 'baik']);

        // --- LAN Tester ---
        Asset::create(['category_id' => $lanTester->id, 'asset_code' => 'TST-015', 'brand' => 'UGreen', 'name' => 'Network Cable Tester NW167', 'location' => 'RPS1', 'total_stock' => 2, 'available_stock' => 2, 'condition' => 'baik']);

        // --- Keyboard ---
        Asset::create(['category_id' => $keyboard->id, 'asset_code' => 'KBD-016', 'brand' => 'REXUS', 'name' => 'Keyboard Rexus', 'location' => 'RPS1', 'total_stock' => 7, 'available_stock' => 7, 'condition' => 'baik']);
    }
}
