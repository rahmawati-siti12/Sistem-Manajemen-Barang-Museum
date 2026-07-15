

<?php $__env->startSection('title', 'Profil Pengguna'); ?>

<?php $__env->startSection('konten'); ?>

<style>
    <?php $__env->startSection('no_bg'); ?> <?php $__env->stopSection(); ?>

    body {
        background-image: 
            linear-gradient(rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.55)),
            url('<?php echo e(asset('images/background_crud.jpeg')); ?>');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        margin: 0;
        padding: 0;
    }

    .profile-wrapper {
        min-height: calc(100vh - 150px); 
        display: flex;
        justify-content: center;
        align-items: center;
        padding-top: 40px;   
        padding-bottom: 60px;
    }

    .profile-card {
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(6px);
        border-radius: 22px;
        padding: 40px;
        width: 100%;
        max-width: 650px;
        margin: auto;
        box-shadow: 0 10px 30px rgba(0,0,0,0.35);
        border: 1px solid rgba(255,255,255,0.5);
        animation: fadeIn 0.35s ease-out;
    }

    .profile-title {
        font-weight: 700;
        font-size: 25px;
        color: #2c2c2c;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .profile-info p {
        font-size: 17px;
        margin-bottom: 12px;
        color: #333;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(12px); }
        to   { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="container profile-wrapper">

    <div class="profile-card">

        <div class="profile-title mb-3">
            <i class="bi bi-person-circle fs-3"></i>
            Profil Pengguna
        </div>

        <div class="profile-info mt-2">
            <p><strong>Nama Lengkap:</strong> <?php echo e($user->nama ?? 'Tidak Ada Nama'); ?></p>
            <p><strong>Email:</strong> <?php echo e($user->email ?? 'Belum diisi'); ?></p>
        </div>

    </div>

</div>

<?php $__env->startSection('hide_footer', true); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\barang-museum\resources\views/profil.blade.php ENDPATH**/ ?>