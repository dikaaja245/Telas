<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Aset</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow">
            @if($errors->any())
                <div class="mb-4 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <div>• {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('admin.assets.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori:</label>
                    <input type="text" name="category_name" list="category-options" value="{{ old('category_name') }}" placeholder="Pilih atau ketik kategori baru" class="w-full border-gray-300 rounded-md shadow-sm p-2 mb-1" required>
                    <datalist id="category-options">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->name }}"></option>
                        @endforeach
                    </datalist>
                    <p class="text-xs text-gray-500">Belum ada kategorinya? Ketik nama baru, otomatis dibuat.</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kode Aset (otomatis):</label>
                    <input type="text" value="{{ $nextAssetCode }}" class="w-full border-gray-300 rounded-md shadow-sm p-2 mb-1 bg-gray-100 text-gray-600 font-mono" readonly>
                    <p class="text-xs text-gray-500">Dibuat otomatis berurutan dari kode sebelumnya saat disimpan.</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Merk:</label>
                    <input type="text" name="brand" value="{{ old('brand') }}" placeholder="Contoh: Lenovo" class="w-full border-gray-300 rounded-md shadow-sm p-2">
                    <p class="text-xs text-gray-500">Boleh dikosongkan untuk barang tanpa merk (mis. kabel).</p>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Seri / Model:</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Idea Slim 3" class="w-full border-gray-300 rounded-md shadow-sm p-2" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Spesifikasi:</label>
                    <input type="text" name="specification" value="{{ old('specification') }}" placeholder="Contoh: RAM 8GB / SSD 512GB" class="w-full border-gray-300 rounded-md shadow-sm p-2">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi (otomatis):</label>
                    <input type="text" value="{{ $defaultLocation }}" class="w-full border-gray-300 rounded-md shadow-sm p-2 mb-1 bg-gray-100 text-gray-600" readonly>
                    <p class="text-xs text-gray-500">Lokasi otomatis diisi {{ $defaultLocation }}.</p>
                </div>
                <input type="number" name="total_stock" placeholder="Total Stok" class="w-full border p-2 mb-4" required>
                <select name="condition" class="w-full border p-2 mb-4">
                    <option value="baik">Baik</option>
                    <option value="rusak_ringan">Rusak Ringan</option>
                    <option value="rusak_berat">Rusak Berat</option>
                </select>
                <button class="w-full bg-blue-600 text-white p-2 rounded">Simpan</button>
            </form>
        </div>
    </div>
</x-app-layout>
