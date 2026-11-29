<?php $__env->startSection('title', 'Daftar'); ?>

<?php $__env->startSection('content'); ?>
<div class="mx-auto grid max-w-5xl items-center gap-10 px-4 py-10 md:grid-cols-2">
    <div class="hidden md:block">
        <h1 class="text-3xl font-extrabold leading-tight text-slate-900">Satu akun, semua kebutuhan anabul.</h1>
        <p class="mt-2 text-sm text-slate-600">Atur data hewan, booking dokter, dan pantau riwayat kunjungan dalam satu tempat.</p>
        <div class="mt-6 aspect-[360/220] max-w-sm rounded-3xl bg-white p-4 shadow-sm"><?php echo $__env->make('partials.pets-illustration', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></div>
        <ul class="mt-5 space-y-2 text-sm text-slate-600">
            <li>✔ Booking cepat, tanpa telepon</li>
            <li>✔ Pantau status & nomor antrian</li>
            <li>✔ Data hewan tersimpan aman</li>
        </ul>
    </div>

    <div class="card p-6">
        <h2 class="text-lg font-bold text-slate-900">Buat akun pemilik</h2>
        <p class="mb-4 text-xs text-slate-500">Lengkapi data berikut untuk mulai booking.</p>

        <form method="POST" action="<?php echo e(route('register.store')); ?>" class="space-y-3">
            <?php echo csrf_field(); ?>
            <div>
                <label class="label" for="name">Nama lengkap</label>
                <input id="name" name="name" value="<?php echo e(old('name')); ?>" class="input <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Nama lengkap Anda" required autofocus>
                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div>
                <label class="label" for="email">Alamat email</label>
                <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" class="input <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="nama@email.com" required>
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
                <label class="label" for="phone">Nomor WhatsApp</label>
                <input id="phone" name="phone" value="<?php echo e(old('phone')); ?>" class="input <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="08xxxxxxxxxx" required>
                <?php $__errorArgs = ['phone'];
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
                <input id="password" type="password" name="password" class="input <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Minimal 8 karakter" required>
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <div>
                <label class="label" for="password_confirmation">Konfirmasi kata sandi</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="input" placeholder="Ulangi kata sandi" required>
            </div>
            <label class="flex items-start gap-2 text-xs text-slate-600">
                <input type="checkbox" name="terms" value="1" class="mt-0.5 rounded border-slate-300" <?php if(old('terms')): echo 'checked'; endif; ?>>
                <span>Saya menyetujui syarat & ketentuan penggunaan <?php echo e(config('clinic.name')); ?>.</span>
            </label>
            <?php $__errorArgs = ['terms'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

            <button class="btn btn-primary btn-block">Daftar →</button>
        </form>

        <p class="mt-4 text-center text-xs text-slate-500">Sudah punya akun? <a href="<?php echo e(route('login')); ?>" class="font-semibold text-blue-600 hover:underline">Masuk</a></p>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon-6.0-minimal\laragon-6.0-minimal\www\project_nadhilah_admin\resources\views/auth/register.blade.php ENDPATH**/ ?>