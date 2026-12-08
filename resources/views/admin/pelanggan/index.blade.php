
@extends('layouts.admin')

@section('title', 'Data Pelanggan')

@section('content')

    <!-- Header Halaman -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

        <div>
            <h2 class="fw-bold">Data Pelanggan</h2>
            <p class="text-secondary mb-0">
                Kelola data penyewa.
            </p>
        </div>

        <a href="{{ route('admin.pelanggan.create') }}" class="btn btn-warning">
            + Tambah Pelanggan
        </a>

    </div>

    <!-- Form Pencarian -->
    <form class="d-flex gap-2 mb-3" method="GET">

        <input
            class="form-control"
            name="keyword"
            value="{{ request('keyword') }}"
            placeholder="Cari NIK, nama, atau nomor HP..."
        >

        <button class="btn btn-dark">
            Cari
        </button>

        <a
            href="{{ route('admin.pelanggan.index') }}"
            class="btn btn-outline-secondary"
        >
            Reset
        </a>

    </form>

    <!-- Tabel Data Pelanggan -->
    <div class="card">

<div class="table-responsive">

<table class="table table-hover mb-0">

<thead>
<tr>
    <th>NIK</th>
    <th>Nama</th>
    <th>No. HP</th>
    <th>Alamat</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

@forelse($pelanggan as $p)

    <tr>
        <td>{{ $p->nik }}</td>
        <td>{{ $p->nama }}</td>
        <td>{{ $p->no_hp }}</td>
        <td>{{ $p->alamat }}</td>

        <td>
            <div class="d-flex gap-1">

                <!-- Tombol Detail -->
                <a
                    class="btn btn-sm btn-outline-secondary"
                    href="{{ route('admin.pelanggan.show', $p) }}"
                >
                    Detail
                </a>

                <!-- Tombol Edit -->
                <a
                    class="btn btn-sm btn-outline-primary"
                    href="{{ route('admin.pelanggan.edit', $p) }}"
                >
                    Edit
                </a>

                <!-- Tombol Hapus -->
                <form
                    method="POST"
                    action="{{ route('admin.pelanggan.destroy', $p) }}"
                    onsubmit="return confirm('Hapus pelanggan?')"
                >
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-sm btn-outline-danger">
                     Hapus
                 </button>

             </form>

            </div>
        </td>

    </tr>

@empty

    <tr>
        <td colspan="5" class="text-center py-4">
            Belum ada data pelanggan.
        </td>
    </tr>

@endforelse

</tbody>

</table>

</div>

</div>

<!-- Pagination -->
<div class="mt-3">
{{ $pelanggan->links() }}
</div>

@endsection
