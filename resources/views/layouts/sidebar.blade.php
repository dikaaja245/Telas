<aside class="fixed inset-y-0 left-0 z-50 w-64 m-4 rounded-3xl bg-gradient-to-b from-[#1E88E5] to-[#1565C0] text-white shadow-2xl shadow-blue-500/30 transform transition-all duration-300 ease-in-out md:static md:inset-auto flex flex-col justify-between" :class="sidebarOpen ? 'translate-x-0 opacity-100' : '-translate-x-full opacity-0'">
    <div class="p-6">
        <!-- 1. Logo + Nama: TELAS SEKOLAH -->
        <div class="flex items-center gap-3 px-2 mb-8 cursor-pointer group" @click="sidebarOpen = !sidebarOpen">
            <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center border border-white/40 shadow-lg group-hover:scale-105 transition-transform duration-300">
                <img src="{{ asset('images/logo-sekolah.svg') }}" alt="Logo" class="w-8 h-8 object-contain">
            </div>
            <div>
                <h1 class="text-xs font-bold opacity-80 uppercase tracking-widest">TELAS</h1>
                <h2 class="text-xl font-black tracking-tighter text-white">SEKOLAH</h2>
            </div>
        </div>

        <div class="space-y-2">
            @php
                $user = auth()->user();
                $hasCompletedProfile = $user ? (!empty($user->identifier_number) && !empty($user->kelas) && !empty($user->jurusan)) : false;
                $isAdmin = $user ? ($user->role === 'admin') : false;
            @endphp

            @if(!$isAdmin)
                <!-- 2. Lengkapi Identitas -->
                <x-sidebar-link :href="route('profile.identity.edit')" :active="request()->routeIs('profile.identity.edit')">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Lengkapi Identitas
                </x-sidebar-link>
            @endif

            @if(auth()->check())
                @if($hasCompletedProfile || $isAdmin)
                    <!-- 3. Dashboard -->
                    <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Dashboard
                    </x-sidebar-link>

                    <!-- 4. Katalog Aset -->
                    <x-sidebar-link :href="route('borrowings.catalog')" :active="request()->routeIs('borrowings.catalog')">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        Katalog Aset
                    </x-sidebar-link>

                    @if(!$isAdmin)
                        <!-- 5. Peminjaman -->
                        <x-sidebar-link :href="route('borrowings.index')" :active="request()->routeIs('borrowings.index')">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                            Peminjaman
                        </x-sidebar-link>
                    @endif
                @endif
            @else
                <a href="{{ route('borrowings.catalog') }}" class="flex items-center px-4 py-3 text-sm font-bold rounded-2xl transition hover:bg-white/10 text-blue-50 hover:text-white">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    Katalog Aset
                </a>
            @endif

            @if($isAdmin)
                <div class="flex items-center gap-2 pt-6 pb-2 px-4 text-xs font-bold text-white/60 uppercase tracking-widest">
                    <span class="h-px w-full bg-white/20"></span>
                    <span>Manajemen Admin</span>
                    <span class="h-px w-full bg-white/20"></span>
                </div>

                <x-sidebar-link :href="route('admin.assets.index')" :active="request()->routeIs('admin.assets.*')">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    Kelola Aset
                </x-sidebar-link>
                <x-sidebar-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.5 0 1 .2 1.4.6l7 7c.8.8.8 2 0 2.8l-7 7c-.4.4-.9.6-1.4.6H7a2 2 0 01-2-2V5a2 2 0 012-2z"/></svg>
                    Kategori
                </x-sidebar-link>
                <x-sidebar-link :href="route('admin.maintenance.index')" :active="request()->routeIs('admin.maintenance.*')">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                    Perbaikan
                </x-sidebar-link>
                <x-sidebar-link :href="route('reports.index')" :active="request()->routeIs('reports.index')">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Laporan
                </x-sidebar-link>
            @endif
        </div>
    </div>

    @if(auth()->check())
    <div class="p-4 m-4 bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 flex items-center justify-between">
        <div class="flex items-center gap-3 overflow-hidden">
            <div class="w-9 h-9 rounded-full bg-white text-blue-700 font-extrabold flex items-center justify-center flex-shrink-0 shadow-sm">
                {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
            </div>
            <div class="truncate">
                <div class="text-xs font-bold text-white truncate">{{ Auth::user()->name ?? 'Admin' }}</div>
                <div class="text-[10px] text-blue-100 truncate opacity-80">{{ Auth::user()->identifier_number ?? Auth::user()->email }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" title="Keluar" class="p-2 text-white/80 hover:text-white hover:bg-white/20 rounded-xl transition flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
            </button>
        </form>
    </div>
    @endif
</aside>
