
@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    <!-- Header Dashboard -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold">Dashboard Admin</h2>

            <p class="text-secondary">
                Ringkasan Sistem Informasi Rental PlayStation.
            </p>
        </div>

        <span class="badge text-bg-dark">
            {{ now()->format('d M Y') }}
        </span>

    </div>

    <!-- Statistik Dashboard -->
    <div class="row g-3 mb-4">

        @foreach([
            ['Total Konsol', $jumlahKonsol, '🎮'],
            ['Pelanggan', $jumlahPelanggan, '👥'],
            ['Transaksi', $jumlahTransaksi, '🧾'],
            ['Unit Tersedia', $tersedia, '✅'],
            ['Unit Disewa', $disewa, '⏳']
        ] as $item)

    <div class="col-sm-6 col-xl">

       <div class="card stat-card">

          <div class="card-body">

              <div class="text-secondary">
                    {{ $item[0] }}
                </div>

        <div class="d-flex justify-content-between align-items-center">

                    <h2 class="fw-bold mb-0">
                        {{ $item[1] }}
                </h2>

                  <span class="fs-2">
                  {{ $item[2] }}
              </span>

              </div>

          </div>

     </div>

    </div>

@endforeach

</div>

<!-- Tabel Transaksi Terbaru -->
<div class="card">

<div class="card-header bg-white fw-bold py-3">
    Transaksi Terbaru
</div>

<div class="table-responsive">

    <table class="table mb-0">

        <thead>
            <tr>
                <th>Kode</th>
                <th>Pelanggan</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

            @forelse($transaksiTerbaru as $t)

                <tr>

                    <td>
                       <a href="{{ route('admin.transaksi.show', $t) }}">
                            {{ $t->kode_transaksi }}
                      </a>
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
                        {{ $t->status }}
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="5" class="text-center py-4">
                        Belum ada transaksi.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

</div>

@endsection
