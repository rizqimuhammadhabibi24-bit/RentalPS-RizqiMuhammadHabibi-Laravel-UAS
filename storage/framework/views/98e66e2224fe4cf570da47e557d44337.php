<?php $__env->startSection('title', 'Data Konsol'); ?>

<?php $__env->startSection('content'); ?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

<div>
    <h2 class="fw-bold">Data Konsol</h2>

    <p class="text-secondary mb-0">
        Kelola konsol dan ketersediaan unit.
    </p>
</div>

<a href="<?php echo e(route('admin.konsol.create')); ?>" class="btn btn-warning">
    + Tambah Konsol
</a>

</div>


<form class="d-flex gap-2 mb-3" method="GET">

<input
    class="form-control"
    name="keyword"
    value="<?php echo e(request('keyword')); ?>"
    placeholder="Cari nama, tipe, atau status..."
>

<button type="submit" class="btn btn-dark">
    Cari
</button>

<a
    href="<?php echo e(route('admin.konsol.index')); ?>"
    class="btn btn-outline-secondary"
>
    Reset
</a>

</form>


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

    <?php $__empty_1 = true; $__currentLoopData = $konsol; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

        <tr>

            
            <td>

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
                    class="thumb"
                    src="<?php echo e($gambarUrl); ?>"
                    alt="<?php echo e($k->nama_konsol); ?>"
                    style="width: 75px; height: 55px; object-fit: cover;"
                    onerror="this.onerror=null; this.src='<?php echo e(asset('img/konsol/placeholder.svg')); ?>';"
                >

            </td>

            
            <td class="fw-semibold">
                <?php echo e($k->nama_konsol); ?>

            </td>

            
            <td>
                <?php echo e($k->tipe); ?>

            </td>

            
            <td>
                Rp <?php echo e(number_format($k->harga_sewa, 0, ',', '.')); ?>

            </td>

            
            <td>
                <?php echo e($k->stok_tersedia); ?> / <?php echo e($k->stok_total); ?>

            </td>

            
            <td>

                <span class="badge <?php echo e($k->stok_tersedia > 0 ? 'text-bg-success' : 'text-bg-secondary'); ?>">
                    <?php echo e($k->status); ?>

                </span>

            </td>

            
            <td>

                <div class="d-flex gap-1">

                    <a
                        href="<?php echo e(route('admin.konsol.show', $k)); ?>"
                        class="btn btn-sm btn-outline-secondary"
                    >
                        Detail
                    </a>

                    <a
                        href="<?php echo e(route('admin.konsol.edit', $k)); ?>"
                        class="btn btn-sm btn-outline-primary"
                    >
                            Edit
                        </a>

                        <form
                            method="POST"
                            action="<?php echo e(route('admin.konsol.destroy', $k)); ?>"
                            onsubmit="return confirm('Hapus data konsol ini?')"
                        >

                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>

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

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

            <tr>
                <td colspan="7" class="text-center py-4">
                    Data konsol belum tersedia.
                </td>
            </tr>

        <?php endif; ?>

    </tbody>

</table>

</div>

</div>


<div class="mt-3">
<?php echo e($konsol->links()); ?>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\RentalPS-Rizqi-Muhammad-Habibi-Laravel-UAS\resources\views/admin/konsol/index.blade.php ENDPATH**/ ?>