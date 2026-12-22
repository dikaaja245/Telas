<x-login-layout>
    <div class="relative min-h-screen w-full overflow-hidden bg-[#eaf4ff] text-[#0b2a5b]">
        <!-- Layered Illustration Background -->
        <div class="pointer-events-none absolute inset-0 overflow-hidden">
            <svg class="absolute inset-0 h-full w-full" viewBox="0 0 1600 900" preserveAspectRatio="xMidYMid slice" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <defs>
                    <linearGradient id="loginSky" x1="0" y1="0" x2="1600" y2="900" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#f8faff" />
                        <stop offset="0.42" stop-color="#e2ebff" />
                        <stop offset="0.78" stop-color="#d4e2fb" />
                        <stop offset="1" stop-color="#e9eafd" />
                    </linearGradient>
                    <linearGradient id="loginWaveBlue" x1="880" y1="0" x2="1600" y2="420" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#4f46e5" />
                        <stop offset="0.5" stop-color="#2563eb" />
                        <stop offset="1" stop-color="#1e1b4b" />
                    </linearGradient>
                    <linearGradient id="loginScreen" x1="600" y1="500" x2="900" y2="740" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#312e81" />
                        <stop offset="0.55" stop-color="#1e1b4b" />
                        <stop offset="1" stop-color="#0f172a" />
                    </linearGradient>
                    <linearGradient id="loginDeskTop" x1="0" y1="720" x2="1600" y2="850" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#d5ad8a" />
                        <stop offset="0.45" stop-color="#b98c68" />
                        <stop offset="1" stop-color="#9c7254" />
                    </linearGradient>
                    <linearGradient id="loginDeskFront" x1="0" y1="800" x2="0" y2="900" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#8a6549" />
                        <stop offset="1" stop-color="#664936" />
                    </linearGradient>
                    <linearGradient id="loginLaptopBody" x1="470" y1="740" x2="1030" y2="830" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#eef3f9" />
                        <stop offset="0.5" stop-color="#c7d2de" />
                        <stop offset="1" stop-color="#9aa9bb" />
                    </linearGradient>
                    <linearGradient id="loginBuilding" x1="400" y1="260" x2="1080" y2="720" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#ffffff" />
                        <stop offset="1" stop-color="#e0e7ff" />
                    </linearGradient>
                    <linearGradient id="loginLeftFade" x1="0" y1="0" x2="1050" y2="0" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#f8faff" stop-opacity="0.75" />
                        <stop offset="0.42" stop-color="#eef2ff" stop-opacity="0.35" />
                        <stop offset="0.72" stop-color="#eef2ff" stop-opacity="0" />
                    </linearGradient>
                    <filter id="loginBlur" x="-10%" y="-10%" width="120%" height="120%">
                        <feGaussianBlur stdDeviation="1.4" />
                    </filter>
                    <filter id="loginSoftShadow" x="-30%" y="-30%" width="160%" height="180%">
                        <feDropShadow dx="0" dy="18" stdDeviation="16" flood-color="#312e81" flood-opacity="0.22" />
                    </filter>
                </defs>

                <!-- Sky -->
                <rect width="1600" height="900" fill="url(#loginSky)" />

                <!-- Soft Clouds -->
                <g fill="#ffffff" fill-opacity="0.78" class="login-cloud">
                    <ellipse cx="520" cy="120" rx="150" ry="46" />
                    <ellipse cx="590" cy="88" rx="92" ry="44" />
                    <ellipse cx="455" cy="92" rx="70" ry="34" />
                    <ellipse cx="1040" cy="150" rx="165" ry="42" />
                    <ellipse cx="1110" cy="116" rx="90" ry="38" />
                </g>
                <g fill="#ffffff" fill-opacity="0.55" class="login-cloud-delayed">
                    <ellipse cx="230" cy="250" rx="170" ry="42" />
                    <ellipse cx="310" cy="220" rx="95" ry="38" />
                </g>

                <!-- Blue Sweeping Shape Top Right -->
                <path d="M845 -40 C 955 130, 1100 245, 1350 308 C 1470 337, 1575 398, 1660 492 L 1660 -40 Z" fill="url(#loginWaveBlue)" opacity="0.96" />
                <path d="M975 -30 C 1080 110, 1220 195, 1435 244 C 1545 269, 1640 322, 1710 386 L 1710 -30 Z" fill="#818cf8" opacity="0.45" />
                <path d="M740 -20 C 845 140, 995 256, 1210 336" stroke="#c7d2fe" stroke-opacity="0.5" stroke-width="4" />

                <!-- Bottom Left Blue Sweeping Shape -->
                <path d="M-40 662 C 105 670, 224 722, 318 810 C 378 866, 408 902, 430 950 L -40 950 Z" fill="#312e81" />
                <path d="M-40 736 C 76 738, 175 786, 244 856 C 282 894, 300 922, 316 960 L -40 960 Z" fill="#6366f1" opacity="0.5" />

                <!-- Dot Grids -->
                <g fill="#2770d4" fill-opacity="0.48">
                    @for ($row = 0; $row < 4; $row++)
                        @for ($col = 0; $col < 7; $col++)
                            <circle cx="{{ 46 + ($col * 17) }}" cy="{{ 30 + ($row * 17) }}" r="2.2" />
                        @endfor
                    @endfor
                </g>
                <g fill="#ffffff" fill-opacity="0.38">
                    @for ($row = 0; $row < 4; $row++)
                        @for ($col = 0; $col < 6; $col++)
                            <circle cx="{{ 48 + ($col * 17) }}" cy="{{ 758 + ($row * 17) }}" r="2.2" />
                        @endfor
                    @endfor
                </g>

                <!-- School Building (soft background) -->
                <g filter="url(#loginBlur)" opacity="0.78">
                    <!-- Main building -->
                    <rect x="392" y="238" width="710" height="462" rx="6" fill="url(#loginBuilding)" />
                    <rect x="380" y="220" width="734" height="24" rx="4" fill="#d4e6fb" />
                    <rect x="284" y="316" width="128" height="384" rx="4" fill="#e7f2ff" opacity="0.85" />
                    <rect x="1080" y="300" width="150" height="400" rx="4" fill="#e2effe" opacity="0.82" />

                    <!-- Window rows -->
                    @for ($row = 0; $row < 4; $row++)
                        @php($windowY = 280 + ($row * 88))
                        @for ($col = 0; $col < 8; $col++)
                            @php($windowX = 438 + ($col * 82))
                            <rect x="{{ $windowX }}" y="{{ $windowY }}" width="58" height="50" rx="4" fill="#8eb8ec" fill-opacity="0.74" />
                            <rect x="{{ $windowX + 6 }}" y="{{ $windowY + 6 }}" width="46" height="38" rx="2" fill="#b6d5f8" fill-opacity="0.52" />
                        @endfor
                    @endfor

                    <!-- Side wing windows -->
                    @for ($row = 0; $row < 4; $row++)
                        <rect x="308" y="{{ 344 + ($row * 84) }}" width="76" height="46" rx="3" fill="#a4c8f1" fill-opacity="0.72" />
                        <rect x="1104" y="{{ 330 + ($row * 84) }}" width="98" height="46" rx="3" fill="#a4c8f1" fill-opacity="0.72" />
                    @endfor

                    <!-- Entrance -->
                    <rect x="694" y="596" width="106" height="104" rx="5" fill="#b9d7f8" />
                    <rect x="714" y="618" width="66" height="82" rx="3" fill="#7eace4" fill-opacity="0.78" />
                    <rect x="682" y="580" width="130" height="16" rx="3" fill="#d9e9fb" />

                    <!-- School sign -->
                    <rect x="590" y="338" width="314" height="26" rx="5" fill="#eef6ff" fill-opacity="0.9" />
                    <text x="747" y="356" text-anchor="middle" fill="#5b8fd4" font-family="Inter, sans-serif" font-size="12" font-weight="700" letter-spacing="1.2">SMK TELEKOMUNIKASI TUNAS HARAPAN</text>

                    <!-- Soft trees -->
                    <g fill="#7cae95" fill-opacity="0.45">
                        <ellipse cx="356" cy="640" rx="82" ry="94" />
                        <ellipse cx="300" cy="668" rx="64" ry="74" />
                        <ellipse cx="1140" cy="628" rx="92" ry="102" />
                        <ellipse cx="1214" cy="668" rx="72" ry="80" />
                        <ellipse cx="1018" cy="654" rx="58" ry="70" />
                    </g>
                </g>

                <!-- Wooden Desk -->
                <polygon points="0,744 1600,708 1600,810 0,850" fill="url(#loginDeskTop)" />
                <polygon points="0,850 1600,810 1600,900 0,900" fill="url(#loginDeskFront)" />
                <polygon points="0,846 1600,806 1600,814 0,856" fill="#e4c2a4" opacity="0.45" />

                <!-- Pen Cup -->
                <g>
                    <path d="M420 678 L432 612 L438 613 L431 680 Z" fill="#1e293b" />
                    <path d="M444 680 L452 606 L458 607 L453 681 Z" fill="#334155" />
                    <path d="M466 680 L484 624 L490 627 L474 682 Z" fill="#0f172a" />
                    <rect x="408" y="668" width="82" height="126" rx="14" fill="#f8fbff" stroke="#dbe7f5" stroke-width="3" />
                    <rect x="470" y="684" width="10" height="92" rx="5" fill="#dce7f4" opacity="0.8" />
                </g>

                <!-- Potted Plant -->
                <g>
                    <path d="M1004 718 C 970 680, 962 630, 986 596 C 1012 628, 1024 668, 1014 718 Z" fill="#4f9a72" />
                    <path d="M1014 720 C 1006 656, 1030 604, 1072 580 C 1072 632, 1056 684, 1028 724 Z" fill="#67b489" />
                    <path d="M1020 722 C 1048 674, 1098 648, 1140 652 C 1114 692, 1074 722, 1032 734 Z" fill="#3f8a66" />
                    <path d="M1006 724 C 972 702, 946 668, 940 634 C 978 644, 1008 678, 1018 720 Z" fill="#5da87f" />
                    <path d="M992 722 H1078 L1064 814 H1006 Z" fill="#f9fcff" stroke="#dbe7f5" stroke-width="3" />
                    <rect x="982" y="716" width="106" height="18" rx="9" fill="#ffffff" stroke="#dbe7f5" stroke-width="3" />
                </g>

                <!-- Laptop -->
                <g>
                    <!-- Base / Keyboard deck -->
                    <polygon points="468,760 1004,724 1062,792 430,836" fill="url(#loginLaptopBody)" filter="url(#loginSoftShadow)" />
                    <polygon points="430,836 1062,792 1062,814 430,860" fill="#8c9bad" />
                    <polygon points="520,770 944,742 986,788 474,818" fill="#1e293b" opacity="0.9" />
                    <!-- Keyboard keys suggestion -->
                    <g stroke="#4b5b70" stroke-width="2" opacity="0.7">
                        <line x1="520" y1="777" x2="956" y2="748" />
                        <line x1="504" y1="789" x2="972" y2="759" />
                        <line x1="488" y1="801" x2="986" y2="771" />
                    </g>
                    <!-- Trackpad -->
                    <polygon points="706,792 834,783 850,805 718,815" fill="#d9e2ec" opacity="0.85" />

                    <!-- Screen -->
                    <path d="M585 486 L 890 466 L 916 727 L 602 752 Z" fill="#0f172a" stroke="#1e293b" stroke-width="4" stroke-linejoin="round" filter="url(#loginSoftShadow)" />
                    <path d="M601 504 L 876 486 L 899 709 L 617 732 Z" fill="url(#loginScreen)" />

                    <!-- Screen Content: TELAS Logo -->
                    <g transform="translate(708 548) scale(0.92)">
                        <path d="M32 4 L56 18 L32 32 L8 18 Z" fill="#3b9eff" />
                        <path d="M8 18 L32 32 L32 60 L8 46 Z" fill="#1d78e8" />
                        <path d="M56 18 L32 32 L32 60 L56 46 Z" fill="#0c52b8" />
                        <path d="M32 4 V32 M8 18 L32 32 L56 18" stroke="#ffffff" stroke-width="2.4" fill="none" opacity="0.92" />
                    </g>
                    <text x="748" y="678" text-anchor="middle" fill="#ffffff" font-family="Inter, sans-serif" font-size="42" font-weight="900" letter-spacing="1.5" transform="rotate(-4 748 678)">TELAS</text>
                    <text x="748" y="704" text-anchor="middle" fill="#dbeafe" font-family="Inter, sans-serif" font-size="16" font-weight="600" letter-spacing="0.6" transform="rotate(-4 748 704)">Asset Management</text>
                </g>

                <!-- Soft left readability wash -->
                <rect width="1600" height="900" fill="url(#loginLeftFade)" />
            </svg>
        </div>

        <!-- Page Content -->
        <div class="relative z-10 mx-auto flex min-h-screen w-full max-w-[1580px] flex-col px-6 py-6 sm:px-10 lg:px-14 lg:py-7">
            <main class="grid flex-1 grid-cols-1 items-center gap-10 py-6 lg:grid-cols-[minmax(0,1fr)_minmax(390px,460px)] lg:gap-6 lg:py-2">
                <!-- Left Intro Column -->
                <section class="mx-auto w-full max-w-[560px] lg:mx-0">
                    <!-- Brand -->
                    <div class="flex items-center gap-4">
                        <img src="{{ asset('images/logo-sekolah.svg') }}" alt="Logo Sekolah" class="h-14 w-14 sm:h-16 sm:w-16 drop-shadow-sm object-contain" />
                        <div class="leading-none">
                            <div class="text-[34px] font-black tracking-tight text-[#0b3a80] sm:text-[38px]">TELAS</div>
                            <div class="mt-1 text-sm font-semibold tracking-tight text-[#0b3a80] sm:text-base">Asset Management</div>
                        </div>
                    </div>

                    <!-- Headline -->
                    <div class="mt-7 sm:mt-9">
                        <p class="text-[30px] font-black leading-tight tracking-tight text-[#0b2a5b] sm:text-[38px] lg:text-[42px]">
                            Selamat Datang di
                        </p>
                        <h1 class="mt-1 text-[76px] font-black leading-[0.9] tracking-[-0.04em] text-[#0b3a80] sm:text-[96px] lg:text-[112px]">
                            TELAS
                        </h1>
                        <h2 class="mt-4 text-xl font-extrabold tracking-tight text-[#0b2a5b] sm:text-2xl">
                            Sistem Manajemen Aset Sekolah
                        </h2>
                        <p class="mt-3 max-w-[500px] text-sm font-medium leading-relaxed text-[#17335f] sm:text-[15px]">
                            Kelola aset sekolah dengan lebih mudah, terstruktur, dan efisien dalam satu sistem.
                        </p>
                        <div class="mt-4 h-1.5 w-20 rounded-full bg-[#1463d6]"></div>
                    </div>

                    <!-- Feature Highlights -->
                    <div class="mt-7 grid max-w-[520px] grid-cols-1 gap-3.5 min-[440px]:grid-cols-2 sm:mt-8">
                        <div class="flex items-center gap-3 rounded-2xl border border-white/80 bg-white/55 px-5 py-3.5 shadow-[0_8px_24px_rgba(20,80,170,0.08)] backdrop-blur-sm">
                            <svg class="h-6 w-6 flex-shrink-0 text-[#1463d6]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="12" rx="2" />
                                <path d="M2 20h20M8 16l-1 4M16 16l1 4" />
                            </svg>
                            <span class="text-[13px] font-bold leading-snug text-[#0b2a5b] sm:text-sm">Pengelolaan<br>Aset Digital</span>
                        </div>
                        <div class="flex items-center gap-3 rounded-2xl border border-white/80 bg-white/55 px-5 py-3.5 shadow-[0_8px_24px_rgba(20,80,170,0.08)] backdrop-blur-sm">
                            <svg class="h-6 w-6 flex-shrink-0 text-[#16835b]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 3l7 3v5c0 4.6-3 8.2-7 10-4-1.8-7-5.4-7-10V6l7-3z" />
                                <path d="M9 12l2 2 4-4" />
                            </svg>
                            <span class="text-[13px] font-bold leading-snug text-[#0b2a5b] sm:text-sm">Data Aman<br>&amp; Terpercaya</span>
                        </div>
                        <div class="flex items-center gap-3 rounded-2xl border border-white/80 bg-white/55 px-5 py-3.5 shadow-[0_8px_24px_rgba(20,80,170,0.08)] backdrop-blur-sm">
                            <svg class="h-6 w-6 flex-shrink-0 text-[#1463d6]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 20V10M10 20V4M16 20v-7M22 20H2" />
                                <path d="M17 7l4-4m0 0h-3m3 0v3" />
                            </svg>
                            <span class="text-[13px] font-bold leading-snug text-[#0b2a5b] sm:text-sm">Laporan Lengkap<br>&amp; Real-Time</span>
                        </div>
                        <div class="flex items-center gap-3 rounded-2xl border border-white/80 bg-white/55 px-5 py-3.5 shadow-[0_8px_24px_rgba(20,80,170,0.08)] backdrop-blur-sm">
                            <svg class="h-6 w-6 flex-shrink-0 text-[#1463d6]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M13 2L4 14h7l-1 8 9-12h-7l1-8z" />
                            </svg>
                            <span class="text-[13px] font-bold leading-snug text-[#0b2a5b] sm:text-sm">Akses Cepat<br>&amp; Mudah</span>
                        </div>
                    </div>
                </section>

                <!-- Right Login Card -->
                <section class="w-full">
                    <div class="login-float relative mx-auto w-full max-w-[460px] rounded-[28px] bg-white px-7 py-8 shadow-[0_28px_80px_rgba(11,58,130,0.22)] ring-1 ring-[#dbe9fb] sm:px-9 sm:py-10 lg:mx-0 lg:ml-auto">
                        <!-- User Avatar Badge -->
                        <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-[#eef5ff]">
                            <svg class="h-10 w-10 text-[#0b4a9c]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5C15 14.17 10.33 13 8 13zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z" />
                            </svg>
                        </div>

                        <div class="mt-5 text-center">
                            <h2 class="text-[30px] font-extrabold tracking-tight text-[#0b2a5b] sm:text-[34px]">
                                Login ke TELAS
                            </h2>
                            <p class="mt-1.5 text-sm font-medium text-slate-500 sm:text-[15px]">
                                Masuk untuk mengakses sistem
                            </p>
                        </div>

                        <x-auth-session-status class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700" :status="session('status')" />

                        <form method="POST" action="{{ route('login') }}" class="mt-7 space-y-4">
                            @csrf

                            <!-- Email / Username -->
                            <div>
                                <label for="email" class="sr-only">Username</label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M12 12a4.5 4.5 0 100-9 4.5 4.5 0 000 9zm0 2c-4.2 0-7.5 2.1-7.5 4.8V20h15v-1.2c0-2.7-3.3-4.8-7.5-4.8z" />
                                        </svg>
                                    </span>
                                    <input id="email"
                                           type="email"
                                           name="email"
                                           value="{{ old('email') }}"
                                           required
                                           autofocus
                                           autocomplete="username"
                                           placeholder="Username"
                                           class="h-[56px] w-full rounded-2xl border border-slate-300 bg-white pl-12 pr-4 text-[15px] font-medium text-slate-800 placeholder-slate-400 shadow-sm transition focus:border-[#0b4a9c] focus:outline-none focus:ring-4 focus:ring-blue-500/10 @error('email') border-rose-400 focus:border-rose-500 focus:ring-rose-500/10 @enderror" />
                                </div>
                                @error('email')
                                    <p class="mt-1.5 pl-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div x-data="{ showPassword: false }">
                                <label for="password" class="sr-only">Password</label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="5" y="11" width="14" height="10" rx="2" />
                                            <path d="M8 11V8a4 4 0 118 0v3" />
                                        </svg>
                                    </span>
                                    <input :type="showPassword ? 'text' : 'password'"
                                           id="password"
                                           name="password"
                                           required
                                           autocomplete="current-password"
                                           placeholder="Password"
                                           class="h-[56px] w-full rounded-2xl border border-slate-300 bg-white pl-12 pr-12 text-[15px] font-medium text-slate-800 placeholder-slate-400 shadow-sm transition focus:border-[#0b4a9c] focus:outline-none focus:ring-4 focus:ring-blue-500/10 @error('password') border-rose-400 focus:border-rose-500 focus:ring-rose-500/10 @enderror" />

                                    <button type="button"
                                            @click="showPassword = !showPassword"
                                            class="absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400 transition hover:text-[#0b4a9c] focus:outline-none"
                                            title="Lihat password"
                                            aria-label="Lihat password">
                                        <svg x-show="!showPassword" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M12 5c-5.1 0-9.3 3.1-11 7 1.7 3.9 5.9 7 11 7s9.3-3.1 11-7c-1.7-3.9-5.9-7-11-7zm0 11.5A4.5 4.5 0 1112 7.5a4.5 4.5 0 010 9zm0-2.2a2.3 2.3 0 100-4.6 2.3 2.3 0 000 4.6z" />
                                            <path d="M3.3 4.2l16.4 15.4-1.1 1.2L2.2 5.4z" />
                                        </svg>
                                        <svg x-show="showPassword" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M12 5c-5.1 0-9.3 3.1-11 7 1.7 3.9 5.9 7 11 7s9.3-3.1 11-7c-1.7-3.9-5.9-7-11-7zm0 11.5A4.5 4.5 0 1112 7.5a4.5 4.5 0 010 9zm0-2.2a2.3 2.3 0 100-4.6 2.3 2.3 0 000 4.6z" />
                                        </svg>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="mt-1.5 pl-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                                @enderror

                                <div class="mt-2.5 flex items-center justify-between px-1">
                                    <label for="remember_me" class="inline-flex cursor-pointer select-none items-center">
                                        <input id="remember_me"
                                               type="checkbox"
                                               name="remember"
                                               class="h-4 w-4 rounded border-slate-300 text-[#0b4a9c] focus:ring-[#0b4a9c]/30">
                                        <span class="ms-2 text-xs font-medium text-slate-500">Ingat saya</span>
                                    </label>
                                    @if (Route::has('password.request'))
                                        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#0b4a9c] transition hover:text-[#1463d6] hover:underline">
                                            Lupa password?
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit"
                                    class="mt-1 flex h-[56px] w-full items-center justify-center gap-2.5 rounded-2xl bg-[#0b4a9c] px-6 text-base font-bold tracking-wide text-white shadow-lg shadow-blue-900/20 transition hover:bg-[#0a3f87] active:scale-[0.99]">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M10 17l5-5-5-5" />
                                    <path d="M15 12H3" />
                                    <path d="M15 4h4a2 2 0 012 2v12a2 2 0 01-2 2h-4" />
                                </svg>
                                <span>Login</span>
                            </button>

                            <!-- Divider -->
                            <div class="flex items-center gap-4 py-1">
                                <span class="h-px flex-1 bg-slate-200"></span>
                                <span class="text-sm font-medium text-slate-500">atau</span>
                                <span class="h-px flex-1 bg-slate-200"></span>
                            </div>

                            <!-- Info Notice -->
                            <div class="flex items-start gap-3 rounded-2xl bg-[#eef5ff] px-5 py-4 text-[13px] font-medium leading-relaxed text-[#17335f]">
                                <svg class="mt-0.5 h-5 w-5 flex-shrink-0 text-[#1463d6]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 11v5M12 8h.01" />
                                </svg>
                                <span>Pastikan Anda menggunakan akun yang terdaftar di sistem.</span>
                            </div>

                            <!-- Secondary Links -->
                            <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-1.5 pt-1 text-xs font-medium text-slate-500">
                                <span>
                                    Belum punya akun?
                                    <a href="{{ route('register') }}" class="font-bold text-[#0b4a9c] hover:underline">Daftar sekarang</a>
                                </span>
                                <span class="hidden text-slate-300 sm:inline">•</span>
                                <a href="{{ route('borrowings.catalog') }}" class="font-semibold text-[#0b4a9c] hover:underline">Cek Katalog Aset Publik</a>
                            </div>
                        </form>
                    </div>
                </section>
            </main>

            <!-- Footer -->
            <footer class="relative z-10 flex flex-col items-center justify-between gap-2 pt-4 text-[11px] font-semibold sm:text-xs md:flex-row">
                <div class="flex items-center gap-2 text-[#0b3a80]">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3l7 3v5c0 4.6-3 8.2-7 10-4-1.8-7-5.4-7-10V6l7-3z" />
                        <path d="M9 12l2 2 4-4" />
                    </svg>
                    <span class="tracking-wide">TELAS | Trust • Manage • Optimize</span>
                </div>
                <p class="text-[#0b3a80]/85">
                    &copy; {{ date('Y') }} TELAS Asset Management. All rights reserved.
                </p>
            </footer>
        </div>
    </div>
</x-login-layout>
