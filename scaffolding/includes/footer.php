<?php
    $gitSha       = getenv('VERCEL_GIT_COMMIT_SHA');
    $deployVer    = $gitSha ? substr($gitSha, 0, 8) : (string) time();
    $globalJsFile = __DIR__ . '/../assets/js/global.js';
    $globalJsVer  = file_exists($globalJsFile) ? filemtime($globalJsFile) : $deployVer;
    ?>
    <script src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/js/global.js?v=<?= $globalJsVer ?>" defer></script>
    <?php if ($pageJs !== ''): ?>
        <?php
        $cleanPageJs = strtok($pageJs, '?');
        $pageJsFile  = __DIR__ . '/../assets/js/' . $cleanPageJs;
        $pageJsVer   = file_exists($pageJsFile) ? filemtime($pageJsFile) : $deployVer;
        ?>
        <script src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/js/<?= htmlspecialchars($cleanPageJs, ENT_QUOTES, 'UTF-8') ?>?v=<?= $pageJsVer ?>" defer></script>
    <?php endif; ?>

  <!-- 8. PITCH-BLACK FOOTER + MASSIVE WORDMARK -->
  <footer class="site-footer">
    <div class="container">
      
      <div class="footer-top-grid">
        
        <!-- Col 1: Brand & Profile -->
        <div>
          <div class="footer-brand-wrap">
            <svg viewBox="0 0 48 48" width="28" height="28" aria-hidden="true">
              <path d="M12 5h24l10 19-10 19H12L2 24 12 5Z" fill="#F3C243"></path>
              <path d="M17 14v20M31 14v20M17 14h14M17 34h14M17 14l14 20M31 14L17 34" stroke="#0A0A0A" stroke-width="2.5" stroke-linecap="square" fill="none"></path>
            </svg>
            <span class="footer-brand-name">REGINA AL BARAKAH</span>
          </div>
          <p class="footer-desc">Pusat jasa sewa dan penyedia scaffolding pipa baja standar SNI sejak 2021 di Sulawesi Tenggara. Mengutamakan kepastian stok dan keselamatan kerja K3.</p>
        </div>

        <!-- Col 2: Navigation Links -->
        <div>
          <div class="footer-col-title">Menu</div>
          <ul class="footer-nav-list">
            <li><a href="index.php">Beranda</a></li>
            <li><a href="product.php">Produk &amp; Komponen</a></li>
            <li><a href="about.php">Tentang Kami</a></li>
            <li><a href="contact.php">Kontak</a></li>
          </ul>
        </div>

        <!-- Col 3: Yard Address & Schedule -->
        <div>
          <div class="footer-col-title">Alamat Yard</div>
          <p class="footer-address">Kawasan Yard Baru, Kota Bau-Bau, Sulawesi Tenggara</p>
          <a href="https://maps.google.com" target="_blank" rel="noopener noreferrer" class="footer-maps-link">
            Buka Petunjuk Arah Google Maps ↗
          </a>
          <div class="footer-hours">
            Senin – Sabtu: 08:00 – 17:00 WITA<br>
            <span style="color: var(--c-yellow); font-weight: 600;">Layanan Emergency Proyek: 24 Jam</span>
          </div>
        </div>

        <!-- Col 4: Contact Actions -->
        <div>
          <div class="footer-col-title">Hubungi Kami</div>
          <div class="footer-contact-actions">
            <a href="https://wa.me/6281242207221" target="_blank" rel="noopener noreferrer" class="btn btn--primary">
              WhatsApp Kami
            </a>
            <div class="footer-phone-pill">
              <svg class="icon-inline" viewBox="0 0 24 24">
                <path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"></path>
              </svg>
              +62 812-4220-7221
            </div>
            <div class="footer-email">rulbtn5@gmail.com</div>
          </div>
        </div>

      </div>

      <!-- Giant Edge-to-Edge Wordmark -->
      <div class="footer-wordmark-wrap">
        <svg viewBox="0 0 48 48" width="60" height="60" aria-hidden="true" style="flex-shrink: 0;">
          <path d="M12 5h24l10 19-10 19H12L2 24 12 5Z" fill="#F3C243"></path>
          <path d="M17 14v20M31 14v20M17 14h14M17 34h14M17 14l14 20M31 14L17 34" stroke="#0A0A0A" stroke-width="2.5" stroke-linecap="square" fill="none"></path>
        </svg>
        <div class="footer-wordmark">REGINA AL BARAKAH GROUP</div>
      </div>

      <!-- Bottom Bar -->
      <div class="footer-bottom-bar">
        <p>© 2026 Regina Al Barakah Group — Layanan Scaffolding Terpercaya di Sulawesi Tenggara</p>
      </div>

    </div>
  </footer>

  <!-- FLOATING WHATSAPP BUTTON -->
  <a href="https://wa.me/6281242207221?text=Halo%20Admin%20Regina%20Al%20Barakah,%20saya%20ingin%20tanya%20sewa%20cepat." target="_blank" rel="noopener noreferrer" class="floating-wa">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
      <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm0 18.15c-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 01-1.26-4.38c0-4.54 3.7-8.24 8.25-8.24 2.2 0 4.27.86 5.82 2.42a8.18 8.18 0 012.41 5.83c0 4.54-3.7 8.23-8.23 8.23zm4.52-6.16c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.12-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.24-1.47-1.38-1.72-.15-.25-.02-.38.11-.51.11-.11.25-.29.37-.43.12-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.76-1.84-.2-.48-.4-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.12.17 1.77 2.7 4.29 3.79.6.26 1.07.41 1.43.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.15-1.18-.07-.11-.23-.18-.47-.3z"></path>
    </svg>
    Tanya Sewa Cepat
  </a>

  <script src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/js/global.js" defer></script>
  <?php if ($pageJs !== ''): ?>
    <script src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/js/<?= htmlspecialchars($pageJs, ENT_QUOTES, 'UTF-8') ?>" defer></script>
  <?php endif; ?>
</body>
</html>