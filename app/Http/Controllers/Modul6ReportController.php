<?php
namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;

class Modul6ReportController extends Controller {
    public function dashboard() {
        // Graphic Report (Dashboard) & Comprehensive Track Record View [cite: 105]
        $assets = Asset::with(['maintenances', 'repairs', 'complaints', 'calibrations'])->get();
        return view('modul6.dashboard', compact('assets'));
    }
}