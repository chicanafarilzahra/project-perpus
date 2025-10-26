

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h4 class="mb-4 text-primary fw-bold">
                <i class="fa-solid fa-money-bill me-2"></i> Riwayat Denda
            </h4>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-primary text-center">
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
                        <?php $__empty_1 = true; $__currentLoopData = $fines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $fine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="text-center"><?php echo e($index + 1); ?></td>
                                <td><?php echo e($fine->user->name ?? '-'); ?></td>
                                <td><?php echo e($fine->book->judul ?? '-'); ?></td>
                                <td><?php echo e(\Carbon\Carbon::parse($fine->tanggal_pinjam)->format('d-m-Y')); ?></td>
                                <td><?php echo e(\Carbon\Carbon::parse($fine->tanggal_kembali)->format('d-m-Y')); ?></td>
                                <td class="text-end">Rp<?php echo e(number_format($fine->denda, 0, ',', '.')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-3">
                                    <i>Tidak ada data denda</i>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                <div class="alert alert-info border-0 shadow-sm">
                    <p><strong>Total Denda Siswa:</strong> Rp<?php echo e(number_format($totalDendaSiswa, 0, ',', '.')); ?></p>                    <hr>
                    <p class="fw-bold text-primary">Total Semua Denda: Rp<?php echo e(number_format($totalSemuaDenda, 0, ',', '.')); ?></p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\crudperpus10\resources\views/admin/fines/index.blade.php ENDPATH**/ ?>