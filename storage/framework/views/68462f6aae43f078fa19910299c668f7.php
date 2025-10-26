

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h4 class="mb-4 text-primary">Daftar Buku yang Dipinjam</h4>

    <div class="row">
        <?php $__empty_1 = true; $__currentLoopData = $loans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <?php
            $tanggalPinjam = \Carbon\Carbon::parse($loan->tanggal_pinjam);
            $tanggalKembali = $tanggalPinjam->copy()->addDays(7);
            $hariSekarang = \Carbon\Carbon::now();

            // Hitung denda (fallback jika function tidak ada)
            $denda = method_exists($loan, 'calculateFine') ? $loan->calculateFine() : 0;
        ?>

        <div class="col-md-3 mb-4">
            <div class="card shadow-sm border-0 rounded-4">
                
                <?php if($loan->book->cover): ?>
                    <img src="<?php echo e(asset('storage/covers/' . $loan->book->cover)); ?>" 
                         class="card-img-top rounded-top-4" 
                         alt="Cover Buku" 
                         style="height: 220px; object-fit: cover;">
                <?php else: ?>
                    <img src="<?php echo e(asset('images/default_cover.jpg')); ?>" 
                         class="card-img-top rounded-top-4" 
                         alt="Default Cover" 
                         style="height: 220px; object-fit: cover;">
                <?php endif; ?>

                <div class="card-body" style="background-color: #f9fbff;">
                    <h6 class="card-title text-dark fw-bold"><?php echo e($loan->book->judul); ?></h6>
                    <p class="card-text mb-1"><i class="bi bi-person"></i> <?php echo e($loan->book->penulis ?? '-'); ?></p>
                    <p class="card-text mb-1"><i class="bi bi-building"></i> <?php echo e($loan->book->penerbit ?? '-'); ?></p>
                    <p class="card-text mb-2"><i class="bi bi-calendar3"></i> Tahun: <?php echo e($loan->book->tahun ?? '-'); ?></p>

                    <div class="p-2 rounded text-center border" 
                         style="background-color: #e3f2fd; border-color: #90caf9;">
                        <small class="text-primary d-block">
                            📅 Tanggal Pinjam: <?php echo e($tanggalPinjam->format('Y-m-d')); ?>

                        </small>
                        <small class="text-primary d-block">
                            ⏰ Batas Kembali: <?php echo e($tanggalKembali->format('Y-m-d')); ?>

                        </small>
                        <small class="d-block">
                            Status: 
                            <span class="fw-bold <?php echo e($loan->status == 'dipinjam' ? 'text-warning' : 'text-success'); ?>">
                                <?php echo e(ucfirst($loan->status)); ?>

                            </span>
                        </small>

                        <?php if($denda > 0): ?>
                            <small class="text-danger fw-bold d-block mt-1">
                                💰 Denda: Rp<?php echo e(number_format($denda, 0, ',', '.')); ?>

                            </small>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="text-center mt-5">
            <p class="text-muted">Belum ada buku yang dipinjam.</p>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.siswa', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\crudperpus10\resources\views/siswa/loans/index.blade.php ENDPATH**/ ?>