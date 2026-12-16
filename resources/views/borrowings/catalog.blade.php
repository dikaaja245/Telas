<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Katalog Aset & Peralatan') }}
        </h2>
    </x-slot>

    <!-- Wallpaper / Modern Bright Background -->
    <div class="py-12 min-h-screen bg-gradient-to-br from-slate-50 via-indigo-50/40 to-blue-50/60 relative overflow-hidden">
        <!-- Abstract Tech Glow Wallpaper Elements (Light Mode) -->
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-indigo-200/50 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-blue-200/50 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#00000008_1px,transparent_1px),linear-gradient(to_bottom,#00000008_1px,transparent_1px)] bg-[size:3rem_3rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_0%,#000_70%,transparent_100%)] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8 relative z-10">
            
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-4 rounded-2xl shadow-sm font-medium flex items-center space-x-3">
                    <span>✨</span><span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Modern Glassmorphism Banner (Light) -->
            <div class="bg-white/80 backdrop-blur-xl rounded-3xl p-8 border border-white/80 shadow-xl flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <span class="bg-indigo-50 text-indigo-600 border border-indigo-100 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">TELAS Smart Inventory</span>
                    <h3 class="text-3xl font-black text-gray-900 mt-2">Daftar Inventaris</h3>
                    <p class="text-gray-500 text-sm mt-1">Pilih kategori untuk melihat peralatan, kondisi, dan stok tersedia.</p>
                </div>
                <div class="bg-white backdrop-blur-md px-5 py-3 rounded-2xl border border-gray-200/80 shadow-sm flex items-center space-x-4">
                    @if(auth()->check())
                        <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center font-bold text-white shadow-md">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div>
                            <div class="text-[10px] uppercase tracking-wider text-gray-400 font-bold">User</div>
                            <div class="text-sm font-black text-gray-900">{{ auth()->user()->name }}</div>
                        </div>
                    @else
                        <div>
                            <div class="text-[10px] uppercase tracking-wider text-gray-400 font-bold">Tamu</div>
                            <a href="{{ route('login') }}" class="text-sm font-black text-indigo-600 hover:underline">Masuk untuk Pinjam</a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- KATEGORI & PILIHAN SERI (AKORDION INTERAKTIF) -->
            <div class="space-y-6">
                @foreach($categories as $category)
                    @if($category->assets->isNotEmpty())
                        <div class="bg-white/80 backdrop-blur-md rounded-3xl border border-gray-200/80 shadow-xl overflow-hidden transition-all duration-300" x-data="{ open: false }">
                            
                            <!-- Tombol Kategori -->
                            <button @click="open = !open" class="w-full p-6 text-left flex justify-between items-center hover:bg-indigo-50/30 transition cursor-pointer">
                                <div class="flex items-center space-x-4">
                                    <div class="w-14 h-14 rounded-2xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center text-2xl shadow-inner">
                                        @if(str_contains(strtolower($category->name), 'laptop')) 💻
                                        @elseif(str_contains(strtolower($category->name), 'router') || str_contains(strtolower($category->name), 'wireless')) 🛜
                                        @elseif(str_contains(strtolower($category->name), 'switch')) 🔀
                                        @elseif(str_contains(strtolower($category->name), 'kabel')) 🔌
                                        @else ⌨️ @endif
                                    </div>
                                    <div>
                                        <h4 class="text-xl font-black text-gray-900 tracking-wide">{{ $category->name }}</h4>
                                        <p class="text-xs text-gray-500 mt-0.5">Tersedia: <span class="text-indigo-600 font-bold">{{ $category->assets->sum('available_stock') }} Unit</span></p>
                                        @php $outOfStockCount = $category->assets->where('available_stock', '<=', 0)->count(); @endphp
                                        @if($outOfStockCount > 0)
                                            <p class="text-[10px] font-bold text-amber-600 mt-0.5">{{ $outOfStockCount }} item stok habis</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <span class="bg-indigo-50 text-indigo-700 border border-indigo-100 text-xs font-bold px-3 py-1.5 rounded-xl">
                                        {{ $category->assets->count() }} Pilihan
                                    </span>
                                    <div class="w-10 h-10 rounded-xl bg-gray-50 border border-gray-200 flex items-center justify-center text-gray-600 transition-transform duration-300" :class="{ 'rotate-180': open }">
                                        ↓
                                    </div>
                                </div>
                            </button>

                            <!-- Daftar Aset -->
                            <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="p-6 pt-0 border-t border-gray-100 bg-gray-50/50 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                                @foreach($category->assets as $asset)
                                    @php $outOfStock = $asset->available_stock <= 0; @endphp
                                    <div class="bg-white border rounded-2xl p-5 flex flex-col justify-between transition group {{ $outOfStock ? 'border-gray-200/60 bg-gray-50/70' : 'border-gray-200/80 hover:border-indigo-300 hover:shadow-md' }}">
                                        <div>
                                            <div class="flex justify-between items-start mb-2">
                                                <span class="text-[10px] font-mono font-bold bg-gray-100 text-gray-700 px-2.5 py-1 rounded-lg border border-gray-200">{{ $asset->asset_code }}</span>
                                                <div class="flex items-center gap-1.5">
                                                    @if($outOfStock)
                                                        <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-lg border bg-slate-200 text-slate-600 border-slate-300">Stok Habis</span>
                                                    @endif
                                                    <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-lg border
                                                        @if($asset->condition == 'baik') bg-emerald-50 text-emerald-700 border-emerald-200
                                                        @elseif($asset->condition == 'rusak_ringan') bg-amber-50 text-amber-700 border-amber-200
                                                        @else bg-rose-50 text-rose-700 border-rose-200 @endif">
                                                        @if($asset->condition == 'baik') Baik
                                                        @elseif($asset->condition == 'rusak_ringan') Rusak Ringan
                                                        @else Rusak Berat @endif
                                                    </span>
                                                </div>
                                            </div>
                                            @if($asset->brand)
                                                <p class="text-sm font-black uppercase tracking-wider text-indigo-700">{{ $asset->brand }}</p>
                                            @endif
                                            <h5 class="text-sm font-medium text-gray-400 transition mt-0.5 {{ $outOfStock ? 'text-gray-500' : 'group-hover:text-gray-500' }}">{{ $asset->name }}</h5>
                                            <p class="text-xs text-gray-500 mt-1">Lokasi: <span class="text-gray-700 font-medium font-bold">{{ $asset->location }}</span></p>

                                            <div class="mt-4 border rounded-xl p-3 flex justify-between items-center text-xs {{ $outOfStock ? 'bg-gray-100/80 border-gray-200' : 'bg-indigo-50/50 border-indigo-100/60' }}">
                                                <span class="text-gray-600">Stok:</span>
                                                <span class="font-black text-sm {{ $outOfStock ? 'text-gray-500' : 'text-indigo-600' }}">{{ $asset->available_stock }} <span class="text-gray-400 font-normal">/ {{ $asset->total_stock }}</span></span>
                                            </div>
                                        </div>

                                        <div class="mt-5 pt-3 border-t border-gray-100">
                                            @if(auth()->check())
                                                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'kajur')
                                                    <div class="w-full font-bold py-2.5 px-4 rounded-xl text-center text-xs flex items-center justify-center space-x-2 border {{ $outOfStock ? 'bg-gray-100 text-gray-500 border-gray-200' : 'bg-blue-50 text-blue-700 border-blue-100' }}">
                                                        <span>📦</span>
                                                        <span>Stok: {{ $asset->available_stock }}</span>
                                                    </div>
                                                @elseif($outOfStock)
                                                    <button type="button" disabled class="w-full bg-gray-100 text-gray-400 font-bold py-2.5 px-4 rounded-xl text-xs flex items-center justify-center space-x-2 border border-gray-200 cursor-not-allowed">
                                                        <span>🚫</span>
                                                        <span>Stok Habis</span>
                                                    </button>
                                                @else
                                                    <button x-data @click="$dispatch('open-modal', 'borrow-{{ $asset->id }}')" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-4 rounded-xl shadow-md shadow-indigo-100 transition text-xs flex items-center justify-center space-x-2">
                                                        <span>🚀</span>
                                                        <span>Pinjam</span>
                                                    </button>
                                                @endif
                                            @else
                                                @if($outOfStock)
                                                    <button type="button" disabled class="w-full bg-gray-100 text-gray-400 font-bold py-2.5 px-4 rounded-xl text-xs flex items-center justify-center space-x-2 border border-gray-200 cursor-not-allowed">
                                                        <span>🚫</span>
                                                        <span>Stok Habis</span>
                                                    </button>
                                                @else
                                                    <a href="{{ route('login') }}" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold py-2.5 px-4 rounded-xl transition text-xs flex items-center justify-center space-x-2">
                                                        <span>🔒</span>
                                                        <span>Masuk untuk Pinjam</span>
                                                    </a>
                                                @endif
                                            @endif
                                        </div>
                                    </div>


                                    @if(! $outOfStock)
                                    <!-- Modal Form Peminjaman -->
                                    <x-modal name="borrow-{{ $asset->id }}" focusable>
                                        <div class="bg-gradient-to-br from-blue-700 via-blue-800 to-indigo-900 p-8 rounded-[36px] shadow-2xl text-white relative overflow-hidden border border-blue-400/35">
                                            <!-- Glow effects -->
                                            <div class="absolute -top-16 -right-16 w-48 h-48 bg-blue-400/20 rounded-full blur-2xl pointer-events-none"></div>
                                            <div class="absolute -bottom-16 -left-16 w-48 h-48 bg-indigo-400/20 rounded-full blur-2xl pointer-events-none"></div>

                                            <form action="{{ route('borrowings.store') }}" method="POST" enctype="multipart/form-data" class="relative z-10 space-y-5">
                                                @csrf
                                                <input type="hidden" name="asset_id" value="{{ $asset->id }}">
                                                
                                                <div class="flex items-center justify-between">
                                                    <h2 class="text-2xl font-black tracking-tight text-white">Form Peminjaman Aset</h2>
                                                    <div class="bg-white/10 backdrop-blur-md px-3 py-1.5 rounded-full border border-white/20 text-[11px] font-mono font-bold text-blue-200">
                                                        {{ auth()->user()->name ?? 'Siswa' }}
                                                    </div>
                                                </div>

                                                <div class="space-y-4 text-left">
                                                    <!-- KODE ASET -->
                                                    <div>
                                                        <label class="block text-[11px] font-black uppercase tracking-wider text-blue-200 mb-1.5">KODE ASET</label>
                                                        <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl px-4 py-3 text-sm text-white font-mono flex items-center justify-between">
                                                            <span>{{ $asset->asset_code }} — {{ $asset->display_name }}</span>
                                                            <span class="text-xs bg-white/20 px-2 py-0.5 rounded-lg text-blue-100">Ready: {{ $asset->available_stock }}</span>
                                                        </div>
                                                    </div>

                                                    <!-- JUMLAH PINJAM & TANGGAL -->
                                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                        <div>
                                                            <label class="block text-[11px] font-black uppercase tracking-wider text-blue-200 mb-1.5">JUMLAH PINJAM</label>
                                                            <div class="relative">
                                                                <input type="number" name="quantity" class="w-full bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl text-sm text-white placeholder-blue-300/60 p-3.5 focus:border-white focus:ring-2 focus:ring-white/50" placeholder="1" min="1" max="{{ $asset->available_stock }}" required>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <label class="block text-[11px] font-black uppercase tracking-wider text-blue-200 mb-1.5">TANGGAL KEMBALI</label>
                                                            <div class="relative">
                                                                <input type="date" name="return_plan_date" class="w-full bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl text-xs text-white p-3.5 focus:border-white focus:ring-2 focus:ring-white/50" required>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <input type="hidden" name="borrow_date" value="{{ date('Y-m-d') }}">

                                                    <!-- TUJUAN PEMINJAMAN -->
                                                    <div>
                                                        <label class="block text-[11px] font-black uppercase tracking-wider text-blue-200 mb-1.5">TUJUAN PEMINJAMAN</label>
                                                        <textarea name="purpose" rows="2" class="w-full bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl text-sm text-white placeholder-blue-300/60 p-3.5 focus:border-white focus:ring-2 focus:ring-white/50" placeholder="Contoh: Praktikum Jaringan Komputer" required></textarea>
                                                    </div>

                                                    <!-- UPLOAD BUKTI FOTO -->
                                                    <div>
                                                        <label class="block text-[11px] font-black uppercase tracking-wider text-blue-200 mb-1.5">UPLOAD BUKTI FOTO KONDISI AWAL PINJAM</label>
                                                        <label class="flex flex-col items-center justify-center w-full h-24 border-2 border-white/20 border-dashed rounded-2xl cursor-pointer bg-white/5 hover:bg-white/10 transition group">
                                                            <div class="flex flex-col items-center justify-center pt-2 pb-3">
                                                                <svg class="w-6 h-6 mb-1 text-blue-200 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                                                <p class="text-xs text-blue-100 font-medium"><span class="font-bold text-white">Klik untuk upload</span> atau seret file foto</p>
                                                                <p class="text-[10px] text-blue-300">PNG, JPG atau JPEG (Maks. 2MB)</p>
                                                            </div>
                                                            <input type="file" name="handover_photo" accept="image/*" class="hidden" required>
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="mt-6 flex items-center justify-end space-x-3 pt-2 border-t border-white/10">
                                                    <button type="button" x-on:click="$dispatch('close')" class="text-blue-200 font-bold text-xs hover:text-white px-4 py-2.5 transition">Batal</button>
                                                    <button type="submit" class="bg-gradient-to-r from-blue-500 to-indigo-500 hover:from-blue-600 hover:to-indigo-600 text-white font-extrabold text-xs px-8 py-3 rounded-2xl shadow-xl shadow-blue-900/50 border border-blue-400/40 transition flex items-center space-x-2">
                                                        <span>Submit</span>
                                                        <span>🚀</span>
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </x-modal>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

        </div>
    </div>
</x-app-layout>
