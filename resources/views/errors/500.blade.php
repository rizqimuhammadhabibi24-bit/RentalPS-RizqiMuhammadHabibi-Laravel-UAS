
@extends('layouts.app')

@section('content')
<div class="container text-center py-5">
    <h1 class="display-1 fw-bold text-danger">500</h1>
    <h3 class="mb-3">Kesalahan Server</h3>

    <p class="mb-4">
        Maaf, terjadi kesalahan pada sistem.
        Silakan coba kembali beberapa saat lagi.
    </p>

    <a href="{{ url('/') }}" class="btn btn-primary">
        Kembali ke Beranda
    </a>
</div>
@endsection