<?php
    $user = auth()->user();
    $active = fn (string ...$patterns) => request()->routeIs(...$patterns) ? 'nav-link-active' : '';
?>
<header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/90 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4">
        <a href="<?php echo e($user ? ($user->isAdmin() ? route('admin.dashboard') : route('dashboard')) : route('home')); ?>">
            <?php echo $__env->make('partials.logo', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </a>

        <nav class="flex items-center gap-4 sm:gap-6">
            <?php if(auth()->guard()->guest()): ?>
                <a href="<?php echo e(route('home')); ?>#layanan" class="nav-link hidden sm:inline">Layanan</a>
                <a href="<?php echo e(route('schedule')); ?>" class="nav-link hidden sm:inline <?php echo e($active('schedule')); ?>">Dokter</a>
                <a href="<?php echo e(route('home')); ?>#cara" class="nav-link hidden sm:inline">Cara Booking</a>
                <a href="<?php echo e(route('login')); ?>" class="nav-link <?php echo e($active('login')); ?>">Masuk</a>
                <a href="<?php echo e(route('register')); ?>" class="btn btn-primary">Daftar</a>
            <?php endif; ?>

            <?php if(auth()->guard()->check()): ?>
                <?php if($user->isAdmin()): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-link <?php echo e($active('admin.dashboard')); ?>">Dashboard</a>
                    <a href="<?php echo e(route('admin.bookings.index')); ?>" class="nav-link <?php echo e($active('admin.bookings.*')); ?>">Booking</a>
                    <a href="<?php echo e(route('admin.doctors.index')); ?>" class="nav-link <?php echo e($active('admin.doctors.*')); ?>">Dokter</a>
                <?php else: ?>
                    <a href="<?php echo e(route('dashboard')); ?>" class="nav-link <?php echo e($active('dashboard')); ?>">Dashboard</a>
                    <a href="<?php echo e(route('schedule')); ?>" class="nav-link <?php echo e($active('schedule')); ?>">Jadwal Dokter</a>
                    <a href="<?php echo e(route('booking.history')); ?>" class="nav-link <?php echo e($active('booking.history', 'booking.show', 'rating.*')); ?>">Riwayat Booking</a>
                <?php endif; ?>

                <details class="relative">
                    <summary class="flex cursor-pointer list-none items-center gap-2">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-teal-500 text-xs font-bold text-white"><?php echo e($user->initials); ?></span>
                        <span class="hidden text-left leading-tight sm:block">
                            <span class="block text-xs font-semibold text-slate-800"><?php echo e($user->name); ?></span>
                            <span class="block text-[11px] text-slate-500"><?php echo e($user->isAdmin() ? 'Admin klinik' : 'Pemilik hewan'); ?></span>
                        </span>
                    </summary>
                    <div class="absolute right-0 mt-2 w-48 rounded-lg border border-slate-200 bg-white p-1 shadow-lg">
                        <?php if (! ($user->isAdmin())): ?>
                            <a href="<?php echo e(route('pets.index')); ?>" class="block rounded-md px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">Data hewan saya</a>
                        <?php endif; ?>
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button class="block w-full rounded-md px-3 py-2 text-left text-sm text-red-600 hover:bg-red-50">Keluar</button>
                        </form>
                    </div>
                </details>
            <?php endif; ?>
        </nav>
    </div>
</header>
<?php /**PATH C:\laragon-6.0-minimal\laragon-6.0-minimal\www\project_nadhilah_admin\resources\views/partials/navbar.blade.php ENDPATH**/ ?>