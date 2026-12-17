<x-app-layout>
    <x-slot name="header">
        <div class="relative overflow-hidden rounded-xl bg-white border border-[#E2E8F0] shadow-sm">
            <!-- Aksen dekoratif halus -->
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute -top-24 -right-16 h-56 w-56 rounded-full bg-[#F8FAFC] blur-3xl"></div>
                <div class="absolute -bottom-20 left-1/3 h-48 w-48 rounded-full bg-[#F8FAFC] blur-3xl"></div>
            </div>

            <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-5 p-6 sm:p-7">
                <div>
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#F8FAFC] border border-[#E2E8F0] px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#1E40AF]">
                            <span class="relative flex h-1.5 w-1.5">
                                <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            </span>
                            Sistem Aktif
                        </span>
                        <span class="hidden sm:inline text-[11px] font-semibold text-[#0F172A]/60">{{ now()->format('d F Y') }}</span>
                    </div>
                    <h1 class="mt-3 text-2xl sm:text-3xl font-bold tracking-tight text-[#0F172A]">Dashboard Utama</h1>
                    <p class="mt-1.5 max-w-xl text-sm text-[#0F172A]/70">
                        Sistem pengelolaan &amp; peminjaman inventaris peralatan (laptop, kabel, router, dan lainnya).
                    </p>
                </div>

                <div class="flex items-center gap-3 rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] px-4 py-2.5">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#1E40AF] text-base font-bold text-white">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div>
                        <div class="text-[11px] text-[#0F172A]/60">Login sebagai</div>
                        <div class="text-sm font-semibold text-[#0F172A]">{{ auth()->user()->name }}</div>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

            <div class="relative mx-auto max-w-7xl space-y-8 sm:px-6 lg:px-8">

            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'kajur')
                @php
                    $stockPercent = ($totalStock ?? 0) > 0 ? round((($availableStock ?? 0) / max($totalStock, 1)) * 100) : 0;
                    $attentionCount = ($overdueBorrowings ?? 0) + ($inMaintenance ?? 0);
                @endphp

                <!-- Statistik Utama Admin -->
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <!-- Total Jenis Aset -->
                    <div class="group relative overflow-hidden rounded-xl border border-[#E2E8F0] bg-[#FFFFFF] p-5 shadow-sm transition-all duration-200 hover:border-[#1E40AF]/40 hover:shadow-md">
                        <div class="relative flex items-start justify-between">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] text-[#1E40AF]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            </div>
                            <p class="text-[10px] font-bold uppercase tracking-widest text-[#0F172A]/60">Total Jenis Aset</p>
                        </div>
                        <h3 class="relative mt-4 text-3xl font-bold leading-none text-[#0F172A]">{{ $totalAssets ?? 0 }}</h3>
                        <p class="relative mt-2.5 text-[11px] font-medium text-[#0F172A]/60">Laptop, kabel, &amp; alat lainnya</p>
                    </div>

                    <!-- Stok Unit Tersedia -->
                    <div class="group relative overflow-hidden rounded-xl border border-[#E2E8F0] bg-[#FFFFFF] p-5 shadow-sm transition-all duration-200 hover:border-[#1E40AF]/40 hover:shadow-md">
                        <div class="relative flex items-start justify-between">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] text-emerald-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            </div>
                            <p class="text-[10px] font-bold uppercase tracking-widest text-[#0F172A]/60">Stok Unit Tersedia</p>
                        </div>
                        <h3 class="relative mt-4 text-3xl font-bold leading-none text-[#0F172A]">
                            <span>{{ $availableStock ?? 0 }}</span>
                            <span class="text-base font-semibold text-[#0F172A]/60">/ {{ $totalStock ?? 0 }}</span>
                        </h3>
                        <div class="relative mt-3.5 h-1.5 overflow-hidden rounded-full bg-[#F8FAFC] border border-[#E2E8F0]">
                            <div class="h-full rounded-full bg-emerald-500" style="width: {{ $stockPercent }}%"></div>
                        </div>
                        <p class="relative mt-2 text-[11px] font-medium text-[#0F172A]/60">{{ $stockPercent }}% unit siap dipinjam</p>
                    </div>

                    <!-- Pinjaman Aktif -->
                    <div class="group relative overflow-hidden rounded-xl border border-[#E2E8F0] bg-[#FFFFFF] p-5 shadow-sm transition-all duration-200 hover:border-[#1E40AF]/40 hover:shadow-md">
                        <div class="relative flex items-start justify-between">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] text-amber-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <p class="text-[10px] font-bold uppercase tracking-widest text-[#0F172A]/60">Pinjaman Aktif</p>
                        </div>
                        <h3 class="relative mt-4 text-3xl font-bold leading-none text-[#0F172A]">{{ $activeBorrowings ?? 0 }}</h3>
                        <p class="relative mt-2.5 text-[11px] font-medium text-[#0F172A]/60">Sedang dipinjam saat ini</p>
                    </div>

                    <!-- Terlambat & Perbaikan -->
                    <div class="group relative overflow-hidden rounded-xl border border-[#E2E8F0] bg-[#FFFFFF] p-5 shadow-sm transition-all duration-200 hover:border-[#1E40AF]/40 hover:shadow-md">
                        <div class="relative flex items-start justify-between">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] text-rose-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/></svg>
                            </div>
                            <p class="text-[10px] font-bold uppercase tracking-widest text-[#0F172A]/60">Terlambat &amp; Perbaikan</p>
                        </div>
                        <h3 class="relative mt-4 text-3xl font-bold leading-none text-[#0F172A]">
                            <span>{{ $overdueBorrowings ?? 0 }}</span>
                            <span class="text-base font-semibold text-[#0F172A]/60">/ {{ $inMaintenance ?? 0 }}</span>
                        </h3>
                        <p class="relative mt-2.5 text-[11px] font-medium text-[#0F172A]/60">Overdue / maintenance log</p>
                    </div>
                </div>

                <!-- Rekap Kategori -->
                @if(isset($categoryStats) && $categoryStats->count() > 0)
                    <div class="rounded-xl border border-[#E2E8F0] bg-[#FFFFFF] p-6 shadow-sm sm:p-7">
                        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                            <h3 class="flex items-center gap-2.5 text-base font-bold text-[#0F172A]">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] text-[#1E40AF]">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 7h.01M7 3h5l.5.5a1 1 0 01.71.3L18 8V8m0 8a2 2 0 01-2 2H6a4 4 0 010-8h2m4 10h2"/></svg>
                                </span>
                                <span>Statistik Kategori Peralatan</span>
                            </h3>
                            <span class="rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] px-2.5 py-1 text-[11px] font-semibold text-[#0F172A]/70">{{ $categoryStats->count() }} kategori</span>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach($categoryStats as $cat)
                                @php
                                    $share = ($totalAssets ?? 0) > 0 ? round(($cat->assets_count / max($totalAssets, 1)) * 100) : 0;
                                @endphp
                                <div class="group relative overflow-hidden rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-4 transition-all duration-200 hover:border-[#1E40AF] hover:bg-[#FFFFFF] hover:shadow-sm">
                                    <div class="relative flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <h4 class="text-sm font-semibold text-[#0F172A] truncate">{{ $cat->name }}</h4>
                                            <p class="mt-0.5 text-[11px] text-[#0F172A]/60 truncate">{{ $cat->description ?? 'Kategori peralatan praktik &amp; lab' }}</p>
                                        </div>
                                        <span class="shrink-0 rounded-lg bg-[#1E40AF] px-2.5 py-1 text-[11px] font-bold text-white">
                                            <span>{{ $cat->assets_count }}</span>
                                        </span>
                                    </div>
                                    <div class="relative mt-3.5 h-1 overflow-hidden rounded-full bg-[#E2E8F0]">
                                        <div class="h-full rounded-full bg-[#2563EB]" style="width: {{ $share }}%"></div>
                                    </div>
                                    <p class="relative mt-1.5 text-[10px] font-semibold text-[#0F172A]/60">{{ $share }}% dari total aset</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @else
                <!-- Statistik Siswa / Guru -->
                <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                    <div class="relative overflow-hidden rounded-xl border border-[#E2E8F0] bg-[#FFFFFF] p-6 shadow-sm transition-all duration-200 hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-[#0F172A]/60">Total Peminjaman Saya</p>
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] text-[#2563EB]">
                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                            </span>
                        </div>
                        <h3 class="relative mt-4 text-3xl font-bold text-[#0F172A]">{{ $myBorrowingsCount ?? 0 }}</h3>
                        <p class="mt-1 text-[11px] font-medium text-[#0F172A]/60">Seluruh riwayat peminjaman</p>
                    </div>

                    <div class="relative overflow-hidden rounded-xl border border-[#E2E8F0] bg-[#FFFFFF] p-6 shadow-sm transition-all duration-200 hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-[#0F172A]/60">Sedang Dipinjam / Pending</p>
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] text-amber-600">
                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </span>
                        </div>
                        <h3 class="relative mt-4 text-3xl font-bold text-[#0F172A]">{{ $myActiveBorrowings ?? 0 }}</h3>
                        <p class="mt-1 text-[11px] font-medium text-[#0F172A]/60">Transaksi berjalan saat ini</p>
                    </div>

                    <div class="relative overflow-hidden rounded-xl border border-[#E2E8F0] bg-[#FFFFFF] p-6 shadow-sm transition-all duration-200 hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-[#0F172A]/60">Peminjaman Terlambat</p>
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] text-rose-600">
                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/></svg>
                            </span>
                        </div>
                        <h3 class="relative mt-4 text-3xl font-bold text-[#0F172A]">{{ $myOverdueBorrowings ?? 0 }}</h3>
                        <p class="mt-1 text-[11px] font-medium text-[#0F172A]/60">Menunggu proses pengembalian</p>
                    </div>
                </div>
            @endif

            <!-- Aktivitas Terbaru -->
            <div class="overflow-hidden rounded-xl border border-[#E2E8F0] bg-[#FFFFFF] shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#E2E8F0] p-5 sm:p-6">
                    <h3 class="flex items-center gap-2.5 text-base font-bold text-[#0F172A]">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#F8FAFC] border border-[#E2E8F0] text-[#1E40AF]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <span>Aktivitas Peminjaman Terbaru</span>
                    </h3>
                    <a href="{{ route('borrowings.index') }}"
                        class="group inline-flex items-center gap-1.5 rounded-lg border border-[#E2E8F0] bg-[#FFFFFF] px-3.5 py-2 text-xs font-semibold text-[#0F172A] transition hover:border-[#1E40AF] hover:bg-[#F8FAFC]">
                        Lihat Semua
                        <span class="transition-transform duration-200 group-hover:translate-x-0.5">&rarr;</span>
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left">
                        <thead>
                            <tr class="border-b border-[#E2E8F0] bg-[#F8FAFC] text-[11px] uppercase tracking-wider text-[#0F172A]/60">
                                <th class="p-4 font-bold">Peminjam</th>
                                <th class="p-4 font-bold">Aset</th>
                                <th class="p-4 font-bold">Tanggal Pinjam</th>
                                <th class="p-4 font-bold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E8F0] text-sm">
                            @forelse($recentBorrowings ?? [] as $b)
                                <tr class="transition-colors duration-150 hover:bg-[#F8FAFC]">
                                    <td class="p-4 font-medium text-[#0F172A]">{{ $b->user->name ?? auth()->user()->name }}</td>
                                    <td class="p-4 text-[#0F172A]/70">
                                        <span class="font-medium text-[#0F172A]">{{ $b->asset?->display_name ?? 'Peralatan Lab' }}</span>
                                        <span class="ml-2 font-mono text-[10px] text-[#0F172A]/60">{{ $b->asset?->asset_code }}</span>
                                    </td>
                                    <td class="p-4 font-mono text-xs text-[#0F172A]/70">{{ \Carbon\Carbon::parse($b->borrow_date ?? $b->created_at)->format('d M Y') }}</td>
                                    <td class="p-4">
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold
                                            @if($b->status == 'pending') bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200/70
                                            @elseif($b->status == 'approved' || $b->status == 'borrowed') bg-blue-50 text-[#2563EB] ring-1 ring-inset ring-blue-200/70
                                            @elseif($b->status == 'returned') bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200/70
                                            @else bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-200/70 @endif">
                                            <span class="h-1.5 w-1.5 rounded-full
                                                @if($b->status == 'pending') bg-amber-500
                                                @elseif($b->status == 'approved' || $b->status == 'borrowed') bg-[#2563EB]
                                                @elseif($b->status == 'returned') bg-emerald-500
                                                @else bg-rose-500 @endif"></span>
                                            {{ ucfirst(str_replace('_', ' ', $b->status)) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-12 text-center">
                                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-2xl">🗂️</div>
                                        <p class="mt-3 font-semibold text-[#0F172A]/70">Belum ada aktivitas peminjaman peralatan.</p>
                                        <p class="text-xs text-[#0F172A]/60">Data akan muncul di sini setelah ada peminjaman.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    @php
        $statusCounts = $statusCounts ?? collect();
        $topAssets = $topAssets ?? collect();
    @endphp
</x-app-layout>
