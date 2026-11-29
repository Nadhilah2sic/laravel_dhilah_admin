<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="mx-auto max-w-6xl px-4 py-8">
    <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Halo, <?php echo e(auth()->user()->first_name); ?>! 👋</h1>
            <p class="text-sm text-slate-500">Senang melihat Anda kembali. Berikut ringkasan akun Anda.</p>
        </div>
        <a href="<?php echo e(route('booking.create', ['baru' => 1])); ?>" class="btn btn-primary">Buat Booking Baru</a>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <?php $__currentLoopData = [
            ['Hewan terdaftar', $stats['pets'], 'Hewan Anda', '🐾', 'bg-teal-50'],
            ['Booking aktif', $stats['active'], 'Menunggu / disetujui', '📅', 'bg-amber-50'],
            ['Kunjungan selesai', $stats['done'], 'Total riwayat', '✅', 'bg-violet-50'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value, $sub, $icon, $bg]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card flex items-start justify-between">
                <div>
                    <p class="text-xs text-slate-500"><?php echo e($label); ?></p>
                    <p class="mt-1 text-3xl font-bold text-slate-900"><?php echo e($value); ?></p>
                    <p class="text-[11px] text-slate-400"><?php echo e($sub); ?></p>
                </div>
                <span class="flex h-9 w-9 items-center justify-center rounded-lg <?php echo e($bg); ?>"><?php echo e($icon); ?></span>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="mt-6 grid gap-4 lg:grid-cols-3">
        
        <div class="card lg:col-span-2">
            <h2 class="text-sm font-bold text-slate-800">Kunjungan terdekat</h2>

            <?php if($upcoming): ?>
                <div class="mt-3 flex items-start justify-between gap-3">
                    <p class="text-xs text-slate-400"><?php echo e($upcoming->code); ?></p>
                    <span class="badge <?php echo e($upcoming->status_color); ?>"><?php echo e($upcoming->status_label); ?></span>
                </div>
                <div class="mt-2 flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-xl"><?php echo e($upcoming->pet->emoji); ?></span>
                    <div>
                        <p class="text-sm font-bold text-slate-800"><?php echo e($upcoming->pet->name); ?></p>
                        <p class="text-xs text-slate-500"><?php echo e($upcoming->pet->description); ?></p>
                    </div>
                </div>
                <dl class="mt-4 grid gap-3 text-xs sm:grid-cols-3">
                    <div><dt class="text-slate-400">Dokter</dt><dd class="font-semibold text-slate-800"><?php echo e($upcoming->doctor->name); ?></dd></div>
                    <div><dt class="text-slate-400">Jadwal</dt><dd class="font-semibold text-slate-800"><?php echo e($upcoming->booking_date->locale('id')->translatedFormat('j F Y')); ?> · <?php echo e($upcoming->time_label); ?></dd></div>
                    <div><dt class="text-slate-400">Keluhan</dt><dd class="font-semibold text-slate-800"><?php echo e(\Illuminate\Support\Str::limit($upcoming->complaint, 40)); ?></dd></div>
                </dl>
                <div class="mt-4 flex items-center justify-between rounded-lg bg-slate-50 px-4 py-3">
                    <div>
                        <p class="text-[11px] text-slate-400">Nomor antrian</p>
                        <p class="text-xl font-extrabold text-slate-900"><?php echo e($upcoming->queue_number ?? '—'); ?></p>
                    </div>
                    <a href="<?php echo e(route('booking.show', $upcoming)); ?>" class="btn btn-outline">Lihat Detail</a>
                </div>
            <?php else: ?>
                <div class="mt-4 rounded-lg bg-slate-50 p-6 text-center">
                    <p class="text-sm text-slate-500">Belum ada kunjungan yang dijadwalkan.</p>
                    <a href="<?php echo e(route('booking.create', ['baru' => 1])); ?>" class="btn btn-primary mt-3">Buat Booking</a>
                </div>
            <?php endif; ?>
        </div>

        
        <div class="card">
            <h2 class="text-sm font-bold text-slate-800">Hewan kesayangan</h2>
            <ul class="mt-3 space-y-2">
                <?php $__empty_1 = true; $__currentLoopData = $pets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pet): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <li>
                        <a href="<?php echo e(route('booking.create', ['baru' => 1, 'hewan' => $pet->id])); ?>" class="flex items-center gap-3 rounded-lg border border-slate-100 p-2 hover:bg-slate-50" title="Booking untuk <?php echo e($pet->name); ?>">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-lg"><?php echo e($pet->emoji); ?></span>
                            <span>
                                <span class="block text-sm font-semibold text-slate-800"><?php echo e($pet->name); ?></span>
                                <span class="block text-[11px] text-slate-500"><?php echo e($pet->description); ?></span>
                            </span>
                        </a>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <li class="text-xs text-slate-500">Belum ada hewan. Tambahkan saat membuat booking atau lewat tombol di bawah.</li>
                <?php endif; ?>
            </ul>
            <a href="<?php echo e(route('pets.index')); ?>" class="btn btn-outline btn-block mt-3">Kelola Data Hewan</a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon-6.0-minimal\laragon-6.0-minimal\www\laravel-nadhilah\resources\views/dashboard.blade.php ENDPATH**/ ?>