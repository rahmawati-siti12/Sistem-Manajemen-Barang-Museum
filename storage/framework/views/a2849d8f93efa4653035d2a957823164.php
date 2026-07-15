

<?php $__env->startSection('title', 'Beranda Pengunjung'); ?>

<?php $__env->startSection('konten'); ?>

<style>
    /* Animasi hover card */
    .koleksi-card,
    .berita-card {
        transition: transform .25s ease, box-shadow .25s ease;
    }
    .koleksi-card:hover,
    .berita-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 18px rgba(0,0,0,0.15);
    }

    /* Section background */
    .koleksi-section,
    .berita-section {
        background-color: #f5f5f5;
        border-radius: 8px;
        padding: 25px 20px;
    }

    /* TOMBOL PUTIH–COKLAT */
    .btn-coklat-putih {
        background-color: #ffffff;
        border: 2px solid #9D8A7C;
        color: #9D8A7C;
        font-weight: 600;
        border-radius: 8px;
        padding: 7px 20px;
        transition: .25s;
    }

    .btn-coklat-putih:hover {
        background-color: #f8f5f2;
        border-color: #8a7769;
        color: #8a7769;
    }

    .btn-coklat-putih:active,
    .btn-coklat-putih:focus,
    .btn-coklat-putih:focus-visible {
        background-color: #9D8A7C !important;
        border-color: #9D8A7C !important;
        color: white !important;
        transform: scale(0.97);
        outline: none;
        box-shadow: none;
    }

    /* ================== HERO ================== */
    .hero-banner {
        width: 100%;
        height: 60vw;
        max-height: 480px;
        position: relative;
        overflow: hidden;
        margin-top: -25px; /* naikkan ke bawah navbar */
    }

    .hero-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: brightness(0.55);
    }

    .hero-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }
</style>


<!-- ================= HERO FULL BACKGROUND ================= -->
<div class="hero-banner">
    <img src="<?php echo e(asset('images/dashboard.jpg')); ?>" class="hero-img">

    <div class="hero-overlay text-center text-white">
        <h2 class="fw-bold">Selamat Datang di Museum Sejarah Nasional</h2>
        <p class="fs-5 fst-italic">Temukan kekayaan koleksi budaya dan sejarah dari seluruh Nusantara.</p>
    </div>
</div>


<!-- ================= KONTEN ================= -->
<div class="container my-5">

    <!-- KOLEKSI -->
    <div class="koleksi-section shadow-sm mb-5">
        <h3 class="text-center mb-2">Jelajahi Koleksi Digital Kami</h3>
        <p class="text-center text-muted mb-4">Temukan berbagai artefak dan warisan budaya Indonesia</p>

        <div class="row justify-content-center">
            <?php $__currentLoopData = $koleksi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card w-100 text-center shadow-sm koleksi-card">

                    <?php if($item['gambar']): ?>
                        <img src="<?php echo e(asset('storage/' . $item['gambar'])); ?>"
                             class="img-fluid rounded-top"
                             style="height: 150px; width: 100%; object-fit: cover;">
                    <?php else: ?>
                        <div class="text-muted d-flex align-items-center justify-content-center" 
                             style="height: 150px;">
                             <em>Tidak ada gambar</em>
                        </div>
                    <?php endif; ?>

                    <div class="card-body py-3">
                        <h6 class="fw-bold text-dark"><?php echo e($item['nama_koleksi']); ?></h6>

                        <a href="<?php echo e(route('detail.koleksi', ['id' => $item['id_koleksi']])); ?>"
                           class="btn btn-sm btn-coklat-putih mt-2">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>


    <!-- BERITA -->
    <h3 class="text-center mb-4">Berita dan Kegiatan Terbaru</h3>

    <div class="berita-section px-3 shadow-sm">
        <?php $__currentLoopData = $berita; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-lg-12 col-md-12 mb-4">
            <div class="card d-flex flex-md-row flex-column align-items-center berita-card p-2">

                <img src="<?php echo e(asset('images/' . $item['gambar'])); ?>"
                     class="rounded m-3"
                     style="width: 180px; height: 120px; object-fit: cover;">

                <div class="card-body">
                    <h5 class="fw-bold text-dark"><?php echo e($item['judul']); ?></h5>
                    <p class="text-muted small"><?php echo e($item['tanggal']); ?></p>
                    <p class="small"><?php echo e(Str::limit($item['deskripsi'], 100)); ?></p>

                    <a href="<?php echo e($item['link']); ?>"
                       target="_blank"
                       class="btn btn-sm btn-coklat-putih mt-2">
                        Baca Selengkapnya
                    </a>
                </div>

            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.pengunjung', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\barang-museum baru banget\barang-museum\resources\views/pengunjung/dashboard_pengunjung.blade.php ENDPATH**/ ?>