<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <span class="text-[10px] font-black text-amber-400 bg-amber-500/10 border border-amber-500/20 px-3 py-1 rounded-full uppercase tracking-widest w-fit">Asset Management</span>
            <h1 class="text-2xl font-black text-white tracking-tight">Edit Aset &amp; Tambah Stok</h1>
            <p class="text-sm text-slate-400">Perbarui data aset dan ketersediaan stok.</p>
        </div>
    </x-slot>

    <div class="max-w-xl mx-auto bg-slate-900 p-8 rounded-3xl shadow-xl border border-slate-800">
        <form action="{{ route('admin.assets.update', $asset->id) }}" method="POST" class="space-y-5">
            @csrf @method('PUT')

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Kategori:</label>
                <input type="text" name="category_name" list="category-options" value="{{ $asset->category->name ?? '' }}" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm font-semibold text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 transition shadow-inner" required>
                <datalist id="category-options">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->name }}"></option>
                    @endforeach
                </datalist>
                <p class="text-xs text-slate-500 mt-1.5">Ketik nama baru bila ingin membuat kategori baru.</p>
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Kode Aset:</label>
                <input type="text" name="asset_code" value="{{ $asset->asset_code }}" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm font-semibold text-white focus:outline-none focus:border-amber-500 transition shadow-inner" required>
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Merk:</label>
                <input type="text" name="brand" value="{{ $asset->brand }}" placeholder="Contoh: Lenovo" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm font-semibold text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 transition shadow-inner">
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Seri:</label>
                <input type="text" name="name" value="{{ $asset->series_name }}" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm font-semibold text-white focus:outline-none focus:border-amber-500 transition shadow-inner" required>
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Spesifikasi:</label>
                <input type="text" name="specification" value="{{ $asset->specification }}" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm font-semibold text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 transition shadow-inner">
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Lokasi:</label>
                <input type="text" name="location" value="{{ $asset->location }}" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm font-semibold text-white focus:outline-none focus:border-amber-500 transition shadow-inner" required>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Total Stok:</label>
                    <input type="number" name="total_stock" value="{{ $asset->total_stock }}" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm font-semibold text-white focus:outline-none focus:border-amber-500 transition shadow-inner" min="1" required>
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Stok Tersedia:</label>
                    <input type="number" name="available_stock" value="{{ $asset->available_stock }}" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm font-semibold text-white focus:outline-none focus:border-amber-500 transition shadow-inner" min="0" required>
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Kondisi:</label>
                <select name="condition" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm font-semibold text-white focus:outline-none focus:border-amber-500 transition shadow-inner">
                    <option value="baik" @selected($asset->condition == 'baik')>Berfungsi Baik</option>
                    <option value="rusak_ringan" @selected($asset->condition == 'rusak_ringan')>Perlu Perbaikan Ringan</option>
                    <option value="rusak_berat" @selected($asset->condition == 'rusak_berat')>Perlu Perbaikan Berat</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 text-white px-6 py-3 rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-emerald-600/20 transition">Perbarui Stok &amp; Aset</button>
        </form>
    </div>
</x-app-layout>
