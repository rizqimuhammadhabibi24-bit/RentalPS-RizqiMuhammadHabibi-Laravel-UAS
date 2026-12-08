<?php $__env->startSection('title', $aksi . ' Konsol'); ?>
<?php $__env->startSection('content'); ?>
<h2 class="fw-bold mb-4"><?php echo e($aksi); ?> Data Konsol</h2>
<div class="card card-body">
    <form method="POST" action="<?php echo e($konsol->exists ? route('admin.konsol.update', $konsol) : route('admin.konsol.store')); ?>" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php if($konsol->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
        <label class="form-label">Nama Konsol</label>
        <input class="form-control mb-1" name="nama_konsol" value="<?php echo e(old('nama_konsol', $konsol->nama_konsol)); ?>" required>
        <?php $__errorArgs = ['nama_konsol'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mb-2"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <label class="form-label">Tipe Konsol</label>
        <input class="form-control mb-1" name="tipe" value="<?php echo e(old('tipe', $konsol->tipe)); ?>" required>
        <?php $__errorArgs = ['tipe'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mb-2"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <label class="form-label">Harga Sewa per Jam (Rp)</label>
        <input class="form-control mb-1" type="number" min="0" name="harga_sewa" value="<?php echo e(old('harga_sewa', $konsol->harga_sewa)); ?>" required>
        <?php $__errorArgs = ['harga_sewa'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mb-2"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <label class="form-label">Jumlah Stok</label>
        <input class="form-control mb-1" type="number" min="1" name="stok_total" value="<?php echo e(old('stok_total', $konsol->stok_total ?? 1)); ?>" required>
        <?php $__errorArgs = ['stok_total'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mb-2"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <label class="form-label">Gambar Konsol (JPG/JPEG/PNG/JFIF, maks. 5 MB)</label>
        <input class="form-control mb-1" type="file" name="gambar" accept=".jpg,.jpeg,.png,.jfif">
        <?php $__errorArgs = ['gambar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="text-danger small mb-2"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        <?php if($konsol->gambar): ?>
            <div class="mb-3"><img class="thumb" src="<?php echo e(asset($konsol->gambar)); ?>" alt="Gambar konsol"></div>
        <?php endif; ?>
        <?php if($konsol->exists): ?>
            <p class="text-secondary">Status saat ini: <strong><?php echo e($konsol->status); ?></strong>. Status mengikuti stok yang tersedia.</p>
        <?php endif; ?>
        <div class="d-flex gap-2">
            <button class="btn btn-warning">Simpan</button>
            <a href="<?php echo e(route('admin.konsol.index')); ?>" class="btn btn-outline-secondary">Kembali</a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\RentalPS-Rizqi-Muhammad-Habibi-Laravel-UAS\resources\views/admin/konsol/form.blade.php ENDPATH**/ ?>