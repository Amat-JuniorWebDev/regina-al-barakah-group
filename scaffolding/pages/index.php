<?php
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');

if (PHP_SAPI !== 'cli') {
    $requestMethod = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
    if (!in_array($requestMethod, ['GET', 'HEAD'], true)) {
        if (!headers_sent()) {
            header_remove('X-Powered-By');
            http_response_code(405);
            header('Allow: GET, HEAD');
            header('Content-Type: text/plain; charset=UTF-8');
            header('X-Content-Type-Options: nosniff');
        }
        exit('405 Method Not Allowed');
    }

    $requestUri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
    if (
        strpos($requestUri, "\0") !== false
        || stripos($requestUri, '%00') !== false
        || strlen($requestUri) > 2048
    ) {
        if (!headers_sent()) {
            header_remove('X-Powered-By');
            http_response_code(400);
            header('Content-Type: text/plain; charset=UTF-8');
            header('X-Content-Type-Options: nosniff');
        }
        exit('400 Bad Request');
    }

    if (!headers_sent()) {
        header_remove('X-Powered-By');
        header('X-Frame-Options: SAMEORIGIN');
        header('X-Content-Type-Options: nosniff');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=()');
        header('Cross-Origin-Opener-Policy: same-origin-allow-popups');
    }
}

$pageTitle  = 'Regina Al Barakah Group — Sewa & Jual Scaffolding Standar Industri';
$cssBaseDir = realpath(__DIR__ . '/../assets/css');
$cssFile    = ($cssBaseDir !== false) ? realpath($cssBaseDir . DIRECTORY_SEPARATOR . 'index.css') : false;
$cssValid   = $cssFile !== false
    && strpos($cssFile, $cssBaseDir . DIRECTORY_SEPARATOR) === 0
    && is_file($cssFile)
    && is_readable($cssFile);
$cssMtime   = $cssValid ? filemtime($cssFile) : false;
$pageCss    = 'index.css?v=' . ($cssMtime !== false ? (string) $cssMtime : (string) time());
$pageJs     = 'index.js';

$includesDir = realpath(__DIR__ . '/../includes');
$headerFile  = ($includesDir !== false) ? realpath($includesDir . DIRECTORY_SEPARATOR . 'header.php') : false;

if (
    $headerFile === false
    || strpos($headerFile, $includesDir . DIRECTORY_SEPARATOR) !== 0
    || !is_file($headerFile)
    || !is_readable($headerFile)
) {
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/plain; charset=UTF-8');
        header('X-Content-Type-Options: nosniff');
    }
    exit('500 Internal Server Error');
}

require_once $headerFile;
?>

  <!-- 2. FULL-BLEED INDUSTRIAL HERO -->
  <section class="hero" id="beranda" style="min-height: 820px; padding-top: 5rem; justify-content: space-between; position: relative;">
    <div class="hero-bg"></div>
    <div class="hero-vignette"></div>
    

    <!-- Centered Display Title -->
    <div class="container hero-content" style="position: relative; z-index: 10; text-align: center; margin-top: auto; margin-bottom: auto; padding-top: 6rem; padding-bottom: 2rem; display: flex; flex-direction: column; align-items: center; justify-content: center;"><div style="position: relative; display: flex; flex-direction: column; align-items: center; justify-content: center; width: 100%; max-width: 1100px; text-align: center; margin: 0px auto; min-height: 220px;"><div class="hero-watermark" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 100%; text-align: center; pointer-events: none; z-index: 1; white-space: nowrap; font-family: var(--font-display, &quot;Bebas Neue&quot;, sans-serif); font-size: clamp(6.5rem, 16vw, 15.5rem); line-height: 1; margin: 0px; color: transparent; -webkit-text-stroke-width: 2px; -webkit-text-stroke-color: rgba(27, 25, 30, 0.22); letter-spacing: 0.04em;">SCAFFOLDING</div><div style="position: relative; z-index: 2; margin: 0; line-height: 0.95; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center;"><h1 class="display-h1 hero-h1" style="margin: 0px; line-height: 0.95; text-align: center; font-size: clamp(3.25rem, 6.5vw, 5.5rem); letter-spacing: 0.02em; color: var(--c-charcoal); text-shadow: rgba(255, 255, 255, 0.7) 0px 1px 1px;">SEWA &amp; JUAL SCAFFOLDING</h1><div class="hero-subtitle" style="margin-top: 0.65rem; line-height: 1; text-align: center; letter-spacing: 0.35em;">S T A N D A R &nbsp; I N D U S T R I</div></div></div></div>

    <!-- Scaffolding Cutout overlapping lower section -->
    

    <!-- Lower Asymmetric 3-Card Bento Strip -->
    <div class="container hero-bento-wrap">
      <div class="hero-bento-cta">
        <a href="https://wa.me/6281242207221?text=Halo%20Admin%20Regina%20Al%20Barakah,%20saya%20ingin%20konsultasi%20sewa%20scaffolding." target="_blank" rel="noopener noreferrer" class="hero-cta-pill">
          <span class="hero-cta-pill__label">Konsultasi Sewa</span>
          <span class="hero-cta-pill__cap" aria-hidden="true">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square" stroke-linejoin="miter">
              <path d="M7 17L17 7M9 7h8v8"></path>
            </svg>
          </span>
        </a>

        <div class="hero-cta-meta" aria-label="Informasi Layanan Gudang">
          <span class="hero-cta-meta__item">
            <span class="hero-cta-meta__live" aria-hidden="true"></span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <circle cx="12" cy="12" r="9"></circle>
              <path d="M12 7v5l3 2"></path>
            </svg>
            <span>Respon <strong>&lt; 15 Menit</strong></span>
          </span>
          <span class="hero-cta-meta__sep" aria-hidden="true"></span>
          <span class="hero-cta-meta__item">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M3 9.5L12 4l9 5.5V20H3V9.5Z"></path>
              <path d="M9 20v-6h6v6"></path>
            </svg>
            <span>Gudang <strong>Bau-Bau</strong></span>
          </span>
        </div>
      </div>

      <div class="hero-bento-grid">
        <!-- Kartu 1 (Kiri — Jangkar Gelap) -->
        <a href="product.php#katalog" class="hero-bento-card hero-bento-card--dark">
          <div class="hero-bento-head">
            <div class="hero-bento-top">
              <div class="hero-bento-metric">500+</div>
              <div class="hero-bento-sub">Set Ready Stock Gudang</div>
            </div>
            <span class="hero-bento-icon hero-bento-icon--dark" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="square" stroke-linejoin="miter">
                <path d="M5 4v16M19 4v16M5 7h14M5 17h14M5 7l14 10M19 7L5 17"></path>
              </svg>
            </span>
          </div>
          <div class="hero-bento-foot">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="hero-bento-foot-icon" aria-hidden="true">
              <path d="M12 21s-6-5.3-6-10a6 6 0 1 1 12 0c0 4.7-6 10-6 10Z"></path>
              <circle cx="12" cy="11" r="2"></circle>
            </svg>
            <span>Mitra proyek Bau-Bau, Buton &amp; Muna</span>
          </div>
        </a>

        <!-- Kartu 2 (Tengah — Putih Standar Mutu) -->
        <a href="product.php#katalog" class="hero-bento-card hero-bento-card--light">
          <div class="hero-bento-head">
            <div class="hero-bento-title">Bekerja sesuai<br>standar mutu:</div>
            <span class="hero-bento-icon hero-bento-icon--light" aria-hidden="true">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6l7-3Z"></path>
                <path d="M9.2 12.2l2 2 3.8-4" stroke="#B8820E" stroke-width="1.8"></path>
              </svg>
            </span>
          </div>
          <div class="hero-bento-tags">
            <span>SNI</span>
            <i>•</i>
            <span>Galvanis</span>
            <i>•</i>
            <span>Uji K3</span>
            <i>•</i>
            <span>T170 / T190</span>
          </div>
        </a>

        <!-- Kartu 3 (Kanan — Putih Alur & Visual Produk) -->
        <a href="https://wa.me/6281242207221?text=Halo%20Admin%20Regina%20Al%20Barakah,%20saya%20ingin%20cek%20jadwal%20pengiriman%20armada%20scaffolding." target="_blank" rel="noopener noreferrer" class="hero-bento-card hero-bento-card--wide">
          <div class="hero-bento-stepper">
            <span class="hero-bento-step is-active">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M4 5h16v11H8l-4 4V5Z"></path>
              </svg>
              <span>Konsultasi</span>
            </span>
            <span class="hero-bento-line"></span>
            <span class="hero-bento-step">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="4" y="4" width="16" height="16" rx="1"></rect>
                <path d="M4 10h16M10 10v10"></path>
              </svg>
              <span>Hitung Set</span>
            </span>
            <span class="hero-bento-line"></span>
            <span class="hero-bento-step is-muted">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 6h11v10H3V6Zm11 4h4l3 3v3h-7v-6Z"></path>
                <circle cx="7.5" cy="17.5" r="1.75"></circle>
                <circle cx="17.5" cy="17.5" r="1.75"></circle>
              </svg>
              <span>Kirim 1–2 Jam</span>
            </span>
          </div>
          <div class="hero-bento-wide-body">
            <p class="hero-bento-desc">Armada mandiri langsung dari yard ke lokasi proyek Anda.</p>
            <img src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/image/products/mf17.jpg" alt="Unit Scaffolding SNI" class="hero-bento-thumb">
          </div>
        </a>
      </div>
    </div>

    <!-- Bottom Solid Charcoal Strip -->
    <div class="hero-strip">
      <div class="container">
        <div class="hero-strip-grid"><div class="hero-strip-item" style="display: flex; align-items: center; justify-content: center; gap: 0.45rem; padding: 0.35rem 0.5rem; white-space: nowrap;"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F3C243" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><path d="M3 5h18M3 19h18M7 5v14M17 5v14M7 12h10"></path><circle cx="12" cy="12" r="2" fill="#F3C243"></circle></svg><span style="white-space: nowrap;">BAJA SNI</span></div><div class="hero-strip-item" style="display: flex; align-items: center; justify-content: center; gap: 0.45rem; padding: 0.35rem 0.5rem; white-space: nowrap;"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F3C243" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><path d="M2 17h20"></path><path d="M4 17a8 8 0 0 1 16 0"></path><path d="M9 9h6v3a3 3 0 0 1-6 0V9z"></path><path d="M12 3v3"></path></svg><span style="white-space: nowrap;">STANDAR K3</span></div><div class="hero-strip-item" style="display: flex; align-items: center; justify-content: center; gap: 0.45rem; padding: 0.35rem 0.5rem; white-space: nowrap;"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F3C243" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><path d="M4 21V9l3-3 3 3v12"></path><path d="M14 21V9l3-3 3 3v12"></path><path d="M10 13h4M10 17h4M2 21h20"></path><path d="M12 5V2"></path></svg><span style="white-space: nowrap;">KOTA BAU-BAU</span></div><div class="hero-strip-item" style="display: flex; align-items: center; justify-content: center; gap: 0.45rem; padding: 0.35rem 0.5rem; white-space: nowrap;"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F3C243" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><path d="M12 2L2 7l10 5 10-5-10-5z"></path><path d="M2 17l10 5 10-5"></path><path d="M2 12l10 5 10-5"></path><circle cx="12" cy="12" r="1.5" fill="#F3C243"></circle></svg><span style="white-space: nowrap;">KAB. BUTON</span></div><div class="hero-strip-item" style="display: flex; align-items: center; justify-content: center; gap: 0.45rem; padding: 0.35rem 0.5rem; white-space: nowrap;"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F3C243" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><path d="M3 19h18"></path><path d="M4 19c0-6 3.5-12 8-12s8 6 8 12"></path><path d="M8 19v-4M12 19V7M16 19v-4"></path><path d="M12 2l-2 3h4l-2-3z" fill="#F3C243"></path></svg><span style="white-space: nowrap;">KAB. MUNA</span></div><div class="hero-strip-item" style="display: flex; align-items: center; justify-content: center; gap: 0.45rem; padding: 0.35rem 0.5rem; white-space: nowrap;"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#F3C243" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink: 0;"><circle cx="12" cy="12" r="9"></circle><polygon points="12 4 14.5 9.5 20 12 14.5 14.5 12 20 9.5 14.5 4 12 9.5 9.5 12 4" fill="#F3C243" fill-opacity="0.25"></polygon><circle cx="12" cy="12" r="2" fill="#F3C243"></circle></svg><span style="white-space: nowrap; font-size: 1.2rem; letter-spacing: 0.05em;">SULAWESI TENGGARA</span></div></div>
      </div>
    </div>
  </section>

  <!-- 3. FEATURED SCAFFOLDING CATALOG SECTION -->
  <section class="catalog-section" id="koleksi">
    <div class="container">
      
      <!-- Category Filter Tabs -->
      <div class="filter-tabs">
        <button class="filter-tab active" type="button" data-filter="all" aria-pressed="true">Semua (7)</button>
        <button class="filter-tab" type="button" data-filter="frame" aria-pressed="false">Frame</button>
        <button class="filter-tab" type="button" data-filter="platform" aria-pressed="false">Platform</button>
        <button class="filter-tab" type="button" data-filter="aksesoris" aria-pressed="false">Aksesoris &amp; Penyangga</button>
      </div>

      <!-- Asymmetric Catalog Grid -->
      <div class="catalog-grid">
        
        <!-- Cell 1: Heading Cell -->
        <div class="catalog-header-cell">
          <div class="sub-caps" style="color: var(--c-yellow); margin-bottom: 0.5rem;">KATALOG KOMPONEN</div>
          <h2 class="display-h2" style="color: var(--c-charcoal);">KOLEKSI SCAFFOLDING UTAMA</h2>
          <p>Seluruh material perancah baja galvanis melalui uji beban dan inspeksi fisik berkala sebelum keluar yard.</p>
        </div>

        <!-- Spec Card 1: Scaffolding T170/T190 -->
        <article class="spec-card" data-category="frame">
          <div class="spec-card__panel">
            <span class="stock-chip"><span class="status-dot"></span> Ready Stock</span>
            <img src="../assets/image/products/mf17.jpg" alt="Scaffolding T170 / T190">
          </div>
          <div class="spec-card__body">
            <h3 class="spec-card__title">SCAFFOLDING T170 / T190</h3>
            <div class="spec-rows">
              <div class="spec-row">
                <span class="spec-label">Kategori</span>
                <span class="spec-val">Frame Utama</span>
              </div>
              <div class="spec-row">
                <span class="spec-label">Tipe</span>
                <span class="spec-val">T170 / T190</span>
              </div>
              <div class="spec-row">
                <span class="spec-label">Bahan</span>
                <span class="spec-val">Pipa Baja Galvanis</span>
              </div>
            <div class="spec-row">
                <span class="spec-label">Skema Sewa</span>
                <span class="spec-val">Harian · Mingguan · Bulanan</span>
              </div>
            </div>
            <div class="spec-card__footer">
              <a href="product-detail.php?item=mf170" class="spec-card__detail-link">Lihat Detail Teknis</a>
              <a href="product-detail.php?item=mf170" class="sq-btn" aria-label="Lihat Detail Scaffolding T170 / T190">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"></path></svg>
              </a>
            </div>
          </div>
        </article>

        <!-- Spec Card 2: Catwalk Plat Besi -->
        <article class="spec-card" data-category="platform">
          <div class="spec-card__panel">
            <span class="stock-chip"><span class="status-dot"></span> Ready Stock</span>
            <img src="../assets/image/products/catwalk.jpg" alt="Catwalk Plat Besi">
          </div>
          <div class="spec-card__body">
            <h3 class="spec-card__title">CATWALK PLAT BESI</h3>
            <div class="spec-rows">
              <div class="spec-row">
                <span class="spec-label">Kategori</span>
                <span class="spec-val">Platform Kerja</span>
              </div>
              <div class="spec-row">
                <span class="spec-label">Bahan</span>
                <span class="spec-val">Baja Berlubang SNI</span>
              </div>
              <div class="spec-row">
                <span class="spec-label">Fitur</span>
                <span class="spec-val">Anti-Slip + Pengait Ganda</span>
              </div>
            <div class="spec-row">
                <span class="spec-label">Skema Sewa</span>
                <span class="spec-val">Harian · Mingguan · Bulanan</span>
              </div>
            </div>
            <div class="spec-card__footer">
              <a href="product-detail.php?item=catwalk" class="spec-card__detail-link">Lihat Detail Teknis</a>
              <a href="product-detail.php?item=catwalk" class="sq-btn" aria-label="Lihat Detail Catwalk Plat Besi">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"></path></svg>
              </a>
            </div>
          </div>
        </article>

        <!-- Spec Card 3: Roda Nylon 6 Inch -->
        <article class="spec-card" data-category="aksesoris">
          <div class="spec-card__panel">
            <span class="stock-chip"><span class="status-dot"></span> Ready Stock</span>
            <img src="../assets/image/products/roda6.jpg" alt="Roda Nylon 6 Inch">
          </div>
          <div class="spec-card__body">
            <h3 class="spec-card__title">RODA NYLON 6 INCH</h3>
            <div class="spec-rows">
              <div class="spec-row">
                <span class="spec-label">Kategori</span>
                <span class="spec-val">Aksesoris Mobilisasi</span>
              </div>
              <div class="spec-row">
                <span class="spec-label">Ukuran</span>
                <span class="spec-val">6 Inci Heavy Duty</span>
              </div>
              <div class="spec-row">
                <span class="spec-label">Fitur</span>
                <span class="spec-val">Brake Lock Ganda</span>
              </div>
            <div class="spec-row">
                <span class="spec-label">Skema Sewa</span>
                <span class="spec-val">Harian · Mingguan · Bulanan</span>
              </div>
            </div>
            <div class="spec-card__footer">
              <a href="product-detail.php?item=wheel" class="spec-card__detail-link">Lihat Detail Teknis</a>
              <a href="product-detail.php?item=wheel" class="sq-btn" aria-label="Lihat Detail Roda Caster">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"></path></svg>
              </a>
            </div>
          </div>
        </article>

        <!-- Final Cell: Open Whitespace Action Box -->
        <div class="catalog-action-cell">
          <div class="sub-caps" style="color: var(--c-muted);">KATALOG LENGKAP</div>
          <h4>Lihat Semua 7 Produk &amp; Komponen</h4>
          <a href="product.php#katalog" class="sq-btn" style="width: 44px; height: 44px;" aria-label="Lihat Semua Produk">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"></path></svg>
          </a>
        </div>

      </div>

    </div>
  </section>

  <!-- 4. ALUR SEWA & LAYANAN (ASYMMETRIC BENTO MOSAIC) -->
  <section class="bento-section">
    <div class="container">
      
      <div class="section-head-center">
        <h2 class="display-h2" style="color: var(--c-charcoal);">ALUR SEWA &amp; LAYANAN CEPAT</h2>
        <p>Proses pemesanan terukur dari konsultasi hingga penjemputan alat di lokasi proyek.</p>
      </div>

      <div class="bento-mosaic">
        
        <!-- Large Left 2x2 Photo Tile -->
        <div class="bento-tile-main">
          <div class="bento-tile-main-content">
            <div class="sub-caps" style="color: var(--c-yellow); margin-bottom: 0.35rem;">STANDAR INSPEKSI GUDANG</div>
            <h3>KEAMANAN TERUJI &amp; TERAWAT</h3>
            <p>Inspeksi fisik ketat sebelum material dikirim ke proyek guna memastikan zero failure di lapangan.</p>
          </div>
          <div class="bento-tile-main-footer">
            <a href="#tentang" class="sq-btn sq-btn--white" aria-label="Tentang Inspeksi">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M7 17L17 7M17 7H7M17 7V17"></path></svg>
            </a>
          </div>
        </div>

        <!-- Step 01: Yellow Highlight Tile -->
        <div class="bento-step bento-step--yellow">
          <div class="bento-step__num">01</div>
          <div>
            <h3 class="bento-step__title">KONSULTASI KEBUTUHAN &amp; SEWA</h3>
            <p class="bento-step__desc">Diskusikan kebutuhan volume proyek dan durasi sewa langsung dengan Admin 1.</p>
          </div>
          <div class="bento-step__action">
            <a href="https://wa.me/6281242207221" target="_blank" rel="noopener noreferrer" class="sq-btn sq-btn--white" aria-label="Konsultasi Admin 1">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"></path></svg>
            </a>
          </div>
        </div>

        <!-- Step 02: Charcoal Tile -->
        <div class="bento-step bento-step--charcoal">
          <div class="bento-step__num">02</div>
          <div>
            <h3 class="bento-step__title">PENGECEKAN STOK &amp; KONTRAK SEWA</h3>
            <p class="bento-step__desc">Verifikasi ketersediaan unit di yard dan penerbitan Surat Penawaran Harga (SPH) resmi.</p>
          </div>
          <div class="bento-step__action">
            <a href="#koleksi" class="sq-btn" aria-label="Cek Stok">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"></path></svg>
            </a>
          </div>
        </div>

        <!-- Step 03: Textured Charcoal Tile -->
        <div class="bento-step bento-step--texture">
          <div class="bento-step__num">03</div>
          <div>
            <h3 class="bento-step__title">PENGIRIMAN LANGSUNG KE PROYEK</h3>
            <p class="bento-step__desc">Armada mandiri mengantar tepat waktu ke lokasi proyek di seluruh wilayah Sultra.</p>
          </div>
          <div class="bento-step__action">
            <a href="https://wa.me/6282188253433" target="_blank" rel="noopener noreferrer" class="sq-btn" aria-label="Jadwal Armada Admin 2">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"></path></svg>
            </a>
          </div>
        </div>

        <!-- Step 04: Dark Charcoal Tile -->
        <div class="bento-step bento-step--charcoal">
          <div class="bento-step__num">04</div>
          <div>
            <h3 class="bento-step__title">PENDAMPINGAN &amp; JEMPUT BONGKAR</h3>
            <p class="bento-step__desc">Dukungan teknisi bongkar pasang profesional dan penjemputan unit selesai pakai.</p>
          </div>
          <div class="bento-step__action">
            <a href="https://wa.me/6282188253433" target="_blank" rel="noopener noreferrer" class="sq-btn" aria-label="Bongkar Pasang">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"></path></svg>
            </a>
          </div>
        </div>

      </div>

      <div class="bento-bottom-cta">
        <a href="https://wa.me/6281242207221?text=Halo%20Admin%20Regina%20Al%20Barakah,%20saya%20ingin%20memulai%20konsultasi%20sewa." target="_blank" rel="noopener noreferrer" class="btn btn--primary">
          Mulai Konsultasi Sewa
        </a>
      </div>

    </div>
  </section>

  <!-- 5. TRUST STATEMENT & METRICS SECTION -->
  <section class="trust-section" id="tentang">
    <div class="container">
      
      <div class="sub-caps" style="color: var(--c-yellow); margin-bottom: 0.5rem;">KOMITMEN PROFESIONAL</div>
      <h2 class="display-statement">DIBANGUN DI ATAS KEPERCAYAAN</h2>
      <p class="trust-subhead">Menyediakan perancah baja standar SNI yang terawat untuk menjaga kelancaran dan keselamatan proyek di Sulawesi Tenggara.</p>
      
      <a href="https://wa.me/6281242207221" target="_blank" rel="noopener noreferrer" class="btn btn--primary">
        Tentang Perusahaan
      </a>

      <!-- Wide 21:9 Realistic Yard & Scaffolding Photo -->
      <div class="trust-media-wrap">
        <img src="../assets/image/general/kantor.jpg" alt="Yard Scaffolding Regina Al Barakah Group">
      </div>

      <!-- 4-Column Sleek Metrics Strip -->
      <div class="metrics-strip" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem; border-bottom: medium; padding-bottom: 0px; margin-top: 1rem;"><div class="metric-card" style="background: linear-gradient(180deg, #FFFFFF 0%, #F9F9F8 100%); border: 1px solid rgba(27, 25, 30, 0.08); border-radius: 4px; padding: 2rem 1.5rem 1.75rem; display: flex; flex-direction: column; align-items: center; text-align: center; position: relative; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03); transition: transform 0.2s ease, box-shadow 0.2s ease;"><div style="position: absolute; top: 0; left: 50%; transform: translateX(-50%); width: 48px; height: 3px; background-color: var(--c-yellow); border-radius: 0 0 2px 2px;"></div><div style="width: 48px; height: 48px; border-radius: 50%; background: rgba(243, 194, 67, 0.12); display: flex; align-items: center; justify-content: center; margin-bottom: 1.25rem; border: 1px solid rgba(243, 194, 67, 0.3);"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#775a00" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path><circle cx="12" cy="11" r="2" fill="#F3C243"></circle></svg></div><div class="metric-value" style="font-family: var(--font-display); font-size: clamp(2.4rem, 2.7vw, 3.1rem); letter-spacing: 0.03em; line-height: 1; color: var(--c-charcoal); margin-bottom: 0.4rem;">5+ TAHUN</div><div class="metric-label" style="font-size: 0.8125rem; font-weight: 600; letter-spacing: 0.12em; color: var(--c-muted); text-transform: uppercase;">PENGALAMAN PROYEK</div><div style="font-size: 0.72rem; color: rgb(143, 143, 143); margin-top: 0.35rem; font-weight: 500;">Mitra Konstruksi Andal Sultra</div></div><div class="metric-card" style="background: linear-gradient(180deg, #FFFFFF 0%, #F9F9F8 100%); border: 1px solid rgba(27, 25, 30, 0.08); border-radius: 4px; padding: 2rem 1.5rem 1.75rem; display: flex; flex-direction: column; align-items: center; text-align: center; position: relative; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03); transition: transform 0.2s ease, box-shadow 0.2s ease;"><div style="position: absolute; top: 0; left: 50%; transform: translateX(-50%); width: 48px; height: 3px; background-color: var(--c-yellow); border-radius: 0 0 2px 2px;"></div><div style="width: 48px; height: 48px; border-radius: 50%; background: rgba(243, 194, 67, 0.12); display: flex; align-items: center; justify-content: center; margin-bottom: 1.25rem; border: 1px solid rgba(243, 194, 67, 0.3);"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#775a00" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"></path><path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"></path><path d="M9 7h6"></path><path d="M9 11h6"></path><path d="M9 15h6"></path><path d="M9 19h6"></path></svg></div><div class="metric-value" style="font-family: var(--font-display); font-size: clamp(2.4rem, 2.7vw, 3.1rem); letter-spacing: 0.03em; line-height: 1; color: var(--c-charcoal); margin-bottom: 0.4rem;">1.000+ SET</div><div class="metric-label" style="font-size: 0.8125rem; font-weight: 600; letter-spacing: 0.12em; color: var(--c-muted); text-transform: uppercase;">READY STOCK GUDANG</div><div style="font-size: 0.72rem; color: rgb(143, 143, 143); margin-top: 0.35rem; font-weight: 500;">Supply Cepat &amp; Masif</div></div><div class="metric-card" style="background: linear-gradient(180deg, #FFFFFF 0%, #F9F9F8 100%); border: 1px solid rgba(27, 25, 30, 0.08); border-radius: 4px; padding: 2rem 1.5rem 1.75rem; display: flex; flex-direction: column; align-items: center; text-align: center; position: relative; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03); transition: transform 0.2s ease, box-shadow 0.2s ease;"><div style="position: absolute; top: 0; left: 50%; transform: translateX(-50%); width: 48px; height: 3px; background-color: var(--c-yellow); border-radius: 0 0 2px 2px;"></div><div style="width: 48px; height: 48px; border-radius: 50%; background: rgba(243, 194, 67, 0.12); display: flex; align-items: center; justify-content: center; margin-bottom: 1.25rem; border: 1px solid rgba(243, 194, 67, 0.3);"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#775a00" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6"></path><path d="M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"></path><circle cx="12" cy="12" r="2" fill="#F3C243"></circle></svg></div><div class="metric-value" style="font-family: var(--font-display); font-size: clamp(2.4rem, 2.7vw, 3.1rem); letter-spacing: 0.03em; line-height: 1; color: var(--c-charcoal); margin-bottom: 0.4rem;">FLEKSIBEL</div><div class="metric-label" style="font-size: 0.8125rem; font-weight: 600; letter-spacing: 0.12em; color: var(--c-muted); text-transform: uppercase;">HARIAN · MINGGUAN · BULANAN</div><div style="font-size: 0.72rem; color: rgb(143, 143, 143); margin-top: 0.35rem; font-weight: 500;">Skema Termin Proyek Menyesuaikan</div></div><div class="metric-card" style="background: linear-gradient(180deg, #FFFFFF 0%, #F9F9F8 100%); border: 1px solid rgba(27, 25, 30, 0.08); border-radius: 4px; padding: 2rem 1.5rem 1.75rem; display: flex; flex-direction: column; align-items: center; text-align: center; position: relative; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03); transition: transform 0.2s ease, box-shadow 0.2s ease;"><div style="position: absolute; top: 0; left: 50%; transform: translateX(-50%); width: 48px; height: 3px; background-color: var(--c-yellow); border-radius: 0 0 2px 2px;"></div><div style="width: 48px; height: 48px; border-radius: 50%; background: rgba(243, 194, 67, 0.12); display: flex; align-items: center; justify-content: center; margin-bottom: 1.25rem; border: 1px solid rgba(243, 194, 67, 0.3);"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#775a00" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="m9 12 2 2 4-4"></path></svg></div><div class="metric-value" style="font-family: var(--font-display); font-size: clamp(2.4rem, 2.7vw, 3.1rem); letter-spacing: 0.03em; line-height: 1; color: var(--c-charcoal); margin-bottom: 0.4rem;">100% SNI</div><div class="metric-label" style="font-size: 0.8125rem; font-weight: 600; letter-spacing: 0.12em; color: var(--c-muted); text-transform: uppercase;">BAJA TERUJI STANDAR K3</div><div style="font-size: 0.72rem; color: rgb(143, 143, 143); margin-top: 0.35rem; font-weight: 500;">Inspeksi Beban &amp; Fisik Ketat</div></div></div>

    </div>
  </section>

  <!-- 6. FAQ INTERAKTIF SECTION -->
  <section class="faq-section" id="faq">
    <div class="container">
      <div class="faq-grid">
        
        <div class="faq-heading-block">
          <div class="sub-caps" style="color: var(--c-yellow); margin-bottom: 0.5rem;">INFORMASI SEWA</div>
          <h2 class="display-h2" style="color: var(--c-charcoal);">PERTANYAAN UMUM SEWA SCAFFOLDING</h2>
          <p>Jawaban transparan seputar sistem pembayaran, jangkauan armada, dan ketentuan sewa unit di Regina Al Barakah Group.</p>
        </div>

        <div class="faq-list">
          
          <!-- Accordion 1: Expanded -->
          <div class="faq-item">
            <div class="faq-header">
              <span class="faq-q">Bagaimana sistem pembayaran sewa scaffolding?</span>
              <span class="faq-sq-icon">−</span>
            </div>
            <div class="faq-ans">
              Sistem pembayaran sangat fleksibel sesuai skala kebutuhan proyek: tersedia skema harian, mingguan, bulanan, hingga kontrak termin proyek. Setiap transaksi dilengkapi Surat Penawaran Harga (SPH), invoice resmi, dan kwitansi sah bermeterai.
            </div>
          </div>

          <!-- Accordion 2: Collapsed -->
          <div class="faq-item">
            <div class="faq-header">
              <span class="faq-q">Apakah tersedia armada pengiriman ke luar kota?</span>
              <span class="faq-sq-icon">+</span>
            </div>
            <div class="faq-ans" style="display: none;">
              Ya, kami mengoperasikan armada mandiri untuk pengiriman langsung ke Kota Bau-Bau, Pasarwajo, Kab. Buton, Buton Selatan, Buton Tengah, Kab. Muna, hingga berbagai titik proyek strategis di Sulawesi Tenggara.
            </div>
          </div>

          <!-- Accordion 3: Collapsed -->
          <div class="faq-item">
            <div class="faq-header">
              <span class="faq-q">Apakah ada minimal jumlah set untuk menyewa?</span>
              <span class="faq-sq-icon">+</span>
            </div>
            <div class="faq-ans" style="display: none;">
              Tidak ada batas minimal set. Kami melayani kebutuhan proyek ruko perorangan skala kecil mulai 1–2 set hingga proyek konstruksi komersial dan infrastruktur bernilai ribuan set.
            </div>
          </div>

        </div>

      </div>
    </div>
  </section>

  <!-- 7. CLOSING CTA BAND -->
  <section class="cta-band" style="padding-block: 6rem 6.5rem;">
    <div class="container">
      <div class="sub-caps" style="color: var(--c-yellow); margin-bottom: 0.5rem;">KONSULTASI GRATIS</div>
      <h2 class="display-h2" style="color: var(--c-charcoal);">SIAP SEWA SCAFFOLDING UNTUK PROYEK ANDA?</h2>
      <p>Ceritakan kebutuhan proyek Anda, tim admin kami siap menyiapkan estimasi kebutuhan komponen dan SPH resmi dalam hitungan menit.</p>
      
      <div class="cta-band-btns">
        <a href="https://wa.me/6281242207221?text=Halo%20Admin%20Regina%20Al%20Barakah,%20saya%20ingin%20konsultasi%20sewa%20scaffolding." target="_blank" rel="noopener noreferrer" class="btn btn--primary">
          Konsultasi Sewa
        </a>
        <a href="#koleksi" class="btn btn--light">
          Lihat Katalog
        </a>
      </div>
    </div>

    <!-- MODAL DETAIL GAMBAR PRODUK -->
  <div class="product-modal" id="productModal" data-product-modal role="dialog" aria-modal="true" aria-labelledby="productModalTitle" hidden>
    <div class="product-modal__backdrop" data-modal-close></div>
    <div class="product-modal__dialog">
      <button type="button" class="product-modal__close" data-modal-close aria-label="Tutup Detail Produk">×</button>

      <div class="product-modal__stage" data-modal-stage>
        <img src="" alt="" class="product-modal__img" data-modal-img>
        <button type="button" class="product-modal__zoom-btn" data-modal-zoom aria-pressed="false">
          Perbesar Gambar
        </button>
      </div>

      <div class="product-modal__info">
        <span class="stock-chip product-modal__chip"><span class="status-dot"></span> Ready Stock</span>
        <h2 class="product-modal__title" id="productModalTitle" data-modal-title></h2>
        <div class="product-modal__specs" data-modal-specs></div>
        <div class="product-modal__schema">Skema Sewa: <span>Harian · Mingguan · Bulanan</span></div>
        <div class="product-modal__actions">
          <a href="#" target="_blank" rel="noopener noreferrer" class="btn btn--primary product-modal__wa" data-modal-wa>
            Pesan via WhatsApp
          </a>
        </div>
      </div>
    </div>
  </div>
  
    <!-- Scaffolding Frame Cutouts overlapping bottom border -->
    
  </section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>