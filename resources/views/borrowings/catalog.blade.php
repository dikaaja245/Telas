<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <span class="text-[10px] font-black text-violet-300 bg-violet-500/10 border border-violet-500/25 px-3 py-1 rounded-full uppercase tracking-widest w-fit">Smart Inventory Access</span>
            <h1 class="text-2xl font-black text-white tracking-tight">Katalog Aset & Peralatan</h1>
            <p class="text-sm text-slate-400">Pilih kategori untuk melihat peralatan, kondisi, dan stok tersedia.</p>
        </div>
    </x-slot>

    <div class="space-y-8" x-data="{
        search: '',
        filter: 'all',
        isAssetVisible(asset) {
            const s = this.search.trim().toLowerCase();
            const matchesSearch = !s
                || asset.name.toLowerCase().includes(s)
                || asset.code.toLowerCase().includes(s)
                || (asset.brand && asset.brand.toLowerCase().includes(s));

            const matchesFilter =
                this.filter === 'all'
                || (this.filter === 'available' && asset.stock > 0)
                || (this.filter === 'good' && asset.condition === 'baik');

            return matchesSearch && matchesFilter;
        },
        isCategoryVisible(assets) {
            return assets.some(a => this.isAssetVisible(a));
        }
    }">
        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-300 px-6 py-4 rounded-2xl font-bold flex items-center space-x-3">
                <span>✨</span><span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Banner -->
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-900 via-slate-900 to-blue-950 border border-slate-800 p-8 shadow-2xl flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div class="pointer-events-none absolute -top-24 -right-16 w-72 h-72 bg-violet-500/10 rounded-full blur-3xl"></div>
            <div class="relative">
                <span class="bg-slate-800 text-violet-300 border border-slate-700 text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest">TELAS Smart Inventory</span>
                <h3 class="text-2xl font-black text-white mt-3">Daftar Inventaris</h3>
                <p class="text-slate-400 text-sm mt-1">Peralatan praktik, jaringan, dan perangkat pendukung sekolah.</p>
                
                <!-- Live Search & Filter Bar -->
                <div class="mt-6 flex flex-wrap gap-3">
                    <input type="text" x-model.debounce.250ms="search" placeholder="Cari aset... (nama, kode, brand)"
                        class="bg-slate-950/60 border border-slate-700 rounded-full px-5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-violet-500 focus:ring-1 focus:ring-violet-500 transition w-full md:w-72">

                    <div class="flex flex-wrap gap-2">
                        <button @click="filter = 'all'"
                            :class="filter === 'all' ? 'bg-violet-600 text-white border-violet-500 shadow-lg shadow-violet-600/20' : 'bg-slate-800 text-slate-400 border-slate-700 hover:border-violet-500/40'"
                            class="px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-widest transition border">Semua</button>
                        <button @click="filter = 'available'"
                            :class="filter === 'available' ? 'bg-violet-600 text-white border-violet-500 shadow-lg shadow-violet-600/20' : 'bg-slate-800 text-slate-400 border-slate-700 hover:border-violet-500/40'"
                            class="px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-widest transition border">Stok Tersedia</button>
                        <button @click="filter = 'good'"
                            :class="filter === 'good' ? 'bg-violet-600 text-white border-violet-500 shadow-lg shadow-violet-600/20' : 'bg-slate-800 text-slate-400 border-slate-700 hover:border-violet-500/40'"
                            class="px-4 py-2 rounded-full text-[10px] font-black uppercase tracking-widest transition border">Kondisi Baik</button>
                    </div>
                </div>
            </div>
            <div class="relative bg-slate-950/60 px-5 py-3 rounded-2xl border border-slate-800 flex items-center space-x-4">
                @if(auth()->check())
                    <div class="w-11 h-11 bg-gradient-to-br from-blue-500 to-violet-600 rounded-xl flex items-center justify-center font-black text-white shadow-lg shadow-violet-600/25">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div>
                        <div class="text-[10px] uppercase tracking-widest text-slate-400 font-black">User</div>
                        <div class="text-sm font-black text-white">{{ auth()->user()->name }}</div>
                    </div>
                @else
                    <div>
                        <div class="text-[10px] uppercase tracking-widest text-slate-400 font-black">Tamu</div>
                        <a href="{{ route('login') }}" class="text-sm font-black text-violet-300 hover:text-violet-200 hover:underline">Masuk untuk Pinjam</a>
                    </div>
                @endif
            </div>
        </div>

        <!-- KATEGORI & PILIHAN SERI -->
        <div class="space-y-6">
            @foreach($categories as $category)
                @php
                    $categoryAssetsData = $category->assets->map(fn($a) => [
                        'name' => $a->name,
                        'code' => $a->asset_code,
                        'brand' => $a->brand,
                        'stock' => $a->available_stock,
                        'condition' => $a->condition,
                    ])->toJson();
                @endphp
                @if($category->assets->isNotEmpty())
                    <div class="bg-slate-900 rounded-3xl border border-slate-800 overflow-hidden shadow-xl" x-data="{ open: false, assets: {{ $categoryAssetsData }} }" x-show="isCategoryVisible(assets)">
                        <!-- Tombol Kategori -->
                        <button @click="open = !open" class="w-full p-6 text-left flex justify-between items-center hover:bg-slate-800/40 transition cursor-pointer">
                            <div class="flex items-center space-x-4">
                                <div>
                                    <h4 class="text-xl font-black text-white tracking-wide">{{ $category->name }}</h4>
                                    <p class="text-xs text-slate-400 mt-0.5">Tersedia: <span class="text-violet-300 font-bold">{{ $category->assets->sum('available_stock') }} Unit</span></p>
                                    @php $outOfStockCount = $category->assets->where('available_stock', '<=', 0)->count(); @endphp
                                    @if($outOfStockCount > 0)
                                        <p class="text-[10px] font-bold text-violet-400 mt-0.5">{{ $outOfStockCount }} item stok habis</p>
                                    @endif
                                </div>
                            </div>
                            <div class="flex items-center space-x-3">
                                <span class="bg-slate-800 text-slate-300 border border-slate-700 text-xs font-bold px-3 py-1.5 rounded-xl">
                                    {{ $category->assets->count() }} Pilihan
                                </span>
                                <div class="w-10 h-10 rounded-xl bg-slate-950 border border-slate-800 flex items-center justify-center text-slate-400 transition-transform duration-300" :class="{ 'rotate-180': open }">
                                    ↓
                                </div>
                            </div>
                        </button>

                        <!-- Daftar Aset -->
                        <div class="grid transition-all duration-300 ease-out" :class="open ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'">
                        <div class="overflow-hidden">
                        <div :class="open ? 'border-t border-slate-800' : ''" class="p-6 pt-0 bg-slate-950/40 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($category->assets as $asset)
                                @php $outOfStock = $asset->available_stock <= 0; @endphp
                                <div x-show="isAssetVisible({ name: @js($asset->name), code: @js($asset->asset_code), brand: @js($asset->brand), stock: {{ $asset->available_stock }}, condition: @js($asset->condition) })"
                                     class="bg-slate-900 border rounded-3xl p-6 flex flex-col justify-between transition-all duration-300 group {{ $outOfStock ? 'border-slate-800/60 opacity-70' : 'border-slate-800 hover:border-violet-500/40 hover:shadow-2xl hover:shadow-violet-500/5 hover:-translate-y-1' }}">
                                    <div>
                                        <div class="flex justify-between items-start mb-3">
                                            <span class="text-[10px] font-mono font-bold bg-slate-800 text-slate-400 px-3 py-1 rounded-xl border border-slate-700">{{ $asset->asset_code }}</span>
                                            <div class="flex items-center gap-1.5">
                                                @if($outOfStock)
                                                    <span class="text-[10px] font-black uppercase tracking-wider px-2.5 py-1 rounded-xl border bg-slate-800 text-slate-400 border-slate-700">Stok Habis</span>
                                                @endif
                                                <span class="text-[10px] font-black uppercase tracking-wider px-2.5 py-1 rounded-xl border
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
                                            <p class="text-[10px] font-black uppercase tracking-widest text-violet-400 mb-1">{{ $asset->brand }}</p>
                                        @endif
                                        <h5 class="text-sm font-bold text-slate-100 transition leading-snug {{ $outOfStock ? 'text-slate-400' : 'group-hover:text-white' }}">{{ $asset->name }}</h5>
                                        @if($asset->specification)
                                            <div class="mt-1.5">
                                                <span class="text-[10px] font-bold bg-slate-800 text-violet-200 px-2 py-0.5 rounded border border-slate-700/80">{{ $asset->specification }}</span>
                                            </div>
                                        @endif
                                        <p class="text-xs text-slate-400 mt-1.5">Lokasi: <span class="text-slate-300 font-bold">{{ $asset->location }}</span></p>

                                        <div class="mt-4 rounded-2xl p-3.5 flex justify-between items-center text-xs {{ $outOfStock ? 'bg-slate-800/60 border border-slate-700' : 'bg-slate-800/80 border border-slate-700' }}">
                                            <span class="text-slate-400 font-medium">Stok:</span>
                                            <span class="font-black text-sm {{ $outOfStock ? 'text-slate-400' : 'text-violet-300' }}">{{ $asset->available_stock }} <span class="text-slate-400 font-normal">/ {{ $asset->total_stock }}</span></span>
                                        </div>
                                    </div>

                                    <div class="mt-5 pt-3 border-t border-slate-800">
                                        @if(auth()->check())
                                            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'kajur')
                                                <div class="w-full font-bold py-3 px-4 rounded-2xl text-center text-xs flex items-center justify-center space-x-2 border {{ $outOfStock ? 'bg-slate-800 text-slate-400 border-slate-700' : 'bg-blue-500/10 text-blue-300 border-blue-500/20' }}">
                                                    <span>📦</span>
                                                    <span>Stok: {{ $asset->available_stock }}</span>
                                                </div>
                                            @elseif($outOfStock)
                                                <button type="button" disabled class="w-full bg-slate-800 text-slate-400 font-bold py-3 px-4 rounded-2xl text-xs flex items-center justify-center space-x-2 border border-slate-700 cursor-not-allowed">
                                                    <span>🚫</span>
                                                    <span>Stok Habis</span>
                                                </button>
                                            @else
                                                <button x-data @click="$dispatch('open-modal', 'borrow-{{ $asset->id }}')" class="w-full bg-gradient-to-r from-blue-500 to-violet-600 hover:from-blue-400 hover:to-violet-500 text-white font-black py-3 px-4 rounded-2xl shadow-lg shadow-violet-600/25 transition-all duration-200 text-xs uppercase tracking-widest flex items-center justify-center space-x-2">
                                                    <span>🚀</span>
                                                    <span>Pinjam</span>
                                                </button>
                                            @endif
                                        @else
                                            @if($outOfStock)
                                                <button type="button" disabled class="w-full bg-slate-800 text-slate-400 font-bold py-3 px-4 rounded-2xl text-xs flex items-center justify-center space-x-2 border border-slate-700 cursor-not-allowed">
                                                    <span>🚫</span>
                                                    <span>Stok Habis</span>
                                                </button>
                                            @else
                                                <a href="{{ route('login') }}" class="w-full bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold py-3 px-4 rounded-2xl transition text-xs flex items-center justify-center space-x-2 border border-slate-700">
                                                    <span>Masuk untuk Pinjam</span>
                                                </a>
                                            @endif

                                        @endif
                                    </div>
                                </div>

                                @if(! $outOfStock)
                                <!-- Modal Form Peminjaman -->
                                <x-modal name="borrow-{{ $asset->id }}" focusable>
                                    <div class="bg-gradient-to-br from-slate-900 via-slate-900 to-blue-950 p-8 rounded-[36px] shadow-2xl text-white relative overflow-hidden border border-slate-700">
                                        <div class="absolute -top-16 -right-16 w-48 h-48 bg-violet-500/10 rounded-full blur-2xl pointer-events-none"></div>
                                        <div class="absolute -bottom-16 -left-16 w-48 h-48 bg-blue-400/10 rounded-full blur-2xl pointer-events-none"></div>

                                        <form action="{{ route('borrowings.store') }}" method="POST" enctype="multipart/form-data" class="relative z-10 space-y-5">
                                            @csrf
                                            <input type="hidden" name="asset_id" value="{{ $asset->id }}">
                                            
                                            <div class="flex items-center justify-between">
                                                <h2 class="text-2xl font-black tracking-tight text-white">Form Peminjaman Aset</h2>
                                                <div class="bg-slate-800 px-3 py-1.5 rounded-full border border-slate-700 text-[11px] font-mono font-bold text-violet-300">
                                                    {{ auth()->user()->name ?? 'Siswa' }}
                                                </div>
                                            </div>

                                            <div class="space-y-4 text-left">
                                                <!-- KODE ASET -->
                                                <div>
                                                    <label class="block text-[11px] font-black uppercase tracking-wider text-slate-400 mb-1.5">KODE ASET</label>
                                                    <div class="bg-slate-800/80 border border-slate-700 rounded-2xl px-4 py-3 text-sm text-white font-mono flex items-center justify-between">
                                                        <span>{{ $asset->asset_code }} — {{ $asset->display_name }}</span>
                                                        <span class="text-xs bg-violet-500/10 border border-violet-500/25 px-2 py-0.5 rounded-lg text-violet-300">Ready: {{ $asset->available_stock }}</span>
                                                    </div>
                                                </div>

                                                <!-- JUMLAH PINJAM & TANGGAL -->
                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-[11px] font-black uppercase tracking-wider text-slate-400 mb-1.5">JUMLAH PINJAM</label>
                                                        <div class="relative">
                                                            <input type="number" name="quantity" class="w-full bg-slate-800/80 border border-slate-700 rounded-2xl text-sm text-white placeholder-slate-400 p-3.5 focus:border-violet-400 focus:ring-2 focus:ring-violet-400/30" placeholder="1" min="1" max="{{ $asset->available_stock }}" required>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <label class="block text-[11px] font-black uppercase tracking-wider text-slate-400 mb-1.5">TANGGAL KEMBALI</label>
                                                        <div class="relative">
                                                            <input type="date" name="return_plan_date" class="w-full bg-slate-800/80 border border-slate-700 rounded-2xl text-xs text-white p-3.5 focus:border-violet-400 focus:ring-2 focus:ring-violet-400/30" required>
                                                        </div>
                                                    </div>
                                                </div>

                                                <input type="hidden" name="borrow_date" value="{{ date('Y-m-d') }}">

                                                <!-- TUJUAN PEMINJAMAN -->
                                                <div>
                                                    <label class="block text-[11px] font-black uppercase tracking-wider text-slate-400 mb-1.5">TUJUAN PEMINJAMAN</label>
                                                    <textarea name="purpose" rows="2" class="w-full bg-slate-800/80 border border-slate-700 rounded-2xl text-sm text-white placeholder-slate-400 p-3.5 focus:border-violet-400 focus:ring-2 focus:ring-violet-400/30" placeholder="Contoh: Praktikum Jaringan Komputer" required></textarea>
                                                </div>

                                                <!-- UPLOAD BUKTI FOTO -->
                                                <div x-data="{ fileName: '', previewUrl: null }">
                                                    <label class="block text-[11px] font-black uppercase tracking-wider text-slate-400 mb-1.5">UPLOAD BUKTI FOTO KONDISI AWAL PINJAM</label>
                                                    <label class="flex flex-col items-center justify-center w-full min-h-[96px] border-2 border-slate-700 border-dashed rounded-2xl cursor-pointer bg-slate-800/40 hover:bg-slate-800 transition group p-3 text-center">
                                                        <template x-if="!previewUrl">
                                                            <div class="flex flex-col items-center justify-center pt-1 pb-1">
                                                                <svg class="w-6 h-6 mb-1 text-violet-300 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                                                <p class="text-xs text-slate-300 font-medium"><span class="font-bold text-white">Klik untuk upload</span> atau seret file foto</p>
                                                                <p class="text-[10px] text-slate-400 mt-0.5">PNG, JPG atau JPEG (Maks. 2MB)</p>
                                                            </div>
                                                        </template>
                                                        <template x-if="previewUrl">
                                                            <div class="flex items-center gap-3 w-full">
                                                                <img :src="previewUrl" class="w-14 h-14 object-cover rounded-xl border border-slate-600 shadow-md flex-shrink-0">
                                                                <div class="text-left overflow-hidden">
                                                                    <p class="text-xs font-bold text-white truncate" x-text="fileName"></p>
                                                                    <p class="text-[10px] text-emerald-400 font-medium">Foto siap diunggah (Klik untuk ganti)</p>
                                                                </div>
                                                            </div>
                                                        </template>
                                                        <input type="file" name="handover_photo" accept="image/*" class="hidden" required
                                                            @change="
                                                                const file = $event.target.files[0];
                                                                if (file) {
                                                                    fileName = file.name;
                                                                    previewUrl = URL.createObjectURL(file);
                                                                }
                                                            ">
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="mt-6 flex items-center justify-end space-x-3 pt-2 border-t border-slate-800">
                                                <button type="button" x-on:click="$dispatch('close')" class="text-slate-400 font-bold text-xs hover:text-white px-4 py-2.5 transition">Batal</button>
                                                <button type="submit" class="bg-gradient-to-r from-blue-500 to-violet-600 hover:from-blue-400 hover:to-violet-500 text-white font-black text-xs px-8 py-3 rounded-2xl shadow-xl shadow-violet-600/25 transition flex items-center space-x-2 uppercase tracking-widest">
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
</x-app-layout>