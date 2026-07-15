

<?php $__env->startSection('title', 'Laporan Statistik'); ?>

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

    /* ===== GLASS CARD ===== */
    /* Jarak dari footer */
.glass-box {
   background: rgba(255, 255, 255, 0.18);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border-radius: 18px;
    padding: 25px;
    border: 1px solid rgba(255,255,255,0.25);
    box-shadow: 0 8px 25px rgba(0,0,0,0.25);
    margin-bottom: 120px; /*
}


    /* ===== HEADER ===== */
    .header-box {
        background: rgba(160, 140, 125, 0.35);
        backdrop-filter: blur(10px);
        border-radius: 14px;
        padding: 14px 25px;
        border: 1px solid rgba(255,255,255,0.25);
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: white;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    .header-box h4 i {
        font-size: 26px;
    }

    /* ===== SEARCH ===== */
    .search-bar {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 20px;
        padding: 6px 12px;
        display: flex;
        align-items: center;
        width: 250px;
    }

    .search-bar input {
        border: none;
        outline: none;
        background: transparent;
        width: 100%;
    }

    /* ===== BUTTON TAMBAH ===== */
    .btn-add {
        background: #8B6F57;
        border: none;
        color: white;
        padding: 8px 18px;
        border-radius: 18px;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-add:hover {
        background: #6a5240;
        color: #fff;
    }

    /* ===== TABLE ===== */
    table {
        background: rgba(255,255,255,0.95) !important;
        border-radius: 14px;
        overflow: hidden;
    }

    thead {
        background: rgba(160, 140, 125, 0.7) !important;
        color: white !important;
    }

    tbody tr:hover {
        background: rgba(220, 205, 190, 0.3);
        transition: 0.2s;
    }

    .btn-outline-primary,
    .btn-outline-danger,
    .btn-outline-success {
        border-radius: 10px;
    }
</style>

<!-- BACKGROUND -->
<div class="bg-page"></div>

<!-- CONTENT BOX -->
<div class="glass-box">

    <!-- HEADER -->
    <div class="header-box mb-4">

        <h4 class="m-0 d-flex align-items-center gap-2">
            <i class="fa-solid fa-landmark"></i>
            Laporan Statistik
        </h4>

        <div class="d-flex align-items-center gap-2">

            <a href="<?php echo e(route('tambah-laporan')); ?>" class="btn-add d-flex align-items-center gap-2">
                <i class="fa fa-plus-circle"></i> Tambah
            </a>

            <form action="<?php echo e(route('laporan-statistik')); ?>" method="GET" class="search-bar">
                <i class="fa fa-search"></i>
                <input type="text" name="cari" placeholder="Cari Laporan..." value="<?php echo e(request('cari')); ?>">
            </form>

        </div>
    </div>

    <!-- TABEL -->
    <div class="table-responsive">
        <table class="table table-bordered text-center">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th>Deskripsi</th>
                    <th>File</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e('LP' . str_pad($item->id_laporan, 3, '0', STR_PAD_LEFT)); ?></td>
                    <td><?php echo e($item->judul_laporan); ?></td>
                    <td><?php echo e(\Carbon\Carbon::parse($item->tanggal_laporan)->format('d M Y')); ?></td>
                    <td><?php echo e(\Illuminate\Support\Str::limit($item->deskripsi, 50)); ?></td>

                    <td>
                        <?php if($item->file_laporan): ?>
                            <a href="<?php echo e(asset('uploads/laporan/' . $item->file_laporan)); ?>"
                               target="_blank" 
                               class="btn btn-sm btn-outline-success">
                                <i class="fa fa-download"></i>
                            </a>
                        <?php else: ?>
                            <em class="text-muted">Tidak ada</em>
                        <?php endif; ?>
                    </td>

                    <td>
                        <div class="d-flex justify-content-center gap-1">

                            <a href="<?php echo e(route('laporan.edit', $item->id_laporan)); ?>"
                               class="btn btn-sm btn-outline-primary">
                                <i class="fa fa-edit"></i>
                            </a>

                            <form action="<?php echo e(route('laporan.hapus', $item->id_laporan)); ?>"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>

                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6">Tidak ada data laporan.</td>
                </tr>
                <?php endif; ?>
            </tbody>

        </table>
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\barang-museum baru banget\barang-museum\resources\views/admin/laporan.blade.php ENDPATH**/ ?>