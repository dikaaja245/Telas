<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Aset & Tambah Stok</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow">
            <form action="{{ route('admin.assets.update', $asset->id) }}" method="POST">
                @csrf @method('PUT')
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori:</label>
                    <input type="text" name="category_name" list="category-options" value="{{ $asset->category->name ?? '' }}" class="w-full border-gray-300 rounded-md shadow-sm p-2 mb-1" required>
                    <datalist id="category-options">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->name }}"></option>
                        @endforeach
                    </datalist>
                    <p class="text-xs text-gray-500">Ketik nama baru bila ingin membuat kategori baru.</p>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kode Aset:</label>
                    <input type="text" name="asset_code" value="{{ $asset->asset_code }}" class="w-full border-gray-300 rounded-md shadow-sm p-2" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Merk:</label>
                    <input type="text" name="brand" value="{{ $asset->brand }}" placeholder="Contoh: Lenovo" class="w-full border-gray-300 rounded-md shadow-sm p-2">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Seri / Model:</label>
                    <input type="text" name="name" value="{{ $asset->name }}" class="w-full border-gray-300 rounded-md shadow-sm p-2" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Spesifikasi:</label>
                    <input type="text" name="specification" value="{{ $asset->specification }}" class="w-full border-gray-300 rounded-md shadow-sm p-2">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi:</label>
                    <input type="text" name="location" value="{{ $asset->location }}" class="w-full border-gray-300 rounded-md shadow-sm p-2" required>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Total Stok:</label>
                        <input type="number" name="total_stock" value="{{ $asset->total_stock }}" class="w-full border-gray-300 rounded-md shadow-sm p-2" min="1" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Stok Tersedia:</label>
                        <input type="number" name="available_stock" value="{{ $asset->available_stock }}" class="w-full border-gray-300 rounded-md shadow-sm p-2" min="0" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi:</label>
                    <select name="condition" class="w-full border-gray-300 rounded-md shadow-sm p-2">
                        <option value="baik" @selected($asset->condition == 'baik')>Berfungsi Baik</option>
                        <option value="rusak_ringan" @selected($asset->condition == 'rusak_ringan')>Perlu Perbaikan Ringan</option>
                        <option value="rusak_berat" @selected($asset->condition == 'rusak_berat')>Perlu Perbaikan Berat</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white p-2 rounded font-semibold hover:bg-blue-700">Perbarui Stok & Aset</button>
            </form>
        </div>
    </div>
</x-app-layout>
