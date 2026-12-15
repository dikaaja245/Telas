<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Lengkapi Identitas') }}
        </h2>
    </x-slot>

    <!-- Wallpaper Cerah & Modern -->
    <div class="py-12 min-h-screen bg-gradient-to-tr from-sky-50 via-white to-indigo-50 relative overflow-hidden">
        <div class="absolute inset-0 opacity-30 bg-[radial-gradient(#e5e7eb_1px,transparent_1px)] [background-size:24px_24px]"></div>

        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="bg-white/80 backdrop-blur-xl shadow-2xl rounded-3xl border border-white/60 overflow-hidden">
                
                <!-- Header Gambar & Title -->
                <div class="h-40 bg-gradient-to-r from-blue-500 to-indigo-600 relative flex items-end p-8">
                    <div class="absolute -bottom-10 left-8">
                        <div class="w-24 h-24 rounded-2xl bg-white p-1.5 shadow-xl">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&size=256&background=3b82f6&color=fff" class="w-full h-full rounded-xl object-cover" alt="Profile">
                        </div>
                    </div>
                </div>

                <div class="pt-16 p-8">
                    <div class="mb-6">
                        <h3 class="text-2xl font-black text-gray-900">{{ auth()->user()->name }}</h3>
                        <p class="text-gray-500 text-sm">Update data profil untuk keperluan administrasi peminjaman.</p>
                    </div>

                    @if (session('status') === 'profile-updated')
                        <div class="mb-6 p-4 bg-emerald-50 text-emerald-800 rounded-2xl text-sm font-bold border border-emerald-100 shadow-sm">
                            ✨ Identitas berhasil diperbarui!
                        </div>
                    @endif

                    <!-- Form Vertikal (Struktur sebelumnya yang bersih & elegan) -->
                    <form method="post" action="{{ route('profile.identity.update') }}" class="space-y-5">
                        @csrf
                        @method('patch')

                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-500 uppercase tracking-wider ml-1">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" class="w-full bg-white border border-gray-200 rounded-2xl p-4 focus:border-blue-500 focus:ring-blue-500 transition shadow-inner" required />
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-500 uppercase tracking-wider ml-1">NISN / NIP</label>
                            <input type="text" name="identifier_number" value="{{ old('identifier_number', auth()->user()->identifier_number) }}" class="w-full bg-white border border-gray-200 rounded-2xl p-4 focus:border-blue-500 focus:ring-blue-500 transition shadow-inner" required />
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-500 uppercase tracking-wider ml-1">Kelas</label>
                            <input type="text" name="kelas" value="{{ old('kelas', auth()->user()->kelas) }}" class="w-full bg-white border border-gray-200 rounded-2xl p-4 focus:border-blue-500 focus:ring-blue-500 transition shadow-inner" placeholder="Contoh: XII TKJ 1" required />
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-500 uppercase tracking-wider ml-1">Jurusan</label>
                            <input type="text" name="jurusan" value="{{ old('jurusan', auth()->user()->jurusan) }}" class="w-full bg-white border border-gray-200 rounded-2xl p-4 focus:border-blue-500 focus:ring-blue-500 transition shadow-inner" placeholder="Contoh: Teknik Komputer & Jaringan" required />
                        </div>

                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-2xl shadow-xl shadow-blue-200 transition-all transform hover:scale-[1.01] mt-4">
                            Simpan Identitas
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
