

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary">
            <i class="bi bi-book"></i> Kelola Buku
        </h3>
        <a href="<?php echo e(route('admin.books.create')); ?>" class="btn btn-success shadow-sm">
            Tambah Buku
        </a>
    </div>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    
    <form action="<?php echo e(route('admin.books.index')); ?>" method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" class="form-control shadow-sm"
                   placeholder="Cari berdasarkan judul, penulis, tahun, atau ISBN..."
                   value="<?php echo e(request('search')); ?>">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-search"></i> Cari
            </button>
            <?php if(request('search')): ?>
                <a href="<?php echo e(route('admin.books.index')); ?>" class="btn btn-outline-secondary">Reset</a>
            <?php endif; ?>
        </div>
    </form>

    
    <div class="row">
        <?php $__empty_1 = true; $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden hover-zoom">

                    
                    <?php if($book->cover && file_exists(public_path('storage/covers/' . $book->cover))): ?>
                        <img src="<?php echo e(asset('storage/covers/' . $book->cover)); ?>"
                             alt="<?php echo e($book->judul); ?>"
                             class="card-img-top"
                             style="height: 250px; object-fit: cover;">
                    <?php else: ?>
                        <img src="<?php echo e(asset('images/no-cover.png')); ?>"
                             alt="No Cover"
                             class="card-img-top"
                             style="height: 250px; object-fit: cover;">
                    <?php endif; ?>

                    <div class="card-body text-center">
                        <h5 class="fw-bold text-dark"><?php echo e($book->judul); ?></h5>
                        <p class="text-muted mb-1"> <?php echo e($book->penulis); ?></p>
                        <p class="small text-secondary"> <?php echo e($book->tahun); ?></p>
                        <?php if($book->isbn): ?>
                            <p class="small text-secondary">ISBN: <?php echo e($book->isbn); ?></p>
                        <?php endif; ?>
                        <?php if($book->stok > 0): ?>
                            <span class="badge bg-success mb-2">Tersedia (<?php echo e($book->stok); ?>)</span>
                        <?php else: ?>
                            <span class="badge bg-danger mb-2">Habis</span>
                        <?php endif; ?>
                    </div>

                    <div class="card-footer bg-white d-flex justify-content-between">
                        <a href="<?php echo e(route('admin.books.edit', $book->id)); ?>" class="btn btn-sm btn-warning">
                            Edit
                        </a>
                        <form action="<?php echo e(route('admin.books.destroy', $book->id)); ?>" method="POST" class="d-inline">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Yakin mau hapus buku ini?')">
                                Hapus
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12 text-center text-muted">
                <p>Tidak ada buku ditemukan.</p>
            </div>
        <?php endif; ?>
    </div>
</div>


<style>
.hover-zoom img {
    transition: transform 0.3s ease;
}
.hover-zoom:hover img {
    transform: scale(1.05);
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\crudperpus10\resources\views/admin/books/index.blade.php ENDPATH**/ ?>