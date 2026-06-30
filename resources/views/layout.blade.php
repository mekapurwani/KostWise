<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SPK TOPSIS – Kost Singaraja</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
 <style>
    * { box-sizing: border-box; }
    body { background: #f4f6fa; font-family: 'Segoe UI', sans-serif; margin: 0; }

    /* SIDEBAR */
    .sidebar {
      width: 250px; min-height: 100vh; position: fixed; top: 0; left: 0;
      background: linear-gradient(180deg, #1a2332 0%, #243447 50%, #2c3e50 100%);
      display: flex; flex-direction: column; z-index: 100;
      box-shadow: 3px 0 15px rgba(0,0,0,0.15);
    }
    .sidebar-brand {
      padding: 24px 20px 16px;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    .sidebar-brand h4 {
      color: #fff; font-weight: 700; font-size: 1rem; margin: 0;
      display: flex; align-items: center; gap: 8px;
    }
    .sidebar-brand p { color: rgba(255,255,255,0.55); font-size: 0.72rem; margin: 4px 0 0; }
    .sidebar-menu { padding: 16px 12px; flex: 1; }
    .menu-label {
      color: rgba(255,255,255,0.4); font-size: 0.68rem; font-weight: 600;
      text-transform: uppercase; letter-spacing: 1px;
      padding: 8px 10px 4px; margin-top: 8px;
    }
    .sidebar-menu a {
      display: flex; align-items: center; gap: 10px;
      color: rgba(255,255,255,0.72); text-decoration: none;
      padding: 10px 14px; border-radius: 10px; margin-bottom: 3px;
      font-size: 0.88rem; transition: all 0.2s;
    }
    .sidebar-menu a:hover { background: rgba(255,255,255,0.1); color: #fff; }
    .sidebar-menu a.active {
      background: rgba(79,148,205,0.22); color: #6fb1e8; font-weight: 600;
      box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }
    .sidebar-menu a i { font-size: 1.1rem; width: 20px; text-align: center; }
    .sidebar-footer {
      padding: 16px 12px;
      border-top: 1px solid rgba(255,255,255,0.1);
    }
    .sidebar-footer a {
      display: flex; align-items: center; gap: 10px;
      color: rgba(255,255,255,0.6); text-decoration: none;
      padding: 10px 14px; border-radius: 10px; font-size: 0.88rem;
      transition: all 0.2s;
    }
    .sidebar-footer a:hover { background: rgba(239,83,80,0.18); color: #ff8a80; }

    /* MAIN */
    .main-content { margin-left: 250px; min-height: 100vh; }
    .topbar {
      background: #fff; padding: 14px 28px;
      display: flex; align-items: center; justify-content: space-between;
      box-shadow: 0 1px 8px rgba(0,0,0,0.06); position: sticky; top: 0; z-index: 99;
    }
    .topbar h5 { margin: 0; font-weight: 600; color: #243447; font-size: 1rem; }
    .topbar .badge-univ {
      background: #eaf0f7; color: #3d5a75; font-size: 0.75rem;
      padding: 4px 12px; border-radius: 20px; font-weight: 500;
    }
    .content-area { padding: 24px 28px; }

    /* CARD */
    .card { border: none; border-radius: 14px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); }
    .card-header { border-radius: 14px 14px 0 0 !important; border-bottom: 1px solid #f0f0f0; }
    .table thead th { background: #243447; color: #fff; font-weight: 500; font-size: 0.88rem; border: none; }
    .table tbody tr:hover { background: #f5f8fb; }

    /* BUTTON OVERRIDE */
    .btn-primary { background: #2c4a6e; border-color: #2c4a6e; }
    .btn-primary:hover { background: #243a58; border-color: #243a58; }
    .btn-warning { background: #d4a574; border-color: #d4a574; color: #fff; }
    .btn-warning:hover { background: #c2935f; border-color: #c2935f; color: #fff; }

    /* BADGE */
    .badge-cost    { background: #fbe9e7; color: #bf360c; padding: 3px 10px; border-radius: 20px; font-size: .78rem; font-weight: 500; }
    .badge-benefit { background: #e8f5e9; color: #2e7d32; padding: 3px 10px; border-radius: 20px; font-size: .78rem; font-weight: 500; }
    .badge.bg-primary { background: #2c4a6e !important; }
    .badge.bg-dark { background: #1a2332 !important; }

    /* STAT CARD */
    .stat-card { border-radius: 14px; padding: 20px 24px; color: #fff; position: relative; overflow: hidden; }
    .stat-card .icon { font-size: 2.5rem; opacity: 0.3; position: absolute; right: 20px; top: 50%; transform: translateY(-50%); }
    .stat-card h3 { font-size: 2rem; font-weight: 700; margin: 0; }
    .stat-card p { margin: 4px 0 0; opacity: 0.85; font-size: 0.88rem; }
  </style>
  </head>
<body>
<div class="d-flex">

  <!-- SIDEBAR -->
  <div class="sidebar">
    <div class="sidebar-brand">
      <h4><i class="bi bi-house-fill"></i> SPK TOPSIS</h4>
      <p>Pemilihan Kost Terbaik di Singaraja</p>
    </div>

    <div class="sidebar-menu">
      <div class="menu-label">Menu Utama</div>
      <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active':'' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
      </a>

      <div class="menu-label">Data Master</div>
      <a href="{{ route('alternatif.index') }}" class="{{ request()->routeIs('alternatif*') ? 'active':'' }}">
        <i class="bi bi-building"></i> Data Alternatif
      </a>
      <a href="{{ route('kriteria.index') }}" class="{{ request()->routeIs('kriteria*') ? 'active':'' }}">
        <i class="bi bi-sliders"></i> Bobot Kriteria
      </a>

      <div class="menu-label">Perhitungan</div>
      <a href="{{ route('topsis.index') }}" class="{{ request()->routeIs('topsis*') ? 'active':'' }}">
        <i class="bi bi-lightning-charge-fill"></i> Hitung TOPSIS
      </a>
    </div>

    <div class="sidebar-footer">
      <a href="{{ route('welcome') }}">
        <i class="bi bi-box-arrow-left"></i> Keluar Aplikasi
      </a>
    </div>
  </div>

  <!-- MAIN -->
  <div class="main-content flex-grow-1">
    <div class="topbar">
      <h5>
        @php
          $pageIcons = [
            'Dashboard'      => 'bi-speedometer2',
            'Data Kost'      => 'bi-building',
            'Bobot Kriteria' => 'bi-sliders',
            'Hitung TOPSIS'  => 'bi-lightning-charge-fill',
            'Hasil Ranking'  => 'bi-trophy-fill',
          ];
          $title = trim($__env->yieldContent('page-title', 'Dashboard'));
          $icon = $pageIcons[$title] ?? 'bi-grid-fill';
        @endphp
        <i class="bi {{ $icon }} text-primary me-2"></i>@yield('page-title', 'Dashboard')
      </h5>
      <span class="badge-univ">Technique for Order Preference by Similarity to Ideal Solution</span>
    </div>

    <div class="content-area">
      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" style="border-radius:10px">
          <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif

      @yield('content')
    </div>
  </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>