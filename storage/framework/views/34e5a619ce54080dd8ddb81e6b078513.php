

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <h1 class="fw-bold mb-3">Selamat Datang di Panel Admin</h1>
    <p class="text-muted">Halo, <?php echo e(Auth::user()->name); ?>! Ini adalah halaman dashboard admin.</p>

    <div class="row mt-4">
        <div class="col-md-4 mb-3">
            <div class="card border-primary shadow-sm">
                <div class="card-body text-center">
                    <i class="fa fa-book fa-2x text-primary mb-2"></i>
                    <h5>Total Buku</h5>
                    <h3><?php echo e($totalBooks); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-success shadow-sm">
                <div class="card-body text-center">
                    <i class="fa fa-users fa-2x text-success mb-2"></i>
                    <h5>Total User</h5>
                    <h3><?php echo e($totalUsers); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-warning shadow-sm">
                <div class="card-body text-center">
                    <i class="fa fa-exchange-alt fa-2x text-warning mb-2"></i>
                    <h5>Total Peminjaman</h5>
                    <h3><?php echo e($totalLoans); ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\crudperpus10\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>