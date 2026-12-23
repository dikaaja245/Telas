<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'TELAS') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-[#0F172A] antialiased bg-[#FFFFFF] min-h-screen selection:bg-[#2563EB] selection:text-white">

        <!-- Header / Navbar -->
        <header class="fixed top-0 left-0 right-0 z-50 bg-white/80 backdrop-blur-md border-b border-[#E2E8F0]">
            <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
                <!-- Logo & Brand -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#1E40AF] text-white flex items-center justify-center shadow-lg shadow-blue-900/20">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-xl font-extrabold tracking-tight text-[#0F172A]">TELAS</span>
                        <span class="text-[10px] font-bold text-[#64748B] uppercase tracking-widest leading-none">Telkom Equipment</span>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('borrowings.catalog') }}" class="text-sm font-semibold text-[#64748B] hover:text-[#1E40AF] transition-colors">Katalog Aset</a>
                    <a href="#features" class="text-sm font-semibold text-[#64748B] hover:text-[#1E40AF] transition-colors">Fitur</a>
                    <a href="#about" class="text-sm font-semibold text-[#64748B] hover:text-[#1E40AF] transition-colors">Tentang</a>
                </div>

                <!-- Auth Buttons -->
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#1E40AF] text-white text-sm font-bold shadow-lg shadow-blue-900/20 hover:bg-[#2563EB] transition-all hover:-translate-y-0.5">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold text-[#0F172A] hover:text-[#1E40AF] px-4 py-2 transition-colors">Log In</a>
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#1E40AF] text-white text-sm font-bold shadow-lg shadow-blue-900/20 hover:bg-[#2563EB] transition-all hover:-translate-y-0.5">
                            Daftar
                        </a>
                    @endauth
                </div>
            </nav>
        </header>

        <!-- Hero Section -->
        <main class="pt-20">
            <section class="relative overflow-hidden pt-16 pb-24 sm:pt-24 sm:pb-32">
                <!-- Background decorative elements -->
                <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full -z-10 pointer-events-none">
                    <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-blue-50 rounded-full blur-[120px] opacity-60"></div>
                    <div class="absolute bottom-[10%] right-[-5%] w-[30%] h-[30%] bg-indigo-50 rounded-full blur-[100px] opacity-60"></div>
                </div>

                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-3xl mx-auto">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-100 mb-6">
                            <span class="flex h-2 w-2 rounded-full bg-[#2563EB] animate-pulse"></span>
                            <span class="text-[11px] font-bold text-[#1E40AF] uppercase tracking-wider">Sistem Manajemen Aset Sekolah v2.0</span>
                        </div>
                        <h1 class="text-4xl sm:text-6xl font-black text-[#0F172A] tracking-tight leading-[1.1] mb-6">
                            Kelola Aset Sekolah dengan <span class="text-[#1E40AF]">Lebih Cerdas.</span>
                        </h1>
                        <p class="text-lg text-[#64748B] leading-relaxed mb-10">
                            TELAS (Telkom Equipment Leading & Asset System) memudahkan peminjaman, pelacakan, dan pemeliharaan alat praktik sekolah dalam satu platform modern yang terintegrasi.
                        </p>
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                            <a href="{{ route('borrowings.catalog') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 rounded-2xl bg-[#1E40AF] text-white font-bold text-lg shadow-xl shadow-blue-900/20 hover:bg-[#2563EB] transition-all hover:-translate-y-1">
                                Jelajahi Katalog
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </a>
                            <a href="{{ route('register') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 rounded-2xl bg-white text-[#0F172A] font-bold text-lg border border-[#E2E8F0] hover:bg-[#F8FAFC] transition-all shadow-sm">
                                Mulai Sekarang
                            </a>
                        </div>
                    </div>

                    <!-- App Mockup / Feature Showcase -->
                    <div class="mt-20 relative mx-auto max-w-5xl">
                        <div class="relative rounded-3xl overflow-hidden border border-[#E2E8F0] shadow-2xl bg-[#F8FAFC]">
                            <div class="h-12 bg-white border-b border-[#E2E8F0] flex items-center px-4 gap-2">
                                <div class="flex gap-1.5">
                                    <div class="w-3 h-3 rounded-full bg-red-400"></div>
                                    <div class="w-3 h-3 rounded-full bg-violet-500"></div>
                                    <div class="w-3 h-3 rounded-full bg-emerald-400"></div>
                                </div>
                                <div class="mx-auto bg-[#F8FAFC] px-4 py-1 rounded-lg text-[10px] text-[#64748B] font-medium border border-[#E2E8F0]">telas-sekolah.com/dashboard</div>
                            </div>
                            <div class="aspect-[16/9] bg-gradient-to-br from-slate-50 to-white p-8">
                                <!-- Minimal Dashboard Illustration -->
                                <div class="grid grid-cols-3 gap-6 mb-8">
                                    <div class="h-24 bg-white rounded-2xl border border-[#E2E8F0] shadow-sm p-4">
                                        <div class="w-8 h-8 rounded-lg bg-blue-50 text-[#1E40AF] flex items-center justify-center mb-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                        </div>
                                        <div class="h-2 w-16 bg-[#F8FAFC] rounded mb-1"></div>
                                        <div class="h-4 w-10 bg-slate-100 rounded"></div>
                                    </div>
                                    <div class="h-24 bg-white rounded-2xl border border-[#E2E8F0] shadow-sm p-4">
                                        <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center mb-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </div>
                                        <div class="h-2 w-16 bg-[#F8FAFC] rounded mb-1"></div>
                                        <div class="h-4 w-10 bg-slate-100 rounded"></div>
                                    </div>
                                    <div class="h-24 bg-white rounded-2xl border border-[#E2E8F0] shadow-sm p-4">
                                        <div class="w-8 h-8 rounded-lg bg-indigo-50 text-violet-600 flex items-center justify-center mb-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                        </div>
                                        <div class="h-2 w-16 bg-[#F8FAFC] rounded mb-1"></div>
                                        <div class="h-4 w-10 bg-slate-100 rounded"></div>
                                    </div>
                                </div>
                                <div class="h-64 bg-white rounded-2xl border border-[#E2E8F0] shadow-sm p-6">
                                    <div class="h-4 w-48 bg-slate-50 rounded mb-6"></div>
                                    <div class="space-y-4">
                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-10 rounded-full bg-[#F8FAFC]"></div>
                                            <div class="flex-1 space-y-2">
                                                <div class="h-3 w-1/2 bg-slate-50 rounded"></div>
                                                <div class="h-2 w-1/4 bg-[#F8FAFC] rounded"></div>
                                            </div>
                                            <div class="h-6 w-20 bg-blue-50 rounded-full"></div>
                                        </div>
                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-10 rounded-full bg-[#F8FAFC]"></div>
                                            <div class="flex-1 space-y-2">
                                                <div class="h-3 w-1/3 bg-slate-50 rounded"></div>
                                                <div class="h-2 w-1/5 bg-[#F8FAFC] rounded"></div>
                                            </div>
                                            <div class="h-6 w-20 bg-emerald-50 rounded-full"></div>
                                        </div>
                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-10 rounded-full bg-[#F8FAFC]"></div>
                                            <div class="flex-1 space-y-2">
                                                <div class="h-3 w-2/3 bg-slate-50 rounded"></div>
                                                <div class="h-2 w-1/3 bg-[#F8FAFC] rounded"></div>
                                            </div>
                                            <div class="h-6 w-20 bg-indigo-50 rounded-full"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Floating elements for dynamic feel -->
                        <div class="absolute -top-10 -right-10 bg-white p-4 rounded-2xl shadow-xl border border-[#E2E8F0] hidden lg:block animate-float">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-emerald-500 flex items-center justify-center text-white">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-[#0F172A]">Aset Berhasil Dipinjam</p>
                                    <p class="text-[10px] text-[#64748B]">Laptop Acer Aspire 5</p>
                                </div>
                            </div>
                        </div>
                        <div class="absolute -bottom-8 -left-10 bg-white p-4 rounded-2xl shadow-xl border border-[#E2E8F0] hidden lg:block animate-float" style="animation-delay: 2s">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-[10px]">98%</div>
                                <div>
                                    <p class="text-xs font-bold text-[#0F172A]">Stok Tersedia</p>
                                    <p class="text-[10px] text-[#64748B]">850+ Unit Peralatan</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Features Grid -->
            <section id="features" class="py-24 bg-[#F8FAFC] border-y border-[#E2E8F0]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-16">
                        <h2 class="text-xs font-bold text-[#1E40AF] uppercase tracking-widest mb-3">Keunggulan Platform</h2>
                        <h3 class="text-3xl font-black text-[#0F172A]">Didesain untuk Efisiensi</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <!-- Feature 1 -->
                        <div class="bg-white p-8 rounded-3xl border border-[#E2E8F0] shadow-sm hover:shadow-md transition-shadow">
                            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-[#1E40AF] flex items-center justify-center mb-6">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <h4 class="text-xl font-bold text-[#0F172A] mb-3">Katalog Real-time</h4>
                            <p class="text-[#64748B] text-sm leading-relaxed">Pantau ketersediaan seluruh alat praktik sekolah secara instan tanpa perlu pengecekan manual ke gudang.</p>
                        </div>
                        <!-- Feature 2 -->
                        <div class="bg-white p-8 rounded-3xl border border-[#E2E8F0] shadow-sm hover:shadow-md transition-shadow">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-6">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                            <h4 class="text-xl font-bold text-[#0F172A] mb-3">Keamanan Terjamin</h4>
                            <p class="text-[#64748B] text-sm leading-relaxed">Sistem autentikasi yang aman memastikan data peminjam dan aset terekam dengan akurat dan terlindungi.</p>
                        </div>
                        <!-- Feature 3 -->
                        <div class="bg-white p-8 rounded-3xl border border-[#E2E8F0] shadow-sm hover:shadow-md transition-shadow">
                            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-violet-600 flex items-center justify-center mb-6">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <h4 class="text-xl font-bold text-[#0F172A] mb-3">Laporan Otomatis</h4>
                            <p class="text-[#64748B] text-sm leading-relaxed">Hasilkan laporan peminjaman dan kondisi aset secara otomatis untuk kebutuhan administrasi sarana prasarana.</p>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-[#E2E8F0] py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-center gap-8">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-[#1E40AF] text-white flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <div class="flex flex-col leading-tight">
                            <span class="text-lg font-black text-[#0F172A]">TELAS</span>
                            <span class="text-[10px] font-semibold text-[#64748B]">Telkom Equipment Leading &amp; Asset System</span>
                        </div>
                    </div>
                    <p class="text-sm text-[#64748B] font-medium">
                        &copy; 2026 SMK Telekomunikasi Tunas Harapan. All rights reserved.
                    </p>
                    <div class="flex gap-6">
                        <a href="#" class="text-[#64748B] hover:text-[#1E40AF] transition-colors"><span class="sr-only">Twitter</span><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"/></svg></a>
                        <a href="#" class="text-[#64748B] hover:text-[#1E40AF] transition-colors"><span class="sr-only">GitHub</span><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd"/></svg></a>
                    </div>
                </div>
            </div>
        </footer>

        <style>
            @keyframes float {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(-10px); }
            }
            .animate-float {
                animation: float 4s ease-in-out infinite;
            }
        </style>
    </body>
</html>
