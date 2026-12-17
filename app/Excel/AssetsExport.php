<?php

namespace App\Excel;

use App\Models\Asset;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AssetsExport implements FromCollection, WithHeadings, WithMapping
{
    use Exportable;

    public function collection()
    {
        return Asset::with('category')->get();
    }

    public function map(Asset $asset): array
    {
        return [
            $asset->asset_code,
            $asset->category?->name ?? '-',
            $asset->brand ?? '-',
            $asset->name,
            $asset->location,
            $asset->total_stock,
            $asset->available_stock,
            $asset->condition,
        ];
    }

    public function headings(): array
    {
        return [
            'Kode Aset',
            'Kategori',
            'Merek',
            'Nama / Seri',
            'Lokasi',
            'Total Stok',
            'Stok Tersedia',
            'Kondisi',
        ];
    }
}
