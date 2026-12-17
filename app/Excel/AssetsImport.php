<?php

namespace App\Excel;

use App\Models\Asset;
use App\Models\Category;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithUpserts;
use Maatwebsite\Excel\Concerns\WithValidation;

class AssetsImport implements Importable, ToModel, WithUpserts, WithValidation
{
    public function model(array $row): ?Asset
    {
        $assetCode = trim((string) ($row[0] ?? ''));
        $name = trim((string) ($row[3] ?? ''));

        if ($assetCode === '' && $name === '') {
            return null;
        }

        $categoryName = trim((string) ($row[1] ?? ''));
        $category = $categoryName !== ''
            ? Category::whereRaw('LOWER(name) = ?', [mb_strtolower($categoryName)])->first()
            : Category::first();

        return new Asset([
            'asset_code' => $assetCode !== '' ? $assetCode : null,
            'category_id' => $category?->id,
            'brand' => $row[2] ?? null,
            'name' => $name !== '' ? $name : null,
            'location' => $row[4] ?? 'RPS1',
            'total_stock' => (int) ($row[5] ?? 0),
            'available_stock' => (int) ($row[6] ?? 0),
            'condition' => $row[7] ?? 'baik',
        ]);
    }

    public function rules(array $row): array
    {
        return [
            3 => ['required', 'string', 'max:255'],
            5 => ['required', 'integer', 'min:0'],
            6 => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function upsert(Asset $model, array $row): int
    {
        return Asset::UPDATE_OR_CREATE;
    }

    public function uniqueBy(): string
    {
        return 'asset_code';
    }
}
