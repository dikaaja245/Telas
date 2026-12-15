<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-gradient-to-r from-blue-700 via-blue-800 to-indigo-900 -m-6 p-8 shadow-xl text-white">
            <div>
                <span class="bg-blue-500/30 text-blue-200 border border-blue-400/30 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">TELAS Enterprise System</span>
                <h1 class="text-3xl font-black tracking-tight mt-2">Dashboard Utama</h1>
                <p class="text-blue-200 text-sm mt-1">Sistem Pengelolaan & Peminjaman Inventaris Peralatan (Laptop, Kabel, Router, dll)</p>
            </div>
            <div class="bg-white/10 backdrop-blur-md px-4 py-2.5 rounded-xl border border-white/20 flex items-center space-x-3">
                <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center font-bold text-lg shadow-inner">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div>
                    <div class="text-xs text-blue-200">Login sebagai:</div>
                    <div class="text-sm font-bold text-white">{{ auth()->user()->name }}</div>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'kajur')
                <!-- Statistik Utama Admin (Modern Gradient Cards) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-gradient-to-br from-blue-600 to-blue-800 text-white p-6 rounded-3xl shadow-lg relative overflow-hidden transform transition hover:-translate-y-1 hover:shadow-xl">
                        <div class="absolute -right-2 -bottom-2 text-blue-400/10 text-9xl font-black select-none">💻</div>
                        <div class="relative z-10">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-blue-100/90">Total Jenis Aset</p>
                            <h3 class="text-4xl font-black mt-2">{{ $totalAssets ?? 0 }}</h3>
                            <p class="text-[11px] text-white/90 mt-3 bg-blue-700/60 py-1.5 px-3 rounded-lg inline-block font-medium">Laptop, Kabel, & Alat Lain</p>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-emerald-500 to-emerald-700 text-white p-6 rounded-3xl shadow-lg relative overflow-hidden transform transition hover:-translate-y-1 hover:shadow-xl">
                        <div class="absolute -right-2 -bottom-2 text-emerald-400/10 text-9xl font-black select-none">📦</div>
                        <div class="relative z-10">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-emerald-100/90">Stok Unit Tersedia</p>
                            <h3 class="text-4xl font-black mt-2">{{ $availableStock ?? 0 }} <span class="text-base font-bold text-emerald-100/70">/ {{ $totalStock ?? 0 }}</span></h3>
                            <p class="text-[11px] text-white/90 mt-3 bg-emerald-600/60 py-1.5 px-3 rounded-lg inline-block font-medium">Unit Siap Pinjam</p>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-amber-500 to-amber-700 text-white p-6 rounded-3xl shadow-lg relative overflow-hidden transform transition hover:-translate-y-1 hover:shadow-xl">
                        <div class="absolute -right-2 -bottom-2 text-amber-400/10 text-9xl font-black select-none">⚡</div>
                        <div class="relative z-10">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-amber-100/90">Pinjaman Aktif</p>
                            <h3 class="text-4xl font-black mt-2">{{ $activeBorrowings ?? 0 }}</h3>
                            <p class="text-[11px] text-white/90 mt-3 bg-amber-600/60 py-1.5 px-3 rounded-lg inline-block font-medium">Sedang Dipinjam</p>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-rose-500 to-rose-700 text-white p-6 rounded-3xl shadow-lg relative overflow-hidden transform transition hover:-translate-y-1 hover:shadow-xl">
                        <div class="absolute -right-2 -bottom-2 text-rose-400/10 text-9xl font-black select-none">⚠️</div>
                        <div class="relative z-10">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-rose-100/90">Terlambat & Perbaikan</p>
                            <h3 class="text-4xl font-black mt-2">{{ $overdueBorrowings ?? 0 }} <span class="text-base font-bold text-rose-100/70">/ {{ $inMaintenance ?? 0 }}</span></h3>
                            <p class="text-[11px] text-white/90 mt-3 bg-rose-600/60 py-1.5 px-3 rounded-lg inline-block font-medium">Overdue / Maintenance</p>
                        </div>
                    </div>
                </div>

                <!-- Rekap Kategori -->
                @if(isset($categoryStats) && $categoryStats->count() > 0)
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200">
                    <h3 class="text-xl font-black text-slate-800 mb-6 flex items-center space-x-2">
                        <span>🏷️</span>
                        <span>Statistik Kategori Peralatan (Laptop, Kabel, dll)</span>
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($categoryStats as $cat)
                            <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200 flex justify-between items-center transition hover:shadow-md hover:border-blue-300">
                                <div>
                                    <h4 class="font-bold text-slate-800 text-base">{{ $cat->name }}</h4>
                                    <p class="text-xs text-slate-500 mt-1">{{ $cat->description ?? 'Kategori peralatan prakttek & lab' }}</p>
                                </div>
                                <span class="bg-blue-600 text-white text-xs font-black px-3.5 py-2 rounded-xl shadow-sm">{{ $cat->assets_count }} Item</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            @else
                <!-- Statistik Siswa / Guru -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200">
                        <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Total Peminjaman Saya</p>
                        <h3 class="text-4xl font-black text-slate-800 mt-3">{{ $myBorrowingsCount ?? 0 }}</h3>
                    </div>
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200">
                        <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Sedang Dipinjam / Pending</p>
                        <h3 class="text-4xl font-black text-blue-600 mt-3">{{ $myActiveBorrowings ?? 0 }}</h3>
                    </div>
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200">
                        <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Peminjaman Terlambat</p>
                        <h3 class="text-4xl font-black text-rose-600 mt-3">{{ $myOverdueBorrowings ?? 0 }}</h3>
                    </div>
                </div>
            @endif

            <!-- Aktivitas Terbaru -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-8 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                    <h3 class="text-xl font-black text-slate-800 flex items-center space-x-2">
                        <span>🕒</span>
                        <span>Aktivitas Peminjaman Peralatan Terbaru</span>
                    </h3>
                    <a href="{{ route('borrowings.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800 bg-blue-50 px-4 py-2 rounded-xl border border-blue-100 transition">Lihat Semua &rarr;</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-100/70 text-xs text-slate-500 uppercase tracking-widest">
                                <th class="p-5 font-bold">Peminjam</th>
                                <th class="p-5 font-bold">Perangkat / Aset (Laptop, Kabel, dll)</th>
                                <th class="p-5 font-bold">Tanggal Pinjam</th>
                                <th class="p-5 font-bold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-slate-100">
                            @forelse($recentBorrowings ?? [] as $b)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="p-5 font-semibold text-slate-800">{{ $b->user->name ?? auth()->user()->name }}</td>
                                    <td class="p-5 text-slate-600 font-medium flex items-center gap-2">
                                        <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">💻</span>
                                        {{ $b->asset->name ?? 'Peralatan Lab' }}
                                    </td>
                                    <td class="p-5 text-slate-500 font-mono text-xs">{{ $b->borrow_date ?? $b->created_at->format('Y-m-d') }}</td>
                                    <td class="p-5">
                                        <span class="px-3 py-1.5 rounded-xl text-xs font-extrabold uppercase tracking-wider
                                            @if($b->status == 'pending') bg-amber-100 text-amber-800 border border-amber-200
                                            @elseif($b->status == 'approved' || $b->status == 'borrowed') bg-blue-100 text-blue-800 border border-blue-200
                                            @elseif($b->status == 'returned') bg-emerald-100 text-emerald-800 border border-emerald-200
                                            @else bg-rose-100 text-rose-800 border border-rose-200 @endif">
                                            {{ $b->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="p-10 text-center text-slate-400 font-medium">Belum ada aktivitas peminjaman peralatan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
