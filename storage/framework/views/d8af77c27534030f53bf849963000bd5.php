<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?> | PPLG SMKN 4 Tasikmalaya</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
</head>
<body>

<header class="navbar">
    <a href="<?php echo e(route('home')); ?>" class="brand">
        <span class="brand-icon">P</span>
        <span>PPLG <small>SMKN 4 TASIKMALAYA</small></span>
    </a>

    <nav>
        <a href="<?php echo e(route('home')); ?>">Beranda</a>
        <a href="<?php echo e(route('guru.public')); ?>">Data Guru</a>
        <a href="<?php echo e(route('about')); ?>">About</a>
        <a href="<?php echo e(route('login')); ?>" class="nav-login">Login Admin</a>
       <?php if(session('admin')): ?>
    <form action="<?php echo e(route('admin.logout')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <button type="submit" class="btn btn-danger">
            Logout
        </button>
    </form>
<?php endif; ?>
    </nav>
</header>

<?php if(session('success')): ?>
    <div class="alert success"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<?php if(session('error')): ?>
    <div class="alert danger"><?php echo e(session('error')); ?></div>
<?php endif; ?>

<main>
    <?php echo $__env->yieldContent('content'); ?>
</main>

<footer>
    <p>© <?php echo e(date('Y')); ?> PPLG SMK Negeri 4 Tasikmalaya</p>
</footer>

</body>
</html>
<?php /**PATH C:\laragon\www\ujiannadhif\resources\views/layouts/app.blade.php ENDPATH**/ ?>