<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?> - DigiMuseum Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <?php echo $__env->yieldPushContent('styles'); ?>

    <style>
        .navbar-admin-glass {
            background: rgba(160, 140, 125, 0.80);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255,255,255,0.18);
            padding: 16px 0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            z-index: 1050;
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        }

        .navbar-admin-glass .navbar-brand {
            color: white !important;
            font-weight: 700;
            font-size: 21px;
        }

        .navbar-admin-glass .navbar-brand i {
            font-size: 26px;
            margin-right: 10px;
        }

        .navbar-admin-glass .nav-link {
            color: white !important;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: .2s;
        }

        .navbar-admin-glass .nav-link:hover {
            color: #F5EDE6 !important;
            transform: translateY(-2px);
        }

        .navbar-admin-glass .navbar-toggler {
            border: none;
        }

        .navbar-admin-glass .navbar-toggler i {
            color: white;
            font-size: 26px;
        }

        .admin-wrapper {
            padding-top: 90px;
            padding-bottom: 40px;
        }

        footer {
            background: rgba(157, 138, 124, 0.5);
            color: white;
            padding: 20px 0;
            text-align: center;
        }

        footer i {
            font-size: 20px;
            margin: 0 10px;
        }

        @media (max-width: 768px) {
            .navbar-admin-glass .nav-link {
                justify-content: center;
                padding: 10px 0;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-admin-glass">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center" href="<?php echo e(route('admin.dashboard')); ?>">
            <i class="fa-solid fa-landmark"></i>
            Museum Sejarah Nasional
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarResponsive">
            <ul class="navbar-nav align-items-center gap-3">

                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('admin.dashboard')); ?>">
                        <i class="bi bi-house-door"></i> Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('koleksi-barang')); ?>">
                        <i class="fa-solid fa-box-archive"></i> Koleksi
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('lokasi-barang')); ?>">
                        <i class="fa-solid fa-location-dot"></i> Lokasi
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('laporan-statistik')); ?>">
                        <i class="fa-solid fa-chart-bar"></i> Laporan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('user.index')); ?>">
                        <i class="fa-solid fa-users"></i> User
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown">
                        <?php $foto = auth()->user()->foto ?? null; ?>
                        <?php if($foto): ?>
                            <img src="<?php echo e(asset('storage/' . $foto)); ?>" class="rounded-circle" width="38" height="38" style="object-fit: cover; border:2px solid rgba(255,255,255,0.6);">
                        <?php else: ?>
                            <i class="bi bi-person-circle text-white fs-4"></i>
                        <?php endif; ?>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="border-radius: 10px;">
                        <li>
                            <a class="dropdown-item" href="<?php echo e(route('profile')); ?>">
                                <i class="bi bi-person me-2"></i> Profil Saya
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fa-solid fa-right-from-bracket me-2"></i> Keluar
                            </a>
                        </li>
                    </ul>

                    <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none"><?php echo csrf_field(); ?></form>
                </li>

            </ul>
        </div>
    </div>
</nav>

<div class="admin-wrapper container">
    <?php echo $__env->yieldContent('konten'); ?>
</div>

<?php if (! (View::hasSection('hide_footer'))): ?>
    <?php echo $__env->make('components.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php echo $__env->yieldPushContent('scripts'); ?>
<?php echo $__env->yieldPushContent('modals'); ?>

</body>
</html>
<?php /**PATH C:\laragon\www\barang-museum terbaru 2025\barang-museum\resources\views/layout/admin.blade.php ENDPATH**/ ?>