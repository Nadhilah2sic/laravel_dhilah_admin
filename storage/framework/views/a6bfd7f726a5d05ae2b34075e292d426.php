<?php
    $steps = [1 => 'Data hewan', 2 => 'Dokter & jadwal', 3 => 'Konfirmasi'];
?>
<ol class="mb-6 flex items-center gap-2 text-xs sm:gap-4">
    <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li class="flex items-center gap-2">
            <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                'flex h-6 w-6 items-center justify-center rounded-full text-[11px] font-bold',
                'bg-teal-500 text-white' => $n < $step,
                'bg-blue-500 text-white' => $n === $step,
                'bg-slate-200 text-slate-500' => $n > $step,
            ]); ?>"><?php echo e($n < $step ? '✓' : $n); ?></span>
            <span class="<?php echo \Illuminate\Support\Arr::toCssClasses(['font-medium', 'text-slate-800' => $n <= $step, 'text-slate-400' => $n > $step]); ?>"><?php echo e($label); ?></span>
        </li>
        <?php if (! ($loop->last)): ?>
            <li class="hidden h-px w-8 bg-slate-300 sm:block" aria-hidden="true"></li>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</ol>
<?php /**PATH C:\laragon-6.0-minimal\laragon-6.0-minimal\www\laravel-nadhilah\resources\views/booking/_stepper.blade.php ENDPATH**/ ?>