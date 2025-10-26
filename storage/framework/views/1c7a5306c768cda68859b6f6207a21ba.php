

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h4 class="mb-4 text-primary">Daftar Buku yang Dipinjam</h4>

    <div class="row">
        <?php $__currentLoopData = $loans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $tanggalKembali = \Carbon\Carbon::parse($loan->tanggal_pinjam)->addDays(7);
        ?>

        <div class="col-md-3 mb-4">
            <div class="card shadow-sm border-0">
                
                <?php if($loan->book->cover): ?>
                    <img src="<?php echo e(asset('storage/covers/' . $loan->book->cover)); ?>" 
                         class="card-img-top" 
                         alt="Cover Buku" 
                         style="height: 220px; object-fit: cover; border-top-left-radius: 12px; border-top-right-radius: 12px;">
                <?php else: ?>
                    <img src="<?php echo e(asset('images/default_cover.jpg')); ?>" 
                         class="card-img-top" 
                         alt="Default Cover" 
                         style="height: 220px; object-fit: cover;">
                <?php endif; ?>

                <div class="card-body" style="background-color: #f9fbff;">
                    <h6 class="card-title text-dark fw-bold"><?php echo e($loan->book->judul); ?></h6>
                    <p class="card-text mb-1"><i class="bi bi-person"></i> <?php echo e($loan->book->penulis ?? '-'); ?></p>
                    <p class="card-text mb-1"><i class="bi bi-building"></i> <?php echo e($loan->book->penerbit ?? '-'); ?></p>
                    <p class="card-text mb-2"><i class="bi bi-calendar3"></i> Tahun: <?php echo e($loan->book->tahun ?? '-'); ?></p>

                    <div class="p-2 rounded text-center" style="background-color: #e3f2fd; border: 1px solid #90caf9;">
                        <small class="text-primary">Nama Peminjam: <?php echo e($loan->user->name); ?></small><br>
                        <small class="text-primary">Tanggal Pinjam: <?php echo e($loan->tanggal_pinjam); ?></small><br>
                        <small class="text-primary">Tanggal Kembali Maksimal: <?php echo e($tanggalKembali->format('Y-m-d')); ?></small><br>
                        <small>Status: <span class="fw-bold text-success"><?php echo e(ucfirst($loan->status)); ?></span></small>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guru', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\crudperpus10\resources\views/guru/loans/index.blade.php ENDPATH**/ ?>