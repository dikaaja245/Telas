<x-app-layout>
    <x-slot name="header">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-700 via-indigo-700 to-slate-900 animate-gradient text-white shadow-xl shadow-indigo-900/20">
            <!-- Dekorasi latar -->
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute -top-20 -right-10 h-64 w-64 rounded-full bg-blue-400/30 blur-3xl animate-float"></div>
                <div class="absolute -bottom-24 left-1/4 h-72 w-72 rounded-full bg-indigo-400/25 blur-3xl animate-float-slow"></div>
                <div class="absolute -top-16 left-2/3 h-40 w-40 rounded-full bg-cyan-300/20 blur-2xl animate-blob"></div>
                <div class="absolute inset-0 opacity-[0.07]"
                    style="background-image: radial-gradient(circle at 1px 1px, #ffffff 1px, transparent 0); background-size: 26px 26px;"></div>
            </div>

            <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-6 p-6 md:p-8">
                <div class="animate-fade-up">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-[11px] font-bold uppercase tracking-widest text-blue-100 ring-1 ring-inset ring-white/25 backdrop-blur">
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-400"></span>
                        </span>
                        TELAS Enterprise System
                    </span>
                    <h1 class="mt-3 animate-gradient bg-gradient-to-r from-white via-sky-200 to-white bg-clip-text text-3xl font-black tracking-tight text-transparent md:text-4xl">Dashboard Utama</h1>
                    <p class="mt-2 max-w-xl text-sm text-blue-100/80">
                        Sistem Pengelolaan &amp; Peminjaman Inventaris Peralatan (Laptop, Kabel, Router, dll)
                    </p>
                </div>

                <div class="animate-fade-up flex items-center gap-3 rounded-2xl border border-white/20 bg-white/10 px-4 py-3 backdrop-blur-md transition-transform duration-300 hover:scale-[1.03]"
                    style="animation-delay: 140ms">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-lg font-black text-blue-700 shadow-lg animate-pulse-ring">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div>
                        <div class="text-xs text-blue-200">Login sebagai:</div>
                        <div class="text-sm font-bold text-white">{{ auth()->user()->name }}</div>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="relative min-h-screen overflow-hidden bg-gradient-to-b from-slate-100 via-slate-50 to-slate-100 py-12">
        <!-- Aurora latar bergerak -->
        <div class="pointer-events-none absolute inset-0 overflow-hidden">
            <div class="absolute -left-24 top-24 h-72 w-72 rounded-full bg-blue-300/30 blur-3xl animate-aurora"></div>
            <div class="absolute right-0 top-1/3 h-80 w-80 rounded-full bg-indigo-300/25 blur-3xl animate-aurora [animation-delay:-6s]"></div>
            <div class="absolute bottom-16 left-1/3 h-72 w-72 rounded-full bg-emerald-200/25 blur-3xl animate-aurora [animation-delay:-12s]"></div>
        </div>

        <div class="relative mx-auto max-w-7xl space-y-8 sm:px-6 lg:px-8">

            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'kajur')
                @php
                    $stockPercent = ($totalStock ?? 0) > 0 ? round((($availableStock ?? 0) / max($totalStock, 1)) * 100) : 0;
                    $attentionCount = ($overdueBorrowings ?? 0) + ($inMaintenance ?? 0);
                @endphp

                <!-- Statistik Utama Admin -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <!-- Total Jenis Aset -->
                    <div class="animate-fade-up group relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 p-6 text-white shadow-lg shadow-blue-900/20 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-2xl"
                        style="animation-delay: 60ms">
                        <div class="pointer-events-none absolute -right-8 -top-10 h-32 w-32 rounded-full bg-white/15 blur-2xl transition-transform duration-500 group-hover:scale-125"></div>
                        <div class="pointer-events-none absolute -bottom-5 -right-2 select-none text-8xl opacity-10 transition-transform duration-500 group-hover:-rotate-6 group-hover:scale-110">💻</div>
                        <div class="pointer-events-none absolute inset-0 overflow-hidden">
                            <div class="absolute inset-y-0 left-0 w-1/2 animate-sheen bg-gradient-to-r from-transparent via-white/25 to-transparent"></div>
                        </div>
                        <div class="relative">
                            <div class="flex items-start justify-between">
                                <p class="text-[10px] font-bold uppercase tracking-widest text-blue-100/90">Total Jenis Aset</p>
                                <span class="relative flex h-2.5 w-2.5">
                                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-300 opacity-75"></span>
                                    <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-300"></span>
                                </span>
                            </div>
                            <h3 class="mt-2 text-4xl font-black leading-none" x-data="countUp({{ $totalAssets ?? 0 }})" x-text="value">{{ $totalAssets ?? 0 }}</h3>
                            <p class="mt-3 inline-block rounded-lg bg-blue-700/60 px-3 py-1.5 text-[11px] font-medium text-white/90">Laptop, Kabel, &amp; Alat Lain</p>
                        </div>
                    </div>

                    <!-- Stok Unit Tersedia -->
                    <div class="animate-fade-up group relative overflow-hidden rounded-3xl bg-gradient-to-br from-emerald-500 via-emerald-600 to-teal-700 p-6 text-white shadow-lg shadow-emerald-900/20 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-2xl"
                        style="animation-delay: 140ms">
                        <div class="pointer-events-none absolute -right-8 -top-10 h-32 w-32 rounded-full bg-white/15 blur-2xl transition-transform duration-500 group-hover:scale-125"></div>
                        <div class="pointer-events-none absolute -bottom-5 -right-2 select-none text-8xl opacity-10 transition-transform duration-500 group-hover:-rotate-6 group-hover:scale-110">📦</div>
                        <div class="pointer-events-none absolute inset-0 overflow-hidden">
                            <div class="absolute inset-y-0 left-0 w-1/2 animate-sheen bg-gradient-to-r from-transparent via-white/25 to-transparent [animation-delay:-1.75s]"></div>
                        </div>
                        <div class="relative">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-emerald-100/90">Stok Unit Tersedia</p>
                            <h3 class="mt-2 text-4xl font-black leading-none">
                                <span x-data="countUp({{ $availableStock ?? 0 }})" x-text="value">{{ $availableStock ?? 0 }}</span>
                                <span class="text-base font-bold text-emerald-100/70">/ {{ $totalStock ?? 0 }}</span>
                            </h3>
                            <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-white/25">
                                <div class="h-full rounded-full bg-white/90 animate-bar" style="width: {{ $stockPercent }}%"></div>
                            </div>
                            <p class="mt-2 text-[11px] font-medium text-emerald-50/90">{{ $stockPercent }}% unit siap dipinjam</p>
                        </div>
                    </div>

                    <!-- Pinjaman Aktif -->
                    <div class="animate-fade-up group relative overflow-hidden rounded-3xl bg-gradient-to-br from-amber-500 via-amber-600 to-orange-700 p-6 text-white shadow-lg shadow-amber-900/20 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-2xl"
                        style="animation-delay: 220ms">
                        <div class="pointer-events-none absolute -right-8 -top-10 h-32 w-32 rounded-full bg-white/15 blur-2xl transition-transform duration-500 group-hover:scale-125"></div>
                        <div class="pointer-events-none absolute -bottom-5 -right-2 select-none text-8xl opacity-10 transition-transform duration-500 group-hover:-rotate-6 group-hover:scale-110">⚡</div>
                        <div class="pointer-events-none absolute inset-0 overflow-hidden">
                            <div class="absolute inset-y-0 left-0 w-1/2 animate-sheen bg-gradient-to-r from-transparent via-white/25 to-transparent [animation-delay:-3.5s]"></div>
                        </div>
                        <div class="relative">
                            <div class="flex items-start justify-between">
                                <p class="text-[10px] font-bold uppercase tracking-widest text-amber-100/90">Pinjaman Aktif</p>
                                <span class="relative flex h-2.5 w-2.5">
                                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-white opacity-75"></span>
                                    <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-white"></span>
                                </span>
                            </div>
                            <h3 class="mt-2 text-4xl font-black leading-none" x-data="countUp({{ $activeBorrowings ?? 0 }})" x-text="value">{{ $activeBorrowings ?? 0 }}</h3>
                            <p class="mt-3 inline-block rounded-lg bg-amber-700/60 px-3 py-1.5 text-[11px] font-medium text-white/90">Sedang Dipinjam</p>
                        </div>
                    </div>

                    <!-- Terlambat & Perbaikan -->
                    <div class="animate-fade-up group relative overflow-hidden rounded-3xl bg-gradient-to-br from-rose-500 via-rose-600 to-red-700 p-6 text-white shadow-lg shadow-rose-900/20 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-2xl"
                        style="animation-delay: 300ms">
                        <div class="pointer-events-none absolute -right-8 -top-10 h-32 w-32 rounded-full bg-white/15 blur-2xl transition-transform duration-500 group-hover:scale-125"></div>
                        <div class="pointer-events-none absolute -bottom-5 -right-2 select-none text-8xl opacity-10 transition-transform duration-500 group-hover:-rotate-6 group-hover:scale-110">⚠️</div>
                        <div class="pointer-events-none absolute inset-0 overflow-hidden">
                            <div class="absolute inset-y-0 left-0 w-1/2 animate-sheen bg-gradient-to-r from-transparent via-white/25 to-transparent [animation-delay:-5.25s]"></div>
                        </div>
                        <div class="relative">
                            <div class="flex items-start justify-between">
                                <p class="text-[10px] font-bold uppercase tracking-widest text-rose-100/90">Terlambat &amp; Perbaikan</p>
                                @if($attentionCount > 0)
                                    <span class="relative flex h-2.5 w-2.5">
                                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-white opacity-75"></span>
                                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-white"></span>
                                    </span>
                                @endif
                            </div>
                            <h3 class="mt-2 text-4xl font-black leading-none">
                                <span x-data="countUp({{ $overdueBorrowings ?? 0 }})" x-text="value">{{ $overdueBorrowings ?? 0 }}</span>
                                <span class="text-base font-bold text-rose-100/70">/ {{ $inMaintenance ?? 0 }}</span>
                            </h3>
                            <p class="mt-3 inline-block rounded-lg bg-rose-700/60 px-3 py-1.5 text-[11px] font-medium text-white/90">Overdue / Maintenance</p>
                        </div>
                    </div>
                </div>

                <!-- Rekap Kategori -->
                @if(isset($categoryStats) && $categoryStats->count() > 0)
                    <div class="animate-fade-up rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8" style="animation-delay: 360ms">
                        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                            <h3 class="flex items-center gap-2 text-xl font-black text-slate-800">
                                <span class="flex h-9 w-9 animate-bob items-center justify-center rounded-xl bg-blue-50 text-base">🏷️</span>
                                <span>Statistik Kategori Peralatan (Laptop, Kabel, dll)</span>
                            </h3>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-slate-500">{{ $categoryStats->count() }} kategori</span>
                        </div>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach($categoryStats as $cat)
                                @php
                                    $share = ($totalAssets ?? 0) > 0 ? round(($cat->assets_count / max($totalAssets, 1)) * 100) : 0;
                                @endphp
                                <div class="group animate-fade-up relative overflow-hidden rounded-2xl border border-slate-200 bg-slate-50 p-5 transition-all duration-300 hover:-translate-y-1 hover:border-blue-200 hover:bg-white hover:shadow-lg"
                                    style="animation-delay: {{ 420 + $loop->index * 80 }}ms">
                                    <div class="pointer-events-none absolute -right-6 -top-8 h-20 w-20 rounded-full bg-blue-100/60 blur-xl transition-transform duration-500 group-hover:scale-150"></div>
                                    <div class="relative flex items-start justify-between gap-3">
                                        <div>
                                            <h4 class="text-base font-bold text-slate-800">{{ $cat->name }}</h4>
                                            <p class="mt-1 text-xs text-slate-500">{{ $cat->description ?? 'Kategori peralatan prakttek & lab' }}</p>
                                        </div>
                                        <span class="shrink-0 rounded-xl bg-blue-600 px-3 py-1.5 text-xs font-black text-white shadow-sm transition-transform duration-300 group-hover:scale-110">
                                            <span x-data="countUp({{ $cat->assets_count }})" x-text="value">{{ $cat->assets_count }}</span> Item
                                        </span>
                                    </div>
                                    <div class="relative mt-4 h-1.5 overflow-hidden rounded-full bg-slate-200/80">
                                        <div class="h-full rounded-full bg-gradient-to-r from-blue-500 to-indigo-500 animate-bar" style="width: {{ $share }}%"></div>
                                    </div>
                                    <p class="relative mt-2 text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ $share }}% dari total aset</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @else
                <!-- Statistik Siswa / Guru -->
                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    <div class="animate-fade-up group relative overflow-hidden rounded-3xl border border-slate-200 bg-white p-7 shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:border-blue-200 hover:shadow-xl"
                        style="animation-delay: 60ms">
                        <div class="pointer-events-none absolute -right-6 -top-8 h-24 w-24 rounded-full bg-blue-100/70 blur-2xl animate-float"></div>
                        <div class="relative flex items-center justify-between">
                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Total Peminjaman Saya</p>
                            <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-blue-50 text-lg transition-transform duration-300 group-hover:rotate-6 group-hover:scale-110">📋</span>
                        </div>
                        <h3 class="relative mt-3 text-4xl font-black text-slate-800" x-data="countUp({{ $myBorrowingsCount ?? 0 }})" x-text="value">{{ $myBorrowingsCount ?? 0 }}</h3>
                    </div>

                    <div class="animate-fade-up group relative overflow-hidden rounded-3xl border border-slate-200 bg-white p-7 shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:border-blue-200 hover:shadow-xl"
                        style="animation-delay: 140ms">
                        <div class="pointer-events-none absolute -right-6 -top-8 h-24 w-24 rounded-full bg-amber-100/70 blur-2xl animate-float-slow"></div>
                        <div class="relative flex items-center justify-between">
                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Sedang Dipinjam / Pending</p>
                            <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-amber-50 text-lg transition-transform duration-300 group-hover:rotate-6 group-hover:scale-110">⏳</span>
                        </div>
                        <h3 class="relative mt-3 text-4xl font-black text-blue-600" x-data="countUp({{ $myActiveBorrowings ?? 0 }})" x-text="value">{{ $myActiveBorrowings ?? 0 }}</h3>
                    </div>

                    <div class="animate-fade-up group relative overflow-hidden rounded-3xl border border-slate-200 bg-white p-7 shadow-sm transition-all duration-300 hover:-translate-y-1.5 hover:border-rose-200 hover:shadow-xl"
                        style="animation-delay: 220ms">
                        <div class="pointer-events-none absolute -right-6 -top-8 h-24 w-24 rounded-full bg-rose-100/70 blur-2xl animate-float"></div>
                        <div class="relative flex items-center justify-between">
                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Peminjaman Terlambat</p>
                            <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-rose-50 text-lg transition-transform duration-300 group-hover:rotate-6 group-hover:scale-110">⏰</span>
                        </div>
                        <h3 class="relative mt-3 text-4xl font-black text-rose-600" x-data="countUp({{ $myOverdueBorrowings ?? 0 }})" x-text="value">{{ $myOverdueBorrowings ?? 0 }}</h3>
                    </div>
                </div>
            @endif

            <!-- Aktivitas Terbaru -->
            <div class="animate-fade-up overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm" style="animation-delay: 460ms">
                <div class="relative flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 bg-slate-50/60 p-6 sm:p-8">
                    <div class="pointer-events-none absolute inset-x-0 top-0 h-0.5 bg-gradient-to-r from-blue-500 via-indigo-500 to-transparent animate-gradient"></div>
                    <h3 class="flex items-center gap-2 text-xl font-black text-slate-800">
                        <span class="flex h-9 w-9 animate-bob items-center justify-center rounded-xl bg-indigo-50 text-base [animation-delay:-1.2s]">🕒</span>
                        <span>Aktivitas Peminjaman Peralatan Terbaru</span>
                    </h3>
                    <a href="{{ route('borrowings.index') }}"
                        class="group inline-flex items-center gap-1.5 rounded-xl border border-blue-100 bg-blue-50 px-4 py-2 text-xs font-bold text-blue-600 transition hover:bg-blue-600 hover:text-white">
                        Lihat Semua
                        <span class="transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left">
                        <thead>
                            <tr class="bg-slate-100/70 text-xs uppercase tracking-widest text-slate-500">
                                <th class="p-5 font-bold">Peminjam</th>
                                <th class="p-5 font-bold">Perangkat / Aset (Laptop, Kabel, dll)</th>
                                <th class="p-5 font-bold">Tanggal Pinjam</th>
                                <th class="p-5 font-bold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse($recentBorrowings ?? [] as $b)
                                <tr class="group animate-fade-up transition-colors duration-200 hover:bg-blue-50/40"
                                    style="animation-delay: {{ 520 + $loop->index * 70 }}ms">
                                    <td class="p-5 font-semibold text-slate-800">{{ $b->user->name ?? auth()->user()->name }}</td>
                                    <td class="flex items-center gap-2 p-5 font-medium text-slate-600">
                                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-xs font-bold text-blue-600 transition-transform duration-300 group-hover:scale-110">💻</span>
                                        {{ $b->asset?->display_name ?? 'Peralatan Lab' }}
                                    </td>
                                    <td class="p-5 font-mono text-xs text-slate-500">{{ $b->borrow_date ?? $b->created_at->format('Y-m-d') }}</td>
                                    <td class="p-5">
                                        <span class="inline-flex items-center gap-1.5 rounded-xl px-3 py-1.5 text-xs font-extrabold uppercase tracking-wider
                                            @if($b->status == 'pending') border border-amber-200 bg-amber-100 text-amber-800
                                            @elseif($b->status == 'approved' || $b->status == 'borrowed') border border-blue-200 bg-blue-100 text-blue-800
                                            @elseif($b->status == 'returned') border border-emerald-200 bg-emerald-100 text-emerald-800
                                            @else border border-rose-200 bg-rose-100 text-rose-800 @endif">
                                            <span class="h-1.5 w-1.5 rounded-full
                                                @if($b->status == 'pending') bg-amber-500 animate-pulse
                                                @elseif($b->status == 'approved' || $b->status == 'borrowed') bg-blue-500 animate-pulse
                                                @elseif($b->status == 'returned') bg-emerald-500
                                                @else bg-rose-500 animate-pulse @endif"></span>
                                            {{ $b->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-12 text-center">
                                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-2xl animate-float">🗂️</div>
                                        <p class="mt-3 font-semibold text-slate-500">Belum ada aktivitas peminjaman peralatan.</p>
                                        <p class="text-xs text-slate-400">Data akan muncul di sini setelah ada peminjaman.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
