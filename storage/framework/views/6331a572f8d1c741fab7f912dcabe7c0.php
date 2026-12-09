<?php $__env->startSection('title', 'Login Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="login-wrapper">
    <div class="login-card">
        <div class="login-icon">P</div>
        <h1>Login Admin</h1>
        <p>Masuk untuk mengelola data guru PPLG.</p>

        <?php if($errors->any()): ?>
            <div class="alert danger">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <p><?php echo e($error); ?></p>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('login.process')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <label>Email Admin</label>
            <input type="email" name="email"
                value="<?php echo e(old('email')); ?>"
                placeholder="Masukkan email" required>

            <label>Password</label>
            <input type="password" name="password"
                placeholder="Masukkan password" required>

            <button type="submit" class="btn primary full">
                Masuk Sekarang
            </button>
        </form>

        <a href="<?php echo e(route('home')); ?>" class="back-link">
            ← Kembali ke halaman pengunjung
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\ujiannadhif\resources\views/login.blade.php ENDPATH**/ ?>