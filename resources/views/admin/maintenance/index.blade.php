<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <span class="text-[10px] font-black text-amber-400 bg-amber-500/10 border border-amber-500/20 px-3 py-1 rounded-full uppercase tracking-widest w-fit">Maintenance Center</span>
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
                <a href="{{ route('admin.maintenance.create') }}" class="bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-slate-950 font-black px-6 py-3 rounded-2xl shadow-xl shadow-amber-500/20 transition-all text-xs flex items-center space-x-2 uppercase tracking-widest">
                    <span>+</span>
                    <span>CATAT KERUSAKAN BARU</span>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-950/60 text-[10px] text-slate-500 uppercase tracking-widest border-b border-slate-800">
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
                                    <div class="text-[10px] font-mono text-amber-400 font-bold">{{ $log->asset->asset_code ?? '#'.$log->asset_id }}</div>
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
                                            <input type="text" name="repair_action" placeholder="Tindakan (mis: ganti kabel)" class="w-full bg-slate-950 border border-slate-700 rounded-xl p-2.5 text-xs text-white placeholder-slate-500 focus:outline-none focus:border-amber-500 transition" required>
                                            <button class="bg-gradient-to-r from-emerald-500 to-emerald-600 text-slate-950 px-4 py-2 text-[10px] font-black rounded-xl hover:from-emerald-400 hover:to-emerald-500 w-full transition uppercase tracking-wider shadow-md shadow-emerald-500/20">SELESAIKAN</button>
                                        </form>
                                    @else
                                        <span class="text-[10px] font-bold text-slate-500">Selesai: {{ $log->resolved_at }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-12 text-center text-slate-500 font-medium italic">Tidak ada log pemeliharaan yang ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
