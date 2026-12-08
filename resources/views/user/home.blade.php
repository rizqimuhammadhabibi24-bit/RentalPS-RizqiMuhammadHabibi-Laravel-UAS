
@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

{{-- HERO BANNER --}}
<section class="hero-rental p-5 rounded-4 mb-5">
    <div class="row align-items-center">

        <div class="col-lg-7">
            <span class="badge text-bg-warning mb-3">
                PLAY x GAME 
            </span>

            <h1 class="display-4 fw-bold text-white">
                Mainkan Game Favoritmu,
                <span class="text-warning">Tanpa Kudu Ribet !</span>
            </h1>

            <p class="lead text-white-50">
                Sewa PlayStation dengan pilihan konsol PS2 hingga PS5.
                Pilih konsolnya, tentukan durasinya, dan harganya MURAHH POLLL!.
            </p>

            <a href="{{ route('katalog') }}"
               class="btn btn-warning btn-lg fw-semibold">
                Lihat Katalog Konsol
            </a>
        </div>

        <div class="col-lg-5 text-center d-none d-lg-block">
            <div class="hero-icon">🎮</div>
        </div>

    </div>
</section>


{{-- PILIHAN KONSOL --}}
<div class="d-flex justify-content-between align-items-center mb-3">

    <div>
        <h2 class="fw-bold mb-1">Pilihan Konsol</h2>
        <p class="text-secondary">
            Beberapa konsol yang tersedia di Rental PS.
        </p>
    </div>

    <a href="{{ route('katalog') }}"
       class="btn btn-outline-dark">
        Lihat Semua
    </a>

</div>


{{-- DAFTAR KARTU KONSOL --}}
<div class="row g-4">

    @forelse($konsol as $k)

        <div class="col-sm-6 col-lg-4">

            <div class="card h-100 product-card">

                {{-- GAMBAR KONSOL --}}
                @php
                    $gambar = $k->gambar;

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
                    class="card-img-top product-img"
                    alt="{{ $k->nama_konsol }}"
                    onerror="this.onerror=null; this.src='{{ asset('img/konsol/placeholder.svg') }}';"
                >

                <div class="card-body">

                    {{-- STATUS --}}
                    <span class="badge {{ $k->stok_tersedia > 0 ? 'text-bg-success' : 'text-bg-secondary' }}">
                        {{ $k->stok_tersedia > 0 ? 'Tersedia' : 'Sedang Disewa' }}
                    </span>

                    {{-- NAMA DAN TIPE --}}
                    <h5 class="mt-2">
                        {{ $k->nama_konsol }}
                    </h5>

                    <p class="text-secondary">
                        {{ $k->tipe }}
                    </p>

                    {{-- HARGA --}}
                    <strong class="price">
                        Rp {{ number_format($k->harga_sewa, 0, ',', '.') }} / jam
                    </strong>

                    {{-- TOMBOL DETAIL --}}
                    <div class="mt-3">
                        <a
                            href="{{ route('konsol.detail', $k) }}"
                            class="btn btn-dark w-100">
                            Detail Konsol
                        </a>
                    </div>

                </div>

            </div>

        </div>

    @empty

        <div class="col-12">
            <div class="alert alert-info">
                Belum ada data konsol tersedia.
            </div>
        </div>

    @endforelse

</div>

@endsection
