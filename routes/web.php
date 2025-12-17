<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Modul1AssetController;
use App\Http\Controllers\Modul2MaintenanceController;
use App\Http\Controllers\Modul3ComplaintRepairController;
use App\Http\Controllers\Modul4CalibrationController;
use App\Http\Controllers\Modul5ResourceFinanceController;
use App\Http\Controllers\Modul6ReportController;

// Pastikan baris ini ada agar saat buka localhost:8000 langsung ke dashboard
Route::get('/', function () {
    return redirect('/dashboard');
});

// Baris ini yang menentukan alamat /dashboard
Route::get('/dashboard', [Modul6ReportController::class, 'dashboard'])->name('report.dashboard');

// Route lainnya
Route::resource('aset', Modul1AssetController::class);
Route::get('/maintenance', [Modul2MaintenanceController::class, 'index'])->name('maintenance.index');
Route::get('/calibration', [Modul4CalibrationController::class, 'index'])->name('calibration.index');
Route::get('/resource', [Modul5ResourceFinanceController::class, 'index'])->name('resource.index');