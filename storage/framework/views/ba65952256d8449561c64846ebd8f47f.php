

<?php $__env->startSection('title', 'Data Guru'); ?>

<?php $__env->startSection('content'); ?>
<section class="section page-section">
    <span class="eyebrow">INFORMASI PPLG</span>
    <h1>Data Guru</h1>
    <p>Daftar tenaga pendidik dan mata pelajaran yang diampu.</p>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIP</th>
                    <th>Nama Guru</th>
                    <th>Mata Pelajaran</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $guru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($loop->iteration); ?></td>
                    <td><?php echo e($item->nip); ?></td>
                    <td><?php echo e($item->nama_guru); ?></td>
                    <td><?php echo e($item->nama_mapel ?? '-'); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="4" class="empty">
                        Belum ada data guru.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\ujiannadhif\resources\views/guru.blade.php ENDPATH**/ ?>