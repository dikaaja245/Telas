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
                                    @foreach($b->evidences as $ev)
                                        <a href="{{ asset('storage/' . $ev->photo_path) }}" target="_blank" class="text-blue-600 underline text-sm block">
                                            [{{ ucfirst($ev->type) }}] Lihat Foto
                                        </a>
                                    @endforeach
                                </td>
                                <td class="p-3 border">
                                    @if(auth()->user()->role === 'admin')
                                        <form action="{{ route('borrowings.update-status', $b->id) }}" method="POST" enctype="multipart/form-data" class="space-y-2">
                                            @csrf @method('PATCH')
                                            
                                            <select name="status" class="border rounded p-1 text-xs w-full" required>
                                                <option value="approved" @selected($b->status == 'approved')>Setujui (Approved)</option>
                                                <option value="borrowed" @selected($b->status == 'borrowed')>Serah Terima (Borrowed)</option>
                                                <option value="returned" @selected($b->status == 'returned')>Kembalikan (Returned)</option>
                                                <option value="rejected" @selected($b->status == 'rejected')>Tolak (Rejected)</option>
                                            </select>

                                            <select name="evidence_type" class="border rounded p-1 text-xs w-full">
                                                <option value="handover">Tipe: Serah Terima</option>
                                                <option value="return">Tipe: Pengembalian</option>
                                            </select>

                                            <input type="file" name="photo" class="text-xs w-full">
                                            
                                            <input type="text" name="admin_note" placeholder="Catatan kondisi..." class="border rounded p-1 text-xs w-full" value="{{ $b->admin_note }}">

                                            <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded text-xs w-full hover:bg-blue-700">Update</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-500">{{ $b->admin_note ?? 'Menunggu proses admin' }}</span>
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
