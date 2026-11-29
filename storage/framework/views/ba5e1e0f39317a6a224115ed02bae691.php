
<li class="nav-item <?php echo e(request()->routeIs($menu['active'] ?? $menu['route']) ? 'active' : ''); ?>">
    <a href="<?php echo e(route($menu['route'])); ?>" class="nav-link">
        <span class="sidebar-icon">
            <svg class="icon icon-xs me-2" fill="none" stroke-width="1.5" stroke="currentColor"
                viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <?php $__currentLoopData = $menu['icon']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $path): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <path stroke-linecap="round" stroke-linejoin="round" d="<?php echo e($path); ?>"></path>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </svg>
        </span>
        <span class="sidebar-text"><?php echo e($menu['label']); ?></span>
    </a>
</li>
<?php /**PATH C:\laragon-6.0-minimal\laragon-6.0-minimal\www\pfw_dodi_lab\resources\views/admin/partials/menu-item.blade.php ENDPATH**/ ?>