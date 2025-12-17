<?php
namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;

class Modul1AssetController extends Controller {
    public function index() {
        $assets = Asset::all(); // Mengambil semua data aset [cite: 89]
        return view('modul1.index', compact('assets'));
    }

    public function store(Request $request) {
        // Proses simpan Asset CRUD & Identifikasi [cite: 89]
        Asset::create($request->all());
        return redirect()->back()->with('success', 'Aset Berhasil Disimpan');
    }
}