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
    <body class="font-sans text-[#0F172A] antialiased bg-[#F8FAFC] min-h-screen flex flex-col justify-between selection:bg-[#2563EB] selection:text-white">

        <!-- Header Bar -->
        <header class="w-full bg-[#FFFFFF] border-b border-[#E2E8F0] py-4 px-4 sm:px-8 z-20 relative">
            <div class="max-w-7xl mx-auto flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <!-- Brand Logo -->
                    <div class="w-10 h-10 rounded-xl bg-[#1E40AF] text-white flex items-center justify-center shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-lg font-black text-[#0F172A] tracking-tight leading-none">TELAS</span>
                        <span class="text-[10px] font-bold text-[#64748B] uppercase tracking-widest mt-0.5">Asset Management</span>
                    </div>
                </div>

                <!-- Right Side Links (For Guest) -->
                <div class="flex items-center gap-4">
                    @if (auth()->check())
                        <a href="{{ route('dashboard') }}" class="text-sm font-bold text-[#0F172A] hover:text-[#1E40AF] transition-colors">Dashboard</a>
                    @else
                        <a href="{{ route('borrowings.catalog') }}" class="text-sm font-bold text-[#64748B] hover:text-[#1E40AF] transition-colors">Lihat Katalog</a>
                        <a href="{{ route('login') }}" class="text-sm font-bold text-[#0F172A] hover:text-[#1E40AF] transition-colors">Log In</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-[#1E40AF] text-white text-sm font-bold rounded-xl shadow-md shadow-blue-900/10 hover:bg-[#2563EB] transition-all">Daftar</a>
                    @endif
                </div>
            </div>
        </header>

        <!-- Main Content Container -->
        <main class="flex-1 w-full max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 z-10 my-auto relative">
            <div class="flex flex-col items-center justify-center">
                {{ $slot }}
            </div>
        </main>

        <!-- Footer -->
        <footer class="w-full bg-[#FFFFFF] border-t border-[#E2E8F0] py-8 px-4 text-center z-20">
            <p class="text-xs font-bold text-[#64748B] uppercase tracking-widest">&copy; 2026 SMK Telekomunikasi Tunas Harapan</p>
        </footer>

    </body>
</html>
