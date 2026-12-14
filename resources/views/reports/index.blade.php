<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan & Rekapitulasi</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Filter -->
            <div class="bg-white p-4 shadow rounded flex gap-4 items-center">
                <form action="{{ route('reports.index') }}" method="GET" class="flex gap-4 items-end">
                    <div>
                        <label class="block text-xs text-gray-600">Dari:</label>
                        <input type="date" name="start_date" value="{{ $startDate }}" class="border rounded p-1 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-600">Sampai:</label>
                        <input type="date" name="end_date" value="{{ $endDate }}" class="border rounded p-1 text-sm">
                    </div>
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded text-sm">Filter</button>
                    <a href="{{ route('reports.csv', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="bg-green-600 text-white px-4 py-2 rounded text-sm">Export CSV</a>
                </form>
            </div>

            <!-- Tabel Laporan -->
            <div class="bg-white p-6 shadow rounded">
                <h3 class="font-bold text-lg mb-4">Rekap Transaksi ({{ $startDate }} s/d {{ $endDate }})</h3>
                <table class="w-full text-sm">
                    <tr class="bg-gray-100 text-left"><th class="p-2 border">Aset</th><th class="p-2 border">Peminjam</th><th class="p-2 border">Tgl</th><th class="p-2 border">Status</th></tr>
                    @foreach($borrowings as $b)
                        <tr>
                            <td class="p-2 border">{{ $b->asset->name }}</td>
                            <td class="p-2 border">{{ $b->user->name }}</td>
                            <td class="p-2 border">{{ $b->borrow_date }}</td>
                            <td class="p-2 border">{{ strtoupper($b->status) }}</td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
