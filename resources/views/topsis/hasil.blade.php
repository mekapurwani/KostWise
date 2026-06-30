@extends('layout')
@section('content')
<div class="d-flex gap-2 mb-4">
  <a href="{{ route('topsis.index') }}" class="btn btn-outline-secondary">← Hitung Ulang</a>
  <form action="{{ route('topsis.export-pdf') }}" method="POST" class="d-inline">
    @csrf
    <button type="submit" class="btn btn-danger">
      <i class="bi bi-file-earmark-pdf-fill me-1"></i> Export PDF
    </button>
  </form>
  <form action="{{ route('topsis.export-excel') }}" method="POST" class="d-inline">
    @csrf
    <button type="submit" class="btn btn-success">
      <i class="bi bi-file-earmark-excel-fill me-1"></i> Export Excel
    </button>
  </form>
</div>

{{-- RANKING --}}
<div class="card mb-4">
  <div class="card-header bg-success text-white fw-bold">🏆 Hasil Ranking Akhir</div>
  <div class="card-body table-responsive">
    <table class="table table-bordered text-center align-middle">
      <thead><tr><th>Ranking</th><th>Kode</th><th>Nama Kost</th><th>Nilai V</th><th>Status</th></tr></thead>
      <tbody>
        @php $ket=['🥇 Terbaik','🥈 Baik','🥉 Baik','Cukup','Kurang']; @endphp
        @foreach($ranking as $urut => $i)
          @php $alt = $alternatif[$i]; @endphp
          <tr class="{{ $urut===0?'table-success fw-bold':'' }}">
            <td>{{ $urut+1 }}</td>
            <td>{{ $alt->kode }}</td>
            <td class="text-start">
              @if($alt->foto)
                <img src="{{ $alt->foto }}" style="width:50px;height:40px;object-fit:cover;border-radius:4px;margin-right:8px">
              @endif
              {{ $alt->nama }}
            </td>
            <td>{{ number_format($V[$i],4) }}</td>
            <td>{{ $ket[$urut] ?? '-' }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

{{-- MATRIKS R & Y & IDEAL & D (sama strukturnya) --}}
<div class="card mb-3">
  <div class="card-header bg-white fw-bold">Matriks Ternormalisasi (R)</div>
  <div class="card-body table-responsive">
    <table class="table table-sm table-bordered text-center">
      <thead><tr><th>Alt</th>@foreach($kriteria as $k)<th>{{$k->kode}}</th>@endforeach</tr></thead>
      <tbody>
        @foreach($alternatif as $i => $a)
        <tr><td>{{$a->kode}}</td>@foreach($R[$i] as $v)<td>{{number_format($v,4)}}</td>@endforeach</tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<div class="card mb-3">
  <div class="card-header bg-white fw-bold">Matriks Terbobot (Y)</div>
  <div class="card-body table-responsive">
    <table class="table table-sm table-bordered text-center">
      <thead><tr><th>Alt</th>@foreach($kriteria as $k)<th>{{$k->kode}}</th>@endforeach</tr></thead>
      <tbody>
        @foreach($alternatif as $i => $a)
        <tr><td>{{$a->kode}}</td>@foreach($Y[$i] as $v)<td>{{number_format($v,4)}}</td>@endforeach</tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<div class="card mb-3">
  <div class="card-header bg-white fw-bold">Solusi Ideal A⁺ dan A⁻</div>
  <div class="card-body table-responsive">
    <table class="table table-sm table-bordered text-center">
      <thead><tr><th></th>@foreach($kriteria as $k)<th>{{$k->kode}}</th>@endforeach</tr></thead>
      <tbody>
        <tr><td class="fw-bold text-success">A⁺</td>@foreach($Apos as $v)<td>{{number_format($v,4)}}</td>@endforeach</tr>
        <tr><td class="fw-bold text-danger">A⁻</td>@foreach($Aneg as $v)<td>{{number_format($v,4)}}</td>@endforeach</tr>
      </tbody>
    </table>
  </div>
</div>

<div class="card mb-3">
  <div class="card-header bg-white fw-bold">Jarak D⁺, D⁻ & Nilai Preferensi V</div>
  <div class="card-body table-responsive">
    <table class="table table-bordered text-center">
      <thead><tr><th>Alt</th><th>D⁺</th><th>D⁻</th><th>V</th></tr></thead>
      <tbody>
        @foreach($alternatif as $i => $a)
        <tr>
          <td>{{$a->kode}}</td>
          <td>{{number_format($Dpos[$i],4)}}</td>
          <td>{{number_format($Dneg[$i],4)}}</td>
          <td class="fw-bold">{{number_format($V[$i],4)}}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection