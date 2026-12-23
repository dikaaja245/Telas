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
            const TELAS_FORCE_DARK = @js($forceDark ?? false);

            function setTheme(theme) {
                if (TELAS_FORCE_DARK) {
                    document.documentElement.classList.remove('light');
                    updateThemeButtons();
                    return;
                }

                if (theme === 'light') {
                    document.documentElement.classList.add('light');
                    localStorage.setItem('telas_theme', 'light');
                } else {
                    document.documentElement.classList.remove('light');
                    localStorage.setItem('telas_theme', 'dark');
                    const icon = document.getElementById('theme-icon');
                    if (icon) icon.innerText = '🌙';
                } else {
                    document.documentElement.classList.add('light');
                    localStorage.setItem('telas_theme', 'light');
                    const icon = document.getElementById('theme-icon');
                    if (icon) icon.innerText = '☀️';
                }
                updateThemeButtons();
            }
            function toggleTheme() {
                const isLight = document.documentElement.classList.contains('light');
                setTheme(isLight ? 'dark' : 'light');
            }
            function updateThemeButtons() {
                const current = TELAS_FORCE_DARK
                    ? 'dark'
                    : (document.documentElement.classList.contains('light') ? 'light' : 'dark');

                document.querySelectorAll('.theme-toggle-icon').forEach(el => {
                    el.textContent = current === 'light' ? '☀️' : '🌙';
                });

                document.querySelectorAll('.theme-toggle').forEach(el => {
                    el.setAttribute('title', current === 'light' ? 'Ubah ke Mode Gelap' : 'Ubah ke Mode Terang');
                    el.setAttribute('aria-label', el.getAttribute('title'));
                    el.setAttribute('aria-pressed', current === 'light' ? 'true' : 'false');
                });
            }
            if (! TELAS_FORCE_DARK && localStorage.getItem('telas_theme') === 'light') {
                document.documentElement.classList.add('light');
            }
            document.addEventListener('DOMContentLoaded', () => {
                if (! TELAS_FORCE_DARK && localStorage.getItem('telas_theme') === 'light') {
                    document.documentElement.classList.add('light');
                } else {
                    document.documentElement.classList.remove('light');
                }
                updateThemeButtons();
            });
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

            /* Transisi halus antar halaman/menu */
            @view-transition { navigation: auto; }
            @keyframes telas-page-in {
                from { opacity: 0; }
                to { opacity: 1; }
            }
            .page-enter {
                animation: telas-page-in 0.3s ease-out both;
                will-change: opacity;
            }
            .custom-scrollbar { scroll-behavior: smooth; }
            ::view-transition-old(root),
            ::view-transition-new(root) {
                animation-duration: 0.28s;
                animation-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
            }
            @media (prefers-reduced-motion: reduce) {
                .page-enter { animation: none; }
                ::view-transition-old(root),
                ::view-transition-new(root) { animation: none; }
            }
        </style>
    </head>
    <body class="antialiased bg-slate-950 text-slate-200"
        x-data="{
            sidebarOpen: false,
            init() {
                this.$watch('sidebarOpen', (value) => localStorage.setItem('telasSidebarOpen', value ? '1' : '0'));
            }
        }">
        <div class="min-h-screen flex p-0 overflow-hidden">
            <!-- Sidebar Container -->
            <div :class="sidebarOpen ? 'w-72 overflow-hidden' : 'w-20 overflow-visible'"
                class="hidden md:block flex-shrink-0 transition-all duration-300 ease-in-out z-50 border-r border-slate-800/60 bg-slate-900">
                @include('layouts.sidebar')
            </div>

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col min-w-0 bg-slate-950 transition-all duration-300 ease-in-out">
                <!-- Top Navigation Bar (Premium Glass) -->
                <header class="sticky top-0 z-40 px-6 py-3 flex items-center justify-between bg-slate-950/80 backdrop-blur-xl border-b border-slate-800/60 shadow-2xl flex-shrink-0">
                    <div class="flex items-center gap-3">
                        <button @click="sidebarOpen = !sidebarOpen" aria-controls="app-sidebar"
                            class="text-slate-400 hover:text-white hover:bg-slate-800 p-2 rounded-xl focus:outline-none transition-all border border-slate-800">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                        <nav class="hidden md:flex items-center gap-1.5 text-[11px] font-black uppercase tracking-[0.2em] text-slate-200">
                            <span class="tracking-widest">{{ request()->route()->getName() }}</span>
                        </nav>
                    </div>

                    <!-- User Actions -->
                    <div class="flex items-center gap-2.5">
                        <button type="button" onclick="toggleTheme()"
                            class="theme-toggle p-2 rounded-xl bg-slate-900 border border-slate-800 text-slate-400 hover:text-white hover:border-violet-500/40 shadow-xl transition-all"
                            title="Ubah ke Mode Terang" aria-label="Ubah ke Mode Terang" aria-pressed="false">
                            <span class="theme-toggle-icon text-xs leading-none">🌙</span>
                        </button>
                        <div class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-900 border border-slate-800 shadow-inner">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]"></span>
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Enterprise Core</span>
                        </div>
                    </div>
                </header>

                <!-- Page Content Wrapper -->
                <div class="page-enter flex-1 overflow-y-auto custom-scrollbar">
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
