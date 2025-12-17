<?php
namespace App\Http\Controllers;

use App\Models\Calibration;
use Illuminate\Http\Request;

class Modul4CalibrationController extends Controller {
    public function index() {
        // Calibration Record Storage [cite: 98]
        $calibrations = Calibration::with('asset')->get();
        return view('modul4.index', compact('calibrations'));
    }

    public function store(Request $request) {
        // Calibration Schedule Data Entry [cite: 98]
        Calibration::create($request->all());
        return redirect()->back()->with('success', 'Data Kalibrasi Berhasil Diinput');
    }
}