
@extends('layouts.app')

@section('title', 'Checkout')

@section('content')

    <h1 class="fw-bold mb-4">Checkout Penyewaan</h1>

    <div class="row g-4">

        <!-- Form Data Penyewa -->
        <div class="col-lg-7">

            <form
                method="POST"
                action="{{ route('checkout.store') }}"
                class="card card-body"
            >

                @csrf

                <h5>Data Penyewa</h5>

                <label class="form-label mt-2">
                    NIK
                </label>

                <input
                    name="nik"
                    class="form-control"
                    value="{{ old('nik') }}"
                    required
                >

                <label class="form-label mt-3">
                    Nama Lengkap
                </label>

                <input
                    name="nama"
                    class="form-control"
                    value="{{ old('nama', auth()->user()->name) }}"
                    required
                >

                <label class="form-label mt-3">
                    Nomor HP
                </label>

                <input
                    name="no_hp"
                    class="form-control"
                    value="{{ old('no_hp') }}"
                    required
                >

                <label class="form-label mt-3">
                    Alamat
                </label>

                <textarea
                    name="alamat"
                    class="form-control"
                    rows="3"
                    required
                >{{ old('alamat') }}</textarea>

                <label class="form-label mt-3">
                    Catatan (opsional)
                </label>

                <textarea
                    name="catatan"
                    class="form-control"
                    rows="2"
                ></textarea>

                <button class="btn btn-warning btn-lg mt-4">
                    Konfirmasi Penyewaan
                </button>

            </form>

        </div>

        <!-- Ringkasan Pesanan -->
        <div class="col-lg-5">

            <div class="card card-body">

                <h5>Ringkasan Pesanan</h5>

                @php($total = 0)

                @foreach($cart as $item)

                    @php($sub = $item['harga'] * $item['durasi'] * $item['jumlah'])
                    @php($total += $sub)

                    <div class="d-flex justify-content-between py-2 border-bottom">

                        <div>
                            {{ $item['nama'] }}

                    <br>

                    <small class="text-secondary">
                        {{ $item['durasi'] }} jam × {{ $item['jumlah'] }} unit
                    </small>
                </div>

                <strong>
                    Rp {{ number_format($sub, 0, ',', '.') }}
                </strong>

            </div>

        @endforeach

        <!-- Total Pembayaran -->
        <div class="d-flex justify-content-between mt-3">

            <strong>Total</strong>

            <h4 class="price">
                Rp {{ number_format($total, 0, ',', '.') }}
            </h4>

        </div>

        <small class="text-secondary">
            Stok akan diperbarui setelah checkout berhasil.
        </small>

    </div>

</div>

</div>

@endsection
