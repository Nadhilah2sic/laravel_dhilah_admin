<?php $__env->startSection('title', 'Jadwal Dokter'); ?>

<?php $__env->startSection('content'); ?>
<div class="mx-auto max-w-6xl px-4 py-8">
    <h1 class="text-2xl font-bold text-slate-900">Jadwal Dokter</h1>
    <p class="text-sm text-slate-500">Lihat hari praktik setiap dokter sebelum membuat booking.</p>

    <div class="mt-6 grid gap-4 md:grid-cols-2">
        <?php $__empty_1 = true; $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="card">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-full bg-teal-100 font-bold text-teal-700"><?php echo e(mb_substr(str_replace('drh. ', '', $doctor->name), 0, 1)); ?></span>
                        <div>
                            <p class="text-sm font-bold text-slate-800"><?php echo e($doctor->name); ?></p>
                            <p class="text-xs text-slate-500"><?php echo e($doctor->specialization); ?></p>
                        </div>
                    </div>
                    <?php if($doctor->ratings_count): ?>
                        <span class="badge bg-amber-100 text-amber-700">★ <?php echo e(number_format($doctor->ratings_avg_stars, 1)); ?> (<?php echo e($doctor->ratings_count); ?>)</span>
                    <?php endif; ?>
                </div>

                <table class="mt-4 w-full text-sm">
                    <?php $__empty_2 = true; $__currentLoopData = $doctor->schedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                        <tr class="border-t border-slate-100">
                            <td class="py-1.5 text-slate-600"><?php echo e($s->day_name); ?></td>
                            <td class="py-1.5 text-right font-medium text-slate-800"><?php echo e($s->range); ?> WIB</td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                        <tr><td class="py-1.5 text-slate-500">Belum ada jadwal.</td></tr>
                    <?php endif; ?>
                </table>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="card md:col-span-2 text-sm text-slate-500">Belum ada dokter aktif.</div>
        <?php endif; ?>
    </div>

    <?php if(auth()->guard()->check()): ?>
        <?php if (! (auth()->user()->isAdmin())): ?>
            <div class="mt-6"><a href="<?php echo e(route('booking.create', ['baru' => 1])); ?>" class="btn btn-primary">Buat Booking Baru</a></div>
        <?php endif; ?>
    <?php else: ?>
        <div class="mt-6"><a href="<?php echo e(route('login')); ?>" class="btn btn-primary">Masuk untuk Booking</a></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon-6.0-minimal\laragon-6.0-minimal\www\pfw_dodi_lab\resources\views/schedule.blade.php ENDPATH**/ ?>