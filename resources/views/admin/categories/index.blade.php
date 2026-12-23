<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <span class="text-[10px] font-black text-amber-400 bg-amber-500/10 border border-amber-500/20 px-3 py-1 rounded-full uppercase tracking-widest w-fit">Category Management</span>
            <h1 class="text-2xl font-black text-white tracking-tight">Manajemen Kategori</h1>
            <p class="text-sm text-slate-400">Kelola kategori aset dan peralatan sekolah.</p>
        </div>
    </x-slot>

    <div class="space-y-8">
        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-300 px-6 py-4 rounded-2xl font-bold flex items-center space-x-3">
                <span>✨</span><span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-rose-500/10 border border-rose-500/20 text-rose-300 px-6 py-4 rounded-2xl space-y-1">
                @foreach($errors->all() as $error)
                    <div class="font-bold text-sm">• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- Tambah Kategori Baru -->
        <div class="bg-slate-900 p-8 rounded-3xl shadow-xl border border-slate-800">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center border border-amber-500/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </div>
                <h3 class="text-xl font-black text-white">Tambah Kategori Baru</h3>
            </div>
            
            <form action="{{ route('admin.categories.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @csrf
                <div class="relative">
                    <input type="text" name="name" placeholder="Nama Kategori (Contoh: Printer)" class="w-full bg-slate-950 border border-slate-700 rounded-2xl px-4 py-3 text-sm font-semibold text-white focus:outline-none focus:border-amber-500 transition shadow-inner" required>
                </div>
                <div class="relative">
                    <input type="text" name="description" placeholder="Deskripsi singkat (opsional)" class="w-full bg-slate-950 border border-slate-700 rounded-2xl px-4 py-3 text-sm font-semibold text-white focus:outline-none focus:border-amber-500 transition shadow-inner">
                </div>
                <button type="submit" class="bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-slate-950 px-6 py-3 rounded-2xl font-black text-xs uppercase tracking-widest flex items-center justify-center gap-2 shadow-lg shadow-amber-500/20 transition">
                    <span>+ Tambah Kategori</span>
                </button>
            </form>
        </div>

        <!-- Daftar Kategori -->
        <div class="bg-slate-900 p-8 rounded-3xl shadow-xl border border-slate-800">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center border border-blue-500/20">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </div>
                    <h3 class="text-xl font-black text-white">Daftar Kategori</h3>
                </div>
                <span class="text-xs font-bold text-amber-400 bg-amber-500/10 border border-amber-500/20 px-3 py-1.5 rounded-full">{{ $categories->count() }} Kategori</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($categories as $cat)
                    <div class="bg-slate-950 border border-slate-800 p-6 rounded-3xl shadow-md hover:border-amber-500/30 transition flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-start mb-3">
                                <span class="text-[10px] font-mono font-bold bg-slate-900 text-slate-400 px-3 py-1 rounded-xl border border-slate-800">ID: {{ $cat->id }}</span>
                                <span class="text-xs font-bold text-amber-400 bg-amber-500/10 border border-amber-500/20 px-2.5 py-1 rounded-xl">{{ $cat->assets_count ?? $cat->assets()->count() }} Aset</span>
                            </div>
                            <h4 class="font-black text-white text-base mb-1">{{ $cat->name }}</h4>
                            @if($cat->description)
                                <p class="text-xs text-slate-400 leading-relaxed">{{ $cat->description }}</p>
                            @endif
                        </div>
                        <div class="mt-6 pt-4 border-t border-slate-800">
                            <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full bg-slate-900 border border-rose-500/30 text-rose-400 hover:bg-rose-500 hover:text-slate-950 py-2.5 rounded-xl text-xs font-black uppercase tracking-wider transition">
                                    Hapus Kategori
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
                @if($categories->isEmpty())
                    <p class="col-span-full text-center text-slate-500 py-10 font-medium italic">Belum ada kategori yang ditambahkan.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
