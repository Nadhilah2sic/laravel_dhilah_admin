<?php $__env->startSection('title', 'Buat Booking — Data Hewan'); ?>

<?php $__env->startSection('content'); ?>
<div class="mx-auto max-w-5xl px-4 py-8">
    <h1 class="text-2xl font-bold text-slate-900">Buat Booking Baru</h1>
    <p class="mb-5 text-sm text-slate-500">Isi kebutuhan kunjungan dengan langkah-langkah berikut.</p>

    <?php echo $__env->make('booking._stepper', ['step' => 1], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <form method="POST" action="<?php echo e(route('booking.store-pet')); ?>" class="grid gap-4 lg:grid-cols-3">
        <?php echo csrf_field(); ?>
        <div class="card lg:col-span-2">
            <h2 class="text-sm font-bold text-slate-800">Data hewan</h2>
            <p class="mb-4 text-xs text-slate-500">Langkah 1 dari 3 · Pilih hewan atau tambahkan hewan baru.</p>

            <div class="space-y-3">
                <div>
                    <label class="label" for="pet_id">Pilih hewan</label>
                    <select id="pet_id" name="pet_id" class="input">
                        <option value="">+ Hewan baru</option>
                        <?php $__currentLoopData = $pets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pet): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($pet->id); ?>"
                                data-name="<?php echo e($pet->name); ?>" data-species="<?php echo e($pet->species); ?>"
                                data-breed="<?php echo e($pet->breed); ?>" data-gender="<?php echo e($pet->gender); ?>" data-age="<?php echo e($pet->age); ?>"
                                <?php if((string) old('pet_id', $draft['pet_id'] ?? '') === (string) $pet->id): echo 'selected'; endif; ?>>
                                <?php echo e($pet->name); ?> — <?php echo e(trim($pet->species.' '.$pet->breed)); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['pet_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <?php
                    $v = fn ($k) => old($k, $draft[$k] ?? '');
                ?>
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label class="label" for="name">Nama hewan</label>
                        <input id="name" name="name" value="<?php echo e($v('name')); ?>" class="input <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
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
                        <label class="label" for="species">Jenis hewan</label>
                        <select id="species" name="species" class="input" required>
                            <?php $__currentLoopData = \App\Models\Pet::SPECIES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($s); ?>" <?php if($v('species') === $s): echo 'selected'; endif; ?>><?php echo e($s); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['species'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div>
                        <label class="label" for="breed">Ras</label>
                        <input id="breed" name="breed" value="<?php echo e($v('breed')); ?>" class="input">
                    </div>
                    <div>
                        <label class="label" for="gender">Jenis kelamin</label>
                        <select id="gender" name="gender" class="input">
                            <option value="">— Pilih —</option>
                            <?php $__currentLoopData = ['Jantan', 'Betina']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($g); ?>" <?php if($v('gender') === $g): echo 'selected'; endif; ?>><?php echo e($g); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div>
                        <label class="label" for="age">Usia</label>
                        <input id="age" name="age" value="<?php echo e($v('age')); ?>" class="input" placeholder="Contoh: 2 tahun">
                    </div>
                </div>

                <div>
                    <label class="label" for="complaint">Keluhan utama</label>
                    <textarea id="complaint" name="complaint" rows="3" class="input <?php $__errorArgs = ['complaint'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Ceritakan gejala yang dialami hewan Anda" required><?php echo e($v('complaint')); ?></textarea>
                    <p class="mt-1 text-[11px] text-slate-400">Semakin jelas keluhan, semakin siap dokter menangani.</p>
                    <?php $__errorArgs = ['complaint'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="field-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <label class="label" for="notes">Catatan tambahan (opsional)</label>
                    <input id="notes" name="notes" value="<?php echo e($v('notes')); ?>" class="input" placeholder="Riwayat alergi, obat yang sedang dikonsumsi, dll.">
                </div>
            </div>

            <div class="mt-5 flex justify-between">
                <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-outline">Batal</a>
                <button class="btn btn-primary">Lanjutkan →</button>
            </div>
        </div>

        <aside class="space-y-3">
            <div class="card">
                <h3 class="text-sm font-bold text-slate-800">Hewan terpilih</h3>
                <div class="mt-3 flex items-center gap-3">
                    <span id="sideEmoji" class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-xl">🐾</span>
                    <div>
                        <p id="sideName" class="text-sm font-semibold text-slate-800">—</p>
                        <p id="sideDesc" class="text-xs text-slate-500">Isi data hewan di samping</p>
                    </div>
                </div>
            </div>
            <div class="rounded-xl border border-teal-200 bg-teal-50 p-4 text-xs text-teal-800">
                Data hewan akan tersimpan otomatis di akun Anda setelah booking dikirim, sehingga lain kali tidak perlu mengisi ulang.
            </div>
        </aside>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    const $ = (id) => document.getElementById(id);
    const emojis = {Kucing: '🐱', Anjing: '🐶', Kelinci: '🐰', Burung: '🐦'};

    function refreshSide() {
        $('sideName').textContent = $('name').value || '—';
        const desc = [($('species').value + ' ' + $('breed').value).trim(), $('gender').value, $('age').value].filter(Boolean).join(' · ');
        $('sideDesc').textContent = desc || 'Isi data hewan di samping';
        $('sideEmoji').textContent = emojis[$('species').value] || '🐾';
    }

    $('pet_id').addEventListener('change', (e) => {
        const o = e.target.selectedOptions[0];
        $('name').value = o.dataset.name || '';
        $('species').value = o.dataset.species || 'Kucing';
        $('breed').value = o.dataset.breed || '';
        $('gender').value = o.dataset.gender || '';
        $('age').value = o.dataset.age || '';
        refreshSide();
    });
    ['name', 'species', 'breed', 'gender', 'age'].forEach((id) => $(id).addEventListener('input', refreshSide));
    refreshSide();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon-6.0-minimal\laragon-6.0-minimal\www\laravel-nadhilah\resources\views/booking/step1.blade.php ENDPATH**/ ?>