
@extends('layouts.app')

@section('title', 'Riwayat Sewa')

@section('content')

    <h1 class="fw-bold mb-4">
        Riwayat Penyewaan Saya
    </h1>

    <!-- Tabel Riwayat Penyewaan -->
    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Detail</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($transaksi as $t)

                    <tr>

                        <td>
                            {{ $t->kode_transaksi }}
                        </td>

                        <td>
                            {{ $t->tanggal_sewa->format('d/m/Y H:i') }}
                        </td>

                        <!-- Detail Konsol yang Disewa -->
                        <td>

                            @foreach($t->detail as $d)

                                <div>
                                    {{ $d->nama_konsol }}
                                    ({{ $d->durasi_jam }} jam)
                                </div>

                            @endforeach

                        </td>

                        <td>
                            Rp {{ number_format($t->total_bayar, 0, ',', '.') }}
                        </td>

                        <!-- Status Transaksi -->
                        <td>

                            <span class="badge {{ $t->status === 'Berjalan' ? 'text-bg-warning' : ($t->status === 'Selesai' ? 'text-bg-success' : 'text-bg-secondary') }}">

                                {{ $t->status }}

                            </span>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center py-4">
                            Belum ada transaksi penyewaan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <!-- Pagination -->
    {{ $transaksi->links() }}

@endsection
