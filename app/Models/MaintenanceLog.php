<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceLog extends Model
{
    protected $fillable = [
        'asset_id',
        'issue_description',
        'repair_action',
        'status',
        'resolved_at',
    ];

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }
}
