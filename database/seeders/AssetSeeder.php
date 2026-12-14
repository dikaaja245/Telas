<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\Category;
use Illuminate\Database\Seeder;

class AssetSeeder extends Seeder
{
    public function run(): void
    {
        Asset::query()->delete();
        Category::query()->delete();

        // --- Kategori Baru ---
        $laptop = Category::create(['name' => 'Laptop', 'description' => 'Komputer Laptop']);
        $router = Category::create(['name' => 'Router & Access Point', 'description' => 'Perangkat Jaringan']);
        $cable = Category::create(['name' => 'Kabel & Tester', 'description' => 'Kabel LAN dan Tools Jaringan']);
        $peripheral = Category::create(['name' => 'Peripheral', 'description' => 'Perangkat Keras Tambahan']);

        // --- Laptop ---
        Asset::create(['category_id' => $laptop->id, 'asset_code' => 'LAP-LV-01', 'name' => 'Laptop Lenovo', 'location' => 'Lab Komputer', 'total_stock' => 21, 'available_stock' => 21, 'condition' => 'baik']);
        Asset::create(['category_id' => $laptop->id, 'asset_code' => 'LAP-ZYX-01', 'name' => 'Laptop Zyrex', 'location' => 'Lab Komputer', 'total_stock' => 4, 'available_stock' => 4, 'condition' => 'baik']);
        Asset::create(['category_id' => $laptop->id, 'asset_code' => 'LAP-ACR-01', 'name' => 'Laptop Acer', 'location' => 'Lab Komputer', 'total_stock' => 2, 'available_stock' => 2, 'condition' => 'baik']);
        Asset::create(['category_id' => $laptop->id, 'asset_code' => 'LAP-HP-01', 'name' => 'Laptop HP', 'location' => 'Lab Komputer', 'total_stock' => 2, 'available_stock' => 2, 'condition' => 'baik']);
        Asset::create(['category_id' => $laptop->id, 'asset_code' => 'LAP-TS-01', 'name' => 'Laptop Tesla', 'location' => 'Lab Komputer', 'total_stock' => 1, 'available_stock' => 1, 'condition' => 'baik']);

        // --- Router & Access Point ---
        Asset::create(['category_id' => $router->id, 'asset_code' => 'AP-TP-WA801', 'name' => 'TP-Link TL-WA801', 'location' => 'Lab Komputer', 'total_stock' => 5, 'available_stock' => 5, 'condition' => 'baik']);
        Asset::create(['category_id' => $router->id, 'asset_code' => 'RT-TP-WR820N', 'name' => 'TP-Link TL-WR820N', 'location' => 'Lab Komputer', 'total_stock' => 8, 'available_stock' => 8, 'condition' => 'baik']);
        Asset::create(['category_id' => $router->id, 'asset_code' => 'RT-MIK-01', 'name' => 'Router MikroTik', 'location' => 'Lab Komputer', 'total_stock' => 55, 'available_stock' => 55, 'condition' => 'baik']);
        Asset::create(['category_id' => $router->id, 'asset_code' => 'RT-MIK-02', 'name' => 'Mikrotik', 'location' => 'Lab Komputer', 'total_stock' => 15, 'available_stock' => 15, 'condition' => 'baik']);
        Asset::create(['category_id' => $router->id, 'asset_code' => 'AP-DLK-01', 'name' => 'D-Link', 'location' => 'Lab Komputer', 'total_stock' => 22, 'available_stock' => 22, 'condition' => 'baik']);
        Asset::create(['category_id' => $router->id, 'asset_code' => 'RT-TP-WR840N', 'name' => 'TP-Link TL-WR840N', 'location' => 'Lab Komputer', 'total_stock' => 3, 'available_stock' => 3, 'condition' => 'baik']);
        Asset::create(['category_id' => $router->id, 'asset_code' => 'AP-TND-N301', 'name' => 'Tenda N301', 'location' => 'Lab Komputer', 'total_stock' => 5, 'available_stock' => 5, 'condition' => 'baik']);
        Asset::create(['category_id' => $router->id, 'asset_code' => 'AP-MRS-MW302R', 'name' => 'Mercusys MW302R', 'location' => 'Lab Komputer', 'total_stock' => 5, 'available_stock' => 5, 'condition' => 'baik']);

        // --- Kabel & Tester ---
        Asset::create(['category_id' => $cable->id, 'asset_code' => 'CBL-LAN-01', 'name' => 'Kabel LAN', 'location' => 'Lab Komputer', 'total_stock' => 98, 'available_stock' => 98, 'condition' => 'baik']);
        Asset::create(['category_id' => $cable->id, 'asset_code' => 'TST-NCT-01', 'name' => 'Network Cable Tester', 'location' => 'Lab Komputer', 'total_stock' => 2, 'available_stock' => 2, 'condition' => 'baik']);

        // --- Peripheral ---
        Asset::create(['category_id' => $peripheral->id, 'asset_code' => 'KBD-RX-01', 'name' => 'Keyboard Rexus', 'location' => 'Lab Komputer', 'total_stock' => 7, 'available_stock' => 7, 'condition' => 'baik']);
    }
}
