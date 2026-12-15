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
    <body class="font-sans antialiased bg-[#F0F5FD]" x-data="{ sidebarOpen: false }">
        <div class="min-h-screen flex p-3 md:p-4 gap-4 overflow-hidden">
            <!-- Sidebar -->
            @include('layouts.sidebar')

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col overflow-hidden bg-white rounded-[32px] shadow-xl border border-blue-100/50">
                <!-- Top Navigation Bar -->
                <header class="bg-white px-8 py-4 flex items-center justify-between border-b border-gray-100 flex-shrink-0">
                    <div class="flex items-center gap-4">
                        <button @click="sidebarOpen = !sidebarOpen" class="md:hidden text-gray-500 hover:text-gray-700 focus:outline-none">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                        <!-- Breadcrumb or page title identifier if needed -->
                    </div>

                    <!-- Right Top Actions -->
                    <div class="flex items-center gap-4">
                        <!-- Notification Bell with Red Badge -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="w-10 h-10 rounded-full bg-gray-50 hover:bg-gray-100 flex items-center justify-center text-gray-600 transition shadow-xs border border-gray-200/60 relative">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>
                                <!-- Red Counter Badge -->
                                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold w-5 h-5 rounded-full flex items-center justify-center shadow-md border-2 border-white">3</span>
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

                        <!-- User Profile Pill -->
                        <div class="flex items-center gap-3 pl-2 border-l border-gray-200">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-white font-bold flex items-center justify-center shadow-md">
                                {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                            </div>
                            <div class="hidden sm:flex flex-col text-left leading-tight">
                                <span class="text-xs font-bold text-gray-800">{{ Auth::user()->name ?? 'Admin Sarpras' }}</span>
                                <span class="text-[10px] text-gray-500 font-medium">Admin01</span>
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
            <div x-show="sidebarOpen" class="fixed inset-0 z-40 bg-gray-600 bg-opacity-75 md:hidden" @click="sidebarOpen = false"></div>
        </div>
    </body>
</html>
