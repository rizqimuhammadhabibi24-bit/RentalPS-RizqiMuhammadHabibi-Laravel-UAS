
@extends('layouts.app')

@section('content')
<div class="container text-center py-5">
    <h1 class="display-1 fw-bold text-danger">403</h1>
    <h3 class="mb-3">Akses Ditolak</h3>

    <p class="mb-4">
        Anda tidak memiliki izin untuk mengakses halaman ini.
    </p>

    <a href="{{ url('/') }}" class="btn btn-primary">
        Kembali ke Beranda
    </a>
</div>
@endsection