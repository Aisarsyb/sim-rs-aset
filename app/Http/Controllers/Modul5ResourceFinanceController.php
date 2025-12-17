<?php
namespace App\Http\Controllers;

use App\Models\Resource;
use App\Models\Asset;
use Illuminate\Http\Request;

class Modul5ResourceFinanceController extends Controller {
    public function index() {
        // Technician & Supplier Database [cite: 101, 102]
        $resources = Resource::all();
        return view('modul5.index', compact('resources'));
    }

    public function calculateDepreciation($id) {
        // Fitur Depreciation Tracking (Penyusutan) [cite: 102]
        $asset = Asset::find($id);
        // Logika hitung penyusutan di sini
    }
}