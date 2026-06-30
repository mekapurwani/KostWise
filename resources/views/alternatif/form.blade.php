@extends('layout')
@section('content')
<div class="card" style="max-width:500px">
  <div class="card-header fw-bold">
    {{ $item ? '✏️ Edit Alternatif' : '➕ Tambah Alternatif' }}
  </div>
  <div class="card-body">
    <form action="{{ $item ? route('alternatif.update',$item) : route('alternatif.store') }}" method="POST">
      @csrf
      @if($item) @method('PUT') @endif

      <div class="mb-3">
        <label class="form-label fw-semibold">Kode <small class="text-muted">(contoh: A6)</small></label>
        <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror"
               value="{{ old('kode', $item?->kode) }}" placeholder="A6">
        @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Nama Kost</label>
        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
               value="{{ old('nama', $item?->nama) }}" placeholder="Nama lengkap kost">
        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">URL Foto <small class="text-muted">(opsional)</small></label>
        <input type="url" name="foto" class="form-control @error('foto') is-invalid @enderror"
               value="{{ old('foto', $item?->foto) }}" placeholder="https://...">
        @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror

        {{-- Preview foto kalau sudah ada --}}
        @if($item?->foto)
          <img src="{{ $item->foto }}" class="mt-2 rounded" style="width:100%;max-height:180px;object-fit:cover">
        @endif
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Alamat <small class="text-muted">(opsional)</small></label>
        <input type="text" name="alamat" class="form-control @error('alamat') is-invalid @enderror"
              value="{{ old('alamat', $item?->alamat) }}" 
              placeholder="Jl. Contoh No. 1, Singaraja, Bali">
        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">💾 Simpan</button>
        <a href="{{ route('alternatif.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection