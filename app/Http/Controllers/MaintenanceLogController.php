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
}
