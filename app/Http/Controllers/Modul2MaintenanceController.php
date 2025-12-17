<?php
namespace App\Http\Controllers;

use App\Models\Maintenance;
use Illuminate\Http\Request;

class Modul2MaintenanceController extends Controller {
    public function index() {
        // Menampilkan Maintenance Schedule Entry [cite: 92]
        $maintenances = Maintenance::with('asset')->get();
        return view('modul2.index', compact('maintenances'));
    }

    public function store(Request $request) {
        // Input hasil pemeliharaan (Maintenance Record Data Entry) [cite: 92]
        Maintenance::create($request->all());
        return redirect()->back()->with('success', 'Jadwal Berhasil Dibuat');
    }
}