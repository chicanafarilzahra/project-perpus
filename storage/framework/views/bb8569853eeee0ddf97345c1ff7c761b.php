

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h4 class="fw-bold mb-4">
        <i class="fa fa-edit text-primary me-2"></i>Edit Data Peminjaman
    </h4>

    <div class="card shadow border-0">
        <div class="card-body">
            <form action="<?php echo e(route('siswa.loans.update', $loan->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Buku</label>
                    <select name="book_id" class="form-select" required>
                        <?php $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($book->id); ?>" <?php echo e($loan->book_id == $book->id ? 'selected' : ''); ?>>
                                <?php echo e($book->judul); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam"
                               value="<?php echo e($loan->tanggal_pinjam ? date('Y-m-d', strtotime($loan->tanggal_pinjam)) : ''); ?>"
                               class="form-control" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Batas Pengembalian</label>
                        <input type="date" name="batas_pengembalian"
                               value="<?php echo e($loan->batas_pengembalian ? date('Y-m-d', strtotime($loan->batas_pengembalian)) : ''); ?>"
                               class="form-control" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Tanggal Kembali</label>
                        <input type="date" name="tanggal_kembali"
                               value="<?php echo e($loan->tanggal_kembali ? date('Y-m-d', strtotime($loan->tanggal_kembali)) : ''); ?>"
                               class="form-control">
                    </div>
                </div>

                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="dipinjam" <?php echo e($loan->status == 'dipinjam' ? 'selected' : ''); ?>>Dipinjam</option>
                        <option value="dikembalikan" <?php echo e($loan->status == 'dikembalikan' ? 'selected' : ''); ?>>Dikembalikan</option>
                    </select>
                </div>

                
                <div class="d-flex justify-content-between mt-4">
                    <a href="<?php echo e(route('siswa.loans.index')); ?>" class="btn btn-secondary">
                        <i class="fa fa-arrow-left me-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.siswa', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\crudperpus10\resources\views/siswa/loans/edit.blade.php ENDPATH**/ ?>