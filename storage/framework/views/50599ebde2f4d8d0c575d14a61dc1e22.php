

<?php $__env->startSection('title', 'Edit Laporan'); ?>

<?php $__env->startSection('konten'); ?>

<style>
    /* ===== BACKGROUND ===== */
    .bg-page {
        position: fixed;
        inset: 0;
        background: url("<?php echo e(asset('images/museumm.jpeg')); ?>") center/cover no-repeat fixed;
        filter: brightness(0.55);
        z-index: -1;
    }

    /* ===== CENTER CARD ===== */
    .center-card {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 25px;
        position: relative;
        z-index: 1;
    }

    /* ===== GLASS FORM BOX ===== */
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

    /* ===== BUTTONS ===== */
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

<!-- BACKGROUND -->
<div class="bg-page"></div>

<!-- FORM -->
<div class="center-card">
    <div class="glass-form">

        <h3 class="text-center mb-4">Edit Laporan</h3>

        <form action="<?php echo e(route('laporan.update', $laporan->id_laporan)); ?>" 
              method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <!-- ID (READ-ONLY) -->
            <div class="mb-3">
                <label class="form-label">ID Laporan</label>
                <input type="text" class="form-control" 
                       value="<?php echo e('LP' . str_pad($laporan->id_laporan, 3, '0', STR_PAD_LEFT)); ?>" disabled>
                <small class="text-muted" style="color: white !important;">ID tidak dapat diubah.</small>
            </div>

            <!-- JUDUL -->
            <div class="mb-3">
                <label class="form-label">Judul Laporan</label>
                <input type="text" name="judul" class="form-control"
                       value="<?php echo e(old('judul', $laporan->judul_laporan)); ?>" required>
                <?php $__errorArgs = ['judul'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small class="text-danger"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- TANGGAL -->
            <div class="mb-3">
                <label class="form-label">Tanggal Laporan</label>
                <input type="date" name="tanggal" class="form-control"
                       value="<?php echo e(old('tanggal', \Carbon\Carbon::parse($laporan->tanggal_laporan)->format('Y-m-d'))); ?>"
                       required>
                <?php $__errorArgs = ['tanggal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small class="text-danger"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- DESKRIPSI -->
            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4"><?php echo e(old('deskripsi', $laporan->deskripsi)); ?></textarea>
                <?php $__errorArgs = ['deskripsi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small class="text-danger"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- FILE -->
            <div class="mb-3">
                <label class="form-label">File Laporan (Opsional)</label>
                <input type="file" class="form-control" name="file_laporan" accept=".pdf,.doc,.docx">

                <?php if($laporan->file_laporan): ?>
                    <small class="mt-2 d-block">File saat ini:
                        <a href="<?php echo e(asset('uploads/laporan/' . $laporan->file_laporan)); ?>" target="_blank">
                            <?php echo e($laporan->file_laporan); ?>

                        </a>
                    </small>
                <?php endif; ?>

                <?php $__errorArgs = ['file_laporan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small class="text-danger"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- BUTTONS -->
            <button type="submit" class="btn btn-update w-100 mt-2">Update</button>
            <a href="<?php echo e(route('laporan-statistik')); ?>" class="btn btn-outline-light btn-cancel w-100 mt-2">Batal</a>

        </form>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\barang-museum terbaru 2025\barang-museum\resources\views/admin/edit_laporan.blade.php ENDPATH**/ ?>