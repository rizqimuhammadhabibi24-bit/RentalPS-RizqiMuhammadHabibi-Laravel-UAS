
@extends('layouts.app')

@section('title', 'Detail Konsol')

@section('content')

<div class="row g-4">

    {{-- GAMBAR KONSOL --}}
    <div class="col-lg-6">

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
            class="img-fluid rounded-4 shadow-sm w-100 detail-img"
            src="{{ $gambarUrl }}"
            alt="{{ $konsol->nama_konsol }}"
            onerror="this.onerror=null; this.src='{{ asset('img/konsol/placeholder.svg') }}';"
        >

    </div>

    {{-- INFORMASI KONSOL --}}
    <div class="col-lg-6">

        <span class="badge {{ $konsol->stok_tersedia ? 'text-bg-success' : 'text-bg-secondary' }}">
            {{ $konsol->stok_tersedia ? 'Tersedia' : 'Sedang Disewa' }}
        </span>

        <h1 class="fw-bold mt-3">
            {{ $konsol->nama_konsol }}
        </h1>

        <p class="text-secondary fs-5">
            {{ $konsol->tipe }}
        </p>

        <h3 class="price">
            Rp {{ number_format($konsol->harga_sewa, 0, ',', '.') }}
            <small class="fs-6 text-secondary">/ jam</small>
        </h3>

        <p>
            Stok tersedia:
            <strong>{{ $konsol->stok_tersedia }}</strong>
        </p>

        {{-- FORM KERANJANG --}}
        @auth

            @if(auth()->user()->role === 'user' && $konsol->stok_tersedia > 0)

                <form
                    method="POST"
                    action="{{ route('cart.add', $konsol) }}"
                    class="card card-body mt-4"
                >

                    @csrf

                    <label class="form-label">
                        Durasi sewa (jam)
                    </label>

                    <input
                        class="form-control mb-3"
                        type="number"
                        name="durasi"
                        min="1"
                        max="24"
                        value="1"
                        required
                    >

                    <label class="form-label">
                        Jumlah unit
                    </label>

                    <input
                        class="form-control mb-3"
                        type="number"
                        name="jumlah"
                        min="1"
                        max="{{ $konsol->stok_tersedia }}"
                        value="1"
                        required
                    >

                    <button type="submit" class="btn btn-warning">
                        + Tambahkan ke Keranjang
                    </button>

                </form>

            @elseif(auth()->user()->role === 'admin')

                <a
                    href="{{ route('admin.konsol.index') }}"
                    class="btn btn-dark"
                >
                    Kelola Konsol
                </a>

            @else

                <p class="text-danger">
                    Konsol sedang tidak tersedia.
                </p>

            @endif

        @else

            <a href="{{ route('login') }}" class="btn btn-warning">
                Login untuk Menyewa
            </a>

        @endauth

        <a href="{{ route('katalog') }}" class="btn btn-link mt-3">
            ← Kembali ke katalog
        </a>

    </div>

</div>

@endsection
