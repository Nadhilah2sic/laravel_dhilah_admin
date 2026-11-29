<?php $__env->startSection('title', 'Sahabat sehat untuk setiap anabul'); ?>

<?php $__env->startSection('content'); ?>

<section class="mx-auto grid max-w-6xl items-center gap-8 px-4 py-12 md:grid-cols-2">
    <div>
        <span class="badge bg-teal-100 text-teal-700">🩺 Klinik hewan terpercaya</span>
        <h1 class="mt-4 text-4xl font-extrabold leading-tight text-slate-900">Sahabat sehat untuk setiap anabul.</h1>
        <p class="mt-3 max-w-md text-sm text-slate-600">
            Pemeriksaan rutin, vaksinasi, hingga perawatan khusus. Booking online dari rumah,
            pilih dokter dan jam yang Anda mau, lalu datang tanpa antre lama.
        </p>
        <div class="mt-6 flex flex-wrap gap-3">
            <?php if(auth()->guard()->check()): ?>
                <a href="<?php echo e(auth()->user()->isAdmin() ? route('admin.dashboard') : route('booking.create', ['baru' => 1])); ?>" class="btn btn-primary">Booking Sekarang →</a>
            <?php else: ?>
                <a href="<?php echo e(route('register')); ?>" class="btn btn-primary">Daftar Sekarang →</a>
            <?php endif; ?>
            <a href="<?php echo e(route('schedule')); ?>" class="btn btn-outline">Cek Jadwal Dokter</a>
        </div>
        <ul class="mt-4 flex flex-wrap gap-4 text-xs text-slate-500">
            <li>✔ Tanpa antre lama</li><li>✔ Dokter berpengalaman</li><li>✔ Notifikasi status booking</li>
        </ul>
    </div>
    <div class="relative">
        <div class="mx-auto aspect-[360/220] w-full max-w-md rounded-3xl bg-white p-4 shadow-sm">
            <?php echo $__env->make('partials.pets-illustration', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
        <div class="absolute -bottom-4 left-4 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs shadow-sm">
            <p class="font-semibold text-slate-800">Jam buka: <?php echo e(config('clinic.hours')); ?></p>
            <p class="text-slate-500"><?php echo e(config('clinic.address')); ?></p>
        </div>
    </div>
</section>


<section id="layanan" class="mx-auto max-w-6xl px-4 py-10">
    <h2 class="text-lg font-bold text-slate-900">Perawatan tepat, untuk setiap kebutuhan</h2>
    <div class="mt-5 grid gap-4 md:grid-cols-3">
        <?php $__currentLoopData = [
            ['🩺', 'Pemeriksaan Umum', 'Cek kesehatan menyeluruh, pemeriksaan fisik, dan konsultasi keluhan harian anabul Anda.'],
            ['💉', 'Vaksin & Treatment', 'Program vaksinasi lengkap, obat cacing, dan perawatan pencegahan kutu serta jamur.'],
            ['✂️', 'Mandi & Bulu', 'Grooming higienis: mandi, potong kuku, dan perawatan bulu agar tetap bersih dan nyaman.'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $title, $text]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-xl"><?php echo e($icon); ?></span>
                <h3 class="mt-3 text-sm font-bold text-slate-800"><?php echo e($title); ?></h3>
                <p class="mt-1 text-xs leading-relaxed text-slate-500"><?php echo e($text); ?></p>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>


<section id="cara" class="mx-auto max-w-6xl px-4 py-10">
    <div class="card flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Booking mudah dalam 3 langkah</h2>
            <ol class="mt-3 flex flex-wrap gap-x-6 gap-y-2 text-sm text-slate-600">
                <li><b class="text-blue-600">1.</b> Isi data hewan & keluhan</li>
                <li><b class="text-blue-600">2.</b> Pilih dokter, tanggal & jam</li>
                <li><b class="text-blue-600">3.</b> Konfirmasi & kirim booking</li>
            </ol>
        </div>
        <a href="<?php echo e(auth()->check() && ! auth()->user()->isAdmin() ? route('booking.create', ['baru' => 1]) : route('register')); ?>" class="btn btn-primary">Mulai Booking</a>
    </div>
</section>

<?php if($doctors->isNotEmpty()): ?>
<section class="mx-auto max-w-6xl px-4 pb-14 pt-4">
    <div class="flex items-end justify-between">
        <h2 class="text-lg font-bold text-slate-900">Dokter kami</h2>
        <a href="<?php echo e(route('schedule')); ?>" class="text-sm font-medium text-blue-600 hover:underline">Lihat semua jadwal →</a>
    </div>
    <div class="mt-5 grid gap-4 md:grid-cols-3">
        <?php $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-teal-100 font-bold text-teal-700"><?php echo e(mb_substr(str_replace('drh. ', '', $doctor->name), 0, 1)); ?></span>
                    <div>
                        <p class="text-sm font-bold text-slate-800"><?php echo e($doctor->name); ?></p>
                        <p class="text-xs text-slate-500"><?php echo e($doctor->specialization); ?></p>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-500"><?php echo e($doctor->bio); ?></p>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon-6.0-minimal\laragon-6.0-minimal\www\project_nadhilah_admin\resources\views/home.blade.php ENDPATH**/ ?>