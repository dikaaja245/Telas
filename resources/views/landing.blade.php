<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'TELAS') }} — Sistem Informasi Peminjaman Aset Sekolah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        function toggleTheme() {
            const isLight = document.documentElement.classList.contains('light');
            if (isLight) {
                document.documentElement.classList.remove('light');
                localStorage.setItem('telas_theme', 'dark');
                document.getElementById('theme-icon').innerText = '🌙';
            } else {
                document.documentElement.classList.add('light');
                localStorage.setItem('telas_theme', 'light');
                document.getElementById('theme-icon').innerText = '☀️';
            }
        }
        
        function reveal() {
            var reveals = document.querySelectorAll(".reveal, .reveal-left, .reveal-right");
            for (var i = 0; i < reveals.length; i++) {
                var windowHeight = window.innerHeight;
                var elementTop = reveals[i].getBoundingClientRect().top;
                var elementVisible = 100;
                if (elementTop < windowHeight - elementVisible) {
                    reveals[i].classList.add("active");
                }
            }
        }
        window.addEventListener("scroll", reveal);

        document.addEventListener('DOMContentLoaded', () => {
            if (localStorage.getItem('telas_theme') === 'light') {
                document.documentElement.classList.add('light');
                document.getElementById('theme-icon').innerText = '☀️';
            }
            reveal();
        });
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        html { scroll-behavior: smooth; }
        html.light body { background-color: #f8fafc !important; color: #0f172a !important; }
        html:not(.light) .text-slate-800 { color: #64748b; }
        html.light .hover\:text-white:hover { color: #0f172a !important; }
        html.light .hover\:bg-slate-800:hover { background-color: #f8fafc !important; }
        html.light .bg-blue-600.text-white { color: #ffffff !important; }
        html.light .hero-illustration {
            mix-blend-mode: normal !important;
            filter: drop-shadow(0 10px 25px rgba(37, 99, 235, 0.15)) !important;
            mask-image: none !important;
            -webkit-mask-image: none !important;
        }
        .hero-light { display: none; }
        html.light .hero-light { display: block; }
        html.light .hero-dark { display: none; }

        /* Light mode: keep blue/purple palette on light surfaces */
        html.light nav { background-color: rgba(255, 255, 255, 0.9) !important; border-color: #e2e8f0 !important; }
        html.light section { background-color: #f8fafc !important; background-image: none !important; }
        html.light #home { background-color: #eef4ff !important; }
        html.light footer { background-color: #eef2ff !important; background-image: none !important; border-color: #e2e8f0 !important; }
        html.light [class*="from-blue-9"],
        html.light [class*="from-indigo-9"],
        html.light [class*="from-purple-9"],
        html.light [class*="from-transparent"] { background-image: none !important; background-color: #ffffff !important; }
        html.light [class*="bg-indigo-9"],
        html.light [class*="bg-blue-9"],
        html.light [class*="bg-purple-9"] { background-color: #ffffff !important; }
        html.light [class*="text-indigo-1"],
        html.light [class*="text-indigo-2"] { color: #334155 !important; }
        html.light [class*="text-purple-3"],
        html.light [class*="text-purple-4"] { color: #7e22ce !important; }
        html.light [class*="border-indigo-"],
        html.light [class*="border-purple-"],
        html.light [class*="border-blue-4"] { border-color: #dbeafe !important; }
        html.light [class*="from-blue-500"].text-white,
        html.light [class*="via-indigo-500"].text-white { color: #ffffff !important; }

        /* Scroll Reveal Animation Styles */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
        .reveal-left {
            opacity: 0;
            transform: translateX(-40px);
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal-left.active {
            opacity: 1;
            transform: translateX(0);
        }
        .reveal-right {
            opacity: 0;
            transform: translateX(40px);
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transition 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal-right.active {
            opacity: 1;
            transform: translateX(0);
        }
    </style>
</head>
<body class="bg-[#060818] text-slate-100 antialiased selection:bg-indigo-600 selection:text-white">

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-[#070a1d]/80 backdrop-blur-xl border-b border-indigo-500/10">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="#home" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-blue-500 via-indigo-500 to-purple-600 text-white flex items-center justify-center shadow-lg shadow-indigo-600/30 group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <div class="flex flex-col">
                    <span class="text-lg font-black tracking-tight leading-none text-white">TELAS</span>
                    <span class="text-[10px] font-semibold text-slate-400 leading-tight">Telkom Equipment Leading & Asset System</span>
                </div>
            </a>

            <div class="hidden md:flex items-center gap-8 text-sm font-semibold text-indigo-200/70">
                <a href="#home" class="hover:text-white transition-colors">Beranda</a>
                <a href="#tentang" class="hover:text-white transition-colors">Tentang Sistem</a>
                <a href="#panduan" class="hover:text-white transition-colors">Panduan Peminjaman</a>
                <a href="#katalog" class="hover:text-white transition-colors">Daftar Aset</a>
            </div>

            <div class="flex items-center gap-4">
                <!-- Theme Switcher -->
                <button onclick="toggleTheme()" class="p-2.5 rounded-2xl bg-indigo-950/50 border border-indigo-400/20 text-indigo-300 hover:text-white transition-all shadow-inner" title="Ubah Tema">
                    <span id="theme-icon">🌙</span>
                </button>

                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white text-sm font-bold shadow-lg shadow-indigo-600/25 hover:from-blue-500 hover:to-indigo-500 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    Login
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="relative overflow-hidden pt-32 pb-16 px-6 bg-gradient-to-br from-blue-950/40 via-[#070b22] to-purple-950/40">
        <div class="absolute inset-0 -z-10 pointer-events-none overflow-hidden" aria-hidden="true">
            <!-- Gambar di pojok kanan atas, samar -->
            <div class="absolute top-0 right-0 w-1/3 h-1/2 bg-cover bg-left-top opacity-20 filter grayscale" style="background-image: url('{{ asset('images/bg-telas.jpg') }}'); -webkit-mask-image: linear-gradient(to bottom, black, transparent);"></div>
            
            <div class="absolute -top-32 -left-32 w-[480px] h-[480px] rounded-full bg-blue-600/10 blur-[120px]"></div>
            <div class="absolute top-24 -right-32 w-[420px] h-[420px] rounded-full bg-purple-600/10 blur-[120px]"></div>
        </div>

        <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-10 lg:gap-12 items-center">
            <div class="space-y-7 reveal-left">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-indigo-500/10 border border-indigo-400/25 text-indigo-300 text-[11px] font-bold tracking-wider uppercase">
                    <span class="w-2 h-2 rounded-full bg-blue-400 animate-pulse"></span>
                    Sistem Inventaris Sekolah
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-[1.08] text-white">
                    Sistem Informasi <span class="bg-gradient-to-r from-blue-400 via-indigo-400 to-purple-400 bg-clip-text text-transparent">Peminjaman Aset</span> Sekolah
                </h1>

                <p class="text-lg text-indigo-100/70 leading-relaxed max-w-xl">
                    Platform digital modern untuk mengelola inventaris sekolah, memantau ketersediaan alat praktik secara real-time, dan memproses peminjaman aset dengan cepat, transparan, dan terdata.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 pt-1">
                    <a href="#katalog" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-2xl bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white font-bold shadow-xl shadow-indigo-600/30 hover:brightness-110 hover:-translate-y-0.5 transition-all">
                        Lihat Daftar Aset
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-2xl bg-indigo-950/50 text-white font-bold border border-indigo-400/20 hover:bg-indigo-900/50 hover:-translate-y-0.5 transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                        Login
                    </a>
                </div>
            </div>

            <!-- Hero Illustration -->
            <div class="relative group flex items-center justify-center reveal-right">
                <div class="absolute -inset-4 bg-gradient-to-tr from-blue-600/30 via-indigo-600/20 to-transparent rounded-[2.5rem] blur-3xl pointer-events-none" aria-hidden="true"></div>
                <div class="relative w-full overflow-hidden flex items-center justify-center">
                    <img
                        src="{{ asset('images/hero-teknologi.png') }}"
                        alt="Ilustrasi teknologi Sistem Informasi Peminjaman Aset Sekolah"
                        class="hero-illustration hero-dark w-full h-auto max-h-[520px] object-contain mix-blend-lighten saturate-125 contrast-105 brightness-95 drop-shadow-[0_20px_50px_rgba(37,99,235,0.25)] transform transition-transform duration-700 group-hover:scale-105"
                        style="-webkit-mask-image: radial-gradient(ellipse at center, black 62%, transparent 100%); mask-image: radial-gradient(ellipse at center, black 62%, transparent 100%);"
                        loading="eager"
                    >
                    <img
                        src="{{ asset('images/hero-teknologi-light.png') }}"
                        alt="Ilustrasi teknologi Sistem Informasi Peminjaman Aset Sekolah"
                        class="hero-illustration hero-light w-full h-auto max-h-[520px] object-contain rounded-3xl shadow-xl shadow-blue-900/20 drop-shadow-[0_20px_50px_rgba(37,99,235,0.15)] transform transition-transform duration-700 group-hover:scale-105"
                        loading="eager"
                    >
                </div>
            </div>
        </div>
    </section>




    <!-- Fungsi Utama Sistem / Metodologi -->
    <section class="py-16 px-6 bg-gradient-to-b from-indigo-950/30 via-[#080b22] to-transparent border-y border-indigo-500/10">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <!-- Left Column -->
            <div class="lg:col-span-5 reveal space-y-5">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-indigo-400 mb-2">TENTANG KAMI</p>
                    <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-white leading-tight">Manajemen Aset &amp; Peminjaman Profesional</h2>
                </div>
                <p class="text-indigo-100/80 text-sm leading-relaxed">
                    TELAS hadir untuk membantu sekolah dan institusi pendidikan mengelola inventaris perangkat, laptop, dan alat jaringan secara analitis, terstruktur, dan transparan.
                </p>
                <p class="text-indigo-200/60 text-sm leading-relaxed">
                    Platform kami dapat digunakan oleh siswa, guru, maupun pengelola aset (admin/kajur) untuk memantau ketersediaan stok, mengajukan peminjaman digital, hingga mencatat riwayat pemeliharaan secara real-time.
                </p>
                <p class="text-indigo-200/60 text-sm leading-relaxed">
                    Dengan memadukan teknologi web modern dan alur kerja verifikasi yang ketat, TELAS menyederhanakan proses administrasi peminjaman tanpa mengorbankan akurasi data dan keamanan aset sekolah.
                </p>
            </div>

            <!-- Right Column (2x2 grid) -->
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-5">
                <!-- 01 -->
                <div class="relative p-6 rounded-[28px] bg-gradient-to-br from-blue-900/60 via-indigo-900/45 to-purple-900/60 border border-blue-400/25 hover:border-blue-300/60 hover:shadow-2xl hover:shadow-blue-600/30 transition-all duration-500 reveal overflow-hidden">
                    <div class="absolute -top-12 -right-12 w-32 h-32 bg-blue-500/20 rounded-full blur-2xl pointer-events-none"></div>
                    <span class="absolute top-5 right-6 text-2xl sm:text-3xl font-black text-blue-300/25">01</span>
                    <div class="w-10 h-10 rounded-xl bg-blue-500/15 text-blue-300 flex items-center justify-center mb-4 border border-blue-400/30">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <h3 class="font-black text-white text-lg mb-2 pr-8">Katalog Aset Terbuka</h3>
                    <p class="text-sm text-indigo-100/65 leading-relaxed">Lihat daftar peralatan dan spesifikasi lengkap secara transparan tanpa batasan akses.</p>
                </div>
                <!-- 02 -->
                <div class="relative p-6 rounded-[28px] bg-gradient-to-br from-indigo-900/60 via-blue-900/40 to-purple-900/60 border border-indigo-400/25 hover:border-indigo-300/60 hover:shadow-2xl hover:shadow-indigo-600/30 transition-all duration-500 reveal overflow-hidden" style="transition-delay: 100ms">
                    <div class="absolute -top-12 -right-12 w-32 h-32 bg-indigo-500/20 rounded-full blur-2xl pointer-events-none"></div>
                    <span class="absolute top-5 right-6 text-2xl sm:text-3xl font-black text-indigo-300/25">02</span>
                    <div class="w-10 h-10 rounded-xl bg-indigo-500/15 text-indigo-300 flex items-center justify-center mb-4 border border-indigo-400/30">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h3 class="font-black text-white text-lg mb-2 pr-8">Pengajuan Terstruktur</h3>
                    <p class="text-sm text-indigo-100/65 leading-relaxed">Proses peminjaman, tanggal kembali, dan unggah bukti foto berjalan dalam satu alur tercatat.</p>
                </div>
                <!-- 03 -->
                <div class="relative p-6 rounded-[28px] bg-gradient-to-br from-purple-900/60 via-indigo-900/45 to-blue-900/60 border border-purple-400/25 hover:border-purple-300/60 hover:shadow-2xl hover:shadow-purple-600/30 transition-all duration-500 reveal overflow-hidden" style="transition-delay: 200ms">
                    <div class="absolute -top-12 -right-12 w-32 h-32 bg-purple-500/20 rounded-full blur-2xl pointer-events-none"></div>
                    <span class="absolute top-5 right-6 text-2xl sm:text-3xl font-black text-purple-300/25">03</span>
                    <div class="w-10 h-10 rounded-xl bg-purple-500/15 text-purple-300 flex items-center justify-center mb-4 border border-purple-400/30">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="font-black text-white text-lg mb-2 pr-8">Verifikasi &amp; Persetujuan</h3>
                    <p class="text-sm text-indigo-100/65 leading-relaxed">Admin dan kajur meninjau setiap pengajuan sebelum aset diserahkan ke peminjam.</p>
                </div>
                <!-- 04 -->
                <div class="relative p-6 rounded-[28px] bg-gradient-to-br from-blue-900/60 via-purple-900/45 to-indigo-900/60 border border-blue-400/25 hover:border-blue-300/60 hover:shadow-2xl hover:shadow-blue-600/30 transition-all duration-500 reveal overflow-hidden" style="transition-delay: 300ms">
                    <div class="absolute -top-12 -right-12 w-32 h-32 bg-blue-500/20 rounded-full blur-2xl pointer-events-none"></div>
                    <span class="absolute top-5 right-6 text-2xl sm:text-3xl font-black text-blue-300/25">04</span>
                    <div class="w-10 h-10 rounded-xl bg-blue-500/15 text-blue-300 flex items-center justify-center mb-4 border border-blue-400/30">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6m3 6V7m3 10v-3m4 6H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z"/></svg>
                    </div>
                    <h3 class="font-black text-white text-lg mb-2 pr-8">Laporan &amp; Pemeliharaan</h3>
                    <p class="text-sm text-indigo-100/65 leading-relaxed">Data inventaris terenkripsi dan riwayat pemeliharaan tercatat rapi untuk audit berkala.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories / Daftar Aset -->
    <section id="katalog" class="py-16 px-6 bg-gradient-to-b from-transparent via-indigo-950/30 to-purple-950/25">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-5 mb-8 reveal">
                <div class="max-w-2xl">
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-purple-400 mb-2">Daftar Aset</p>
                    <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-white">Kategori Aset Sekolah</h2>
                    <p class="text-indigo-200/60 mt-3">Jelajahi kategori peralatan praktik dan inventaris sekolah yang tersedia untuk dipinjam.</p>
                </div>
                <a href="{{ route('borrowings.catalog') }}" class="inline-flex items-center gap-2 text-sm font-bold text-blue-300 hover:text-blue-200 hover:underline">
                    Lihat Katalog Lengkap
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                @forelse($categories as $category)
                    @php
                        $imageName = match(strtolower($category->name)) {
                            'laptop' => 'laptop_transparent.png',
                            'wireless' => 'wireless_transparent.png',
                            'router' => 'router_transparent.png',
                            'switch' => 'switch_transparent.png',
                            'kabel lan' => 'kabel_lan_transparent.png',
                            'kabel & tester', 'lan tester' => 'tester_transparent.png',
                            'keyboard' => 'keyboard_transparent.png',
                            default => null
                        };
                    @endphp
                    <div class="group p-6 rounded-[28px] bg-gradient-to-br from-blue-900/50 via-indigo-900/40 to-purple-900/55 border border-indigo-400/20 hover:border-purple-300/60 hover:shadow-2xl hover:shadow-indigo-600/30 transition-all duration-500 reveal flex flex-col items-center text-center" style="transition-delay: {{ ($loop->index % 4) * 100 }}ms">
                        @if($imageName)
                            <div class="relative w-full h-24 mb-4 flex items-center justify-center overflow-hidden">
                                <div class="absolute inset-0 bg-gradient-to-b from-blue-500/10 to-transparent rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                <img src="{{ asset('images/inventory/' . $imageName) }}" 
                                     alt="{{ $category->name }}" 
                                     class="max-w-[150px] w-full h-full object-contain transform group-hover:scale-105 group-hover:-rotate-2 transition-transform duration-500 drop-shadow-[0_8px_16px_rgba(99,102,241,0.25)]">
                            </div>
                        @else
                            <div class="w-16 h-16 rounded-2xl bg-indigo-900/40 border border-indigo-400/20 flex items-center justify-center mb-4 text-xl group-hover:scale-105 transition-transform duration-500">
                                📦
                            </div>
                        @endif
                        <h3 class="font-black text-lg text-white group-hover:text-purple-300 transition-colors">{{ $category->name }}</h3>
                        <p class="text-[10px] font-bold text-indigo-200/60 uppercase tracking-widest mt-2 px-4 py-1 bg-indigo-950/60 rounded-full border border-indigo-400/15 group-hover:border-purple-400/30 transition-colors">
                            {{ $category->assets_count ?? $category->assets()->count() }} Jenis Aset
                        </p>
                    </div>
                @empty
                    <div class="col-span-full p-10 rounded-3xl bg-indigo-950/30 border border-indigo-400/15 text-center text-indigo-200/50">
                        Belum ada kategori aset yang tersedia.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Panduan Peminjaman -->
    <section id="panduan" class="py-16 px-6 bg-gradient-to-b from-purple-950/20 via-indigo-950/30 to-blue-950/25 border-t border-indigo-500/10" x-data="{ active: 1 }">
        <div class="max-w-7xl mx-auto">
            <div class="text-center max-w-2xl mx-auto mb-10 reveal">
                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-indigo-400 mb-2">Panduan Peminjaman</p>
                <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-white">Alur Peminjaman Aset</h2>
                <p class="text-indigo-200/60 mt-3">Empat langkah sederhana untuk mengajukan peminjaman peralatan sekolah secara digital.</p>
            </div>

            <div class="grid lg:grid-cols-2 gap-10 items-start">
                <!-- Steps Navigation -->
                <div class="space-y-4">
                    <button @click="active = 1" :class="active === 1 ? 'border-blue-400/50 bg-gradient-to-r from-blue-950/70 via-indigo-950/60 to-purple-950/50 shadow-lg shadow-blue-600/15' : 'border-indigo-400/15 bg-indigo-950/30 hover:border-blue-400/30 hover:bg-indigo-950/50'" class="w-full text-left p-5 rounded-2xl border transition-all duration-300 group">
                        <div class="flex items-center gap-5">
                            <span class="text-xl font-bold text-blue-400 w-8 text-right">01</span>
                            <span class="font-semibold text-white transition-colors">Masuk ke Akun</span>
                        </div>
                    </button>
                    <button @click="active = 2" :class="active === 2 ? 'border-indigo-400/50 bg-gradient-to-r from-indigo-950/70 via-purple-950/60 to-blue-950/50 shadow-lg shadow-indigo-600/15' : 'border-indigo-400/15 bg-indigo-950/30 hover:border-indigo-400/30 hover:bg-indigo-950/50'" class="w-full text-left p-5 rounded-2xl border transition-all duration-300 group">
                        <div class="flex items-center gap-5">
                            <span class="text-xl font-bold text-indigo-400 w-8 text-right">02</span>
                            <span class="font-semibold text-white transition-colors">Pilih Aset</span>
                        </div>
                    </button>
                    <button @click="active = 3" :class="active === 3 ? 'border-purple-400/50 bg-gradient-to-r from-purple-950/70 via-indigo-950/60 to-blue-950/50 shadow-lg shadow-purple-600/15' : 'border-indigo-400/15 bg-indigo-950/30 hover:border-purple-400/30 hover:bg-indigo-950/50'" class="w-full text-left p-5 rounded-2xl border transition-all duration-300 group">
                        <div class="flex items-center gap-5">
                            <span class="text-xl font-bold text-purple-400 w-8 text-right">03</span>
                            <span class="font-semibold text-white transition-colors">Isi Formulir</span>
                        </div>
                    </button>
                    <button @click="active = 4" :class="active === 4 ? 'border-blue-400/50 bg-gradient-to-r from-blue-950/70 via-purple-950/60 to-indigo-950/50 shadow-lg shadow-blue-600/15' : 'border-indigo-400/15 bg-indigo-950/30 hover:border-blue-400/30 hover:bg-indigo-950/50'" class="w-full text-left p-5 rounded-2xl border transition-all duration-300 group">
                        <div class="flex items-center gap-5">
                            <span class="text-xl font-bold text-blue-400 w-8 text-right">04</span>
                            <span class="font-semibold text-white transition-colors">Tunggu Persetujuan</span>
                        </div>
                    </button>
                </div>

                <!-- Step Details -->
                <div class="bg-gradient-to-br from-indigo-900/55 via-blue-900/40 to-purple-900/55 p-8 sm:p-10 rounded-[28px] border border-indigo-400/30 shadow-2xl shadow-indigo-950/50 min-h-[300px] flex flex-col justify-center relative overflow-hidden">
                    <div class="absolute -top-16 -right-16 w-48 h-48 bg-blue-500/25 rounded-full blur-3xl pointer-events-none"></div>
                    <div class="absolute -bottom-16 -left-16 w-48 h-48 bg-purple-500/25 rounded-full blur-3xl pointer-events-none"></div>

                    <div x-show="active === 1" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="relative z-10">
                        <div class="w-16 h-16 rounded-2xl bg-blue-500/10 text-blue-400 flex items-center justify-center mb-6 border border-blue-500/20">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <h3 class="text-2xl font-black text-white mb-3">Masuk ke Akun</h3>
                        <p class="text-indigo-100/80 leading-relaxed text-base sm:text-lg">Login menggunakan akun siswa atau guru yang sudah terdaftar di sistem. Pastikan informasi login Anda aman dan tidak diberikan kepada orang lain.</p>
                    </div>

                    <div x-show="active === 2" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="relative z-10">
                        <div class="w-16 h-16 rounded-2xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center mb-6 border border-indigo-500/20">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <h3 class="text-2xl font-black text-white mb-3">Pilih Aset</h3>
                        <p class="text-indigo-100/80 leading-relaxed text-base sm:text-lg">Lihat katalog inventaris, periksa ketersediaan stok, dan pilih peralatan yang ingin dipinjam. Anda dapat menggunakan filter untuk mempercepat pencarian.</p>
                    </div>

                    <div x-show="active === 3" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="relative z-10">
                        <div class="w-16 h-16 rounded-2xl bg-purple-500/10 text-purple-400 flex items-center justify-center mb-6 border border-purple-500/20">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <h3 class="text-2xl font-black text-white mb-3">Isi Formulir</h3>
                        <p class="text-indigo-100/80 leading-relaxed text-base sm:text-lg">Lengkapi formulir peminjaman dengan memasukkan jumlah, tanggal pengembalian, serta tujuan penggunaan. Unggah foto kondisi awal aset untuk arsip.</p>
                    </div>

                    <div x-show="active === 4" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="relative z-10">
                        <div class="w-16 h-16 rounded-2xl bg-blue-500/10 text-blue-400 flex items-center justify-center mb-6 border border-blue-500/20">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="text-2xl font-black text-white mb-3">Tunggu Persetujuan</h3>
                        <p class="text-indigo-100/80 leading-relaxed text-base sm:text-lg">Admin akan melakukan verifikasi atas pengajuan Anda. Notifikasi akan dikirimkan segera setelah status berubah agar Anda dapat mengambil aset tersebut.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Keunggulan Sistem / Tentang Sistem -->
    <section id="tentang" class="py-16 px-6 bg-gradient-to-b from-indigo-950/25 via-purple-950/20 to-blue-950/25">
        <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-10 lg:gap-12 items-center">
            <div class="max-w-xl reveal-left">
                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-purple-400 mb-2">Tentang Sistem</p>
                <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-white mb-4">Keunggulan Sistem TELAS</h2>
                <p class="text-indigo-100/70 leading-relaxed mb-7">
                    TELAS dirancang khusus untuk kebutuhan inventaris sekolah. Semua proses peminjaman dan pengembalian aset tercatat rapi sehingga pengelolaan sarana prasarana lebih efisien.
                </p>
                <div class="space-y-4">
                    <div class="flex gap-4">
                        <div class="w-10 h-10 rounded-xl bg-purple-500/15 text-purple-300 flex items-center justify-center flex-shrink-0 border border-purple-400/25">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-white">Data Real-time &amp; Transparan</h3>
                            <p class="text-sm text-indigo-200/60">Stok dan status peminjaman selalu terbarui secara otomatis.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/15 text-blue-300 flex items-center justify-center flex-shrink-0 border border-blue-400/25">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-white">Proses Cepat &amp; Efisien</h3>
                            <p class="text-sm text-indigo-200/60">Pengajuan peminjaman digital tanpa dokumen fisik.</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="w-10 h-10 rounded-xl bg-indigo-500/15 text-indigo-300 flex items-center justify-center flex-shrink-0 border border-indigo-400/25">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-white">Riwayat &amp; Bukti Lengkap</h3>
                            <p class="text-sm text-indigo-200/60">Setiap peminjaman dilengkapi bukti foto kondisi awal dan pengembalian.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-8 rounded-[28px] bg-gradient-to-br from-blue-900/55 via-indigo-900/45 to-purple-900/55 border border-indigo-400/30 text-white shadow-2xl shadow-indigo-950/50 reveal-right">
                <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-indigo-300 mb-3">Siap Memulai?</p>
                <h3 class="text-2xl sm:text-3xl font-black tracking-tight mb-3">Mulai Peminjaman Aset Sekolah</h3>
                <p class="text-indigo-100/70 text-sm leading-relaxed mb-6">Masuk ke sistem untuk mengajukan peminjaman dan memantau status pengajuan Anda.</p>
                <div class="flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-6 py-3.5 rounded-2xl bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white font-bold hover:brightness-110 transition">Masuk Sekarang</a>
                    <a href="#katalog" class="inline-flex items-center justify-center px-6 py-3.5 rounded-2xl bg-indigo-950/60 text-white font-bold border border-indigo-400/25 hover:bg-indigo-900/60 transition">Lihat Daftar Aset</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gradient-to-b from-[#080b22] to-purple-950/35 text-indigo-200/70 border-t border-indigo-500/10">
        <div class="max-w-7xl mx-auto px-6 py-10 grid md:grid-cols-3 gap-8">
            <div class="reveal">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-blue-500 via-indigo-500 to-purple-600 text-white flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <div class="flex flex-col leading-tight">
                        <span class="text-lg font-black text-white">TELAS</span>
                        <span class="text-[10px] font-semibold text-indigo-300/60">Telkom Equipment Leading &amp; Asset System</span>
                    </div>
                </div>
                <p class="text-sm leading-relaxed">Sistem Informasi Peminjaman Aset Sekolah. Membantu pengelolaan inventaris dan peminjaman peralatan praktik secara digital.</p>
            </div>

            <div>
                <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-3">Informasi Sekolah</h4>
                <p class="text-sm font-semibold text-indigo-100/90">SMK Telekomunikasi Tunas Harapan</p>
                <p class="text-sm mt-1">Program Keahlian Teknik Komputer &amp; Jaringan</p>
                <p class="text-sm mt-1">Sarana dan Prasarana Inventaris Sekolah</p>
            </div>

            <div>
                <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-3">Navigasi</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#home" class="hover:text-purple-300 transition-colors">Beranda</a></li>
                    <li><a href="#tentang" class="hover:text-purple-300 transition-colors">Tentang Sistem</a></li>
                    <li><a href="#panduan" class="hover:text-purple-300 transition-colors">Panduan Peminjaman</a></li>
                    <li><a href="#katalog" class="hover:text-purple-300 transition-colors">Daftar Aset</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-purple-300 transition-colors">Login</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-indigo-500/10 py-4 px-6 text-center text-xs text-indigo-300/50">
            &copy; {{ date('Y') }} TELAS — SMK Telekomunikasi Tunas Harapan. All rights reserved.
        </div>
    </footer>

</body>
</html>
