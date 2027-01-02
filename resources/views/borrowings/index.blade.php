<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <span class="text-[10px] font-black text-violet-300 bg-violet-500/10 border border-violet-500/25 px-3 py-1 rounded-full uppercase tracking-widest w-fit">Transaction History</span>
            <h1 class="text-2xl font-black text-white tracking-tight">Riwayat Peminjaman</h1>
            <p class="text-sm text-slate-400">Pantau pengajuan, bukti foto, dan status pengembalian aset sekolah.</p>
        </div>
    </x-slot>

    <div class="space-y-5">
        @php
            $isManager = in_array(auth()->user()->role, ['admin', 'kajur']);
            $isStudent = ! $isManager;
            $formatDate = fn ($date) => $date ? \Carbon\Carbon::parse($date)->format('d/m/Y') : '-';

            $statusStyles = [
                'pending' => ['label' => 'Menunggu', 'badge' => 'bg-violet-500/10 text-violet-200 border-violet-500/25', 'dot' => 'bg-violet-500'],
                'approved' => ['label' => 'Disetujui', 'badge' => 'bg-blue-500/10 text-blue-300 border-blue-500/20', 'dot' => 'bg-blue-400'],
                'borrowed' => ['label' => 'Dipinjam', 'badge' => 'bg-indigo-500/10 text-indigo-300 border-indigo-500/20', 'dot' => 'bg-indigo-400'],
                'returned' => ['label' => 'Selesai', 'badge' => 'bg-emerald-500/10 text-emerald-300 border-emerald-500/20', 'dot' => 'bg-emerald-400'],
                'rejected' => ['label' => 'Ditolak', 'badge' => 'bg-rose-500/10 text-rose-300 border-rose-500/20', 'dot' => 'bg-rose-400'],
                'overdue' => ['label' => 'Terlambat', 'badge' => 'bg-rose-500/10 text-rose-300 border-rose-500/20', 'dot' => 'bg-rose-400'],
            ];
        @endphp

        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-300 px-6 py-4 rounded-2xl font-bold flex items-center space-x-3">
                <span class="text-lg">✅</span><span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-rose-500/10 border border-rose-500/20 text-rose-300 px-6 py-4 rounded-2xl space-y-1">
                @foreach($errors->all() as $error)
                    <div class="font-bold text-sm">• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- Ringkasan status -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-slate-900 border border-slate-800 p-4 rounded-2xl shadow-lg relative overflow-hidden hover:border-violet-500/40 transition">
                <svg class="absolute -right-3 -bottom-3 w-16 h-16 text-slate-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 relative z-10">Total Pengajuan</p>
                <h3 class="text-2xl font-black text-white mt-1 relative z-10">{{ $stats['total'] }}</h3>
            </div>
            <div class="bg-slate-900 border border-slate-800 p-4 rounded-2xl shadow-lg relative overflow-hidden hover:border-violet-500/40 transition">
                <svg class="absolute -right-3 -bottom-3 w-16 h-16 text-slate-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 relative z-10">Menunggu Verifikasi</p>
                <h3 class="text-2xl font-black text-violet-300 mt-1 relative z-10">{{ $stats['pending'] }}</h3>
            </div>
            <div class="bg-slate-900 border border-slate-800 p-4 rounded-2xl shadow-lg relative overflow-hidden hover:border-violet-500/40 transition">
                <svg class="absolute -right-3 -bottom-3 w-16 h-16 text-slate-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 relative z-10">Sedang Dipinjam</p>
                <h3 class="text-2xl font-black text-blue-400 mt-1 relative z-10">{{ $stats['active'] }}</h3>
            </div>
            <div class="bg-slate-900 border border-slate-800 p-4 rounded-2xl shadow-lg relative overflow-hidden hover:border-violet-500/40 transition">
                <svg class="absolute -right-3 -bottom-3 w-16 h-16 text-slate-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 relative z-10">Selesai</p>
                <h3 class="text-2xl font-black text-emerald-400 mt-1 relative z-10">{{ $stats['returned'] }}</h3>
            </div>
        </div>

        <!-- Daftar peminjaman -->
        <div class="space-y-3">
            @forelse($borrowings as $b)
                @php
                    $status = $statusStyles[$b->status] ?? ['label' => strtoupper($b->status), 'badge' => 'bg-slate-800 text-slate-300 border-slate-700', 'dot' => 'bg-slate-400'];

                    $isRejected = $b->status === 'rejected';
                    $isApproved = in_array($b->status, ['approved', 'borrowed', 'returned', 'overdue']);
                    $isBorrowed = in_array($b->status, ['borrowed', 'returned', 'overdue']);
                    $isReturned = $b->status === 'returned';
                    $isOverdue = $b->status === 'overdue';

                    $trackingSteps = [
                        [
                            'title' => 'Pengajuan Dikirim',
                            'description' => 'Pengajuan peminjaman berhasil dibuat.',
                            'date' => $b->created_at?->format('d/m/Y H:i'),
                            'state' => 'done',
                        ],
                        [
                            'title' => $isRejected ? 'Pengajuan Ditolak' : 'Verifikasi Admin',
                            'description' => $isRejected
                                ? 'Pengajuan ditolak oleh admin/kajur.'
                                : ($isApproved ? 'Pengajuan disetujui admin/kajur.' : 'Menunggu verifikasi admin/kajur.'),
                            'date' => null,
                            'state' => $isRejected ? 'rejected' : ($isApproved ? 'done' : 'active'),
                        ],
                        [
                            'title' => 'Aset Dipinjam',
                            'description' => $isRejected
                                ? 'Tidak dilanjutkan karena pengajuan ditolak.'
                                : ($isBorrowed ? 'Aset telah diserahkan ke peminjam.' : ($b->status === 'approved' ? 'Siap diserahkan ke peminjam.' : 'Menunggu persetujuan.')),
                            'date' => $isBorrowed ? $formatDate($b->borrow_date) : null,
                            'state' => $isRejected ? 'pending' : ($isBorrowed ? 'done' : ($b->status === 'approved' ? 'active' : 'pending')),
                        ],
                        [
                            'title' => $isOverdue ? 'Melewati Tenggat' : 'Aset Dikembalikan',
                            'description' => $isReturned
                                ? 'Aset sudah dikembalikan dengan bukti foto.'
                                : ($isOverdue
                                    ? 'Batas pengembalian telah terlewat.'
                                    : ($isBorrowed || $b->status === 'approved' ? 'Menunggu pengembalian aset.' : 'Belum ada pengembalian.')),
                            'date' => $isReturned ? $formatDate($b->actual_return_date) : ($isOverdue ? $formatDate($b->return_plan_date) : null),
                            'state' => $isReturned ? 'done' : ($isOverdue ? 'rejected' : ($isBorrowed ? 'active' : 'pending')),
                        ],
                    ];

                    $trackingStyles = [
                        'done' => ['icon' => '✓', 'card' => 'border-emerald-500/30 bg-emerald-500/10', 'dot' => 'bg-emerald-500 text-white', 'title' => 'text-emerald-300'],
                        'active' => ['icon' => '●', 'card' => 'border-violet-500/30 bg-violet-500/10', 'dot' => 'bg-violet-500 text-white', 'title' => 'text-violet-300'],
                        'rejected' => ['icon' => '✕', 'card' => 'border-rose-500/30 bg-rose-500/10', 'dot' => 'bg-rose-500 text-white', 'title' => 'text-rose-300'],
                        'pending' => ['icon' => '○', 'card' => 'border-slate-700 bg-slate-950/40', 'dot' => 'bg-slate-700 text-slate-300', 'title' => 'text-slate-400'],
                    ];
                @endphp

                <div x-data="{ trackOpen: false }" class="bg-slate-900 rounded-2xl border border-slate-800 hover:border-slate-700 transition-all duration-300 shadow-lg">
                    <div class="p-4 flex flex-col lg:flex-row lg:items-start gap-4">
                        <!-- Info utama -->
                        <div class="flex items-start gap-3 flex-1 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-slate-800 border border-slate-700 text-violet-300 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <h3 class="text-sm font-black text-white truncate">{{ $b->asset?->display_name ?? 'Aset tidak ditemukan' }}</h3>
                                    <span class="font-mono text-[10px] font-bold bg-slate-800 text-slate-400 px-2 py-0.5 rounded-md border border-slate-700">{{ $b->asset->asset_code ?? '#'.$b->asset_id }}</span>
                                    <span class="inline-flex items-center gap-1 border text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-lg {{ $status['badge'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $status['dot'] }}"></span>
                                        {{ $status['label'] }}
                                    </span>
                                </div>

                                <p class="text-xs text-slate-400 mt-1">
                                    Peminjam: <span class="font-bold text-slate-200">{{ $b->user->name ?? '-' }}</span>
                                    <span class="mx-1 text-slate-400">•</span> {{ $b->quantity }} unit
                                </p>

                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    <span class="inline-flex items-center gap-1.5 bg-slate-800/60 border border-slate-700 text-slate-300 text-[10px] font-semibold px-2 py-0.5 rounded-lg">
                                        📅 Pinjam: {{ $formatDate($b->borrow_date) }}
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 bg-slate-800/60 border border-slate-700 text-slate-300 text-[10px] font-semibold px-2 py-0.5 rounded-lg">
                                        ⏳ Rencana Kembali: {{ $formatDate($b->return_plan_date) }}
                                    </span>
                                    @if($b->actual_return_date)
                                        <span class="inline-flex items-center gap-1.5 bg-emerald-500/10 border border-emerald-500/20 text-emerald-300 text-[10px] font-semibold px-2 py-0.5 rounded-lg">
                                            ✅ Kembali: {{ $formatDate($b->actual_return_date) }}
                                        </span>
                                    @endif
                                </div>

                                @if($b->purpose)
                                    <p class="mt-2 text-xs text-slate-400 leading-relaxed">
                                        <span class="font-bold text-slate-300">Tujuan:</span> {{ $b->purpose }}
                                    </p>
                                @endif

                                @if($b->admin_note)
                                    <p class="mt-1 text-xs text-violet-200/90 leading-relaxed">
                                        <span class="font-bold">Catatan admin:</span> {{ $b->admin_note }}
                                    </p>
                                @endif

                                <button type="button" @click="trackOpen = true"
                                    class="mt-3 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-700 bg-slate-800/60 hover:bg-slate-800 text-slate-200 text-[10px] font-black uppercase tracking-wider transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                    Lacak Status
                                </button>
                            </div>
                        </div>

                        <!-- Bukti foto -->
                        <div class="lg:w-40 lg:border-l lg:border-slate-800 lg:pl-4">
                            <div class="text-[10px] font-black uppercase tracking-wider text-slate-400 mb-1.5">Bukti Foto</div>
                            @if($b->evidences->isEmpty())
                                <div class="h-12 rounded-lg border border-dashed border-slate-700 flex items-center justify-center text-[10px] text-slate-400">
                                    Belum ada bukti
                                </div>
                            @else
                                <div class="flex flex-wrap gap-1.5" x-data="{ activeImage: null, activeTitle: '' }">
                                    @foreach($b->evidences as $ev)
                                        <button type="button" @click="activeImage = '{{ asset('storage/' . $ev->photo_path) }}'; activeTitle = '{{ $ev->type === 'handover' ? 'Bukti Foto Kondisi Awal' : 'Bukti Foto Pengembalian' }}'" class="relative block group/ev text-left">
                                            <img src="{{ asset('storage/' . $ev->photo_path) }}" alt="Bukti foto {{ $ev->type === 'handover' ? 'awal' : 'pengembalian' }}" class="w-12 h-12 object-cover rounded-lg border border-slate-700 group-hover/ev:ring-2 group-hover/ev:ring-violet-400 transition">
                                            <span class="absolute bottom-1 left-1 bg-black/70 backdrop-blur-sm text-white text-[9px] font-bold px-1.5 py-0.5 rounded-md">
                                                {{ $ev->type === 'handover' ? 'Awal' : 'Kembali' }}
                                            </span>
                                        </button>
                                    @endforeach

                                    <!-- Modal Preview Foto dengan Tombol Kembali -->
                                    <div x-show="activeImage !== null" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-4 bg-slate-950/85 backdrop-blur-md">
                                        <div @click.away="activeImage = null" class="bg-slate-900 border border-slate-700 rounded-3xl p-6 max-w-xl w-full shadow-2xl space-y-4 text-center">
                                            <div class="flex items-center justify-between">
                                                <h3 class="text-base font-black text-white" x-text="activeTitle"></h3>
                                                <button @click="activeImage = null" class="w-8 h-8 rounded-full bg-slate-800 hover:bg-slate-700 text-slate-300 flex items-center justify-center font-black transition">✕</button>
                                            </div>
                                            <div class="relative overflow-hidden rounded-2xl bg-slate-950 border border-slate-800 p-2">
                                                <img :src="activeImage" class="max-h-[70vh] mx-auto object-contain rounded-xl">
                                            </div>
                                            <div class="pt-2">
                                                <button @click="activeImage = null" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-blue-500 to-violet-600 hover:from-blue-400 hover:to-violet-500 text-white font-black text-xs uppercase tracking-widest px-6 py-3 rounded-xl shadow-lg shadow-violet-600/25 transition">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                                                    Kembali
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Aksi -->
                        <div class="lg:w-52 lg:border-l lg:border-slate-800 lg:pl-4" x-data="{ openModal: false }">
                            @if($isManager)
                                <button @click="openModal = true" class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-blue-500 to-violet-600 hover:from-blue-400 hover:to-violet-500 text-white px-4 py-2 rounded-xl text-[11px] font-black uppercase tracking-wider shadow-lg shadow-violet-600/25 transition">
                                    Review & Verifikasi
                                </button>

                                <!-- Modal verifikasi -->
                                <div x-show="openModal" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm overflow-y-auto">
                                    <div @click.away="openModal = false" class="bg-slate-900 rounded-3xl w-full max-w-lg shadow-2xl overflow-hidden my-8 border border-slate-700 text-left">
                                        <div class="bg-gradient-to-r from-slate-800 to-slate-900 px-6 py-5 border-b border-slate-700">
                                            <h3 class="text-base font-black text-white">Verifikasi Peminjaman</h3>
                                            <p class="text-xs text-slate-400 mt-1">{{ $b->asset?->display_name ?? 'Aset tidak ditemukan' }} — {{ $b->user->name ?? '-' }}</p>
                                        </div>

                                        <form action="{{ route('borrowings.update-status', $b->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                                            @csrf @method('PATCH')

                                            <div class="grid grid-cols-2 gap-3 text-xs bg-slate-950/60 border border-slate-800 p-4 rounded-2xl">
                                                <div>
                                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Peminjam</span>
                                                    <span class="font-bold text-slate-200">{{ $b->user->name ?? '-' }}</span>
                                                </div>
                                                <div>
                                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Jumlah</span>
                                                    <span class="font-bold text-slate-200">{{ $b->quantity }} unit</span>
                                                </div>
                                            </div>

                                            <div class="space-y-1.5">
                                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider">Status</label>
                                                <select name="status" class="border border-slate-700 bg-slate-950 rounded-xl p-2.5 w-full text-sm font-semibold text-slate-200 focus:outline-none focus:border-violet-500">
                                                    <option value="approved" @selected($b->status == 'approved')>Setujui (Approved)</option>
                                                    <option value="borrowed" @selected($b->status == 'borrowed')>Serah Terima (Borrowed)</option>
                                                    <option value="returned" @selected($b->status == 'returned')>Kembalikan (Returned)</option>
                                                    <option value="rejected" @selected($b->status == 'rejected')>Tolak (Rejected)</option>
                                                </select>
                                            </div>

                                            <div class="space-y-1.5">
                                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider">Foto Bukti (Jika Ada)</label>
                                                <input type="file" name="photo" class="text-xs w-full border border-slate-700 bg-slate-950 rounded-xl p-2 text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-violet-500 file:text-white file:px-3 file:py-1.5 file:text-xs file:font-bold">
                                            </div>

                                            <div class="space-y-1.5">
                                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider">Catatan Admin</label>
                                                <textarea name="admin_note" rows="3" class="border border-slate-700 bg-slate-950 rounded-xl p-2.5 w-full text-sm text-slate-200 focus:outline-none focus:border-violet-500">{{ $b->admin_note }}</textarea>
                                            </div>

                                            <div class="flex gap-3 pt-2">
                                                <button type="button" @click="openModal = false" class="flex-1 px-4 py-2.5 bg-slate-800 text-slate-300 rounded-xl text-xs font-bold hover:bg-slate-700 transition">Batal</button>
                                                <button type="submit" class="flex-1 px-4 py-2.5 bg-gradient-to-r from-blue-500 to-violet-600 text-white rounded-xl text-xs font-black hover:from-blue-400 hover:to-violet-500 transition">Simpan Verifikasi</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @else
                                <div class="space-y-2">
                                    <div class="text-xs text-slate-400">
                                        @if($b->admin_note)
                                            <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Catatan Admin</span>
                                            <span class="text-slate-200 font-medium">{{ $b->admin_note }}</span>
                                        @else
                                            <span class="italic text-slate-400">Menunggu proses admin</span>
                                        @endif
                                    </div>

                                    @if($b->admin_note && in_array($b->status, ['approved', 'rejected']))
                                        <div class="flex flex-wrap gap-2">
                                            @if($b->evidences->filter(fn($e) => $e->type === 'return')->isNotEmpty())
                                                <span class="inline-flex items-center gap-1.5 bg-emerald-500/10 border border-emerald-500/25 text-emerald-300 text-[10px] font-black uppercase tracking-wider px-3 py-1.5 rounded-lg">
                                                    ✅ Peminjaman Selesai
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 bg-violet-500/10 border border-violet-500/25 text-violet-300 text-[10px] font-black uppercase tracking-wider px-3 py-1.5 rounded-lg">
                                                    Status Diperbarui
                                                </span>
                                            @endif
                                        </div>
                                    @endif

                                    @if($isStudent && in_array($b->status, ['approved', 'borrowed', 'overdue']))
                                        <details class="group/ret">
                                            <summary class="list-none cursor-pointer inline-flex w-full items-center justify-center gap-2 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-white px-4 py-2 rounded-xl text-[11px] font-black uppercase tracking-wider shadow-lg shadow-emerald-500/20 transition">
                                                Kirim Bukti Pengembalian
                                            </summary>
                                            <form action="{{ route('borrowings.return', $b->id) }}" method="POST" enctype="multipart/form-data" class="mt-3 space-y-2.5 bg-emerald-500/5 border border-emerald-500/20 p-3.5 rounded-2xl">
                                                @csrf
                                                <div class="space-y-1">
                                                    <label class="block text-[10px] font-bold uppercase tracking-wider text-emerald-400">Foto Kondisi Saat Kembali</label>
                                                    <input type="file" name="return_photo" accept="image/*" required class="text-xs w-full text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-500 file:text-white file:px-3 file:py-1.5 file:text-xs file:font-bold">
                                                </div>
                                                <input type="text" name="condition_note" placeholder="Catatan kondisi akhir (opsional)" class="border border-emerald-500/30 bg-slate-950 rounded-lg p-2 w-full text-xs text-slate-200 focus:outline-none focus:border-emerald-500">
                                                <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-400 text-white px-4 py-2 rounded-lg text-xs font-black transition">Kirim Bukti</button>
                                            </form>
                                        </details>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Modal Lacak Status / Timeline -->
                    <div x-show="trackOpen" x-cloak @keydown.escape.window="trackOpen = false"
                        class="fixed inset-0 z-[65] flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm overflow-y-auto">
                        <div @click.self="trackOpen = false" class="w-full max-w-2xl my-8">
                            <div class="bg-slate-900 rounded-3xl border border-slate-700 shadow-2xl overflow-hidden text-left">
                                <div class="bg-gradient-to-r from-slate-800 to-slate-900 px-6 py-5 border-b border-slate-700 flex items-start justify-between gap-4">
                                    <div>
                                        <h3 class="text-base font-black text-white">Lacak Status Peminjaman</h3>
                                        <p class="text-xs text-slate-400 mt-1">{{ $b->asset?->display_name ?? 'Aset tidak ditemukan' }} — {{ $b->user->name ?? '-' }}</p>
                                    </div>
                                    <button type="button" @click="trackOpen = false" aria-label="Tutup"
                                        class="w-8 h-8 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 flex items-center justify-center font-black transition shrink-0">✕</button>
                                </div>
                                <div class="p-6 space-y-4">
                                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                                        @foreach($trackingSteps as $stepIndex => $step)
                                            @php $stepStyle = $trackingStyles[$step['state']] ?? $trackingStyles['pending']; @endphp
                                            <div class="rounded-2xl border p-4 {{ $stepStyle['card'] }}">
                                                <div class="w-8 h-8 rounded-xl flex items-center justify-center text-xs font-black {{ $stepStyle['dot'] }}">
                                                    {{ $stepStyle['icon'] }}
                                                </div>
                                                <p class="mt-3 text-[10px] font-black uppercase tracking-wider text-slate-400">Tahap {{ $stepIndex + 1 }}</p>
                                                <h4 class="text-xs font-black mt-0.5 {{ $stepStyle['title'] }}">{{ $step['title'] }}</h4>
                                                <p class="text-[11px] text-slate-400 leading-relaxed mt-1">{{ $step['description'] }}</p>
                                                @if($step['date'])
                                                    <p class="text-[10px] font-mono text-slate-400 mt-2">{{ $step['date'] }}</p>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                    @if($b->admin_note)
                                        <div class="rounded-2xl border border-violet-500/25 bg-violet-500/10 p-4">
                                            <p class="text-[10px] font-black uppercase tracking-wider text-violet-300">Catatan Admin</p>
                                            <p class="text-xs text-slate-200 mt-1 leading-relaxed">{{ $b->admin_note }}</p>
                                        </div>
                                    @endif
                                </div>
                                <div class="px-6 py-4 border-t border-slate-800 flex justify-end">
                                    <button type="button" @click="trackOpen = false"
                                        class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-bold transition">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-slate-900 rounded-2xl border border-slate-800 shadow-lg p-8 text-center">
                    <div class="w-12 h-12 rounded-xl bg-slate-800 border border-slate-700 text-violet-300 flex items-center justify-center mx-auto">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <h3 class="mt-3 text-base font-black text-white">Belum ada peminjaman</h3>
                    <p class="text-sm text-slate-400 mt-1">Ajukan peminjaman pertama Anda melalui katalog aset.</p>
                    <a href="{{ route('borrowings.catalog') }}" class="mt-4 inline-flex items-center gap-2 bg-gradient-to-r from-blue-500 to-violet-600 hover:from-blue-400 hover:to-violet-500 text-white px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-wider shadow-lg shadow-violet-600/25 transition">
                        Buka Katalog Aset
                    </a>
                </div>
            @endforelse
        </div>

        @if($borrowings->hasPages())
            <div class="pt-2">{{ $borrowings->links() }}</div>
        @endif
    </div>
</x-app-layout>