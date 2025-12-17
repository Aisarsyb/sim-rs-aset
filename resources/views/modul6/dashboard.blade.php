@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Dashboard Strategis (Modul 6)</h2>
    <button class="btn btn-primary">Export Report (PDF/CSV)</button>
</div>

<div class="row">
    <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3 mb-3">
            <h6 class="text-muted">Total Aset (M1)</h6>
            <h2 class="fw-bold">{{ \App\Models\Asset::count() }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3 mb-3 bg-info text-white">
            <h6 class="text-white-50">Jadwal Kalibrasi (M4)</h6>
            <h2 class="fw-bold">{{ \App\Models\Calibration::count() }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3 mb-3 bg-warning">
            <h6>Maintenance Pending (M2)</h6>
            <h2 class="fw-bold">{{ \App\Models\Maintenance::where('status', 'Jadwal')->count() }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3 mb-3 bg-danger text-white">
            <h6 class="text-white-50">Keluhan Aktif (M3)</h6>
            <h2 class="fw-bold">{{ \App\Models\Complaint::where('status', 'Baru')->count() }}</h2>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mt-4">
    <div class="card-header bg-white">
        <h5 class="mb-0">Monitoring Seluruh Aset</h5>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Alat</th>
                    <th>Lokasi (Gedung/Ruang)</th>
                    <th>Barcode</th>
                    <th>Status Kondisi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse(\App\Models\Asset::all() as $asset)
                <tr>
                    <td><strong>{{ $asset->name }}</strong></td>
                    <td>{{ $asset->building }} / {{ $asset->room }}</td>
                    <td><span class="badge bg-secondary">{{ $asset->barcode }}</span></td>
                    <td><span class="badge {{ $asset->status == 'Baik' ? 'bg-success' : 'bg-danger' }}">{{ $asset->status }}</span></td>
                    <td><a href="#" class="btn btn-sm btn-outline-primary">Lihat History</a></td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center p-4 text-muted">Belum ada data aset. Selesaikan Modul 1 dahulu.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection