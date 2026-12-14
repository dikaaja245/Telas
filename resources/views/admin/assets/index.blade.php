<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Data Aset & Manajemen Stok</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-lg text-gray-700">Daftar Inventaris Aset</h3>
                    <a href="{{ route('admin.assets.create') }}" class="bg-green-600 text-white px-4 py-2 rounded text-sm font-semibold hover:bg-green-700">+ Tambah Aset Baru</a>
                </div>

                <table class="w-full mt-4 border-collapse text-sm">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="p-3 border">Kode Aset</th>
                            <th class="p-3 border">Nama Barang</th>
                            <th class="p-3 border">Kategori</th>
                            <th class="p-3 border">Lokasi</th>
                            <th class="p-3 border text-center">Stok Tersedia / Total</th>
                            <th class="p-3 border">Kondisi</th>
                            <th class="p-3 border text-center">Aksi / Tambah Stok Cepat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($assets as $asset)
                            <tr>
                                <td class="p-3 border font-mono font-medium">{{ $asset->asset_code }}</td>
                                <td class="p-3 border font-semibold">{{ $asset->name }}</td>
                                <td class="p-3 border">{{ $asset->category->name ?? '-' }}</td>
                                <td class="p-3 border">{{ $asset->location }}</td>
                                <td class="p-3 border text-center">
                                    <span class="bg-blue-100 text-blue-800 font-bold px-2 py-1 rounded">
                                        {{ $asset->available_stock }} / {{ $asset->total_stock }}
                                    </span>
                                </td>
                                <td class="p-3 border">
                                    <span class="px-2 py-1 rounded text-xs font-semibold 
                                        @if($asset->condition == 'baik') bg-green-100 text-green-800
                                        @elseif($asset->condition == 'rusak_ringan') bg-yellow-100 text-yellow-800
                                        @else bg-red-100 text-red-800 @endif">
                                        {{ ucwords(str_replace('_', ' ', $asset->condition)) }}
                                    </span>
                                </td>
                                <td class="p-3 border text-center">
                                    <div class="flex justify-center items-center space-x-2">
                                        <!-- Form Tambah Stok Cepat -->
                                        <form action="{{ route('admin.assets.add-stock', $asset->id) }}" method="POST" class="flex items-center space-x-1">
                                            @csrf
                                            <input type="number" name="amount" value="1" min="1" class="border rounded p-1 w-16 text-xs text-center" required>
                                            <button type="submit" class="bg-green-600 text-white px-2 py-1 rounded text-xs hover:bg-green-700 whitespace-nowrap">+ Stok</button>
                                        </form>

                                        <a href="{{ route('admin.assets.edit', $asset->id) }}" class="bg-indigo-600 text-white px-3 py-1 rounded text-xs hover:bg-indigo-700 inline-block">Edit</a>
                                        
                                        <form action="{{ route('admin.assets.destroy', $asset->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus aset ini?')">
                                            @csrf @method('DELETE')
                                            <button class="bg-red-600 text-white px-3 py-1 rounded text-xs hover:bg-red-700">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">{{ $assets->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
