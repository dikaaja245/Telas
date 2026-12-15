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
                    <h3 class="text-3xl font-black text-gray-900 mt-2">Katalog Perangkat & Seri</h3>
                    <p class="text-gray-500 text-sm mt-1">Pilih kategori untuk melihat pilihan merk, seri, dan ketersediaan unit.</p>
                </div>
                <div class="bg-white backdrop-blur-md px-5 py-3 rounded-2xl border border-gray-200/80 shadow-sm flex items-center space-x-4">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center font-bold text-white shadow-md">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div>
                        <div class="text-[10px] uppercase tracking-wider text-gray-400 font-bold">Peminjam Aktif</div>
                        <div class="text-sm font-black text-gray-900">{{ auth()->user()->name }}</div>
                    </div>
                </div>
            </div>

            <!-- KATEGORI & PILIHAN SERI (AKORDION INTERAKTIF) -->
            <div class="space-y-6">
                @foreach($categories as $category)
                    @if($category->assets->isNotEmpty())
                        <div class="bg-white/80 backdrop-blur-md rounded-3xl border border-gray-200/80 shadow-xl overflow-hidden transition-all duration-300" x-data="{ open: false }">
                            
                            <!-- Tombol Kategori (Dipencet Muncul Pilihan & Seri) -->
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
                                        <p class="text-xs text-gray-500 mt-0.5">Klik untuk melihat pilihan merk & seri — <span class="text-indigo-600 font-bold">{{ $category->assets->sum('available_stock') }} Unit Ready</span></p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <span class="bg-indigo-50 text-indigo-700 border border-indigo-100 text-xs font-bold px-3 py-1.5 rounded-xl">
                                        {{ $category->assets->count() }} Pilihan Seri
                                    </span>
                                    <div class="w-10 h-10 rounded-xl bg-gray-50 border border-gray-200 flex items-center justify-center text-gray-600 transition-transform duration-300" :class="{ 'rotate-180': open }">
                                        ↓
                                    </div>
                                </div>
                            </button>

                            <!-- Daftar Merk & Seri (Muncul Saat Dipencet) -->
                            <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="p-6 pt-0 border-t border-gray-100 bg-gray-50/50 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                                @foreach($category->assets as $asset)
                                    <div class="bg-white border border-gray-200/80 rounded-2xl p-5 flex flex-col justify-between hover:border-indigo-300 hover:shadow-md transition group">
                                        <div>
                                            <div class="flex justify-between items-start mb-2">
                                                <span class="text-[10px] font-mono font-bold bg-gray-100 text-gray-700 px-2.5 py-1 rounded-lg border border-gray-200">{{ $asset->asset_code }}</span>
                                                <span class="text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-lg border
                                                    @if($asset->condition == 'baik') bg-emerald-50 text-emerald-700 border-emerald-200
                                                    @elseif($asset->condition == 'rusak_ringan') bg-amber-50 text-amber-700 border-amber-200
                                                    @else bg-rose-50 text-rose-700 border-rose-200 @endif">
                                                    @if($asset->condition == 'baik') Baik
                                                    @elseif($asset->condition == 'rusak_ringan') Rusak Ringan
                                                    @else Rusak Berat @endif
                                                </span>
                                            </div>
                                            <h5 class="text-base font-black text-gray-900 group-hover:text-indigo-600 transition">{{ $asset->name }}</h5>
                                            <p class="text-xs text-gray-500 mt-1">Lokasi: <span class="text-gray-700 font-medium">{{ $asset->location }}</span></p>

                                            <div class="mt-4 bg-indigo-50/50 border border-indigo-100/60 rounded-xl p-3 flex justify-between items-center text-xs">
                                                <span class="text-gray-600">Stok Tersedia:</span>
                                                <span class="font-black text-indigo-600 text-sm">{{ $asset->available_stock }} <span class="text-gray-400 font-normal">/ {{ $asset->total_stock }} Unit</span></span>
                                            </div>
                                        </div>

                                        <div class="mt-5 pt-3 border-t border-gray-100">
                                            <button x-data @click="$dispatch('open-modal', 'borrow-{{ $asset->id }}')" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-4 rounded-xl shadow-md shadow-indigo-100 transition text-xs flex items-center justify-center space-x-2">
                                                <span>🚀</span>
                                                <span>Ajukan Peminjaman</span>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Modal Form Peminjaman -->
                                    <x-modal name="borrow-{{ $asset->id }}" focusable>
                                        <form action="{{ route('borrowings.store') }}" method="POST" class="p-6 bg-white text-gray-900 rounded-3xl border border-gray-100">
                                            @csrf
                                            <input type="hidden" name="asset_id" value="{{ $asset->id }}">
                                            <h2 class="text-xl font-black text-gray-900 mb-2">Form Peminjaman Aset</h2>
                                            <p class="text-xs text-indigo-600 mb-6 font-mono font-bold">{{ $asset->asset_code }} - {{ $asset->name }}</p>
                                            
                                            <div class="space-y-4 text-left">
                                                <div>
                                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Jumlah Pinjam (Max: {{ $asset->available_stock }})</label>
                                                    <input type="number" name="quantity" class="w-full bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 p-3 focus:border-indigo-500 focus:ring-indigo-500" placeholder="1" min="1" max="{{ $asset->available_stock }}" required>
                                                </div>
                                                <div class="grid grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Tgl Pinjam</label>
                                                        <input type="date" name="borrow_date" class="w-full bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-900 p-3 focus:border-indigo-500 focus:ring-indigo-500" value="{{ date('Y-m-d') }}" required>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Tgl Kembali</label>
                                                        <input type="date" name="return_plan_date" class="w-full bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-900 p-3 focus:border-indigo-500 focus:ring-indigo-500" required>
                                                    </div>
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Tujuan Peminjaman</label>
                                                    <textarea name="purpose" rows="2" class="w-full bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 p-3 focus:border-indigo-500 focus:ring-indigo-500" placeholder="Contoh: Praktikum Jaringan Komputer" required></textarea>
                                                </div>
                                            </div>

                                            <div class="mt-6 flex justify-end space-x-3">
                                                <button type="button" x-on:click="$dispatch('close')" class="text-gray-500 font-bold text-xs hover:text-gray-700 px-4 py-2">Batal</button>
                                                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs px-6 py-2.5 rounded-xl shadow-lg shadow-indigo-200 transition">Kirim Pengajuan</button>
                                            </div>
                                        </form>
                                    </x-modal>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

        </div>
    </div>
</x-app-layout>
