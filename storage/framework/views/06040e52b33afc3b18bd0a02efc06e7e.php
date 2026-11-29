<?php $__env->startSection('title', 'Masuk'); ?>

<?php $__env->startSection('content'); ?>
<div class="mx-auto grid max-w-5xl items-center gap-10 px-4 py-12 md:grid-cols-2">
    <div class="hidden md:block">
        <h1 class="text-3xl font-extrabold leading-tight text-slate-900">Senang melihat Anda kembali.</h1>
        <p class="mt-2 text-sm text-slate-600">Tinjau jadwal kunjungan, lihat status booking, dan lanjutkan merawat anabul Anda.</p>
        <div class="mt-6 aspect-[360/220] max-w-sm rounded-3xl bg-white p-4 shadow-sm"><?php echo $__env->make('partials.pets-illustration', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
    </div>

    <div class="card p-6">
        <h2 class="text-lg font-bold text-slate-900">Masuk ke <?php echo e(config('clinic.name')); ?></h2>
        <p class="mb-4 text-xs text-slate-500">Gunakan email dan kata sandi akun Anda.</p>

        <?php echo $__env->make('partials.flash', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <form method="POST" action="<?php echo e(route('login.store')); ?>" class="space-y-3">
            <?php echo csrf_field(); ?>
            <div>
                <label class="label" for="email">Alamat email</label>
                <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" class="input <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="nama@email.com" required autofocus>
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div>
                <label class="label" for="password">Kata sandi</label>
                <input id="password" type="password" name="password" class="input" placeholder="Kata sandi" required>
            </div>
            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-slate-300"> Ingat saya
            </label>
            <button class="btn btn-primary btn-block">Masuk →</button>
        </form>

        <p class="mt-4 text-center text-xs text-slate-500">Belum punya akun? <a href="<?php echo e(route('register')); ?>" class="font-semibold text-blue-600 hover:underline">Daftar</a></p>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon-6.0-minimal\laragon-6.0-minimal\www\laravel-nadhilah\resources\views/auth/login.blade.php ENDPATH**/ ?>