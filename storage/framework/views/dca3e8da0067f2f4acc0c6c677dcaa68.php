<?php $__env->startSection('title', 'Data Pelanggan'); ?>

<?php $__env->startSection('content'); ?>

    <!-- Header Halaman -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

        <div>
            <h2 class="fw-bold">Data Pelanggan</h2>
            <p class="text-secondary mb-0">
                Kelola data penyewa.
            </p>
        </div>

        <a href="<?php echo e(route('admin.pelanggan.create')); ?>" class="btn btn-warning">
            + Tambah Pelanggan
        </a>

    </div>

    <!-- Form Pencarian -->
    <form class="d-flex gap-2 mb-3" method="GET">

        <input
            class="form-control"
            name="keyword"
            value="<?php echo e(request('keyword')); ?>"
            placeholder="Cari NIK, nama, atau nomor HP..."
        >

        <button class="btn btn-dark">
            Cari
        </button>

        <a
            href="<?php echo e(route('admin.pelanggan.index')); ?>"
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

                    <?php $__empty_1 = true; $__currentLoopData = $pelanggan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                        <tr>
                            <td><?php echo e($p->nik); ?></td>
                            <td><?php echo e($p->nama); ?></td>
                            <td><?php echo e($p->no_hp); ?></td>
                            <td><?php echo e($p->alamat); ?></td>

                            <td>
                                <div class="d-flex gap-1">

                                    <!-- Tombol Detail -->
                                    <a
                                        class="btn btn-sm btn-outline-secondary"
                                        href="<?php echo e(route('admin.pelanggan.show', $p)); ?>"
                                    >
                                        Detail
                                    </a>

                                    <!-- Tombol Edit -->
                                    <a
                                        class="btn btn-sm btn-outline-primary"
                                        href="<?php echo e(route('admin.pelanggan.edit', $p)); ?>"
                                    >
                                        Edit
                                    </a>

                                    <!-- Tombol Hapus -->
                                    <form
                                        method="POST"
                                        action="<?php echo e(route('admin.pelanggan.destroy', $p)); ?>"
                                        onsubmit="return confirm('Hapus pelanggan?')"
                                    >
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>

                                        <button class="btn btn-sm btn-outline-danger">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                        <tr>
                            <td colspan="5" class="text-center py-4">
                                Belum ada data pelanggan.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

    <!-- Pagination -->
    <div class="mt-3">
        <?php echo e($pelanggan->links()); ?>

    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\RentalPS-Rizqi-Muhammad-Habibi-Laravel-UAS\resources\views/admin/pelanggan/index.blade.php ENDPATH**/ ?>