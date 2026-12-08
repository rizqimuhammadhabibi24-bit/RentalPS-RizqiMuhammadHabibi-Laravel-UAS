
@extends('layouts.admin')

@section('title', 'Detail Transaksi')

@section('content')

    <!-- Header Halaman -->
    <div class="d-flex justify-content-between mb-4">

        <div>
            <h2 class="fw-bold">Detail Transaksi</h2>

            <p class="text-secondary">
                {{ $transaksi->kode_transaksi }}
            </p>
        </div>

        <a
            href="{{ route('admin.transaksi.index') }}"
            class="btn btn-outline-secondary align-self-start"
        >
            Kembali
        </a>

    </div>

    <!-- Konten Detail Transaksi -->
    <div class="row g-3">

        <!-- Informasi Penyewa dan Item Penyewaan -->
        <div class="col-lg-7">

            <div class="card card-body">

                <h5>Informasi Penyewa</h5>

                <p class="mb-1">
                    <strong>Nama:</strong>
                    {{ $transaksi->pelanggan->nama }}
                </p>

                <p class="mb-1">
                    <strong>NIK:</strong>
                    {{ $transaksi->pelanggan->nik }}
                </p>

                <p class="mb-1">
                    <strong>No. HP:</strong>
                    {{ $transaksi->pelanggan->no_hp }}
                </p>

                <p>
                    <strong>Alamat:</strong>
                    {{ $transaksi->pelanggan->alamat }}
                </p>

                <hr>

                <!-- Item Penyewaan -->
                <h5>Item Penyewaan</h5>

                <div class="table-responsive">

                    <table class="table">

                        <thead>
                            <tr>
                                <th>Konsol</th>
                                <th>Durasi</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($transaksi->detail as $d)

                                <tr>

                                    <td>
                                        {{ $d->nama_konsol }}
                                        <br>
                                        <small>{{ $d->tipe }}</small>
                                    </td>

                                    <td>
                                        {{ $d->durasi_jam }} jam
                                    </td>

                                    <td>
                                        {{ $d->jumlah }}
                                    </td>

                                    <td>
                                        Rp {{ number_format($d->subtotal, 0, ',', '.') }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <!-- Total Pembayaran -->
                <h4 class="text-end price">
                    Total: Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}
                </h4>

            </div>

        </div>

        <!-- Status Transaksi -->
        <div class="col-lg-5">

            <div class="card card-body">

                <h5>Status Transaksi</h5>

                <p>
                    <strong>{{ $transaksi->status }}</strong>
                </p>

                <p class="small text-secondary">
                    Tanggal sewa:
                    {{ $transaksi->tanggal_sewa->format('d/m/Y H:i') }}
                </p>

                @if($transaksi->dikembalikan_pada)

                    <p class="small text-success">
                        Dikembalikan:
                        {{ $transaksi->dikembalikan_pada->format('d/m/Y H:i') }}
                    </p>

                @endif

                <!-- Tombol Pengembalian dan Pembatalan -->
                @if($transaksi->status === 'Berjalan')

                    <form
                        method="POST"
                        action="{{ route('admin.transaksi.return', $transaksi) }}"
                        onsubmit="return confirm('Konfirmasi pengembalian seluruh konsol pada transaksi ini?')"
                    >

                        @csrf

                        <button class="btn btn-success w-100 mb-3">
                            Konfirmasi Pengembalian
                        </button>

                    </form>

                    <form
                        method="POST"
                        action="{{ route('admin.transaksi.status', $transaksi) }}"
                        onsubmit="return confirm('Batalkan transaksi dan kembalikan stok?')"
                    >

                        @csrf

                        <input
                            type="hidden"
                            name="status"
                            value="Dibatalkan"
                        >

                        <button class="btn btn-outline-danger w-100">
                            Batalkan Transaksi
                        </button>

                    </form>

                @endif

            </div>

        </div>

    </div>

@endsection
