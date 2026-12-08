<?php $__env->startSection('title', 'Katalog Konsol'); ?>

<?php $__env->startSection('content'); ?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h1 class="fw-bold">Katalog PlayStation</h1>
        <p class="text-secondary">Pilih konsol yang ingin kamu sewa.</p>
    </div>

    <form class="d-flex gap-2" method="GET">
        <input
            class="form-control"
            name="keyword"
            value="<?php echo e(request('keyword')); ?>"
            placeholder="Cari nama atau tipe..."
        >

        <button type="submit" class="btn btn-dark">
            Cari
        </button>
    </form>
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

                    
                    <span class="badge <?php echo e($k->stok_tersedia ? 'text-bg-success' : 'text-bg-secondary'); ?>">
                        <?php echo e($k->stok_tersedia ? 'Tersedia ('.$k->stok_tersedia.')' : 'Sedang Disewa'); ?>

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

                    
                    <a
                        class="btn btn-dark w-100 mt-3"
                        href="<?php echo e(route('konsol.detail', $k)); ?>"
                    >
                        Lihat Detail
                    </a>

                </div>
            </div>

        </div>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

        <div class="col-12">
            <div class="alert alert-info">
                Data konsol tidak ditemukan.
            </div>
        </div>

    <?php endif; ?>

</div>


<div class="mt-4">
    <?php echo e($konsol->links()); ?>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\RentalPS-Rizqi-Muhammad-Habibi-Laravel-UAS\resources\views/user/katalog.blade.php ENDPATH**/ ?>