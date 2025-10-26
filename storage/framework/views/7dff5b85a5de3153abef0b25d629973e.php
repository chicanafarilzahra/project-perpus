

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h4 class="text-primary mb-3">Riwayat Denda</h4>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Denda (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $dendas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($loop->iteration); ?></td>
                    <td><?php echo e($loan->user->name); ?></td>
                    <td><?php echo e($loan->book->judul); ?></td>
                    <td><?php echo e($loan->tanggal_pinjam); ?></td>
                    <td><?php echo e($loan->tanggal_kembali ?? '-'); ?></td>
                    <td><?php echo e(number_format(max($loan->denda, $loan->calculateFine()), 0, ',', '.')); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" class="text-center">Tidak ada denda saat ini</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="mt-3">
        <p><strong>Total Denda Siswa:</strong> Rp<?php echo e(number_format($totalDendaSiswa, 0, ',', '.')); ?></p>
        <p><strong>Total Denda Guru:</strong> Rp<?php echo e(number_format($totalDendaGuru, 0, ',', '.')); ?></p>
        <p><strong>Total Semua Denda:</strong> Rp<?php echo e(number_format($totalDenda, 0, ',', '.')); ?></p>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\crudperpus10\resources\views/admin/denda/index.blade.php ENDPATH**/ ?>