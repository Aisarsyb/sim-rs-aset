<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Repair extends Model
{
    protected $fillable = [
        'asset_id', 'diagnosis', 'action_taken', 'cost', 'technician_name'
    ];

    public function asset() {
        return $this->belongsTo(Asset::class);
    }
}