


<?php $__env->startSection('content'); ?>
<div class="container text-center py-5">
    <h1 class="display-1 fw-bold text-warning">404</h1>
    <h3 class="mb-3">Halaman Tidak Ditemukan</h3>

    <p class="mb-4">
        Maaf, halaman yang Anda cari tidak ditemukan.
    </p>

    <a href="<?php echo e(url('/')); ?>" class="btn btn-primary">
        Kembali ke Beranda
    </a>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\RentalPS-Rizqi-Muhammad-Habibi-Laravel-UAS\resources\views/errors/404.blade.php ENDPATH**/ ?>