<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
        <title><?php echo e(config('app.name', 'Rental PS')); ?> - Autentikasi</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="flex min-h-screen flex-col items-center justify-center bg-gray-100 px-4 py-8">
            <a href="<?php echo e(route('home')); ?>" class="mb-5 text-2xl font-bold text-gray-800">
                🎮 RENTAL<span class="text-indigo-600">PS</span>
            </a>
            <div class="w-full max-w-md overflow-hidden rounded-lg bg-white px-6 py-6 shadow-md">
                <?php echo e($slot); ?>

            </div>
            <a href="<?php echo e(route('home')); ?>" class="mt-5 text-sm text-gray-600 underline hover:text-gray-900">
                Kembali ke halaman utama
            </a>
        </div>
    </body>
</html>
<?php /**PATH C:\xampp\htdocs\RentalPS-Rizqi-Muhammad-Habibi-Laravel-UAS\resources\views/layouts/guest.blade.php ENDPATH**/ ?>