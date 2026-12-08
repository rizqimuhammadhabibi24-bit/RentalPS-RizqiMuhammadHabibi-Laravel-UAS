<?php $__env->startSection('title', 'Detail Konsol'); ?>

<?php $__env->startSection('content'); ?>

<h2 class="fw-bold mb-4">Detail Konsol</h2>

<div class="card card-body">
    <div class="row g-3">

        <div class="col-md-4">

            <?php
                $gambar = $konsol->gambar;

                if ($gambar && str_starts_with($gambar, 'storage/')) {
                    $gambarUrl = asset($gambar);
                } else {
                    $gambarUrl = $gambar
                        ? asset('img/konsol/' . basename($gambar))
                        : asset('img/konsol/placeholder.svg');
                }
            ?>

            <img
                src="<?php echo e($gambarUrl); ?>"
                alt="<?php echo e($konsol->nama_konsol); ?>"
                class="img-fluid rounded"
                onerror="this.onerror=null; this.src='<?php echo e(asset('img/konsol/placeholder.svg')); ?>';"
            >

        </div>

        <div class="col-md-8">

            <h4><?php echo e($konsol->nama_konsol); ?></h4>

            <p>Tipe: <?php echo e($konsol->tipe); ?></p>

            <p>
                Harga sewa:
                Rp <?php echo e(number_format($konsol->harga_sewa, 0, ',', '.')); ?> / jam
            </p>

            <p>
                Stok: <?php echo e($konsol->stok_tersedia); ?>

                dari <?php echo e($konsol->stok_total); ?>

            </p>

            <p>Status: <?php echo e($konsol->status); ?></p>

            <a href="<?php echo e(route('admin.konsol.edit', $konsol)); ?>"
               class="btn btn-primary">
                Edit
            </a>

            <a href="<?php echo e(route('admin.konsol.index')); ?>"
               class="btn btn-secondary">
                Kembali
            </a>

        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\RentalPS-Rizqi-Muhammad-Habibi-Laravel-UAS\resources\views/admin/konsol/show.blade.php ENDPATH**/ ?>