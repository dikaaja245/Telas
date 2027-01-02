<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Log Pemeliharaan Aset - TELAS</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #111;
            margin: 0;
            padding: 20px;
            font-size: 12px;
        }
        .header {
            text-align: center;
            border-bottom: 3px double #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header h2, .header h3, .header p {
            margin: 4px 0;
        }
        .header h2 {
            font-size: 16px;
            text-transform: uppercase;
        }
        .header h3 {
            font-size: 14px;
            text-transform: uppercase;
        }
        .meta {
            margin-bottom: 15px;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #444;
        }
        th, td {
            padding: 8px 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
        }
        .text-center { text-align: center; }
        .footer-sign {
            float: right;
            margin-top: 40px;
            text-align: center;
            width: 200px;
        }
        .sign-space {
            height: 60px;
        }
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #2563eb; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">Cetak / Print</button>
        <button onclick="window.close()" style="padding: 8px 16px; background: #64748b; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; margin-left: 8px;">Tutup</button>
    </div>

    <div class="header">
        <h2>SMK Telekomunikasi Tunas Harapan</h2>
        <h3>TELAS (Telkom Equipment Leading &amp; Asset System)</h3>
        <p>Laporan Log Pemeliharaan Aset Sekolah</p>
    </div>

    <div class="meta">
        <strong>Total Log Pemeliharaan:</strong> {{ $logs->count() }} catatan<br>
        <strong>Tanggal Cetak:</strong> {{ now()->format('d-m-Y H:i:s') }}
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th>Kode Aset</th>
                <th>Nama Aset</th>
                <th>Deskripsi Kerusakan</th>
                <th>Tindakan Perbaikan</th>
                <th class="text-center">Status</th>
                <th>Tanggal Lapor</th>
                <th>Tanggal Selesai</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $index => $log)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $log->asset->asset_code ?? '-' }}</td>
                    <td>{{ $log->asset?->display_name ?? 'Aset tidak ditemukan' }}</td>
                    <td>{{ $log->issue_description }}</td>
                    <td>{{ $log->repair_action ?? '-' }}</td>
                    <td class="text-center uppercase" style="font-weight: bold; font-size: 10px;">
                        {{ $log->status }}
                    </td>
                    <td>{{ $log->created_at?->format('d-m-Y') ?? '-' }}</td>
                    <td>{{ $log->resolved_at?->format('d-m-Y') ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 20px; color: #777;">Tidak ada log pemeliharaan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer-sign">
        <p>Mengetahui,</p>
        <p><strong>Kepala Sarpras / Kajur</strong></p>
        <div class="sign-space"></div>
        <p><strong>( ______________________ )</strong></p>
    </div>

</body>
</html>
