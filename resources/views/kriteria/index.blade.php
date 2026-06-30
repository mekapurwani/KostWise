@extends('layout')
@section('page-title', 'Bobot Kriteria')
@section('content')

<div class="d-flex justify-content-between align-items-start mb-4">
  <div>
    <h5 class="fw-bold mb-1">📊 Bobot Kriteria</h5>
    <p class="text-muted mb-0 small">Kelola data kriteria untuk perhitungan TOPSIS</p>
  </div>
  <a href="{{ route('kriteria.create') }}" class="btn btn-primary px-4">+ Tambah Kriteria</a>
</div>

<div class="card">
  <div class="card-header bg-primary text-white fw-bold py-3" style="background:#1a237e !important">
    Daftar Kriteria
  </div>
  <div class="card-body p-0">
    <table class="table table-hover mb-0 align-middle text-center">
      <thead>
        <tr>
          <th style="width:50px">#</th>
          <th style="width:90px">Kode</th>
          <th>Nama Kriteria</th>
          <th style="width:140px">Tipe</th>
          <th style="width:100px">Bobot</th>
          <th style="width:190px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($kriteria as $i => $k)
        <tr>
          <td class="text-muted">{{ $i+1 }}</td>
          <td>
            <span class="badge bg-dark px-3 py-2" style="border-radius:8px;font-size:0.85rem">
              {{ $k->kode }}
            </span>
          </td>
          <td class="fw-semibold">{{ $k->nama }}</td>
          <td>
            <span class="badge-{{ $k->tipe }}" style="padding:5px 16px;border-radius:20px;font-size:0.8rem;font-weight:700">
              {{ strtoupper($k->tipe) }}
            </span>
          </td>
          <td>
            <span class="fw-bold fs-5" style="color:#1a237e">{{ $k->bobot }}</span>
          </td>
          <td>
            <a href="{{ route('kriteria.edit', $k) }}" class="btn btn-warning btn-sm me-1">✏️ Edit</a>
            <form action="{{ route('kriteria.destroy', $k) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Hapus {{ $k->nama }}?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm">🗑️ Hapus</button>
            </form>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data kriteria.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{-- STATISTIK --}}
<div class="row g-3 mt-3">
  <div class="col-md-3">
    <div class="card text-center py-3" style="transition:all 0.25s;cursor:pointer"
         onmouseover="this.style.transform='translateY(-6px) scale(1.03)';this.style.boxShadow='0 12px 28px rgba(0,0,0,0.12)'"
         onmouseout="this.style.transform='translateY(0) scale(1)';this.style.boxShadow='0 2px 12px rgba(0,0,0,0.06)'">
      <div class="fw-bold fs-3" style="color:#1a237e">{{ $kriteria->count() }}</div>
      <div class="text-muted small">Total Kriteria</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-center py-3" style="transition:all 0.25s;cursor:pointer"
         onmouseover="this.style.transform='translateY(-6px) scale(1.03)';this.style.boxShadow='0 12px 28px rgba(0,0,0,0.12)'"
         onmouseout="this.style.transform='translateY(0) scale(1)';this.style.boxShadow='0 2px 12px rgba(0,0,0,0.06)'">
      <div class="fw-bold fs-3" style="color:#c62828">{{ $kriteria->where('tipe','cost')->count() }}</div>
      <div class="text-muted small">Cost</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-center py-3" style="transition:all 0.25s;cursor:pointer"
         onmouseover="this.style.transform='translateY(-6px) scale(1.03)';this.style.boxShadow='0 12px 28px rgba(0,0,0,0.12)'"
         onmouseout="this.style.transform='translateY(0) scale(1)';this.style.boxShadow='0 2px 12px rgba(0,0,0,0.06)'">
      <div class="fw-bold fs-3" style="color:#2e7d32">{{ $kriteria->where('tipe','benefit')->count() }}</div>
      <div class="text-muted small">Benefit</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-center py-3" style="transition:all 0.25s;cursor:pointer"
         onmouseover="this.style.transform='translateY(-6px) scale(1.03)';this.style.boxShadow='0 12px 28px rgba(0,0,0,0.12)'"
         onmouseout="this.style.transform='translateY(0) scale(1)';this.style.boxShadow='0 2px 12px rgba(0,0,0,0.06)'">
      <div class="fw-bold fs-3" style="color:#e65100">{{ $kriteria->sum('bobot') }}</div>
      <div class="text-muted small">Total Bobot</div>
    </div>
  </div>
</div>

@endsection