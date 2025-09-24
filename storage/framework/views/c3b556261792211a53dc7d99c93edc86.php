

<div class="container mt-4">

    <h1 class="mb-4">users</h1>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>


    <form action="<?php echo e(route('users.destroyAll')); ?>" method="POST" onsubmit="return confirm('مسح جميع المستخدمين؟');" class="mb-3">
        <?php echo csrf_field(); ?>
        <?php echo method_field('DELETE'); ?>
        <button class="btn btn-danger">Delete All</button>
    </form>

    <table class="table table-bordered table-striped">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($user->id); ?></td>
                <td><?php echo e($user->name); ?></td>
                <td><?php echo e($user->email); ?></td>
                <td><?php echo e($user->usertype); ?></td> 
                <td>
                    <a href="<?php echo e(route('users.edit',$user->id)); ?>" class="btn btn-sm btn-info">Edit</a>

                    <form action="<?php echo e(route('users.destroy',$user->id)); ?>" method="POST" style="display:inline-block" onsubmit="return confirm('حذف هذا المستخدم؟');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="6" class="text-center">no users</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php /**PATH C:\xampp\htdocs\testproject\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>