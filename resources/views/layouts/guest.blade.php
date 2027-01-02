<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'TELAS Sekolah') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700,800&display=swap" rel="stylesheet" />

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
            .guest-brand-sub { color: #567C8D; }
            .guest-brand-text { color: #FFFFFF; }
            html:not(.light) .guest-brand-sub { color: #567C8D !important; }
            html:not(.light) .guest-brand-text { color: #FFFFFF !important; }
            .guest-logo-text { color: #FFFFFF !important; -webkit-text-fill-color: #FFFFFF !important; }
            .guest-divider { background-color: rgba(86, 124, 141, 0.4); }
            .guest-glass { background-color: rgba(47, 65, 86, 0.78) !important; border-color: rgba(86, 124, 141, 0.3) !important; }
            .guest-feature-bar { background-color: rgba(47, 65, 86, 0.78) !important; border-color: rgba(86, 124, 141, 0.3) !important; color: #e0e7ff !important; }
            .guest-theme-btn { background-color: rgba(47, 65, 86, 0.6); border-color: rgba(86, 124, 141, 0.5); color: #C8D9E6; }
            .guest-theme-btn:hover { background-color: rgba(86, 124, 141, 0.7); }
            .guest-accent-text { color: #C8D9E6; }
            .guest-link { color: #C8D9E6; }
            .guest-link:hover { color: #FFFFFF; }
            .theme-icon-sun { display: none; }
            .theme-icon-moon { display: block; }
            html.light .theme-icon-sun { display: block; }
            html.light .theme-icon-moon { display: none; }
            .guest-theme-btn { background-color: rgba(47, 65, 86, 0.78); border-color: rgba(86, 124, 141, 0.3); color: #C8D9E6; }
            html.light .guest-theme-btn { background-color: rgba(245, 239, 235, 0.9); border-color: #C8D9E6; color: #2F4156; }
            .guest-on-accent { color: #ffffff !important; }
            .guest-badge-ring { border-color: #2F4156; }
            .guest-badge { background-color: rgba(86, 124, 141, 0.25); color: #C8D9E6; }
            .guest-footer { background-color: #2F4156; border-color: rgba(86, 124, 141, 0.3); }
            .guest-footer-text { color: #ffffff !important; }
            .guest-footer-muted { color: #C8D9E6 !important; }
            .login-photo { opacity: 0.42; }
            .login-photo-overlay { background: linear-gradient(90deg, rgba(47, 65, 86, 0.82) 0%, rgba(47, 65, 86, 0.5) 45%, rgba(47, 65, 86, 0.86) 100%); }
            html.light .login-photo { opacity: 0.72; }
            html.light .login-photo-overlay { background: #F5EFEB !important; opacity: 0.5 !important; }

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
@keyframes antenna-pulse {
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
            html.light body.guest-body { background-color: #F5EFEB; color: #0f172a; }
            html.light .guest-sky { background-color: #F5EFEB !important; background-image: none !important; }
            html.light .guest-badge-ring { border-color: #ffffff !important; background-image: none !important; background-color: #2F4156 !important; box-shadow: 0 10px 25px rgba(47, 65, 86, 0.35) !important; }
            html.light .guest-brand-sub { color: #2F4156; }
            html.light .guest-brand-text { color: #2F4156; }
            html.light .guest-divider { background-color: rgba(86, 124, 141, 0.8); }
            html.light .guest-glass { background-color: rgba(245, 239, 235, 0.9) !important; border-color: #C8D9E6 !important; }
            html.light .guest-feature-bar { background-color: rgba(245, 239, 235, 0.85) !important; border-color: #C8D9E6 !important; color: #2F4156 !important; }
            html.light .guest-theme-btn { background-color: rgba(245, 239, 235, 0.9); border-color: #C8D9E6; color: #2F4156; }
            html.light .guest-theme-btn:hover { background-color: #ffffff; }
            html.light .guest-accent-text { color: #2F4156; }
            html.light .guest-link { color: #2F4156; }
            html.light .guest-link:hover { color: #567C8D; }
            html.light .guest-on-accent { color: #ffffff !important; }
            html.light .guest-badge-ring { border-color: #f1f5f9; }
            html.light .guest-badge { background-color: #C8D9E6; color: #2F4156; }
            html.light .guest-footer { background-color: #2F4156; border-color: #567C8D; }
            html.light .guest-footer-text { color: #ffffff !important; }
            html.light .guest-footer-muted { color: #C8D9E6 !important; }
            /* Light mode: kartu, input, dan aksen login mengikuti palet */
            html.light .guest-body .border-indigo-500\/20 { border-color: #C8D9E6 !important; }
            html.light .guest-body input[type="email"],
            html.light .guest-body input[type="password"],
            html.light .guest-body input[type="text"] {
                background-color: #ffffff !important;
                border-color: #C8D9E6 !important;
                color: #2F4156 !important;
            }
            html.light .guest-body input::placeholder { color: #567C8D !important; opacity: 0.75 !important; }
            html.light .guest-body input:focus {
                border-color: #2F4156 !important;
                box-shadow: 0 0 0 4px rgba(200, 217, 230, 0.55) !important;
            }
            html.light .guest-body .guest-glass { background-color: #ffffff !important; border-color: #C8D9E6 !important; }
            html.light .guest-body .bg-slate-900\/90 { background-color: #ffffff !important; border-color: #C8D9E6 !important; color: #2F4156 !important; }
            html.light .guest-body .guest-feature-bar { background-color: #F5EFEB !important; border-color: #C8D9E6 !important; color: #2F4156 !important; }
            html.light .guest-body .text-slate-200,
            html.light .guest-body .text-slate-400 { color: #2F4156 !important; }
            html.light .guest-body .placeholder-slate-500::placeholder { color: #567C8D !important; }

            .login-welcome-badge { background-color: rgba(255, 255, 255, 0.85); color: #2F4156; border: 1px solid #567C8D; }
            .login-welcome-title { color: #2F4156; }
            .login-welcome-desc { color: #2F4156; font-weight: 500; }
            html.light .login-welcome-badge { background-color: rgba(255, 255, 255, 0.9); color: #2F4156; border-color: #567C8D; }
            html.light .login-welcome-title { color: #2F4156; }
            html.light .login-welcome-desc { color: #2F4156; font-weight: 500; }

            /* Normalisasi box model agar input tidak keluar dari kartu */
            .guest-body *, .guest-body *::before, .guest-body *::after {
                box-sizing: border-box;
            }
            .guest-password-toggle {
                position: absolute;
                right: 0.5rem;
                top: 50%;
                transform: translateY(-50%);
                width: 2.25rem;
                height: 2.25rem;
                padding: 0;
                border: 0;
                background: transparent;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border-radius: 9999px;
                cursor: pointer;
            }

            /* Pindahkan kartu login ke sisi kanan pada desktop */
            @media (min-width: 768px) {
                .guest-auth-main {
                    justify-content: space-around !important;
                    padding-right: 0rem !important;
                }
                .guest-auth-wrapper {
                    margin-left: 2rem !important;
                    margin-right: 2rem !important;
                    max-width: 380px !important;
                }
            }
            @media (min-width: 1280px) {
                .guest-auth-wrapper {
                    margin-right: 0rem !important;
                }
            }
        </style>
    </head>
    <body class="guest-body font-sans text-gray-900 antialiased min-h-screen flex flex-col justify-between relative overflow-x-hidden" style="--tw-selection-bg: #2F4156;">

        <!-- Background Sky & Geometric Vector Shapes -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden -z-10">
            @if(request()->routeIs('login'))
                <!-- Foto Gedung Sekolah (Login) -->
                <img src="{{ asset('images/school-building.jpg') }}" alt="Gedung SMK Telekomunikasi Tunas Harapan"
                     class="login-photo absolute inset-0 w-full h-full object-cover object-center pointer-events-none select-none">
                <div class="login-photo-overlay absolute inset-0 pointer-events-none"></div>
            @endif

            <!-- Top Right Geometric Blue Waves/Stripes -->
            <div class="absolute -top-24 -right-24 w-[500px] h-[500px] pointer-events-none opacity-90">
                <svg viewBox="0 0 500 500" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
                    <path d="M150 0L500 350V0H150Z" fill="url(#grad1)" />
                    <path d="M250 0L500 250V0H250Z" fill="#567C8D" opacity="0.6" />
                    <path d="M350 0L500 150V0H350Z" fill="#2F4156" opacity="0.8" />
                    <defs>
                        <linearGradient id="grad1" x1="150" y1="0" x2="500" y2="350" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#C8D9E6" />
                            <stop offset="1" stop-color="#2F4156" />
                        </linearGradient>
                    </defs>
                </svg>
            </div>

            <!-- Top Left Geometric Accent -->
            <div class="absolute -top-32 -left-32 w-[400px] h-[400px] pointer-events-none opacity-40">
                <svg viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
                    <circle cx="200" cy="200" r="180" stroke="#567C8D" stroke-width="2" stroke-dasharray="8 8" />
                    <circle cx="200" cy="200" r="130" stroke="#C8D9E6" stroke-width="1.5" />
                </svg>
            </div>

            <!-- Right Middle Diagonal Shape -->
            <div class="absolute top-1/2 -right-32 -translate-y-1/2 w-[400px] h-[700px] pointer-events-none opacity-40">
                <svg viewBox="0 0 400 700" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
                    <path d="M400 0L0 400L400 700V0Z" fill="url(#grad2)"/>
                    <defs>
                        <linearGradient id="grad2" x1="400" y1="0" x2="0" y2="700" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#567C8D" />
                            <stop offset="1" stop-color="#2F4156" />
                        </linearGradient>
                    </defs>
                </svg>
            </div>

            <!-- Dot Grid Patterns -->
            <!-- Top Left Dots -->
            <div class="absolute top-8 left-8 grid grid-cols-6 gap-2.5 opacity-40">
                @for ($i = 0; $i < 24; $i++)
                    <div class="w-1.5 h-1.5 rounded-full" style="background-color: #567C8D;"></div>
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
                    <div class="w-1.5 h-1.5 rounded-full" style="background-color: #2F4156;"></div>
                @endfor
            </div>

            <!-- Left Center Dots -->
            <div class="absolute bottom-1/4 left-8 grid grid-cols-4 gap-3 opacity-40">
                @for ($i = 0; $i < 20; $i++)
                    <div class="w-1.5 h-1.5 rounded-full" style="background-color: #567C8D;"></div>
                @endfor
            </div>
        </div>

        <!-- Header Bar -->
        <header class="w-full max-w-7xl mx-auto px-4 sm:px-8 pt-6 pb-2 flex items-center justify-between z-20 relative">
            <div class="flex items-center gap-4 sm:gap-6">
                <!-- TELAS Logo Pill -->
                <div class="flex flex-col items-start">
                    <div class="relative px-5 py-1.5 rounded-full shadow-lg flex items-center justify-center overflow-hidden border" style="background-color: #2F4156; color: #FFFFFF; border-color: #567C8D;">
                        <!-- Arc / Swoosh -->
                        <svg class="absolute -top-1 -right-1 w-12 h-10 pointer-events-none" viewBox="0 0 50 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5 5 C 25 -5, 45 10, 48 35" stroke="#C8D9E6" stroke-width="4.5" stroke-linecap="round" />
                        </svg>
                        <span class="guest-logo-text font-extrabold text-xl sm:text-2xl tracking-wider pr-1">TELAS</span>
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
        <main class="guest-auth-main flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-center gap-4 sm:gap-8 z-10 my-auto relative">

            <!-- LEFT DECORATION COLUMN: Info panel -->
            <div class="hidden lg:flex flex-1 flex-col justify-center max-w-lg z-20 login-welcome">
                <span class="login-welcome-badge inline-flex items-center gap-2 self-start px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-[0.18em]">
                    <span class="w-2 h-2 rounded-full" style="background-color: #567C8D;"></span>
                    Sistem Peminjaman Aset Sekolah
                </span>
                <h2 class="login-welcome-title mt-5 text-3xl xl:text-4xl font-black leading-tight tracking-tight">
                    Pinjam Peralatan Sekolah<br>Lebih Mudah &amp; Terdata
                </h2>
                <p class="login-welcome-desc mt-4 text-sm leading-relaxed max-w-md">
                    TELAS membantu siswa dan guru mengajukan peminjaman aset praktik secara online, memantau status pengajuan, hingga mengembalikan peralatan dengan tertib.
                </p>
                <div class="mt-6 flex flex-col gap-2.5 max-w-md">
                    <div class="flex items-center gap-3">
                        <span class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0" style="background-color: #2F4156; color: #FFFFFF;">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <p class="text-xs sm:text-sm font-semibold" style="color: #2F4156;">Pengajuan Cepat &amp; Praktis secara online</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0" style="background-color: #2F4156; color: #FFFFFF;">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <p class="text-xs sm:text-sm font-semibold" style="color: #2F4156;">Data Akurat &amp; Terlacak dengan bukti foto</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0" style="background-color: #2F4156; color: #FFFFFF;">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <p class="text-xs sm:text-sm font-semibold" style="color: #2F4156;">Pantau Status persetujuan kapan saja</p>
                    </div>
                </div>
            </div>

            <!-- CENTER COLUMN: LOGIN CARD & FEATURE BAR -->
            <div class="guest-auth-wrapper flex-1 flex flex-col items-center justify-center max-w-[420px] mx-auto z-20">
                {{ $slot }}
            </div>

            <!-- RIGHT DECORATION COLUMN (Hidden) -->
            <div class="hidden">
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