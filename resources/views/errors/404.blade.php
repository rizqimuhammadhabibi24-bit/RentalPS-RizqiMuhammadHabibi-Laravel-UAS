
@extends('layouts.app')

@section('content')
<div class="container text-center py-5">
    <h1 class="display-1 fw-bold text-warning">404</h1>
    <h3 class="mb-3">Halaman Tidak Ditemukan</h3>

    <p class="mb-4">
        Maaf, halaman yang Anda cari tidak ditemukan.
    </p>

    <a href="{{ url('/') }}" class="btn btn-primary">
        Kembali ke Beranda
    </a>
</div>
@endsection