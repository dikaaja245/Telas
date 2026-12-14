<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full uppercase tracking-wider">Manajemen Inventaris</span>
                <h1 class="text-2xl font-black text-slate-800 mt-2">Kelola Data Aset</h1>
                <p class="text-xs text-slate-500 mt-1">Pusat kontrol data inventaris peralatan dan perangkat sekolah.</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.assets.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-5 py-2.5 rounded-xl shadow-md shadow-indigo-200 transition duration-150 text-sm flex items-center space-x-2">
                    <span>+</span>
                    <span>Tambah Aset Baru</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl shadow-sm font-medium flex items-center space-x-3">
                    <span>✨</span><span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- KARTU RINGKASAN STATISTIK (ALA SIMASET) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Total Aset -->
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200/80 relative overflow-hidden transition hover:shadow-md">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Total Jenis Aset</p>
                            <h3 class="text-3xl font-black text-slate-800 mt-2">{{ $assets->total() }} <span class="text-sm font-normal text-slate-400">item</span></h3>
                        </div>
                        <div class="p-3 bg-blue-50 text-blue-600 rounded-2xl text-lg font-bold">📦</div>
                    </div>
                    <div class="mt-4 text-xs font-semibold text-emerald-600 flex items-center space-x-1">
                        <span>↑ 100%</span><span class="text-slate-400 font-normal">dari total inventaris</span>
                    </div>
                </div>

                <!-- Aset Kondisi Baik -->
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200/80 relative overflow-hidden transition hover:shadow-md">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Kondisi Baik</p>
                            <h3 class="text-3xl font-black text-slate-800 mt-2">
                                {{ $conditionBaikCount ?? \App\Models\Asset::where('condition', 'baik')->count() }} <span class="text-sm font-normal text-slate-400">item</span>
                            </h3>
                        </div>
                        <div class="p-3 bg-emerald-50 text-emerald-600 rounded-2xl text-lg font-bold">🛡️</div>
                    </div>
                    <div class="mt-4 text-xs font-semibold text-emerald-600 flex items-center space-x-1">
                        <span>✓ Aman</span><span class="text-slate-400 font-normal">siap dipinjam</span>
                    </div>
                </div>

                <!-- Perlu Perhatian / Rusak -->
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200/80 relative overflow-hidden transition hover:shadow-md">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Perlu Perhatian</p>
                            <h3 class="text-3xl font-black text-slate-800 mt-2">
                                {{ $perluPerhatianCount ?? \App\Models\Asset::whereIn('condition', ['rusak_ringan', 'rusak_berat'])->count() }} <span class="text-sm font-normal text-slate-400">item</span>
                            </h3>
                        </div>
                        <div class="p-3 bg-rose-50 text-rose-600 rounded-2xl text-lg font-bold">⚠️</div>
                    </div>
                    <div class="mt-4 text-xs font-semibold text-rose-600 flex items-center space-x-1">
                        <span>Maintenance</span><span class="text-slate-400 font-normal">dalam perbaikan</span>
                    </div>
                </div>

                <!-- Total Unit Fisik Keseluruhan -->
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200/80 relative overflow-hidden transition hover:shadow-md">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Akumulasi Unit</p>
                            <h3 class="text-3xl font-black text-slate-800 mt-2">{{ $totalUnitCount ?? \App\Models\Asset::sum('total_stock') }} <span class="text-sm font-normal text-slate-400">unit</span></h3>
                        </div>
                        <div class="p-3 bg-indigo-50 text-indigo-600 rounded-2xl text-lg font-bold">📊</div>
                    </div>
                    <div class="mt-4 text-xs font-semibold text-indigo-600 flex items-center space-x-1">
                        <span>Total Fisik</span><span class="text-slate-400 font-normal">sekolah</span>
                    </div>
                </div>
            </div>

            <!-- TABEL DATA ASET UTAMA -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200/80 overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-4 bg-slate-50/50">
                    <h3 class="text-lg font-black text-slate-800">Daftar Inventaris & Stok Aset</h3>
                    <div class="text-xs text-slate-500 font-medium">Menampilkan seluruh data secara real-time</div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-100/70 text-xs text-slate-500 uppercase tracking-widest">
                                <th class="p-5 font-bold">Kode Aset</th>
                                <th class="p-5 font-bold">Nama Barang</th>
                                <th class="p-5 font-bold">Kategori</th>
                                <th class="p-5 font-bold">Lokasi</th>
                                <th class="p-5 font-bold text-center">Stok Tersedia / Total</th>
                                <th class="p-5 font-bold">Kondisi</th>
                                <th class="p-5 font-bold text-center">Aksi & Manajemen Stok</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-slate-100">
                            @forelse($assets as $asset)
                                <tr class="hover:bg-indigo-50/25 transition">
                                    <td class="p-5 font-mono font-bold text-xs text-indigo-600">{{ $asset->asset_code }}</td>
                                    <td class="p-5 font-bold text-slate-800">{{ $asset->name }}</td>
                                    <td class="p-5 text-slate-600">
                                        <span class="bg-slate-100 text-slate-700 px-2.5 py-1 rounded-lg text-xs font-semibold">{{ $asset->category->name ?? '-' }}</span>
                                    </td>
                                    <td class="p-5 text-slate-600 text-xs">{{ $asset->location }}</td>
                                    <td class="p-5 text-center">
                                        <span class="bg-blue-50 text-blue-700 font-black px-3 py-1.5 rounded-xl border border-blue-100 text-xs">
                                            {{ $asset->available_stock }} <span class="text-slate-400 font-normal">/ {{ $asset->total_stock }}</span>
                                        </span>
                                    </td>
                                    <td class="p-5">
                                        <span class="px-3 py-1.5 rounded-xl text-xs font-extrabold uppercase tracking-wider
                                            @if($asset->condition == 'baik') bg-emerald-100 text-emerald-800 border border-emerald-200
                                            @elseif($asset->condition == 'rusak_ringan') bg-amber-100 text-amber-800 border border-amber-200
                                            @else bg-rose-100 text-rose-800 border border-rose-200 @endif">
                                            {{ ucwords(str_replace('_', ' ', $asset->condition)) }}
                                        </span>
                                    </td>
                                    <td class="p-5 text-center">
                                        <div class="flex justify-center items-center space-x-2">
                                            <!-- Tambah Stok Cepat -->
                                            <form action="{{ route('admin.assets.add-stock', $asset->id) }}" method="POST" class="flex items-center space-x-1">
                                                @csrf
                                                <input type="number" name="amount" value="1" min="1" class="border border-slate-200 rounded-xl p-1.5 w-14 text-xs text-center focus:ring-indigo-500 focus:border-indigo-500" required>
                                                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-xl text-xs font-bold shadow-sm transition whitespace-nowrap">+ Stok</button>
                                            </form>

                                            <a href="{{ route('admin.assets.edit', $asset->id) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-3.5 py-1.5 rounded-xl text-xs font-bold shadow-sm transition inline-block">Edit</a>

                                            <form action="{{ route('admin.assets.destroy', $asset->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus aset ini?')">
                                                @csrf @method('DELETE')
                                                <button class="bg-rose-600 hover:bg-rose-700 text-white px-3 py-1.5 rounded-xl text-xs font-bold shadow-sm transition">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="p-12 text-center text-slate-400 font-medium">Belum ada data aset yang terdaftar.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-6 bg-slate-50/50 border-t border-slate-100">
                    {{ $assets->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>