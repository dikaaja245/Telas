<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'TELAS') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        <script>
            function setTheme(theme) {
                if (theme === 'light') {
                    document.documentElement.classList.add('light');
                    localStorage.setItem('telas_theme', 'light');
                } else {
                    document.documentElement.classList.remove('light');
                    localStorage.setItem('telas_theme', 'dark');
                }
                updateThemeButtons();
            }
            function updateThemeButtons() {
                const current = localStorage.getItem('telas_theme') === 'light' ? 'light' : 'dark';
                document.querySelectorAll('.theme-btn-light').forEach(el => {
                    if (current === 'light') {
                        el.classList.add('bg-amber-400', 'text-slate-950', 'shadow-md');
                        el.classList.remove('text-slate-400', 'hover:text-white');
                    } else {
                        el.classList.remove('bg-amber-400', 'text-slate-950', 'shadow-md');
                        el.classList.add('text-slate-400', 'hover:text-white');
                    }
                });
                document.querySelectorAll('.theme-btn-dark').forEach(el => {
                    if (current === 'dark') {
                        el.classList.add('bg-amber-400', 'text-slate-950', 'shadow-md');
                        el.classList.remove('text-slate-400', 'hover:text-white');
                    } else {
                        el.classList.remove('bg-amber-400', 'text-slate-950', 'shadow-md');
                        el.classList.add('text-slate-400', 'hover:text-white');
                    }
                });
            }
            if (localStorage.getItem('telas_theme') === 'light') {
                document.documentElement.classList.add('light');
            }
            document.addEventListener('DOMContentLoaded', updateThemeButtons);
        </script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            [x-cloak] { display: none !important; }
            body { 
                font-family: 'Inter', sans-serif; 
                -webkit-font-smoothing: antialiased;
                -moz-osx-font-smoothing: grayscale;
            }
            ::-webkit-scrollbar { width: 6px; }
            ::-webkit-scrollbar-track { background: #0f172a; }
            ::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
            ::-webkit-scrollbar-thumb:hover { background: #475569; }
        </style>
    </head>
    <body class="antialiased bg-slate-950 text-slate-200"
        x-data="{
            sidebarOpen: true,
            init() {
                const saved = localStorage.getItem('telasSidebarOpen');
                if (saved === null) {
                    this.sidebarOpen = window.innerWidth >= 1024;
                } else {
                    this.sidebarOpen = saved === '1';
                }
                this.$watch('sidebarOpen', (value) => localStorage.setItem('telasSidebarOpen', value ? '1' : '0'));
            }
        }">
        <div class="min-h-screen flex p-0 overflow-hidden">
            <!-- Sidebar Container -->
            <div :class="sidebarOpen ? 'w-72' : 'w-0'"
                class="hidden md:block flex-shrink-0 overflow-hidden transition-all duration-300 ease-in-out z-50 border-r border-slate-800/60 bg-slate-900">
                @include('layouts.sidebar')
            </div>

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col min-w-0 bg-slate-950 transition-all duration-300 ease-in-out">
                <!-- Top Navigation Bar (Premium Glass) -->
                <header class="sticky top-0 z-40 px-6 py-4 flex items-center justify-between bg-slate-950/80 backdrop-blur-xl border-b border-slate-800/60 shadow-2xl flex-shrink-0">
                    <div class="flex items-center gap-4">
                        <button @click="sidebarOpen = !sidebarOpen" aria-controls="app-sidebar"
                            class="text-slate-400 hover:text-white hover:bg-slate-800 p-2.5 rounded-2xl focus:outline-none transition-all border border-slate-800">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                        <nav class="hidden md:flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.2em] text-slate-500">
                            <span class="text-amber-500">{{ config('app.name', 'TELAS') }}</span>
                            <span class="text-slate-800">/</span>
                            <span class="text-slate-300 tracking-widest">{{ request()->route()->getName() }}</span>
                        </nav>
                    </div>

                    <!-- User Actions -->
                    <div class="flex items-center gap-4">
                        <div class="flex items-center bg-slate-900 border border-slate-800 rounded-2xl p-1 shadow-xl">
                            <button onclick="setTheme('light')" class="theme-btn-light px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 text-slate-400 hover:text-white" title="Mode Terang">
                                <span>☀️</span>
                                <span class="hidden sm:inline">Terang</span>
                            </button>
                            <button onclick="setTheme('dark')" class="theme-btn-dark px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 text-slate-400 hover:text-white" title="Mode Gelap">
                                <span>🌙</span>
                                <span class="hidden sm:inline">Gelap</span>
                            </button>
                        </div>
                        <div class="hidden sm:flex items-center gap-2 px-4 py-2 rounded-2xl bg-slate-900 border border-slate-800 shadow-inner">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]"></span>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Enterprise Core</span>
                        </div>
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="w-11 h-11 rounded-2xl bg-slate-900 hover:bg-slate-800 flex items-center justify-center text-slate-400 transition border border-slate-800 relative shadow-xl">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                                <span class="absolute top-3 right-3 bg-amber-500 w-2 h-2 rounded-full ring-4 ring-slate-950"></span>
                            </button>
                        </div>
                    </div>
                </header>

                <!-- Page Content Wrapper -->
                <div class="flex-1 overflow-y-auto custom-scrollbar">
                    @isset($header)
                        <div class="px-8 pt-10 pb-6">
                            {{ $header }}
                        </div>
                    @endisset

                    <main class="px-8 pb-12">
                        {{ $slot }}
                    </main>
                </div>
            </div>
            
            <!-- Mobile Sidebar -->
            <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-[60] md:hidden">
                <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm" @click="sidebarOpen = false"></div>
                <div class="fixed inset-y-0 left-0 w-72 bg-slate-900 shadow-2xl border-r border-slate-800">
                    @include('layouts.sidebar')
                </div>
            </div>
        </div>
    </body>
</html>