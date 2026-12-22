<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Category;

class LandingController extends Controller
{
    public function index()
    {
        $stats = [
            'total_assets' => Asset::sum('total_stock'),
            'available_assets' => Asset::sum('available_stock'),
            'borrowed_assets' => Asset::sum('total_stock') - Asset::sum('available_stock'),
            'total_categories' => Category::count(),
        ];

        $categories = Category::withCount('assets')->with(['assets' => function ($q) {
            $q->orderByDesc('available_stock')->orderBy('name');
        }])->get();

        return view('landing', compact('categories', 'stats'));
    }
}
