<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBorrowingRequest;
use App\Models\Asset;
use App\Models\Borrowing;
use App\Models\BorrowingEvidence;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function catalog(Request $request)
    {
        $query = Asset::with('category')->where('available_stock', '>', 0);

        if ($request->has('search')) {
            $query->where('name', 'like', '%'.$request->search.'%')
                ->orWhere('asset_code', 'like', '%'.$request->search.'%');
        }

        if ($request->has('category_id') && $request->category_id != '') {
            $query->where('category_id', $request->category_id);
        }

        $assets = $query->paginate(9);
        $categories = Category::all();

        return view('borrowings.catalog', compact('assets', 'categories'));
    }

    public function index()
    {
        $user = auth()->user();
        if ($user->role === 'admin' || $user->role === 'kajur') {
            $borrowings = Borrowing::with(['user', 'asset', 'evidences'])->latest()->paginate(10);
        } else {
            $borrowings = Borrowing::with(['asset', 'evidences'])->where('user_id', $user->id)->latest()->paginate(10);
        }

        return view('borrowings.index', compact('borrowings'));
    }

    public function store(StoreBorrowingRequest $request)
    {
        $asset = Asset::findOrFail($request->asset_id);

        if ($request->quantity > $asset->available_stock) {
            return back()->withErrors(['quantity' => 'Jumlah melebihi stok tersedia.']);
        }

        DB::transaction(function () use ($request, $asset) {
            Borrowing::create([
                'user_id' => auth()->id(),
                'asset_id' => $asset->id,
                'quantity' => $request->quantity,
                'borrow_date' => $request->borrow_date,
                'return_plan_date' => $request->return_plan_date,
                'purpose' => $request->purpose,
                'status' => 'pending',
            ]);
        });

        return redirect()->route('borrowings.index')->with('success', 'Pengajuan peminjaman berhasil dikirim. Menunggu persetujuan Admin.');
    }

    public function updateStatus(Request $request, Borrowing $borrowing)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected,borrowed,returned,overdue',
            'admin_note' => 'nullable|string|max:255',
            'photo' => 'nullable|image|max:2048',
            'evidence_type' => 'nullable|in:handover,return',
            'condition_note' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $borrowing) {
            // 1. Jika disetujui (Approved)
            if ($request->status === 'approved' && $borrowing->status === 'pending') {
                if ($borrowing->quantity > $borrowing->asset->available_stock) {
                    throw new \Exception('Stok tidak mencukupi untuk disetujui.');
                }
                $borrowing->asset->decrement('available_stock', $borrowing->quantity);
            }
            // 2. Jika barang diambil / diserahkan (Borrowed) - Mengurangi stok jika belum
            elseif ($request->status === 'borrowed' && $borrowing->status === 'approved') {
                // Stok sudah dikurangi saat approved
            }
            // 3. Jika barang dikembalikan (Returned) - Menambah stok kembali
            elseif ($request->status === 'returned' && in_array($borrowing->status, ['approved', 'borrowed', 'overdue'])) {
                $borrowing->asset->increment('available_stock', $borrowing->quantity);
                $borrowing->actual_return_date = now();
            }

            // Simpan foto bukti jika diunggah
            if ($request->hasFile('photo')) {
                $path = $request->file('photo')->store('evidences', 'public');
                BorrowingEvidence::create([
                    'borrowing_id' => $borrowing->id,
                    'type' => $request->evidence_type ?? 'handover',
                    'photo_path' => $path,
                    'condition_note' => $request->condition_note,
                ]);
            }

            $borrowing->update([
                'status' => $request->status,
                'admin_note' => $request->admin_note,
            ]);
        });

        return back()->with('success', 'Status peminjaman dan bukti berhasil diperbarui.');
    }
}
