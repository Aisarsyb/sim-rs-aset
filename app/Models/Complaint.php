<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $fillable = [
        'asset_id', 'description', 'reporter', 'status'
    ];

    public function asset() {
        return $this->belongsTo(Asset::class);
    }
}