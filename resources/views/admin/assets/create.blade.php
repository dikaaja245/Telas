<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <span class="text-[10px] font-black text-amber-400 bg-amber-500/10 border border-amber-500/20 px-3 py-1 rounded-full uppercase tracking-widest w-fit">Asset Management</span>
            <h1 class="text-2xl font-black text-white tracking-tight">Tambah Aset</h1>
            <p class="text-sm text-slate-400">Tambahkan peralatan baru ke inventaris sekolah.</p>
        </div>
    </x-slot>

    <div class="max-w-xl mx-auto bg-slate-900 p-8 rounded-3xl shadow-xl border border-slate-800">
        @if($errors->any())
            <div class="mb-6 bg-rose-500/10 border border-rose-500/20 text-rose-300 px-5 py-4 rounded-2xl text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <div class="font-bold">• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.assets.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Kategori:</label>
                <input type="text" name="category_name" list="category-options" value="{{ old('category_name') }}" placeholder="Pilih atau ketik kategori baru" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm font-semibold text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 transition shadow-inner" required>
                <datalist id="category-options">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->name }}"></option>
                    @endforeach
                </datalist>
                <p class="text-xs text-slate-500 mt-1.5">Belum ada kategorinya? Ketik nama baru, otomatis dibuat.</p>
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Kode Aset (otomatis):</label>
                <input type="text" value="{{ $nextAssetCode }}" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm font-mono text-slate-400 shadow-inner" readonly>
                <p class="text-xs text-slate-500 mt-1.5">Dibuat otomatis berurutan dari kode sebelumnya saat disimpan.</p>
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Merk:</label>
                <input type="text" name="brand" value="{{ old('brand') }}" placeholder="Contoh: Lenovo" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm font-semibold text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 transition shadow-inner">
                <p class="text-xs text-slate-500 mt-1.5">Boleh dikosongkan untuk barang tanpa merk (mis. kabel).</p>
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Seri:</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Idea Slim 3" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm font-semibold text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 transition shadow-inner" required>
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Spesifikasi:</label>
                <input type="text" name="specification" value="{{ old('specification') }}" placeholder="Contoh: RAM 8GB / SSD 512GB" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm font-semibold text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 transition shadow-inner">
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Lokasi (otomatis):</label>
                <input type="text" value="{{ $defaultLocation }}" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm font-semibold text-slate-400 shadow-inner" readonly>
                <p class="text-xs text-slate-500 mt-1.5">Lokasi otomatis diisi {{ $defaultLocation }}.</p>
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Total Stok:</label>
                <input type="number" name="total_stock" placeholder="Total Stok" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm font-semibold text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 transition shadow-inner" required>
            </div>
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Kondisi:</label>
                <select name="condition" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-sm font-semibold text-white focus:outline-none focus:border-amber-500 transition shadow-inner">
                    <option value="baik">Baik</option>
                    <option value="rusak_ringan">Rusak Ringan</option>
                    <option value="rusak_berat">Rusak Berat</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-slate-950 px-6 py-3 rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-amber-500/20 transition">Simpan</button>
        </form>
    </div>
</x-app-layout>
