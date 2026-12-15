<x-app-layout>
    <!-- Welcome Header / Hero Section -->
    <div class="mb-8 p-6 bg-gradient-to-r from-[#0066FF] to-[#6366F1] rounded-[24px] text-white shadow-lg flex items-center justify-between">
        <div class="max-w-xl">
            <h2 class="text-2xl font-bold mb-2">Selamat Datang di</h2>
            <h1 class="text-4xl font-extrabold mb-3">TELAS Admin Panel</h1>
            <p class="text-blue-100 font-medium opacity-90">Kelola data kategori dengan mudah dan efisien.</p>
        </div>
        <!-- Illustrasi Laptop -->
        <div class="hidden md:block w-48 h-auto opacity-90">
            <svg viewBox="0 0 200 150" class="w-full h-full fill-white">
                <!-- Laptop illustration simplified -->
                <rect x="20" y="20" width="160" height="100" rx="6" fill="white" fill-opacity="0.2"/>
                <rect x="30" y="30" width="140" height="80" rx="2" fill="white"/>
                <path d="M70 50 L130 70 L70 90 Z" fill="#0066FF"/>
                <rect x="10" y="120" width="180" height="10" rx="3" fill="white" fill-opacity="0.5"/>
            </svg>
        </div>
    </div>

    <!-- Tambah Kategori Baru -->
    <div class="bg-white p-6 rounded-[24px] shadow-sm border border-gray-100 mb-8">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </div>
            <h3 class="text-xl font-extrabold text-gray-800">Tambah Kategori Baru</h3>
        </div>
        
        <form action="{{ route('admin.categories.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @csrf
            <div class="relative">
                <span class="absolute left-3 top-3.5 text-gray-400">🏷️</span>
                <input type="text" name="name" placeholder="Nama Kategori (Contoh: Printer)" class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500" required>
            </div>
            <div class="relative">
                <span class="absolute left-3 top-3.5 text-gray-400">✏️</span>
                <input type="text" name="description" placeholder="Deskripsi singkat" class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
            </div>
            <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold hover:bg-indigo-700 flex items-center justify-center gap-2 shadow-lg shadow-indigo-200">
                <span class="text-lg">+</span> Tambah
            </button>
        </form>
    </div>

    <!-- Daftar Kategori -->
    <div class="bg-white p-6 rounded-[24px] shadow-sm border border-gray-100">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9l-2-2H5a2 2 0 00-2 2v5a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="text-xl font-extrabold text-gray-800">Daftar Kategori</h3>
            </div>
            <div class="relative w-64">
                <span class="absolute left-3 top-3 text-gray-400">🔍</span>
                <input type="text" placeholder="Cari kategori..." class="w-full pl-9 pr-4 py-2 bg-gray-50 rounded-full border border-gray-200 focus:bg-white transition">
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($categories as $cat)
                <div class="bg-white border border-gray-100 p-6 rounded-2xl shadow-sm hover:shadow-md transition text-center group">
                    <div class="w-16 h-16 mx-auto bg-gray-50 rounded-full flex items-center justify-center mb-4 group-hover:bg-indigo-50 transition">
                        <span class="text-2xl">💻</span>
                    </div>
                    <h4 class="font-bold text-gray-800 mb-4">{{ $cat->name }}</h4>
                    <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-500 text-sm font-bold flex items-center justify-center gap-1 mx-auto hover:text-red-700">
                            🗑️ Hapus
                        </button>
                    </form>
                </div>
            @endforeach
            @if($categories->isEmpty())
                <p class="col-span-full text-center text-gray-500 py-10">Belum ada kategori yang ditambahkan.</p>
            @endif
        </div>
    </div>
</x-app-layout>