
@extends('layouts.app')

@section('title', 'Katalog Konsol')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h1 class="fw-bold">Katalog PlayStation</h1>
        <p class="text-secondary">Pilih konsol yang ingin kamu sewa.</p>
    </div>

    <form class="d-flex gap-2" method="GET">
        <input
            class="form-control"
            name="keyword"
            value="{{ request('keyword') }}"
            placeholder="Cari nama atau tipe..."
        >

        <button type="submit" class="btn btn-dark">
            Cari
        </button>
    </form>
</div>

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

                    {{-- STATUS KONSOL --}}
                    <span class="badge {{ $k->stok_tersedia ? 'text-bg-success' : 'text-bg-secondary' }}">
                        {{ $k->stok_tersedia ? 'Tersedia ('.$k->stok_tersedia.')' : 'Sedang Disewa' }}
                    </span>

                    {{-- INFORMASI KONSOL --}}
                    <h5 class="mt-2">
                        {{ $k->nama_konsol }}
                    </h5>

                    <p class="text-secondary">
                        {{ $k->tipe }}
                    </p>

                    <strong class="price">
                        Rp {{ number_format($k->harga_sewa, 0, ',', '.') }} / jam
                    </strong>

                    {{-- TOMBOL DETAIL --}}
                    <a
                        class="btn btn-dark w-100 mt-3"
                        href="{{ route('konsol.detail', $k) }}"
                    >
                        Lihat Detail
                    </a>

                </div>
            </div>

        </div>

    @empty

        <div class="col-12">
            <div class="alert alert-info">
                Data konsol tidak ditemukan.
            </div>
        </div>

    @endforelse

</div>

{{-- PAGINATION --}}
<div class="mt-4">
    {{ $konsol->links() }}
</div>

@endsection
