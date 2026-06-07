<!-- ========== TEAM ========== -->
<section class="section team" id="team">
    <div class="container">
        <div class="section-header center reveal">
            <span class="section-label">Tim Kami</span>
            <h2 class="section-title">Para Ahli di Balik Kesuksesan</h2>
            <p class="section-subtitle">
                Tim profesional berpengalaman yang berdedikasi untuk memberikan solusi teknologi terbaik bagi bisnis Anda.
            </p>
        </div>
        
        <div class="team-grid">
            <?php foreach ($team as $i => $member): ?>
            <div class="team-card reveal reveal-delay-<?= $i + 1 ?>">
                <div class="team-avatar">
                    <img src="<?= htmlspecialchars($member['image']) ?>" 
                         alt="<?= htmlspecialchars($member['name']) ?>" 
                         loading="lazy"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="team-avatar-initials" style="display: none;">
                        <?= htmlspecialchars($member['initials']) ?>
                    </div>
                </div>
                <h3 class="team-name"><?= htmlspecialchars($member['name']) ?></h3>
                <p class="team-role"><?= htmlspecialchars($member['role']) ?></p>
                <p class="team-bio"><?= htmlspecialchars($member['bio']) ?></p>
                <div class="team-social">
                    <a href="<?= htmlspecialchars($member['linkedin']) ?>" aria-label="LinkedIn" target="_blank" rel="noopener">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle></svg>
                    </a>
                    <a href="<?= htmlspecialchars($member['twitter']) ?>" aria-label="Twitter" target="_blank" rel="noopener">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path></svg>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
