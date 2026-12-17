<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\MaintenanceLog;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Otomatis update status overdue untuk transaksi yang melewati tenggat
        Borrowing::whereIn('status', ['approved', 'borrowed'])
            ->where('return_plan_date', '<', now()->toDateString())
            ->update(['status' => 'overdue']);

        if ($user->role === 'admin' || $user->role === 'kajur') {
            $totalAssets = Asset::count();
            $totalStock = Asset::sum('total_stock');
            $availableStock = Asset::sum('available_stock');
            $activeBorrowings = Borrowing::whereIn('status', ['approved', 'borrowed'])->count();
            $overdueBorrowings = Borrowing::where('status', 'overdue')->count();
            $inMaintenance = MaintenanceLog::where('status', 'in_progress')->count();

            $recentBorrowings = Borrowing::with(['user', 'asset'])->latest()->take(5)->get();
            $categoryStats = Category::withCount('assets')->get();

            // Data untuk grafik analisis
            $statusCounts = Borrowing::selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');

            $topAssets = Borrowing::selectRaw('asset_id, count(*) as total')
                ->whereNotNull('asset_id')
                ->groupBy('asset_id')
                ->orderByDesc('total')
                ->get()
                ->map(function ($row) {
                    $asset = Asset::find($row->asset_id);

                    return [
                        'label' => $asset?->display_name ?? 'Aset Terhapus',
                        'count' => $row->total,
                    ];
                })
                ->take(5);

            return view('dashboard', compact(
                'totalAssets',
                'totalStock',
                'availableStock',
                'activeBorrowings',
                'overdueBorrowings',
                'inMaintenance',
                'recentBorrowings',
                'categoryStats',
                'statusCounts',
                'topAssets'
            ));
        } else {
            $myBorrowingsCount = Borrowing::where('user_id', $user->id)->count();
            $myActiveBorrowings = Borrowing::where('user_id', $user->id)->whereIn('status', ['approved', 'borrowed'])->count();
            $myOverdueBorrowings = Borrowing::where('user_id', $user->id)->where('status', 'overdue')->count();
            $recentBorrowings = Borrowing::with(['user', 'asset'])->where('user_id', $user->id)->latest()->take(5)->get();

            $statusCounts = Borrowing::where('user_id', $user->id)
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status');

            $topAssets = Borrowing::where('user_id', $user->id)
                ->selectRaw('asset_id, count(*) as total')
                ->whereNotNull('asset_id')
                ->groupBy('asset_id')
                ->orderByDesc('total')
                ->get()
                ->map(function ($row) {
                    $asset = Asset::find($row->asset_id);

                    return [
                        'label' => $asset?->display_name ?? 'Aset Terhapus',
                        'count' => $row->total,
                    ];
                })
                ->take(5);

            return view('dashboard', compact(
                'myBorrowingsCount',
                'myActiveBorrowings',
                'myOverdueBorrowings',
                'recentBorrowings',
                'statusCounts',
                'topAssets'
            ));
        }
    }
}
