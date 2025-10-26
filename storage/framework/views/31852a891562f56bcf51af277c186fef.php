

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary mb-2 mb-md-0">
            <i class="bi bi-book"></i> Daftar Buku
        </h3>

        <form method="GET" action="<?php echo e(route('guru.books.index')); ?>" class="d-flex">
            <input type="text" name="search" class="form-control me-2" 
                   placeholder="Cari judul atau penulis..." value="<?php echo e(request('search')); ?>">
            <button type="submit" class="btn btn-outline-primary">
                <i class="bi bi-search"></i> Cari
            </button>
        </form>
    </div>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    
    <div class="row g-3">
        <?php $__empty_1 = true; $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden hover-zoom">

                    
                    <?php if($book->cover && file_exists(public_path('storage/covers/' . $book->cover))): ?>
                        <img src="<?php echo e(asset('storage/covers/' . $book->cover)); ?>" 
                             alt="<?php echo e($book->judul); ?>" 
                             class="card-img-top" style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                        <img src="<?php echo e(asset('images/no-cover.png')); ?>" 
                             alt="No Cover" 
                             class="card-img-top" style="height: 200px; object-fit: cover;">
                    <?php endif; ?>

                    
                    <div class="card-body text-center">
                        <h6 class="fw-bold text-dark"><?php echo e($book->judul); ?></h6>
                        <p class="text-muted small mb-1"><?php echo e($book->penulis); ?></p>
                        <p class="small text-secondary">Tahun: <?php echo e($book->tahun); ?></p>

                        
                        <?php if($book->stok > 0): ?>
                            <span class="badge bg-success mb-2">Tersedia (<?php echo e($book->stok); ?>)</span>
                        <?php else: ?>
                            <span class="badge bg-danger mb-2">Habis</span>
                        <?php endif; ?>

                        
                        <div class="mt-2">
                            <?php if(in_array($book->id, $borrowedBooks ?? [])): ?>
                                <button class="btn btn-secondary btn-sm w-100" disabled>
                                    Sudah Dipinjam
                                </button>
                            <?php elseif($book->stok > 0): ?>
                                <form action="<?php echo e(route('guru.loans.borrow', $book->id)); ?>" method="POST" class="text-start">
                                    <?php echo csrf_field(); ?>
                                    <label class="form-label fw-bold small mb-1">Tanggal Pinjam:</label>
                                    <input type="date" name="tanggal_pinjam" id="tanggal_pinjam_<?php echo e($book->id); ?>" class="form-control form-control-sm mb-2" required>

                                    <label class="form-label fw-bold small mb-1">Tanggal Kembali:</label>
                                    <input type="text" id="tanggal_kembali_<?php echo e($book->id); ?>" class="form-control form-control-sm mb-2" readonly placeholder="Otomatis 7 hari setelah pinjam">

                                    <button type="submit" class="btn btn-primary btn-sm w-100">Pinjam Buku</button>
                                </form>
                            <?php else: ?>
                                <button class="btn btn-danger btn-sm w-100" disabled>
                                    Stok Habis
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            
            <div class="col-12 text-center text-muted mt-4">
                <i class="bi bi-emoji-frown fs-1 d-block mb-2"></i>
                <p>Tidak ada buku ditemukan.</p>
            </div>
        <?php endif; ?>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('input[type="date"][name="tanggal_pinjam"]').forEach(function(input) {
        input.addEventListener('change', function() {
            const id = this.id.replace('tanggal_pinjam_', '');
            const tglPinjam = new Date(this.value);
            const tglKembaliInput = document.getElementById('tanggal_kembali_' + id);

            if (!isNaN(tglPinjam)) {
                const tglKembali = new Date(tglPinjam);
                tglKembali.setDate(tglKembali.getDate() + 7);

                const year = tglKembali.getFullYear();
                const month = String(tglKembali.getMonth() + 1).padStart(2, '0');
                const day = String(tglKembali.getDate()).padStart(2, '0');
                tglKembaliInput.value = `${year}-${month}-${day}`;
            } else {
                tglKembaliInput.value = '';
            }
        });
    });
});
</script>


<style>
.hover-zoom img {
    transition: transform 0.3s ease;
}
.hover-zoom:hover img {
    transform: scale(1.05);
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guru', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\crudperpus10\resources\views/guru/books/index.blade.php ENDPATH**/ ?>