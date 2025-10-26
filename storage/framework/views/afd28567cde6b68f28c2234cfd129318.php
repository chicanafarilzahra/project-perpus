

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h2 class="fw-bold mb-4 text-primary">📚 Dashboard Siswa</h2>

    
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-primary text-white text-center p-3 rounded-4">
                <h3><?php echo e($totalBooks); ?></h3>
                <p class="mb-0">Total Buku</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-success text-white text-center p-3 rounded-4">
                <h3><?php echo e($availableBooks); ?></h3>
                <p class="mb-0">Buku Tersedia</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-warning text-white text-center p-3 rounded-4">
                <h3><?php echo e($activeLoans); ?></h3>
                <p class="mb-0">Sedang Dipinjam</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-info text-white text-center p-3 rounded-4">
                <h3><?php echo e($totalLoans); ?></h3>
                <p class="mb-0">Total Peminjaman</p>
            </div>
        </div>
    </div>

    
    <h4 class="fw-semibold mb-3"><i class="bi bi-stars"></i> Buku Terbaru</h4>
    <div class="row g-3">
        <?php $__empty_1 = true; $__currentLoopData = $latestBooks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-md-3">
                <div class="card shadow-sm border-0 h-100 rounded-4">
                    <img src="<?php echo e(asset('storage/covers/' . $book->cover)); ?>" 
                         alt="<?php echo e($book->judul); ?>" 
                         class="card-img-top rounded-top-4"
                         style="height: 180px; object-fit: cover;">
                    <div class="card-body text-center">
                        <h6 class="fw-bold text-dark"><?php echo e($book->judul); ?></h6>
                        <p class="text-muted small mb-0"><?php echo e($book->penulis); ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-muted text-center">Belum ada buku terbaru.</p>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.siswa', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\crudperpus10\resources\views/siswa/dashboard.blade.php ENDPATH**/ ?>