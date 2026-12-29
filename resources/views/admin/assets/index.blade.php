<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <span class="text-[10px] font-black text-violet-300 bg-violet-500/10 border border-violet-500/25 px-3 py-1 rounded-full uppercase tracking-widest">Enterprise Inventory</span>
                <h1 class="text-2xl font-black text-white mt-2 tracking-tight">Manajemen Aset</h1>
                <p class="text-sm text-slate-400 mt-1">Pusat kontrol data inventaris peralatan dan perangkat sekolah.</p>
            </div>
            <div class="flex items-center space-x-3">
                <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-create-asset'))" class="asset-add-btn bg-gradient-to-r from-blue-500 to-violet-600 hover:from-blue-400 hover:to-violet-500 text-white font-black px-6 py-3 rounded-2xl shadow-lg shadow-violet-600/25 transition-all text-xs flex items-center space-x-2 uppercase tracking-widest">
                    <span>+</span>
                    <span>Tambah Aset Baru</span>
                </button>
            </div>
        </div>
    </x-slot>

    <div class="asset-list-page space-y-8"
        x-data="{ createOpen: false, newAssetOpen: true }"
        @open-create-asset.window="createOpen = true">

        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-300 px-6 py-4 rounded-2xl font-bold flex items-center space-x-3">
                <span>✨</span><span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-rose-500/10 border border-rose-500/20 text-rose-300 px-6 py-4 rounded-2xl font-semibold flex items-start space-x-3">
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
            <div class="bg-rose-500/10 border border-rose-500/20 text-rose-300 px-6 py-4 rounded-2xl space-y-1">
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
            <div class="bg-slate-900 p-6 rounded-3xl border border-slate-800 hover:border-violet-500/40 transition shadow-lg" data-reveal>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Total Jenis Aset</p>
                <h3 class="text-4xl font-black text-white mt-2">{{ $totalAssets }} <span class="text-xs font-medium text-slate-400">item</span></h3>
            </div>

            <div class="bg-slate-900 p-6 rounded-3xl border border-slate-800 hover:border-violet-500/40 transition shadow-lg" data-reveal>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Kondisi Baik</p>
                <h3 class="text-4xl font-black text-emerald-400 mt-2">{{ $conditionBaikCount }} <span class="text-xs font-medium text-slate-400">item</span></h3>
            </div>

            <div class="bg-slate-900 p-6 rounded-3xl border border-slate-800 hover:border-violet-500/40 transition shadow-lg" data-reveal>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Perlu Perhatian</p>
                <h3 class="text-4xl font-black text-violet-300 mt-2">{{ $perluPerhatianCount }} <span class="text-xs font-medium text-slate-400">item</span></h3>
            </div>

            <div class="bg-slate-900 p-6 rounded-3xl border border-slate-800 hover:border-violet-500/40 transition shadow-lg" data-reveal>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Akumulasi Unit</p>
                <h3 class="text-4xl font-black text-blue-400 mt-2">{{ $totalUnitCount }} <span class="text-xs font-medium text-slate-400">unit</span></h3>
            </div>
        </div>

        <!-- SLIDE DATA ASET PER KATEGORI -->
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
            <div x-show="newAssetOpen" x-cloak
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="bg-slate-900 rounded-3xl border border-emerald-500/30 shadow-lg overflow-hidden">
                <div class="flex items-center gap-2 px-5 py-3 bg-emerald-500/10 border-b border-emerald-500/20">
                    <span class="w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs font-black">✓</span>
                    <p class="text-xs font-black text-emerald-300 uppercase tracking-wider">Barang baru berhasil ditambahkan</p>
                    <button type="button" @click="newAssetOpen = false" class="ml-auto w-7 h-7 rounded-lg bg-slate-800 hover:bg-slate-700 text-emerald-300 flex items-center justify-center transition" title="Sembunyikan">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="p-5 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kode Aset</p>
                        <p class="mt-1 font-mono font-black text-sm text-violet-300">{{ $newAsset->asset_code }}</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama Barang</p>
                        <p class="mt-1 font-black text-sm text-white">{{ $newAsset->name }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kategori</p>
                        <p class="mt-1 font-semibold text-sm text-slate-300">{{ $newAsset->category->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Stok</p>
                        <p class="mt-1 font-black text-sm text-white">{{ $newAsset->available_stock }} <span class="text-slate-400 font-normal">/ {{ $newAsset->total_stock }}</span></p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Lokasi</p>
                        <p class="mt-1 font-semibold text-sm text-slate-300">{{ $newAsset->location }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if($assetCategories->isEmpty())
            <div class="bg-slate-900 rounded-3xl border border-slate-800 p-12 text-center">
                <div class="w-16 h-16 rounded-2xl bg-slate-800 border border-slate-700 text-violet-300 flex items-center justify-center mx-auto">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <h3 class="mt-4 text-lg font-black text-white">Belum ada aset</h3>
                <p class="text-sm text-slate-400 mt-1">Tambahkan aset baru untuk mulai mengelola inventaris.</p>
                <button type="button" @click="createOpen = true" class="asset-add-btn mt-5 inline-flex items-center gap-2 bg-gradient-to-r from-blue-500 to-violet-600 text-white px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-wider shadow-lg shadow-violet-600/25 transition">+ Tambah Aset Baru</button>
            </div>
        @else
            <div x-data="{
                    active: 0,
                    searchQuery: '',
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
                }" class="space-y-6">
                <!-- Filter kategori & pencarian -->
                <div class="bg-slate-900 rounded-3xl border border-slate-800 p-5 sm:p-6 space-y-4" data-reveal>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <h3 class="text-lg font-black text-white">Data Aset per Kategori</h3>
                        <div class="relative w-full sm:w-72">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </span>
                            <input type="text" x-model="searchQuery" placeholder="Cari kode, merk, seri, lokasi..." class="w-full bg-slate-950 border border-slate-700 rounded-xl pl-11 pr-9 py-2.5 text-xs text-white placeholder-slate-400 focus:outline-none focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition">
                            <button type="button" x-show="searchQuery !== ''" @click="searchQuery = ''" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-white text-xs">✕</button>
                        </div>
                    </div>

                    <!-- Tab kategori -->
                    <div class="flex flex-wrap gap-2">
                        @foreach($assetCategories as $index => $category)
                            <button type="button" @click="setSlide({{ $index }})"
                                :class="active === {{ $index }} ? 'bg-violet-600 text-white shadow-lg shadow-violet-600/25' : 'bg-slate-800 text-slate-400 hover:bg-slate-700 hover:text-white'"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-black transition">
                                {{ $category->name }}
                                <span class="text-[10px] font-black px-1.5 py-0.5 rounded-md"
                                    :class="active === {{ $index }} ? 'bg-slate-950/20 text-white' : 'bg-slate-900 text-slate-400 border border-slate-700'">
                                    {{ $category->assets->count() }}
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Slides -->
                @foreach($assetCategories as $index => $category)
                    <div x-show="active === {{ $index }}"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-cloak class="bg-slate-900 rounded-3xl border border-slate-800 overflow-hidden shadow-xl">
                        <div class="p-5 sm:p-6 border-b border-slate-800 bg-slate-950/40 flex items-center justify-between gap-3">
                            <h3 class="text-lg font-black text-white">{{ $category->name }} <span class="text-sm font-normal text-slate-400">({{ $category->assets->count() }} item)</span></h3>
                            <span class="text-[11px] font-bold text-violet-300 bg-violet-500/10 border border-violet-500/25 px-2.5 py-1 rounded-lg whitespace-nowrap">
                                {{ $category->assets->sum('available_stock') }} unit tersedia
                            </span>
                        </div>

                <div class="overflow-x-auto asset-table-wrap">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-950/60 text-[10px] text-slate-400 uppercase tracking-widest border-b border-slate-800">
                                <th class="p-5 font-black">Kode Aset</th>
                                <th class="p-5 font-black">Merk</th>
                                <th class="p-5 font-black">Seri</th>
                                @if(strtolower($category->name) === 'laptop')
                                    <th class="p-5 font-black">Spesifikasi</th>
                                @endif
                                <th class="p-5 font-black">Lokasi</th>
                                <th class="p-5 font-black text-center">Stok Tersedia / Total</th>
                                <th class="p-5 font-black">Kondisi</th>
                                <th class="p-5 font-black text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-slate-800">
                            @php
                                $slideAssets = $newAssetId
                                    ? $category->assets->sortBy(fn ($asset) => $newAssetId === $asset->id ? 0 : 1)->values()
                                    : $category->assets;
                            @endphp
                            @forelse($slideAssets as $asset)
                                <tr x-show="searchQuery === '' ||
                                            @js(strtolower($asset->asset_code ?? '')).includes(searchQuery.toLowerCase()) ||
                                            @js(strtolower($asset->brand ?? '')).includes(searchQuery.toLowerCase()) ||
                                            @js(strtolower($asset->series_name ?? '')).includes(searchQuery.toLowerCase()) ||
                                            @js(strtolower($asset->location ?? '')).includes(searchQuery.toLowerCase()) ||
                                            @js(strtolower($asset->specification ?? '')).includes(searchQuery.toLowerCase())"
                                    class="transition {{ $newAssetId === $asset->id ? 'bg-emerald-500/10 ring-1 ring-inset ring-emerald-500/30' : 'hover:bg-slate-800/40' }}">
                                    <td class="p-5 font-mono font-bold text-xs text-violet-300">
                                        {{ $asset->asset_code }}
                                        @if($newAssetId === $asset->id)
                                            <span class="ml-2 inline-block align-middle bg-emerald-500 text-white text-[9px] font-black uppercase tracking-wider px-2 py-0.5 rounded-full">Baru</span>
                                        @endif
                                    </td>
                                    <td class="p-5 font-black text-white">
                                        @if($asset->brand)
                                            <span class="inline-block rounded-lg bg-violet-500/10 px-2.5 py-1 text-[11px] font-black uppercase tracking-wider text-violet-300 ring-1 ring-violet-500/25">{{ $asset->brand }}</span>
                                        @else
                                            <span class="text-slate-400">—</span>
                                        @endif
                                    </td>
                                    <td class="p-5 font-medium text-slate-400 text-xs leading-snug">{{ $asset->series_name ?: '—' }}</td>
                                    @if(strtolower($category->name) === 'laptop')
                                        <td class="p-5 font-medium text-slate-400 text-xs leading-snug">{{ $asset->specification ?? '-' }}</td>
                                    @endif
                                    <td class="p-5 text-slate-400 text-xs">{{ $asset->location }}</td>
                                    <td class="p-5 text-center">
                                        <span class="bg-blue-500/10 text-blue-300 font-black px-3 py-1.5 rounded-xl border border-blue-500/20 text-xs">
                                            {{ $asset->available_stock }} <span class="text-slate-400 font-normal">/ {{ $asset->total_stock }}</span>
                                        </span>
                                    </td>
                                    <td class="p-5">
                                        <span class="px-2.5 py-1 rounded-xl text-[10px] font-black uppercase tracking-wider border bg-blue-500/10 text-blue-400 border-blue-500/20 whitespace-nowrap">
                                            @if($asset->condition == 'baik') Baik
                                            @elseif($asset->condition == 'rusak_ringan') Rusak Ringan
                                            @else Rusak Berat @endif
                                        </span>
                                    </td>
                                    <td class="p-5 text-center align-top" x-data="{ editOpen: false, deleteOpen: false }">
                                        <div class="flex justify-center items-center space-x-2">
                                            <form action="{{ route('admin.assets.add-stock', $asset->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="asset-action-btn asset-action-btn--stock bg-emerald-500 hover:bg-emerald-400 text-white px-3.5 py-1.5 rounded-xl text-xs font-black shadow-sm transition whitespace-nowrap">+ Stok</button>
                                            </form>

                                            <button type="button" @click="editOpen = true" class="asset-action-btn asset-action-btn--edit bg-violet-600 hover:bg-violet-500 text-white px-3.5 py-1.5 rounded-xl text-xs font-black shadow-sm transition">Edit</button>

                                            <button type="button" @click="deleteOpen = true" class="asset-action-btn asset-action-btn--delete bg-slate-800 border border-rose-500/30 text-rose-400 hover:bg-rose-500 hover:border-rose-500 hover:text-white px-3.5 py-1.5 rounded-xl text-xs font-black shadow-sm transition">Hapus</button>
                                        </div>

                                        <!-- Modal Edit Aset -->
                                        <div x-show="editOpen" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm overflow-y-auto text-left">
                                            <div @click.away="editOpen = false" class="bg-slate-900 rounded-3xl w-full max-w-2xl shadow-2xl overflow-hidden my-8 border border-slate-700">
                                                <div class="bg-gradient-to-r from-slate-800 to-slate-900 px-6 py-5 border-b border-slate-700 text-white flex items-start justify-between gap-4">
                                                    <div>
                                                        <h3 class="text-base font-black">Edit Data Aset</h3>
                                                        <p class="text-xs text-slate-400 mt-1">{{ $asset->display_name }} — {{ $asset->asset_code }}</p>
                                                    </div>
                                                    <button type="button" @click="editOpen = false" class="w-8 h-8 rounded-xl bg-slate-800 hover:bg-slate-700 flex items-center justify-center transition" title="Tutup">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    </button>
                                                </div>

                                                <form action="{{ route('admin.assets.update', $asset->id) }}" method="POST" class="p-6 space-y-4">
                                                    @csrf @method('PUT')

                                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                        <div class="space-y-1.5 sm:col-span-2">
                                                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider">Kategori</label>
                                                            <input type="text" name="category_name" list="category-options" value="{{ $asset->category->name ?? '' }}" placeholder="Pilih atau ketik kategori baru" class="w-full border border-slate-700 bg-slate-950 rounded-xl p-2.5 text-sm font-semibold text-slate-200 focus:outline-none focus:border-violet-500" required>
                                                            <p class="text-[10px] text-slate-400">Ketik nama baru untuk membuat kategori otomatis.</p>
                                                        </div>

                                                        <div class="space-y-1.5">
                                                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider">Kode Aset</label>
                                                            <input type="text" name="asset_code" value="{{ $asset->asset_code }}" class="w-full border border-slate-700 bg-slate-950 rounded-xl p-2.5 text-sm font-semibold text-slate-200 focus:outline-none focus:border-violet-500" required>
                                                        </div>

                                                        <div class="space-y-1.5">
                                                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider">Merk</label>
                                                            <input type="text" name="brand" value="{{ $asset->brand }}" placeholder="Contoh: Lenovo" class="w-full border border-slate-700 bg-slate-950 rounded-xl p-2.5 text-sm font-semibold text-slate-200 focus:outline-none focus:border-violet-500">
                                                        </div>

                                                        <div class="space-y-1.5">
                                                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider">Seri / Model</label>
                                                            <input type="text" name="name" value="{{ $asset->name }}" class="w-full border border-slate-700 bg-slate-950 rounded-xl p-2.5 text-sm font-semibold text-slate-200 focus:outline-none focus:border-violet-500" required>
                                                        </div>

                                                        <div class="space-y-1.5">
                                                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider">Spesifikasi</label>
                                                            <input type="text" name="specification" value="{{ $asset->specification }}" class="w-full border border-slate-700 bg-slate-950 rounded-xl p-2.5 text-sm font-semibold text-slate-200 focus:outline-none focus:border-violet-500">
                                                        </div>

                                                        <div class="space-y-1.5">
                                                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider">Lokasi</label>
                                                            <input type="text" name="location" value="{{ $asset->location }}" class="w-full border border-slate-700 bg-slate-950 rounded-xl p-2.5 text-sm font-semibold text-slate-200 focus:outline-none focus:border-violet-500" required>
                                                        </div>

                                                        <div class="space-y-1.5">
                                                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider">Kondisi</label>
                                                            <select name="condition" class="w-full border border-slate-700 bg-slate-950 rounded-xl p-2.5 text-sm font-semibold text-slate-200 focus:outline-none focus:border-violet-500" required>
                                                                <option value="baik" @selected($asset->condition == 'baik')>Baik</option>
                                                                <option value="rusak_ringan" @selected($asset->condition == 'rusak_ringan')>Rusak Ringan</option>
                                                                <option value="rusak_berat" @selected($asset->condition == 'rusak_berat')>Rusak Berat</option>
                                                            </select>
                                                        </div>

                                                        <div class="space-y-1.5">
                                                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider">Total Stok</label>
                                                            <input type="number" name="total_stock" value="{{ $asset->total_stock }}" min="1" class="w-full border border-slate-700 bg-slate-950 rounded-xl p-2.5 text-sm font-semibold text-slate-200 focus:outline-none focus:border-violet-500" required>
                                                        </div>

                                                        <div class="space-y-1.5">
                                                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider">Stok Tersedia</label>
                                                            <input type="number" name="available_stock" value="{{ $asset->available_stock }}" min="0" class="w-full border border-slate-700 bg-slate-950 rounded-xl p-2.5 text-sm font-semibold text-slate-200 focus:outline-none focus:border-violet-500" required>
                                                            <p class="text-[10px] text-slate-400">Tidak boleh melebihi total stok.</p>
                                                        </div>
                                                    </div>

                                                    <div class="flex gap-3 pt-2">
                                                        <button type="button" @click="editOpen = false" class="flex-1 px-4 py-2.5 bg-slate-800 text-slate-300 rounded-xl text-xs font-bold hover:bg-slate-700 transition">Batal</button>
                                                        <button type="submit" class="asset-action-btn asset-action-btn--edit flex-1 px-4 py-2.5 bg-gradient-to-r from-blue-500 to-violet-600 text-white rounded-xl text-xs font-black hover:from-blue-400 hover:to-violet-500 transition">Simpan Perubahan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                        <!-- Modal Hapus Aset -->
                                        <div x-show="deleteOpen" x-cloak x-transition.opacity.duration.200ms class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm overflow-y-auto text-left">
                                            <div @click.away="deleteOpen = false" class="bg-slate-900 rounded-3xl w-full max-w-md shadow-2xl overflow-hidden my-8 border border-slate-700">
                                                <div class="bg-gradient-to-r from-rose-900 to-red-900 px-6 py-5 text-white flex items-start justify-between gap-4 border-b border-rose-800">
                                                    <div>
                                                        <h3 class="text-base font-black">Hapus Aset</h3>
                                                        <p class="text-xs text-rose-200 mt-1">{{ $asset->display_name }} — {{ $asset->asset_code }}</p>
                                                    </div>
                                                    <button type="button" @click="deleteOpen = false" class="w-8 h-8 rounded-xl bg-white/10 hover:bg-white/20 flex items-center justify-center transition" title="Tutup">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    </button>
                                                </div>

                                                <div class="p-6 space-y-4">
                                                    @if($asset->active_borrowings_count > 0)
                                                        <div class="rounded-2xl border border-rose-500/30 bg-rose-500/10 p-4 text-xs text-rose-300 space-y-1">
                                                            <p class="font-black">Aset ini belum bisa dihapus.</p>
                                                            <p>Masih ada <strong>{{ $asset->active_borrowings_count }} peminjaman aktif</strong> (menunggu disetujui, sedang dipinjam, atau terlambat). Selesaikan atau tolak peminjaman tersebut terlebih dahulu.</p>
                                                        </div>
                                                        <button type="button" @click="deleteOpen = false" class="w-full px-4 py-2.5 bg-slate-800 text-slate-300 rounded-xl text-xs font-bold hover:bg-slate-700 transition">Tutup</button>
                                                    @else
                                                        <div class="rounded-2xl border border-rose-500/30 bg-rose-500/10 p-4 text-xs text-rose-300 space-y-1">
                                                            <p class="font-black">Hapus permanen aset ini?</p>
                                                            <p>Tindakan ini tidak bisa dibatalkan. Aset akan hilang dari daftar inventaris dan katalog peminjaman.</p>
                                                            @if($asset->borrowings_count > 0 || $asset->maintenance_logs_count > 0)
                                                                <p class="pt-1">Riwayat terkait juga akan dihapus: <strong>{{ $asset->borrowings_count }} peminjaman</strong> dan <strong>{{ $asset->maintenance_logs_count }} perawatan</strong>.</p>
                                                            @endif
                                                        </div>

                                                        <form action="{{ route('admin.assets.destroy', $asset->id) }}" method="POST" class="flex gap-3">
                                                            @csrf @method('DELETE')
                                                            <button type="button" @click="deleteOpen = false" class="flex-1 px-4 py-2.5 bg-slate-800 text-slate-300 rounded-xl text-xs font-bold hover:bg-slate-700 transition">Batal</button>
                                                            <button type="submit" class="asset-action-btn asset-action-btn--delete flex-1 px-4 py-2.5 bg-gradient-to-r from-rose-500 to-red-600 text-white rounded-xl text-xs font-black hover:from-rose-400 hover:to-red-500 transition">Hapus Permanen</button>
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
                <div class="bg-slate-900 rounded-3xl border border-slate-800 px-5 py-4 flex flex-col sm:flex-row items-center justify-between gap-3" data-reveal>
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">
                        Kategori <span x-text="active + 1"></span> dari {{ $assetCategories->count() }}
                    </p>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="setSlide((active - 1 + total) % total)" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-bold transition border border-slate-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                            Sebelumnya
                        </button>
                        <button type="button" @click="setSlide((active + 1) % total)" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-blue-500 to-violet-600 hover:from-blue-400 hover:to-violet-500 text-white text-xs font-black shadow-lg shadow-violet-600/25 transition">
                            Berikutnya
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <!-- MODAL TAMBAH ASET -->
        <div x-show="createOpen" x-cloak x-transition.opacity.duration.200ms class="fixed inset-0 z-[60] flex items-start sm:items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm overflow-y-auto">
            <div @click.away="createOpen = false" class="bg-slate-900 rounded-2xl w-full max-w-sm shadow-2xl overflow-hidden my-6 border border-slate-700">
                <div class="bg-gradient-to-r from-slate-800 to-slate-900 px-4 py-3 text-white flex items-center justify-between gap-3 border-b border-slate-700">
                    <h3 class="text-sm font-black">Tambah Aset Baru</h3>
                    <button type="button" @click="createOpen = false" class="w-7 h-7 rounded-lg bg-slate-800 hover:bg-slate-700 flex items-center justify-center transition" title="Tutup">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form action="{{ route('admin.assets.store') }}" method="POST" class="p-4 space-y-2.5">
                    @csrf
                    <input type="hidden" name="form_source" value="create">

                    @if($errors->any() && old('form_source') === 'create')
                        <div class="bg-rose-500/10 border border-rose-500/20 text-rose-300 px-3 py-2 rounded-lg text-[11px] space-y-0.5">
                            @foreach($errors->all() as $error)
                                <div>• {{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <div class="space-y-1">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider">Kategori</label>
                        <input type="text" name="category_name" list="category-options" value="{{ old('category_name') }}" placeholder="Pilih / ketik kategori baru" class="w-full border border-slate-700 bg-slate-950 rounded-lg px-2.5 py-2 text-xs font-semibold text-slate-200 focus:outline-none focus:border-violet-500" required>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider">Merk</label>
                        <input type="text" name="brand" value="{{ old('brand') }}" placeholder="Contoh: Lenovo" class="w-full border border-slate-700 bg-slate-950 rounded-lg px-2.5 py-2 text-xs font-semibold text-slate-200 focus:outline-none focus:border-violet-500">
                    </div>

                    <div class="space-y-1">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider">Seri / Model</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Idea Slim 3" class="w-full border border-slate-700 bg-slate-950 rounded-lg px-2.5 py-2 text-xs font-semibold text-slate-200 focus:outline-none focus:border-violet-500" required>
                    </div>

                    <div class="space-y-1">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider">Spesifikasi</label>
                        <input type="text" name="specification" value="{{ old('specification') }}" placeholder="Contoh: RAM 8GB / SSD 512GB" class="w-full border border-slate-700 bg-slate-950 rounded-lg px-2.5 py-2 text-xs font-semibold text-slate-200 focus:outline-none focus:border-violet-500">
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <div class="space-y-1">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider">Total Stok</label>
                            <input type="number" name="total_stock" value="{{ old('total_stock', 1) }}" min="1" class="w-full border border-slate-700 bg-slate-950 rounded-lg px-2.5 py-2 text-xs font-semibold text-slate-200 focus:outline-none focus:border-violet-500" required>
                        </div>

                        <div class="space-y-1">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider">Kondisi</label>
                            <select name="condition" class="w-full border border-slate-700 bg-slate-950 rounded-lg px-2.5 py-2 text-xs font-semibold text-slate-200 focus:outline-none focus:border-violet-500" required>
                                <option value="baik" @selected(old('condition', 'baik') === 'baik')>Baik</option>
                                <option value="rusak_ringan" @selected(old('condition') === 'rusak_ringan')>Rusak Ringan</option>
                                <option value="rusak_berat" @selected(old('condition') === 'rusak_berat')>Rusak Berat</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <div class="space-y-1">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider">Kode Aset</label>
                            <input type="text" value="{{ $nextAssetCode }}" class="w-full border border-slate-700 bg-slate-800 rounded-lg px-2.5 py-2 text-xs font-mono font-bold text-slate-400" readonly tabindex="-1">
                        </div>

                        <div class="space-y-1">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider">Lokasi</label>
                            <input type="text" value="{{ $defaultLocation }}" class="w-full border border-slate-700 bg-slate-800 rounded-lg px-2.5 py-2 text-xs font-semibold text-slate-400" readonly tabindex="-1">
                        </div>
                    </div>

                    <div class="flex gap-2.5 pt-1">
                        <button type="button" @click="createOpen = false" class="flex-1 px-3 py-2 bg-slate-800 text-slate-300 rounded-lg text-xs font-bold hover:bg-slate-700 transition">Batal</button>
                        <button type="submit" class="asset-add-btn flex-1 px-3 py-2 bg-gradient-to-r from-blue-500 to-violet-600 text-white rounded-lg text-xs font-black hover:from-blue-400 hover:to-violet-500 transition">Simpan Aset</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <script>
        (() => {
            const page = document.querySelector('.asset-list-page');

            if (!page) {
                return;
            }

            const items = page.querySelectorAll('[data-reveal]');
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            if (prefersReducedMotion || !('IntersectionObserver' in window)) {
                items.forEach((item) => item.classList.add('is-revealed'));

                return;
            }

            page.classList.add('js-reveal');

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) {
                        return;
                    }

                    entry.target.classList.add('is-revealed');
                    observer.unobserve(entry.target);
                });
            }, { threshold: 0.08, rootMargin: '0px 0px -6% 0px' });

            items.forEach((item, index) => {
                item.style.setProperty('--reveal-delay', `${Math.min(index, 5) * 65}ms`);
                observer.observe(item);
            });

            window.addEventListener('beforeunload', () => observer.disconnect(), { once: true });
        })();
    </script>
</x-app-layout>