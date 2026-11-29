<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('admin.partials.page-header', [
        'title'       => 'Tambah User',
        'subtitle'    => 'Form untuk menambahkan data user baru.',
        'breadcrumbs' => ['User' => route('user.index'), 'Tambah User' => null],
        'actionUrl'   => route('user.index'),
        'actionLabel' => 'Kembali',
        'actionClass' => 'btn-primary',
    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->make('admin.partials.alert', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="row">
        <div class="col-12 mb-4">
            <div class="card border-0 shadow components-section">
                <div class="card-body">
                    <?php echo $__env->make('admin.user._form', [
                        'action' => route('user.store'),
                        'method' => 'POST',
                    ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon-6.0-minimal\laragon-6.0-minimal\www\pfw_dodi_lab\resources\views/admin/user/create.blade.php ENDPATH**/ ?>