<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Calibration extends Model
{
    protected $fillable = [
        'asset_id', 'calibration_date', 'valid_until', 'vendor', 'certificate_no', 'result'
    ];

    public function asset() {
        return $this->belongsTo(Asset::class);
    }
}