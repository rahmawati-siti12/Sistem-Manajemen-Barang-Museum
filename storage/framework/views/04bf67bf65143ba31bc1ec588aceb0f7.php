

<?php $__env->startSection('title', 'Detail Koleksi'); ?>
<?php $__env->startSection('body_class', 'halaman-bergambar'); ?>

<?php $__env->startSection('konten'); ?>
<style>
    .detail-wrapper {
        max-width: 900px;
        margin: auto;
        margin-top: 35px;
        margin-bottom: 50px;
    }

    .detail-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.25);
        overflow: hidden;
        animation: fadeIn .5s ease;
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(10px);}
        to {opacity: 1; transform: translateY(0);}
    }

    .detail-header {
        background: linear-gradient(90deg, #A9744F);
        padding: 18px 25px;
        color: white;
    }

    .detail-header h4 {
        margin: 0;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .detail-header i {
        font-size: 1.6rem;
    }

    .detail-body {
        padding: 25px;
    }

    .info-box {
        margin-bottom: 15px;
        padding: 14px 18px;
        background: #F8F4EF;
        border-radius: 12px;
        border-left: 5px solid #A9744F;
    }

    .info-label {
        font-size: 14px;
        font-weight: 600;
        color: #6A4E36;
        margin-bottom: 4px;
    }

    .info-value {
        font-size: 15px;
        color: #2f2f2f;
    }

    .detail-image-box {
        text-align: center;
        margin-top: 25px;
        background: #fff;
        padding: 15px;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    }

    .detail-image-box img {
        max-height: 320px;
        border-radius: 12px;
        object-fit: cover;
    }

    .btn-back {
        background-color: #A9744F;
        color: white;
        font-weight: bold;
        padding: 8px 22px;
        border-radius: 10px;
        border: none;
        transition: .25s;
    }

    .btn-back:hover {
        background-color: #8a5f3f;
        color: white;
        transform: translateY(-2px);
    }

    @media (max-width: 576px) {
        .btn-back {
            width: 100%;
        }
    }

    .btn-back {
        background-color: #ffffff;       
        color: #A9744F;                 
        font-weight: bold;
        padding: 8px 22px;
        border-radius: 10px;
        border: 2px solid #A9744F;     
        transition: .25s;
    }

    .btn-back:hover {
        background-color: #e9ded5;
        color: #A9744F;
        transform: translateY(-2px);
    }

    .btn-back:active {
        background-color: #A9744F !important;
        color: white !important;
        transform: scale(0.97);
    }

</style>

<div class="detail-wrapper">
    <div class="detail-card">

        <div class="detail-header">
            <h4><i class="fa-solid fa-landmark"></i> Detail Koleksi</h4>
        </div>

        <div class="detail-body">

            <div class="info-box">
                <div class="info-label">Nama Koleksi</div>
                <div class="info-value"><?php echo e($data->nama_koleksi); ?></div>
            </div>

            <div class="info-box">
                <div class="info-label">Asal Koleksi</div>
                <div class="info-value"><?php echo e($data->asal_koleksi); ?></div>
            </div>

            <div class="info-box">
                <div class="info-label">Tahun Perolehan</div>
                <div class="info-value"><?php echo e($data->tahun_perolehan); ?></div>
            </div>

            <div class="info-box">
                <div class="info-label">Deskripsi</div>
                <div class="info-value"><?php echo e($data->deskripsi); ?></div>
            </div>

            <div class="info-box">
                <div class="info-label">Kategori</div>
                <div class="info-value"><?php echo e($data->kategori); ?></div>
            </div>

            <div class="info-box">
                <div class="info-label">Lokasi</div>
                <div class="info-value"><?php echo e($data->lokasi->nama_lokasi ?? 'Tidak ada lokasi'); ?></div>
            </div>

            <div class="detail-image-box mt-4">
                <?php if($data->gambar): ?>
                    <img src="<?php echo e(asset('storage/' . $data->gambar)); ?>" class="img-fluid" alt="Gambar Koleksi">
                <?php else: ?>
                    <em>Tidak ada gambar</em>
                <?php endif; ?>
            </div>

            <div class="mt-4 text-center">
                <a href="<?php echo e(route('dashboard.pengunjung')); ?>" class="btn-back">Kembali</a>
            </div>

        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout.pengunjung', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\barang-museum\resources\views/pengunjung/detail_koleksi.blade.php ENDPATH**/ ?>