<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full uppercase tracking-wider">Rekapitulasi Data</span>
                <h1 class="text-2xl font-black text-slate-800 mt-2">Laporan Peminjaman</h1>
                <p class="text-xs text-slate-500 mt-1">Pusat pemantauan dan rekap data transaksi peminjaman aset sekolah.</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('reports.csv', ['start_date' => $startDate, 'end_date' => $endDate, 'status' => $status ?? 'all']) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-5 py-2.5 rounded-xl shadow-md shadow-emerald-200 transition duration-150 text-sm flex items-center space-x-2">
                    <span>📥</span>
                    <span>Export Laporan</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- FILTER LAPORAN SECTION (MATCHING THE REFERENCE IMAGE EXACTLY) -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200/80 p-8 space-y-6">
                <h3 class="text-lg font-black text-slate-800">Filter Laporan</h3>

                <form action="{{ route('reports.index') }}" method="GET">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 items-end">
                        
                        <!-- Laporan Type Selector -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Jenis Laporan</label>
                            <select name="report_type" class="w-full bg-white border border-slate-200 rounded-2xl px-4 py-3 text-sm text-slate-700 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="peminjaman">Laporan Peminjaman</option>
                                <option value="aset">Laporan Inventaris Aset</option>
                            </select>
                        </div>

                        <!-- Rentang Tanggal / Tahun Filter -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Dari Tanggal</label>
                            <input type="date" name="start_date" value="{{ $startDate }}" class="w-full bg-white border border-slate-200 rounded-2xl px-4 py-3 text-sm text-slate-700 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Sampai Tanggal</label>
                            <input type="date" name="end_date" value="{{ $endDate }}" class="w-full bg-white border border-slate-200 rounded-2xl px-4 py-3 text-sm text-slate-700 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <!-- Status Filter -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Status Transaksi</label>
                            <select name="status" class="w-full bg-white border border-slate-200 rounded-2xl px-4 py-3 text-sm text-slate-700 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="all" {{ ($status ?? 'all') == 'all' ? 'selected' : '' }}>- Semua Status -</option>
                                <option value="pending" {{ ($status ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ ($status ?? '') == 'approved' ? 'selected' : '' }}>Approved / Dipinjam</option>
                                <option value="returned" {{ ($status ?? '') == 'returned' ? 'selected' : '' }}>Returned / Selesai</option>
                                <option value="rejected" {{ ($status ?? '') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>

                        <!-- Tombol Aksi Filter -->
                        <div class="lg:col-span-2 flex items-center space-x-3 pt-2">
                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-3 rounded-2xl shadow-md shadow-emerald-200 transition duration-150 text-sm flex items-center space-x-2">
                                <span>🔍</span>
                                <span>Tampilkan Laporan</span>
                            </button>
                            <a href="{{ route('reports.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold px-5 py-3 rounded-2xl transition duration-150 text-sm">
                                Reset Filter
                            </a>
                        </div>

                    </div>
                </form>
            </div>

            <!-- TABEL DATA LAPORAN -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200/80 overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-4 bg-slate-50/50">
                    <h3 class="text-lg font-black text-slate-800">Rekapitulasi Data ({{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }})</h3>
                    <div class="text-xs text-slate-500 font-medium">Total: {{ $borrowings->count() }} data ditemukan</div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-100/70 text-xs text-slate-500 uppercase tracking-widest">
                                <th class="p-5 font-bold">No</th>
                                <th class="p-5 font-bold">Nama Peminjam</th>
                                <th class="p-5 font-bold">Identitas (NISN/NIP)</th>
                                <th class="p-5 font-bold">Nama Aset / Barang</th>
                                <th class="p-5 font-bold text-center">Jumlah</th>
                                <th class="p-5 font-bold">Tanggal Pinjam</th>
                                <th class="p-5 font-bold">Status</th>
                                <th class="p-5 font-bold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-slate-100">
                            @forelse($borrowings as $index => $b)
                                <tr class="hover:bg-indigo-50/25 transition">
                                    <td class="p-5 font-mono text-xs text-slate-500">{{ $index + 1 }}</td>
                                    <td class="p-5 font-bold text-slate-800">{{ $b->user->name ?? '-' }}</td>
                                    <td class="p-5 font-mono text-xs text-slate-600">{{ $b->user->identifier_number ?? '-' }}</td>
                                    <td class="p-5 font-semibold text-indigo-600">{{ $b->asset?->display_name ?? '-' }}</td>
                                    <td class="p-5 text-center font-bold text-slate-700">
                                        <span class="bg-slate-100 px-3 py-1 rounded-xl text-xs">{{ $b->quantity }} unit</span>
                                    </td>
                                    <td class="p-5 text-slate-600 text-xs">{{ \Carbon\Carbon::parse($b->borrow_date)->format('d-m-Y') }}</td>
                                    <td class="p-5">
                                        <span class="px-3 py-1.5 rounded-xl text-xs font-extrabold uppercase tracking-wider
                                            @if($b->status == 'approved') bg-blue-100 text-blue-800 border border-blue-200
                                            @elseif($b->status == 'returned') bg-emerald-100 text-emerald-800 border border-emerald-200
                                            @elseif($b->status == 'pending') bg-amber-100 text-amber-800 border border-amber-200
                                            @else bg-rose-100 text-rose-800 border border-rose-200 @endif">
                                            {{ ucwords($b->status) }}
                                        </span>
                                    </td>
                                    <td class="p-5 text-center">
                                        <div class="flex justify-center items-center space-x-2">
                                            <a href="{{ route('borrowings.index') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-3.5 py-1.5 rounded-xl text-xs font-bold shadow-sm transition inline-flex items-center space-x-1">
                                                <span>📝</span>
                                                <span>Detail</span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="p-12 text-center text-slate-400 font-medium">Tidak ada data transaksi peminjaman pada rentang tanggal tersebut.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-6 bg-slate-50/50 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-slate-500 font-medium">
                    <div>Menampilkan 1 sampai {{ $borrowings->count() }} dari {{ $borrowings->count() }} entri</div>
                    <div class="flex items-center space-x-1">
                        <span class="px-3 py-1.5 rounded-xl bg-slate-200 text-slate-600 font-bold cursor-not-allowed">Previous</span>
                        <span class="px-3.5 py-1.5 rounded-xl bg-indigo-600 text-white font-bold">1</span>
                        <span class="px-3 py-1.5 rounded-xl bg-slate-200 text-slate-600 font-bold cursor-not-allowed">Next</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>