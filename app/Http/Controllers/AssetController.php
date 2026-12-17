<?php

namespace App\Http\Controllers;

use App\Excel\AssetsExport;
use App\Excel\AssetsImport;
use App\Http\Requests\StoreAssetRequest;
use App\Models\Asset;
use App\Models\Borrowing;
use App\Models\BorrowingEvidence;
use App\Models\Category;
use App\Models\MaintenanceLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class AssetController extends Controller
{
    private const DEFAULT_LOCATION = 'RPS1';

    private const ACTIVE_BORROWING_STATUSES = ['pending', 'approved', 'borrowed', 'overdue'];

    public function index()
    {
        $categories = Category::with(['assets' => function ($query) {
            $query->withCount([
                'borrowings',
                'maintenanceLogs',
                'borrowings as active_borrowings_count' => fn ($query) => $query->whereIn('status', self::ACTIVE_BORROWING_STATUSES),
            ]);
        }])->get();
        $totalAssets = Asset::count();
        $conditionBaikCount = Asset::where('condition', 'baik')->count();
        $perluPerhatianCount = Asset::whereIn('condition', ['rusak_ringan', 'rusak_berat'])->count();
        $totalUnitCount = Asset::sum('total_stock');
        $nextAssetCode = $this->generateAssetCode();
        $defaultLocation = self::DEFAULT_LOCATION;

        return view('admin.assets.index', compact('categories', 'totalAssets', 'conditionBaikCount', 'perluPerhatianCount', 'totalUnitCount', 'nextAssetCode', 'defaultLocation'));
    }

    public function create()
    {
        $categories = Category::all();
        $nextAssetCode = $this->generateAssetCode();
        $defaultLocation = self::DEFAULT_LOCATION;

        return view('admin.assets.create', compact('categories', 'nextAssetCode', 'defaultLocation'));
    }

    public function store(StoreAssetRequest $request)
    {
        $data = $request->validated();
        $data['asset_code'] = $this->generateAssetCode();
        $data['location'] = self::DEFAULT_LOCATION;
        $data['category_id'] = $this->resolveCategoryId($data['category_name']);
        $data['available_stock'] = $data['total_stock'];
        unset($data['category_name']);

        $asset = Asset::create($data);

        return redirect()->route('admin.assets.index')
            ->with('success', 'Aset berhasil ditambahkan dengan kode '.$data['asset_code'].'.')
            ->with('new_asset_id', $asset->id);
    }

    public function edit(Asset $asset)
    {
        $categories = Category::all();

        return view('admin.assets.edit', compact('asset', 'categories'));
    }

    public function update(Request $request, Asset $asset)
    {
        $request->merge([
            'category_name' => trim((string) $request->input('category_name')),
            'brand' => trim((string) $request->input('brand')) ?: null,
        ]);

        $request->merge([
            'specification' => trim((string) $request->input('specification')) ?: null,
        ]);

        $validated = $request->validate([
            'category_name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'specification' => 'nullable|string|max:255',
            'asset_code' => 'required|string|unique:assets,asset_code,'.$asset->id,
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'total_stock' => 'required|integer|min:1',
            'available_stock' => 'required|integer|min:0|lte:total_stock',
            'condition' => 'required|in:baik,rusak_ringan,rusak_berat',
        ]);

        $validated['category_id'] = $this->resolveCategoryId($validated['category_name']);
        unset($validated['category_name']);

        $asset->update($validated);

        return redirect()->route('admin.assets.index')->with('success', 'Data aset & stok berhasil diperbarui.');
    }

    /**
     * Buat kode aset berikutnya berdasarkan nomor terbesar yang sudah ada,
     * misalnya AST-016 menjadi AST-017.
     */
    private function generateAssetCode(): string
    {
        $highestNumber = 0;
        $prefix = 'AST-';
        $width = 3;

        foreach (Asset::query()->pluck('asset_code') as $code) {
            if (preg_match('/^(.*?)(\d+)$/', $code, $matches)) {
                $number = (int) $matches[2];

                if ($number >= $highestNumber) {
                    $highestNumber = $number;
                    $prefix = $matches[1];
                    $width = max(3, strlen($matches[2]));
                }
            }
        }

        return $prefix.str_pad((string) ($highestNumber + 1), $width, '0', STR_PAD_LEFT);
    }

    /**
     * Cari kategori berdasarkan nama (tanpa membedakan huruf besar/kecil),
     * atau buat kategori baru jika belum ada.
     */
    private function resolveCategoryId(string $name): int
    {
        $name = trim($name);

        $category = Category::whereRaw('LOWER(name) = ?', [mb_strtolower($name)])->first();

        return ($category ?? Category::create(['name' => $name]))->id;
    }

    public function addStock(Request $request, Asset $asset)
    {
        $validated = $request->validate([
            'amount' => 'sometimes|integer|min:1',
        ]);

        $amount = $validated['amount'] ?? 1;

        $asset->increment('total_stock', $amount);
        $asset->increment('available_stock', $amount);

        return back()->with('success', 'Berhasil menambahkan '.$amount.' unit stok untuk '.$asset->name.'.');
    }

    public function destroy(Asset $asset)
    {
        $activeBorrowings = $asset->borrowings()
            ->whereIn('status', self::ACTIVE_BORROWING_STATUSES)
            ->count();

        if ($activeBorrowings > 0) {
            return redirect()->route('admin.assets.index')
                ->with('error', 'Aset '.$asset->name.' tidak bisa dihapus karena masih memiliki '.$activeBorrowings.' peminjaman aktif. Selesaikan atau tolak peminjaman tersebut terlebih dahulu.');
        }

        $assetName = $asset->name;
        $assetCode = $asset->asset_code;

        DB::transaction(function () use ($asset) {
            $borrowingIds = $asset->borrowings()->pluck('id');

            MaintenanceLog::where('asset_id', $asset->id)
                ->orWhereIn('borrowing_id', $borrowingIds)
                ->delete();

            BorrowingEvidence::whereIn('borrowing_id', $borrowingIds)->delete();
            Borrowing::whereIn('id', $borrowingIds)->delete();

            $asset->delete();
        });

        return redirect()->route('admin.assets.index')
            ->with('success', 'Aset '.$assetName.' ('.$assetCode.') berhasil dihapus.');
    }

    /**
     * Unduh template Excel untuk import aset massal.
     */
    public function template()
    {
        $rows = [
            ['Kode Aset', 'Kategori', 'Merek', 'Nama / Seri', 'Lokasi', 'Total Stok', 'Stok Tersedia', 'Kondisi'],
            ['AST-017', 'Laptop', 'Lenovo', 'Idea Slim 3', 'RPS1', 10, 10, 'baik'],
        ];

        return Excel::raw(
            collect($rows),
            'template-import-aset.xlsx'
        );
    }

    /**
     * Ekspor seluruh data aset ke file Excel.
     */
    public function export()
    {
        return (new AssetsExport)->download('inventaris-aset.xlsx');
    }

    /**
     * Impor data aset dari file Excel.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ]);

        Excel::import(
            new AssetsImport,
            $request->file('file')
        );

        return redirect()->route('admin.assets.index')
            ->with('success', 'Data aset berhasil diimpor dari file Excel.');
    }
}
