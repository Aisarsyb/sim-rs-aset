<?php
namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Repair;
use Illuminate\Http\Request;

class Modul3ComplaintRepairController extends Controller {
    public function storeComplaint(Request $request) {
        // Complaint Data Entry (Keluhan) [cite: 95]
        Complaint::create($request->all());
        return redirect()->back()->with('success', 'Keluhan Terkirim');
    }

    public function storeRepair(Request $request) {
        // Repair Data Entry & Integrasi Suku Cadang [cite: 95]
        Repair::create($request->all());
        return redirect()->back()->with('success', 'Data Perbaikan Disimpan');
    }
}