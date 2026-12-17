<aside id="app-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 m-4 rounded-2xl bg-[#FFFFFF] text-[#0F172A] border border-[#E2E8F0] shadow-sm transform transition-all duration-300 ease-in-out md:static md:inset-auto md:h-[calc(100vh-2rem)] md:overflow-y-auto md:translate-x-0 md:opacity-100 flex flex-col justify-between" :class="sidebarOpen ? 'translate-x-0 opacity-100' : '-translate-x-full opacity-0'">
    <div class="p-5 pt-8">
        <div class="space-y-1" @click="if ($event.target.closest('a')) sidebarOpen = false">
            @php
                $user = auth()->user();
                $hasCompletedProfile = $user ? (!empty($user->identifier_number) && !empty($user->kelas) && !empty($user->jurusan)) : false;
                $isAdmin = $user ? ($user->role === 'admin') : false;
            @endphp

            @if(!$isAdmin)
                <x-sidebar-link :href="route('profile.identity.edit')" :active="request()->routeIs('profile.identity.edit')">
                    Lengkapi Identitas
                </x-sidebar-link>
            @endif

            @if(auth()->check())
                @if($hasCompletedProfile || $isAdmin)
                    <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-sidebar-link>

                    <x-sidebar-link :href="route('borrowings.catalog')" :active="request()->routeIs('borrowings.catalog')">
                        Katalog Aset
                    </x-sidebar-link>

                    @if(!$isAdmin)
                        <x-sidebar-link :href="route('borrowings.index')" :active="request()->routeIs('borrowings.index')">
                            Peminjaman
                        </x-sidebar-link>
                    @endif
                @endif
            @else
                <a href="{{ route('borrowings.catalog') }}" class="flex items-center w-full px-3 py-2 text-xs font-bold text-[#0F172A] rounded-lg hover:bg-[#F8FAFC] transition duration-150 ease-in-out">
                    Katalog Aset
                </a>
            @endif

            @if($isAdmin)
                <div class="flex items-center gap-2 pt-6 pb-2 px-3 text-[10px] font-bold text-[#0F172A]/40 uppercase tracking-widest">
                    <span class="h-px flex-1 bg-[#E2E8F0]"></span>
                    <span>Manajemen</span>
                    <span class="h-px flex-1 bg-[#E2E8F0]"></span>
                </div>

                <x-sidebar-link :href="route('admin.assets.index')" :active="request()->routeIs('admin.assets.*')">
                    Kelola Aset
                </x-sidebar-link>
                <x-sidebar-link :href="route('admin.maintenance.index')" :active="request()->routeIs('admin.maintenance.*')">
                    Perbaikan
                </x-sidebar-link>
                <x-sidebar-link :href="route('reports.index')" :active="request()->routeIs('reports.index')">
                    Laporan
                </x-sidebar-link>
            @endif
        </div>
    </div>

    @if(auth()->check())
    <div class="p-4 m-4 bg-[#F8FAFC] rounded-xl border border-[#E2E8F0] flex items-center justify-between">
        <div class="flex items-center gap-3 overflow-hidden">
            <div class="w-9 h-9 rounded-lg bg-[#1E40AF] text-white font-bold flex items-center justify-center flex-shrink-0 text-xs">
                {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
            </div>
            <div class="truncate">
                <div class="text-xs font-bold text-[#0F172A] truncate">{{ Auth::user()->name ?? 'Admin' }}</div>
                <div class="text-[10px] text-[#0F172A]/50 truncate">{{ Auth::user()->identifier_number ?? Auth::user()->email }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" title="Keluar" class="p-2 text-[#0F172A]/40 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition flex-shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
            </button>
        </form>
    </div>
    @endif
</aside>
