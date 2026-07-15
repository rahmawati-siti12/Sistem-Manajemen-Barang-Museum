

<?php $__env->startSection('title', 'Koleksi Pengunjung'); ?>

<?php $__env->startSection('konten'); ?>

<style>

/* =====================================================
   BACKGROUND FULLSCREEN DENGAN GRADIENT PREMIUM
===================================================== */
.koleksi-bg {
    background: linear-gradient(
                rgba(0,0,0,0.4), 
                rgba(0,0,0,0.4)
              ),
              url('<?php echo e(asset("images/dashboard.jpg")); ?>') center/cover no-repeat fixed;
    min-height: calc(100vh - 120px);
    padding: 50px 0;
}

/* =====================================================
   WRAPPER KONTEN
===================================================== */
.koleksi-content {
    width: 95%;
    max-width: 1200px;
    margin: auto;
}

/* =====================================================
   HEADER / TITLE BAR PREMIUM
===================================================== */
.header-koleksi {
    background: rgba(170, 136, 108, 0.85);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 18px 28px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 12px 40px rgba(0,0,0,0.45);
    border: 1px solid rgba(255,255,255,0.25);
}

.header-koleksi h4 {
    color: #fff;
    font-weight: 700;
    font-size: 1.7rem;
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;
    gap: 12px;
}

/* =====================================================
   SEARCH BOX
===================================================== */
.search-box {
    display: flex;
    align-items: center;
    background: rgba(255,255,255,0.95);
    border-radius: 30px;
    padding: 8px 18px;
    width: 270px;
    border: 1.8px solid #CAB6A3;
    transition: 0.3s;
}

.search-box:hover {
    border-color: #A37B54;
}

.search-box input {
    border: none;
    outline: none;
    width: 100%;
    background: transparent;
}

/* =====================================================
   CARD KOLEKSI
===================================================== */
.koleksi-card {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 10px 28px rgba(0,0,0,0.25);
    overflow: hidden;
    transition: 0.3s;
    border: 1px solid #E6D7C7;
}

.koleksi-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 18px 40px rgba(0,0,0,0.35);
}

.koleksi-card img {
    height: 220px;
    width: 100%;
    object-fit: cover;
    transition: 0.3s;
}

.koleksi-card:hover img {
    filter: brightness(0.9);
}

/* =====================================================
   BUTTON DETAIL PREMIUM
===================================================== */
.btn-brown {
    background: linear-gradient(145deg, #ffffff, #F7EFE7);
    border-radius: 12px;
    padding: 7px 24px;
    font-weight: 600;
    color: #A9744F;
    border: 2px solid #A9744F;
    transition: 0.3s;
}

.btn-brown:hover {
    background-color: #EAD6C5;
    transform: translateY(-2px);
}

.btn-brown:active {
    transform: scale(0.95);
    background-color: #A9744F !important;
    color: #fff !important;
}

/* =====================================================
   MODAL KOLEKSI PREMIUM
===================================================== */
.modal-content {
    border-radius: 22px;
    padding: 25px;
    background: #FFFDFC;
    box-shadow: 0 16px 45px rgba(0,0,0,0.35);
    border: none;
}

.modal-img {
    border-radius: 14px;
    max-height: 240px;
    object-fit: cover;
    margin-bottom: 18px;
}

.modal-title {
    font-weight: 700;
    margin-bottom: 10px;
}

.detail-row {
    font-size: 0.95rem;
    margin-bottom: 4px;
}

.detail-row strong {
    color: #6A4B32;
}

/* =====================================================
   RESPONSIVE
===================================================== */
@media (max-width: 576px) {
    .header-koleksi {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
}

</style>

<!-- =====================================================
     BACKGROUND WRAPPER
===================================================== -->
<div class="koleksi-bg">
<div class="koleksi-content">

    <!-- HEADER -->
    <div class="header-koleksi mb-4">
        <h4>
            <i class="fa-solid fa-landmark"></i>
            Koleksi Pengunjung
        </h4>

        <form action="<?php echo e(route('koleksi.pengunjung')); ?>" method="GET" class="search-box">
            <input type="text" name="cari" placeholder="Cari koleksi..."
                   value="<?php echo e(request('cari')); ?>">
        </form>
    </div>

    <!-- LIST KOLEKSI -->
    <div class="row">
        <?php $__currentLoopData = $koleksi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="koleksi-card">
                <img src="<?php echo e(asset('storage/' . $item->gambar)); ?>" alt="<?php echo e($item->nama_koleksi); ?>">

                <div class="text-center p-3">
                    <h6 class="fw-bold"><?php echo e($item->nama_koleksi); ?></h6>

                    <button class="btn-brown mt-2"
                        data-bs-toggle="modal"
                        data-bs-target="#modalKoleksi"
                        data-nama="<?php echo e(e($item->nama_koleksi)); ?>"
                        data-asal="<?php echo e(e($item->asal_koleksi ?? '-')); ?>"
                        data-tahun="<?php echo e(e($item->tahun_perolehan ?? '-')); ?>"
                        data-kategori="<?php echo e(e($item->kategori ?? '-')); ?>"
                        data-deskripsi="<?php echo e(e($item->deskripsi ?? 'Deskripsi belum tersedia')); ?>"
                        data-gambar="<?php echo e(asset('storage/' . $item->gambar)); ?>">
                        Detail
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

</div>
</div>

<?php $__env->stopSection(); ?>


<?php $__env->startPush('modals'); ?>
<!-- MODAL -->
<div class="modal fade" id="modalKoleksi" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content">

      <div class="text-center">
        <img id="modalGambar" class="img-fluid modal-img">
      </div>

      <h5 id="modalNama" class="modal-title text-center"></h5>

      <p class="detail-row"><strong>Kategori:</strong> <span id="modalKategori"></span></p>
      <p class="detail-row"><strong>Asal:</strong> <span id="modalAsal"></span></p>
      <p class="detail-row"><strong>Tahun:</strong> <span id="modalTahun"></span></p>
      <p class="detail-row"><strong>Deskripsi:</strong> <span id="modalDeskripsi"></span></p>

      <div class="text-center">
        <button class="btn-brown mt-3" data-bs-dismiss="modal">Tutup</button>
      </div>

    </div>
  </div>
</div>
<?php $__env->stopPush(); ?>


<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-brown').forEach(button => {
        if (button.dataset.nama) {
            button.addEventListener('click', () => {
                document.getElementById('modalNama').innerText = button.dataset.nama;
                document.getElementById('modalAsal').innerText = button.dataset.asal;
                document.getElementById('modalTahun').innerText = button.dataset.tahun;
                document.getElementById('modalKategori').innerText = button.dataset.kategori;
                document.getElementById('modalDeskripsi').innerText = button.dataset.deskripsi;
                document.getElementById('modalGambar').src = button.dataset.gambar;
            });
        }
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layout.pengunjung', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\barang-museum baru banget\barang-museum\resources\views/pengunjung/koleksi_pengunjung.blade.php ENDPATH**/ ?>