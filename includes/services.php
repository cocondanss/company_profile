<!-- ========== SERVICES ========== -->
<section class="section" id="services">
    <div class="container">
        <div class="section-header center reveal">
            <span class="section-label">Layanan Kami</span>
            <h2 class="section-title">Solusi Lengkap untuk Kebutuhan Digital</h2>
            <p class="section-subtitle">
                Kami menyediakan rangkaian layanan teknologi komprehensif untuk mendukung setiap tahap transformasi digital bisnis Anda.
            </p>
        </div>
        
        <div class="services-grid">
            <?php foreach ($services as $i => $service): ?>
            <div class="service-card reveal reveal-delay-<?= ($i % 3) + 1 ?>">
                <div class="service-icon">
                    <?= $service['icon'] ?>
                </div>
                <h3 class="service-title"><?= htmlspecialchars($service['title']) ?></h3>
                <p class="service-desc"><?= htmlspecialchars($service['desc']) ?></p>
                <a href="#contact" class="service-link">
                    Pelajari Lebih Lanjut
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
