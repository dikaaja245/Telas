<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'TELAS Sekolah') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        <script>
            function toggleTheme() {
                const isLight = document.documentElement.classList.contains('light');
                if (isLight) {
                    document.documentElement.classList.remove('light');
                    localStorage.setItem('telas_theme', 'dark');
                } else {
                    document.documentElement.classList.add('light');
                    localStorage.setItem('telas_theme', 'light');
                }
                updateThemeToggle();
            }
            function updateThemeToggle() {
                const isLight = document.documentElement.classList.contains('light');
                const btn = document.querySelector('.guest-theme-btn');
                if (btn) {
                    btn.setAttribute('title', isLight ? 'Ubah ke Mode Gelap' : 'Ubah ke Mode Terang');
                    btn.setAttribute('aria-label', btn.getAttribute('title'));
                    btn.setAttribute('aria-pressed', isLight ? 'true' : 'false');
                }
            }
            if (localStorage.getItem('telas_theme') === 'light') {
                document.documentElement.classList.add('light');
            }
            document.addEventListener('DOMContentLoaded', updateThemeToggle);
        </script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            /* ==== Tema default (Gelap) ==== */
            body.guest-body { background-color: #060818; color: #e2e8f0; }
            .guest-sky { background-image: linear-gradient(to bottom right, #0b1027, #060818, #140a2e) !important; }
            .guest-brand-sub { color: #a5b4fc; }
            .guest-brand-text { color: #f1f5f9; }
            .guest-divider { background-color: rgba(99, 102, 241, 0.25); }
            .guest-glass { background-color: rgba(15, 23, 42, 0.78) !important; border-color: rgba(99, 102, 241, 0.28) !important; }
            .guest-feature-bar { background-color: rgba(15, 23, 42, 0.78) !important; border-color: rgba(99, 102, 241, 0.28) !important; color: #e0e7ff !important; }
            .guest-theme-btn { background-color: rgba(30, 27, 75, 0.6); border-color: rgba(129, 140, 248, 0.35); color: #c7d2fe; }
            .guest-theme-btn:hover { background-color: rgba(49, 46, 129, 0.7); }
            .guest-accent-text { color: #a5b4fc; }
            .guest-link { color: #a5b4fc; }
            .guest-link:hover { color: #c7d2fe; }
            .theme-icon-sun { display: none; }
            .theme-icon-moon { display: block; }
            html.light .theme-icon-sun { display: block; }
            html.light .theme-icon-moon { display: none; }
            .guest-theme-btn { background-color: rgba(15, 23, 42, 0.78); border-color: rgba(99, 102, 241, 0.3); color: #c7d2fe; }
            html.light .guest-theme-btn { background-color: rgba(255, 255, 255, 0.9); border-color: #bfdbfe; color: #1d4ed8; }
            .guest-on-accent { color: #ffffff !important; }
            .guest-badge-ring { border-color: #0f172a; }
            .guest-badge { background-color: rgba(99, 102, 241, 0.18); color: #c7d2fe; }
            .guest-footer { background-color: #070a1d; border-color: rgba(99, 102, 241, 0.15); }
            .guest-footer-text { color: #e2e8f0 !important; }
            .guest-footer-muted { color: #a5b4fc !important; }

            @keyframes school-marquee {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}
.marquee-track {
    display: inline-block;
    white-space: nowrap;
    animation: school-marquee 16s linear infinite;
}
.marquee-wrap:hover .marquee-track {
    animation-play-state: paused;
}
@keyframes text-reveal-opacity {
    0% { opacity: 0.1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}

.animate-text-reveal {
    animation: text-reveal-opacity 2.5s ease-in-out forwards;
}
    0%, 100% { opacity: 0.3; transform: scale(1); }
    50% { opacity: 0.9; transform: scale(1.4); }
}
@keyframes signal-wave {
    0% { opacity: 0.2; transform: scale(0.95); }
    50% { opacity: 0.8; transform: scale(1.05); }
    100% { opacity: 0.2; transform: scale(0.95); }
}
@keyframes server-blink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.4; }
}
.animate-antenna-pulse {
    animation: antenna-pulse 2s ease-in-out infinite;
    transform-origin: 160px 35px;
}
.animate-signal-1 {
    animation: signal-wave 3s ease-in-out infinite;
}
.animate-signal-2 {
    animation: signal-wave 3s ease-in-out infinite 1s;
}
.animate-server-blink-1 {
    animation: server-blink 1.5s ease-in-out infinite;
}
.animate-server-blink-2 {
    animation: server-blink 1.8s ease-in-out infinite 0.5s;
}
@keyframes login-float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-6px); }
}
.animate-login-float {
    animation: login-float 4s ease-in-out infinite;
}
.animate-login-float-delay {
    animation: login-float 4s ease-in-out infinite 1.5s;
}
            html.light body.guest-body { background-color: #CBE3F7; color: #0f172a; }
            html.light .guest-sky { background-image: linear-gradient(to bottom right, #E3F0FC, #CDE3F7, #B3D7F5) !important; }
            html.light .guest-badge-ring { border-color: #ffffff !important; background-image: linear-gradient(135deg, #3b82f6, #6366f1, #8b5cf6) !important; box-shadow: 0 10px 25px rgba(59, 130, 246, 0.35) !important; }
            html.light .guest-brand-sub { color: #0B3C7A; }
            html.light .guest-brand-text { color: #0E3D7A; }
            html.light .guest-divider { background-color: rgba(147, 197, 253, 0.8); }
            html.light .guest-glass { background-color: rgba(255, 255, 255, 0.9) !important; border-color: #dbeafe !important; }
            html.light .guest-feature-bar { background-color: rgba(255, 255, 255, 0.8) !important; border-color: rgba(255, 255, 255, 0.8) !important; color: #0C3E7C !important; }
            html.light .guest-theme-btn { background-color: rgba(255, 255, 255, 0.85); border-color: #bfdbfe; color: #0E3D7A; }
            html.light .guest-theme-btn:hover { background-color: #ffffff; }
            html.light .guest-accent-text { color: #4338ca; }
            html.light .guest-link { color: #4338ca; }
            html.light .guest-link:hover { color: #3730a3; }
            html.light .guest-on-accent { color: #ffffff !important; }
            html.light .guest-badge-ring { border-color: #f1f5f9; }
            html.light .guest-badge { background-color: #dbeafe; color: #1d4ed8; }
            html.light .guest-footer { background-color: #052759; border-color: #172554; }
            html.light .guest-footer-text { color: #ffffff !important; }
            html.light .guest-footer-muted { color: #93c5fd !important; }
        </style>
    </head>
    <body class="guest-body font-sans text-gray-900 antialiased min-h-screen flex flex-col justify-between relative overflow-x-hidden selection:bg-blue-600 selection:text-white">

        <!-- Background Sky & Geometric Vector Shapes -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden -z-10">
            <!-- Sky Gradient background -->
            <div class="guest-sky absolute inset-0 bg-gradient-to-br from-[#E3F0FC] via-[#CDE3F7] to-[#B3D7F5]"></div>

            <!-- Top Right Geometric Blue Waves/Stripes -->
            <div class="absolute -top-24 -right-24 w-[500px] h-[500px] pointer-events-none opacity-90">
                <svg viewBox="0 0 500 500" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
                    <path d="M150 0L500 350V0H150Z" fill="url(#grad1)" />
                    <path d="M250 0L500 250V0H250Z" fill="#004FB8" opacity="0.6" />
                    <path d="M350 0L500 150V0H350Z" fill="#003585" opacity="0.8" />
                    <defs>
                        <linearGradient id="grad1" x1="150" y1="0" x2="500" y2="350" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#0066FF" />
                            <stop offset="1" stop-color="#002D72" />
                        </linearGradient>
                    </defs>
                </svg>
            </div>

            <!-- Top Left Geometric Accent -->
            <div class="absolute -top-32 -left-32 w-[400px] h-[400px] pointer-events-none opacity-40">
                <svg viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
                    <circle cx="200" cy="200" r="180" stroke="#0052CC" stroke-width="2" stroke-dasharray="8 8" />
                    <circle cx="200" cy="200" r="130" stroke="#0066FF" stroke-width="1.5" />
                </svg>
            </div>

            <!-- Right Middle Diagonal Shape -->
            <div class="absolute top-1/2 -right-32 -translate-y-1/2 w-[400px] h-[700px] pointer-events-none opacity-40">
                <svg viewBox="0 0 400 700" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
                    <path d="M400 0L0 400L400 700V0Z" fill="url(#grad2)"/>
                    <defs>
                        <linearGradient id="grad2" x1="400" y1="0" x2="0" y2="700" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#0052CC" />
                            <stop offset="1" stop-color="#00245E" />
                        </linearGradient>
                    </defs>
                </svg>
            </div>

            <!-- Dot Grid Patterns -->
            <!-- Top Left Dots -->
            <div class="absolute top-8 left-8 grid grid-cols-6 gap-2.5 opacity-40">
                @for ($i = 0; $i < 24; $i++)
                    <div class="w-1.5 h-1.5 rounded-full bg-blue-700"></div>
                @endfor
            </div>

            <!-- Top Right Dots -->
            <div class="absolute top-12 right-12 grid grid-cols-5 gap-2.5 opacity-60 z-10">
                @for ($i = 0; $i < 25; $i++)
                    <div class="w-1.5 h-1.5 rounded-full bg-white"></div>
                @endfor
            </div>

            <!-- Right Center Dots -->
            <div class="absolute top-1/3 right-8 grid grid-cols-3 gap-3 opacity-50">
                @for ($i = 0; $i < 30; $i++)
                    <div class="w-1.5 h-1.5 rounded-full bg-blue-800"></div>
                @endfor
            </div>

            <!-- Left Center Dots -->
            <div class="absolute bottom-1/4 left-8 grid grid-cols-4 gap-3 opacity-40">
                @for ($i = 0; $i < 20; $i++)
                    <div class="w-1.5 h-1.5 rounded-full bg-blue-700"></div>
                @endfor
            </div>
        </div>

        <!-- Header Bar -->
        <header class="w-full max-w-7xl mx-auto px-4 sm:px-8 pt-6 pb-2 flex items-center justify-between z-20 relative">
            <div class="flex items-center gap-4 sm:gap-6">
                <!-- TELAS Logo Pill -->
                <div class="flex flex-col items-start">
                    <div class="relative bg-gradient-to-r from-blue-600 via-indigo-600 to-violet-700 text-white px-5 py-1.5 rounded-full shadow-lg flex items-center justify-center overflow-hidden border border-blue-400/30">
                        <!-- Red Arc / Swoosh -->
                        <svg class="absolute -top-1 -right-1 w-12 h-10 pointer-events-none" viewBox="0 0 50 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5 5 C 25 -5, 45 10, 48 35" stroke="#E11D48" stroke-width="4.5" stroke-linecap="round" />
                        </svg>
                        <span class="font-extrabold text-xl sm:text-2xl tracking-wider pr-1">TELAS</span>
                    </div>
                    <span class="guest-brand-sub text-[9px] sm:text-[10px] font-bold mt-1 tracking-tight">Telkom Equipment Leading & Asset System</span>
                </div>

                <!-- Divider -->
                <div class="guest-divider h-10 w-[1.5px] hidden sm:block"></div>

                <!-- SMK Telekomunikasi Tunas Harapan Marquee -->
                <div class="marquee-wrap overflow-hidden whitespace-nowrap relative w-48 sm:w-64 md:w-80">
                    <div class="marquee-track">
                        <span class="guest-brand-text font-extrabold text-xs sm:text-sm md:text-base tracking-wide uppercase">
                            SMK TELEKOMUNIKASI TUNAS HARAPAN &nbsp;&bull;&nbsp; SISTEM INFORMASI PEMINJAMAN ASET &nbsp;&bull;&nbsp; SMK TELEKOMUNIKASI TUNAS HARAPAN &nbsp;&bull;&nbsp; SISTEM INFORMASI PEMINJAMAN ASET
                        </span>
                    </div>
                </div>
            </div>

            <!-- Theme Switcher (satu tombol) -->
            <button type="button" onclick="toggleTheme()" class="guest-theme-btn p-2.5 rounded-2xl border transition-all shadow-md" title="Ubah Tema" aria-label="Ubah Tema">
                <svg class="theme-icon-sun w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="4" stroke-width="2"/>
                    <path stroke-linecap="round" stroke-width="2" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41"/>
                </svg>
                <svg class="theme-icon-moon w-5 h-5 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                </svg>
            </button>
        </header>

        <!-- Main Body Content: Centered Layout with Left & Right Decorations -->
        <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between gap-4 sm:gap-8 z-10 my-auto relative">

            <!-- LEFT DECORATION COLUMN (Visible on Desktop lg:flex) -->
            <div class="hidden lg:flex flex-col items-center justify-center w-72 xl:w-80 select-none relative">
                <!-- Tower Background Glow -->
                <div class="absolute inset-0 bg-blue-400/20 blur-3xl rounded-full pointer-events-none"></div>

                <!-- Telecommunication Antenna Tower & School Building SVG -->
                <div class="relative w-full h-[440px] flex flex-col items-center justify-center">
                    <svg viewBox="0 0 320 440" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full drop-shadow-xl">
                        <!-- Cloud -->
                        <path d="M20 70 Q35 50 60 60 Q80 40 110 55 Q130 55 140 70 Z" fill="#FFFFFF" opacity="0.8"/>

                        <!-- Signal Waves from Antenna -->
                        <g class="animate-signal-1">
                            <path d="M130 60 A 40 40 0 0 0 130 110" stroke="#0066FF" stroke-width="3.5" stroke-linecap="round" fill="none" opacity="0.8"/>
                            <path d="M190 60 A 40 40 0 0 1 190 110" stroke="#0066FF" stroke-width="3.5" stroke-linecap="round" fill="none" opacity="0.8"/>
                        </g>
                        <g class="animate-signal-2">
                            <path d="M118 48 A 58 58 0 0 0 118 122" stroke="#38BDF8" stroke-width="3.5" stroke-linecap="round" fill="none" opacity="0.6"/>
                            <path d="M202 48 A 58 58 0 0 1 202 122" stroke="#38BDF8" stroke-width="3.5" stroke-linecap="round" fill="none" opacity="0.6"/>
                        </g>

                        <!-- Antenna Lattice Structure -->
                        <line x1="160" y1="50" x2="120" y2="360" stroke="#0B3C7A" stroke-width="4.5" stroke-linecap="round"/>
                        <line x1="160" y1="50" x2="200" y2="360" stroke="#0B3C7A" stroke-width="4.5" stroke-linecap="round"/>
                        <line x1="160" y1="35" x2="160" y2="360" stroke="#0052CC" stroke-width="2.5"/>

                        <!-- Horizontal & Diagonal Lattice Braces -->
                        <line x1="152" y1="90" x2="168" y2="90" stroke="#0B3C7A" stroke-width="2.5"/>
                        <line x1="145" y1="130" x2="175" y2="130" stroke="#0B3C7A" stroke-width="3"/>
                        <line x1="138" y1="180" x2="182" y2="180" stroke="#0B3C7A" stroke-width="3.5"/>
                        <line x1="130" y1="240" x2="190" y2="240" stroke="#0B3C7A" stroke-width="3.5"/>
                        <line x1="124" y1="300" x2="196" y2="300" stroke="#0B3C7A" stroke-width="4"/>

                        <!-- Cross Bracing (X shapes) -->
                        <line x1="152" y1="90" x2="175" y2="130" stroke="#0052CC" stroke-width="2"/>
                        <line x1="168" y1="90" x2="145" y2="130" stroke="#0052CC" stroke-width="2"/>
                        <line x1="145" y1="130" x2="182" y2="180" stroke="#0052CC" stroke-width="2"/>
                        <line x1="175" y1="130" x2="138" y2="180" stroke="#0052CC" stroke-width="2"/>
                        <line x1="138" y1="180" x2="190" y2="240" stroke="#0052CC" stroke-width="2.5"/>
                        <line x1="182" y1="180" x2="130" y2="240" stroke="#0052CC" stroke-width="2.5"/>
                        <line x1="130" y1="240" x2="196" y2="300" stroke="#0052CC" stroke-width="2.5"/>
                        <line x1="190" y1="240" x2="124" y2="300" stroke="#0052CC" stroke-width="2.5"/>

                        <!-- Top Antenna Tip & Red Light -->
                        <circle cx="160" cy="35" r="5" fill="#EF4444"/>
                        <circle cx="160" cy="35" r="10" fill="#EF4444" class="animate-antenna-pulse"/>

                        <!-- School Building Graphic (Foreground) -->
                        <g transform="translate(10, 220)">
                            <rect x="0" y="30" width="220" height="130" rx="8" fill="#FFFFFF" stroke="#0E4383" stroke-width="3.5"/>
                            <rect x="0" y="18" width="220" height="16" fill="#0052CC"/>
                            <!-- Windows -->
                            <g fill="#38BDF8" stroke="#0E4383" stroke-width="1.8">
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
                            <rect x="98" y="100" width="24" height="60" fill="#0284C7" stroke="#0E4383" stroke-width="2.5"/>
                            <!-- School Sign Board -->
                            <rect x="15" y="4" width="190" height="24" rx="5" fill="#0B3C7A" stroke="#FFFFFF" stroke-width="1.5"/>
                            <text x="110" y="20" fill="#FFFFFF" font-family="sans-serif" font-size="8.5" font-weight="bold" text-anchor="middle">SMK TELEKOMUNIKASI TUNAS HARAPAN</text>
                        </g>
                    </svg>

                    <!-- Left Floating Glass Pill -->
                    <div class="guest-glass absolute bottom-4 left-0 backdrop-blur-md px-3.5 py-2 rounded-xl shadow-lg border flex items-center gap-2.5 animate-login-float">
                        <span class="guest-on-accent w-7 h-7 rounded-lg bg-blue-600 text-white flex items-center justify-center text-xs font-bold shadow-xs">
                            🏫
                        </span>
                        <div class="flex flex-col text-[11px] leading-tight">
                            <span class="guest-brand-text font-extrabold">Gedung Sarpras</span>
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
                <div class="absolute inset-0 bg-sky-400/20 blur-3xl rounded-full pointer-events-none"></div>

                <!-- Equipment & Asset Digitalization Illustration -->
                <div class="relative w-full h-[440px] flex flex-col items-center justify-center gap-5">
                    
                    <!-- Server Rack / Wi-Fi Router Asset Graphic SVG -->
                    <div class="w-full h-64 relative flex items-center justify-center">
                        <svg viewBox="0 0 320 280" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full drop-shadow-xl">
                            <!-- Cloud Connection Arc -->
                            <path d="M60 90 Q160 30 260 90" stroke="#0052CC" stroke-width="3" stroke-dasharray="6 6" fill="none" opacity="0.6" class="animate-signal-1"/>
                            <g class="animate-login-float">
                                <circle cx="160" cy="60" r="28" fill="#FFFFFF" stroke="#0052CC" stroke-width="3"/>
                                <!-- Cloud Icon -->
                                <path d="M148 64 C148 58 153 54 159 54 C163 54 167 57 168 60 C171 60 173 63 173 66 C173 70 170 73 166 73 H150 C146 73 144 70 144 67 Z" fill="#0052CC"/>
                            </g>

                            <!-- Main Rack/Server Cabinet -->
                            <rect x="50" y="100" width="220" height="150" rx="14" fill="#FFFFFF" stroke="#0E4383" stroke-width="4"/>
                            <rect x="62" y="112" width="196" height="36" rx="6" fill="#0B3C7A"/>
                            <rect x="62" y="156" width="196" height="36" rx="6" fill="#0B3C7A"/>
                            <rect x="62" y="200" width="196" height="36" rx="6" fill="#0B3C7A"/>

                            <!-- Server LED Lights & Ports -->
                            <!-- Server 1 -->
                            <circle cx="82" cy="130" r="4" fill="#22C55E" class="animate-server-blink-1"/>
                            <circle cx="96" cy="130" r="4" fill="#38BDF8" class="animate-server-blink-2"/>
                            <circle cx="110" cy="130" r="4" fill="#6366F1" class="animate-server-blink-1"/>
                            <rect x="140" y="124" width="100" height="12" rx="3" fill="#0052CC" opacity="0.8"/>

                            <!-- Server 2 -->
                            <circle cx="82" cy="174" r="4" fill="#22C55E" class="animate-server-blink-2"/>
                            <circle cx="96" cy="174" r="4" fill="#22C55E" class="animate-server-blink-1"/>
                            <circle cx="110" cy="174" r="4" fill="#38BDF8" class="animate-server-blink-2"/>
                            <rect x="140" y="168" width="100" height="12" rx="3" fill="#0052CC" opacity="0.8"/>

                            <!-- Server 3 -->
                            <circle cx="82" cy="218" r="4" fill="#22C55E" class="animate-server-blink-1"/>
                            <circle cx="96" cy="218" r="4" fill="#6366F1" class="animate-server-blink-2"/>
                            <circle cx="110" cy="218" r="4" fill="#22C55E" class="animate-server-blink-1"/>
                            <rect x="140" y="212" width="100" height="12" rx="3" fill="#0052CC" opacity="0.8"/>

                            <!-- Wi-Fi Antennas on Top of Server -->
                            <line x1="90" y1="100" x2="80" y2="70" stroke="#0E4383" stroke-width="3.5" stroke-linecap="round"/>
                            <line x1="230" y1="100" x2="240" y2="70" stroke="#0E4383" stroke-width="3.5" stroke-linecap="round"/>
                            <circle cx="80" cy="70" r="3" fill="#0052CC"/>
                            <circle cx="240" cy="70" r="3" fill="#0052CC"/>
                        </svg>
                    </div>

                    <!-- Right Floating Glass Card 1: Equipment Inventory -->
                    <div class="guest-glass w-full backdrop-blur-md p-3.5 rounded-2xl shadow-lg border flex items-center justify-between gap-3 animate-login-float">
                        <div class="flex items-center gap-3">
                            <span class="guest-on-accent w-9 h-9 rounded-xl bg-gradient-to-br from-blue-600 to-violet-600 text-white flex items-center justify-center text-base shadow-sm flex-shrink-0">
                                💻
                            </span>
                            <div class="flex flex-col text-xs">
                                <span class="guest-brand-text font-extrabold">Katalog Alat Praktik</span>
                                <span class="text-slate-400 font-medium">Laptop, Router & Access Point</span>
                            </div>
                        </div>
                        <span class="guest-badge text-[10px] font-bold px-2.5 py-1 rounded-full flex-shrink-0">
                            Ready
                        </span>
                    </div>

                    <!-- Right Floating Glass Card 2: Real-time System Status -->
                    <div class="guest-glass w-full backdrop-blur-md p-3.5 rounded-2xl shadow-lg border flex items-center justify-between gap-3 animate-login-float-delay">
                        <div class="flex items-center gap-3">
                            <span class="guest-on-accent w-9 h-9 rounded-xl bg-gradient-to-br from-blue-600 to-violet-600 text-white flex items-center justify-center text-base shadow-sm flex-shrink-0">
                                📊
                            </span>
                            <div class="flex flex-col text-xs">
                                <span class="guest-brand-text font-extrabold">Monitoring Real-Time</span>
                                <span class="text-slate-400 font-medium">Peminjaman & Pengembalian</span>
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

        @stack('auth-info')

        <!-- Footer Bar -->
        <footer class="guest-footer w-full py-3.5 px-4 text-center text-xs sm:text-sm font-medium border-t flex items-center justify-center gap-2 flex-wrap z-20 shadow-inner">
            <span class="guest-footer-text">&copy; 2026 SMK Telekomunikasi Tunas Harapan</span>
            <span class="guest-footer-muted hidden sm:inline font-bold">|</span>
            <span class="guest-footer-muted">TELAS - Sistem Equipment Leading & Asset System</span>
        </footer>

    </body>
</html>