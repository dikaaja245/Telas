<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class RPS1AssetSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Asset::truncate();
        Schema::enableForeignKeyConstraints();

        $categoriesData = [
            'Laptop' => 'Laptop',
            'Wireless AP' => 'Wireless AP',
            'Router' => 'Router',
            'Switch' => 'Switch',
            'Kabel LAN' => 'Kabel LAN',
            'Network Cable Tester' => 'Network Cable Tester',
            'Keyboard' => 'Keyboard',
        ];

        $categoryModels = [];
        foreach ($categoriesData as $catName) {
            $categoryModels[$catName] = Category::firstOrCreate(['name' => $catName]);
        }

        $items = [
            ['Laptop', 'Lenovo Idea Slim 3', 21, 'baik', 'AST-001'],
            ['Laptop', 'ZYREX SKY232 mini', 4, 'rusak_ringan', 'AST-002'],
            ['Laptop', 'ACER Z1402-3563', 2, 'rusak_berat', 'AST-003'],
            ['Laptop', 'HP 14-b009AU', 2, 'rusak_berat', 'AST-004'],
            ['Laptop', 'TELSA', 1, 'rusak_ringan', 'AST-005'],
            ['Wireless AP', 'TP-Link TL-WA801', 5, 'baik', 'AST-006'],
            ['Wireless AP', 'TP-Link TL-WR820N', 8, 'baik', 'AST-007'],
            ['Router', 'Mikrotik 951-2n', 55, 'baik', 'AST-008'],
            ['Router', 'Mikrotik HAP Lite', 15, 'baik', 'AST-009'],
            ['Switch', 'D-link DGS-1100-05V2', 22, 'baik', 'AST-010'],
            ['Kabel LAN', 'Kabel LAN', 98, 'baik', 'AST-011'],
            ['Wireless AP', 'TP-Link TL-WR840N', 3, 'baik', 'AST-012'],
            ['Wireless AP', 'Tenda N300', 5, 'baik', 'AST-013'],
            ['Wireless AP', 'Mecusy MW302R', 5, 'baik', 'AST-014'],
            ['Network Cable Tester', 'UGreen NW167', 2, 'baik', 'AST-015'],
            ['Keyboard', 'REXUS', 7, 'baik', 'AST-016'],
        ];

        foreach ($items as $item) {
            [$catName, $name, $qty, $cond, $code] = $item;
            $catId = $categoryModels[$catName]->id ?? Category::first()->id;

            Asset::create([
                'category_id' => $catId,
                'asset_code' => $code,
                'name' => $name,
                'location' => 'RPS1',
                'total_stock' => $qty,
                'available_stock' => $cond === 'baik' ? $qty : 0,
                'condition' => $cond,
            ]);
        }
    }
}
