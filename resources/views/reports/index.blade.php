<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <span class="text-[10px] font-black text-violet-300 bg-violet-500/10 border border-violet-500/25 px-3 py-1 rounded-full uppercase tracking-widest">Rekapitulasi Data</span>
                <h1 class="text-2xl font-black text-white mt-2 tracking-tight">Laporan Peminjaman</h1>
                <p class="text-sm text-slate-400 mt-1">Pusat pemantauan dan rekap data transaksi peminjaman aset sekolah.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('reports.print', ['start_date' => $startDate, 'end_date' => $endDate, 'status' => $status ?? 'all']) }}" target="_blank" rel="noopener" class="bg-slate-800 border border-slate-700 hover:bg-slate-700 text-slate-200 font-black px-5 py-3 rounded-2xl transition-all text-xs flex items-center space-x-2 uppercase tracking-widest">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>Cetak / PDF</span>
                </a>
                <a href="{{ route('reports.csv', ['start_date' => $startDate, 'end_date' => $endDate, 'status' => $status ?? 'all']) }}" class="bg-gradient-to-r from-blue-500 to-violet-600 hover:from-blue-400 hover:to-violet-500 text-white font-black px-6 py-3 rounded-2xl shadow-xl shadow-violet-600/25 transition-all text-xs flex items-center space-x-2 uppercase tracking-widest">
                    <span>📥</span>
                    <span>Export Excel</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-8">

        <!-- FILTER LAPORAN SECTION -->
        <div class="bg-slate-900 rounded-3xl border border-slate-800 p-8 space-y-6 shadow-xl">
            <h3 class="text-lg font-black text-white">Filter Laporan</h3>

            <form action="{{ route('reports.index') }}" method="GET">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-end">

                    <!-- Laporan Type Selector -->
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Jenis Laporan</label>
                        <select name="report_type" class="w-full bg-slate-950 border border-slate-700 rounded-2xl px-4 py-3 text-sm font-semibold text-white focus:outline-none focus:border-violet-500 transition">
                            <option value="peminjaman">Laporan Peminjaman</option>
                            <option value="aset">Laporan Inventaris Aset</option>
                        </select>
                    </div>

                    <!-- Rentang Tanggal / Tahun Filter -->
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Dari Tanggal</label>
                        <input type="date" name="start_date" value="{{ $startDate }}" class="w-full bg-slate-950 border border-slate-700 rounded-2xl px-4 py-3 text-sm font-semibold text-white focus:outline-none focus:border-violet-500 transition">
                    </div>

                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="{{ $endDate }}" class="w-full bg-slate-950 border border-slate-700 rounded-2xl px-4 py-3 text-sm font-semibold text-white focus:outline-none focus:border-violet-500 transition">
                    </div>

                    <!-- Status Filter -->
                    <div class="space-y-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Status Transaksi</label>
                        <select name="status" class="w-full bg-slate-950 border border-slate-700 rounded-2xl px-4 py-3 text-sm font-semibold text-white focus:outline-none focus:border-violet-500 transition">
                            <option value="all" {{ ($status ?? 'all') == 'all' ? 'selected' : '' }}>- Semua Status -</option>
                            <option value="pending" {{ ($status ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ ($status ?? '') == 'approved' ? 'selected' : '' }}>Approved / Dipinjam</option>
                            <option value="returned" {{ ($status ?? '') == 'returned' ? 'selected' : '' }}>Returned / Selesai</option>
                            <option value="rejected" {{ ($status ?? '') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>

                    <!-- Tombol Aksi Filter -->
                    <div class="lg:col-span-2 flex items-center space-x-3 pt-2">
                        <button type="submit" class="bg-gradient-to-r from-blue-500 to-violet-600 hover:from-blue-400 hover:to-violet-500 text-white font-black px-6 py-3 rounded-2xl shadow-xl shadow-violet-600/25 transition-all text-xs flex items-center space-x-2 uppercase tracking-widest">
                            <span>🔍</span>
                            <span>Tampilkan Laporan</span>
                        </button>
                        <a href="{{ route('reports.index') }}" class="bg-slate-800 border border-slate-700 hover:bg-slate-700 text-slate-300 font-black px-5 py-3 rounded-2xl transition-all text-xs uppercase tracking-widest">
                            Reset Filter
                        </a>
                    </div>

                </div>
            </form>
        </div>

        <!-- TABEL DATA LAPORAN -->
        <div class="bg-slate-900 rounded-3xl shadow-xl border border-slate-800 overflow-hidden">
            <div class="p-6 border-b border-slate-800 flex flex-col sm:flex-row justify-between items-center gap-4">
                <h3 class="text-lg font-black text-white">Rekapitulasi Data ({{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }})</h3>
                <div class="text-xs text-violet-300 font-bold bg-violet-500/10 border border-violet-500/25 px-3 py-1.5 rounded-full">Total: {{ $borrowings->count() }} data ditemukan</div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-950/60 text-[10px] text-slate-400 uppercase tracking-widest border-b border-slate-800">
                            <th class="p-5 font-black">No</th>
                            <th class="p-5 font-black">Nama Peminjam</th>
                            <th class="p-5 font-black">Identitas (NISN/NIP)</th>
                            <th class="p-5 font-black">Nama Aset / Barang</th>
                            <th class="p-5 font-black text-center">Jumlah</th>
                            <th class="p-5 font-black">Tanggal Pinjam</th>
                            <th class="p-5 font-black">Status</th>
                            <th class="p-5 font-black text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-slate-800">
                        @forelse($borrowings as $index => $b)
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="p-5 font-mono text-xs text-slate-400">{{ $index + 1 }}</td>
                                <td class="p-5 font-bold text-white">{{ $b->user->name ?? '-' }}</td>
                                <td class="p-5 font-mono text-xs text-slate-400">{{ $b->user->identifier_number ?? '-' }}</td>
                                <td class="p-5 font-bold text-violet-300">{{ $b->asset?->display_name ?? '-' }}</td>
                                <td class="p-5 text-center font-bold text-slate-300">
                                    <span class="bg-slate-800 border border-slate-700 px-3 py-1 rounded-xl text-xs text-violet-300">{{ $b->quantity }} unit</span>
                                </td>
                                <td class="p-5 text-slate-400 text-xs">{{ \Carbon\Carbon::parse($b->borrow_date)->format('d-m-Y') }}</td>
                                <td class="p-5">
                                    <span class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest border
                                        @if($b->status == 'approved') bg-blue-500/10 text-blue-300 border-blue-500/20
                                        @elseif($b->status == 'returned') bg-emerald-500/10 text-emerald-300 border-emerald-500/20
                                        @elseif($b->status == 'pending') bg-violet-500/10 text-violet-200 border-violet-500/25
                                        @else bg-rose-500/10 text-rose-300 border-rose-500/20 @endif">
                                        {{ ucwords($b->status) }}
                                    </span>
                                </td>
                                <td class="p-5 text-center">
                                    <div class="flex justify-center items-center space-x-2">
                                        <a href="{{ route('borrowings.index') }}" class="bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-md transition inline-flex items-center space-x-1">
                                            <span>📝</span>
                                            <span>Detail</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="p-12 text-center text-slate-400 font-medium italic">Tidak ada data transaksi peminjaman pada rentang tanggal tersebut.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-6 bg-slate-950/40 border-t border-slate-800 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-slate-400 font-medium">
                <div>Menampilkan 1 sampai {{ $borrowings->count() }} dari {{ $borrowings->count() }} entri</div>
                <div class="flex items-center space-x-1">
                    <span class="px-3 py-1.5 rounded-xl bg-slate-800 text-slate-400 font-bold cursor-not-allowed">Previous</span>
                    <span class="px-3.5 py-1.5 rounded-xl bg-violet-600 text-white font-black">1</span>
                    <span class="px-3.5 py-1.5 rounded-xl bg-slate-800 text-slate-400 font-bold cursor-not-allowed">Next</span>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
