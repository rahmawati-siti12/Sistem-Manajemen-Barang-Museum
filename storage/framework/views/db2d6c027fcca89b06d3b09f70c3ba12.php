app_blade.php 
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?> - DigiMuseum</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <?php echo $__env->yieldPushContent('styles'); ?>

    <style>
        /* ==================== BACKGROUND HALAMAN ===================== */
        body.halaman-bergambar {
            background: url("<?php echo e(asset('images/museumm.jpeg')); ?>") no-repeat center center fixed;
            background-size: cover;
            background-attachment: fixed;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
        }

        .koleksi-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .koleksi-wrapper main {
            flex: 1;
            padding-top: 20px;
        }


        /* ===================== NAVBAR GLASS PREMIUM ===================== */

        .navbar-premium {
            background: rgba(160, 140, 125, 0.35); /* warna coklat kaca */
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255,255,255,0.15);
            padding: 16px 0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1050;
            width: 100%;
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
            transition: all .3s ease;
        }

        /* NAVBAR saat scroll */
        .navbar-scrolled {
            background: rgba(160, 140, 125, 0.85) !important;
            padding: 12px 0 !important;
            box-shadow: 0 8px 20px rgba(0,0,0,0.18);
        }

        /* Brand */
        .navbar-premium .navbar-brand {
            color: white !important;
            font-weight: 700;
            font-size: 21px;
            letter-spacing: .5px;
        }

        .navbar-premium .navbar-brand i {
            font-size: 26px;
            margin-right: 10px;
        }

        /* Link */
        .navbar-premium .nav-link {
            color: white !important;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: .2s;
        }

        .navbar-premium .nav-link:hover {
            color: #F5EDE6 !important;
            transform: translateY(-2px);
        }

        /* Hamburger */
        .navbar-premium .navbar-toggler {
            border: none;
        }

        .navbar-premium .navbar-toggler i {
            color: white;
            font-size: 26px;
        }


        /* ===================== FOOTER ===================== */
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


        /* ===================== RESPONSIVE ===================== */
        @media (max-width: 768px) {
            .navbar-premium .nav-link {
                justify-content: center;
                padding: 10px 0;
            }
        }
    </style>
</head>

<body class="<?php echo $__env->yieldContent('body_class'); ?>">

<!-- ===================== NAVBAR BARU ===================== -->
<nav class="navbar navbar-expand-lg navbar-premium">
    <div class="container">

        <a class="navbar-brand" href="<?php echo e(route('dashboard.pengunjung')); ?>">
            <i class="fa-solid fa-landmark"></i>
            Museum Sejarah Nasional
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">

            <ul class="navbar-nav align-items-center gap-3">

                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('dashboard.pengunjung')); ?>">
                        <i class="bi bi-house-door"></i> Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('koleksi.pengunjung')); ?>">
                        <i class="bi bi-collection"></i> Koleksi
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?php echo e(route('tentang.museum')); ?>">
                        <i class="bi bi-info-circle"></i> Tentang Museum
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>


<!-- WRAPPER KONTEN -->
<div class="koleksi-wrapper">
    <main>
        <?php echo $__env->yieldContent('konten'); ?>
    </main>
</div>

<?php echo $__env->make('components.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- SCROLL EFFECT -->
<script>
    window.addEventListener("scroll", function() {
        const navbar = document.querySelector(".navbar-premium");
        if (window.scrollY > 50) navbar.classList.add("navbar-scrolled");
        else navbar.classList.remove("navbar-scrolled");
    });
</script>

<?php echo $__env->yieldPushContent('scripts'); ?>
<?php echo $__env->yieldPushContent('modals'); ?>

</body>
</html><?php /**PATH C:\laragon\www\barang-museum baru banget\barang-museum\resources\views/layout/pengunjung.blade.php ENDPATH**/ ?>