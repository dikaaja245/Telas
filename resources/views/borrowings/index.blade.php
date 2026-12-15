<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Riwayat & Verifikasi Peminjaman</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white p-6 shadow sm:rounded-lg overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="p-3 border">Peminjam</th>
                            <th class="p-3 border">Aset</th>
                            <th class="p-3 border">Jumlah</th>
                            <th class="p-3 border">Tgl Rencana</th>
                            <th class="p-3 border">Status</th>
                            <th class="p-3 border">Bukti Foto</th>
                            <th class="p-3 border">Aksi / Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($borrowings as $b)
                            <tr class="border-b">
                                <td class="p-3 border">{{ $b->user->name ?? '-' }}</td>
                                <td class="p-3 border">{{ $b->asset->name ?? '-' }}</td>
                                <td class="p-3 border">{{ $b->quantity }}</td>
                                <td class="p-3 border">{{ $b->return_plan_date }}</td>
                                <td class="p-3 border">
                                    <span class="px-2 py-1 rounded text-xs font-semibold 
                                        @if($b->status == 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($b->status == 'approved' || $b->status == 'borrowed') bg-blue-100 text-blue-800
                                        @elseif($b->status == 'returned') bg-green-100 text-green-800
                                        @else bg-red-100 text-red-800 @endif">
                                        {{ strtoupper($b->status) }}
                                    </span>
                                </td>
                                <td class="p-3 border">
                                    @if($b->evidences->isEmpty())
                                        <span class="text-xs text-gray-400 italic">Belum ada bukti</span>
                                    @else
                                        @foreach($b->evidences as $ev)
                                            <div class="mb-2 p-2 bg-gray-50 rounded-lg border border-gray-100">
                                                <div class="text-[10px] uppercase font-bold text-gray-400 mb-1">{{ $ev->type === 'handover' ? 'Foto Awal' : 'Foto Kembali' }}</div>
                                                <a href="{{ asset('storage/' . $ev->photo_path) }}" target="_blank">
                                                    <img src="{{ asset('storage/' . $ev->photo_path) }}" class="w-16 h-16 object-cover rounded-md border" alt="Bukti Foto">
                                                </a>
                                                @if($ev->condition_note)
                                                    <p class="text-[10px] text-gray-500 mt-1">{{ $ev->condition_note }}</p>
                                                @endif
                                            </div>
                                        @endforeach
                                    @endif
                                </td>
                                <td class="p-3 border" x-data="{ openModal: false }">
                                    @if(auth()->user()->role === 'admin')
                                        <!-- Tombol Buka Modal -->
                                        <button @click="openModal = true" class="bg-indigo-600 text-white px-3 py-1 rounded-lg text-xs hover:bg-indigo-700 transition">
                                            Review
                                        </button>

                                        <!-- Overlay & Modal -->
                                        <div x-show="openModal" class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-black/50" x-cloak>
                                            <div @click.away="openModal = false" class="bg-white rounded-2xl w-full max-w-lg p-6 shadow-2xl">
                                                <h3 class="text-lg font-bold text-gray-800 mb-4">Verifikasi Peminjaman: {{ $b->asset->name }}</h3>
                                                
                                                <form action="{{ route('borrowings.update-status', $b->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                                    @csrf @method('PATCH')
                                                    
                                                    <div class="grid grid-cols-2 gap-4 text-sm text-gray-600 bg-gray-50 p-4 rounded-xl">
                                                        <div><span class="block font-bold">Peminjam:</span> {{ $b->user->name }}</div>
                                                        <div><span class="block font-bold">Jumlah:</span> {{ $b->quantity }}</div>
                                                    </div>

                                                    <div class="space-y-1">
                                                        <label class="block text-xs font-bold text-gray-500 uppercase">Status</label>
                                                        <select name="status" class="border border-gray-200 rounded-xl p-2.5 w-full text-sm">
                                                            <option value="approved" @selected($b->status == 'approved')>Setujui (Approved)</option>
                                                            <option value="borrowed" @selected($b->status == 'borrowed')>Serah Terima (Borrowed)</option>
                                                            <option value="returned" @selected($b->status == 'returned')>Kembalikan (Returned)</option>
                                                            <option value="rejected" @selected($b->status == 'rejected')>Tolak (Rejected)</option>
                                                        </select>
                                                    </div>

                                                    <div class="space-y-1">
                                                        <label class="block text-xs font-bold text-gray-500 uppercase">Foto Bukti (Jika Ada)</label>
                                                        <input type="file" name="photo" class="text-sm w-full border rounded-xl p-2">
                                                    </div>

                                                    <div class="space-y-1">
                                                        <label class="block text-xs font-bold text-gray-500 uppercase">Catatan Admin</label>
                                                        <textarea name="admin_note" class="border border-gray-200 rounded-xl p-2.5 w-full text-sm" rows="3">{{ $b->admin_note }}</textarea>
                                                    </div>

                                                    <div class="flex gap-3 pt-4">
                                                        <button type="button" @click="openModal = false" class="flex-1 px-4 py-2 bg-gray-100 text-gray-700 rounded-xl font-bold hover:bg-gray-200 transition">Batal</button>
                                                        <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition">Simpan Verifikasi</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @else
                                        @php
                                            $isStudent = !in_array(auth()->user()->role, ['admin', 'kajur']);
                                        @endphp
                                        <div class="space-y-2">
                                            <span class="text-xs text-gray-500 block">{{ $b->admin_note ?? 'Menunggu proses admin' }}</span>
                                            
                                            @if($isStudent && in_array($b->status, ['approved', 'borrowed', 'overdue']))
                                                <details class="text-xs">
                                                    <summary class="text-indigo-600 font-bold cursor-pointer hover:underline">Kirim Bukti Foto Pengembalian</summary>
                                                    <form action="{{ route('borrowings.return', $b->id) }}" method="POST" enctype="multipart/form-data" class="mt-2 space-y-2 bg-indigo-50/30 p-3 rounded-lg border border-indigo-100">
                                                        @csrf
                                                        <label class="block font-bold text-gray-600">Foto Kondisi Saat Kembali</label>
                                                        <input type="file" name="return_photo" accept="image/*" required class="text-xs w-full">
                                                        <input type="text" name="condition_note" placeholder="Catatan kondisi akhir (opsional)" class="border rounded-lg p-2 w-full text-xs">
                                                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-indigo-700">Kirim Bukti</button>
                                                    </form>
                                                </details>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">{{ $borrowings->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
