<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Dashboard Siswa</title>

    <!-- Bootstrap & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: "Poppins", sans-serif;
            background-color: #f5f8ff;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            height: 100vh;
            background: linear-gradient(180deg, #0d6efd 0%, #0b5ed7 100%);
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 15px;
            color: white;
            box-shadow: 2px 0 8px rgba(0,0,0,0.1);
        }

        .sidebar .logo-section {
            text-align: center;
            margin-bottom: 25px;
        }

        .sidebar .logo-section img {
            width: 90px;
            height: 90px;
            object-fit: contain;
            border-radius: 50%;
            border: 2px solid #fff;
            background: #fff;
            padding: 5px;
        }

        .sidebar .logo-section h4 {
            font-weight: 700;
            margin-top: 10px;
            font-size: 17px;
            color: #fff;
        }

        .sidebar a {
            display: block;
            color: #e9ecef;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
            transition: all 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #fff;
            color: #0d6efd;
            font-weight: 600;
        }

        /* Content area */
        .content {
            margin-left: 250px;
            min-height: 100vh;
        }

        /* Navbar */
        .navbar {
            background: #ffffff;
            border-bottom: 1px solid #dee2e6;
            padding: 0.8rem 1.5rem;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }

        .navbar .user-icon {
            width: 40px;
            height: 40px;
            background-color: #e9f0ff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0d6efd;
            font-size: 18px;
            margin-right: 10px;
        }

        /* Card styling */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            background: #fff;
            transition: transform 0.2s ease;
        }

        .card:hover {
            transform: translateY(-3px);
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo-section">
                <img src="<?php echo e(asset('storage/covers/logo smkn 1 bangil.jpg')); ?>" alt="Logo Sekolah">
                <h4>SISWA PANEL</h4>
            </div>

            <a href="<?php echo e(route('siswa.dashboard')); ?>" class="<?php echo e(request()->is('siswa/dashboard') ? 'active' : ''); ?>">
                <i class="fa fa-home me-2"></i> Dashboard
            </a>
            <a href="<?php echo e(route('siswa.books.index')); ?>" class="<?php echo e(request()->is('siswa/books*') ? 'active' : ''); ?>">
                <i class="fa fa-book me-2"></i> Buku
            </a>
            <a href="<?php echo e(route('siswa.loans.index')); ?>" class="<?php echo e(request()->is('siswa/loans*') ? 'active' : ''); ?>">
                <i class="fa fa-exchange-alt me-2"></i> Peminjaman
            </a>
             <a href="<?php echo e(route('siswa.denda.index')); ?>" class="<?php echo e(request()->is('siswa/denda*') ? 'active' : ''); ?>">
                <i class="fa fa-exchange-alt me-2"></i> denda
            </a>
        </div>

        <!-- Content -->
        <div class="content flex-grow-1">
            <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
                <div class="container-fluid">
                    <div class="d-flex align-items-center ms-auto">
                        <!-- Ganti logo sekolah dengan ikon user -->
                        <div class="user-icon">
                            <i class="fa fa-user"></i>
                        </div>
                        <span class="me-2 fw-bold text-dark">
                            <?php echo e(Auth::user()->name); ?>

                        </span>
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="fa-solid fa-right-from-bracket"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </nav>

            <main class="p-4">
                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\crudperpus10\resources\views/layouts/siswa.blade.php ENDPATH**/ ?>