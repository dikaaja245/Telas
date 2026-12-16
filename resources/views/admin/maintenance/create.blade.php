<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Catat Kerusakan Aset</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow">
            <form action="{{ route('admin.maintenance.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Aset:</label>
                    <select name="asset_id" class="w-full border-gray-300 rounded-md shadow-sm p-2" required>
                        @foreach($assets as $asset)
                            <option value="{{ $asset->id }}">{{ $asset->display_name }} ({{ $asset->asset_code }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi Fisik Baru:</label>
                    <select name="condition" class="w-full border-gray-300 rounded-md shadow-sm p-2" required>
                        <option value="rusak_ringan">Rusak Ringan</option>
                        <option value="rusak_berat">Rusak Berat</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Kerusakan:</label>
                    <textarea name="issue_description" rows="3" class="w-full border-gray-300 rounded-md shadow-sm p-2" placeholder="Jelaskan detail kerusakan..." required></textarea>
                </div>

                <button type="submit" class="w-full bg-red-600 text-white p-2 rounded font-semibold hover:bg-red-700">Simpan Log Perbaikan</button>
            </form>
        </div>
    </div>
</x-app-layout>
