<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>

    <!-- Header Dashboard -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold">Dashboard Admin</h2>

            <p class="text-secondary">
                Ringkasan Sistem Informasi Rental PlayStation.
            </p>
        </div>

        <span class="badge text-bg-dark">
            <?php echo e(now()->format('d M Y')); ?>

        </span>

    </div>

    <!-- Statistik Dashboard -->
    <div class="row g-3 mb-4">

        <?php $__currentLoopData = [
            ['Total Konsol', $jumlahKonsol, '🎮'],
            ['Pelanggan', $jumlahPelanggan, '👥'],
            ['Transaksi', $jumlahTransaksi, '🧾'],
            ['Unit Tersedia', $tersedia, '✅'],
            ['Unit Disewa', $disewa, '⏳']
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

    <div class="col-sm-6 col-xl">

       <div class="card stat-card">

          <div class="card-body">

              <div class="text-secondary">
                    <?php echo e($item[0]); ?>

                </div>

        <div class="d-flex justify-content-between align-items-center">

                    <h2 class="fw-bold mb-0">
                        <?php echo e($item[1]); ?>

                </h2>

                  <span class="fs-2">
                  <?php echo e($item[2]); ?>

              </span>

              </div>

          </div>

     </div>

    </div>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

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

            <?php $__empty_1 = true; $__currentLoopData = $transaksiTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                <tr>

                    <td>
                       <a href="<?php echo e(route('admin.transaksi.show', $t)); ?>">
                            <?php echo e($t->kode_transaksi); ?>

                      </a>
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
                        <?php echo e($t->status); ?>

                    </td>

                </tr>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                <tr>
                    <td colspan="5" class="text-center py-4">
                        Belum ada transaksi.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\RentalPS-Rizqi-Muhammad-Habibi-Laravel-UAS\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>