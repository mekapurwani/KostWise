@extends('layout')
@section('page-title', 'Data Kost')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
  <h5 class="fw-bold mb-0">🏘️ Data Alternatif (Kost)</h5>
  <a href="{{ route('alternatif.create') }}" class="btn btn-primary btn-sm px-4">+ Tambah Alternatif</a>
</div>

<div class="mb-3">
  <input type="text" id="searchKost" class="form-control" placeholder="🔍 Cari kost berdasarkan nama atau kode..."
         onkeyup="filterKost()" style="max-width:400px">
</div>

<div class="row g-4">
  @forelse($alternatif as $i => $a)
  <div class="col-md-6 col-lg-4 kost-item" data-nama="{{ strtolower($a->nama) }}" data-kode="{{ strtolower($a->kode) }}">
    <div class="card h-100" style="border-radius:16px;overflow:hidden;transition:all 0.3s" 
         onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 32px rgba(0,0,0,0.12)'"
         onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 12px rgba(0,0,0,0.06)'">
      
      {{-- FOTO --}}
      @if($a->foto)
        <img src="{{ $a->foto }}" alt="{{ $a->nama }}"
             style="width:100%;height:200px;object-fit:cover">
      @else
        <div style="width:100%;height:200px;background:linear-gradient(135deg,#e8f5e9,#f0f4ff);
                    display:flex;align-items:center;justify-content:center;font-size:3rem">🏠</div>
      @endif

      <div class="card-body p-3">
        <div class="d-flex align-items-center gap-2 mb-2">
          <span class="badge bg-primary" style="border-radius:8px">{{ $a->kode }}</span>
          <span class="fw-bold" style="font-size:0.95rem">{{ $a->nama }}</span>
        </div>
        @if($a->alamat)
          <p class="text-muted mb-3" style="font-size:0.82rem">
            <i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $a->alamat }}
          </p>
        @endif
        <div class="d-flex gap-2">
          <a href="{{ route('alternatif.edit', $a) }}" 
             class="btn btn-warning btn-sm flex-grow-1" style="border-radius:8px">
            ✏️ Edit
          </a>
          <form action="{{ route('alternatif.destroy', $a) }}" method="POST" class="flex-grow-1"
                onsubmit="return confirm('Hapus {{ $a->nama }}?')">
            @csrf @method('DELETE')
            <button class="btn btn-danger btn-sm w-100" style="border-radius:8px">🗑️ Hapus</button>
          </form>
        </div>
      </div>
    </div>
  </div>
  @empty
  <div class="col-12">
    <div class="text-center text-muted py-5">Belum ada data alternatif.</div>
  </div>
  @endforelse
</div>
<script>
function filterKost() {
  const keyword = document.getElementById('searchKost').value.toLowerCase();
  document.querySelectorAll('.kost-item').forEach(item => {
    const nama = item.dataset.nama;
    const kode = item.dataset.kode;
    item.style.display = (nama.includes(keyword) || kode.includes(keyword)) ? '' : 'none';
  });
}
</script>
@endsection