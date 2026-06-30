@extends('layout')
@section('page-title', 'Dashboard')
@section('content')

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="stat-card" style="background:linear-gradient(135deg,#2c4a6e,#4f94cd)">
      <p>Total Alternatif Kost</p>
      <h3>{{ $totalAlternatif }}</h3>
      <i class="bi bi-building icon"></i>
    </div>
  </div>
  <div class="col-md-4">
    <div class="stat-card" style="background:linear-gradient(135deg,#37474f,#607d8b)">
      <p>Total Kriteria</p>
      <h3>{{ $totalKriteria }}</h3>
      <i class="bi bi-sliders icon"></i>
    </div>
  </div>
  <div class="col-md-4">
    <div class="stat-card" style="background:linear-gradient(135deg,#bf360c,#e64a19)">
      <p>Metode</p>
      <h3 style="font-size:1.4rem">TOPSIS</h3>
      <i class="bi bi-calculator icon"></i>
    </div>
  </div>
</div>

<div class="row g-3 align-items-stretch">

  {{-- GRAFIK PIE COST VS BENEFIT --}}
  <div class="col-md-5">
    <div class="card h-100">
      <div class="card-header bg-white fw-bold py-3">
        <i class="bi bi-pie-chart-fill text-primary me-2"></i>Komposisi Tipe Kriteria
      </div>
      <div class="card-body d-flex flex-column align-items-center justify-content-center">

        <div style="width:180px;height:180px;position:relative">
          <canvas id="chartPie"></canvas>
        </div>

        <div class="d-flex gap-4 mt-4">
          <div class="text-center">
            <div class="d-flex align-items-center gap-2 justify-content-center">
              <span style="width:12px;height:12px;border-radius:3px;background:#ef5350;display:inline-block"></span>
              <span class="small text-muted">Cost</span>
            </div>
            <div class="fw-bold fs-5">{{ \App\Models\Kriteria::where('tipe','cost')->count() }}</div>
          </div>
          <div class="text-center">
            <div class="d-flex align-items-center gap-2 justify-content-center">
              <span style="width:12px;height:12px;border-radius:3px;background:#42a5f5;display:inline-block"></span>
              <span class="small text-muted">Benefit</span>
            </div>
            <div class="fw-bold fs-5">{{ \App\Models\Kriteria::where('tipe','benefit')->count() }}</div>
          </div>
        </div>

        <p class="text-muted small text-center mt-4 mb-0">
          Kriteria <strong>Cost</strong> dinilai semakin kecil semakin baik,
          sedangkan <strong>Benefit</strong> dinilai semakin besar semakin baik
        </p>

      </div>
    </div>
  </div>

  {{-- INSIGHT KOST TERBAIK PER KRITERIA --}}
  <div class="col-md-7">
    <div class="card h-100 d-flex flex-column">
      <div class="card-header bg-white fw-bold py-3">
        <i class="bi bi-stars text-warning me-2"></i>Insight Cepat per Kriteria
      </div>
      <div class="card-body d-flex flex-column">
        @php
          $matriksDefault = [
              'A1' => [2, 1, 4, 4, 4],
              'A2' => [3, 1, 4, 3, 3],
              'A3' => [4, 1, 2, 3, 3],
              'A4' => [3, 4, 3, 3, 3],
              'A5' => [3, 2, 5, 4, 3],
          ];
          $alternatifList = \App\Models\Alternatif::orderBy('kode')->get();
          $kriteriaList   = \App\Models\Kriteria::orderBy('kode')->get();

          $insight = [];
          foreach ($kriteriaList as $j => $k) {
              $best = null; $bestVal = null;
              foreach ($alternatifList as $i => $a) {
                  $val = $matriksDefault[$a->kode][$j] ?? 3;
                  $isBetter = $k->tipe === 'cost'
                      ? ($bestVal === null || $val < $bestVal)
                      : ($bestVal === null || $val > $bestVal);
                  if ($isBetter) { $bestVal = $val; $best = $a; }
              }
              $insight[] = ['kriteria' => $k, 'kost' => $best, 'nilai' => $bestVal];
          }

          $icons = [
              'Harga'=>'💰','Jarak'=>'📍','Fasilitas'=>'🛋️',
              'Keamanan'=>'🔒','Kebersihan'=>'✨'
          ];
        @endphp

        <div class="d-flex flex-column gap-2 flex-grow-1">
          @foreach($insight as $item)
          <div class="d-flex align-items-center gap-3 p-3 rounded"
              style="background:#f8f9fa;border-left:4px solid {{ $item['kriteria']->tipe === 'cost' ? '#ef5350' : '#66bb6a' }}">
            <div style="font-size:1.5rem;flex-shrink:0">{{ $icons[$item['kriteria']->nama] ?? '⭐' }}</div>
            <div class="flex-grow-1">
              <div class="text-muted small">Terbaik untuk {{ $item['kriteria']->nama }}</div>
              <div class="fw-bold" style="font-size:0.92rem">{{ $item['kost']->kode ?? '-' }} – {{ $item['kost']->nama ?? '-' }}</div>
            </div>
            <span class="badge-{{ $item['kriteria']->tipe }}" style="font-size:0.7rem">{{ strtoupper($item['kriteria']->tipe) }}</span>
          </div>
          @endforeach
        </div>

        <hr class="my-3">
        <div class="text-center">
          </a>
        </div>
      </div>
    </div>
  </div>

</div>

{{-- LANGKAH CEPAT --}}
<div class="row g-3 mt-3">
  <div class="col-12">
    <div class="card">
      <div class="card-body py-4">
        <h6 class="fw-bold mb-4 text-center">Mulai Gunakan KostWise dalam 3 Langkah</h6>
        <div class="row g-3 text-center">
          <div class="col-md-4">
            <div class="d-flex flex-column align-items-center">
              <div class="rounded-circle d-flex align-items-center justify-content-center mb-2"
                   style="width:56px;height:56px;background:#e3f2fd;color:#1565c0;font-size:1.5rem">
                <i class="bi bi-building"></i>
              </div>
              <div class="fw-semibold">1. Cek Data Kost</div>
              <p class="text-muted small mb-2">Lihat & kelola alternatif kost yang tersedia</p>
              <a href="{{ route('alternatif.index') }}" class="small">Lihat Data Kost →</a>
            </div>
          </div>
          <div class="col-md-4">
            <div class="d-flex flex-column align-items-center">
              <div class="rounded-circle d-flex align-items-center justify-content-center mb-2"
                   style="width:56px;height:56px;background:#e8f5e9;color:#2e7d32;font-size:1.5rem">
                <i class="bi bi-sliders"></i>
              </div>
              <div class="fw-semibold">2. Atur Bobot Kriteria</div>
              <p class="text-muted small mb-2">Sesuaikan prioritas Harga, Jarak, dst</p>
              <a href="{{ route('kriteria.index') }}" class="small">Atur Bobot →</a>
            </div>
          </div>
          <div class="col-md-4">
            <div class="d-flex flex-column align-items-center">
              <div class="rounded-circle d-flex align-items-center justify-content-center mb-2"
                   style="width:56px;height:56px;background:#fff3e0;color:#e65100;font-size:1.5rem">
                <i class="bi bi-lightning-charge-fill"></i>
              </div>
              <div class="fw-semibold">3. Hitung Ranking</div>
              <p class="text-muted small mb-2">Dapatkan rekomendasi kost terbaik</p>
              <a href="{{ route('topsis.index') }}" class="small">Hitung Sekarang →</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- FOOTER INFO --}}
<div class="text-center text-muted small mt-4 mb-2">
  <i class="bi bi-mortarboard-fill me-1"></i> KostWise — SPK TOPSIS
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const ctxPie = document.getElementById('chartPie');
new Chart(ctxPie, {
  type: 'doughnut',
  data: {
    labels: ['Cost', 'Benefit'],
    datasets: [{
      data: [
        {{ \App\Models\Kriteria::where('tipe','cost')->count() }},
        {{ \App\Models\Kriteria::where('tipe','benefit')->count() }}
      ],
      backgroundColor: ['#ef5350', '#42a5f5'],
      borderWidth: 0,
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    cutout: '65%'
  }
});
</script>

@endsection