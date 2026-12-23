<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Asset extends Model
{
    protected $fillable = [
        'category_id',
        'asset_code',
        'brand',
        'name',
        'specification',
        'location',
        'total_stock',
        'available_stock',
        'condition',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getSeriesNameAttribute(): string
    {
        $name = trim((string) $this->name);
        $brand = trim((string) $this->brand);

        if ($name === '' || $brand === '') {
            return $name;
        }

        $quoted = preg_quote($brand, '/');

        $withoutLeadingBrand = preg_replace('/^'.$quoted.'\s+/i', '', $name);

        if ($withoutLeadingBrand !== $name) {
            return trim($withoutLeadingBrand);
        }

        return trim(preg_replace('/\s+'.$quoted.'$/i', '', $name));
    }

    public function getDisplayNameAttribute(): string
    {
        $brand = trim((string) $this->brand);
        $series = $this->series_name;

        if ($series === '') {
            return $brand !== '' ? $brand : '-';
        }

        if ($brand === '' || str_contains(mb_strtolower($series), mb_strtolower($brand))) {
            return $series;
        }

        return trim($brand.' '.$series);
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    public function maintenanceLogs(): HasMany
    {
        return $this->hasMany(MaintenanceLog::class);
    }
}
