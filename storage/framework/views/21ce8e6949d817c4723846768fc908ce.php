<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?> - DigiMuseum</title>

    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <?php echo $__env->yieldPushContent('styles'); ?>

    <style>
        body.halaman-bergambar {
            background: url("<?php echo e(asset('images/museumm.jpeg')); ?>") no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
        }

        .navbar-premium {
            background: rgba(160, 140, 125, 0.35);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            padding: 14px 0;
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1050;
        }

        .navbar-scrolled {
            background: rgba(160, 140, 125, 0.85) !important;
            padding: 10px 0 !important;
        }

        .navbar-premium .navbar-brand,
        .navbar-premium .nav-link {
            color: white !important;
        }

        footer {
            background: rgba(157, 138, 124, 0.5);
            color: white;
            padding: 20px 0;
            text-align: center;
            margin-top: auto;
        }
    </style>
</head>

<body class="<?php echo $__env->yieldContent('body_class'); ?>">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-premium">
    <div class="container">

        <a class="navbar-brand" 
           href="<?php echo e(Auth::check() && Auth::user()->is_admin == 1 ? route('admin.dashboard') : route('dashboard.pengunjung')); ?>">
            <i class="fa-solid fa-landmark"></i>
            Museum Sejarah Nasional
        </a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <i class="fa-solid fa-bars text-white"></i>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center gap-3">

                
                <?php if(Auth::check() && Auth::user()->is_admin == 1): ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e()route('dashboard'); ?>"><i class="bi bi-house"></i> Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('koleksi-barang')); ?>"><i class="bi bi-archive"></i> Koleksi</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('lokasi-barang')); ?>"><i class="bi bi-geo-alt"></i> Lokasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('laporan-statistik')); ?>"><i class="bi bi-file-earmark-text"></i> Laporan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('user.index')); ?>"><i class="bi bi-people"></i> User</a></li>

                
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('dashboard.pengunjung')); ?>"><i class="bi bi-house-door"></i> Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('koleksi.pengunjung')); ?>"><i class="bi bi-collection"></i> Koleksi</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('tentang.museum')); ?>"><i class="bi bi-info-circle"></i> Tentang</a></li>
                <?php endif; ?>
            </ul>
        </div>

    </div>
</nav>

<!-- KONTEN -->
<div style="padding-top: 95px;">
    <?php echo $__env->yieldContent('konten'); ?>
</div>

<?php echo $__env->make('components.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    window.addEventListener("scroll", () => {
        const navbar = document.querySelector(".navbar-premium");
        navbar.classList.toggle("navbar-scrolled", window.scrollY > 50);
    });
</script>

<?php echo $__env->yieldPushContent('scripts'); ?>
<?php echo $__env->yieldPushContent('modals'); ?>

</body>
</html>
<?php /**PATH C:\laragon\www\barang-museum baru banget\barang-museum\resources\views/layout/main.blade.php ENDPATH**/ ?>