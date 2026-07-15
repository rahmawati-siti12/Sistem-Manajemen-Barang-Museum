

<?php $__env->startSection('title', 'Reset Password'); ?>

<?php $__env->startSection('konten'); ?>

<div class="bg-page"></div>

<style>
    /* ===== BACKGROUND ===== */
    .bg-page {
        position: fixed;
        inset: 0;
        background: url("<?php echo e(asset('images/museumm.jpeg')); ?>") center/cover no-repeat fixed;
        filter: brightness(0.55);
        z-index: -1;
    }

    /* ===== GLASS BOX WRAPPER ===== */
    .glass-box {
        background: rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(12px);
        border-radius: 18px;
        padding: 25px 35px;
        border: 1px solid rgba(255,255,255,0.25);
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        margin-top: 40px;
        margin-bottom: 160px;
        max-width: 650px;
        margin-left: auto;
        margin-right: auto;
    }

    /* ===== HEADER ===== */
    .header-box {
        background: rgba(160, 140, 125, 0.35);
        backdrop-filter: blur(10px);
        border-radius: 14px;
        padding: 14px 25px;
        border: 1px solid rgba(255,255,255,0.25);
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
        margin-bottom: 25px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        text-align: center;
    }

    .header-box h4 i {
        font-size: 26px;
    }

    /* ===== FORM CARD ===== */
    .form-control {
        background: rgba(255,255,255,0.9);
        border-radius: 12px;
    }

    .btn-save {
        background: #8B6F57;
        border: none;
        padding: 10px 18px;
        color: white;
        border-radius: 12px;
        font-weight: 600;
        width: 100%;
    }

    .btn-save:hover {
        background: #6f5844;
    }

    .btn-cancel {
        border-radius: 12px;
        padding: 10px 18px;
    }
</style>

<!-- MAIN GLASS BOX -->
<div class="glass-box">

    <!-- HEADER -->
    <div class="header-box">
        <h4 class="m-0 d-flex align-items-center gap-2">
            <i class="fa-solid fa-key"></i>
            Reset Password: <?php echo e($user->nama); ?>

        </h4>
    </div>

    <!-- FORM RESET PASSWORD -->
    <form action="<?php echo e(route('user.reset_password.submit', $user->id)); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <div class="mb-3">
            <label class="form-label text-white">Password Baru</label>
            <input type="password" name="password" class="form-control" required>
            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <small class="text-danger"><?php echo e($message); ?></small>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="mb-3">
            <label class="form-label text-white">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        <button class="btn-save mt-3">Reset Password</button>
        <a href="<?php echo e(route('user.index')); ?>" class="btn btn-outline-light btn-cancel w-100 mt-2">Batal</a>
    </form>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\barang-museum terbaru 2025\barang-museum\resources\views/admin/reset_password.blade.php ENDPATH**/ ?>