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
    <body class="font-sans antialiased bg-[#FFFFFF] text-[#0F172A]"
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
        <div class="min-h-screen flex p-0 overflow-hidden bg-[#FFFFFF]">
            <!-- Sidebar -->
            <div :class="sidebarOpen ? 'md:w-72' : 'md:w-0'"
                class="w-0 flex-shrink-0 overflow-hidden transition-all duration-300 ease-in-out z-50">
                @include('layouts.sidebar')
            </div>

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col min-w-0 bg-[#F8FAFC] transition-all duration-300 ease-in-out">
                <!-- Top Navigation Bar -->
                <header class="bg-white px-4 sm:px-8 py-4 flex items-center justify-between border-b border-[#E2E8F0] flex-shrink-0 z-30 shadow-sm shadow-slate-200/20">
                    <div class="flex items-center gap-4">
                        <button @click="sidebarOpen = !sidebarOpen"
                            class="text-[#64748B] hover:text-[#0F172A] hover:bg-[#F8FAFC] p-2.5 rounded-xl border border-[#E2E8F0] focus:outline-none transition-all active:scale-95"
                            :aria-expanded="sidebarOpen ? 'true' : 'false'" aria-controls="app-sidebar"
                            :title="sidebarOpen ? 'Tutup menu' : 'Buka menu'">
                            <svg x-show="!sidebarOpen" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                            <svg x-show="sidebarOpen" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>

                        <div class="hidden sm:flex items-center gap-3">
                            <span class="text-base font-extrabold text-[#0F172A] tracking-tight">TELAS</span>
                            <span class="w-1 h-1 rounded-full bg-[#E2E8F0]"></span>
                            <span class="text-xs font-bold text-[#64748B] uppercase tracking-widest">Sistem Aset</span>
                        </div>
                    </div>

                    <!-- Right Top Actions -->
                    <div class="flex items-center gap-4">
                        <!-- Notification Bell -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="w-10 h-10 rounded-xl bg-white hover:bg-[#F8FAFC] flex items-center justify-center text-[#64748B] hover:text-[#0F172A] transition-all border border-[#E2E8F0] relative">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                                <span class="absolute top-2.5 right-2.5 w-2 h-2 rounded-full bg-[#2563EB] border-2 border-white"></span>
                            </button>

                            <!-- Dropdown -->
                            <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="absolute right-0 mt-3 w-80 bg-white rounded-2xl shadow-xl border border-[#E2E8F0] py-2 z-50 overflow-hidden">
                                <div class="px-5 py-3 text-xs font-bold text-[#0F172A] border-b border-[#F8FAFC] bg-[#F8FAFC]/50 uppercase tracking-wider">Notifikasi</div>
                                <div class="max-h-64 overflow-y-auto">
                                    <div class="px-5 py-3.5 hover:bg-[#F8FAFC] cursor-pointer transition-colors border-b border-[#F8FAFC]">
                                        <p class="text-sm font-semibold text-[#0F172A]">Peminjaman Baru</p>
                                        <p class="text-xs text-[#64748B] mt-0.5">Menunggu persetujuan admin.</p>
                                        <span class="text-[10px] font-bold text-[#64748B]/60 mt-1 block uppercase">2 menit lalu</span>
                                    </div>
                                    <div class="px-5 py-3.5 hover:bg-[#F8FAFC] cursor-pointer transition-colors border-b border-[#F8FAFC]">
                                        <p class="text-sm font-semibold text-[#0F172A]">Stok Menipis</p>
                                        <p class="text-xs text-[#64748B] mt-0.5">Router MikroTik di Lab 1 sisa 2 unit.</p>
                                        <span class="text-[10px] font-bold text-[#64748B]/60 mt-1 block uppercase">1 jam lalu</span>
                                    </div>
                                </div>
                                <a href="#" class="block text-center py-2.5 text-xs font-bold text-[#1E40AF] hover:bg-[#EFF6FF] transition-colors">Lihat Semua Notifikasi</a>
                            </div>
                        </div>

                        <div class="h-6 w-px bg-[#E2E8F0]"></div>

                        <!-- User menu -->
                        @if(auth()->check())
                            <div class="flex items-center gap-3 pl-1">
                                <div class="w-10 h-10 rounded-xl bg-[#1E40AF] text-white text-sm font-black flex items-center justify-center shadow-lg shadow-blue-900/10">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                                <div class="hidden lg:block">
                                    <p class="text-sm font-bold text-[#0F172A] leading-tight">{{ auth()->user()->name }}</p>
                                    <p class="text-[10px] font-bold text-[#64748B] uppercase tracking-wider mt-0.5">{{ str_replace('_', ' ', auth()->user()->role) }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </header>

                <!-- Page Header Slot (Optional) -->
                @isset($header)
                    <div class="px-4 sm:px-8 pt-8">
                        {{ $header }}
                    </div>
                @endisset

                <!-- Page Content -->
                <main class="flex-1 overflow-y-auto p-4 sm:p-8">
                    {{ $slot }}
                </main>
            </div>
            
            <!-- Mobile Overlay -->
            <div x-show="sidebarOpen" x-transition.opacity.duration.300ms x-cloak class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-[2px] md:hidden" @click="sidebarOpen = false"></div>
        </div>
    </body>
</html>
