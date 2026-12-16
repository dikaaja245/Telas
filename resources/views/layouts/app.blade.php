<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#F0F5FD]"
        x-data="{
            sidebarOpen: true,
            init() {
                const saved = localStorage.getItem('telasSidebarOpen');

                if (saved === null) {
                    this.sidebarOpen = window.innerWidth >= 768;
                } else {
                    this.sidebarOpen = saved === '1';
                }

                this.$watch('sidebarOpen', (value) => localStorage.setItem('telasSidebarOpen', value ? '1' : '0'));
            }
        }">
        <div class="min-h-screen flex p-0 overflow-hidden">
            <!-- Sidebar (lebar dianimasikan, tertutup penuh saat sidebarOpen = false) -->
            <div :class="sidebarOpen ? 'md:w-72' : 'md:w-0'"
                class="w-0 flex-shrink-0 overflow-hidden transition-all duration-300 ease-in-out z-50">
                @include('layouts.sidebar')
            </div>

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col min-w-0 bg-white transition-all duration-300 ease-in-out">
                <!-- Top Navigation Bar -->
                <header class="bg-white px-4 py-3 flex items-center justify-between border-b border-gray-100 flex-shrink-0">
                    <div class="flex items-center gap-4">
                        <button @click="sidebarOpen = !sidebarOpen"
                            class="text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 p-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-200 transition"
                            :aria-expanded="sidebarOpen ? 'true' : 'false'" aria-controls="app-sidebar"
                            :title="sidebarOpen ? 'Tutup menu' : 'Buka menu'">
                            <svg x-show="!sidebarOpen" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                            <svg x-show="sidebarOpen" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>

                        <span class="text-sm font-black text-slate-700 tracking-tight">TELAS</span>
                    </div>

                    <!-- Right Top Actions -->
                    <div class="flex items-center gap-4">
                        <!-- Notification Bell with Red Badge -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="w-10 h-10 rounded-full bg-gray-50 hover:bg-gray-100 flex items-center justify-center text-gray-600 transition shadow-xs border border-gray-200/60 relative">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                                <span class="absolute top-1 right-1 bg-red-500 w-2 h-2 rounded-full border-2 border-white"></span>
                            </button>

                            <!-- Dropdown -->
                            <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-72 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 z-50 text-sm">
                                <div class="px-4 py-2 font-bold text-gray-800 border-b border-gray-100">Notifikasi</div>
                                <div class="px-4 py-3 hover:bg-gray-50 cursor-pointer">
                                    <p class="text-gray-700">Peminjaman Aset baru menunggu persetujuan.</p>
                                    <span class="text-[10px] text-gray-400">2 menit lalu</span>
                                </div>
                                <div class="px-4 py-3 hover:bg-gray-50 cursor-pointer">
                                    <p class="text-gray-700">Stok Router menipis.</p>
                                    <span class="text-[10px] text-gray-400">1 jam lalu</span>
                                </div>
                                <div class="px-4 py-3 hover:bg-gray-50 cursor-pointer">
                                    <p class="text-gray-700">Laporan perbaikan selesai.</p>
                                    <span class="text-[10px] text-gray-400">3 jam lalu</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- Page Header Slot (Optional) -->
                @isset($header)
                    <div class="px-8 pt-4">
                        {{ $header }}
                    </div>
                @endisset

                <!-- Page Content -->
                <main class="flex-1 overflow-y-auto p-6 lg:p-8 bg-gray-50/40">
                    {{ $slot }}
                </main>
            </div>
            
            <!-- Mobile Overlay -->
            <div x-show="sidebarOpen" x-transition.opacity.duration.300ms x-cloak class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-sm md:hidden" @click="sidebarOpen = false"></div>
        </div>
    </body>
</html>
