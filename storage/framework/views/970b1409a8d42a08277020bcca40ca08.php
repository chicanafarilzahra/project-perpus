

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h3>Tambah Buku</h3>

    <form action="<?php echo e(route('admin.books.store')); ?>" method="POST" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>

        <div class="mb-3">
            <label for="judul" class="form-label">Judul</label>
            <input type="text" name="judul" id="judul" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="penulis" class="form-label">Penulis</label>
            <input type="text" name="penulis" id="penulis" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="tahun" class="form-label">Tahun</label>
            <input type="number" name="tahun" id="tahun" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="isbn" class="form-label">ISBN</label>
            <input type="text" name="isbn" id="isbn" class="form-control" placeholder="Masukkan ISBN buku">
        </div>

        <div class="mb-3">
            <label for="stok" class="form-label">Stok</label>
            <input type="number" name="stok" id="stok" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="cover" class="form-label">Cover Buku</label>
            <input type="file" name="cover" id="cover" class="form-control" accept="image/*" onchange="previewCover(event)">
            <img id="cover-preview" class="mt-3" style="max-height:200px; display:none;">
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="<?php echo e(route('admin.books.index')); ?>" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<script>
function previewCover(event) {
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('cover-preview');
        output.src = reader.result;
        output.style.display = 'block';
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\crudperpus10\resources\views/admin/books/create.blade.php ENDPATH**/ ?>