@extends('layout')
@section('content')
<h5 class="fw-bold mb-3">⚡ Perhitungan TOPSIS</h5>

@if($alternatif->isEmpty() || $kriteria->isEmpty())
  <div class="alert alert-warning">
    ⚠️ Data alternatif atau kriteria masih kosong.
    <a href="{{ route('alternatif.index') }}">Tambah alternatif</a> /
    <a href="{{ route('kriteria.index') }}">Tambah kriteria</a> terlebih dahulu.
  </div>
@else
<div class="card">
  <div class="card-header bg-white fw-bold">📋 Input Nilai Matriks Keputusan (1–5)</div>
  <div class="card-body">
    <form action="{{ route('topsis.hitung') }}" method="POST">
      @csrf
      <div class="table-responsive">
        <table class="table table-bordered text-center align-middle">
          <thead>
            <tr>
              <th>Alternatif</th>
              @foreach($kriteria as $k)
                <th>{{ $k->kode }}<br>
                  <small class="fw-normal">{{ $k->nama }}</small><br>
                  <span class="badge-{{ $k->tipe }}">{{ $k->tipe }} | w={{ $k->bobot }}</span>
                </th>
              @endforeach
            </tr>
          </thead>
          <tbody>
            @php
            $defaultMatriks = [
                'A1' => [2, 1, 4, 4, 4],
                'A2' => [3, 1, 4, 3, 3],
                'A3' => [4, 1, 2, 3, 3],
                'A4' => [3, 4, 3, 3, 3],
                'A5' => [3, 2, 5, 4, 3],
            ];
            @endphp
            @foreach($alternatif as $a)
            <tr>
            <td class="text-start fw-semibold">{{ $a->kode }} – {{ $a->nama }}</td>
            @foreach($kriteria as $j => $k)
            <td>
                <input type="number" name="matriks[{{ $a->kode }}][{{ $j }}]"
                class="form-control form-control-sm text-center mx-auto"
                style="width:65px"
                value="{{ $defaultMatriks[$a->kode][$j] ?? 3 }}"
                min="1" max="5" required>
            </td>
            @endforeach
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <button type="submit" class="btn btn-primary mt-2">▶ Hitung TOPSIS</button>
    </form>
  </div>
</div>
@endif
@endsection