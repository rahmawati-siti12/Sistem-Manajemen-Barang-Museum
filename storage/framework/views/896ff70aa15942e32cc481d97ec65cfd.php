<nav class="navbar navbar-expand-lg navbar-admin shadow-sm"
     style="background: #B7A394; padding: 14px 0; position: sticky; top: 0; z-index: 2000;">

    <div class="container-fluid px-4">

        <!-- BRAND -->
        <a class="navbar-brand text-white fw-bold d-flex align-items-center gap-2" href="<?php echo e(route('admin.dashboard')); ?>">
            <i class="fa-solid fa-landmark fs-4 text-white"></i>
            <span class="fs-5 text-white">Museum Sejarah Nasional</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" 
                data-bs-target="#navbarResponsive">
            <i class="fa-solid fa-bars text-white fs-3"></i>
        </button>

        <div class="collapse navbar-collapse justify-content-end mt-2 mt-lg-0" id="navbarResponsive">

            <ul class="navbar-nav align-items-center gap-3">
                
                <li class="nav-item">
                    <a class="nav-link text-white d-flex align-items-center gap-2"
                       href="<?php echo e(route('admin.dashboard')); ?>">
                        <i class="fa-solid fa-house text-white"></i> Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white d-flex align-items-center gap-2"
                       href="<?php echo e(route('koleksi-barang')); ?>">
                        <i class="fa-solid fa-box-archive text-white"></i> Koleksi
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white d-flex align-items-center gap-2"
                       href="<?php echo e(route('lokasi-barang')); ?>">
                        <i class="fa-solid fa-location-dot text-white"></i> Lokasi
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white d-flex align-items-center gap-2"
                       href="<?php echo e(route('laporan-statistik')); ?>">
                        <i class="fa-solid fa-chart-bar text-white"></i> Laporan
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white d-flex align-items-center gap-2"
                       href="<?php echo e(route('user.index')); ?>">
                        <i class="fa-solid fa-users text-white"></i> User
                    </a>
                </li>

                <!-- PROFILE -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white d-flex align-items-center gap-2"
                       href="#" id="adminDropdown" data-bs-toggle="dropdown">

                        <?php $foto = auth()->user()->foto ?? null; ?>

                        <?php if($foto): ?>
                            <img src="<?php echo e(asset('storage/' . $foto)); ?>"
                                 class="rounded-circle" width="38" height="38"
                                 style="object-fit: cover; border: 2px solid rgba(255,255,255,0.6);">
                        <?php else: ?>
                            <i class="bi bi-person-circle text-white" style="font-size: 1.45rem;"></i>
                        <?php endif; ?>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" 
                        style="border-radius: 10px; overflow: hidden;">
                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="<?php echo e(route('profile')); ?>">
                                <i class="bi bi-person me-2"></i> Profil Saya
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger d-flex align-items-center"
                               href="#"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fa-solid fa-right-from-bracket me-2"></i> Keluar
                            </a>
                            <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none"><?php echo csrf_field(); ?></form>
                        </li>
                    </ul>
                </li>

            </ul>

        </div>
    </div>
</nav>
<?php /**PATH C:\laragon\www\barang-museum baru banget\barang-museum\resources\views/admin/navbar.blade.php ENDPATH**/ ?>