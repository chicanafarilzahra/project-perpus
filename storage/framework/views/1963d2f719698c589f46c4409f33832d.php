

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary">
            <i class="bi bi-plus-circle"></i> Tambah Peminjaman
        </h3>
        <a href="<?php echo e(route('admin.loans.index')); ?>" class="btn btn-secondary shadow-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="<?php echo e(route('admin.loans.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="user_id" class="form-label fw-bold">Pilih Peminjam</label>
                        <select name="user_id" id="user_id" class="form-select" required>
                            <option value="">-- Pilih Peminjam --</option>
                            <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($user->id); ?>"><?php echo e($user->name); ?> (<?php echo e(ucfirst($user->role)); ?>)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="book_id" class="form-label fw-bold">Pilih Buku</label>
                        <select name="book_id" id="book_id" class="form-select" required>
                            <option value="">-- Pilih Buku --</option>
                            <?php $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($book->id); ?>"><?php echo e($book->judul); ?> (Stok: <?php echo e($book->stok); ?>)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>

                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_pinjam" class="form-label fw-bold">Tanggal Pinjam</label>
                        <input type="text" id="tanggal_pinjam_display" class="form-control" value="<?php echo e(\Carbon\Carbon::now()->format('d M Y')); ?>" readonly>
                        <input type="hidden" name="tanggal_pinjam" value="<?php echo e(\Carbon\Carbon::now()->format('Y-m-d')); ?>">
                        <small class="text-muted">Tanggal pinjam otomatis diisi dengan tanggal hari ini</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="tanggal_kembali" class="form-label fw-bold">Tanggal Kembali</label>
                        <input type="text" id="tanggal_kembali_display" class="form-control" value="<?php echo e(\Carbon\Carbon::now()->addDays(7)->format('d M Y')); ?>" readonly>
                        <input type="hidden" name="tanggal_kembali" value="<?php echo e(\Carbon\Carbon::now()->addDays(7)->format('Y-m-d')); ?>">
                        <small class="text-muted">Tanggal kembali otomatis 7 hari dari tanggal pinjam</small>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Simpan Peminjaman
                    </button>
                    <a href="<?php echo e(route('admin.loans.index')); ?>" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\crudperpus10\resources\views/admin/loans/create.blade.php ENDPATH**/ ?>