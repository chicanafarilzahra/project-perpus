<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin Dashboard'); ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            display: flex;
            min-height: 100vh;
            background: #f8f9fa;
        }
        /* Sidebar */
        .sidebar {
            width: 250px;
            background: #343a40;
            color: white;
            flex-shrink: 0;
        }
        .sidebar .sidebar-header {
            padding: 20px;
            font-size: 1.2rem;
            text-align: center;
            background: #212529;
            font-weight: bold;
        }
        .sidebar ul {
            list-style: none;
            padding-left: 0;
            margin: 0;
        }
        .sidebar ul li {
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
        }
        .sidebar ul li a:hover,
        .sidebar ul li a.active {
            background: #495057;
        }
        /* Main content */
        .main-content {
            flex: 1;
            padding: 20px;
        }
        .navbar-custom {
            background: #ffffff;
            border-bottom: 1px solid #dee2e6;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            📚 Admin Panel
        </div>
        <ul>
            <li><a href="<?php echo e(route('admin.dashboard')); ?>" class="<?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
            <li><a href="<?php echo e(route('admin.books.index')); ?>" class="<?php echo e(request()->routeIs('admin.books.*') ? 'active' : ''); ?>"><i class="bi bi-book"></i> Kelola Buku</a></li>
            <li><a href="<?php echo e(route('admin.users.index')); ?>" class="<?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>"><i class="bi bi-people"></i> Kelola User</a></li>
            <li><a href="<?php echo e(route('admin.loans.index')); ?>" class="<?php echo e(request()->routeIs('admin.loans.*') ? 'active' : ''); ?>"><i class="bi bi-journal-text"></i> Kelola Peminjaman</a></li>
            <li>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-danger w-100 text-start" style="border-radius: 0;">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <nav class="navbar navbar-expand-lg navbar-light navbar-custom mb-4 px-3">
            <span class="navbar-brand">Halo, <?php echo e(Auth::user()->name ?? 'Admin'); ?></span>
        </nav>

        <div class="container-fluid">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\laragon\www\crudperpus10\resources\views/admin/layouts/admin.blade.php ENDPATH**/ ?>