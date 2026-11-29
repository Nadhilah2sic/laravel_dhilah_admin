<?php if(session('success')): ?>
    <div class="mb-4 flex items-start gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
        <span aria-hidden="true">✅</span><span><?php echo e(session('success')); ?></span>
    </div>
<?php endif; ?>
<?php if(session('error')): ?>
    <div class="mb-4 flex items-start gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
        <span aria-hidden="true">⚠️</span><span><?php echo e(session('error')); ?></span>
    </div>
<?php endif; ?>
<?php /**PATH C:\laragon-6.0-minimal\laragon-6.0-minimal\www\laravel-nadhilah\resources\views/partials/flash.blade.php ENDPATH**/ ?>