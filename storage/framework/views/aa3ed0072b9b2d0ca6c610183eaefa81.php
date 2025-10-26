

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-primary">
                <i class="bi bi-journal-bookmark"></i> Kelola Peminjaman
            </h3>
            <p class="text-secondary mb-0">Pantau semua data peminjaman buku di perpustakaan</p>
        </div>
        <a href="<?php echo e(route('admin.loans.create')); ?>" class="btn btn-success shadow-sm">
            <i class="bi bi-plus-circle"></i> Tambah Peminjaman
        </a>
    </div>

    
    <form method="GET" action="<?php echo e(route('admin.loans.index')); ?>" class="mb-3">
        <input type="text" name="search" class="form-control"
            placeholder="Cari nama peminjam..."
            value="<?php echo e(request('search')); ?>">
    </form>

    
    <div class="table-responsive shadow-sm rounded-3">
        <table class="table table-bordered table-hover align-middle text-center">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Nama Peminjam</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Status</th>
                    <th>Denda</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $loans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $loan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($index + 1); ?></td>
                    <td><?php echo e($loan->user->name ?? '-'); ?> <small class="text-muted">(<?php echo e(ucfirst($loan->user->role ?? '-')); ?>)</small></td>
                    <td><?php echo e($loan->book->judul ?? '-'); ?></td>
                    <td><?php echo e(\Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y')); ?></td>

                    
                    <td>
                        <?php if($loan->status === 'dipinjam'): ?>
                            <span class="badge bg-warning text-dark px-3 py-2">Dipinjam</span>
                        <?php else: ?>
                            <span class="badge bg-success px-3 py-2">Dikembalikan</span>
                        <?php endif; ?>
                    </td>

                    
                    <td class="text-danger fw-bold">
                        Rp <?php echo e(number_format($loan->denda, 0, ',', '.')); ?>

                    </td>

                    
                    <td>
                        <?php if($loan->status === 'dipinjam'): ?>
                            <form action="<?php echo e(route('admin.loans.return', $loan->id)); ?>" method="POST" style="display: inline;">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('PATCH'); ?>
                                <button class="btn btn-success btn-sm px-3">Kembalikan</button>
                            </form>
                        <?php else: ?>
                            <span class="text-success fw-semibold">Sudah dikembalikan</span>
                            <form action="<?php echo e(route('admin.loans.destroy', $loan->id)); ?>" method="POST" style="display: inline;">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-danger btn-sm px-3 ms-1"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus peminjaman ini?')">Hapus</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" class="text-muted py-3">Belum ada data peminjaman</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\crudperpus10\resources\views/admin/loans/index.blade.php ENDPATH**/ ?>