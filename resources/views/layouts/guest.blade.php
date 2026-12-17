<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'TELAS Sekolah') }}</title>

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
            body { font-family: 'Inter', sans-serif; }
        </style>
    </head>
    <body class="font-sans text-slate-200 antialiased bg-slate-950 min-h-screen flex flex-col justify-between relative overflow-x-hidden selection:bg-amber-400 selection:text-slate-950">

        <!-- Background Sky & Geometric Vector Shapes -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden -z-10">
            <!-- Deep Navy Gradient background -->
            <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-slate-900 to-blue-950"></div>

            <!-- Top Right Geometric Blue Waves/Stripes -->
            <div class="absolute -top-24 -right-24 w-[500px] h-[500px] pointer-events-none opacity-40">
                <svg viewBox="0 0 500 500" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
                    <path d="M150 0L500 350V0H150Z" fill="url(#grad1)" />
                    <path d="M250 0L500 250V0H250Z" fill="#1e3a8a" opacity="0.6" />
                    <path d="M350 0L500 150V0H350Z" fill="#0f172a" opacity="0.8" />
                    <defs>
                        <linearGradient id="grad1" x1="150" y1="0" x2="500" y2="350" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#1d4ed8" />
                            <stop offset="1" stop-color="#0f172a" />
                        </linearGradient>
                    </defs>
                </svg>
            </div>

            <!-- Top Left Geometric Accent -->
            <div class="absolute -top-32 -left-32 w-[400px] h-[400px] pointer-events-none opacity-30">
                <svg viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
                    <circle cx="200" cy="200" r="180" stroke="#f59e0b" stroke-width="2" stroke-dasharray="8 8" />
                    <circle cx="200" cy="200" r="130" stroke="#2563eb" stroke-width="1.5" />
                </svg>
            </div>

            <!-- Right Middle Diagonal Shape -->
            <div class="absolute top-1/2 -right-32 -translate-y-1/2 w-[400px] h-[700px] pointer-events-none opacity-30">
                <svg viewBox="0 0 400 700" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
                    <path d="M400 0L0 400L400 700V0Z" fill="url(#grad2)"/>
                    <defs>
                        <linearGradient id="grad2" x1="400" y1="0" x2="0" y2="700" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#1e3a8a" />
                            <stop offset="1" stop-color="#020617" />
                        </linearGradient>
                    </defs>
                </svg>
            </div>

            <!-- Dot Grid Patterns -->
            <!-- Top Left Dots -->
            <div class="absolute top-8 left-8 grid grid-cols-6 gap-2.5 opacity-30">
                @for ($i = 0; $i < 24; $i++)
                    <div class="w-1.5 h-1.5 rounded-full bg-amber-500"></div>
                @endfor
            </div>

            <!-- Top Right Dots -->
            <div class="absolute top-12 right-12 grid grid-cols-5 gap-2.5 opacity-30 z-10">
                @for ($i = 0; $i < 25; $i++)
                    <div class="w-1.5 h-1.5 rounded-full bg-blue-400"></div>
                @endfor
            </div>

            <!-- Right Center Dots -->
            <div class="absolute top-1/3 right-8 grid grid-cols-3 gap-3 opacity-30">
                @for ($i = 0; $i < 30; $i++)
                    <div class="w-1.5 h-1.5 rounded-full bg-blue-500"></div>
                @endfor
            </div>

            <!-- Left Center Dots -->
            <div class="absolute bottom-1/4 left-8 grid grid-cols-4 gap-3 opacity-30">
                @for ($i = 0; $i < 20; $i++)
                    <div class="w-1.5 h-1.5 rounded-full bg-amber-500"></div>
                @endfor
            </div>
        </div>

        <!-- Header Bar -->
        <header class="w-full max-w-7xl mx-auto px-4 sm:px-8 pt-6 pb-2 flex items-center justify-between z-20 relative">
            <div class="flex items-center gap-4 sm:gap-6">
                <!-- TELAS Logo Pill -->
                <div class="flex flex-col items-start">
                    <div class="relative bg-gradient-to-r from-amber-400 to-amber-500 text-slate-950 px-5 py-1.5 rounded-full shadow-lg shadow-amber-500/20 flex items-center justify-center overflow-hidden">
                        <span class="font-extrabold text-xl sm:text-2xl tracking-wider pr-1">TELAS</span>
                    </div>
                    <span class="text-[9px] sm:text-[10px] font-bold text-slate-400 mt-1 tracking-tight">Telkom Equipment Leading &amp; Asset System</span>
                </div>

                <!-- Divider -->
                <div class="h-10 w-[1.5px] bg-slate-800 hidden sm:block"></div>

                <!-- SMK Telekomunikasi Tunas Harapan Logo & Text -->
                <div class="flex items-center gap-2.5">
                    <!-- Shield Emblem SVG -->
                    <div class="w-10 h-11 sm:w-12 sm:h-13 relative flex-shrink-0 drop-shadow-md">
                        <svg viewBox="0 0 100 110" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
                            <!-- Outer Shield -->
                            <path d="M50 5 L90 20 V65 C90 90 50 105 50 105 C50 105 10 90 10 65 V20 L50 5 Z" fill="#1e3a8a" stroke="#f59e0b" stroke-width="3"/>
                            <!-- Inner Shield Gradient -->
                            <path d="M50 12 L83 24 V62 C83 83 50 96 50 96 C50 96 17 83 17 62 V24 L50 12 Z" fill="url(#shieldGrad)"/>
                            <!-- Antenna Tower in Shield -->
                            <path d="M50 25 L43 75 H57 L50 25 Z" fill="#FFFFFF"/>
                            <path d="M40 45 H60 M42 55 H58 M45 35 H55" stroke="#1e3a8a" stroke-width="2.5"/>
                            <!-- Radio Waves -->
                            <circle cx="50" cy="25" r="4" fill="#FACC15"/>
                            <path d="M42 22 C40 20 40 16 42 14 M58 22 C60 20 60 16 58 14" stroke="#FACC15" stroke-width="2" stroke-linecap="round"/>
                            <!-- Ribbon Banner -->
                            <path d="M10 70 Q50 82 90 70 L85 82 Q50 94 15 82 Z" fill="#f59e0b" stroke="#0f172a" stroke-width="1.5"/>
                            <defs>
                                <linearGradient id="shieldGrad" x1="50" y1="12" x2="50" y2="96" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#2563eb"/>
                                    <stop offset="1" stop-color="#1e3a8a"/>
                                </linearGradient>
                            </defs>
                        </svg>
                    </div>

                    <!-- School Name Text -->
                    <div class="flex flex-col text-slate-200 font-extrabold text-xs sm:text-sm md:text-base leading-tight">
                        <span>SMK Telekomunikasi</span>
                        <span>Tunas Harapan</span>
                    </div>
                </div>
            </div>

            <!-- Theme Switcher Button Group -->
            <div class="flex items-center bg-slate-900 border border-slate-800 rounded-2xl p-1 shadow-xl backdrop-blur-md">
                <button onclick="setTheme('light')" class="theme-btn-light px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 text-slate-400 hover:text-white" title="Mode Terang">
                    <span>☀️</span>
                    <span class="hidden sm:inline">Terang</span>
                </button>
                <button onclick="setTheme('dark')" class="theme-btn-dark px-3.5 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 text-slate-400 hover:text-white" title="Mode Gelap">
                    <span>🌙</span>
                    <span class="hidden sm:inline">Gelap</span>
                </button>
            </div>
        </header>

        <!-- Main Body Content: Centered Layout with Left & Right Decorations -->
        <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between gap-4 sm:gap-8 z-10 my-auto relative">

            <!-- LEFT DECORATION COLUMN (Visible on Desktop lg:flex) -->
            <div class="hidden lg:flex flex-col items-center justify-center w-72 xl:w-80 select-none relative">
                <!-- Tower Background Glow -->
                <div class="absolute inset-0 bg-blue-500/10 blur-3xl rounded-full pointer-events-none"></div>

                <!-- Telecommunication Antenna Tower & School Building SVG -->
                <div class="relative w-full h-[440px] flex flex-col items-center justify-center">
                    <svg viewBox="0 0 320 440" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full drop-shadow-xl">
                        <!-- Cloud -->
                        <path d="M20 70 Q35 50 60 60 Q80 40 110 55 Q130 55 140 70 Z" fill="#1e293b" opacity="0.8"/>

                        <!-- Signal Waves from Antenna -->
                        <path d="M130 60 A 40 40 0 0 0 130 110" stroke="#f59e0b" stroke-width="3.5" stroke-linecap="round" fill="none" opacity="0.8"/>
                        <path d="M118 48 A 58 58 0 0 0 118 122" stroke="#fbbf24" stroke-width="3.5" stroke-linecap="round" fill="none" opacity="0.5"/>
                        <path d="M190 60 A 40 40 0 0 1 190 110" stroke="#f59e0b" stroke-width="3.5" stroke-linecap="round" fill="none" opacity="0.8"/>
                        <path d="M202 48 A 58 58 0 0 1 202 122" stroke="#fbbf24" stroke-width="3.5" stroke-linecap="round" fill="none" opacity="0.5"/>

                        <!-- Antenna Lattice Structure -->
                        <line x1="160" y1="50" x2="120" y2="360" stroke="#334155" stroke-width="4.5" stroke-linecap="round"/>
                        <line x1="160" y1="50" x2="200" y2="360" stroke="#334155" stroke-width="4.5" stroke-linecap="round"/>
                        <line x1="160" y1="35" x2="160" y2="360" stroke="#1d4ed8" stroke-width="2.5"/>

                        <!-- Horizontal & Diagonal Lattice Braces -->
                        <line x1="152" y1="90" x2="168" y2="90" stroke="#334155" stroke-width="2.5"/>
                        <line x1="145" y1="130" x2="175" y2="130" stroke="#334155" stroke-width="3"/>
                        <line x1="138" y1="180" x2="182" y2="180" stroke="#334155" stroke-width="3.5"/>
                        <line x1="130" y1="240" x2="190" y2="240" stroke="#334155" stroke-width="3.5"/>
                        <line x1="124" y1="300" x2="196" y2="300" stroke="#334155" stroke-width="4"/>

                        <!-- Cross Bracing (X shapes) -->
                        <line x1="152" y1="90" x2="175" y2="130" stroke="#1d4ed8" stroke-width="2"/>
                        <line x1="168" y1="90" x2="145" y2="130" stroke="#1d4ed8" stroke-width="2"/>
                        <line x1="145" y1="130" x2="182" y2="180" stroke="#1d4ed8" stroke-width="2"/>
                        <line x1="175" y1="130" x2="138" y2="180" stroke="#1d4ed8" stroke-width="2"/>
                        <line x1="138" y1="180" x2="190" y2="240" stroke="#1d4ed8" stroke-width="2.5"/>
                        <line x1="182" y1="180" x2="130" y2="240" stroke="#1d4ed8" stroke-width="2.5"/>
                        <line x1="130" y1="240" x2="196" y2="300" stroke="#1d4ed8" stroke-width="2.5"/>
                        <line x1="190" y1="240" x2="124" y2="300" stroke="#1d4ed8" stroke-width="2.5"/>

                        <!-- Top Antenna Tip & Red Light -->
                        <circle cx="160" cy="35" r="5" fill="#f59e0b"/>
                        <circle cx="160" cy="35" r="10" fill="#f59e0b" opacity="0.3"/>

                        <!-- School Building Graphic (Foreground) -->
                        <g transform="translate(10, 220)">
                            <rect x="0" y="30" width="220" height="130" rx="8" fill="#0f172a" stroke="#334155" stroke-width="3.5"/>
                            <rect x="0" y="18" width="220" height="16" fill="#f59e0b"/>
                            <!-- Windows -->
                            <g fill="#1e3a8a" stroke="#0f172a" stroke-width="1.8">
                                <rect x="20" y="45" width="30" height="32" rx="3"/>
                                <rect x="65" y="45" width="30" height="32" rx="3"/>
                                <rect x="125" y="45" width="30" height="32" rx="3"/>
                                <rect x="170" y="45" width="30" height="32" rx="3"/>
                                <rect x="20" y="90" width="30" height="32" rx="3"/>
                                <rect x="65" y="90" width="30" height="32" rx="3"/>
                                <rect x="125" y="90" width="30" height="32" rx="3"/>
                                <rect x="170" y="90" width="30" height="32" rx="3"/>
                            </g>
                            <!-- Door -->
                            <rect x="98" y="100" width="24" height="60" fill="#1d4ed8" stroke="#0f172a" stroke-width="2.5"/>
                            <!-- School Sign Board -->
                            <rect x="15" y="4" width="190" height="24" rx="5" fill="#f59e0b" stroke="#0f172a" stroke-width="1.5"/>
                            <text x="110" y="20" fill="#0f172a" font-family="sans-serif" font-size="8.5" font-weight="bold" text-anchor="middle">SMK TELEKOMUNIKASI TUNAS HARAPAN</text>
                        </g>
                    </svg>

                    <!-- Left Floating Glass Pill -->
                    <div class="absolute bottom-4 left-0 bg-slate-900/90 backdrop-blur-md px-3.5 py-2 rounded-xl shadow-lg border border-slate-800 flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-lg bg-amber-500 text-slate-950 flex items-center justify-center text-xs font-bold shadow-xs">
                            🏫
                        </span>
                        <div class="flex flex-col text-[11px] leading-tight">
                            <span class="font-extrabold text-amber-400">Gedung Sarpras</span>
                            <span class="text-slate-400 font-medium">Terverifikasi Digital</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CENTER COLUMN: LOGIN CARD & FEATURE BAR -->
            <div class="flex-1 flex flex-col items-center justify-center max-w-[460px] mx-auto z-20">
                {{ $slot }}
            </div>

            <!-- RIGHT DECORATION COLUMN (Visible on Desktop lg:flex) -->
            <div class="hidden lg:flex flex-col items-center justify-center w-72 xl:w-80 select-none relative">
                <!-- Right Background Glow -->
                <div class="absolute inset-0 bg-amber-400/5 blur-3xl rounded-full pointer-events-none"></div>

                <!-- Equipment & Asset Digitalization Illustration -->
                <div class="relative w-full h-[440px] flex flex-col items-center justify-center gap-5">

                    <!-- Server Rack / Wi-Fi Router Asset Graphic SVG -->
                    <div class="w-full h-64 relative flex items-center justify-center">
                        <svg viewBox="0 0 320 280" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full drop-shadow-xl">
                            <!-- Cloud Connection Arc -->
                            <path d="M60 90 Q160 30 260 90" stroke="#f59e0b" stroke-width="3" stroke-dasharray="6 6" fill="none" opacity="0.5"/>
                            <circle cx="160" cy="60" r="28" fill="#0f172a" stroke="#f59e0b" stroke-width="3"/>
                            <!-- Cloud Icon -->
                            <path d="M148 64 C148 58 153 54 159 54 C163 54 167 57 168 60 C171 60 173 63 173 66 C173 70 170 73 166 73 H150 C146 73 144 70 144 67 Z" fill="#f59e0b"/>

                            <!-- Main Rack/Server Cabinet -->
                            <rect x="50" y="100" width="220" height="150" rx="14" fill="#0f172a" stroke="#334155" stroke-width="4"/>
                            <rect x="62" y="112" width="196" height="36" rx="6" fill="#1e293b"/>
                            <rect x="62" y="156" width="196" height="36" rx="6" fill="#1e293b"/>
                            <rect x="62" y="200" width="196" height="36" rx="6" fill="#1e293b"/>

                            <!-- Server LED Lights & Ports -->
                            <!-- Server 1 -->
                            <circle cx="82" cy="130" r="4" fill="#22C55E"/>
                            <circle cx="96" cy="130" r="4" fill="#fbbf24"/>
                            <circle cx="110" cy="130" r="4" fill="#f59e0b"/>
                            <rect x="140" y="124" width="100" height="12" rx="3" fill="#1d4ed8" opacity="0.7"/>

                            <!-- Server 2 -->
                            <circle cx="82" cy="174" r="4" fill="#22C55E"/>
                            <circle cx="96" cy="174" r="4" fill="#22C55E"/>
                            <circle cx="110" cy="174" r="4" fill="#fbbf24"/>
                            <rect x="140" y="168" width="100" height="12" rx="3" fill="#1d4ed8" opacity="0.7"/>

                            <!-- Server 3 -->
                            <circle cx="82" cy="218" r="4" fill="#22C55E"/>
                            <circle cx="96" cy="218" r="4" fill="#f59e0b"/>
                            <circle cx="110" cy="218" r="4" fill="#22C55E"/>
                            <rect x="140" y="212" width="100" height="12" rx="3" fill="#1d4ed8" opacity="0.7"/>

                            <!-- Wi-Fi Antennas on Top of Server -->
                            <line x1="90" y1="100" x2="80" y2="70" stroke="#334155" stroke-width="3.5" stroke-linecap="round"/>
                            <line x1="230" y1="100" x2="240" y2="70" stroke="#334155" stroke-width="3.5" stroke-linecap="round"/>
                            <circle cx="80" cy="70" r="3" fill="#f59e0b"/>
                            <circle cx="240" cy="70" r="3" fill="#f59e0b"/>
                        </svg>
                    </div>

                    <!-- Right Floating Glass Card 1: Equipment Inventory -->
                    <div class="w-full bg-slate-900/90 backdrop-blur-md p-3.5 rounded-2xl shadow-lg border border-slate-800 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-slate-800 border border-slate-700 text-amber-400 flex items-center justify-center text-base flex-shrink-0">
                                💻
                            </span>
                            <div class="flex flex-col text-xs">
                                <span class="font-extrabold text-slate-200">Katalog Alat Praktik</span>
                                <span class="text-slate-500 font-medium">Laptop, Router &amp; Access Point</span>
                            </div>
                        </div>
                        <span class="text-[10px] font-bold text-amber-400 bg-amber-500/10 border border-amber-500/20 px-2.5 py-1 rounded-full flex-shrink-0">
                            Ready
                        </span>
                    </div>

                    <!-- Right Floating Glass Card 2: Real-time System Status -->
                    <div class="w-full bg-slate-900/90 backdrop-blur-md p-3.5 rounded-2xl shadow-lg border border-slate-800 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-slate-800 border border-slate-700 text-amber-400 flex items-center justify-center text-base flex-shrink-0">
                                📊
                            </span>
                            <div class="flex flex-col text-xs">
                                <span class="font-extrabold text-slate-200">Monitoring Real-Time</span>
                                <span class="text-slate-500 font-medium">Peminjaman &amp; Pengembalian</span>
                            </div>
                        </div>
                        <span class="flex h-3 w-3 relative flex-shrink-0">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                        </span>
                    </div>

                </div>
            </div>

        </main>

        <!-- Footer Bar -->
        <footer class="w-full bg-slate-950 text-slate-400 py-3.5 px-4 text-center text-xs sm:text-sm font-medium border-t border-slate-800 flex items-center justify-center gap-2 flex-wrap z-20 shadow-inner">
            <span>&copy; 2026 SMK Telekomunikasi Tunas Harapan</span>
            <span class="hidden sm:inline text-amber-500 font-bold">|</span>
            <span class="text-slate-500">TELAS - Sistem Equipment Leading &amp; Asset System</span>
        </footer>

    </body>
</html>
