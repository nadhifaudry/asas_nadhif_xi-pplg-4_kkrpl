

<?php $__env->startSection('title', 'Dashboard Admin'); ?>

<?php $__env->startSection('content'); ?>
<section class="section">
    <div class="section-heading">
        <p class="eyebrow">ADMIN PANEL</p>
        <h2>Dashboard Admin</h2>
        <p>Selamat datang di halaman admin PPLG SMKN 4 Tasikmalaya.</p>
    </div>

    <div class="stats">
        <div class="stat-card">
            <h2><?php echo e($jumlahGuru); ?></h2>
            <p>Jumlah Guru</p>
        </div>

        <div class="stat-card">
            <h2><?php echo e($jumlahMapel); ?></h2>
            <p>Jumlah Mata Pelajaran</p>
        </div>
    </div>

    <a href="/admin/guru" class="btn primary">
        Kelola Data Guru
    </a>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\ujiannadhif\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>