

<?php $__env->startSection('title', 'Tambah User'); ?>

<?php $__env->startSection('konten'); ?>

<style>
    /* ===== FULL DARK BACKGROUND ===== */
    .bg-page {
        position: fixed;
        inset: 0;
        background: url("<?php echo e(asset('images/museumm.jpeg')); ?>") center/cover no-repeat fixed;
        filter: brightness(0.55);
        z-index: -1;
    }

    /* ===== CENTER CARD WRAPPER ===== */
    .center-card {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 25px;
        position: relative;
        z-index: 1;
    }

    /* ===== GLASS FORM STYLE ===== */
    .glass-form {
        background: rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(12px);
        border-radius: 18px;
        padding: 32px 50px;
        border: 1px solid rgba(255,255,255,0.25);
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        width: 100%;
        max-width: 700px;
        color: white;
    }

    .glass-form h3 {
        font-weight: 600;
        color: white;
    }

    /* ===== INPUT STYLE ===== */
    .glass-form .form-control,
    .glass-form select {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 12px;
    }

    /* ===== BUTTON ===== */
    .btn-save {
        background-color: #8B6F57 !important;
        border-color: #8B6F57 !important;
        color: white !important;
        padding: 10px;
        border-radius: 12px;
        font-weight: 600;
    }

    .btn-save:hover {
        background-color: #6d5542 !important;
    }

    .btn-cancel {
        padding: 10px;
        border-radius: 12px;
        font-weight: 600;
    }
</style>

<!-- BACKGROUND -->
<div class="bg-page"></div>

<!-- FORM -->
<div class="center-card">
    <div class="glass-form">

        <h3 class="text-center mb-4">Tambah User Baru</h3>

        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(url('/user/simpan')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" class="form-control" name="nama" value="<?php echo e(old('nama')); ?>" required>
                <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small class="text-danger"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" value="<?php echo e(old('email')); ?>" required>
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small class="text-danger"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password" required>
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small class="text-danger"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            
            <button type="submit" class="btn btn-save w-100 mt-2">Simpan</button>
            <a href="<?php echo e(url()->previous()); ?>" class="btn btn-outline-light btn-cancel w-100 mt-2">Batal</a>

        </form>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\barang-museum terbaru 2025\barang-museum\resources\views/admin/tambah_user.blade.php ENDPATH**/ ?>