
@extends('layouts.admin')

@section('title', 'Data Konsol')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

<div>
    <h2 class="fw-bold">Data Konsol</h2>

    <p class="text-secondary mb-0">
        Kelola konsol dan ketersediaan unit.
    </p>
</div>

<a href="{{ route('admin.konsol.create') }}" class="btn btn-warning">
    + Tambah Konsol
</a>

</div>

{{-- Form Pencarian --}}
<form class="d-flex gap-2 mb-3" method="GET">

<input
    class="form-control"
    name="keyword"
    value="{{ request('keyword') }}"
    placeholder="Cari nama, tipe, atau status..."
>

<button type="submit" class="btn btn-dark">
    Cari
</button>

<a
    href="{{ route('admin.konsol.index') }}"
    class="btn btn-outline-secondary"
>
    Reset
</a>

</form>

{{-- Tabel Data Konsol --}}
<div class="card">

<div class="table-responsive">

    <table class="table table-hover align-middle mb-0">

        <thead>
            <tr>
                <th>Gambar</th>
                <th>Nama Konsol</th>
                <th>Tipe</th>
                <th>Harga/Jam</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

    @forelse($konsol as $k)

        <tr>

            {{-- Gambar Konsol --}}
            <td>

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
                    class="thumb"
                    src="{{ $gambarUrl }}"
                    alt="{{ $k->nama_konsol }}"
                    style="width: 75px; height: 55px; object-fit: cover;"
                    onerror="this.onerror=null; this.src='{{ asset('img/konsol/placeholder.svg') }}';"
                >

            </td>

            {{-- Nama Konsol --}}
            <td class="fw-semibold">
                {{ $k->nama_konsol }}
            </td>

            {{-- Tipe Konsol --}}
            <td>
                {{ $k->tipe }}
            </td>

            {{-- Harga Sewa --}}
            <td>
                Rp {{ number_format($k->harga_sewa, 0, ',', '.') }}
            </td>

            {{-- Stok Konsol --}}
            <td>
                {{ $k->stok_tersedia }} / {{ $k->stok_total }}
            </td>

            {{-- Status Konsol --}}
            <td>

                <span class="badge {{ $k->stok_tersedia > 0 ? 'text-bg-success' : 'text-bg-secondary' }}">
                    {{ $k->status }}
                </span>

            </td>

            {{-- Tombol Aksi --}}
            <td>

                <div class="d-flex gap-1">

                    <a
                        href="{{ route('admin.konsol.show', $k) }}"
                        class="btn btn-sm btn-outline-secondary"
                    >
                        Detail
                    </a>

                    <a
                        href="{{ route('admin.konsol.edit', $k) }}"
                        class="btn btn-sm btn-outline-primary"
                    >
                            Edit
                        </a>

                        <form
                            method="POST"
                            action="{{ route('admin.konsol.destroy', $k) }}"
                            onsubmit="return confirm('Hapus data konsol ini?')"
                        >

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn btn-sm btn-outline-danger"
                            >
                                Hapus
                            </button>

                        </form>

                    </div>

                </td>

            </tr>

        @empty

            <tr>
                <td colspan="7" class="text-center py-4">
                    Data konsol belum tersedia.
                </td>
            </tr>

        @endforelse

    </tbody>

</table>

</div>

</div>

{{-- Pagination --}}
<div class="mt-3">
{{ $konsol->links() }}
</div>

@endsection
