

<?php $__env->startSection('title', 'Tambah Koleksi'); ?>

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
        z-index: 1;
        position: relative;
    }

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
        color: white;
        font-weight: 600;
    }

    .glass-form .form-control {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 12px;
    }

    .btn-save {
        background-color: #8B6F57 !important;
        border-color: #8B6F57 !important;
        color: #fff !important;
        border-radius: 12px;
        padding: 10px;
        font-weight: 600;
    }

    .btn-save:hover {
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

        <h3 class="text-center mb-4">Tambah Koleksi</h3>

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

        <form action="<?php echo e(route('simpan-koleksi')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>

            <div class="mb-3">
                <label class="form-label">Nama Koleksi</label>
                <input type="text" class="form-control" name="nama_koleksi" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Asal Koleksi</label>
                <input type="text" class="form-control" name="asal_koleksi">
            </div>

            <div class="mb-3">
                <label class="form-label">Tahun Perolehan</label>
                <input type="number" class="form-control" name="tahun_perolehan" min="1900" max="2099" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <input type="text" class="form-control" name="deskripsi">
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text" class="form-control" name="kategori">
            </div>

            <div class="mb-3">
                <label class="form-label">Lokasi</label>
                <select class="form-control" name="id_lokasi">
                    <option value="">-- Pilih Lokasi --</option>
                    <?php $__currentLoopData = $lokasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lok): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($lok->id_lokasi); ?>"><?php echo e($lok->nama_lokasi); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Upload Gambar</label>
                <input type="file" class="form-control" name="gambar" accept="image/*">
            </div>

            <button class="btn btn-save w-100 mt-2">Simpan</button>
            <a href="<?php echo e(url()->previous()); ?>" class="btn btn-outline-light btn-cancel w-100 mt-2">Batal</a>

        </form>

    </div>
</div>

<?php $__env->startSection('hide_footer'); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\barang-museum terbaru 2025\barang-museum\resources\views/admin/tambah_koleksi.blade.php ENDPATH**/ ?>