
@extends('layouts.admin')

@section('title', 'Detail Konsol')

@section('content')

<h2 class="fw-bold mb-4">Detail Konsol</h2>

<div class="card card-body">
    <div class="row g-3">

        <div class="col-md-4">

            @php
                $gambar = $konsol->gambar;

                if ($gambar && str_starts_with($gambar, 'storage/')) {
                    $gambarUrl = asset($gambar);
                } else {
                    $gambarUrl = $gambar
                        ? asset('img/konsol/' . basename($gambar))
                        : asset('img/konsol/placeholder.svg');
                }
            @endphp

            <img
                src="{{ $gambarUrl }}"
                alt="{{ $konsol->nama_konsol }}"
                class="img-fluid rounded"
                onerror="this.onerror=null; this.src='{{ asset('img/konsol/placeholder.svg') }}';"
            >

        </div>

        <div class="col-md-8">

            <h4>{{ $konsol->nama_konsol }}</h4>

            <p>Tipe: {{ $konsol->tipe }}</p>

            <p>
                Harga sewa:
                Rp {{ number_format($konsol->harga_sewa, 0, ',', '.') }} / jam
            </p>

            <p>
                Stok: {{ $konsol->stok_tersedia }}
                dari {{ $konsol->stok_total }}
            </p>

            <p>Status: {{ $konsol->status }}</p>

            <a href="{{ route('admin.konsol.edit', $konsol) }}"
               class="btn btn-primary">
                Edit
            </a>

            <a href="{{ route('admin.konsol.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </div>

    </div>
</div>

@endsection
