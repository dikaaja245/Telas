<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\MaintenanceLog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Otomatis update status overdue untuk transaksi yang melewati tenggat
        Borrowing::whereIn('status', ['approved', 'borrowed'])
            ->where('return_plan_date', '<', now()->toDateString())
            ->update(['status' => 'overdue']);

        if ($user->role === 'admin' || $user->role === 'kajur') {
            $period = (string) $request->query('period', 'all');
            if (! in_array($period, ['all', 'today', 'week', 'month'], true)) {
                $period = 'all';
            }

            $periodStart = match ($period) {
                'today' => now()->startOfDay()->toDateString(),
                'week' => now()->startOfWeek()->toDateString(),
                'month' => now()->startOfMonth()->toDateString(),
                default => null,
            };

            $totalAssets = Asset::count();
            $totalStock = Asset::sum('total_stock');
            $availableStock = Asset::sum('available_stock');
            $activeBorrowings = Borrowing::whereIn('status', ['approved', 'borrowed'])
                ->when($periodStart !== null, fn ($query) => $query->where('borrow_date', '>=', $periodStart))
                ->count();
            $overdueBorrowings = Borrowing::where('status', 'overdue')
                ->when($periodStart !== null, fn ($query) => $query->where('borrow_date', '>=', $periodStart))
                ->count();
            $inMaintenance = MaintenanceLog::where('status', 'in_progress')->count();

            $recentBorrowings = Borrowing::with(['user', 'asset'])
                ->when($periodStart !== null, fn ($query) => $query->where('borrow_date', '>=', $periodStart))
                ->latest()
                ->take(5)
                ->get();
            $categoryStats = Category::withCount('assets')->get();

            // Data untuk grafik analisis
            $statusCounts = Borrowing::selectRaw('status, count(*) as total')
                ->when($periodStart !== null, fn ($query) => $query->where('borrow_date', '>=', $periodStart))
                ->groupBy('status')
                ->pluck('total', 'status');

            $topAssets = Borrowing::selectRaw('asset_id, count(*) as total')
                ->when($periodStart !== null, fn ($query) => $query->where('borrow_date', '>=', $periodStart))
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

            $pendingBorrowingsCount = Borrowing::where('status', 'pending')->count();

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
                'topAssets',
                'period',
                'periodStart',
                'pendingBorrowingsCount'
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
