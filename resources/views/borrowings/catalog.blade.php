<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <span class="text-[10px] font-black text-violet-300 bg-violet-500/10 border border-violet-500/25 px-3 py-1 rounded-full uppercase tracking-widest w-fit">Smart Inventory Access</span>
            <h1 class="text-2xl font-black text-white tracking-tight">Katalog Aset & Peralatan</h1>
            <p class="text-sm text-slate-400">Pilih kategori untuk melihat detail peralatan, kondisi, dan stok yang tersedia.</p>
        </div>
    </x-slot>

    <div class="catalog-page space-y-8">
        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-300 px-6 py-4 rounded-2xl font-bold flex items-center space-x-3">
                <span>✨</span><span>{{ session('success') }}</span>
            </div>
        @endif

        @if(auth()->check() && auth()->user()->role === 'siswa')
            <!-- PROFIL PEMINJAM (IDENTITY CARD) -->
            <div class="bg-slate-900 rounded-3xl border border-slate-800 p-6 sm:p-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 relative overflow-hidden shadow-xl">
                <div class="absolute top-0 right-0 w-32 h-32 bg-violet-500/5 rounded-full blur-3xl pointer-events-none"></div>
                <div class="relative z-10">
                    <span class="bg-violet-500/10 text-violet-300 text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest border border-violet-500/20">Siswa Aktif</span>
                    <h3 class="text-2xl sm:text-3xl font-black text-white mt-3 tracking-tight">{{ auth()->user()->name }}</h3>
                    <p class="text-slate-400 text-sm mt-1">Identitas terverifikasi sebagai <span class="capitalize font-bold text-violet-400">{{ auth()->user()->role }}</span></p>
                </div>
                <div class="bg-slate-950/50 rounded-2xl p-4 sm:p-6 border border-slate-800 w-full md:w-auto grid grid-cols-2 sm:grid-cols-3 gap-6 relative z-10">
                    <div class="min-w-[100px]">
                        <span class="block text-[10px] font-black text-slate-500 uppercase tracking-[0.15em]">NISN / NIP</span>
                        <span class="font-bold text-slate-100 text-sm sm:text-base block mt-1 tracking-wider">{{ auth()->user()->identifier_number ?? '-' }}</span>
                    </div>
                    <div class="min-w-[80px]">
                        <span class="block text-[10px] font-black text-slate-500 uppercase tracking-[0.15em]">Kelas</span>
                        <span class="font-bold text-slate-100 text-sm sm:text-base block mt-1 tracking-wider">{{ auth()->user()->kelas ?? '-' }}</span>
                    </div>
                    <div class="col-span-2 sm:col-span-1 min-w-[120px]">
                        <span class="block text-[10px] font-black text-slate-500 uppercase tracking-[0.15em]">Jurusan</span>
                        <span class="font-bold text-slate-100 text-sm sm:text-base block mt-1 truncate">{{ auth()->user()->jurusan ?? '-' }}</span>
                    </div>
                </div>
            </div>
        @endif

        <!-- Banner -->
        <div class="catalog-banner relative overflow-hidden rounded-3xl bg-[#2F4156] border border-[#C8D9E6] p-8 shadow-2xl flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div class="pointer-events-none absolute -top-24 -right-16 w-72 h-72 bg-[#567C8D]/20 rounded-full blur-3xl"></div>
            <div class="relative">
                <span class="bg-[#C8D9E6] text-[#2F4156] border border-[#567C8D] text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest">TELAS Smart Inventory</span>
                <h3 class="text-2xl font-black text-white mt-3">Daftar Inventaris</h3>
                <p class="text-[#C8D9E6] text-sm mt-1">Peralatan praktik, jaringan, dan perangkat pendukung sekolah.</p>
            </div>
            <div class="relative bg-white/10 px-5 py-3 rounded-2xl border border-[#C8D9E6] flex items-center space-x-4">
                @if(auth()->check())
                    <div class="w-11 h-11 bg-[#567C8D] rounded-xl flex items-center justify-center font-black text-white shadow-lg">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div>
                        <div class="text-[10px] uppercase tracking-widest text-[#C8D9E6] font-black">User</div>
                        <div class="text-sm font-black text-white">{{ auth()->user()->name }}</div>
                    </div>
                @else
                    <div>
                        <div class="text-[10px] uppercase tracking-widest text-[#C8D9E6] font-black">Tamu</div>
                        <a href="{{ route('login') }}" class="text-sm font-black text-white hover:text-[#C8D9E6] hover:underline">Masuk untuk Pinjam</a>
                    </div>
                @endif
            </div>
        </div>

        <!-- PENCARIAN ASET -->
        <div class="relative z-30 bg-slate-900 rounded-3xl border border-slate-800 p-4 sm:p-5 shadow-xl">
            <form action="{{ route('borrowings.catalog') }}" method="GET" class="flex flex-col sm:flex-row gap-3"
                x-data="catalogSearch({ endpoint: '{{ route('borrowings.catalog.suggestions') }}', initialQuery: @js($search) })"
                @click.outside="close()">
                @if($selectedCategoryId !== null && $selectedCategoryId !== '')
                    <input type="hidden" name="category" value="{{ $selectedCategoryId }}">
                @endif
                <label for="catalog-search" class="sr-only">Cari aset</label>
                <div class="relative flex-1 group">
                    <span class="pointer-events-none absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 group-focus-within:text-violet-300 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                    </span>
                    <input id="catalog-search" type="search" name="search" value="{{ $search }}" x-model="query"
                        @input="onInput($event.target.value)" @keydown="onKeydown($event)" @focus="onFocus()"
                        placeholder="Cari nama aset, kode, merek, atau kategori..." autocomplete="off"
                        role="combobox" aria-autocomplete="list" aria-controls="catalog-search-results"
                        :aria-expanded="open ? 'true' : 'false'"
                        class="w-full bg-slate-950 border border-slate-700 rounded-2xl py-3.5 pl-12 pr-4 text-sm font-semibold text-slate-100 placeholder-slate-500 focus:outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20 transition-all">

                    <div x-show="open" x-cloak x-transition.opacity.duration.150ms id="catalog-search-results" role="listbox" aria-label="Rekomendasi aset" class="catalog-search-dropdown absolute left-0 right-0 top-full mt-2 z-50">
                        <div x-show="loading" class="flex items-center gap-3 px-4 py-3.5 text-xs font-bold text-slate-400">
                            <span class="catalog-search-spinner" aria-hidden="true"></span>
                            <span>Mencari aset...</span>
                        </div>

                        <template x-if="!loading && searched && suggestions.length === 0">
                            <div class="px-4 py-5 text-center">
                                <p class="text-sm font-black text-slate-100">Barang tidak ditemukan</p>
                                <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci lain.</p>
                            </div>
                        </template>

                        <template x-if="!loading && suggestions.length > 0">
                            <ul class="max-h-80 overflow-y-auto py-1.5">
                                <template x-for="(suggestion, index) in suggestions" :key="suggestion.id">
                                    <li role="option" :aria-selected="activeIndex === index ? 'true' : 'false'">
                                        <button type="button" @click="selectSuggestion(suggestion)" @mouseenter="activeIndex = index"
                                            :data-suggestion-index="index" :class="{ 'is-active': activeIndex === index }"
                                            class="catalog-search-option w-full text-left px-4 py-3 flex items-center gap-3">
                                            <span class="w-9 h-9 shrink-0 rounded-xl bg-violet-500/10 border border-violet-500/25 text-violet-300 flex items-center justify-center">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                            </span>
                                            <span class="min-w-0 flex-1">
                                                <span class="block text-sm font-bold text-slate-100 truncate" x-html="highlight(suggestion.name, resultsTerm)"></span>
                                                <span class="block text-[11px] text-slate-400 mt-0.5 truncate">
                                                    <span x-text="suggestion.asset_code"></span> · <span x-text="suggestion.category"></span><template x-if="suggestion.location"><span> · <span x-text="suggestion.location"></span></span></template>
                                                </span>
                                            </span>
                                            <span class="shrink-0 text-[10px] font-black uppercase tracking-wider px-2.5 py-1 rounded-lg border"
                                                :class="suggestion.available_stock > 0 ? 'bg-emerald-500/10 text-emerald-300 border-emerald-500/25' : 'bg-slate-800 text-slate-400 border-slate-700'">
                                                <span x-text="suggestion.available_stock > 0 ? 'Stok ' + suggestion.available_stock : 'Stok habis'"></span>
                                            </span>
                                        </button>
                                    </li>
                                </template>
                            </ul>
                        </template>

                        <div x-show="!loading && suggestions.length > 0" class="hidden sm:flex items-center justify-between px-4 py-2 border-t border-slate-800/80 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                            <span>Gunakan ↑ ↓ untuk memilih</span>
                            <span>Enter untuk membuka</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" class="catalog-borrow-btn inline-flex flex-1 sm:flex-none items-center justify-center gap-2 bg-gradient-to-r from-blue-500 to-violet-600 hover:from-blue-400 hover:to-violet-500 text-white font-black px-6 py-3.5 rounded-2xl text-xs uppercase tracking-widest shadow-lg shadow-violet-600/25 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                        <span>Cari</span>
                    </button>
                    @if($search !== '')
                        <a href="{{ route('borrowings.catalog') }}" class="inline-flex items-center justify-center px-4 py-3.5 rounded-2xl border border-slate-700 bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white text-xs font-black uppercase tracking-widest transition-all">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
            @if($search !== '')
                <p class="mt-3 text-xs text-slate-400">
                    Ditemukan <span class="text-violet-300 font-black">{{ $categories->sum(fn ($category) => $category->assets->count()) }} aset</span>
                    dari pencarian <span class="text-white font-bold">&ldquo;{{ $search }}&rdquo;</span>.
                </p>
            @endif
        </div>

        <!-- FILTER KATEGORI CEPAT -->
        <div class="bg-slate-900 rounded-3xl border border-slate-800 p-4 sm:p-5 shadow-xl">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
                <p class="text-[10px] font-black uppercase tracking-[0.18em] text-slate-400">Filter Kategori</p>
                @if($selectedCategoryId !== null && $selectedCategoryId !== '')
                    <a href="{{ route('borrowings.catalog', array_filter(['search' => $search])) }}"
                       class="text-[10px] font-black uppercase tracking-wider text-violet-300 hover:text-violet-200 hover:underline">
                        Hapus Filter
                    </a>
                @endif
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('borrowings.catalog', array_filter(['search' => $search])) }}"
                   class="px-4 py-2 rounded-xl text-xs font-bold border transition-all {{ $selectedCategoryId === null || $selectedCategoryId === '' ? 'bg-gradient-to-r from-blue-500 to-violet-600 text-white border-transparent shadow-md shadow-violet-600/25' : 'bg-slate-950 text-slate-300 border-slate-700 hover:border-violet-500/50 hover:text-white' }}">
                    Semua Kategori
                </a>
                @foreach($filterCategories as $filterCategory)
                    <a href="{{ route('borrowings.catalog', array_filter(['search' => $search, 'category' => $filterCategory->id])) }}"
                       class="px-4 py-2 rounded-xl text-xs font-bold border transition-all {{ (string) $selectedCategoryId === (string) $filterCategory->id ? 'bg-gradient-to-r from-blue-500 to-violet-600 text-white border-transparent shadow-md shadow-violet-600/25' : 'bg-slate-950 text-slate-300 border-slate-700 hover:border-violet-500/50 hover:text-white' }}">
                        {{ $filterCategory->name }}
                        <span class="ml-1 opacity-70">({{ $filterCategory->assets_count }})</span>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- KATEGORI & PILIHAN SERI -->
        <div class="space-y-6">
            <!-- Mobile Category Tabs -->
            <div class="md:hidden -mx-1">
                <div class="flex gap-2 overflow-x-auto pb-2 px-1 scrollbar-hide">
                    <button type="button" @click="$store.catFilter.selected = 'all'"
                        :class="$store.catFilter.selected === 'all' ? 'bg-[#2563EB] text-white' : 'bg-[#F1F5F9] text-[#0F172A]'"
                        class="shrink-0 px-4 py-2 rounded-full text-xs font-bold transition whitespace-nowrap">
                        Semua
                    </button>
                    @foreach($categories as $cat)
                        @if($cat->assets->isNotEmpty())
                            <button type="button" @click="$store.catFilter.selected = '{{ $cat->id }}'"
                                :class="$store.catFilter.selected === '{{ $cat->id }}' ? 'bg-[#2563EB] text-white' : 'bg-[#F1F5F9] text-[#0F172A]'"
                                class="shrink-0 px-4 py-2 rounded-full text-xs font-bold transition whitespace-nowrap">
                                {{ $cat->name }} ({{ $cat->assets->count() }})
                            </button>
                        @endif
                    @endforeach
                </div>
            </div>

            @if($categories->isEmpty())
                <div class="bg-slate-900 rounded-3xl border border-slate-800 p-10 text-center shadow-xl">
                    <div class="w-16 h-16 rounded-2xl bg-slate-800 border border-slate-700 text-violet-300 flex items-center justify-center mx-auto">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                    </div>
                    <h3 class="mt-4 text-lg font-black text-white">{{ $search !== '' ? 'Aset tidak ditemukan' : 'Belum ada aset tersedia' }}</h3>
                    <p class="text-sm text-slate-400 mt-1">
                        @if($search !== '')
                            Tidak ada aset yang cocok dengan kata kunci <span class="font-bold text-slate-300">&ldquo;{{ $search }}&rdquo;</span>. Coba gunakan kata kunci lain atau reset pencarian.
                        @else
                            Daftar inventaris belum memiliki aset yang dapat ditampilkan.
                        @endif
                    </p>
                    @if($search !== '')
                        <a href="{{ route('borrowings.catalog') }}" class="mt-5 inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-slate-700 bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white text-xs font-black uppercase tracking-wider transition">
                            Lihat Semua Aset
                        </a>
                    @endif
                </div>
            @endif
            @foreach($categories as $category)
                @if($category->assets->isNotEmpty())
                    <div class="catalog-category bg-slate-900 rounded-lg border border-slate-800 overflow-hidden shadow-xl" x-data="{ open: {{ $search !== '' ? 'true' : 'false' }} }" x-effect="open = ({{ $search !== '' ? 'true' : 'false' }}) || ($store.catAccordion.openId === '{{ $category->id }}')" x-show="$store.catFilter.selected === 'all' || $store.catFilter.selected === '{{ $category->id }}'" :class="open ? 'is-open' : ''" data-reveal>
                        <!-- Tombol Kategori -->
                        <button @click="open = !open; if (open) { $store.catAccordion.openId = '{{ $category->id }}' }" class="catalog-toggle w-full px-4 py-2.5 text-left flex justify-between items-center hover:bg-slate-800/40 transition cursor-pointer">
                            <div class="flex items-center space-x-4">
                                <div>
                                    <h4 class="text-base font-black text-white tracking-wide m-0">{{ $category->name }}</h4>
                                    <p class="text-[11px] text-slate-400 leading-tight m-0">Tersedia: <span class="text-violet-300 font-bold">{{ $category->assets->sum('available_stock') }} Unit</span></p>
                                    @php $outOfStockCount = $category->assets->where('available_stock', '<=', 0)->count(); @endphp
                                    @if($outOfStockCount > 0)
                                        <p class="text-[10px] font-bold text-violet-400 leading-tight m-0">{{ $outOfStockCount }} item stok habis</p>
                                    @endif
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="bg-slate-800 text-slate-300 border border-slate-700 text-[10px] font-bold px-2.5 py-0.5 rounded-md">
                                    {{ $category->assets->count() }} Pilihan
                                </span>
                                <div class="catalog-toggle-icon w-7 h-7 rounded-md bg-slate-950 border border-slate-800 flex items-center justify-center text-slate-400 text-xs transition-transform duration-300" :class="{ 'rotate-180': open }">
                                    ↓
                                </div>
                            </div>
                        </button>

                        <!-- Daftar Aset -->
                        <div class="grid transition-all duration-300 ease-out" :class="open ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'">
                        <div class="overflow-hidden">
                        <div :class="open ? 'border-t border-slate-800' : ''" class="p-5 pt-0 bg-slate-950/40 grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 gap-2 sm:gap-4">
                            @foreach($category->assets as $asset)
                                @php $outOfStock = $asset->available_stock <= 0; @endphp
                                <div id="asset-{{ $asset->id }}" class="catalog-asset-card scroll-mt-24 bg-slate-900 border rounded-lg p-4 flex flex-col justify-between transition-all duration-300 group {{ $outOfStock ? 'border-slate-800/60 opacity-70' : 'border-slate-800 hover:border-violet-500/40 hover:shadow-xl hover:shadow-violet-500/5 hover:-translate-y-1' }}" style="--card-delay: {{ min($loop->index, 9) * 50 }}ms">
                                    <div class="flex-1">
                                        <div class="flex justify-between items-start mb-2">
                                            <span class="text-[10px] font-mono font-bold bg-slate-800 text-slate-400 px-2 py-0.5 rounded-md border border-slate-700">{{ $asset->asset_code }}</span>
                                            <div class="flex items-center gap-1">
                                                @if($outOfStock)
                                                    <span class="text-[9px] font-black uppercase tracking-wider px-2 py-0.5 rounded-md border bg-slate-800 text-slate-400 border-slate-700">Stok Habis</span>
                                                @endif
                                                <span class="text-[9px] font-black uppercase tracking-wider px-2 py-0.5 rounded-md border
                                                    @if($asset->condition == 'baik') bg-emerald-500/10 text-emerald-400 border-emerald-500/20
                                                    @elseif($asset->condition == 'rusak_ringan') bg-violet-500/10 text-violet-300 border-violet-500/25
                                                    @else bg-rose-500/10 text-rose-400 border-rose-500/20 @endif">
                                                    @if($asset->condition == 'baik') Baik
                                                    @elseif($asset->condition == 'rusak_ringan') Rusak Ringan
                                                    @else Rusak Berat @endif
                                                </span>
                                            </div>
                                        </div>
                                        @if($asset->brand)
                                            <p class="text-[10px] font-black uppercase tracking-widest text-violet-400 mb-0.5">{{ $asset->brand }}</p>
                                        @endif
                                        <h5 class="text-xs font-bold text-slate-100 transition leading-snug {{ $outOfStock ? 'text-slate-400' : 'group-hover:text-white' }}">{{ $asset->name }}</h5>
                                        @if($asset->specification)
                                            <div class="mt-1">
                                                <span class="text-[10px] font-bold bg-slate-800/50 text-slate-400 px-2 py-0.5 rounded border border-slate-700/50">{{ $asset->specification }}</span>
                                            </div>
                                        @endif
                                        <p class="text-[11px] text-slate-400 mt-1">Lokasi: <span class="text-slate-300 font-bold">{{ $asset->location }}</span></p>
                                    </div>

                                    <div class="mt-4">
                                        <div class="rounded-md p-2.5 mb-3 flex justify-between items-center text-xs bg-slate-800/40 border border-slate-800">
                                            <span class="text-slate-400 font-medium">Stok:</span>
                                            <span class="font-black text-xs {{ $outOfStock ? 'text-slate-500' : 'text-violet-300' }}">{{ $asset->available_stock }} <span class="text-slate-500 font-normal">/ {{ $asset->total_stock }}</span></span>
                                        </div>
                                        
                                        <div class="pt-2.5 border-t border-slate-800">
                                        @if(auth()->check())
                                            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'kajur')
                                                <div class="w-full font-bold py-2.5 px-3 rounded-md text-center text-xs flex items-center justify-center space-x-2 border {{ $outOfStock ? 'bg-slate-800 text-slate-400 border-slate-700' : 'bg-blue-500/10 text-blue-300 border-blue-500/20' }}">
                                                    <span>📦</span>
                                                    <span>Stok: {{ $asset->available_stock }}</span>
                                                </div>
                                            @elseif($outOfStock)
                                                <button type="button" disabled class="w-full bg-slate-800 text-slate-400 font-bold py-2.5 px-3 rounded-md text-xs flex items-center justify-center space-x-2 border border-slate-700 cursor-not-allowed">
                                                    <span>🚫</span>
                                                    <span>Stok Habis</span>
                                                </button>
                                            @else
                                                <button x-data @click="$dispatch('open-modal', 'borrow-{{ $asset->id }}')" class="catalog-borrow-btn w-full bg-gradient-to-r from-blue-500 to-violet-600 hover:from-blue-400 hover:to-violet-500 text-white font-black py-2.5 px-3 rounded-md shadow-md shadow-violet-600/20 transition-all duration-200 text-xs uppercase tracking-widest flex items-center justify-center space-x-2">
                                                    <span>🚀</span>
                                                    <span>Pinjam</span>
                                                </button>
                                            @endif
                                        @else
                                            @if($outOfStock)
                                                <button type="button" disabled class="w-full bg-slate-800 text-slate-400 font-bold py-2.5 px-3 rounded-md text-xs flex items-center justify-center space-x-2 border border-slate-700 cursor-not-allowed">
                                                    <span>🚫</span>
                                                    <span>Stok Habis</span>
                                                </button>
                                            @else
                                                <a href="{{ route('login') }}" class="catalog-borrow-btn w-full bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold py-2.5 px-3 rounded-md transition text-xs flex items-center justify-center space-x-2 border border-slate-700">
                                                    <span>Masuk untuk Pinjam</span>
                                                </a>
                                            @endif

                                        @endif
                                    </div>
                                </div>
                                </div>

                                @if(! $outOfStock)
                                <!-- Modal Form Peminjaman -->
                                <x-modal name="borrow-{{ $asset->id }}" focusable>
                                    <div class="borrow-form-modal bg-gradient-to-br from-slate-900 via-slate-900 to-blue-950 p-4 sm:p-6 rounded-[28px] shadow-2xl text-white relative overflow-hidden border border-slate-700 max-h-[90vh] flex flex-col">
                                        <div class="absolute -top-8 -right-8 w-32 h-32 bg-violet-500/10 rounded-full blur-2xl pointer-events-none"></div>
                                        <div class="absolute -bottom-8 -left-8 w-32 h-32 bg-blue-400/10 rounded-full blur-2xl pointer-events-none"></div>

                                        <form action="{{ route('borrowings.store') }}" method="POST" enctype="multipart/form-data" class="relative z-10 flex-1 space-y-3 overflow-y-auto pr-2">
                                            @csrf
                                            <input type="hidden" name="asset_id" value="{{ $asset->id }}">
                                            
                                            <div class="flex items-center justify-between">
                                                <h2 class="text-lg font-black tracking-tight text-white">Form Peminjaman Aset</h2>
                                                <div class="borrow-box-alt bg-slate-800 px-2 py-1 rounded-full border border-slate-700 text-[10px] font-mono font-bold text-violet-300">
                                                    {{ auth()->user()->name ?? 'Siswa' }}
                                                </div>
                                            </div>

                                            <div class="space-y-3 text-left">
                                                <!-- KODE ASET -->
                                                <div>
                                                    <label class="block text-[10px] font-black uppercase tracking-wider text-slate-400 mb-1">KODE ASET</label>
                                                    <div class="borrow-box-alt bg-slate-800/80 border border-slate-700 rounded-2xl px-3 py-2 text-xs text-white font-mono flex items-center justify-between">
                                                        <span>{{ $asset->asset_code }} — {{ $asset->display_name }}</span>
                                                        <span class="text-xs bg-violet-500/10 border border-violet-500/25 px-2 py-0.5 rounded-lg text-violet-300">Ready: {{ $asset->available_stock }}</span>
                                                    </div>
                                                </div>

                                                <!-- JUMLAH PINJAM & TANGGAL -->
                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                                    <div>
                                                        <label class="block text-[10px] font-black uppercase tracking-wider text-slate-400 mb-1">JUMLAH PINJAM</label>
                                                        <div class="relative">
                                                            <input type="number" name="quantity" class="w-full bg-slate-800/80 border border-slate-700 rounded-2xl text-xs text-white placeholder-slate-400 p-3 focus:border-violet-400 focus:ring-2 focus:ring-violet-400/30" placeholder="1" min="1" max="{{ $asset->available_stock }}" required>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <label class="block text-[10px] font-black uppercase tracking-wider text-slate-400 mb-1">TANGGAL KEMBALI</label>
                                                        <div class="relative">
                                                            <input type="date" name="return_plan_date" class="w-full bg-slate-800/80 border border-slate-700 rounded-2xl text-xs text-white p-3 focus:border-violet-400 focus:ring-2 focus:ring-violet-400/30" required>
                                                        </div>
                                                    </div>
                                                </div>

                                                <input type="hidden" name="borrow_date" value="{{ date('Y-m-d') }}">

                                                <!-- TUJUAN PEMINJAMAN -->
                                                <div>
                                                    <label class="block text-[10px] font-black uppercase tracking-wider text-slate-400 mb-1">TUJUAN PEMINJAMAN</label>
                                                    <textarea name="purpose" rows="2" class="w-full bg-slate-800/80 border border-slate-700 rounded-2xl text-xs text-white placeholder-slate-400 p-3 focus:border-violet-400 focus:ring-2 focus:ring-violet-400/30" placeholder="Contoh: Praktikum Jaringan Komputer" required></textarea>
                                                </div>

                                                <!-- UPLOAD BUKTI FOTO -->
                                                <div>
                                                    <label class="block text-[10px] font-black uppercase tracking-wider text-slate-400 mb-1">UPLOAD BUKTI FOTO KONDISI AWAL PINJAM</label>
                                                    <label class="borrow-dropzone flex flex-col items-center justify-center w-full h-20 border-2 border-slate-700 border-dashed rounded-2xl cursor-pointer bg-slate-800/40 hover:bg-slate-800 transition group">
                                                        <div class="flex flex-col items-center justify-center pt-1 pb-2">
                                                            <svg class="w-5 h-5 mb-1 text-violet-300 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                                            <p class="text-xs text-slate-300 font-medium"><span class="font-bold text-white">Klik untuk upload</span> atau seret file foto</p>
                                                            <p class="text-[9px] text-slate-400">PNG, JPG atau JPEG (Maks. 2MB)</p>
                                                        </div>
                                                        <input type="file" name="handover_photo" accept="image/*" class="hidden" required>
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="borrow-divider mt-4 flex items-center justify-end space-x-2 pt-1 border-t border-slate-800">
                                                <button type="button" x-on:click="$dispatch('close')" class="borrow-btn-cancel text-slate-400 font-bold text-xs hover:text-white px-3 py-2 transition">Batal</button>
                                                <button type="submit" class="catalog-borrow-btn bg-gradient-to-r from-blue-500 to-violet-600 hover:from-blue-400 hover:to-violet-500 text-white font-black text-xs px-6 py-2.5 rounded-2xl shadow-xl shadow-violet-600/25 transition flex items-center space-x-2 uppercase tracking-widest">
                                                    <span>Submit</span>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </x-modal>
                                @endif
                            @endforeach
                        </div>
                        </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>

<style>
.scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
.scrollbar-hide::-webkit-scrollbar { display: none; }
@media (max-width: 639px) {
    .catalog-asset-card { padding: 0.6rem; }
    .catalog-asset-card h5 { font-size: 0.7rem; }
    .catalog-asset-card .text-\[10px\] { font-size: 0.6rem; }
    .catalog-asset-card .text-\[11px\] { font-size: 0.65rem; }
    .catalog-asset-card .text-\[9px\] { font-size: 0.55rem; }
}
</style>
<script>
document.addEventListener('alpine:init', () => {
    Alpine.store('catFilter', { selected: 'all' });
    Alpine.store('catAccordion', { openId: null });
});
</script>
</x-app-layout>