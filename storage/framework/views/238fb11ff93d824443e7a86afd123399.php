

<?php $__env->startSection('title', 'Dashboard Admin'); ?>

<?php $__env->startSection('konten'); ?>

<style>
    /* --- Glass Brown Style Premium --- */
    .glass-box {
        background: rgba(120, 101, 84, 0.4);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255,255,255,0.25);
        border-radius: 14px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.25);
    }

    .stat-card {
        padding: 22px;
        text-align: center;
        color: white;
        border-radius: 14px;
        background: rgba(143, 131, 115, 0.45);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255,255,255,0.18);
        box-shadow: 0 4px 12px rgba(0,0,0,0.25);
    }

    /* ===== HERO ADMIN ===== */
    .hero-admin {
        width: 100vw;
        height: 55vw;
        max-height: 380px;
        position: relative;
        overflow: hidden;
        margin-left: calc(-50vw + 50%);
        margin-top: -25px;
    }

    .hero-admin img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: brightness(0.55);
        display: block;
    }

    .hero-admin .hero-text {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        color: white;
        padding: 15px;
    }
</style>

<!-- ================== HERO BANNER ================== -->
<div class="hero-admin">
    <img src="<?php echo e(asset('images/museum.jpeg')); ?>" alt="Museum">

    <div class="hero-text">
        <?php
            $rawNama = auth()->user()->nama ?? 'Admin';
            $namaTeks = is_array($rawNama) ? implode(', ', $rawNama) : $rawNama;
        ?>

        <h2 class="fw-bold">Selamat Datang, <?php echo e($namaTeks); ?> <span class="fw-normal">(Admin)</span></h2>
        <p class="fst-italic fs-5 opacity-75">Kelola data museum dengan mudah dan cepat</p>
    </div>
</div>

<!-- ================== STATISTIK (Container agar tidak full) ================== -->
<div class="container mt-4">
    <div class="row text-white">

        <?php
            $stats = [
                ['Jumlah Koleksi', $jumlahKoleksi ?? 0],
                ['Jumlah Lokasi', $jumlahLokasi ?? 0],
                ['Jumlah User', $jumlahUser ?? 0],
                ['Laporan Bulanan', $laporanBulanan ?? 0],
            ];
        ?>

        <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $count]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <h6 class="text-uppercase"><?php echo e($label); ?></h6>
                <h2 class="fw-bold"><?php echo e($count); ?></h2>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>
</div>

<!-- ================== GRAFIK (Container juga) ================== -->
<div class="container mt-4">
    <div class="row">

        <!-- PIE -->
        <div class="col-md-6 mb-4">
            <div class="glass-box p-3 shadow-sm" style="height: 400px;">
                <h5 class="text-white text-center mb-3">Grafik Pie: Koleksi per Kategori</h5>
                <canvas id="pieChart" style="max-height: 300px;"></canvas>
            </div>
        </div>

        <!-- BAR -->
        <div class="col-md-6 mb-4">
            <div class="glass-box p-3 shadow-sm" style="height: 400px;">
                <h5 class="text-white text-center mb-3">Grafik Bar: Koleksi per Lokasi</h5>
                <canvas id="barChart" style="max-height: 300px;"></canvas>
            </div>
        </div>

    </div>
</div>

<!-- ================== NOTIFIKASI (Container) ================== -->
<div class="container mt-4 mb-5">
    <div class="glass-box p-4 shadow-sm text-white">
        <h4 class="mb-3">Notifikasi</h4>

        <?php
            $notif = session('notifikasi');
            $pesan = is_array($notif) ? ($notif['message'] ?? null) : $notif;
            $ikon  = is_array($notif) ? ($notif['icon'] ?? 'info-circle') : 'info-circle';
            $warna = is_array($notif) ? ($notif['color'] ?? 'light') : 'light';
        ?>

        <?php if($pesan): ?>
            <p class="mb-1">
                <i class="bi bi-<?php echo e($ikon); ?> me-2 text-<?php echo e($warna); ?>"></i>
                <?php echo e($pesan); ?>

            </p>
        <?php else: ?>
            <p class="opacity-75 fst-italic">Belum ada notifikasi baru.</p>
        <?php endif; ?>
    </div>
</div>

<!-- ================== CHART JS ================== -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const kategoriLabels = <?php echo json_encode($kategoriLabels ?? []); ?>;
    const kategoriCounts = <?php echo json_encode($kategoriCounts ?? []); ?>;
    const lokasiLabels   = <?php echo json_encode($lokasiLabels ?? []); ?>;
    const lokasiCounts   = <?php echo json_encode($lokasiCounts ?? []); ?>;

    /* ==== PIE ==== */
    if (kategoriLabels.length > 0) {
        new Chart(document.getElementById('pieChart'), {
            type: 'pie',
            data: {
                labels: kategoriLabels,
                datasets: [{
                    data: kategoriCounts,
                    backgroundColor: ['#A28F7A','#CBB9A4','#E3D7C5','#8E7C67','#D6C3B2']
                }]
            }
        });
    }

    /* ==== BAR ==== */
    if (lokasiLabels.length > 0) {
        new Chart(document.getElementById('barChart'), {
            type: 'bar',
            data: {
                labels: lokasiLabels,
                datasets: [{
                    label: 'Jumlah Koleksi',
                    data: lokasiCounts,
                    backgroundColor: '#BFA890'
                }]
            },
            options: {
                scales: { y: { beginAtZero: true }}
            }
        });
    }
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\barang-museum baru banget\barang-museum\resources\views/admin/home.blade.php ENDPATH**/ ?>