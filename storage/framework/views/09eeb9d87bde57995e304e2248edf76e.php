

<?php $__env->startSection('title', 'Kelola Koleksi'); ?>

<?php $__env->startSection('konten'); ?>

<style>
    /* ======= FULL BACKGROUND (GLASS LIKE LOGIN) ======= */
    .bg-koleksi {
        position: fixed;
        inset: 0;
        background: url("<?php echo e(asset('images/museumm.jpeg')); ?>") center/cover no-repeat fixed;
        filter: brightness(0.55);
        z-index: -1;
    }

    /* ======= WRAPPER GLASS ======= */
    .glass-wrapper {
    background: rgba(255, 255, 255, 0.18);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border-radius: 18px;
    padding: 25px;
    border: 1px solid rgba(255,255,255,0.25);
    box-shadow: 0 8px 25px rgba(0,0,0,0.25);
    margin-bottom: 120px; /* 🔥 Tambahin jarak biar gak nempel footer */
}

    /* ======= HEADER ======= */
    .header-glass {
        background: rgba(160, 140, 125, 0.35);
        backdrop-filter: blur(10px);
        border-radius: 14px;
        padding: 14px 25px;
        border: 1px solid rgba(255,255,255,0.2);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);

        display: flex;
        justify-content: space-between;
        align-items: center;
        color: white;
    }

    .header-glass h4 i {
        font-size: 26px;
    }

    /* ======= SEARCH & BUTTON ======= */
    .search-box {
        background: rgba(255, 255, 255, 0.8);
        border-radius: 20px;
        padding: 6px 12px;
        border: none;
        display: flex;
        align-items: center;
        width: 240px;
    }

    .search-box input {
        outline: none;
        border: none;
        background: transparent;
        width: 100%;
    }

    .btn-tambah {
        background: #8B6F57;
        border: none;
        color: white;
        padding: 7px 16px;
        border-radius: 18px;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-tambah:hover {
        background: #6d5542;
        color: #fff;
    }

    /* ======= TABLE ======= */
    table {
        background: rgba(255, 255, 255, 0.95) !important;
        border-radius: 14px !important;
        overflow: hidden;
    }

    table thead {
        background: rgba(160, 140, 125, 0.6) !important;
        color: white !important;
    }

    table tbody tr:hover {
        background: rgba(227, 207, 191, 0.4);
        transition: 0.2s;
    }

    .btn-outline-primary {
        border-radius: 10px;
    }

    .btn-outline-danger {
        border-radius: 10px;
    }
</style>

<div class="bg-koleksi"></div>

<div class="glass-wrapper mt-4">

    <!-- HEADER -->
    <div class="header-glass mb-4">
        <h4 class="m-0 d-flex align-items-center gap-2">
            <i class="fa-solid fa-landmark"></i>
            Kelola Koleksi
        </h4>

        <div class="d-flex align-items-center gap-2">

            <a href="<?php echo e(url('/tambah-koleksi')); ?>" class="btn-tambah d-flex align-items-center gap-2">
                <i class="fa fa-plus-circle"></i> Tambah
            </a>

            <form action="<?php echo e(route('koleksi-barang')); ?>" method="GET" class="search-box">
                <i class="fa fa-search"></i>
                <input type="text" name="cari" placeholder="Cari Koleksi..." value="<?php echo e(request('cari')); ?>">
            </form>
        </div>
    </div>

    <!-- TABEL -->
    <div class="table-responsive">
        <table class="table table-bordered text-center">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Koleksi</th>
                    <th>Asal</th>
                    <th>Tahun</th>
                    <th>Deskripsi</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $formattedId = 'ID' . str_pad($item->id_koleksi, 3, '0', STR_PAD_LEFT);
                ?>
                <tr>
                    <td><?php echo e($formattedId); ?></td>
                    <td><?php echo e($item->nama_koleksi); ?></td>
                    <td><?php echo e($item->asal_koleksi); ?></td>
                    <td><?php echo e($item->tahun_perolehan); ?></td>
                    <td><?php echo e($item->deskripsi); ?></td>
                    <td><?php echo e($item->kategori); ?></td>
                    <td><?php echo e($item->lokasi->nama_lokasi ?? '-'); ?></td>

                    <td>
                        <?php if($item->gambar): ?>
                            <img src="<?php echo e(asset('storage/' . $item->gambar)); ?>" style="width: 55px; border-radius: 4px;">
                        <?php else: ?>
                            <span class="text-muted">Tidak ada</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <div class="d-flex justify-content-center gap-1">
                            <a href="<?php echo e(route('koleksi.edit', $item->id_koleksi)); ?>"
                               class="btn btn-sm btn-outline-primary">
                                <i class="fa fa-edit"></i>
                            </a>

                            <form action="<?php echo e(route('koleksi.hapus', $item->id_koleksi)); ?>"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus?')">

                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>

                                <button type="submit"
                                    class="btn btn-sm btn-outline-danger">
                                    <i class="fa fa-trash"></i>
                                </button>

                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>

        </table>
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\barang-museum baru banget\barang-museum\resources\views/admin/koleksi.blade.php ENDPATH**/ ?>