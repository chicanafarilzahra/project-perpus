<?php echo $__env->make('layouts.sidebar-siswa', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        #sidebar-wrapper {
            min-height: 100vh;
            width: 250px;
            background: #343a40;
            color: #fff;
            transition: all 0.3s;
        }
        #sidebar-wrapper .sidebar-heading {
            background: #212529;
            font-size: 1.2rem;
            letter-spacing: 1px;
        }
        #sidebar-wrapper .list-group-item {
            background: #343a40;
            color: #adb5bd;
            border: none;
            transition: 0.2s;
        }
        #sidebar-wrapper .list-group-item:hover,
        #sidebar-wrapper .list-group-item.active {
            background: #495057;
            color: #fff;
        }
        #page-content-wrapper {
            flex: 1;
            padding: 20px;
        }
        .navbar {
            background: #f8f9fa !important;
        }
    </style>
</head>
<body>
    <div class="d-flex" id="wrapper">

        <!-- Page Content -->
        <div id="page-content-wrapper" class="w-100">
            <nav class="navbar navbar-expand-lg border-bottom px-3">
                <button class="btn btn-outline-primary" id="menu-toggle">☰</button>
                <div class="ms-auto">
                    <?php if(Auth::check()): ?>
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                        </form>
                    <?php endif; ?>
                </div>
            </nav>

            <div class="container-fluid mt-4">
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </div>
        <!-- /#page-content-wrapper -->

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const toggleButton = document.getElementById('menu-toggle');
        const wrapper = document.getElementById('wrapper');

        toggleButton.addEventListener('click', () => {
            wrapper.classList.toggle('toggled');
        });
    </script>
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</body>
</html>
<?php /**PATH C:\laragon\www\crudperpus10\resources\views/layouts/app.blade.php ENDPATH**/ ?>