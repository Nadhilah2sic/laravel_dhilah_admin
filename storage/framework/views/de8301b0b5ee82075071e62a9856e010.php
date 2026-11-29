
<div class="py-4">
    <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
        <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
            <li class="breadcrumb-item">
                <a href="<?php echo e(route('dashboard.index')); ?>">
                    <svg class="icon icon-xxs" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                        </path>
                    </svg>
                </a>
            </li>
            <?php $__currentLoopData = $breadcrumbs ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($url): ?>
                    <li class="breadcrumb-item"><a href="<?php echo e($url); ?>"><?php echo e($label); ?></a></li>
                <?php else: ?>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo e($label); ?></li>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ol>
    </nav>
    <div class="d-flex justify-content-between w-100 flex-wrap">
        <div class="mb-3 mb-lg-0">
            <h1 class="h4"><?php echo e($title); ?></h1>
            <?php if(isset($subtitle)): ?>
                <p class="mb-0"><?php echo e($subtitle); ?></p>
            <?php endif; ?>
        </div>
        <?php if(isset($actionUrl)): ?>
            <div>
                <a href="<?php echo e($actionUrl); ?>" class="btn <?php echo e($actionClass ?? 'btn-success text-white'); ?>">
                    <?php echo e($actionLabel ?? 'Kembali'); ?>

                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH C:\laragon-6.0-minimal\laragon-6.0-minimal\www\pfw_dodi_lab\resources\views/admin/partials/page-header.blade.php ENDPATH**/ ?>