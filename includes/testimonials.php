<!-- ========== TESTIMONIALS ========== -->
<?php
// Group testimonials into slides of 2
$testimonialSlides = array_chunk($testimonials, 2);
?>
<section class="section" id="testimonials">
    <div class="container">
        <div class="section-header center reveal">
            <span class="section-label">Testimoni</span>
            <h2 class="section-title">Apa Kata Klien Kami</h2>
            <p class="section-subtitle">
                Kepercayaan dan kepuasan klien adalah prioritas utama kami. Berikut pengalaman mereka bekerja bersama NovaTech.
            </p>
        </div>
        
        <div class="testimonials-wrapper reveal reveal-delay-2">
            <div class="testimonials-track">
                <?php foreach ($testimonialSlides as $slide): ?>
                <div class="testimonial-slide">
                    <?php foreach ($slide as $testimonial): ?>
                    <div class="testimonial-card">
                        <div class="testimonial-quote-icon">"</div>
                        <p class="testimonial-text"><?= htmlspecialchars($testimonial['quote']) ?></p>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar"><?= htmlspecialchars($testimonial['initials']) ?></div>
                            <div>
                                <div class="testimonial-author-name"><?= htmlspecialchars($testimonial['name']) ?></div>
                                <div class="testimonial-author-role"><?= htmlspecialchars($testimonial['role']) ?></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="testimonials-nav">
                <?php foreach ($testimonialSlides as $i => $slide): ?>
                <button class="testimonials-dot <?= $i === 0 ? 'active' : '' ?>" 
                        aria-label="Go to slide <?= $i + 1 ?>"></button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
