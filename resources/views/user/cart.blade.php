
@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')

    <h1 class="fw-bold mb-4">Keranjang Penyewaan</h1>

    @if(empty($cart))

        <!-- Tampilan Keranjang Kosong -->
        <div class="card card-body text-center py-5">

            <div class="display-3">🛒</div>

            <h4>Keranjang masih kosong</h4>

            <a href="{{ route('katalog') }}" class="btn btn-warning mt-3">
                Cari Konsol
            </a>

        </div>

    @else

<!-- Tabel Keranjang -->
<div class="table-responsive">

    <table class="table align-middle">

    <thead>
        <tr>
            <th>Konsol</th>
            <th>Harga/Jam</th>
            <th>Durasi</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
            <th></th>
        </tr>
    </thead>

    <tbody>

            @php($total = 0)

            @foreach($cart as $item)

                @php($sub = $item['harga'] * $item['durasi'] * $item['jumlah'])
                @php($total += $sub)

                <tr>

            <td>
                <strong>{{ $item['nama'] }}</strong>
                <br>
                <small class="text-secondary">
                    {{ $item['tipe'] }}
                </small>
            </td>

            <td>
                Rp {{ number_format($item['harga'], 0, ',', '.') }}
            </td>

            <!-- Form Ubah Durasi dan Jumlah -->
            <td>

                <form
            method="POST"
            action="{{ route('cart.update', $item['id']) }}"
            class="d-flex gap-2"
        >

            @csrf

            <input
                class="form-control form-control-sm"
                style="width: 75px"
                type="number"
                name="durasi"
                value="{{ $item['durasi'] }}"
                min="1"
                max="24"
            >

            <input
                class="form-control form-control-sm"
                style="width: 65px"
                type="number"
                name="jumlah"
                value="{{ $item['jumlah'] }}"
                min="1"
            >

            <button class="btn btn-sm btn-outline-primary">
                Ubah
            </button>

                </form>

            </td>

            <td>
                {{ $item['jumlah'] }}
            </td>

            <td>
                Rp {{ number_format($sub, 0, ',', '.') }}
            </td>

            <!-- Tombol Hapus -->
            <td>

                <form
                    method="POST"
                    action="{{ route('cart.remove', $item['id']) }}"
                >

                    @csrf

                    <button class="btn btn-sm btn-outline-danger">
                        Hapus
                    </button>

                </form>

            </td>

        </tr>

    @endforeach

        </tbody>

    </table>

</div>

<!-- Total dan Tombol Checkout -->
<div class="d-flex justify-content-between align-items-center border-top pt-3">

    <a href="{{ route('katalog') }}" class="btn btn-outline-dark">
        Tambah Konsol
    </a>

    <div class="text-end">

        <div class="text-secondary">
            Total penyewaan
        </div>

        <h3 class="price">
            Rp {{ number_format($total, 0, ',', '.') }}
        </h3>

        <a href="{{ route('checkout') }}" class="btn btn-warning btn-lg">
            Lanjut Checkout
        </a>

    </div>

</div>

@endif

@endsection
