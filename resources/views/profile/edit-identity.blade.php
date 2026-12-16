<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-xl text-gray-900 tracking-tight flex items-center gap-2.5">
            <span class="w-9 h-9 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center shadow-xs">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </span>
            Lengkapi Identitas
        </h2>
    </x-slot>

    <div class="py-6 max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
        @php
            $user = auth()->user();
            $isComplete = !empty($user->identifier_number) && !empty($user->kelas) && !empty($user->jurusan);
        @endphp

        @unless($isComplete)
            <div class="mb-4 p-4 bg-gradient-to-r from-amber-500 to-orange-600 text-white rounded-2xl shadow-md flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/20 backdrop-blur-md flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div>
                    <h4 class="font-bold text-sm">Lengkapi Identitas Anda</h4>
                    <p class="text-[11px] text-amber-100 leading-tight">Satu langkah lagi! Isi data di bawah untuk membuka akses penuh Katalog Aset & Peminjaman.</p>
                </div>
            </div>
        @endunless

        @if (session('status') === 'profile-updated')
            <div class="mb-4 p-3.5 bg-emerald-500 text-white rounded-2xl text-xs font-bold shadow-md flex items-center gap-2.5">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>Identitas berhasil disimpan! Selamat datang di sistem TELAS Sekolah.</span>
            </div>
        @endif

        <!-- Compact Card Container -->
        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden p-6 sm:p-8">
            <!-- User Profile Header -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 -mx-6 -mt-6 sm:-mx-8 sm:-mt-8 p-6 sm:p-8 text-center text-white mb-6">
                @php
                    $displayName = $isComplete ? $user->name : 'Profil Anda';
                    $words = explode(' ', $displayName);
                    $initials = strtoupper(substr($words[0], 0, 1));
                    if (count($words) > 1) {
                        $initials .= strtoupper(substr($words[1], 0, 1));
                    }
                @endphp
                <div class="w-20 h-20 rounded-2xl bg-white text-blue-600 font-black text-3xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-blue-900/20">
                    @if($isComplete)
                        {{ $initials }}
                    @else
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    @endif
                </div>
                <h3 class="text-xl font-extrabold">{{ $displayName }}</h3>
                <p class="text-xs text-blue-100 mt-1">Verifikasi & lengkapi data profil untuk administrasi peminjaman aset sekolah</p>
            </div>

            <!-- Stacked Compact Form -->
            <form method="post" action="{{ route('profile.identity.update') }}" class="space-y-4">
                @csrf
                @method('patch')

                <!-- Nama Lengkap -->
                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-gray-600 uppercase tracking-wide">Nama Lengkap</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </span>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full pl-10 pr-4 py-3 bg-gray-50/50 border border-gray-200 rounded-xl text-xs font-semibold text-gray-800 focus:outline-none focus:border-blue-500 focus:bg-white focus:ring-3 focus:ring-blue-100 transition shadow-xs" required />
                    </div>
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>

                <!-- NISN / NIP -->
                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-gray-600 uppercase tracking-wide">NISN / NIP</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                        </span>
                        <input type="text" name="identifier_number" value="{{ old('identifier_number', $user->identifier_number) }}" class="w-full pl-10 pr-4 py-3 bg-gray-50/50 border border-gray-200 rounded-xl text-xs font-semibold text-gray-800 focus:outline-none focus:border-blue-500 focus:bg-white focus:ring-3 focus:ring-blue-100 transition shadow-xs" placeholder="Contoh: 0058291823" required />
                    </div>
                    <x-input-error :messages="$errors->get('identifier_number')" class="mt-1" />
                </div>

                <!-- Kelas -->
                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-gray-600 uppercase tracking-wide">Kelas</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </span>
                        <input type="text" name="kelas" value="{{ old('kelas', $user->kelas) }}" class="w-full pl-10 pr-4 py-3 bg-gray-50/50 border border-gray-200 rounded-xl text-xs font-semibold text-gray-800 focus:outline-none focus:border-blue-500 focus:bg-white focus:ring-3 focus:ring-blue-100 transition shadow-xs" placeholder="Contoh: XII TKJ 1" required />
                    </div>
                    <x-input-error :messages="$errors->get('kelas')" class="mt-1" />
                </div>

                <!-- Jurusan -->
                <div class="space-y-1.5">
                    <label class="text-[11px] font-bold text-gray-600 uppercase tracking-wide">Jurusan</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </span>
                        <input type="text" name="jurusan" value="{{ old('jurusan', $user->jurusan) }}" class="w-full pl-10 pr-4 py-3 bg-gray-50/50 border border-gray-200 rounded-xl text-xs font-semibold text-gray-800 focus:outline-none focus:border-blue-500 focus:bg-white focus:ring-3 focus:ring-blue-100 transition shadow-xs" placeholder="Contoh: Teknik Komputer & Jaringan" required />
                    </div>
                    <x-input-error :messages="$errors->get('jurusan')" class="mt-1" />
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-extrabold text-xs tracking-wider uppercase rounded-xl shadow-lg shadow-blue-500/20 transition-all transform hover:scale-[1.01] active:scale-[0.99] flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Simpan Identitas</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>