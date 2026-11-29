<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Klinik Hewan Peliharaan'); ?> — <?php echo e(config('clinic.name')); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="min-h-screen flex flex-col">
    <?php echo $__env->make('partials.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <main class="flex-1">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="border-t border-slate-200/70 bg-white/70">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-1 px-4 py-4 text-xs text-slate-500 sm:flex-row">
            <span>© <?php echo e(date('Y')); ?> <?php echo e(config('clinic.name')); ?> · <?php echo e(config('clinic.tagline')); ?></span>
            <span>Butuh bantuan? <?php echo e(config('clinic.phone')); ?> · <?php echo e(config('clinic.hours')); ?></span>
        </div>
    </footer>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon-6.0-minimal\laragon-6.0-minimal\www\laravel-nadhilah\resources\views/layouts/app.blade.php ENDPATH**/ ?>