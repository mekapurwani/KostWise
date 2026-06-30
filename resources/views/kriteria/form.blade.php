@extends('layout')
@section('content')
<div class="card" style="max-width:500px">
  <div class="card-header fw-bold">
    {{ $item ? '✏️ Edit Kriteria' : '➕ Tambah Kriteria' }}
  </div>
  <div class="card-body">
    <form action="{{ $item ? route('kriteria.update',$item) : route('kriteria.store') }}" method="POST">
      @csrf
      @if($item) @method('PUT') @endif

      <div class="mb-3">
        <label class="form-label fw-semibold">Kode <small class="text-muted">(contoh: C6)</small></label>
        <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror"
               value="{{ old('kode', $item?->kode) }}" placeholder="C6">
        @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Nama Kriteria</label>
        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
               value="{{ old('nama', $item?->nama) }}" placeholder="cth: Luas Kamar">
        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Tipe</label>
        <select name="tipe" class="form-select @error('tipe') is-invalid @enderror">
          <option value="">-- Pilih tipe --</option>
          <option value="benefit" {{ old('tipe',$item?->tipe)=='benefit'?'selected':'' }}>Benefit (semakin besar semakin baik)</option>
          <option value="cost"    {{ old('tipe',$item?->tipe)=='cost'   ?'selected':'' }}>Cost (semakin kecil semakin baik)</option>
        </select>
        @error('tipe')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Bobot (1–10)</label>
        <input type="number" name="bobot" class="form-control @error('bobot') is-invalid @enderror"
               value="{{ old('bobot', $item?->bobot) }}" min="1" max="10">
        @error('bobot')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">💾 Simpan</button>
        <a href="{{ route('kriteria.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection