

<?php $__env->startSection('title', 'Edit Koleksi'); ?>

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

    .preview-img {
        max-width: 120px;
        border-radius: 8px;
        margin-top: 10px;
        border: 2px solid rgba(255,255,255,0.4);
    }
</style>

<div class="bg-page"></div>
<div class="center-card">
    <div class="glass-form">

        <h3 class="text-center mb-4">Edit Koleksi</h3>

        <form action="<?php echo e(route('koleksi.update', $koleksi->id_koleksi)); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="mb-3">
                <label class="form-label">Nama Koleksi</label>
                <input type="text" name="nama_koleksi" class="form-control"
                       value="<?php echo e(old('nama_koleksi', $koleksi->nama_koleksi)); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Asal Koleksi</label>
                <input type="text" name="asal_koleksi" class="form-control"
                       value="<?php echo e(old('asal_koleksi', $koleksi->asal_koleksi)); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Tahun Perolehan</label>
                <input type="number" name="tahun_perolehan" class="form-control"
                       value="<?php echo e(old('tahun_perolehan', $koleksi->tahun_perolehan)); ?>" min="1900" max="2099">
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <input type="text" name="deskripsi" class="form-control"
                       value="<?php echo e(old('deskripsi', $koleksi->deskripsi)); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori" class="form-control"
                       value="<?php echo e(old('kategori', $koleksi->kategori)); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Lokasi</label>
                <select name="id_lokasi" class="form-control">
                    <option value="">-- Pilih Lokasi --</option>
                    <?php $__currentLoopData = $lokasiList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lok): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($lok->id_lokasi); ?>"
                                <?php echo e(old('id_lokasi', $koleksi->id_lokasi) == $lok->id_lokasi ? 'selected' : ''); ?>>
                            <?php echo e($lok->nama_lokasi); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Upload Gambar Baru</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">

                <?php if($koleksi->gambar): ?>
                    <p class="mt-2">Gambar Saat Ini:</p>
                    <img src="<?php echo e(asset('storage/' . $koleksi->gambar)); ?>" class="preview-img">
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-update w-100 mt-2">Update</button>
            <a href="<?php echo e(route('koleksi-barang')); ?>" class="btn btn-outline-light btn-cancel w-100 mt-2">Batal</a>

        </form>

    </div>
</div>

<?php $__env->startSection('hide_footer'); ?>

<?php $__env->stopSection(); ?>



<?php echo $__env->make('layout.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\barang-museum terbaru 2025\barang-museum\resources\views/admin/edit_koleksi.blade.php ENDPATH**/ ?>