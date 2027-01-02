<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <span class="text-[10px] font-black text-violet-300 bg-violet-500/10 border border-violet-500/25 px-3 py-1 rounded-full uppercase tracking-widest w-fit">Maintenance Center</span>
            <h1 class="text-2xl font-black text-white tracking-tight">Log Pemeliharaan Aset</h1>
            <p class="text-sm text-slate-400">Pantau dan kelola perbaikan kerusakan aset secara real-time.</p>
        </div>
    </x-slot>

    <div class="space-y-8">
        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-300 px-6 py-4 rounded-2xl shadow-sm font-bold flex items-center space-x-3">
                <span class="text-lg">✅</span><span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-slate-900 rounded-3xl shadow-xl border border-slate-800 overflow-hidden">
            <div class="p-8 border-b border-slate-800 bg-slate-950/40 flex flex-col md:flex-row justify-between items-center gap-4">
                <h3 class="text-lg font-black text-white">Daftar Log Pemeliharaan</h3>
                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('admin.maintenance.export') }}" class="bg-emerald-600 hover:bg-emerald-500 text-white font-black px-4 py-3 rounded-2xl shadow-lg shadow-emerald-600/20 transition-all text-[11px] flex items-center space-x-2 uppercase tracking-widest">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Export Excel</span>
                    </a>
                    <a href="{{ route('admin.maintenance.print') }}" target="_blank" rel="noopener" class="bg-slate-800 border border-slate-700 hover:bg-slate-700 text-slate-200 font-black px-4 py-3 rounded-2xl transition-all text-[11px] flex items-center space-x-2 uppercase tracking-widest">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>Cetak / PDF</span>
                    </a>
                    <a href="{{ route('admin.maintenance.create') }}" class="bg-gradient-to-r from-blue-500 to-violet-600 hover:from-blue-400 hover:to-violet-500 text-white font-black px-6 py-3 rounded-2xl shadow-xl shadow-violet-600/25 transition-all text-xs flex items-center space-x-2 uppercase tracking-widest">
                        <span>+</span>
                        <span>CATAT KERUSAKAN BARU</span>
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-950/60 text-[10px] text-slate-400 uppercase tracking-widest border-b border-slate-800">
                            <th class="p-6 font-black">Aset</th>
                            <th class="p-6 font-black">Deskripsi Kerusakan</th>
                            <th class="p-6 font-black">Tindakan Perbaikan</th>
                            <th class="p-6 font-black">Status</th>
                            <th class="p-6 font-black">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-slate-800">
                        @forelse($logs as $log)
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="p-6">
                                    <div class="font-bold text-white">{{ $log->asset?->display_name ?? 'Aset tidak ditemukan' }}</div>
                                    <div class="text-[10px] font-mono text-violet-300 font-bold">{{ $log->asset->asset_code ?? '#'.$log->asset_id }}</div>
                                </td>
                                <td class="p-6 text-slate-400">{{ $log->issue_description }}</td>
                                <td class="p-6 text-slate-400">{{ $log->repair_action ?? 'Belum diperbaiki' }}</td>
                                <td class="p-6">
                                    <span class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest border
                                        {{ $log->status == 'resolved' ? 'bg-emerald-500/10 text-emerald-300 border-emerald-500/20' : 'bg-rose-500/10 text-rose-300 border-rose-500/20' }}">
                                        {{ strtoupper($log->status) }}
                                    </span>
                                </td>
                                <td class="p-6">
                                    @if($log->status == 'in_progress')
                                        <form action="{{ route('admin.maintenance.resolve', $log->id) }}" method="POST" class="space-y-3">
                                            @csrf @method('PATCH')
                                            <input type="text" name="repair_action" placeholder="Tindakan (mis: ganti kabel)" class="w-full bg-slate-950 border border-slate-700 rounded-xl p-2.5 text-xs text-white placeholder-slate-400 focus:outline-none focus:border-violet-500 transition" required>
                                            <button class="bg-gradient-to-r from-emerald-500 to-emerald-600 text-white px-4 py-2 text-[10px] font-black rounded-xl hover:from-emerald-400 hover:to-emerald-500 w-full transition uppercase tracking-wider shadow-md shadow-emerald-500/20">SELESAIKAN</button>
                                        </form>
                                    @else
                                        <span class="text-[10px] font-bold text-slate-400">Selesai: {{ $log->resolved_at }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-12 text-center text-slate-400 font-medium italic">Tidak ada log pemeliharaan yang ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
