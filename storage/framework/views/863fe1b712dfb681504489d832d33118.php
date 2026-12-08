<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title', 'Rental PS'); ?> | Sistem Informasi Rental PlayStation</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark nav-rental">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo e(route('home')); ?>">🎮 RENTAL<span class="text-warning">PS</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

    <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link" href="<?php echo e(route('home')); ?>">Beranda</a></li>
            <li class="nav-item"><a class="nav-link" href="<?php echo e(route('katalog')); ?>">Katalog</a></li>
            <?php if(auth()->guard()->check()): ?>
                <?php if(Auth::user()->role === 'user'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('history')); ?>">Riwayat Sewa</a></li>
                <?php endif; ?>
            <?php endif; ?>
        </ul>

        <div class="d-flex gap-2 align-items-center">
            <?php if(auth()->guard()->check()): ?>
                <?php if(Auth::user()->isAdmin()): ?>
                    <a class="btn btn-sm btn-warning" href="<?php echo e(route('admin.dashboard')); ?>">Dashboard Admin</a>
                <?php else: ?>
                    <a class="btn btn-sm btn-outline-light" href="<?php echo e(route('cart.index')); ?>">Keranjang (<?php echo e(count(session('cart', []))); ?>)</a>
                <?php endif; ?>
                <a class="btn btn-sm btn-outline-light" href="<?php echo e(route('profile.edit')); ?>">Profil</a>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-sm btn-danger">Logout</button>
                </form>
            <?php endif; ?>

            <?php if(auth()->guard()->guest()): ?>
                <a class="btn btn-sm btn-outline-light" href="<?php echo e(route('login')); ?>">Login</a>
                <a class="btn btn-sm btn-warning" href="<?php echo e(route('register')); ?>">Daftar</a>
            <?php endif; ?>
        </div>
    </div>
    </div>
    </nav>

    <main class="py-4">
    <div class="container">
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo e(session('success')); ?>

            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <strong>Periksa kembali:</strong>
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>
    </div>
    </main>

    <footer class="footer-rental py-4 mt-5">
    <div class="container text-center text-white-50">
    <strong class="text-white">Sistem Informasi Rental PS</strong><br>
    <small>Rizqi Muhammad Habibi | 2026</small>
    </div>
    </footer>

    <script src="<?php echo e(asset('js/bootstrap.bundle.min.js')); ?>"></script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
    </body>
    </html>
<?php /**PATH C:\xampp\htdocs\RentalPS-Rizqi-Muhammad-Habibi-Laravel-UAS\resources\views/layouts/app.blade.php ENDPATH**/ ?>