<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIM-RS ASET - Kelompok UAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { display: flex; min-height: 100vh; background: #f4f7f6; }
        .sidebar { width: 260px; background: #212529; color: white; transition: all 0.3s; }
        .sidebar-header { padding: 20px; background: #1a1d20; text-align: center; }
        .sidebar nav a { color: #adb5bd; text-decoration: none; padding: 12px 20px; display: block; border-bottom: 1px solid #2c3136; }
        .sidebar nav a:hover { background: #2c3136; color: white; }
        .active-link { background: #0d6efd !important; color: white !important; }
        .main-content { flex: 1; padding: 25px; overflow-y: auto; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h4>SIM-RS ASET</h4>
            <small class="text-muted">Manajemen Inventaris</small>
        </div>
        <nav>
            <a href="/dashboard">📊 Dashboard Utama (M6)</a>
            <a href="/aset">📦 Master Aset (M1)</a>
            <a href="/maintenance">🛠️ Maintenance (M2)</a>
            <a href="/complaint">⚠️ Keluhan & Perbaikan (M3)</a>
            <a href="/calibration">⚖️ Kalibrasi Alat (M4)</a>
            <a href="/resource">👥 Resources & Finance (M5)</a>
        </nav>
    </div>

    <div class="main-content">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>