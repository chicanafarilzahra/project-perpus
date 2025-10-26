

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary">
            <i class="bi bi-person-plus"></i> Tambah Pengguna
        </h3>
    </div>

    
    <?php if($errors->any()): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="<?php echo e(route('admin.users.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" name="name" id="name" class="form-control" value="<?php echo e(old('name')); ?>" placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label fw-bold">Email</label>
                        <input type="email" name="email" id="email" class="form-control" value="<?php echo e(old('email')); ?>" placeholder="Masukkan alamat email" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label fw-bold">Password</label>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Masukkan password" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="role" class="form-label fw-bold">Role</label>
                        <select name="role" id="role" class="form-select" required>
                            <option value="">Pilih Role</option>
                            <option value="siswa" <?php echo e(old('role') == 'siswa' ? 'selected' : ''); ?>>Siswa</option>
                            <option value="guru" <?php echo e(old('role') == 'guru' ? 'selected' : ''); ?>>Guru</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3" id="nis-group" style="display: none;">
                        <label for="nis" class="form-label fw-bold">NIS</label>
                        <input type="text" name="nis" id="nis" class="form-control" value="<?php echo e(old('nis')); ?>" placeholder="Masukkan NIS">
                    </div>

                    <div class="col-md-6 mb-3" id="nip-group" style="display: none;">
                        <label for="nip" class="form-label fw-bold">NIP</label>
                        <input type="text" name="nip" id="nip" class="form-control" value="<?php echo e(old('nip')); ?>" placeholder="Masukkan NIP">
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle"></i> Simpan
                    </button>
                    <a href="<?php echo e(route('admin.users.index')); ?>" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('role').addEventListener('change', function() {
    var role = this.value;
    var nisGroup = document.getElementById('nis-group');
    var nipGroup = document.getElementById('nip-group');
    if (role === 'siswa') {
        nisGroup.style.display = 'block';
        nipGroup.style.display = 'none';
    } else if (role === 'guru') {
        nisGroup.style.display = 'none';
        nipGroup.style.display = 'block';
    } else {
        nisGroup.style.display = 'none';
        nipGroup.style.display = 'none';
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\crudperpus10\resources\views/admin/users/create.blade.php ENDPATH**/ ?>