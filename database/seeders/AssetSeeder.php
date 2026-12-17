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

        $laptop = Category::create(['name' => 'Laptop', 'description' => 'Komputer Laptop']);

        // Data sesuai tabel
        $data = [
            ['code' => 'LAP-001', 'brand' => 'HP', 'name' => 'Laptop HP', 'spec' => '-', 'stock' => 2, 'cond' => 'rusak_berat'],
            ['code' => 'LAP-002', 'brand' => 'Lenovo', 'name' => 'Lenovo G475', 'spec' => 'RAM 2 GB', 'stock' => 1, 'cond' => 'rusak_ringan'],
            ['code' => 'LAP-003', 'brand' => 'Lenovo', 'name' => 'lenovo B40-80', 'spec' => 'RAM 4 GB', 'stock' => 2, 'cond' => 'rusak_berat'], // KB / Rusak berat
            ['code' => 'LAP-004', 'brand' => 'Lenovo', 'name' => 'Lenovo 81D0', 'spec' => 'RAM 4 GB', 'stock' => 2, 'cond' => 'rusak_ringan'],
            ['code' => 'LAP-005', 'brand' => 'ACER', 'name' => 'ACER ONE 14', 'spec' => 'RAM 2 GB', 'stock' => 2, 'cond' => 'rusak_ringan'],
            ['code' => 'LAP-006', 'brand' => 'TELSA', 'name' => 'TELSA N1996', 'spec' => '-', 'stock' => 1, 'cond' => 'rusak_ringan'],
            ['code' => 'LAP-007', 'brand' => 'Lenovo', 'name' => 'Lenovo S215', 'spec' => 'RAM 2 GB', 'stock' => 1, 'cond' => 'rusak_berat'], // RB
            ['code' => 'LAP-008', 'brand' => 'Lenovo', 'name' => 'Lenovo china', 'spec' => 'RAM 2GB', 'stock' => 7, 'cond' => 'baik'],
            ['code' => 'LAP-009', 'brand' => 'Lenovo', 'name' => 'Lenovo china', 'spec' => 'RAM 2GB', 'stock' => 2, 'cond' => 'rusak_ringan'], // R
            ['code' => 'LAP-010', 'brand' => 'Lenovo', 'name' => 'Lenovo 14IGL7', 'spec' => 'RAM 4 GB', 'stock' => 1, 'cond' => 'baik'],
            ['code' => 'LAP-011', 'brand' => 'Lenovo', 'name' => 'Lenovo GISAIEN', 'spec' => 'RAM 8 GB', 'stock' => 2, 'cond' => 'baik'],
            ['code' => 'LAP-012', 'brand' => 'Lenovo', 'name' => 'Lenovo 81WH', 'spec' => 'RAM 4 GB', 'stock' => 1, 'cond' => 'baik'],
            ['code' => 'LAP-013', 'brand' => 'Lenovo', 'name' => 'lenovo B40-80', 'spec' => 'RAM 4 GB', 'stock' => 1, 'cond' => 'baik'],
            ['code' => 'LAP-014', 'brand' => 'Zyrex', 'name' => 'Zyrex Notebook', 'spec' => 'RAM 4 GB', 'stock' => 2, 'cond' => 'rusak_ringan'],
            ['code' => 'LAP-015', 'brand' => 'Zyrex', 'name' => 'Zyrex Notebook', 'spec' => 'RAM 4 GB', 'stock' => 2, 'cond' => 'rusak_ringan'],
        ];

        foreach ($data as $item) {
            Asset::create([
                'category_id' => $laptop->id,
                'asset_code' => $item['code'],
                'brand' => $item['brand'],
                'name' => $item['name'],
                'specification' => $item['spec'] === '-' ? null : $item['spec'],
                'location' => 'RPS1',
                'total_stock' => $item['stock'],
                'available_stock' => $item['stock'],
                'condition' => $item['cond'],
            ]);
        }
    }
}
