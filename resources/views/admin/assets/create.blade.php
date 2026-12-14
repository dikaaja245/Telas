<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tambah Aset</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow">
            <form action="{{ route('admin.assets.store') }}" method="POST">
                @csrf
                <select name="category_id" class="w-full border p-2 mb-4" required>
                    @foreach($categories as $cat) <option value="{{ $cat->id }}">{{ $cat->name }}</option> @endforeach
                </select>
                <input type="text" name="asset_code" placeholder="Kode Aset" class="w-full border p-2 mb-4" required>
                <input type="text" name="name" placeholder="Nama Barang" class="w-full border p-2 mb-4" required>
                <input type="text" name="location" placeholder="Lokasi" class="w-full border p-2 mb-4" required>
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
