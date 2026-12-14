<aside class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-gray-200 transform transition-transform duration-300 ease-in-out md:translate-x-0 md:static md:inset-auto flex flex-col justify-between" :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}">
    <div>
        <div class="h-16 flex items-center px-6 border-b border-gray-100 justify-between">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                <span class="bg-indigo-600 text-white font-bold px-3 py-1.5 rounded-lg text-lg shadow-md">TELAS</span>
                <span class="font-bold text-gray-800 text-sm">Sekolah</span>
            </a>
            <button @click="sidebarOpen = false" class="md:hidden text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="py-4 space-y-1">
            <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-sidebar-link>
            <x-sidebar-link :href="route('borrowings.catalog')" :active="request()->routeIs('borrowings.catalog')">
                {{ __('Katalog Aset') }}
            </x-sidebar-link>
            <x-sidebar-link :href="route('borrowings.index')" :active="request()->routeIs('borrowings.index')">
                {{ __('Peminjaman') }}
            </x-sidebar-link>
            <x-sidebar-link :href="route('profile.identity.edit')" :active="request()->routeIs('profile.identity.edit')">
                {{ __('Lengkapi Identitas') }}
            </x-sidebar-link>
            @if(auth()->check() && auth()->user()->role === 'admin')
                <div class="px-6 pt-6 pb-2 text-xs font-bold text-gray-400 uppercase tracking-wider">Manajemen Admin</div>
                <x-sidebar-link :href="route('admin.assets.index')" :active="request()->routeIs('admin.assets.*')">
                    {{ __('Kelola Aset') }}
                </x-sidebar-link>
                <x-sidebar-link :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')">
                    {{ __('Kategori') }}
                </x-sidebar-link>
                <x-sidebar-link :href="route('admin.maintenance.index')" :active="request()->routeIs('admin.maintenance.*')">
                    {{ __('Perbaikan') }}
                </x-sidebar-link>
                <x-sidebar-link :href="route('reports.index')" :active="request()->routeIs('reports.index')">
                    {{ __('Laporan') }}
                </x-sidebar-link>
            @endif
        </div>
    </div>

    <!-- User Profile / Footer in Sidebar -->
    <div class="p-4 border-t border-gray-100 bg-gray-50">
        <div class="flex items-center justify-between">
            <div class="truncate mr-2">
                <div class="text-xs font-bold text-gray-800 truncate">{{ Auth::user()->name }}</div>
                <div class="text-[10px] text-gray-500 truncate">{{ Auth::user()->identifier_number ?? Auth::user()->email }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Log Out" class="p-2 text-gray-400 hover:text-red-600 rounded-lg hover:bg-red-50 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </button>
            </form>
        </div>
    </div>
</aside>
