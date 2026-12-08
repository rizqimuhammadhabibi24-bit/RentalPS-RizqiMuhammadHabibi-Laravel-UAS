<?php $__env->startSection('title', 'Beranda'); ?>

<?php $__env->startSection('content'); ?>


<section class="hero-rental p-5 rounded-4 mb-5">
    <div class="row align-items-center">

        <div class="col-lg-7">
            <span class="badge text-bg-warning mb-3">
                PLAY x GAME 
            </span>

            <h1 class="display-4 fw-bold text-white">
                Mainkan Game Favoritmu,
                <span class="text-warning">Tanpa Kudu Ribet</span>
            </h1>

            <p class="lead text-white-50">
                Sewa PlayStation dengan pilihan konsol PS2 hingga PS5.
                Pilih konsolnya, tentukan durasinya, dan Harganya MURAHH POLLL!.
            </p>

            <a href="<?php echo e(route('katalog')); ?>"
               class="btn btn-warning btn-lg fw-semibold">
                Lihat Katalog Konsol
            </a>
        </div>

        <div class="col-lg-5 text-center d-none d-lg-block">
            <div class="hero-icon">🎮</div>
        </div>

    </div>
</section>



<div class="d-flex justify-content-between align-items-center mb-3">

    <div>
        <h2 class="fw-bold mb-1">Pilihan Konsol</h2>
        <p class="text-secondary">
            Beberapa konsol yang tersedia di Rental PS.
        </p>
    </div>

    <a href="<?php echo e(route('katalog')); ?>"
       class="btn btn-outline-dark">
        Lihat Semua
    </a>

</div>



<div class="row g-4">

    <?php $__empty_1 = true; $__currentLoopData = $konsol; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

        <div class="col-sm-6 col-lg-4">

            <div class="card h-100 product-card">

                
                <?php
                    $gambar = $k->gambar;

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
                    class="card-img-top product-img"
                    alt="<?php echo e($k->nama_konsol); ?>"
                    onerror="this.onerror=null; this.src='<?php echo e(asset('img/konsol/placeholder.svg')); ?>';"
                >

                <div class="card-body">

                    
                    <span class="badge <?php echo e($k->stok_tersedia > 0 ? 'text-bg-success' : 'text-bg-secondary'); ?>">
                        <?php echo e($k->stok_tersedia > 0 ? 'Tersedia' : 'Sedang Disewa'); ?>

                    </span>

                    
                    <h5 class="mt-2">
                        <?php echo e($k->nama_konsol); ?>

                    </h5>

                    <p class="text-secondary">
                        <?php echo e($k->tipe); ?>

                    </p>

                    
                    <strong class="price">
                        Rp <?php echo e(number_format($k->harga_sewa, 0, ',', '.')); ?> / jam
                    </strong>

                    
                    <div class="mt-3">
                        <a
                            href="<?php echo e(route('konsol.detail', $k)); ?>"
                            class="btn btn-dark w-100">
                            Detail Konsol
                        </a>
                    </div>

                </div>

            </div>

        </div>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

        <div class="col-12">
            <div class="alert alert-info">
                Belum ada data konsol tersedia.
            </div>
        </div>

    <?php endif; ?>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\RentalPS-Rizqi-Muhammad-Habibi-Laravel-UAS\resources\views/user/home.blade.php ENDPATH**/ ?>