<x-guest-layout>
    <div class="flex flex-col items-center">
        <!-- Main Login Card with Catalog Link inside/beside -->
        <div class="relative w-full max-w-[440px] bg-white rounded-[32px] sm:rounded-[36px] shadow-2xl shadow-blue-950/20 p-7 sm:p-9 border border-blue-100/80">
            
            <!-- Top Line Accent behind Badge -->
            <div class="absolute top-0 left-12 right-12 h-[2px] bg-blue-200/80 -z-0"></div>

            <!-- Top Floating Circular Icon Badge -->
            <div class="absolute -top-7 left-1/2 -translate-x-1/2 w-14 h-14 bg-gradient-to-b from-[#0066FF] to-[#003B94] rounded-full flex items-center justify-center text-white shadow-lg shadow-blue-600/30 border-4 border-white z-10">
                <!-- Computer / Laptop with Gear Icon -->
                <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="3" y="4" width="18" height="12" rx="2" stroke="currentColor" stroke-width="2"/>
                    <path d="M2 19H22" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <path d="M10 16H14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <!-- Gear inside screen -->
                    <circle cx="12" cy="10" r="2" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M12 7V8M12 12V13M9 10H10M14 10H15M9.88 7.88L10.58 8.58M13.42 11.42L14.12 12.12M14.12 7.88L13.42 8.58M10.58 11.42L9.88 12.12" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
                </svg>
            </div>

            <!-- Card Header Title & Subtitle -->
            <div class="mt-4 text-center">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0C3E7C] tracking-tight">
                    Selamat Datang Kembali!
                </h1>
                <p class="text-xs sm:text-sm text-gray-600 font-medium mt-2 leading-relaxed max-w-[280px] mx-auto">
                    Silakan masuk ke akun <span class="text-[#0052CC] font-semibold">TELAS Sekolah</span> Anda untuk melanjutkan akses ke sistem.
                </p>
            </div>

            <!-- Session Status Alert -->
            <x-auth-session-status class="mt-4 mb-2" :status="session('status')" />

            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                @csrf

                <!-- Email Input Field -->
                <div>
                    <div class="flex items-center gap-2 mb-1.5">
                        <span class="w-6 h-6 rounded-md bg-[#0052CC] text-white flex items-center justify-center shadow-xs">
                            <!-- Envelope / Mail Icon -->
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </span>
                        <label for="email" class="text-sm font-bold text-[#0C3E7C]">Email</label>
                    </div>
                    <input id="email" 
                           type="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           autofocus 
                           autocomplete="username" 
                           placeholder="Masukkan Email Anda" 
                           class="w-full px-5 py-3.5 rounded-full border border-gray-300/80 bg-gray-50/50 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:border-[#0052CC] focus:bg-white focus:ring-4 focus:ring-blue-100 transition shadow-xs font-medium" />
                    <x-input-error :messages="$errors->get('email')" class="mt-1.5 ml-4" />
                </div>

                <!-- Password Input Field -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-md bg-[#0052CC] text-white flex items-center justify-center shadow-xs">
                                <!-- Lock Icon -->
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </span>
                            <label for="password" class="text-sm font-bold text-[#0C3E7C]">Password</label>
                        </div>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#0052CC] hover:text-blue-800 transition">
                                Lupa password?
                            </a>
                        @endif
                    </div>

                    <!-- Input wrapper with password visibility toggle -->
                    <div class="relative w-full" x-data="{ show: false }">
                        <input :type="show ? 'text' : 'password'" 
                               id="password" 
                               name="password" 
                               required 
                               autocomplete="current-password" 
                               placeholder="••••••••" 
                               class="w-full px-5 py-3.5 pr-12 rounded-full border border-gray-300/80 bg-gray-50/50 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:border-[#0052CC] focus:bg-white focus:ring-4 focus:ring-blue-100 transition shadow-xs font-medium" />
                        
                        <!-- Toggle Password Button -->
                        <button type="button" 
                                @click="show = !show" 
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-blue-500 hover:text-blue-700 focus:outline-none p-1 transition"
                                title="Lihat password">
                            <!-- Eye Open Icon -->
                            <svg x-show="!show" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <!-- Eye Slash / Off Icon -->
                            <svg x-show="show" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858-5.908A8.962 8.962 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21M3 3l18 18"></path>
                            </svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1.5 ml-4" />
                </div>

                <!-- Remember Me Checkbox -->
                <div class="flex items-center pt-1">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                        <input id="remember_me" 
                               type="checkbox" 
                               name="remember" 
                               class="w-4 h-4 text-[#0052CC] border-gray-300 rounded focus:ring-[#0052CC] shadow-xs">
                        <span class="ms-2.5 text-xs sm:text-sm font-semibold text-gray-600">Ingat saya</span>
                    </label>
                </div>

                <!-- MASUK Submit Button -->
                <div class="pt-2 space-y-3">
                    <button type="submit" 
                            class="w-full py-3.5 px-6 rounded-full bg-gradient-to-r from-[#0052CC] via-[#0047BA] to-[#0A3B7D] hover:from-[#0047BA] hover:to-[#052759] text-white font-bold text-sm tracking-wider shadow-lg shadow-blue-600/30 hover:shadow-blue-600/40 active:scale-[0.99] transition duration-200 flex items-center justify-center gap-2.5 uppercase">
                        <!-- Login Arrow Icon -->
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                        </svg>
                        <span>MASUK</span>
                    </button>

                    <!-- Catalog Button right beside/below login button for students -->
                    <a href="{{ route('borrowings.catalog') }}" 
                       class="w-full py-3.5 px-6 rounded-full bg-white hover:bg-blue-50 text-[#0052CC] border-2 border-[#0052CC] font-bold text-sm tracking-wider shadow-md hover:shadow-lg active:scale-[0.99] transition duration-200 flex items-center justify-center gap-2.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                        <span>CEK KATALOG ASET PUBLIK</span>
                    </a>
                </div>

                <!-- Register Link -->
                <div class="text-center pt-2">
                    <p class="text-xs sm:text-sm font-semibold text-gray-600">
                        Belum punya akun? 
                        <a href="{{ route('register') }}" class="text-[#0052CC] font-bold hover:underline">
                            Daftar sekarang
                        </a>
                    </p>
                </div>
            </form>
        </div>

        <!-- Feature Bar below Card -->
        <div class="mt-6 w-full max-w-[440px] bg-white/80 backdrop-blur-md rounded-2xl p-4 shadow-md border border-white/80 flex items-center justify-between text-xs font-bold text-[#0C3E7C]">
            <!-- Feature 1: Aman & Terpercaya -->
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-full bg-[#0052CC] text-white flex items-center justify-center shadow-xs flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </span>
                <span class="leading-tight">Aman<br>& Terpercaya</span>
            </div>

            <!-- Separator -->
            <div class="h-7 w-[1px] bg-blue-300/80"></div>

            <!-- Feature 2: Akses Cepat & Mudah -->
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-full bg-[#0052CC] text-white flex items-center justify-center shadow-xs flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </span>
                <span class="leading-tight">Akses Cepat<br>& Mudah</span>
            </div>

            <!-- Separator -->
            <div class="h-7 w-[1px] bg-blue-300/80"></div>

            <!-- Feature 3: Mendukung Pembelajaran -->
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-full bg-[#0052CC] text-white flex items-center justify-center shadow-xs flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </span>
                <span class="leading-tight">Mendukung<br>Pembelajaran</span>
            </div>
        </div>
    </div>
</x-guest-layout>