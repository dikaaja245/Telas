<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Lengkapi Identitas Peminjam
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="max-w-xl">
                        <header>
                            <h2 class="text-lg font-medium text-gray-900">
                                Informasi Profil & Akademik
                            </h2>
                            <p class="mt-1 text-sm text-gray-600">
                                Pastikan Nama, NISN/NIP, Kelas, dan Jurusan Anda sudah benar sebelum melakukan peminjaman.
                            </p>
                        </header>

                        @if (session('status') === 'profile-updated')
                            <div class="mt-4 p-2 bg-green-100 text-green-700 rounded text-sm font-medium">
                                Identitas berhasil diperbarui.
                            </div>
                        @endif

                        <form method="post" action="{{ route('profile.identity.update') }}" class="mt-6 space-y-6">
                            @csrf
                            @method('patch')

                            <div>
                                <x-input-label for="name" :value="__('Nama Lengkap')" />
                                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', auth()->user()->name)" required autofocus />
                                <x-input-error class="mt-2" :messages="$errors->get('name')" />
                            </div>

                            <div>
                                <x-input-label for="identifier_number" :value="__('NISN / NIP')" />
                                <x-text-input id="identifier_number" name="identifier_number" type="text" class="mt-1 block w-full" :value="old('identifier_number', auth()->user()->identifier_number)" required />
                                <x-input-error class="mt-2" :messages="$errors->get('identifier_number')" />
                            </div>

                            <div>
                                <x-input-label for="kelas" :value="__('Kelas')" />
                                <x-text-input id="kelas" name="kelas" type="text" class="mt-1 block w-full" :value="old('kelas', auth()->user()->kelas)" placeholder="Contoh: XII TKJ 1" required />
                                <x-input-error class="mt-2" :messages="$errors->get('kelas')" />
                            </div>

                            <div>
                                <x-input-label for="jurusan" :value="__('Jurusan')" />
                                <x-text-input id="jurusan" name="jurusan" type="text" class="mt-1 block w-full" :value="old('jurusan', auth()->user()->jurusan)" placeholder="Contoh: Teknik Komputer & Jaringan" required />
                                <x-input-error class="mt-2" :messages="$errors->get('jurusan')" />
                            </div>

                            <div class="flex items-center gap-4">
                                <x-primary-button>Simpan Perubahan</x-primary-button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
