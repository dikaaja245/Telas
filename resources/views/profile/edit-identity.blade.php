<x-app-layout :hideSidebar="true">
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <span class="text-[10px] font-black text-violet-300 bg-violet-500/10 border border-violet-500/25 px-3 py-1 rounded-full uppercase tracking-widest w-fit">Account Center</span>
            <h1 class="text-2xl font-black text-white tracking-tight">Lengkapi Identitas</h1>
            <p class="text-sm text-slate-400">Verifikasi & lengkapi data profil untuk administrasi peminjaman aset sekolah.</p>
        </div>
    </x-slot>

    <div class="py-6 max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
        @php
            $user = auth()->user();
            $isComplete = !empty($user->identifier_number) && !empty($user->kelas) && !empty($user->jurusan);
        @endphp

        @unless($isComplete)
            <div class="mb-6 p-5 bg-violet-500/10 border border-violet-500/25 text-violet-200 rounded-3xl shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-violet-500/20 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-violet-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div>
                    <h4 class="font-black text-sm">Lengkapi Identitas Anda</h4>
                    <p class="text-xs text-violet-200/80 leading-relaxed mt-0.5">Satu langkah lagi! Isi data di bawah untuk membuka akses penuh ke Katalog Aset & Peminjaman.</p>
                </div>
            </div>
        @endunless

        @if (session('status') === 'profile-updated')
            <div class="mb-6 p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-300 rounded-3xl text-xs font-bold shadow-sm flex items-center gap-3">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>Identitas berhasil disimpan! Selamat datang kembali.</span>
            </div>
        @endif

        <!-- Compact Card Container -->
        <div class="bg-slate-900 rounded-3xl shadow-xl border border-slate-800 overflow-hidden p-6 sm:p-8">
            <!-- User Profile Header -->
            <div class="bg-slate-800/40 dark:bg-slate-800/60 -mx-6 -mt-6 sm:-mx-8 sm:-mt-8 p-6 sm:p-8 text-center mb-8 border-b border-slate-700/60">
                @php
                    $displayName = $isComplete ? $user->name : 'Profil Anda';
                @endphp
                <div class="w-20 h-20 rounded-2xl bg-slate-800 border border-slate-700 text-violet-400 dark:text-violet-300 font-black text-3xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                    {{ substr($user->name, 0, 1) }}
                </div>
                <h3 class="text-xl font-extrabold text-white dark:text-white">{{ $displayName }}</h3>
                <p class="text-xs text-slate-300 dark:text-slate-400 mt-1">Sistem Administrasi Inventaris Sekolah</p>
            </div>

            <!-- Stacked Compact Form -->
            <form method="post" action="{{ route('profile.identity.update') }}" class="space-y-5">
                @csrf
                @method('patch')

                <!-- Nama Lengkap -->
                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-slate-700 dark:text-slate-300 uppercase tracking-widest">Nama Lengkap</label>
                    <div class="relative">
                        <input type="text" name="name" value="{{ old('name', session('identity_completed') ? $user->name : '') }}" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-xs font-semibold text-white focus:outline-none focus:border-violet-500 transition shadow-inner" required />
                    </div>
                </div>

                <!-- NISN / NIP -->
                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-slate-700 dark:text-slate-300 uppercase tracking-widest">NISN / NIP</label>
                    <div class="relative">
                        <input type="text" name="identifier_number" value="{{ old('identifier_number', session('identity_completed') ? $user->identifier_number : '') }}" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-xs font-semibold text-white focus:outline-none focus:border-violet-500 transition shadow-inner" placeholder="Contoh: 0058291823" required />
                    </div>
                </div>

                <!-- Kelas -->
                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-slate-700 dark:text-slate-300 uppercase tracking-widest">Kelas</label>
                    <div class="relative">
                        <input type="text" name="kelas" value="{{ old('kelas', session('identity_completed') ? $user->kelas : '') }}" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-xs font-semibold text-white focus:outline-none focus:border-violet-500 transition shadow-inner" placeholder="Contoh: XII TKJ 1" required />
                    </div>
                </div>

                <!-- Jurusan -->
                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-slate-700 dark:text-slate-300 uppercase tracking-widest">Jurusan</label>
                    <div class="relative">
                        <input type="text" name="jurusan" value="{{ old('jurusan', session('identity_completed') ? $user->jurusan : '') }}" class="w-full bg-slate-950 border border-slate-700 rounded-xl px-4 py-3 text-xs font-semibold text-white focus:outline-none focus:border-violet-500 transition shadow-inner" placeholder="Contoh: Teknik Komputer & Jaringan" required />
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-4">
                    <button type="submit" class="w-full py-4 bg-gradient-to-r from-blue-500 to-violet-600 hover:from-blue-400 hover:to-violet-500 text-white font-black text-xs tracking-widest uppercase rounded-2xl shadow-xl shadow-violet-600/25 transition-all flex items-center justify-center gap-2">
                        <span>Simpan Identitas</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>