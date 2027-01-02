<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\MaintenanceLog;
use Illuminate\Http\Request;

class MaintenanceLogController extends Controller
{
    public function index()
    {
        $logs = MaintenanceLog::with(['asset', 'borrowing'])->latest()->paginate(10);

        return view('admin.maintenance.index', compact('logs'));
    }

    public function create()
    {
        $assets = Asset::all();

        return view('admin.maintenance.create', compact('assets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'issue_description' => 'required|string',
            'condition' => 'required|in:rusak_ringan,rusak_berat',
        ]);

        $asset = Asset::findOrFail($request->asset_id);

        MaintenanceLog::create([
            'asset_id' => $asset->id,
            'issue_description' => $request->issue_description,
            'status' => 'in_progress',
        ]);

        $asset->update(['condition' => $request->condition]);

        return redirect()->route('admin.maintenance.index')->with('success', 'Log pemeliharaan berhasil dicatat.');
    }

    public function resolve(Request $request, MaintenanceLog $log)
    {
        $request->validate([
            'repair_action' => 'required|string',
        ]);

        $log->update([
            'repair_action' => $request->repair_action,
            'status' => 'resolved',
            'resolved_at' => now(),
        ]);

        $log->asset?->update(['condition' => 'baik']);

        return back()->with('success', 'Pemeliharaan selesai. Kondisi aset kembali Baik.');
    }

    public function exportCsv()
    {
        $logs = MaintenanceLog::with(['asset', 'borrowing'])->latest()->get();

        $filename = 'log_pemeliharaan_telas_'.date('Y-m-d').'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($logs) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, ['No', 'Kode Aset', 'Nama Aset', 'Deskripsi Kerusakan', 'Tindakan Perbaikan', 'Status', 'Tanggal Lapor', 'Tanggal Selesai']);

            foreach ($logs as $index => $log) {
                fputcsv($file, [
                    $index + 1,
                    $log->asset->asset_code ?? '-',
                    $log->asset?->display_name ?? 'Aset tidak ditemukan',
                    $log->issue_description,
                    $log->repair_action ?? '-',
                    strtoupper($log->status),
                    $log->created_at?->format('Y-m-d') ?? '-',
                    $log->resolved_at?->format('Y-m-d') ?? '-',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function print()
    {
        $logs = MaintenanceLog::with(['asset', 'borrowing'])->latest()->get();

        return view('admin.maintenance.print', compact('logs'));
    }
}
