<?php $__env->startSection('title', 'Transaksi'); ?>

<?php $__env->startSection('content'); ?>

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
                value="<?php echo e(request('keyword')); ?>"
                placeholder="Cari kode transaksi, nama, NIK, atau no. HP pelanggan"
            >
        </div>

        <div class="col-md-3">
            <select class="form-select" name="status">

                <option value="">Semua status</option>

                <?php $__currentLoopData = ['Berjalan', 'Selesai', 'Dibatalkan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <option
                        value="<?php echo e($s); ?>"
                        <?php if(request('status') === $s): echo 'selected'; endif; ?>
                    >
                        <?php echo e($s); ?>

                    </option>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </select>
        </div>

        <div class="col-md-3 d-flex gap-2">

            <button class="btn btn-dark">
                Filter
            </button>

            <a
                href="<?php echo e(route('admin.transaksi.index')); ?>"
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

                    <?php $__empty_1 = true; $__currentLoopData = $transaksi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                        <tr>

                            <td class="fw-semibold">
                                <?php echo e($t->kode_transaksi); ?>

                            </td>

                            <td>
                                <?php echo e($t->pelanggan->nama); ?>

                            </td>

                            <td>
                                <?php echo e($t->tanggal_sewa->format('d/m/Y H:i')); ?>

                            </td>

                            <td>
                                Rp <?php echo e(number_format($t->total_bayar, 0, ',', '.')); ?>

                            </td>

                            <td>
                                <span class="badge <?php echo e($t->status === 'Berjalan'
                                        ? 'text-bg-warning'
                                        : ($t->status === 'Selesai'
                                            ? 'text-bg-success'
                                            : 'text-bg-secondary')); ?>">
                                    <?php echo e($t->status); ?>

                                </span>
                            </td>

                            <td>
                                <a
                                    href="<?php echo e(route('admin.transaksi.show', $t)); ?>"
                                    class="btn btn-sm btn-outline-primary"
                                >
                                    Detail
                                </a>
                            </td>

                        </tr>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                        <tr>
                            <td colspan="6" class="text-center py-4">
                                Belum ada transaksi.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

    <!-- Pagination -->
    <div class="mt-3">
        <?php echo e($transaksi->links()); ?>

    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\RentalPS-Rizqi-Muhammad-Habibi-Laravel-UAS\resources\views/admin/transaksi/index.blade.php ENDPATH**/ ?>