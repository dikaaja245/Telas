<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <span class="text-[10px] font-black text-violet-300 bg-violet-500/10 border border-violet-500/25 px-3 py-1 rounded-full uppercase tracking-widest w-fit">Maintenance Center</span>
            <h1 class="text-2xl font-black text-white tracking-tight">Catat Kerusakan Aset</h1>
            <p class="text-sm text-slate-400">Tambahkan log kerusakan baru untuk perbaikan aset sekolah.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-md mx-auto bg-slate-900 p-8 rounded-3xl shadow-xl border border-slate-800">
            <form action="{{ route('admin.maintenance.store') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Pilih Aset:</label>
                    <select name="asset_id" class="w-full bg-slate-950 border border-slate-700 rounded-xl p-3 text-xs font-semibold text-white focus:outline-none focus:border-violet-500 transition" required>
                        @foreach($assets as $asset)
                            <option value="{{ $asset->id }}">{{ $asset->display_name }} ({{ $asset->asset_code }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Kondisi Fisik Baru:</label>
                    <select name="condition" class="w-full bg-slate-950 border border-slate-700 rounded-xl p-3 text-xs font-semibold text-white focus:outline-none focus:border-violet-500 transition" required>
                        <option value="rusak_ringan">Rusak Ringan</option>
                        <option value="rusak_berat">Rusak Berat</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Deskripsi Kerusakan:</label>
                    <textarea name="issue_description" rows="3" class="w-full bg-slate-950 border border-slate-700 rounded-xl p-3 text-xs font-semibold text-white placeholder-slate-400 focus:outline-none focus:border-violet-500 transition" placeholder="Jelaskan detail kerusakan..." required></textarea>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-violet-600 hover:from-blue-400 hover:to-violet-500 text-white p-3.5 rounded-xl font-black text-xs uppercase tracking-widest shadow-lg shadow-violet-600/25 transition-all">Simpan Log Perbaikan</button>
            </form>
        </div>
    </div>
</x-app-layout>
