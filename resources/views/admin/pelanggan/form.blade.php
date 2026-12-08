@extends('layouts.admin')
@section('title', $aksi . ' Pelanggan')
@section('content')
<h2 class="fw-bold mb-4">{{ $aksi }} Data Pelanggan</h2>
<div class="card card-body">
    <form method="POST" action="{{ $pelanggan->exists ? route('admin.pelanggan.update', $pelanggan) : route('admin.pelanggan.store') }}">
        @csrf
        @if($pelanggan->exists) @method('PUT') @endif
        <label class="form-label">NIK</label>
        <input class="form-control mb-3" name="nik" value="{{ old('nik', $pelanggan->nik) }}" required>
        <label class="form-label">Nama Pelanggan</label>
        <input class="form-control mb-3" name="nama" value="{{ old('nama', $pelanggan->nama) }}" required>
        <label class="form-label">Nomor HP</label>
        <input class="form-control mb-3" name="no_hp" value="{{ old('no_hp', $pelanggan->no_hp) }}" required>
        <label class="form-label">Alamat</label>
        <textarea class="form-control mb-3" name="alamat" rows="3" required>{{ old('alamat', $pelanggan->alamat) }}</textarea>
        <div class="d-flex gap-2">
            <button class="btn btn-warning">Simpan</button>
            <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-outline-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
