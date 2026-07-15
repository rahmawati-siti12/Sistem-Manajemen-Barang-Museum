<footer class="footer-coklat text-white mt-auto">
    <div class="text-center">
        <h5 class="fw-bold mb-2">Museum Sejarah Nasional</h5>
        <p class="mb-3">Terhubung dengan kami melalui media sosial berikut:</p>

        <div class="d-flex justify-content-center gap-3 flex-wrap mb-3">
            <a href="https://instagram.com" class="social-icon-footer" target="_blank">
                <i class="fab fa-instagram"></i>
            </a>
            <a href="https://youtube.com" class="social-icon-footer" target="_blank">
                <i class="fab fa-youtube"></i>
            </a>
            <a href="https://twitter.com" class="social-icon-footer" target="_blank">
                <i class="fab fa-x-twitter"></i>
            </a>
            <a href="https://tiktok.com" class="social-icon-footer" target="_blank">
                <i class="fab fa-tiktok"></i>
            </a>
            <a href="https://wa.me/6281234567890" class="social-icon-footer" target="_blank">
                <i class="fab fa-whatsapp"></i>
            </a>
        </div>

        <p class="small mb-0">&copy; <?php echo e(date('Y')); ?> Museum Sejarah Nasional. All rights reserved.</p>
    </div>
</footer>

<style>
/* FOOTER FULL WIDTH PREMIUM */
.footer-coklat {
    width: 100%;
    background: rgba(157, 138, 124, 0.85); /* warna navbar */
    backdrop-filter: blur(4px);
    padding: 40px 20px;
    color: white;
}

/* ICON */
.social-icon-footer {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.25);
    border: 2px solid transparent;
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 1.2rem;
    transition: all 0.3s ease;
}

/* HOVER GOLD */
.social-icon-footer:hover {
    transform: scale(1.2);
    background: rgba(255, 215, 0, 0.7);
    border-color: rgba(255, 215, 0, 0.9);
    color: #222;
}
</style>
<?php /**PATH C:\laragon\www\barang-museum baru banget\barang-museum\resources\views/components/footer.blade.php ENDPATH**/ ?>