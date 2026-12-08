@extends('layouts.admin')
@section('title', 'Detail Pelanggan')
@section('content')
<h2 class="fw-bold mb-4">Detail Pelanggan</h2>
<div class="card card-body">
    <p><strong>NIK:</strong> {{ $pelanggan->nik }}</p>
    <p><strong>Nama:</strong> {{ $pelanggan->nama }}</p>
    <p><strong>Nomor HP:</strong> {{ $pelanggan->no_hp }}</p>
    <p><strong>Alamat:</strong> {{ $pelanggan->alamat }}</p>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.pelanggan.edit', $pelanggan) }}" class="btn btn-primary">Edit</a>
        <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection
