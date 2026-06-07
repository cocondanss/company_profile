<!-- ========== ABOUT ========== -->
<section class="section about" id="about">
    <div class="container">
        <div class="about-grid">
            <!-- Left: Image -->
            <div class="about-image-wrapper reveal">
                <div class="about-image-card">
                    <div class="about-image-inner">
                        <span class="about-image-text"><?= $company['logo'] ?></span>
                    </div>
                </div>
                <div class="about-image-badge">
                    <div class="number"><?= date('Y') - $company['year_founded'] ?>+</div>
                    <div class="text">Years</div>
                </div>
            </div>
            
            <!-- Right: Text -->
            <div class="about-text reveal reveal-delay-2">
                <div class="section-header">
                    <span class="section-label">Tentang Kami</span>
                    <h2 class="section-title">Membangun Solusi Digital yang Berkelanjutan</h2>
                </div>
                
                <p>
                    Sejak didirikan pada tahun <?= $company['year_founded'] ?>, <strong><?= htmlspecialchars($company['name']) ?></strong> 
                    telah menjadi mitra teknologi terpercaya bagi ratusan perusahaan di Indonesia.
                </p>
                <p>
                    Kami menggabungkan keahlian teknis mendalam dengan pemahaman bisnis yang kuat untuk 
                    menghadirkan solusi digital yang tidak hanya canggih, tetapi juga berdampak nyata 
                    pada pertumbuhan bisnis klien kami.
                </p>
                
                <div class="about-features">
                    <div class="about-feature">
                        <span class="about-feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        </span>
                        Agile Methodology
                    </div>
                    <div class="about-feature">
                        <span class="about-feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        </span>
                        24/7 Support
                    </div>
                    <div class="about-feature">
                        <span class="about-feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        </span>
                        ISO 27001 Certified
                    </div>
                    <div class="about-feature">
                        <span class="about-feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        </span>
                        Scalable Solutions
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Stats -->
        <div class="stats">
            <?php foreach ($stats as $i => $stat): ?>
            <div class="stat-card reveal reveal-delay-<?= $i + 1 ?>">
                <div class="stat-number" data-target="<?= $stat['value'] ?>" data-suffix="<?= $stat['suffix'] ?>">0</div>
                <div class="stat-label"><?= htmlspecialchars($stat['label']) ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
