<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAssetRequest;
use App\Models\Asset;
use App\Models\Category;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index()
    {
        $categories = Category::with('assets')->get();
        $totalAssets = Asset::count();
        $conditionBaikCount = Asset::where('condition', 'baik')->count();
        $perluPerhatianCount = Asset::whereIn('condition', ['rusak_ringan', 'rusak_berat'])->count();
        $totalUnitCount = Asset::sum('total_stock');

        return view('admin.assets.index', compact('categories', 'totalAssets', 'conditionBaikCount', 'perluPerhatianCount', 'totalUnitCount'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('admin.assets.create', compact('categories'));
    }

    public function store(StoreAssetRequest $request)
    {
        $data = $request->validated();
        $data['available_stock'] = $data['total_stock'];

        Asset::create($data);

        return redirect()->route('admin.assets.index')->with('success', 'Aset berhasil ditambahkan.');
    }

    public function edit(Asset $asset)
    {
        $categories = Category::all();

        return view('admin.assets.edit', compact('asset', 'categories'));
    }

    public function update(Request $request, Asset $asset)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'asset_code' => 'required|string|unique:assets,asset_code,'.$asset->id,
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'total_stock' => 'required|integer|min:1',
            'available_stock' => 'required|integer|min:0|lte:total_stock',
            'condition' => 'required|in:baik,rusak_ringan,rusak_berat',
        ]);

        $asset->update($request->all());

        return redirect()->route('admin.assets.index')->with('success', 'Data aset & stok berhasil diperbarui.');
    }

    public function addStock(Request $request, Asset $asset)
    {
        $request->validate([
            'amount' => 'required|integer|min:1',
        ]);

        $asset->increment('total_stock', $request->amount);
        $asset->increment('available_stock', $request->amount);

        return back()->with('success', 'Berhasil menambahkan '.$request->amount.' unit stok untuk '.$asset->name.'.');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();

        return redirect()->route('admin.assets.index')->with('success', 'Aset berhasil dihapus.');
    }
}
