<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            <!-- Header Section -->
            <div>
                <h1 class="text-3xl font-black text-gray-900 tracking-tight">Dashboard</h1>
                <p class="text-gray-500 font-medium mt-1">Selamat datang, {{ auth()->user()->name }}!</p>
            </div>

            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'kajur')
                <!-- Statistik Utama Admin -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-blue-600 text-white p-6 rounded-2xl shadow-lg shadow-blue-500/20 relative overflow-hidden">
                        <div class="relative z-10 flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center text-2xl">📦</div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest text-blue-100">Total Siswa</p>
                                <h3 class="text-3xl font-black">{{ $totalAssets }}</h3> <!-- Placeholder count -->
                            </div>
                        </div>
                    </div>

                    <div class="bg-emerald-500 text-white p-6 rounded-2xl shadow-lg shadow-emerald-500/20 relative overflow-hidden">
                        <div class="relative z-10 flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center text-2xl">📚</div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest text-emerald-100">Total Buku</p>
                                <h3 class="text-3xl font-black">{{ $totalStock }}</h3> <!-- Placeholder count -->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Aktivitas Terbaru Section -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                    <div class="flex items-center justify-between mb-8">
                        <h3 class="text-lg font-black text-gray-900">Aktivitas Terbaru</h3>
                        <a href="#" class="text-sm font-bold text-blue-600 hover:underline flex items-center gap-1">
                            Lihat Semua 
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                    </div>

                    <div class="space-y-6">
                        @forelse($recentBorrowings as $borrowing)
                            <div class="flex items-center justify-between group">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                                        📖
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-bold text-gray-900 group-hover:text-blue-600 transition">Peminjaman Buku</h4>
                                        <p class="text-xs text-gray-500 font-medium">oleh {{ $borrowing->user->name }}</p>
                                    </div>
                                </div>
                                <span class="text-xs text-gray-400 font-medium">{{ $borrowing->created_at->diffForHumans() }}</span>
                            </div>
                        @empty
                            <p class="text-center text-gray-400 py-12 font-medium">Belum ada aktivitas terbaru.</p>
                        @endforelse
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>