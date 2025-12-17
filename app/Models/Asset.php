<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = [
        'name', 'barcode', 'building', 'room', 'status', 'image', 'description', 
        'purchase_price', 'purchase_date' 
    ];

    // Relasi: Satu aset punya banyak catatan pemeliharaan
    public function maintenances() {
        return $this->hasMany(Maintenance::class);
    }

    // Relasi: Satu aset punya banyak catatan perbaikan
    public function repairs() {
        return $this->hasMany(Repair::class);
    }

    // Relasi: Satu aset punya banyak keluhan
    public function complaints() {
        return $this->hasMany(Complaint::class);
    }

    // Relasi: Satu aset punya banyak jadwal kalibrasi
    public function calibrations() {
        return $this->hasMany(Calibration::class);
    }
}