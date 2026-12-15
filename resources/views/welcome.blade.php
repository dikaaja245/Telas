<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>TELAS Sekolah - Telkom Equipment & Asset System</title>
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600,700,800&display=swap" rel="stylesheet" />
        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-[#CBE3F7] text-gray-800 min-h-screen flex flex-col justify-between relative overflow-x-hidden selection:bg-blue-600 selection:text-white">

        <!-- Background Sky & Geometric Vector Shapes -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden -z-10">
            <div class="absolute inset-0 bg-gradient-to-br from-[#E3F0FC] via-[#CDE3F7] to-[#B3D7F5]"></div>
        </div>

        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 my-auto flex flex-col">
            <div class="bg-white rounded-[28px] shadow-2xl shadow-blue-950/20 border border-blue-100 overflow-hidden flex flex-col">
                
                <!-- Browser Title / URL Bar -->
                <div class="bg-gray-100 px-4 py-3 border-b border-gray-200 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-red-400"></div>
                        <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                        <div class="w-3 h-3 rounded-full bg-green-400"></div>
                    </div>
                    <div class="flex-1 max-w-xl mx-4 bg-white px-4 py-1.5 rounded-full border border-gray-200 text-xs font-medium text-gray-600 flex items-center justify-between shadow-xs">
                        <div class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0115.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"/></svg>
                            <span class="text-blue-700 font-bold">SARPAS SEKLAH</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-gray-400"><span>✕</span></div>
                </div>

                <!-- Main Content -->
                <div class="bg-gradient-to-br from-blue-50/50 via-white to-blue-50/30 p-8 sm:p-16 flex flex-col items-center">
                    
                    <!-- Header -->
                    <header class="w-full flex items-center justify-between mb-16">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/logo-sekolah.svg') }}" alt="Logo SMK Telekomunikasi Tunas Harapan" class="w-12 h-12 object-contain drop-shadow-md">
                            <div>
                                <span class="block font-extrabold text-gray-900 text-sm tracking-wide">SMK TELEKOMUNIKASI</span>
                                <span class="block text-xs font-bold text-blue-600">TUNAS HARAPAN KAB. SEMARANG</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-gray-600">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm font-bold text-gray-600">Log in</a>
                            @endauth
                        </div>
                    </header>

                    <!-- Hero Section -->
                    <div class="text-center max-w-4xl w-full">
                        <span class="bg-blue-100 text-blue-700 text-[10px] font-extrabold px-4 py-1 rounded-full uppercase tracking-widest border border-blue-200 mb-6 inline-block">
                            SISTEM DIGITALISASI SARPAS SEKOLAH
                        </span>
                        <h1 class="text-4xl sm:text-6xl font-extrabold text-gray-900 tracking-tight leading-tight mb-6">
                            Peminjaman Inventaris & Alat Praktik Lebih Mudah & Transparan
                        </h1>
                        <p class="text-lg text-gray-600 leading-relaxed mb-10 max-w-2xl mx-auto">
                            TELAS membantu siswa, guru, dan petugas sarpras mengelola peminjaman perangkat seperti Laptop, Router MikroTik, Access Point, dan alat pendukung teknis lainnya secara online dan real-time.
                        </p>
                        
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-20">
                            <a href="{{ route('login') }}" class="w-full sm:w-auto bg-[#0047BB] text-white px-10 py-4 rounded-xl font-bold shadow-lg shadow-blue-500/20 hover:bg-blue-900 transition text-lg">Mulai Masuk</a>
                            <div class="flex gap-2">
                                <a href="{{ route('login') }}" class="w-full sm:w-auto bg-white border-2 border-gray-200 text-gray-700 px-6 py-4 rounded-xl font-bold hover:bg-gray-50 transition text-lg">Masuk</a>
                                <a href="{{ route('borrowings.catalog') }}" class="w-full sm:w-auto bg-white border-2 border-gray-200 text-gray-700 px-6 py-4 rounded-xl font-bold hover:bg-gray-50 transition text-lg">Cek Katalog Aset</a>
                            </div>
                        </div>
                    </div>

                    <!-- Graphic Area: Laptop & Accessories -->
                    <div class="w-full flex flex-col md:flex-row items-center justify-center gap-12 mt-10">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 w-full max-w-4xl">
                            <!-- Feature 1 -->
                            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm flex gap-6">
                                <div class="w-16 h-16 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center font-extrabold text-2xl">01</div>
                                <div>
                                    <h3 class="text-xl font-extrabold mb-2">Cek Stok Real-Time</h3>
                                    <p class="text-sm text-gray-600">Lihat ketersediaan perangkat seperti Laptop dan Router secara langsung sebelum mengajukan jadwal peminjaman.</p>
                                </div>
                            </div>
                            <!-- Feature 2 -->
                            <div class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm flex gap-6">
                                <div class="w-16 h-16 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center font-extrabold text-2xl">02</div>
                                <div>
                                    <h3 class="text-xl font-extrabold mb-2">Persetujuan & Bukti Foto</h3>
                                    <p class="text-sm text-gray-600">Alur verifikasi oleh admin sarpras lengkap dengan unggah foto bukti kondisi fisik awal dan akhir.</p>
                                </div>
                            </div>
                        </div>

                        <!-- 3D-ish Laptop & Accessory Illustration -->
                        <div class="flex-shrink-0">
                            <svg viewBox="0 0 400 250" class="w-[400px] h-auto">
                                <!-- Laptop -->
                                <rect x="50" y="20" width="220" height="140" rx="8" fill="#1E293B"/>
                                <rect x="60" y="30" width="200" height="120" rx="4" fill="#F1F5F9"/>
                                <rect x="40" y="160" width="260" height="20" rx="6" fill="#CBD5E1"/>
                                <!-- Mouse -->
                                <ellipse cx="330" cy="180" rx="20" ry="30" fill="#1E293B"/>
                                <!-- Router -->
                                <rect x="280" y="80" width="60" height="50" rx="8" fill="white" stroke="#94A3B8" stroke-width="2"/>
                                <line x1="295" y1="80" x2="290" y2="50" stroke="#94A3B8" stroke-width="4"/>
                                <line x1="325" y1="80" x2="330" y2="50" stroke="#94A3B8" stroke-width="4"/>
                                <!-- Small Access Point -->
                                <rect x="280" y="150" width="50" height="30" rx="6" fill="white" stroke="#94A3B8" stroke-width="2"/>
                            </svg>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <footer class="text-center py-6 text-gray-700 text-sm font-bold opacity-60">
            &copy; 2026 SMK Telekomunikasi Tunas Harapan | TELAS
        </footer>
    </body>
</html>