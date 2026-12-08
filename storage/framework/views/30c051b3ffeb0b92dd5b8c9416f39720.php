
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?php echo $__env->yieldContent('title', 'Admin'); ?> | Rental PS</title>

    <link rel="stylesheet" href="<?php echo e(asset('css/bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>

<body class="admin-body">

    <!-- Navbar Admin -->
    <nav class="navbar navbar-dark nav-rental">
        <div class="container-fluid">

            <a class="navbar-brand fw-bold" href="<?php echo e(route('admin.dashboard')); ?>">
                🎮 RENTAL PS
                <span class="badge text-bg-warning">ADMIN</span>
            </a>

            <div class="d-flex align-items-center gap-2">
                <span class="text-white">
                    <?php echo e(auth()->user()->name); ?>

                </span>

                <a class="btn btn-sm btn-outline-light" href="<?php echo e(route('home')); ?>">
                    Lihat Website
                </a>

                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-sm btn-danger">
                        Logout
                    </button>
                </form>
            </div>

        </div>
    </nav>

    <!-- Kontainer Utama -->
    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar Admin -->
            <aside class="col-md-2 admin-sidebar p-3">

                <div class="text-uppercase small text-white-50 mb-2">
                    Menu Utama
                </div>

                <a href="<?php echo e(route('admin.dashboard')); ?>">
                    ▦ Dashboard
                </a>

                <a href="<?php echo e(route('admin.konsol.index')); ?>">
                    🎮 Data Konsol
                </a>

                <a href="<?php echo e(route('admin.pelanggan.index')); ?>">
                    👥 Data Pelanggan
                </a>

                <a href="<?php echo e(route('admin.transaksi.index')); ?>">
                    🧾 Transaksi Sewa
                </a>

                <hr class="border-secondary">

                <a href="<?php echo e(route('profile.edit')); ?>">
                    ⚙ Profil Saya
                </a>

                <a href="<?php echo e(route('home')); ?>">
                    ← Halaman Pengunjung
                </a>

            </aside>

            <!-- Konten Halaman Admin -->
            <main class="col-md-10 p-4">

                <?php if(session('success')): ?>
                    <div class="alert alert-success">
                        <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>

                <?php if($errors->any()): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($e); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>

            </main>

        </div>
    </div>

    <!-- JavaScript Bootstrap -->
    <script src="<?php echo e(asset('js/bootstrap.bundle.min.js')); ?>"></script>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\RentalPS-Rizqi-Muhammad-Habibi-Laravel-UAS\resources\views/layouts/admin.blade.php ENDPATH**/ ?>