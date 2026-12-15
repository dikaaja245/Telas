<?php

use App\Models\Asset;
use App\Models\Category;
use Illuminate\Contracts\Console\Kernel;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

// Delete all assets first to avoid FK issues
Asset::query()->delete();
Category::query()->delete();

$categories = [
    ['name' => 'Laptop', 'description' => 'Perangkat komputer jinjing'],
    ['name' => 'Router & Access Point', 'description' => 'Perangkat jaringan'],
    ['name' => 'Kabel & Tester', 'description' => 'Kabel LAN dan alat uji'],
    ['name' => 'Peripheral', 'description' => 'Periferal tambahan'],
];

foreach ($categories as $catData) {
    Category::create($catData);
}

echo "Categories seeded successfully!\n";
