
@extends('layouts.admin')

@section('title', 'Transaksi')

@section('content')

    <!-- Judul Halaman -->
    <h2 class="fw-bold">Transaksi Penyewaan</h2>

    <p class="text-secondary">
        Daftar seluruh transaksi yang dilakukan pengunjung.
    </p>

    <!-- Form Pencarian dan Filter -->
    <form class="row g-2 mb-3" method="GET">

        <div class="col-md-6">
            <input
                class="form-control"
                name="keyword"
                value="{{ request('keyword') }}"
                placeholder="Cari kode transaksi, nama, NIK, atau no. HP pelanggan"
            >
        </div>

        <div class="col-md-3">
            <select class="form-select" name="status">

                <option value="">Semua status</option>

                @foreach(['Berjalan', 'Selesai', 'Dibatalkan'] as $s)

                    <option
                        value="{{ $s }}"
                        @selected(request('status') === $s)
                    >
                        {{ $s }}
                    </option>

                @endforeach

            </select>
        </div>

        <div class="col-md-3 d-flex gap-2">

            <button class="btn btn-dark">
                Filter
            </button>

            <a
                href="{{ route('admin.transaksi.index') }}"
                class="btn btn-outline-secondary"
            >
                Reset
            </a>

        </div>

    </form>

    <!-- Tabel Transaksi -->
    <div class="card">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead>
                    <tr>
                        <th>Kode Transaksi</th>
                        <th>Pelanggan</th>
                        <th>Tanggal Sewa</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($transaksi as $t)

                        <tr>

                            <td class="fw-semibold">
                                {{ $t->kode_transaksi }}
                            </td>

                            <td>
                                {{ $t->pelanggan->nama }}
                            </td>

                            <td>
                                {{ $t->tanggal_sewa->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                Rp {{ number_format($t->total_bayar, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="badge {{
                                    $t->status === 'Berjalan'
                                        ? 'text-bg-warning'
                                        : ($t->status === 'Selesai'
                                            ? 'text-bg-success'
                                            : 'text-bg-secondary')
                                }}">
                                    {{ $t->status }}
                                </span>
                            </td>

                            <td>
                                <a
                                    href="{{ route('admin.transaksi.show', $t) }}"
                                    class="btn btn-sm btn-outline-primary"
                                >
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center py-4">
                                Belum ada transaksi.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <!-- Pagination -->
    <div class="mt-3">
        {{ $transaksi->links() }}
    </div>

@endsection
