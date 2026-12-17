<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full uppercase tracking-wider">Manajemen Inventaris</span>
                <h1 class="text-2xl font-black text-slate-800 mt-2">Kelola Data Aset</h1>
                <p class="text-xs text-slate-500 mt-1">Pusat kontrol data inventaris peralatan dan perangkat sekolah.</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.assets.export') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-5 py-2.5 rounded-xl shadow-md shadow-emerald-200 transition duration-150 text-sm flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    <span>Export Excel</span>
                </a>
                <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-create-asset'))" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-5 py-2.5 rounded-xl shadow-md shadow-indigo-200 transition duration-150 text-sm flex items-center space-x-2">
                    <span>+</span>
                    <span>Tambah Aset Baru</span>
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen"
        x-data="{ createOpen: {{ old('form_source') === 'create' ? 'true' : 'false' }}, newAssetOpen: true }"
        @open-create-asset.window="createOpen = true">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl shadow-sm font-medium flex items-center space-x-3">
                    <span>✨</span><span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-4 rounded-2xl shadow-sm font-semibold flex items-start space-x-3">
                    <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <datalist id="category-options">
                @foreach($categories as $category)
                    <option value="{{ $category->name }}"></option>
                @endforeach
            </datalist>

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-4 rounded-2xl shadow-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <div class="flex items-start gap-2 text-sm font-semibold">
                            <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/></svg>
                            <span>{{ $error }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- KARTU RINGKASAN STATISTIK -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200/80">
                    <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Total Jenis Aset</p>
                    <h3 class="text-3xl font-black text-slate-800 mt-2">{{ $totalAssets }} <span class="text-sm font-normal text-slate-400">item</span></h3>
                </div>

                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200/80">
                    <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Kondisi Baik</p>
                    <h3 class="text-3xl font-black text-slate-800 mt-2">{{ $conditionBaikCount }} <span class="text-sm font-normal text-slate-400">item</span></h3>
                </div>

                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200/80">
                    <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Perlu Perhatian</p>
                    <h3 class="text-3xl font-black text-slate-800 mt-2">{{ $perluPerhatianCount }} <span class="text-sm font-normal text-slate-400">item</span></h3>
                </div>

                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200/80">
                    <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Akumulasi Unit</p>
                    <h3 class="text-3xl font-black text-slate-800 mt-2">{{ $totalUnitCount }} <span class="text-sm font-normal text-slate-400">unit</span></h3>
                </div>
            </div>

            <!-- IMPOR DATA DARI EXCEL -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200/80 p-5 sm:p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m4-4V4m-4 4l-4-4m4 4h4m-4 0L8 8m4 4l4-4m-4 4L8 12"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-black text-slate-800">Import dari File Excel</h3>
                            <p class="text-xs text-slate-500 mt-1">Upload file .xlsx, .xls, atau .csv untuk menambahkan atau memperbarui data aset secara massal. Kolom: Kode Aset, Kategori, Merek, Nama / Seri, Lokasi, Total Stok, Stok Tersedia, Kondisi.</p>
                            <a href="{{ route('admin.assets.template') }}" class="inline-block mt-2 text-[11px] font-bold text-emerald-600 hover:text-emerald-700 hover:underline">Unduh Template Excel &rarr;</a>
                        </div>
                    </div>
                    <form action="{{ route('admin.assets.import') }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-3 shrink-0">
                        @csrf
                        <input type="file" name="file" accept=".xlsx,.xls,.csv" required
                            class="block text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700 file:cursor-pointer cursor-pointer">
                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl text-xs font-black shadow-md shadow-emerald-200 transition whitespace-nowrap">Import</button>
                    </form>
                </div>
            </div>
            @php
                $assetCategories = $categories->filter(fn ($category) => $category->assets->isNotEmpty())->values();
                $newAssetId = session('new_asset_id');
                $newAsset = $newAssetId
                    ? $categories->flatMap(fn ($category) => $category->assets)->firstWhere('id', $newAssetId)
                    : null;
                $newAssetCategoryIndex = $newAsset
                    ? $assetCategories->search(fn ($category) => $category->assets->contains('id', $newAssetId))
                    : null;
            @endphp

            <!-- HASIL TAMBAH BARANG -->
            @if($newAsset)
                <div x-show="newAssetOpen" x-cloak class="bg-white rounded-3xl border-2 border-emerald-200 shadow-sm overflow-hidden">
                    <div class="flex items-center gap-2 px-5 py-3 bg-emerald-50 border-b border-emerald-100">
                        <span class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center text-xs font-black">✓</span>
                        <p class="text-xs font-black text-emerald-800 uppercase tracking-wider">Barang baru berhasil ditambahkan</p>
                        <button type="button" @click="newAssetOpen = false" class="ml-auto w-7 h-7 rounded-lg bg-white/70 hover:bg-white text-emerald-700 flex items-center justify-center transition" title="Sembunyikan">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <div class="p-5 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kode Aset</p>
                            <p class="mt-1 font-mono font-black text-sm text-indigo-600">{{ $newAsset->asset_code }}</p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama Barang</p>
                            <p class="mt-1 font-black text-sm text-slate-800">{{ $newAsset->name }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kategori</p>
                            <p class="mt-1 font-semibold text-sm text-slate-700">{{ $newAsset->category->name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Stok</p>
                            <p class="mt-1 font-black text-sm text-slate-800">{{ $newAsset->available_stock }} <span class="text-slate-400 font-normal">/ {{ $newAsset->total_stock }}</span></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Lokasi</p>
                            <p class="mt-1 font-semibold text-sm text-slate-700">{{ $newAsset->location }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if($assetCategories->isEmpty())
                <div class="bg-white rounded-3xl shadow-sm border border-slate-200/80 p-12 text-center">
                    <div class="w-16 h-16 rounded-2xl bg-indigo-50 border border-indigo-100 text-indigo-500 flex items-center justify-center mx-auto">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <h3 class="mt-4 text-lg font-black text-slate-800">Belum ada aset</h3>
                    <p class="text-sm text-slate-500 mt-1">Tambahkan aset baru untuk mulai mengelola inventaris.</p>
                    <button type="button" @click="createOpen = true" class="mt-5 inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl text-xs font-bold shadow-md shadow-indigo-200 transition">+ Tambah Aset Baru</button>
                </div>
            @else
                <div x-data="{
                        active: 0,
                        total: {{ $assetCategories->count() }},
                        init() {
                            const target = {{ $newAssetCategoryIndex === false || $newAssetCategoryIndex === null ? 'null' : $newAssetCategoryIndex }};
                            const saved = parseInt(sessionStorage.getItem('assetsSlide') ?? '0', 10);
                            let index = (saved >= 0 && saved < this.total) ? saved : 0;

                            if (target !== null && target >= 0 && target < this.total) {
                                index = target;
                                sessionStorage.setItem('assetsSlide', index);
                            }

                            this.active = index;
                        },
                        setSlide(index) {
                            this.active = index;
                            sessionStorage.setItem('assetsSlide', index);
                        }
                    }" class="space-y-4">
                    <!-- Filter kategori -->
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-200/80 p-5 sm:p-6">
                        <h3 class="text-lg font-black text-slate-800">Data Aset per Kategori</h3>

                        <!-- Tab kategori -->
                        <div class="mt-4 flex flex-wrap gap-2">
                            @foreach($assetCategories as $index => $category)
                                <button type="button" @click="setSlide({{ $index }})"
                                    :class="active === {{ $index }} ? 'bg-indigo-600 text-white shadow-md shadow-indigo-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold transition">
                                    {{ $category->name }}
                                    <span class="text-[10px] font-black px-1.5 py-0.5 rounded-md"
                                        :class="active === {{ $index }} ? 'bg-white/20 text-white' : 'bg-white text-slate-500 border border-slate-200'">
                                        {{ $category->assets->count() }}
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Slides -->
                    @foreach($assetCategories as $index => $category)
                        <div x-show="active === {{ $index }}" x-transition.opacity.duration.300ms x-cloak class="bg-white rounded-3xl shadow-sm border border-slate-200/80 overflow-hidden">
                            <div class="p-5 sm:p-6 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between gap-3">
                                <h3 class="text-lg font-black text-slate-800">{{ $category->name }} <span class="text-sm font-normal text-slate-500">({{ $category->assets->count() }} item)</span></h3>
                                <span class="text-[11px] font-bold text-indigo-600 bg-indigo-50 border border-indigo-100 px-2.5 py-1 rounded-lg whitespace-nowrap">
                                    {{ $category->assets->sum('available_stock') }} unit tersedia
                                </span>
                            </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-100/70 text-xs text-slate-500 uppercase tracking-widest">
                                    <th class="p-5 font-bold">Kode Aset</th>
                                    <th class="p-5 font-bold">Merk</th>
                                    <th class="p-5 font-bold">Seri / Model</th>
                                    <th class="p-5 font-bold">Lokasi</th>
                                    <th class="p-5 font-bold text-center">Stok Tersedia / Total</th>
                                    <th class="p-5 font-bold">Kondisi</th>
                                    <th class="p-5 font-bold text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm divide-y divide-slate-100">
                                @php
                                    $slideAssets = $newAssetId
                                        ? $category->assets->sortBy(fn ($asset) => $newAssetId === $asset->id ? 0 : 1)->values()
                                        : $category->assets;
                                @endphp
                                @forelse($slideAssets as $asset)
                                    <tr class="transition {{ $newAssetId === $asset->id ? 'bg-emerald-50/70 ring-1 ring-inset ring-emerald-200' : 'hover:bg-indigo-50/25' }}">
                                        <td class="p-5 font-mono font-bold text-xs text-indigo-600">
                                            {{ $asset->asset_code }}
                                            @if($newAssetId === $asset->id)
                                                <span class="ml-2 inline-block align-middle bg-emerald-600 text-white text-[9px] font-black uppercase tracking-wider px-2 py-0.5 rounded-full">Baru</span>
                                            @endif
                                        </td>
                                        <td class="p-5 font-black text-slate-900">
                                            @if($asset->brand)
                                                <span class="inline-block rounded-lg bg-indigo-50 px-2.5 py-1 text-[11px] font-black uppercase tracking-wider text-indigo-700 ring-1 ring-indigo-100">{{ $asset->brand }}</span>
                                            @else
                                                <span class="text-slate-300">—</span>
                                            @endif
                                        </td>
                                        <td class="p-5 font-medium text-slate-400 text-xs leading-snug">{{ $asset->name }}</td>
                                        <td class="p-5 text-slate-600 text-xs">{{ $asset->location }}</td>
                                        <td class="p-5 text-center">
                                            <span class="bg-blue-50 text-blue-700 font-black px-3 py-1.5 rounded-xl border border-blue-100 text-xs">
                                                {{ $asset->available_stock }} <span class="text-slate-400 font-normal">/ {{ $asset->total_stock }}</span>
                                            </span>
                                        </td>
                                        <td class="p-5">
                                            <span class="px-3 py-1.5 rounded-xl text-xs font-extrabold uppercase tracking-wider
                                                @if($asset->condition == 'baik') bg-emerald-100 text-emerald-800 border border-emerald-200
                                                @elseif($asset->condition == 'rusak_ringan') bg-amber-100 text-amber-800 border border-amber-200
                                                @else bg-rose-100 text-rose-800 border border-rose-200 @endif">
                                                @if($asset->condition == 'baik') Berfungsi Baik
                                                @elseif($asset->condition == 'rusak_ringan') Perlu Perbaikan Ringan
                                                @else Perlu Perbaikan Berat @endif
                                            </span>
                                        </td>
                                        <td class="p-5 text-center align-top" x-data="{ editOpen: false, deleteOpen: false }">
                                            <div class="flex justify-center items-center space-x-2">
                                                <form action="{{ route('admin.assets.add-stock', $asset->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-3.5 py-1.5 rounded-xl text-xs font-bold shadow-sm transition whitespace-nowrap">+ Stok</button>
                                                </form>

                                                <button type="button" @click="editOpen = true" class="bg-indigo-600 hover:bg-indigo-700 text-white px-3.5 py-1.5 rounded-xl text-xs font-bold shadow-sm transition">Edit</button>

                                                <button type="button" @click="deleteOpen = true" class="bg-white border border-rose-200 text-rose-600 hover:bg-rose-600 hover:border-rose-600 hover:text-white px-3.5 py-1.5 rounded-xl text-xs font-bold shadow-sm transition">Hapus</button>
                                            </div>

                                            <!-- Modal Edit Aset -->
                                            <div x-show="editOpen" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm overflow-y-auto text-left">
                                                <div @click.away="editOpen = false" class="bg-white rounded-3xl w-full max-w-2xl shadow-2xl overflow-hidden my-8">
                                                    <div class="bg-gradient-to-r from-indigo-600 to-blue-600 px-6 py-5 text-white flex items-start justify-between gap-4">
                                                        <div>
                                                            <h3 class="text-base font-black">Edit Data Aset</h3>
                                                            <p class="text-xs text-indigo-100 mt-1">{{ $asset->display_name }} — {{ $asset->asset_code }}</p>
                                                        </div>
                                                        <button type="button" @click="editOpen = false" class="w-8 h-8 rounded-xl bg-white/15 hover:bg-white/25 flex items-center justify-center transition" title="Tutup">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                        </button>
                                                    </div>

                                                    <form action="{{ route('admin.assets.update', $asset->id) }}" method="POST" class="p-6 space-y-4">
                                                        @csrf @method('PUT')

                                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                            <div class="space-y-1.5 sm:col-span-2">
                                                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kategori</label>
                                                                <input type="text" name="category_name" list="category-options" value="{{ $asset->category->name ?? '' }}" placeholder="Pilih atau ketik kategori baru" class="w-full border border-slate-200 bg-slate-50/50 rounded-xl p-2.5 text-sm font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100" required>
                                                                <p class="text-[10px] text-slate-400">Ketik nama baru untuk membuat kategori otomatis.</p>
                                                            </div>

                                                            <div class="space-y-1.5">
                                                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kode Aset</label>
                                                                <input type="text" name="asset_code" value="{{ $asset->asset_code }}" class="w-full border border-slate-200 bg-slate-50/50 rounded-xl p-2.5 text-sm font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100" required>
                                                            </div>

                                                            <div class="space-y-1.5">
                                                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Merk</label>
                                                                <input type="text" name="brand" value="{{ $asset->brand }}" placeholder="Contoh: Lenovo" class="w-full border border-slate-200 bg-slate-50/50 rounded-xl p-2.5 text-sm font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                                                            </div>

                                                            <div class="space-y-1.5">
                                                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Seri / Model</label>
                                                                <input type="text" name="name" value="{{ $asset->name }}" class="w-full border border-slate-200 bg-slate-50/50 rounded-xl p-2.5 text-sm font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100" required>
                                                            </div>

                                                            <div class="space-y-1.5">
                                                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Lokasi</label>
                                                                <input type="text" name="location" value="{{ $asset->location }}" class="w-full border border-slate-200 bg-slate-50/50 rounded-xl p-2.5 text-sm font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100" required>
                                                            </div>

                                                            <div class="space-y-1.5">
                                                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kondisi</label>
                                                                <select name="condition" class="w-full border border-slate-200 bg-slate-50/50 rounded-xl p-2.5 text-sm font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100" required>
                                                                    <option value="baik" @selected($asset->condition == 'baik')>Berfungsi Baik</option>
                                                                    <option value="rusak_ringan" @selected($asset->condition == 'rusak_ringan')>Perlu Perbaikan Ringan</option>
                                                                    <option value="rusak_berat" @selected($asset->condition == 'rusak_berat')>Perlu Perbaikan Berat</option>
                                                                </select>
                                                            </div>

                                                            <div class="space-y-1.5">
                                                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Stok</label>
                                                                <input type="number" name="total_stock" value="{{ $asset->total_stock }}" min="1" class="w-full border border-slate-200 bg-slate-50/50 rounded-xl p-2.5 text-sm font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100" required>
                                                            </div>

                                                            <div class="space-y-1.5">
                                                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Stok Tersedia</label>
                                                                <input type="number" name="available_stock" value="{{ $asset->available_stock }}" min="0" class="w-full border border-slate-200 bg-slate-50/50 rounded-xl p-2.5 text-sm font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100" required>
                                                                <p class="text-[10px] text-slate-400">Tidak boleh melebihi total stok.</p>
                                                            </div>
                                                        </div>

                                                        <div class="flex gap-3 pt-2">
                                                            <button type="button" @click="editOpen = false" class="flex-1 px-4 py-2.5 bg-slate-100 text-slate-700 rounded-xl text-xs font-bold hover:bg-slate-200 transition">Batal</button>
                                                            <button type="submit" class="flex-1 px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-blue-600 text-white rounded-xl text-xs font-bold shadow-md shadow-indigo-100 hover:from-indigo-700 hover:to-blue-700 transition">Simpan Perubahan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

                                            <!-- Modal Hapus Aset -->
                                            <div x-show="deleteOpen" x-cloak x-transition.opacity.duration.200ms class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm overflow-y-auto text-left">
                                                <div @click.away="deleteOpen = false" class="bg-white rounded-3xl w-full max-w-md shadow-2xl overflow-hidden my-8">
                                                    <div class="bg-gradient-to-r from-rose-600 to-red-600 px-6 py-5 text-white flex items-start justify-between gap-4">
                                                        <div>
                                                            <h3 class="text-base font-black">Hapus Aset</h3>
                                                            <p class="text-xs text-rose-100 mt-1">{{ $asset->display_name }} — {{ $asset->asset_code }}</p>
                                                        </div>
                                                        <button type="button" @click="deleteOpen = false" class="w-8 h-8 rounded-xl bg-white/15 hover:bg-white/25 flex items-center justify-center transition" title="Tutup">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                        </button>
                                                    </div>

                                                    <div class="p-6 space-y-4">
                                                        @if($asset->active_borrowings_count > 0)
                                                            <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-800 space-y-1">
                                                                <p class="font-black">Aset ini belum bisa dihapus.</p>
                                                                <p>Masih ada <strong>{{ $asset->active_borrowings_count }} peminjaman aktif</strong> (menunggu disetujui, sedang dipinjam, atau terlambat). Selesaikan atau tolak peminjaman tersebut terlebih dahulu.</p>
                                                            </div>
                                                            <button type="button" @click="deleteOpen = false" class="w-full px-4 py-2.5 bg-slate-100 text-slate-700 rounded-xl text-xs font-bold hover:bg-slate-200 transition">Tutup</button>
                                                        @else
                                                            <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-800 space-y-1">
                                                                <p class="font-black">Hapus permanen aset ini?</p>
                                                                <p>Tindakan ini tidak bisa dibatalkan. Aset akan hilang dari daftar inventaris dan katalog peminjaman.</p>
                                                                @if($asset->borrowings_count > 0 || $asset->maintenance_logs_count > 0)
                                                                    <p class="pt-1">Riwayat terkait juga akan dihapus: <strong>{{ $asset->borrowings_count }} peminjaman</strong> dan <strong>{{ $asset->maintenance_logs_count }} perawatan</strong>.</p>
                                                                @endif
                                                            </div>

                                                            <form action="{{ route('admin.assets.destroy', $asset->id) }}" method="POST" class="flex gap-3">
                                                                @csrf @method('DELETE')
                                                                <button type="button" @click="deleteOpen = false" class="flex-1 px-4 py-2.5 bg-slate-100 text-slate-700 rounded-xl text-xs font-bold hover:bg-slate-200 transition">Batal</button>
                                                                <button type="submit" class="flex-1 px-4 py-2.5 bg-gradient-to-r from-rose-600 to-red-600 text-white rounded-xl text-xs font-bold shadow-md shadow-rose-100 hover:from-rose-700 hover:to-red-700 transition">Hapus Permanen</button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="p-10 text-center text-slate-400 font-medium italic">Belum ada aset dalam kategori ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                        </div>
                    @endforeach

                    <!-- Navigasi bawah -->
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-200/80 px-5 py-4 flex flex-col sm:flex-row items-center justify-between gap-3">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-400">
                            Kategori <span x-text="active + 1"></span> dari {{ $assetCategories->count() }}
                        </p>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="setSlide((active - 1 + total) % total)" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-indigo-600 hover:text-white text-slate-600 text-xs font-bold transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                Sebelumnya
                            </button>
                            <button type="button" @click="setSlide((active + 1) % total)" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-md shadow-indigo-100 transition">
                                Berikutnya
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            @endif

            <!-- MODAL TAMBAH ASET -->
            <div x-show="createOpen" x-cloak x-transition.opacity.duration.200ms class="fixed inset-0 z-[60] flex items-start sm:items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm overflow-y-auto">
                <div @click.away="createOpen = false" class="bg-white rounded-2xl w-full max-w-sm shadow-2xl overflow-hidden my-6">
                    <div class="bg-gradient-to-r from-indigo-600 to-blue-600 px-4 py-3 text-white flex items-center justify-between gap-3">
                        <h3 class="text-sm font-black">Tambah Aset Baru</h3>
                        <button type="button" @click="createOpen = false" class="w-7 h-7 rounded-lg bg-white/15 hover:bg-white/25 flex items-center justify-center transition" title="Tutup">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <form action="{{ route('admin.assets.store') }}" method="POST" class="p-4 space-y-2.5">
                        @csrf
                        <input type="hidden" name="form_source" value="create">

                        @if($errors->any() && old('form_source') === 'create')
                            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-3 py-2 rounded-lg text-[11px] space-y-0.5">
                                @foreach($errors->all() as $error)
                                    <div>• {{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        <div class="space-y-1">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kategori</label>
                            <input type="text" name="category_name" list="category-options" value="{{ old('category_name') }}" placeholder="Pilih / ketik kategori baru" class="w-full border border-slate-200 bg-slate-50/50 rounded-lg px-2.5 py-2 text-xs font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100" required>
                        </div>

                        <div class="space-y-1">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Merk</label>
                            <input type="text" name="brand" value="{{ old('brand') }}" placeholder="Contoh: Lenovo" class="w-full border border-slate-200 bg-slate-50/50 rounded-lg px-2.5 py-2 text-xs font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                        </div>

                        <div class="space-y-1">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Seri / Model</label>
                            <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Idea Slim 3" class="w-full border border-slate-200 bg-slate-50/50 rounded-lg px-2.5 py-2 text-xs font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100" required>
                        </div>

                        <div class="grid grid-cols-2 gap-2.5">
                            <div class="space-y-1">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Stok</label>
                                <input type="number" name="total_stock" value="{{ old('total_stock', 1) }}" min="1" class="w-full border border-slate-200 bg-slate-50/50 rounded-lg px-2.5 py-2 text-xs font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100" required>
                            </div>

                            <div class="space-y-1">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kondisi</label>
                                <select name="condition" class="w-full border border-slate-200 bg-slate-50/50 rounded-lg px-2.5 py-2 text-xs font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100" required>
                                    <option value="baik" @selected(old('condition', 'baik') === 'baik')>Berfungsi Baik</option>
                                    <option value="rusak_ringan" @selected(old('condition') === 'rusak_ringan')>Perlu Perbaikan Ringan</option>
                                    <option value="rusak_berat" @selected(old('condition') === 'rusak_berat')>Perlu Perbaikan Berat</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2.5">
                            <div class="space-y-1">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kode Aset</label>
                                <input type="text" value="{{ $nextAssetCode }}" class="w-full border border-slate-200 bg-slate-100 rounded-lg px-2.5 py-2 text-xs font-mono font-bold text-slate-500" readonly tabindex="-1">
                            </div>

                            <div class="space-y-1">
                                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Lokasi</label>
                                <input type="text" value="{{ $defaultLocation }}" class="w-full border border-slate-200 bg-slate-100 rounded-lg px-2.5 py-2 text-xs font-semibold text-slate-500" readonly tabindex="-1">
                            </div>
                        </div>

                        <div class="flex gap-2.5 pt-1">
                            <button type="button" @click="createOpen = false" class="flex-1 px-3 py-2 bg-slate-100 text-slate-700 rounded-lg text-xs font-bold hover:bg-slate-200 transition">Batal</button>
                            <button type="submit" class="flex-1 px-3 py-2 bg-gradient-to-r from-indigo-600 to-blue-600 text-white rounded-lg text-xs font-bold shadow-md shadow-indigo-100 hover:from-indigo-700 hover:to-blue-700 transition">Simpan Aset</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
