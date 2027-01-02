<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'TELAS') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.4/dist/confetti.browser.min.js"></script>
        <script>
            const TELAS_FORCE_DARK = @js($forceDark ?? false);

            window.TELASAudio = {
                ctx: null,
                init() {
                    if (!this.ctx) this.ctx = new (window.AudioContext || window.webkitAudioContext)();
                },
                playClick() {
                    if (!this.ctx) return;
                    if (this.ctx.state === 'suspended') this.ctx.resume();
                    const o = this.ctx.createOscillator(), g = this.ctx.createGain();
                    o.connect(g); g.connect(this.ctx.destination);
                    o.frequency.setValueAtTime(400, this.ctx.currentTime);
                    o.frequency.exponentialRampToValueAtTime(150, this.ctx.currentTime + 0.1);
                    g.gain.setValueAtTime(0.1, this.ctx.currentTime);
                    g.gain.exponentialRampToValueAtTime(0.01, this.ctx.currentTime + 0.1);
                    o.start(); o.stop(this.ctx.currentTime + 0.1);
                },
                playSuccess() {
                    if (!this.ctx) return;
                    if (this.ctx.state === 'suspended') this.ctx.resume();
                    const o = this.ctx.createOscillator(), g = this.ctx.createGain();
                    o.connect(g); g.connect(this.ctx.destination);
                    o.type = 'triangle';
                    o.frequency.setValueAtTime(500, this.ctx.currentTime);
                    o.frequency.exponentialRampToValueAtTime(1000, this.ctx.currentTime + 0.2);
                    g.gain.setValueAtTime(0.2, this.ctx.currentTime);
                    g.gain.exponentialRampToValueAtTime(0.01, this.ctx.currentTime + 0.2);
                    o.start(); o.stop(this.ctx.currentTime + 0.2);
                }
            };
            // Inisialisasi suara saat user pertama kali berinteraksi (kebijakan browser)
            document.addEventListener('click', function() {
                if (!TELASAudio.ctx) TELASAudio.init();
            }, { once: true });

            // Event global: dipicu saat peminjaman disetujui/di-approve
            document.addEventListener('telas:success', function(e) {
                TELASAudio.playSuccess();
                if (window.confetti) {
                    var colors = ['#2F4156', '#567C8D', '#C8D9E6', '#ffffff'];
                    confetti({ particleCount: 120, spread: 70, origin: { y: 0.6 }, colors: colors });
                    setTimeout(function() { confetti({ particleCount: 80, spread: 90, origin: { y: 0.5 }, colors: colors }); }, 250);
                }
            });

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
                    const isLight = current === 'light';
                    el.innerHTML = isLight
                        ? `<svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32 1.41-1.41"/></svg>`
                        : `<svg class="w-4 h-4 text-indigo-300" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>`;
                });

                document.querySelectorAll('.theme-toggle').forEach(el => {
                    const isLight = current === 'light';
                    el.setAttribute('title', isLight ? 'Ubah ke Mode Gelap' : 'Ubah ke Mode Terang');
                    el.setAttribute('aria-label', el.getAttribute('title'));
                    el.setAttribute('aria-pressed', isLight ? 'true' : 'false');
                    
                    // Update styling based on current state
                    if (isLight) {
                        el.classList.remove('bg-slate-900', 'border-slate-800', 'text-slate-400', 'hover:text-white', 'hover:border-violet-500/40');
                        el.classList.add('bg-[#F5EFEB]', 'border-[#C8D9E6]', 'text-[#2F4156]', 'hover:text-[#567C8D]', 'hover:bg-[#C8D9E6]');
                    } else {
                        el.classList.remove('bg-[#F5EFEB]', 'border-[#C8D9E6]', 'text-[#2F4156]', 'hover:text-[#567C8D]', 'hover:bg-[#C8D9E6]');
                        el.classList.add('bg-slate-900', 'border-slate-800', 'text-slate-400', 'hover:text-white', 'hover:border-violet-500/40');
                    }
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
        <meta name="theme-color" content="#2F4156">
        <link rel="manifest" href="{{ asset('manifest.json') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/icons/icon-192.png') }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script>
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('/sw.js').catch(() => {});
                });
            }
        </script>
        <style>
            [x-cloak] { display: none !important; }
            body { 
                font-family: 'Manrope', sans-serif; 
                -webkit-font-smoothing: antialiased;
                -moz-osx-font-smoothing: grayscale;
                font-size: 0.925rem; /* Ukuran dasar sedikit lebih proporsional & elegan */
                line-height: 1.65;
                letter-spacing: -0.005em;
            }
            ::-webkit-scrollbar { width: 6px; }
            ::-webkit-scrollbar-track { background: #0f172a; }
            ::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
            ::-webkit-scrollbar-thumb:hover { background: #475569; }

/* Transisi halus antar halaman/menu */
            @view-transition { navigation: auto; }
            .custom-scrollbar { scroll-behavior: smooth; }
            ::view-transition-group(root) {
                animation-duration: 0.15s;
                animation-timing-function: ease-out;
            }
            ::view-transition-old(root) {
                animation: fade-out 0.1s ease-out both;
            }
            ::view-transition-new(root) {
                animation: fade-in 0.15s ease-in both;
            }
            @keyframes fade-out { to { opacity: 0; } }
            @keyframes fade-in { from { opacity: 0; } to { opacity: 1; } }
            @media (prefers-reduced-motion: reduce) {
                .page-enter { animation: none; }
                ::view-transition-old(root),
                ::view-transition-new(root) { animation: none; }
            }
            @keyframes shimmer {
                0% { background-position: -1000px 0; }
                100% { background-position: 1000px 0; }
            }
        html.light .skeleton {
            background: #e2e8f0 !important;
            animation: shimmer 2s infinite linear;
        }
        </style>
    </head>
    <body class="antialiased bg-slate-950 text-slate-200"
        x-data="{
            sidebarOpen: false,
            init() {
                this.$watch('sidebarOpen', (value) => localStorage.setItem('telasSidebarOpen', value ? '1' : '0'));
            }
        }"
        @pageshow.window="sidebarOpen = false">
        <div class="min-h-screen flex p-0 overflow-hidden">
            @unless($hideSidebar ?? false)
            <!-- Sidebar Container -->
            <div :class="sidebarOpen ? 'w-72 overflow-y-auto overflow-x-hidden' : 'w-20 overflow-hidden'"
                class="hidden md:block flex-shrink-0 overflow-hidden transition-all duration-300 ease-in-out z-50 border-r border-slate-800/60 bg-slate-900">
                @include('layouts.sidebar')
            </div>
            @endunless

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col min-w-0 bg-slate-950 transition-all duration-300 ease-in-out">
                <!-- Top Navigation Bar (Premium Glass) -->
                <header class="sticky top-0 z-40 px-6 py-3 flex items-center justify-between bg-slate-950/80 backdrop-blur-xl border-b border-slate-800/60 shadow-2xl flex-shrink-0">
                    <div class="flex items-center gap-3">
                        @unless($hideSidebar ?? false)
                        <button @click="sidebarOpen = !sidebarOpen" aria-controls="app-sidebar"
                            class="text-slate-400 hover:text-white hover:bg-slate-800 p-2 rounded-xl focus:outline-none transition-all border border-slate-800">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                        @endunless
<nav class="flex md:hidden flex-col items-start gap-0 text-[11px] font-black uppercase tracking-[0.2em] text-slate-200 min-w-0 leading-tight">
                        <span class="tracking-widest text-white">TELAS</span>
                        <span class="text-[9px] text-slate-400 font-semibold normal-case tracking-normal">Telkom Equipment Leading &amp; Aset System</span>
                    </nav>
                    </div>

                    <!-- User Actions -->
                    <div class="flex items-center gap-2.5">
                        <button type="button" onclick="toggleTheme()"
                            class="theme-toggle p-2.5 rounded-2xl bg-[#F5EFEB] border border-[#C8D9E6] text-[#2F4156] hover:text-[#567C8D] hover:bg-[#C8D9E6] shadow-md transition-all"
                            title="Ubah ke Mode Terang" aria-label="Ubah ke Mode Terang" aria-pressed="false">
                            <span class="theme-toggle-icon inline-flex items-center justify-center">
                                <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="4"/>
                                    <path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32 1.41-1.41"/>
                                </svg>
                            </span>
                        </button>

                        <!-- Notification Bell -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open"
                                class="p-2 rounded-xl bg-slate-900 border border-slate-800 text-slate-400 hover:text-white hover:border-violet-500/40 shadow-xl transition-all relative"
                                title="Notifikasi" aria-label="Notifikasi">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.108V11a6 6 0 10-3-5.25V11a3 3 0 11-6 0v-5V5a6 6 0 00-3 5.25V14a2.032 2.032 0 01-.594 1.495L5 17h7zm3 0a3 3 0 11-6 0v-1h6v1z"></path>
                                </svg>
                                @if(auth()->check())
                                    @php $unreadCount = auth()->user()->notifications()->whereNull('read_at')->count(); @endphp
                                    @if($unreadCount > 0)
                                        <span class="absolute top-1 right-1 w-4 h-4 bg-red-500 text-white text-[9px] font-black rounded-full flex items-center justify-center">
                                            {{ $unreadCount }}
                                        </span>
                                    @endif
                                @endif
                            </button>

                            @if(auth()->check())
                            <div x-show="open" x-cloak @click.outside="open = false"
                                class="absolute right-0 mt-2 w-80 max-w-[calc(100vw-2rem)] bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl overflow-hidden z-50">
                                <div class="p-4 border-b border-slate-800 bg-slate-950/50">
                                    <h3 class="text-xs font-black text-white uppercase tracking-widest">Notifikasi</h3>
                                </div>
                                <div class="max-h-96 overflow-y-auto">
                                    @forelse(auth()->user()->notifications()->latest()->take(10)->get() as $notification)
                                        @php $unread = $notification->read_at === null; @endphp
                                        <form action="{{ route('notifications.read', $notification) }}" method="POST"
                                            class="border-b border-slate-800/50 last:border-0 {{ $unread ? 'bg-violet-500/5' : '' }} hover:bg-slate-800/30 transition-colors">
                                            @csrf
                                            <button type="submit" class="w-full text-left p-4 flex gap-3">
                                                <div class="flex-shrink-0 pt-1">
                                                    <span class="block w-2 h-2 rounded-full {{ $unread ? 'bg-red-500' : 'bg-slate-600' }}"></span>
                                                </div>
                                                <div class="text-left flex-1 min-w-0">
                                                    <p class="text-xs font-bold {{ $unread ? 'text-white' : 'text-slate-400' }} leading-snug">
                                                        {{ data_get($notification->data, 'message', 'Pemberitahuan baru') }}
                                                    </p>
                                                    <p class="text-[10px] text-slate-500 mt-1">
                                                        {{ $notification->created_at->diffForHumans() }}
                                                        @if($unread) — Belum dibaca @endif
                                                    </p>
                                                </div>
                                            </button>
                                        </form>
                                    @empty
                                        <div class="p-8 text-center text-xs text-slate-500">Tidak ada notifikasi.</div>
                                    @endforelse
                                </div>
                            </div>
                            @endif
                        </div>
                        <div class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-900 border border-slate-800 shadow-inner">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]"></span>
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Enterprise Core</span>
                        </div>
                    </div>
                </header>

                <!-- Page Content Wrapper -->
                <div class="page-enter flex-1 overflow-y-auto custom-scrollbar pb-20 md:pb-12">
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
            
            @unless($hideSidebar ?? false)
            <!-- Mobile Sidebar -->
            <div x-show="sidebarOpen" x-cloak class="hidden">
                <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm" @click="sidebarOpen = false"></div>
                <div class="fixed inset-y-0 left-0 w-72 bg-slate-900 shadow-2xl border-r border-slate-800">
                    @include('layouts.sidebar')
                </div>
            </div>
            @endunless
        </div>
    @unless($hideSidebar ?? false)
    @if(auth()->check())
    <nav class="md:hidden fixed bottom-4 left-4 right-4 z-50">
        <div class="mx-auto max-w-md bg-[#141223] rounded-full px-3 py-2 flex items-center justify-around shadow-lg">
            <a href="{{ route('dashboard') }}" class="flex items-center justify-center transition-all duration-300 {{ request()->routeIs('dashboard') ? 'bg-white text-[#141223] rounded-full px-4 py-2 gap-2' : 'text-[#8E8B9E] px-2 py-2' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                @if(request()->routeIs('dashboard'))<span class="text-xs font-bold">Home</span>@endif
            </a>
            <a href="{{ route('borrowings.catalog') }}" class="flex items-center justify-center transition-all duration-300 {{ request()->routeIs('borrowings.catalog') ? 'bg-white text-[#141223] rounded-full px-4 py-2 gap-2' : 'text-[#8E8B9E] px-2 py-2' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                @if(request()->routeIs('borrowings.catalog'))<span class="text-xs font-bold">Peminjaman</span>@endif
            </a>
            <a href="{{ route('borrowings.index') }}" class="flex items-center justify-center transition-all duration-300 {{ request()->routeIs('borrowings.index') ? 'bg-white text-[#141223] rounded-full px-4 py-2 gap-2' : 'text-[#8E8B9E] px-2 py-2' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                @if(request()->routeIs('borrowings.index'))<span class="text-xs font-bold">Riwayat</span>@endif
            </a>
            @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.assets.index') }}" class="flex items-center justify-center transition-all duration-300 {{ request()->routeIs('admin.assets.*') ? 'bg-white text-[#141223] rounded-full px-4 py-2 gap-2' : 'text-[#8E8B9E] px-2 py-2' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                @if(request()->routeIs('admin.assets.*'))<span class="text-xs font-bold">Aset</span>@endif
            </a>
            @endif
            <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Yakin ingin keluar?')" class="flex items-center justify-center transition-all duration-300 text-[#8E8B9E] hover:text-white px-2 py-2">
                @csrf
                <button type="submit" class="flex items-center justify-center w-full h-full p-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                    <span class="text-[9px] font-bold">Keluar</span>
                </button>
            </form>
        </div>
    </nav>
    @endif
    @endunless

        @include('layouts.partials.toasts')
    </body>
</html>
