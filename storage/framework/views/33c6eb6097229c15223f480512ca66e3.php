

<?php $__env->startSection('title', 'Beranda'); ?>

<?php $__env->startSection('content'); ?>

<section class="hero">
    <div class="hero-content">
        <span class="eyebrow">SMK NEGERI 4 TASIKMALAYA</span>
        <h1>Selamat Datang di<br><span>Jurusan PPLG</span></h1>
        <p>
            Pengembangan Perangkat Lunak dan Gim.
            Belajar teknologi, pemrograman, desain,
            dan pengembangan aplikasi untuk masa depan.
        </p>
        <a href="<?php echo e(route('guru.public')); ?>" class="btn primary">
            Lihat Data Guru →
        </a>
    </div>
    <div class="hero-symbol">PPLG</div>
</section>

<section class="section">
    <div class="section-heading">
        <span class="eyebrow">TENTANG JURUSAN</span>
        <h2>Mengenal Jurusan PPLG</h2>
        <p>
            PPLG merupakan jurusan yang mempelajari
            pembuatan perangkat lunak, website,
            aplikasi, dan pengembangan gim.
        </p>
    </div>

    <div class="stats">
        <div class="stat-card">
            <h2><?php echo e($jumlahGuru); ?></h2>
            <p>Jumlah Guru</p>
        </div>
        <div class="stat-card">
            <h2><?php echo e($jumlahMapel); ?></h2>
            <p>Mata Pelajaran</p>
        </div>
    </div>
</section>

<section class="section facility">
    <div class="section-heading">
        <span class="eyebrow">FASILITAS</span>
        <h2>Laboratorium dan Fasilitas</h2>
        <p>Fasilitas pendukung pembelajaran jurusan PPLG.</p>
    </div>

    <div class="card-grid">
        <div class="info-card">
            <div class="info-icon">01</div>
            <h3>Laboratorium Komputer</h3>
            <p>Tempat praktik pemrograman dan pengembangan aplikasi.</p>
        </div>
        <div class="info-card">
            <div class="info-icon">02</div>
            <h3>Jaringan Internet</h3>
            <p>Mendukung kegiatan belajar dan pencarian referensi teknologi.</p>
        </div>
        <div class="info-card">
            <div class="info-icon">03</div>
            <h3>Perangkat Praktik</h3>
            <p>Perangkat komputer untuk kegiatan praktik siswa.</p>
        </div>
    </div>
    <p class="small-note">Deskripsi fasilitas ini merupakan contoh dan dapat disesuaikan dengan kondisi sekolah sebenarnya.</p>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\ujiannadhif\resources\views/dashboard.blade.php ENDPATH**/ ?>