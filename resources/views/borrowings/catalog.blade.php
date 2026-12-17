<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-[#0F172A] leading-tight">
            {{ __('Katalog Aset & Peralatan') }}
        </h2>
    </x-slot>

    <!-- Main Container with #FFFFFF background and #F8FAFC card areas -->
    <div class="py-8 min-h-screen bg-[#FFFFFF] relative overflow-hidden">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6 relative z-10">
            
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-4 rounded-xl shadow-sm font-medium flex items-center space-x-3">
                    <span>✨</span><span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Banner Card -->
            <div class="bg-[#F8FAFC] rounded-2xl p-6 sm:p-8 border border-[#E2E8F0] shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <span class="bg-blue-50 text-[#1E40AF] border border-blue-200 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">TELAS Smart Inventory</span>
                    <h3 class="text-3xl font-black text-[#0F172A] mt-2">Daftar Inventaris</h3>
                    <p class="text-[#0F172A]/70 text-sm mt-1">Pilih kategori untuk melihat peralatan, kondisi, dan stok tersedia.</p>
                </div>
                <div class="bg-white px-5 py-3 rounded-xl border border-[#E2E8F0] shadow-sm flex items-center space-x-4">
                    @if(auth()->check())
                        <div class="w-10 h-10 bg-[#1E40AF] rounded-lg flex items-center justify-center font-bold text-white shadow-sm">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div>
                            <div class="text-[10px] uppercase tracking-wider text-[#0F172A]/60 font-bold">User</div>
                            <div class="text-sm font-black text-[#0F172A]">{{ auth()->user()->name }}</div>
                        </div>
                    @else
                        <div>
                            <div class="text-[10px] uppercase tracking-wider text-[#0F172A]/60 font-bold">Tamu</div>
                            <a href="{{ route('login') }}" class="text-sm font-black text-[#2563EB] hover:underline">Masuk untuk Pinjam</a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- KATEGORI & PILIHAN SERI -->
            <div class="space-y-4">
                @foreach($categories as $category)
                    @if($category->assets->isNotEmpty())
                        <div class="bg-[#F8FAFC] rounded-2xl border border-[#E2E8F0] shadow-sm overflow-hidden transition-all duration-200" x-data="{ open: false }">
                            
                            <!-- Tombol Kategori -->
                            <button @click="open = !open" class="w-full p-6 text-left flex justify-between items-center hover:bg-[#FFFFFF] transition cursor-pointer">
                                <div class="flex items-center space-x-4">
                                    <div class="w-14 h-14 rounded-xl bg-white border border-[#E2E8F0] text-[#1E40AF] flex items-center justify-center text-2xl shadow-xs">
                                        @if(str_contains(strtolower($category->name), 'laptop')) 💻
                                        @elseif(str_contains(strtolower($category->name), 'router') || str_contains(strtolower($category->name), 'wireless')) 🛜
                                        @elseif(str_contains(strtolower($category->name), 'switch')) 🔀
                                        @elseif(str_contains(strtolower($category->name), 'kabel')) 🔌
                                        @else ⌨️ @endif
                                    </div>
                                    <div>
                                        <h4 class="text-xl font-bold text-[#0F172A] tracking-wide">{{ $category->name }}</h4>
                                        <p class="text-xs text-[#0F172A]/70 mt-0.5">Tersedia: <span class="text-[#2563EB] font-bold">{{ $category->assets->sum('available_stock') }} Unit</span></p>
                                        @php $outOfStockCount = $category->assets->where('available_stock', '<=', 0)->count(); @endphp
                                        @if($outOfStockCount > 0)
                                            <p class="text-[10px] font-bold text-amber-600 mt-0.5">{{ $outOfStockCount }} item stok habis</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <span class="bg-blue-50 text-[#1E40AF] border border-blue-200 text-xs font-bold px-3 py-1.5 rounded-lg">
                                        {{ $category->assets->count() }} Pilihan
                                    </span>
                                    <div class="w-9 h-9 rounded-lg bg-white border border-[#E2E8F0] flex items-center justify-center text-[#0F172A] transition-transform duration-200" :class="{ 'rotate-180': open }">
                                        ↓
                                    </div>
                                </div>
                            </button>

                            <!-- Daftar Aset -->
                            <div x-show="open" x-transition class="p-6 pt-0 border-t border-[#E2E8F0] bg-[#FFFFFF] grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                                @foreach($category->assets as $asset)
                                    @php $outOfStock = $asset->available_stock <= 0; @endphp
                                    <div class="bg-[#F8FAFC] border rounded-xl p-5 flex flex-col justify-between transition group {{ $outOfStock ? 'border-[#E2E8F0]/60 opacity-75' : 'border-[#E2E8F0] hover:border-[#2563EB] hover:shadow-sm' }}">
                                        <div>
                                            <div class="flex justify-between items-start mb-3">
                                                <span class="text-[10px] font-mono font-bold bg-white text-[#0F172A] px-2.5 py-1 rounded-md border border-[#E2E8F0]">{{ $asset->asset_code }}</span>
                                                <div class="flex items-center gap-1.5">
                                                    @if($outOfStock)
                                                        <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-md border bg-slate-100 text-slate-600 border-slate-300">Stok Habis</span>
                                                    @endif
                                                    <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-md border
                                                        @if($asset->condition == 'baik') bg-emerald-50 text-emerald-700 border-emerald-200
                                                        @elseif($asset->condition == 'rusak_ringan') bg-amber-50 text-amber-700 border-amber-200
                                                        @else bg-rose-50 text-rose-700 border-rose-200 @endif">
                                                        @if($asset->condition == 'baik') Baik
                                                        @elseif($asset->condition == 'rusak_ringan') Rusak Ringan
                                                        @else Rusak Berat @endif
                                                    </span>
                                                </div>
                                            </div>
                                            @php
                                                $asset_brand = $asset->brand;
                                                $asset_seri = $asset->name;
                                                if (empty($asset_brand) && !empty($asset_seri)) {
                                                    $asset_parts = preg_split('/\s+/', $asset_seri, 2, PREG_SPLIT_NO_EMPTY);
                                                    if (count($asset_parts) >= 2) {
                                                        $asset_brand = $asset_parts[0];
                                                        $asset_seri = $asset_parts[1];
                                                    }
                                                }
                                            @endphp
                                            @if($asset_brand)
                                                <p class="text-sm font-bold uppercase tracking-wide text-[#1E40AF]">{{ $asset_brand }}{{ $asset_seri && $asset_seri !== $asset_brand ? ' '.e($asset_seri) : '' }}</p>
                                            @elseif($asset_seri)
                                                <p class="text-sm font-bold uppercase tracking-wide text-[#1E40AF]">{{ $asset_seri }}</p>
                                            @endif
                                            <p class="text-xs text-[#0F172A]/70 mt-1">Lokasi: <span class="text-[#0F172A] font-semibold">{{ $asset->location }}</span></p>

                                            <div class="mt-4 border rounded-lg p-3 flex justify-between items-center text-xs {{ $outOfStock ? 'bg-slate-100 border-[#E2E8F0]' : 'bg-white border-[#E2E8F0]' }}">
                                                <span class="text-[#0F172A]/70">Stok:</span>
                                                <span class="font-bold text-sm {{ $outOfStock ? 'text-slate-500' : 'text-[#2563EB]' }}">{{ $asset->available_stock }} <span class="text-[#0F172A]/40 font-normal">/ {{ $asset->total_stock }}</span></span>
                                            </div>
                                        </div>

                                        <div class="mt-5 pt-3 border-t border-[#E2E8F0]">
                                            @if(auth()->check())
                                                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'kajur')
                                                    <div class="w-full font-bold py-2.5 px-4 rounded-lg text-center text-xs flex items-center justify-center space-x-2 border bg-white text-[#1E40AF] border-[#E2E8F0]">
                                                        <span>📦</span>
                                                        <span>Stok: {{ $asset->available_stock }}</span>
                                                    </div>
                                                @elseif($outOfStock)
                                                    <button type="button" disabled class="w-full bg-slate-100 text-slate-400 font-bold py-2.5 px-4 rounded-lg text-xs flex items-center justify-center space-x-2 border border-slate-200 cursor-not-allowed">
                                                        <span>🚫</span>
                                                        <span>Stok Habis</span>
                                                    </button>
                                                @else
                                                    <button x-data @click="$dispatch('open-modal', 'borrow-{{ $asset->id }}')" class="w-full bg-[#2563EB] hover:bg-[#1E40AF] text-white font-bold py-2.5 px-4 rounded-lg shadow-sm transition text-xs flex items-center justify-center space-x-2">
                                                        <span>🚀</span>
                                                        <span>Pinjam</span>
                                                    </button>
                                                @endif
                                            @else
                                                @if($outOfStock)
                                                    <button type="button" disabled class="w-full bg-slate-100 text-slate-400 font-bold py-2.5 px-4 rounded-lg text-xs flex items-center justify-center space-x-2 border border-slate-200 cursor-not-allowed">
                                                        <span>🚫</span>
                                                        <span>Stok Habis</span>
                                                    </button>
                                                @else
                                                    <a href="{{ route('login') }}" class="w-full bg-white hover:bg-slate-50 text-[#0F172A] font-bold py-2.5 px-4 rounded-lg border border-[#E2E8F0] transition text-xs flex items-center justify-center space-x-2">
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
                                        <div class="bg-[#FFFFFF] p-8 rounded-2xl shadow-xl text-[#0F172A] relative overflow-hidden border border-[#E2E8F0]">
                                            <form action="{{ route('borrowings.store') }}" method="POST" enctype="multipart/form-data" class="relative z-10 space-y-5">
                                                @csrf
                                                <input type="hidden" name="asset_id" value="{{ $asset->id }}">
                                                
                                                <div class="flex items-center justify-between pb-3 border-b border-[#E2E8F0]">
                                                    <h2 class="text-xl font-bold tracking-tight text-[#0F172A]">Form Peminjaman Aset</h2>
                                                    <div class="bg-[#F8FAFC] px-3 py-1.5 rounded-lg border border-[#E2E8F0] text-xs font-mono font-bold text-[#1E40AF]">
                                                        {{ auth()->user()->name ?? 'Siswa' }}
                                                    </div>
                                                </div>

                                                <div class="space-y-4 text-left">
                                                    <div>
                                                        <label class="block text-xs font-bold uppercase tracking-wider text-[#0F172A]/70 mb-1.5">KODE ASET</label>
                                                        <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg px-4 py-3 text-sm text-[#0F172A] font-mono flex items-center justify-between">
                                                            <span>{{ $asset->asset_code }} — {{ $asset->display_name }}</span>
                                                            <span class="text-xs bg-white px-2 py-0.5 rounded border border-[#E2E8F0] text-[#1E40AF]">Ready: {{ $asset->available_stock }}</span>
                                                        </div>
                                                    </div>

                                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                        <div>
                                                            <label class="block text-xs font-bold uppercase tracking-wider text-[#0F172A]/70 mb-1.5">JUMLAH PINJAM</label>
                                                            <input type="number" name="quantity" class="w-full h-[44px] bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg text-sm text-[#0F172A] p-3 focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20" placeholder="1" min="1" max="{{ $asset->available_stock }}" required>
                                                        </div>
                                                        <div>
                                                            <label class="block text-xs font-bold uppercase tracking-wider text-[#0F172A]/70 mb-1.5">TANGGAL KEMBALI</label>
                                                            <input type="date" name="return_plan_date" class="w-full h-[44px] bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg text-xs text-[#0F172A] p-3 focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20" required>
                                                        </div>
                                                    </div>

                                                    <input type="hidden" name="borrow_date" value="{{ date('Y-m-d') }}">

                                                    <div>
                                                        <label class="block text-xs font-bold uppercase tracking-wider text-[#0F172A]/70 mb-1.5">TUJUAN PEMINJAMAN</label>
                                                        <textarea name="purpose" rows="2" class="w-full bg-[#F8FAFC] border border-[#E2E8F0] rounded-lg text-sm text-[#0F172A] p-3 focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20" placeholder="Contoh: Praktikum Jaringan Komputer" required></textarea>
                                                    </div>

                                                    <div>
                                                        <label class="block text-xs font-bold uppercase tracking-wider text-[#0F172A]/70 mb-1.5">UPLOAD BUKTI FOTO KONDISI AWAL PINJAM</label>
                                                        <label class="flex flex-col items-center justify-center w-full h-24 border-2 border-[#E2E8F0] border-dashed rounded-lg cursor-pointer bg-[#F8FAFC] hover:bg-slate-100 transition">
                                                            <div class="flex flex-col items-center justify-center pt-2 pb-3">
                                                                <svg class="w-6 h-6 mb-1 text-[#1E40AF]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                                                <p class="text-xs text-[#0F172A]/70 font-medium"><span class="font-bold text-[#1E40AF]">Klik untuk upload</span> atau seret file foto</p>
                                                                <p class="text-[10px] text-[#0F172A]/50">PNG, JPG atau JPEG (Maks. 2MB)</p>
                                                            </div>
                                                            <input type="file" name="handover_photo" accept="image/*" class="hidden" required>
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="mt-6 flex items-center justify-end space-x-3 pt-4 border-t border-[#E2E8F0]">
                                                    <button type="button" x-on:click="$dispatch('close')" class="text-[#0F172A]/70 font-bold text-xs hover:text-[#0F172A] px-4 py-2.5 transition">Batal</button>
                                                    <button type="submit" class="bg-[#2563EB] hover:bg-[#1E40AF] text-white font-bold text-xs px-8 py-3 rounded-lg shadow-sm transition flex items-center space-x-2">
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
