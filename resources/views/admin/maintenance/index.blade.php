<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Log Pemeliharaan Aset (Maintenance)</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white p-6 shadow sm:rounded-lg">
                <a href="{{ route('admin.maintenance.create') }}" class="bg-red-600 text-white px-4 py-2 rounded mb-4 inline-block text-sm font-semibold hover:bg-red-700">+ Catat Kerusakan Aset</a>
                
                <table class="w-full mt-4 border-collapse text-sm">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="p-3 border">Aset</th>
                            <th class="p-3 border">Deskripsi Kerusakan</th>
                            <th class="p-3 border">Tindakan Perbaikan</th>
                            <th class="p-3 border">Status</th>
                            <th class="p-3 border">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td class="p-3 border">
                                    {{ $log->asset?->display_name ?? 'Aset tidak ditemukan' }}
                                    ({{ $log->asset->asset_code ?? '#'.$log->asset_id }})
                                </td>
                                <td class="p-3 border">{{ $log->issue_description }}</td>
                                <td class="p-3 border">{{ $log->repair_action ?? 'Belum diperbaiki' }}</td>
                                <td class="p-3 border">
                                    <span class="px-2 py-1 rounded text-xs font-semibold {{ $log->status == 'resolved' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ strtoupper($log->status) }}
                                    </span>
                                </td>
                                <td class="p-3 border">
                                    @if($log->status == 'in_progress')
                                        <form action="{{ route('admin.maintenance.resolve', $log->id) }}" method="POST" class="space-y-2">
                                            @csrf @method('PATCH')
                                            <input type="text" name="repair_action" placeholder="Tindakan (mis: ganti kabel)" class="border p-1 text-xs w-full rounded" required>
                                            <button class="bg-green-600 text-white px-3 py-1 text-xs rounded hover:bg-green-700 w-full">Selesaikan (Repair)</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-500">Selesai pada {{ $log->resolved_at }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-4 text-center text-gray-500">Tidak ada log pemeliharaan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
