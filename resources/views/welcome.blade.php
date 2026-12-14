<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>TELAS Sekolah - Telkom Equipment & Asset System</title>
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-gray-50 text-gray-800">
        <div class="min-h-screen flex flex-col justify-between">
            <!-- Header / Navbar -->
            <header class="bg-white shadow-sm">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex justify-between items-center">
                    <div class="flex items-center space-x-2">
                        <span class="bg-indigo-600 text-white font-bold px-3 py-1.5 rounded-lg text-lg shadow-lg">TELAS</span>
                        <span class="font-semibold text-gray-700 hidden sm:inline">www.telas-sekolah.com</span>
                    </div>
                    <div>
                        @if (Route::has('login'))
                            <div class="space-x-4">
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="font-semibold text-gray-600 hover:text-indigo-600">Dashboard</a>
                                @else
                                    <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-indigo-600">Log in</a>
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md font-semibold hover:bg-indigo-700 shadow">Register</a>
                                    @endif
                                @endauth
                            </div>
                        @endif
                    </div>
                </div>
            </header>

            <!-- Hero Section -->
            <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center my-auto">
                <div class="max-w-3xl mx-auto space-y-6">
                    <span class="bg-indigo-100 text-indigo-800 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Sistem Digitalisasi Sarpras Sekolah</span>
                    <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-900 tracking-tight leading-tight">
                        Peminjaman Inventaris & Alat Praktik Lebih Mudah & Transparan
                    </h1>
                    <p class="text-lg text-gray-600">
                        TELAS membantu siswa, guru, dan petugas sarpras mengelola peminjaman perangkat seperti Laptop, Router MikroTik, Access Point, dan alat pendukung teknis lainnya secara online dan real-time.
                    </p>
                    <div class="flex justify-center gap-4 pt-4">
                        @auth
                            <a href="{{ route('borrowings.catalog') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-bold shadow-lg hover:bg-indigo-700 transition">Lihat Katalog Aset</a>
                            <a href="{{ route('borrowings.index') }}" class="bg-white border border-gray-300 text-gray-700 px-6 py-3 rounded-lg font-bold shadow hover:bg-gray-50 transition">Riwayat Peminjaman</a>
                        @else
                            <a href="{{ route('login') }}" class="bg-indigo-600 text-white px-8 py-3 rounded-lg font-bold shadow-lg hover:bg-indigo-700 transition">Mulai Masuk</a>
                            <a href="{{ route('borrowings.catalog') }}" class="bg-white border border-gray-300 text-gray-700 px-8 py-3 rounded-lg font-bold shadow hover:bg-gray-50 transition">Cek Katalog Aset</a>
                        @endauth
                    </div>
                </div>

                <!-- Feature Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-20 text-left">
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <div class="w-10 h-10 bg-indigo-100 text-indigo-600 flex items-center justify-center rounded-lg font-bold mb-4">01</div>
                        <h3 class="font-bold text-lg mb-2">Cek Stok Real-Time</h3>
                        <p class="text-sm text-gray-600">Lihat ketersediaan perangkat seperti Laptop dan Router secara langsung sebelum mengajukan jadwal peminjaman.</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <div class="w-10 h-10 bg-indigo-100 text-indigo-600 flex items-center justify-center rounded-lg font-bold mb-4">02</div>
                        <h3 class="font-bold text-lg mb-2">Persetujuan & Bukti Foto</h3>
                        <p class="text-sm text-gray-600">Alur verifikasi oleh admin sarpras lengkap dengan unggah foto bukti kondisi fisik awal dan akhir.</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                        <div class="w-10 h-10 bg-indigo-100 text-indigo-600 flex items-center justify-center rounded-lg font-bold mb-4">03</div>
                        <h3 class="font-bold text-lg mb-2">Laporan & Pemeliharaan</h3>
                        <p class="text-sm text-gray-600">Rekapitulasi laporan otomatis dan pencatatan log pemeliharaan jika terjadi kerusakan pada perangkat.</p>
                    </div>
                </div>
            </main>

            <!-- Footer -->
            <footer class="bg-white border-t border-gray-100 py-6 mt-16 text-center text-sm text-gray-500">
                <p>&copy; {{ date('Y') }} <span class="font-bold text-indigo-600">www.telas-sekolah.com</span> (Telkom Equipment Leading & Asset System). Hak Cipta Dilindungi.</p>
            </footer>
        </div>
    </body>
</html>
