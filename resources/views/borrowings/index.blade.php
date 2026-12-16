<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="w-11 h-11 rounded-2xl bg-gradient-to-br from-indigo-500 to-blue-600 text-white flex items-center justify-center shadow-lg shadow-indigo-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </span>
                <div>
                    <h2 class="font-black text-xl text-gray-900 tracking-tight leading-tight">Riwayat & Verifikasi Peminjaman</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Pantau pengajuan, bukti foto, dan status pengembalian aset.</p>
                </div>
            </div>
            <a href="{{ route('borrowings.catalog') }}" class="hidden sm:inline-flex items-center gap-2 bg-white border border-gray-200 text-gray-700 hover:border-indigo-300 hover:text-indigo-600 px-4 py-2.5 rounded-xl text-xs font-bold shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Pinjam Aset
            </a>
        </div>
    </x-slot>

    <div class="relative min-h-full py-8 bg-gradient-to-br from-slate-50 via-indigo-50/40 to-blue-50/60 overflow-hidden">
        <!-- Aksen latar -->
        <div class="absolute top-0 right-1/4 w-80 h-80 bg-indigo-200/40 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 left-1/4 w-80 h-80 bg-blue-200/40 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @php
                $isManager = in_array(auth()->user()->role, ['admin', 'kajur']);
                $isStudent = ! $isManager;
                $formatDate = fn ($date) => $date ? \Carbon\Carbon::parse($date)->format('d/m/Y') : '-';

                $statusStyles = [
                    'pending' => ['label' => 'Menunggu', 'badge' => 'bg-amber-50 text-amber-700 border-amber-200', 'dot' => 'bg-amber-500'],
                    'approved' => ['label' => 'Disetujui', 'badge' => 'bg-blue-50 text-blue-700 border-blue-200', 'dot' => 'bg-blue-500'],
                    'borrowed' => ['label' => 'Dipinjam', 'badge' => 'bg-indigo-50 text-indigo-700 border-indigo-200', 'dot' => 'bg-indigo-500'],
                    'returned' => ['label' => 'Selesai', 'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'dot' => 'bg-emerald-500'],
                    'rejected' => ['label' => 'Ditolak', 'badge' => 'bg-rose-50 text-rose-700 border-rose-200', 'dot' => 'bg-rose-500'],
                    'overdue' => ['label' => 'Terlambat', 'badge' => 'bg-orange-50 text-orange-700 border-orange-200', 'dot' => 'bg-orange-500'],
                ];
            @endphp

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl shadow-sm font-semibold flex items-start gap-3">
                    <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-sm">{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-4 rounded-2xl shadow-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <div class="flex items-start gap-2 text-sm font-semibold">
                            <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/></svg>
                            <span>{{ $error }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Ringkasan status -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-gradient-to-br from-indigo-600 to-indigo-800 text-white p-5 rounded-3xl shadow-lg shadow-indigo-200/60 relative overflow-hidden">
                    <svg class="absolute -right-3 -bottom-3 w-24 h-24 text-white/10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-indigo-200 relative z-10">Total Pengajuan</p>
                    <h3 class="text-4xl font-black mt-2 relative z-10">{{ $stats['total'] }}</h3>
                </div>

                <div class="bg-gradient-to-br from-amber-500 to-amber-700 text-white p-5 rounded-3xl shadow-lg shadow-amber-200/60 relative overflow-hidden">
                    <svg class="absolute -right-3 -bottom-3 w-24 h-24 text-white/10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-amber-100 relative z-10">Menunggu Verifikasi</p>
                    <h3 class="text-4xl font-black mt-2 relative z-10">{{ $stats['pending'] }}</h3>
                </div>

                <div class="bg-gradient-to-br from-blue-600 to-blue-800 text-white p-5 rounded-3xl shadow-lg shadow-blue-200/60 relative overflow-hidden">
                    <svg class="absolute -right-3 -bottom-3 w-24 h-24 text-white/10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-blue-200 relative z-10">Sedang Dipinjam</p>
                    <h3 class="text-4xl font-black mt-2 relative z-10">{{ $stats['active'] }}</h3>
                </div>

                <div class="bg-gradient-to-br from-emerald-600 to-emerald-800 text-white p-5 rounded-3xl shadow-lg shadow-emerald-200/60 relative overflow-hidden">
                    <svg class="absolute -right-3 -bottom-3 w-24 h-24 text-white/10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-emerald-200 relative z-10">Selesai</p>
                    <h3 class="text-4xl font-black mt-2 relative z-10">{{ $stats['returned'] }}</h3>
                </div>
            </div>

            <!-- Daftar peminjaman -->
            <div class="space-y-4">
                @forelse($borrowings as $b)
                    @php
                        $status = $statusStyles[$b->status] ?? ['label' => strtoupper($b->status), 'badge' => 'bg-gray-50 text-gray-700 border-gray-200', 'dot' => 'bg-gray-400'];
                    @endphp

                    <div class="bg-white/90 backdrop-blur-md rounded-3xl border border-gray-200/80 shadow-sm hover:shadow-xl hover:border-indigo-200 transition-all duration-300">
                        <div class="p-5 sm:p-6 flex flex-col lg:flex-row lg:items-start gap-5">
                            <!-- Info utama -->
                            <div class="flex items-start gap-4 flex-1 min-w-0">
                                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-50 to-blue-50 border border-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-base font-black text-gray-900 truncate">{{ $b->asset?->display_name ?? 'Aset tidak ditemukan' }}</h3>
                                        <span class="font-mono text-[10px] font-bold bg-gray-100 text-gray-600 px-2 py-0.5 rounded-md border border-gray-200">{{ $b->asset->asset_code ?? '#'.$b->asset_id }}</span>
                                        <span class="inline-flex items-center gap-1.5 border text-[10px] font-extrabold uppercase tracking-wider px-2.5 py-1 rounded-lg {{ $status['badge'] }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $status['dot'] }}"></span>
                                            {{ $status['label'] }}
                                        </span>
                                    </div>

                                    <p class="text-xs text-gray-500 mt-1.5">
                                        Peminjam: <span class="font-bold text-gray-700">{{ $b->user->name ?? '-' }}</span>
                                        <span class="mx-1 text-gray-300">•</span> {{ $b->quantity }} unit
                                    </p>

                                    <div class="mt-3 flex flex-wrap gap-2">
                                        <span class="inline-flex items-center gap-1.5 bg-gray-50 border border-gray-200 text-gray-600 text-[11px] font-semibold px-2.5 py-1 rounded-lg">
                                            📅 Pinjam: {{ $formatDate($b->borrow_date) }}
                                        </span>
                                        <span class="inline-flex items-center gap-1.5 bg-gray-50 border border-gray-200 text-gray-600 text-[11px] font-semibold px-2.5 py-1 rounded-lg">
                                            ⏳ Rencana Kembali: {{ $formatDate($b->return_plan_date) }}
                                        </span>
                                        @if($b->actual_return_date)
                                            <span class="inline-flex items-center gap-1.5 bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-semibold px-2.5 py-1 rounded-lg">
                                                ✅ Kembali: {{ $formatDate($b->actual_return_date) }}
                                            </span>
                                        @endif
                                    </div>

                                    @if($b->purpose)
                                        <p class="mt-3 text-xs text-gray-500 leading-relaxed">
                                            <span class="font-bold text-gray-600">Tujuan:</span> {{ $b->purpose }}
                                        </p>
                                    @endif

                                    @if($b->admin_note)
                                        <p class="mt-1.5 text-xs text-indigo-600 leading-relaxed">
                                            <span class="font-bold">Catatan admin:</span> {{ $b->admin_note }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <!-- Bukti foto -->
                            <div class="lg:w-52 lg:border-l lg:border-gray-100 lg:pl-5">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-gray-400 mb-2">Bukti Foto</div>
                                @if($b->evidences->isEmpty())
                                    <div class="h-16 rounded-xl border border-dashed border-gray-200 flex items-center justify-center text-[11px] text-gray-400">
                                        Belum ada bukti
                                    </div>
                                @else
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($b->evidences as $ev)
                                            <a href="{{ asset('storage/' . $ev->photo_path) }}" target="_blank" class="relative block group/ev" title="{{ $ev->condition_note }}">
                                                <img src="{{ asset('storage/' . $ev->photo_path) }}" alt="Bukti foto {{ $ev->type === 'handover' ? 'awal' : 'pengembalian' }}" class="w-16 h-16 object-cover rounded-xl border border-gray-200 group-hover/ev:ring-2 group-hover/ev:ring-indigo-400 transition">
                                                <span class="absolute bottom-1 left-1 bg-black/60 backdrop-blur-sm text-white text-[9px] font-bold px-1.5 py-0.5 rounded-md">
                                                    {{ $ev->type === 'handover' ? 'Awal' : 'Kembali' }}
                                                </span>
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <!-- Aksi -->
                            <div class="lg:w-64 lg:border-l lg:border-gray-100 lg:pl-5" x-data="{ openModal: false }">
                                @if($isManager)
                                    <button @click="openModal = true" class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white px-4 py-2.5 rounded-xl text-xs font-bold shadow-md shadow-indigo-100 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        Review & Verifikasi
                                    </button>

                                    <!-- Modal verifikasi -->
                                    <div x-show="openModal" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm overflow-y-auto">
                                        <div @click.away="openModal = false" class="bg-white rounded-3xl w-full max-w-lg shadow-2xl overflow-hidden my-8">
                                            <div class="bg-gradient-to-r from-indigo-600 to-blue-600 px-6 py-5 text-white">
                                                <h3 class="text-base font-black">Verifikasi Peminjaman</h3>
                                                <p class="text-xs text-indigo-100 mt-1">{{ $b->asset?->display_name ?? 'Aset tidak ditemukan' }} — {{ $b->user->name ?? '-' }}</p>
                                            </div>

                                            <form action="{{ route('borrowings.update-status', $b->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                                                @csrf @method('PATCH')

                                                <div class="grid grid-cols-2 gap-3 text-xs bg-gray-50 border border-gray-100 p-4 rounded-2xl">
                                                    <div>
                                                        <span class="block text-[10px] font-bold uppercase tracking-wider text-gray-400">Peminjam</span>
                                                        <span class="font-bold text-gray-800">{{ $b->user->name ?? '-' }}</span>
                                                    </div>
                                                    <div>
                                                        <span class="block text-[10px] font-bold uppercase tracking-wider text-gray-400">Jumlah</span>
                                                        <span class="font-bold text-gray-800">{{ $b->quantity }} unit</span>
                                                    </div>
                                                </div>

                                                <div class="space-y-1.5">
                                                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider">Status</label>
                                                    <select name="status" class="border border-gray-200 bg-gray-50/50 rounded-xl p-2.5 w-full text-sm font-semibold text-gray-700 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
                                                        <option value="approved" @selected($b->status == 'approved')>Setujui (Approved)</option>
                                                        <option value="borrowed" @selected($b->status == 'borrowed')>Serah Terima (Borrowed)</option>
                                                        <option value="returned" @selected($b->status == 'returned')>Kembalikan (Returned)</option>
                                                        <option value="rejected" @selected($b->status == 'rejected')>Tolak (Rejected)</option>
                                                    </select>
                                                </div>

                                                <div class="space-y-1.5">
                                                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider">Foto Bukti (Jika Ada)</label>
                                                    <input type="file" name="photo" class="text-xs w-full border border-gray-200 bg-gray-50/50 rounded-xl p-2 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-600 file:text-white file:px-3 file:py-1.5 file:text-xs file:font-bold">
                                                </div>

                                                <div class="space-y-1.5">
                                                    <label class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider">Catatan Admin</label>
                                                    <textarea name="admin_note" rows="3" class="border border-gray-200 bg-gray-50/50 rounded-xl p-2.5 w-full text-sm text-gray-700 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">{{ $b->admin_note }}</textarea>
                                                </div>

                                                <div class="flex gap-3 pt-2">
                                                    <button type="button" @click="openModal = false" class="flex-1 px-4 py-2.5 bg-gray-100 text-gray-700 rounded-xl text-xs font-bold hover:bg-gray-200 transition">Batal</button>
                                                    <button type="submit" class="flex-1 px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-blue-600 text-white rounded-xl text-xs font-bold shadow-md shadow-indigo-100 hover:from-indigo-700 hover:to-blue-700 transition">Simpan Verifikasi</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @else
                                    <div class="space-y-3">
                                        <div class="text-xs text-gray-500">
                                            @if($b->admin_note)
                                                <span class="block text-[10px] font-bold uppercase tracking-wider text-gray-400">Catatan Admin</span>
                                                <span class="text-gray-700 font-medium">{{ $b->admin_note }}</span>
                                            @else
                                                <span class="italic">Menunggu proses admin</span>
                                            @endif
                                        </div>

                                        @if($isStudent && in_array($b->status, ['approved', 'borrowed', 'overdue']))
                                            <details class="group/ret">
                                                <summary class="list-none cursor-pointer inline-flex w-full items-center justify-center gap-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white px-4 py-2.5 rounded-xl text-xs font-bold shadow-md shadow-emerald-100 transition">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a4 4 0 010 8H9m-6-8l4-4m-4 4l4 4"/></svg>
                                                    Kirim Bukti Pengembalian
                                                </summary>
                                                <form action="{{ route('borrowings.return', $b->id) }}" method="POST" enctype="multipart/form-data" class="mt-3 space-y-2.5 bg-emerald-50/50 border border-emerald-100 p-3.5 rounded-2xl">
                                                    @csrf
                                                    <div class="space-y-1">
                                                        <label class="block text-[10px] font-bold uppercase tracking-wider text-emerald-700">Foto Kondisi Saat Kembali</label>
                                                        <input type="file" name="return_photo" accept="image/*" required class="text-xs w-full text-gray-600 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-600 file:text-white file:px-3 file:py-1.5 file:text-xs file:font-bold">
                                                    </div>
                                                    <input type="text" name="condition_note" placeholder="Catatan kondisi akhir (opsional)" class="border border-emerald-200 bg-white rounded-lg p-2 w-full text-xs text-gray-700 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                                                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-xs font-bold transition">Kirim Bukti</button>
                                                </form>
                                            </details>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white/90 backdrop-blur-md rounded-3xl border border-gray-200/80 shadow-sm p-12 text-center">
                        <div class="w-16 h-16 rounded-2xl bg-indigo-50 border border-indigo-100 text-indigo-500 flex items-center justify-center mx-auto">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        <h3 class="mt-4 text-lg font-black text-gray-800">Belum ada peminjaman</h3>
                        <p class="text-sm text-gray-500 mt-1">Ajukan peminjaman pertama Anda melalui katalog aset.</p>
                        <a href="{{ route('borrowings.catalog') }}" class="mt-5 inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl text-xs font-bold shadow-md shadow-indigo-100 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                            Buka Katalog Aset
                        </a>
                    </div>
                @endforelse
            </div>

            @if($borrowings->hasPages())
                <div class="pt-2">{{ $borrowings->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
