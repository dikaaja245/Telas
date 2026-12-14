<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Katalog Aset & Peminjaman TELAS</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded shadow">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded shadow">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- KARTU IDENTITAS PEMINJAM -->
            <div class="bg-white rounded-xl shadow-lg border-2 border-blue-500 p-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <span class="bg-blue-600 text-white text-xs font-bold px-3 py-1.5 rounded uppercase tracking-wider shadow">PROFIL PEMINJAM</span>
                    <h3 class="text-3xl font-extrabold text-blue-900 mt-3">{{ auth()->user()->name }}</h3>
                    <p class="text-blue-600 text-sm mt-1">Peran: <span class="capitalize font-bold bg-blue-100 px-2 py-0.5 rounded">{{ auth()->user()->role }}</span></p>
                </div>
                <div class="bg-blue-50 rounded-lg p-5 border border-blue-200 w-full md:w-auto grid grid-cols-2 sm:grid-cols-3 gap-4 text-blue-900">
                    <div>
                        <span class="block text-[10px] font-bold text-blue-500 uppercase tracking-widest">NISN / NIP</span>
                        <span class="font-bold text-lg block mt-0.5">{{ auth()->user()->identifier_number ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="block text-[10px] font-bold text-blue-500 uppercase tracking-widest">Kelas</span>
                        <span class="font-bold text-lg block mt-0.5">{{ auth()->user()->kelas ?? 'Umum / Guru' }}</span>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <span class="block text-[10px] font-bold text-blue-500 uppercase tracking-widest">Jurusan</span>
                        <span class="font-bold text-lg block mt-0.5">{{ auth()->user()->jurusan ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- Grid Katalog Aset -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($assets as $asset)
                    <div class="bg-white overflow-hidden shadow-md rounded-lg p-6 flex flex-col justify-between border border-gray-200">
                        <div>
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="text-lg font-bold text-gray-800">{{ $asset->name }}</h3>
                                <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded font-semibold">{{ $asset->category->name ?? 'Umum' }}</span>
                            </div>
                            <p class="text-xs text-gray-500 mb-1">Kode: <span class="font-mono font-medium">{{ $asset->asset_code }}</span></p>
                            <p class="text-xs text-gray-500 mb-3">Lokasi: {{ $asset->location }}</p>
                            
                            <div class="bg-gray-50 p-2 rounded mb-4 text-sm flex justify-between items-center">
                                <span class="text-gray-600">Stok Tersedia:</span>
                                <span class="font-bold text-blue-600">{{ $asset->available_stock }} / {{ $asset->total_stock }} Unit</span>
                            </div>
                        </div>

                        <!-- Form Peminjaman -->
                        <form action="{{ route('borrowings.store') }}" method="POST" class="mt-2 space-y-3 border-t pt-3">
                            @csrf
                            <input type="hidden" name="asset_id" value="{{ $asset->id }}">
                            
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Jumlah Pinjam:</label>
                                <input type="number" name="quantity" class="w-full border-gray-300 rounded-md shadow-sm text-sm p-1.5" placeholder="1" min="1" max="{{ $asset->available_stock }}" required>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Tgl Pinjam:</label>
                                    <input type="date" name="borrow_date" class="w-full border-gray-300 rounded-md shadow-sm text-xs p-1.5" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">Tgl Kembali:</label>
                                    <input type="date" name="return_plan_date" class="w-full border-gray-300 rounded-md shadow-sm text-xs p-1.5" min="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Tujuan Peminjaman:</label>
                                <textarea name="purpose" rows="2" class="w-full border-gray-300 rounded-md shadow-sm text-sm p-1.5" placeholder="Contoh: Praktikum Jaringan Komputer" required></textarea>
                            </div>

                            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-md shadow transition duration-150 ease-in-out text-sm flex items-center justify-center">
                                🚀 Ajukan Pinjam Sekarang
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $assets->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Katalog Aset & Peralatan') }}
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl shadow-sm font-medium flex items-center space-x-3">
                    <span>✨</span><span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-4 rounded-2xl shadow-sm">
                    <ul class="list-disc pl-5 space-y-1 text-sm font-medium">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- KARTU IDENTITAS PEMINJAM (MODERN CARD) -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-50 rounded-full blur-2xl -z-0"></div>
                <div class="relative z-10">
                    <span class="bg-indigo-50 text-indigo-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider border border-indigo-100">Profil Peminjam Aktif</span>
                    <h3 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mt-2">{{ auth()->user()->name }}</h3>
                    <p class="text-gray-500 text-sm mt-1">Peran: <span class="capitalize font-bold text-indigo-600">{{ auth()->user()->role }}</span></p>
                </div>
                <div class="bg-gray-50 rounded-xl p-4 sm:p-5 border border-gray-100 w-full md:w-auto grid grid-cols-2 sm:grid-cols-3 gap-6 relative z-10">
                    <div>
                        <span class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest">NISN / NIP</span>
                        <span class="font-bold text-gray-800 text-base block mt-0.5">{{ auth()->user()->identifier_number ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest">Kelas</span>
                        <span class="font-bold text-gray-800 text-base block mt-0.5">{{ auth()->user()->kelas ?? 'Umum / Guru' }}</span>
                    </div>
                    <div class="col-span-2 sm:col-span-1">
                        <span class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest">Jurusan</span>
                        <span class="font-bold text-gray-800 text-base block mt-0.5">{{ auth()->user()->jurusan ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- GRID KATALOG ASET -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($assets as $asset)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 flex flex-col justify-between transition duration-200 hover:shadow-md">
                        <div>
                            <div class="flex justify-between items-start mb-3">
                                <h3 class="text-lg font-bold text-gray-900 leading-snug">{{ $asset->name }}</h3>
                                <span class="bg-gray-100 text-gray-700 text-[10px] font-extrabold px-2.5 py-1 rounded-lg uppercase tracking-wider">{{ $asset->category->name ?? 'Umum' }}</span>
                            </div>
                            <p class="text-xs text-gray-400 mb-1">Kode: <span class="font-mono font-medium text-gray-600">{{ $asset->asset_code }}</span></p>
                            <p class="text-xs text-gray-400 mb-4">Lokasi: <span class="text-gray-600">{{ $asset->location }}</span></p>
                            
                            <div class="bg-indigo-50/50 p-3 rounded-xl mb-4 text-sm flex justify-between items-center border border-indigo-50">
                                <span class="text-indigo-900/70 font-medium">Stok Tersedia:</span>
                                <span class="font-extrabold text-indigo-600 text-base">{{ $asset->available_stock }} <span class="text-xs text-gray-400 font-normal">/ {{ $asset->total_stock }} Unit</span></span>
                            </div>
                        </div>

                        <!-- Form Peminjaman -->
                        <form action="{{ route('borrowings.store') }}" method="POST" class="space-y-3 pt-3 border-t border-gray-100">
                            @csrf
                            <input type="hidden" name="asset_id" value="{{ $asset->id }}">
                            
                            <div>
                                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1">Jumlah Pinjam:</label>
                                <input type="number" name="quantity" class="w-full border-gray-200 rounded-xl shadow-sm text-sm p-2.5 focus:border-indigo-500 focus:ring-indigo-500" placeholder="1" min="1" max="{{ $asset->available_stock }}" required>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1">Tgl Pinjam:</label>
                                    <input type="date" name="borrow_date" class="w-full border-gray-200 rounded-xl shadow-sm text-xs p-2.5 focus:border-indigo-500 focus:ring-indigo-500" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1">Tgl Kembali:</label>
                                    <input type="date" name="return_plan_date" class="w-full border-gray-200 rounded-xl shadow-sm text-xs p-2.5 focus:border-indigo-500 focus:ring-indigo-500" min="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1">Tujuan Peminjaman:</label>
                                <textarea name="purpose" rows="2" class="w-full border-gray-200 rounded-xl shadow-sm text-sm p-2.5 focus:border-indigo-500 focus:ring-indigo-500" placeholder="Contoh: Praktikum Jaringan Komputer" required></textarea>
                            </div>

                            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-4 rounded-xl shadow-sm shadow-indigo-200 transition duration-150 ease-in-out text-sm flex items-center justify-center space-x-2">
                                <span>🚀</span>
                                <span>Ajukan Pinjam Sekarang</span>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $assets->links() }}
            </div>
        </div>
    </div>
</x-app-layout>