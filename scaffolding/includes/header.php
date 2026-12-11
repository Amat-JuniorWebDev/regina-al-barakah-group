<?php
header_remove('X-Powered-By');

$pageTitle   = $pageTitle ?? 'Regina Al Barakah Group - Sewa & Jual Scaffolding Standar Industri';
$pageCss     = $pageCss ?? '';
$extraHead   = $extraHead ?? '';
$bodyClass   = $bodyClass ?? '';
$useTailwind = $useTailwind ?? false;
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');

// Deteksi otomatis base URL dari lokasi folder proyek (aman untuk XAMPP subfolder, /pages, maupun Vercel)
$docRoot     = str_replace('\\', '/', rtrim(realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '', '/'));
$projectRoot = str_replace('\\', '/', rtrim(realpath(__DIR__ . '/..') ?: '', '/'));

if ($docRoot !== '' && $projectRoot !== '' && ($projectRoot === $docRoot || strpos($projectRoot, $docRoot . '/') === 0)) {
    $relPath = substr($projectRoot, strlen($docRoot));
    $baseUrl = rtrim(implode('/', array_map('rawurlencode', explode('/', $relPath))), '/');
} else {
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $baseUrl   = rtrim(preg_replace('#/pages$#i', '', $scriptDir), '/');
}

// Versi cache-busting otomatis (localhost pakai filemtime, Vercel pakai commit SHA)
$gitSha        = getenv('VERCEL_GIT_COMMIT_SHA');
$deployVer     = $gitSha ? substr($gitSha, 0, 8) : (string) time();
$globalCssFile = __DIR__ . '/../assets/css/global.css';
$globalCssVer  = file_exists($globalCssFile) ? filemtime($globalCssFile) : $deployVer;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Barlow:ital,wght@0,400;0,500;0,600;0,700;1,400&amp;family=Bebas+Neue&amp;display=swap" rel="stylesheet">
    <?php if ($useTailwind): ?>
        <?php
        $twConfigFile = __DIR__ . '/../assets/js/tailwind-config.js';
        $twConfigVer  = file_exists($twConfigFile) ? filemtime($twConfigFile) : $deployVer;
        ?>
        <meta content="web_standard" name="shell-type">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
        <script src="https://cdn.tailwindcss.com"></script>
        <script src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/js/tailwind-config.js?v=<?= $twConfigVer ?>"></script>
    <?php endif; ?>
    <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/css/global.css?v=<?= $globalCssVer ?>">
    <?php if ($pageCss !== ''): ?>
        <?php
        $cleanPageCss = strtok($pageCss, '?');
        $pageCssFile  = __DIR__ . '/../assets/css/' . $cleanPageCss;
        $pageCssVer   = file_exists($pageCssFile) ? filemtime($pageCssFile) : $deployVer;
        ?>
        <link rel="stylesheet" href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/css/<?= htmlspecialchars($cleanPageCss, ENT_QUOTES, 'UTF-8') ?>?v=<?= $pageCssVer ?>">
    <?php endif; ?>
    <?= $extraHead ?>
</head>
<body<?= $bodyClass !== '' ? ' class="' . htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8') . '"' : '' ?>>

  <!-- 1. FLOATING 3-BLOCK NAVBAR -->
  <header class="site-nav-wrapper">
    <div class="nav-container">
      
      <!-- Block 1: Standalone Left Logo -->
      <a href="index.php" class="nav-brand">
        <svg viewBox="0 0 48 48" width="34" height="34" aria-hidden="true">
          <path d="M12 5h24l10 19-10 19H12L2 24 12 5Z" fill="#F3C243"></path>
          <path d="M17 14v20M31 14v20M17 14h14M17 34h14M17 14l14 20M31 14L17 34" stroke="#0A0A0A" stroke-width="2.5" stroke-linecap="square" fill="none"></path>
        </svg>
        <div>
          <div class="nav-brand__title">REGINA AL BARAKAH</div>
          <div class="nav-brand__sub">Scaffolding &amp; Konstruksi</div>
        </div>
      </a>

<!-- Block 2: Dark Translucent Center Pill -->
<nav class="nav-center-pill" aria-label="Navigasi Utama" style="display: inline-flex; align-items: center; padding: 0.25rem 0.4rem;">
  <ul class="nav-links" style="display: flex; align-items: center; list-style: none; gap: 0.25rem; margin: 0; padding: 0;">
    <li><a href="index.php"<?= $currentPage === 'index.php' ? ' class="active" aria-current="page"' : '' ?> style="display: inline-flex; align-items: center; justify-content: center; line-height: 1; padding: 0.6rem 1.15rem; height: 100%; position: relative;"><span style="display: inline-block; transform: translateY(-0.5px);">Beranda</span></a></li>
    <li><a href="product.php"<?= in_array($currentPage, ['product.php', 'product-detail.php'], true) ? ' class="active" aria-current="page"' : '' ?> style="display: inline-flex; align-items: center; justify-content: center; line-height: 1; padding: 0.6rem 1.15rem; height: 100%; position: relative;"><span style="display: inline-block; transform: translateY(-0.5px);">Produk &amp; Komponen</span></a></li>
    <li><a href="about.php"<?= $currentPage === 'about.php' ? ' class="active" aria-current="page"' : '' ?> style="display: inline-flex; align-items: center; justify-content: center; line-height: 1; padding: 0.6rem 1.15rem; height: 100%; position: relative;"><span style="display: inline-block; transform: translateY(-0.5px);">Tentang Kami</span></a></li>
    <li><a href="contact.php"<?= $currentPage === 'contact.php' ? ' class="active" aria-current="page"' : '' ?> style="display: inline-flex; align-items: center; justify-content: center; line-height: 1; padding: 0.6rem 1.15rem; height: 100%; position: relative;"><span style="display: inline-block; transform: translateY(-0.5px);">Kontak</span></a></li>
  </ul>
</nav>

      <!-- Block 3: 2 Standalone Pill Buttons + Tombol Menu Mobile -->
      <div class="nav-actions" style="display: flex; align-items: center; gap: 0.65rem;">
        <a href="tel:+6281242207221" class="btn btn--dark" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; line-height: 1; vertical-align: middle; padding: 0 1.25rem; height: 2.5rem; box-sizing: border-box;"><svg class="icon-inline" viewBox="0 0 24 24" style="display: block; flex-shrink: 0; margin: 0; width: 16px; height: 16px;"><path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"></path></svg><span style="display: inline-flex; align-items: center; line-height: 1; margin: 0; padding: 0; transform: translateY(-0.5px);">Hubungi</span></a>
        <a href="https://wa.me/6281242207221?text=Halo%20Admin%20Regina%20Al%20Barakah,%20saya%20ingin%20konsultasi%20sewa%20scaffolding." target="_blank" rel="noopener noreferrer" class="btn btn--primary nav-sewa-btn" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; line-height: 1; vertical-align: middle; padding: 0 1.25rem; height: 2.5rem; box-sizing: border-box;"><svg class="icon-inline" viewBox="0 0 24 24" style="display: block; flex-shrink: 0; margin: 0; width: 16px; height: 16px;"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0012.04 2zm0 18.15c-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 01-1.26-4.38c0-4.54 3.7-8.24 8.25-8.24 2.2 0 4.27.86 5.82 2.42a8.18 8.18 0 012.41 5.83c0 4.54-3.7 8.23-8.23 8.23zm4.52-6.16c-.25-.12-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.12-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.24-1.47-1.38-1.72-.15-.25-.02-.38.11-.51.11-.11.25-.29.37-.43.12-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.76-1.84-.2-.48-.4-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.12.17 1.77 2.7 4.29 3.79.6.26 1.07.41 1.43.53.6.19 1.15.16 1.58.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.07.15-1.18-.07-.11-.23-.18-.47-.3z"></path></svg><span class="nav-sewa-label" style="display: inline-flex; align-items: center; line-height: 1; margin: 0; padding: 0; transform: translateY(-0.5px);">Sewa Sekarang</span></a>
        <button type="button" class="nav-hamburger" data-nav-toggle aria-label="Buka Menu" aria-expanded="false" aria-controls="mobileDrawer">
          <span></span>
          <span></span>
          <span></span>
        </button>
      </div>

    </div>
  </header>

  <!-- MOBILE NAVIGATION DRAWER -->
  <div class="mobile-drawer-overlay" data-nav-overlay hidden></div>
  <aside class="mobile-drawer" id="mobileDrawer" data-nav-drawer aria-label="Menu Mobile" hidden>
    <div class="mobile-drawer__head">
      <div class="footer-brand-wrap" style="margin-bottom: 0;">
        <svg viewBox="0 0 48 48" width="28" height="28" aria-hidden="true">
          <path d="M12 5h24l10 19-10 19H12L2 24 12 5Z" fill="#F3C243"></path>
          <path d="M17 14v20M31 14v20M17 14h14M17 34h14M17 14l14 20M31 14L17 34" stroke="#0A0A0A" stroke-width="2.5" stroke-linecap="square" fill="none"></path>
        </svg>
        <span class="footer-brand-name" style="color: #FFFFFF;">REGINA AL BARAKAH</span>
      </div>
      <button type="button" class="mobile-drawer__close" data-nav-close aria-label="Tutup Menu">×</button>
    </div>

<nav class="mobile-drawer__nav" aria-label="Navigasi Mobile">
  <a href="index.php"<?= $currentPage === 'index.php' ? ' class="active" aria-current="page"' : '' ?>>Beranda</a>
  <a href="product.php"<?= in_array($currentPage, ['product.php', 'product-detail.php'], true) ? ' class="active" aria-current="page"' : '' ?>>Produk &amp; Komponen</a>
  <a href="about.php"<?= $currentPage === 'about.php' ? ' class="active" aria-current="page"' : '' ?>>Tentang Kami</a>
  <a href="contact.php"<?= $currentPage === 'contact.php' ? ' class="active" aria-current="page"' : '' ?>>Kontak</a>
</nav>

    <div class="mobile-drawer__foot">
      <a href="https://wa.me/6281242207221?text=Halo%20Admin%20Regina%20Al%20Barakah,%20saya%20ingin%20konsultasi%20sewa%20scaffolding." target="_blank" rel="noopener noreferrer" class="btn btn--primary" style="width: 100%;">
        Konsultasi Sewa via WA
      </a>
      <a href="tel:+6281242207221" class="btn btn--dark" style="width: 100%; border: 1px solid rgba(255,255,255,0.12);">
        +62 812-4220-7221
      </a>
      <p class="mobile-drawer__hours">Senin – Sabtu: 08:00 – 17:00 WITA</p>
    </div>
  </aside>