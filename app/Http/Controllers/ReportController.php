<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Borrowing;
use App\Models\MaintenanceLog;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->endOfMonth()->toDateString());
        $status = $request->input('status');

        $query = Borrowing::with(['user', 'asset'])->whereBetween('borrow_date', [$startDate, $endDate]);

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $borrowings = $query->latest()->get();
        $assets = Asset::with('category')->get();
        $maintenanceLogs = MaintenanceLog::with('asset')->latest()->take(10)->get();

        return view('reports.index', compact('borrowings', 'assets', 'maintenanceLogs', 'startDate', 'endDate', 'status'));
    }

    public function print(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->endOfMonth()->toDateString());
        $status = $request->input('status');

        $query = Borrowing::with(['user', 'asset'])->whereBetween('borrow_date', [$startDate, $endDate]);

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $borrowings = $query->latest()->get();
        $assets = Asset::with('category')->get();

        return view('reports.print', compact('borrowings', 'assets', 'startDate', 'endDate'));
    }

    public function exportCsv(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->endOfMonth()->toDateString());

        $borrowings = Borrowing::with(['user', 'asset'])->whereBetween('borrow_date', [$startDate, $endDate])->get();

        $filename = 'laporan_telas_'.date('Y-m-d').'.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($borrowings) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Peminjam', 'No Identitas', 'Aset', 'Jumlah', 'Tgl Pinjam', 'Rencana Kembali', 'Tgl Kembali', 'Status', 'Tujuan']);

            foreach ($borrowings as $b) {
                fputcsv($file, [
                    $b->id,
                    $b->user->name ?? '-',
                    $b->user->identifier_number ?? '-',
                    $b->asset->name ?? '-',
                    $b->quantity,
                    $b->borrow_date,
                    $b->return_plan_date,
                    $b->actual_return_date ?? '-',
                    strtoupper($b->status),
                    $b->purpose,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
