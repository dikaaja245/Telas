<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Kategori Aset</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Tambah Kategori -->
            <div class="bg-white p-6 shadow rounded-lg">
                <h3 class="text-lg font-bold mb-4">Tambah Kategori Baru</h3>
                <form action="{{ route('admin.categories.store') }}" method="POST" class="flex gap-2">
                    @csrf
                    <input type="text" name="name" placeholder="Nama Kategori (Contoh: Printer)" class="flex-1 border rounded-md p-2" required>
                    <textarea name="description" placeholder="Deskripsi singkat" class="flex-1 border rounded-md p-2" rows="1"></textarea>
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-md font-semibold hover:bg-green-700">Tambah</button>
                </form>
            </div>

            <!-- Daftar Kategori -->
            <div class="bg-white p-6 shadow rounded-lg">
                <h3 class="text-lg font-bold mb-4">Daftar Kategori</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($categories as $cat)
                        <div class="flex items-center gap-2 bg-gray-50 p-2 rounded-md border">
                            <span class="font-medium text-sm">{{ $cat->name }}</span>
                            <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori {{ $cat->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 text-xs font-bold">Hapus</button>
                            </form>
                        </div>
                    @endforeach
                    @if($categories->isEmpty())
                        <p class="text-gray-500 text-sm">Belum ada kategori.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
