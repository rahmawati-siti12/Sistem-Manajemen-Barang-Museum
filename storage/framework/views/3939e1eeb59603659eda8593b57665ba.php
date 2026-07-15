

<?php $__env->startSection('title', 'User'); ?>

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

    /* ===== GLASS CARD ===== */
    .glass-box {
        background: rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(12px);
        border-radius: 18px;
        padding: 25px;
        border: 1px solid rgba(255,255,255,0.25);
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        margin-top: 30px;
        margin-bottom: 160px; /* supaya tidak mepet footer */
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
        margin-bottom: 20px;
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
        width: 230px;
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

    .btn-icon-sm {
        border-radius: 8px;
        padding: 4px 8px;
    }
</style>

<!-- GLASS CARD WRAPPER -->
<div class="glass-box">

    <!-- HEADER -->
    <div class="header-box">
        <h4 class="m-0 d-flex align-items-center gap-2">
            <i class="fa-solid fa-landmark"></i> Data User
        </h4>

        <div class="d-flex align-items-center gap-2">
            <a href="<?php echo e(url('user/tambah')); ?>" class="btn-add d-flex align-items-center gap-2">
                <i class="fa fa-plus-circle"></i> Tambah User
            </a>

            <form action="<?php echo e(route('user.index')); ?>" method="GET" class="search-bar">
                <i class="fa fa-search"></i>
                <input type="search" name="cari" placeholder="Cari User..." value="<?php echo e(request('cari')); ?>">
            </form>
        </div>
    </div>

    <!-- TABEL USER -->
    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>ID User</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Password</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($user->id); ?></td>
                    <td><?php echo e($user->nama); ?></td>
                    <td><?php echo e($user->email); ?></td>
                    <td><?php echo e($user->role); ?></td>

                    <td>
                        <em>********</em>
                        <a href="<?php echo e(route('user.reset_password', $user->id)); ?>"
                           class="btn btn-sm btn-warning btn-icon-sm">
                           <i class="fa fa-key"></i>
                        </a>
                    </td>

                    <td>
                        <div class="d-flex justify-content-center gap-1">
                            <a href="<?php echo e(route('user.edit', $user->id)); ?>"
                               class="btn btn-sm btn-outline-primary btn-icon-sm">
                                <i class="fa fa-edit"></i>
                            </a>

                            <form action="<?php echo e(route('user.hapus', $user->id)); ?>" 
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin hapus user ini?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-sm btn-outline-danger btn-icon-sm">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6">Tidak ada data user.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\barang-museum baru banget\barang-museum\resources\views/admin/user.blade.php ENDPATH**/ ?>