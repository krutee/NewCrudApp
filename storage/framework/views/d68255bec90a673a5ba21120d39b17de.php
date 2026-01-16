

<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h3 class="mb-0"><?php echo e($item->name); ?></h3>
                    <div class="text-muted">UUID: <?php echo e($item->uuid); ?></div>
                </div>
                <div class="text-end">
                    <a href="/" class="btn btn-outline-secondary me-2">Back</a>
                    <a href="<?php echo e(route('items.edit', $item)); ?>" class="btn btn-outline-primary me-2">Edit</a>
                    <form method="POST" action="<?php echo e(route('items.web.destroy', $item)); ?>" style="display:inline">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>

            <dl class="row">
                <dt class="col-sm-3">Code</dt>
                <dd class="col-sm-9"><?php echo e($item->code); ?></dd>

                <dt class="col-sm-3">Status</dt>
                <dd class="col-sm-9"><?php echo e(ucfirst($item->status)); ?></dd>

                <dt class="col-sm-3">Description</dt>
                <dd class="col-sm-9"><?php echo e($item->description); ?></dd>
            </dl>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Krutee Verma\CRUD-Final\resources\views/items/show.blade.php ENDPATH**/ ?>