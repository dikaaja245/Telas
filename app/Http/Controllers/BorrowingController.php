<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBorrowingRequest;
use App\Models\Asset;
use App\Models\Borrowing;
use App\Models\BorrowingEvidence;
use App\Models\Category;
use App\Models\User;
use App\Notifications\BorrowingNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function catalog(Request $request)
    {
        $categories = Category::with(['assets' => function ($q) use ($request) {
            $q->orderByDesc('available_stock')->orderBy('name');

            if ($request->filled('search')) {
                $q->where(function ($query) use ($request) {
                    $query->where('name', 'like', '%'.$request->search.'%')
                        ->orWhere('asset_code', 'like', '%'.$request->search.'%');
                });
            }
        }])->get();

        return view('borrowings.catalog', compact('categories'));
    }

    public function index()
    {
        $user = auth()->user();
        $isManager = in_array($user->role, ['admin', 'kajur']);

        $baseQuery = Borrowing::query();
        if (! $isManager) {
            $baseQuery->where('user_id', $user->id);
        }

        $stats = [
            'total' => (clone $baseQuery)->count(),
            'pending' => (clone $baseQuery)->where('status', 'pending')->count(),
            'active' => (clone $baseQuery)->whereIn('status', ['approved', 'borrowed', 'overdue'])->count(),
            'returned' => (clone $baseQuery)->where('status', 'returned')->count(),
        ];

        $borrowings = (clone $baseQuery)
            ->with(['user', 'asset', 'evidences'])
            ->latest()
            ->paginate(10);

        return view('borrowings.index', compact('borrowings', 'stats'));
    }

    public function store(StoreBorrowingRequest $request)
    {
        $user = auth()->user();
        if ($user && $user->role === 'admin') {
            return back()->withErrors(['error' => 'Admin tidak dapat mengajukan peminjaman aset.']);
        }

        $asset = Asset::findOrFail($request->asset_id);

        if ($request->quantity > $asset->available_stock) {
            return back()->withErrors(['quantity' => 'Jumlah melebihi stok tersedia.']);
        }

        DB::transaction(function () use ($request, $asset) {
            $borrowing = Borrowing::create([
                'user_id' => auth()->id(),
                'asset_id' => $asset->id,
                'quantity' => $request->quantity,
                'borrow_date' => $request->borrow_date,
                'return_plan_date' => $request->return_plan_date,
                'purpose' => $request->purpose,
                'status' => 'pending',
            ]);

            if ($request->hasFile('handover_photo')) {
                $path = $request->file('handover_photo')->store('evidences', 'public');
                BorrowingEvidence::create([
                    'borrowing_id' => $borrowing->id,
                    'type' => 'handover',
                    'photo_path' => $path,
                    'condition_note' => 'Bukti foto kondisi awal saat pengajuan',
                ]);
            }

            // Kirim notifikasi database ke semua admin & kajur
            User::where('role', 'in', ['admin', 'kajur'])->get()->each(
                fn (User $admin) => $admin->notify(
                    new BorrowingNotification(
                        "Pengajuan baru untuk aset: {$asset->display_name}",
                        (string) $borrowing->id
                    )
                )
            );
        });

        return redirect()->route('borrowings.index')->with('success', 'Pengajuan peminjaman berhasil dikirim. Menunggu persetujuan Admin.');
    }

    public function submitReturn(Request $request, Borrowing $borrowing)
    {
        $user = auth()->user();
        if ($user->role === 'admin' || $user->role === 'kajur') {
            return back()->withErrors(['error' => 'Anda tidak dapat melakukan pengembalian aset.']);
        }
        if ($user->id !== $borrowing->user_id) {
            abort(403, 'Anda tidak berwenang untuk pengembalian aset ini.');
        }
        if (! in_array($borrowing->status, ['approved', 'borrowed', 'overdue'])) {
            return back()->withErrors(['error' => 'Aset belum bisa dikembalikan saat ini.']);
        }

        $request->validate([
            'return_photo' => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'condition_note' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($request, $borrowing) {
            $path = $request->file('return_photo')->store('evidences', 'public');
            BorrowingEvidence::create([
                'borrowing_id' => $borrowing->id,
                'type' => 'return',
                'photo_path' => $path,
                'condition_note' => $request->condition_note,
            ]);

            $borrowing->asset->increment('available_stock', $borrowing->quantity);
            $borrowing->update([
                'status' => 'returned',
                'actual_return_date' => now(),
            ]);
        });

        return back()->with('success', 'Bukti foto pengembalian berhasil dikirim. Menunggu verifikasi admin.');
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

            // Kirim notifikasi ke peminjam mengenai status baru
            $statusLabel = match ($request->status) {
                'approved' => 'Disetujui',
                'borrowed' => 'Sedang Dipinjam',
                'returned' => 'Dikembalikan',
                'rejected' => 'Ditolak',
                'overdue' => 'Terlambat',
            };
            $borrowing->user->notify(
                new BorrowingNotification(
                    "Peminjaman aset {$borrowing->asset->display_name} Anda: {$statusLabel}",
                    (string) $borrowing->id
                )
            );
        });

        return back()->with('success', 'Status peminjaman dan bukti berhasil diperbarui.');
    }
}
