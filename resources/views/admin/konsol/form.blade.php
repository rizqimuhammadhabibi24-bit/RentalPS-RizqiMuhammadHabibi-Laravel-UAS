@extends('layouts.admin')
@section('title', $aksi . ' Konsol')
@section('content')
<h2 class="fw-bold mb-4">{{ $aksi }} Data Konsol</h2>
<div class="card card-body">
    <form method="POST" action="{{ $konsol->exists ? route('admin.konsol.update', $konsol) : route('admin.konsol.store') }}" enctype="multipart/form-data">
        @csrf
        @if($konsol->exists) @method('PUT') @endif
        <label class="form-label">Nama Konsol</label>
        <input class="form-control mb-1" name="nama_konsol" value="{{ old('nama_konsol', $konsol->nama_konsol) }}" required>
        @error('nama_konsol') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
        <label class="form-label">Tipe Konsol</label>
        <input class="form-control mb-1" name="tipe" value="{{ old('tipe', $konsol->tipe) }}" required>
        @error('tipe') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
        <label class="form-label">Harga Sewa per Jam (Rp)</label>
        <input class="form-control mb-1" type="number" min="0" name="harga_sewa" value="{{ old('harga_sewa', $konsol->harga_sewa) }}" required>
        @error('harga_sewa') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
        <label class="form-label">Jumlah Stok</label>
        <input class="form-control mb-1" type="number" min="1" name="stok_total" value="{{ old('stok_total', $konsol->stok_total ?? 1) }}" required>
        @error('stok_total') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
        <label class="form-label">Gambar Konsol (JPG/JPEG/PNG/JFIF, maks. 5 MB)</label>
        <input class="form-control mb-1" type="file" name="gambar" accept=".jpg,.jpeg,.png,.jfif">
        @error('gambar') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
        @if($konsol->gambar)
            <div class="mb-3"><img class="thumb" src="{{ asset($konsol->gambar) }}" alt="Gambar konsol"></div>
        @endif
        @if($konsol->exists)
            <p class="text-secondary">Status saat ini: <strong>{{ $konsol->status }}</strong>. Status mengikuti stok yang tersedia.</p>
        @endif
        <div class="d-flex gap-2">
            <button class="btn btn-warning">Simpan</button>
            <a href="{{ route('admin.konsol.index') }}" class="btn btn-outline-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
