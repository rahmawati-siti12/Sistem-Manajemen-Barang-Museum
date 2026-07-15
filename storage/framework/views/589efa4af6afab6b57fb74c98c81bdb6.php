

<?php $__env->startSection('title', 'Tentang Museum'); ?>

<?php $__env->startSection('konten'); ?>
<div class="about-wrapper">
    <div class="about-glass animate-fade">
        <h3 class="judul-about text-center">
            <i class="bi bi-bank2 me-2"></i> Tentang Museum Sejarah Nasional
        </h3>

        <p class="about-text">
            Museum Sejarah Nasional Indonesia merupakan pusat informasi sejarah yang didirikan untuk memperkenalkan perjalanan bangsa Indonesia kepada masyarakat. Museum ini menjadi jembatan edukatif yang menyajikan koleksi peninggalan bersejarah—mulai dari era kolonial, masa perjuangan kemerdekaan, hingga berdirinya Republik Indonesia.
        </p>

        <p class="about-text">
            Melalui fitur <strong class="highlight">Jelajahi Koleksi</strong>, pengunjung dapat menelusuri berbagai objek bersejarah yang menggambarkan identitas serta perjuangan bangsa. Selain itu, bagian <strong class="highlight">Berita Terbaru</strong> menyajikan informasi dan perkembangan aktual seputar sejarah, kebudayaan, dan kegiatan museum di Indonesia.
        </p>

        <p class="about-text">
            Museum ini dikembangkan sebagai sarana pendidikan yang terbuka bagi pelajar, peneliti, dan masyarakat umum untuk memahami akar sejarah Indonesia secara lebih mendalam, interaktif, dan kontekstual.
        </p>
    </div>
</div>

<style>
    /* ===== BACKGROUND WRAPPER ===== */
    .about-wrapper {
        background: url('<?php echo e(asset('images/dashboard.jpg')); ?>') no-repeat center center fixed;
        background-size: cover;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 40px 12px;
        position: relative;
    }

    /* DARK OVERLAY LEMBUT */
    .about-wrapper::before {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.35);
        backdrop-filter: blur(2px);
    }

    /* ===== CARD GLASS ===== */
    .about-glass {
        position: relative;
        background: rgba(255, 255, 255, 0.85);
        border-radius: 22px;
        padding: 2.4rem 2.6rem;
        max-width: 830px;
        width: 100%;
        box-shadow: 0 8px 35px rgba(0, 0, 0, 0.30);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    /* ===== JUDUL ===== */
    .judul-about {
        font-weight: 800;
        font-size: 1.8rem;
        color: #4B342A;
        margin-bottom: 1.4rem;
        letter-spacing: 0.5px;
    }

    .judul-about i {
        color: #A9744F;
        font-size: 1.8rem;
    }

    /* ===== TEKS ===== */
    .about-text {
        font-size: 1rem;
        color: #3C2E28;
        line-height: 1.7;
        margin-bottom: 1rem;
        text-align: justify;
    }

    /* Highlight pada kata penting */
    .highlight {
        color: #A9744F;
        font-weight: 600;
    }

    /* ===== ANIMASI FADE-IN ===== */
    .animate-fade {
        animation: fadeIn 1.2s ease forwards;
        opacity: 0;
    }

    @keyframes fadeIn {
        0% { opacity: 0; transform: translateY(25px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 576px) {
        .about-glass {
            padding: 1.8rem 1.4rem;
        }

        .judul-about {
            font-size: 1.5rem;
        }

        .about-text {
            font-size: 0.95rem;
        }
    }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.pengunjung', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\barang-museum baru banget\barang-museum\resources\views/pengunjung/about.blade.php ENDPATH**/ ?>