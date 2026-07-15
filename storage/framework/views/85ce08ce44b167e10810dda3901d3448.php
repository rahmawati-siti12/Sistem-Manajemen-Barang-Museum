

<?php $__env->startSection('title', 'Edit Lokasi'); ?>

<?php $__env->startSection('konten'); ?>

<style>
    .bg-page {
        position: fixed;
        inset: 0;
        background: url("<?php echo e(asset('images/background_crud.jpeg')); ?>") center/cover no-repeat fixed;
        filter: brightness(0.55);
        z-index: -1;
    }

    .center-card {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 25px;
        position: relative;
        z-index: 1;
    }

    .glass-form {
        background: rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(12px);
        border-radius: 18px;
        padding: 32px 50px;
        border: 1px solid rgba(255,255,255,0.25);
        width: 100%;
        max-width: 700px;
        color: white;
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    }

    .glass-form h3 {
        color: white;
        font-weight: 600;
    }

    .glass-form .form-control {
        background: rgba(255,255,255,0.9);
        border-radius: 12px;
    }

    .btn-update {
        background-color: #8B6F57 !important;
        border-color: #8B6F57 !important;
        color: #fff !important;
        border-radius: 12px;
        padding: 10px;
        font-weight: 600;
    }

    .btn-update:hover {
        background-color: #6d5542 !important;
    }

    .btn-cancel {
        border-radius: 12px;
        padding: 10px;
    }
</style>

<div class="bg-page"></div>

<div class="center-card">
    <div class="glass-form">

        <h3 class="text-center mb-4">Edit Lokasi</h3>

        <form action="<?php echo e(route('lokasi-barang.update', $lokasi->id_lokasi)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="mb-3">
                <label class="form-label">Nama Lokasi</label>
                <input type="text" name="nama_lokasi" class="form-control"
                       value="<?php echo e(old('nama_lokasi', $lokasi->nama_lokasi)); ?>" required>
                <?php $__errorArgs = ['nama_lokasi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small class="text-danger"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4"><?php echo e(old('deskripsi', $lokasi->deskripsi)); ?></textarea>
                <?php $__errorArgs = ['deskripsi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small class="text-danger"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <button type="submit" class="btn btn-update w-100 mt-2">Update</button>
            <a href="<?php echo e(route('lokasi-barang')); ?>" class="btn btn-outline-light btn-cancel w-100 mt-2">Batal</a>

        </form>

    </div>
</div>

<?php $__env->startSection('hide_footer'); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\barang-museum terbaru 2025\barang-museum\resources\views/admin/edit_lokasi.blade.php ENDPATH**/ ?>