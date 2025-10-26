

<?php $__env->startSection('title', '404 Not Found'); ?>

<?php $__env->startSection('content'); ?>
<div class="container text-center mt-5">
    <h1>😢 404</h1>
    <p>Halaman yang kamu cari tidak ditemukan.</p>
    <a href="<?php echo e(url()->previous()); ?>" class="btn btn-primary">Kembali</a>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\crudperpus10\resources\views/errors/404.blade.php ENDPATH**/ ?>