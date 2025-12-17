<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    protected $fillable = [
        'asset_id', 'schedule_date', 'completion_date', 'task_description', 'status'
    ];

    public function asset() {
        return $this->belongsTo(Asset::class);
    }
}