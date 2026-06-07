<!-- ========== CONTACT ========== -->
<section class="section contact" id="contact">
    <div class="container">
        <div class="section-header center reveal">
            <span class="section-label">Hubungi Kami</span>
            <h2 class="section-title">Mari Wujudkan Ide Anda</h2>
            <p class="section-subtitle">
                Siap memulai proyek digital Anda? Hubungi kami untuk konsultasi gratis dan temukan solusi terbaik untuk bisnis Anda.
            </p>
        </div>
        
        <div class="contact-grid">
            <!-- Left: Info -->
            <div class="reveal">
                <div class="contact-info-cards">
                    <div class="contact-info-card">
                        <div class="contact-info-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        </div>
                        <div>
                            <div class="contact-info-label">Email</div>
                            <div class="contact-info-value"><?= htmlspecialchars($company['email']) ?></div>
                        </div>
                    </div>
                    
                    <div class="contact-info-card">
                        <div class="contact-info-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                        </div>
                        <div>
                            <div class="contact-info-label">Telepon</div>
                            <div class="contact-info-value"><?= htmlspecialchars($company['phone']) ?></div>
                        </div>
                    </div>
                    
                    <div class="contact-info-card">
                        <div class="contact-info-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        </div>
                        <div>
                            <div class="contact-info-label">Alamat</div>
                            <div class="contact-info-value"><?= htmlspecialchars($company['address']) ?></div>
                        </div>
                    </div>
                    
                    <div class="contact-info-card">
                        <div class="contact-info-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        </div>
                        <div>
                            <div class="contact-info-label">Jam Operasional</div>
                            <div class="contact-info-value">Senin — Jumat, 09:00 — 18:00 WIB</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right: Form -->
            <div class="reveal reveal-delay-2">
                <form class="contact-form" id="contactForm" method="post" novalidate>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="name">Nama Lengkap</label>
                            <input type="text" class="form-input" id="name" name="name" placeholder="Masukkan nama Anda" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" class="form-input" id="email" name="email" placeholder="email@example.com" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="subject">Subjek</label>
                        <input type="text" class="form-input" id="subject" name="subject" placeholder="Topik pesan Anda">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="message">Pesan</label>
                        <textarea class="form-textarea" id="message" name="message" placeholder="Ceritakan kebutuhan proyek Anda..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary form-submit">
                        Kirim Pesan
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
                    </button>
                    <div class="form-message" role="alert"></div>
                </form>
            </div>
        </div>
    </div>
</section>
