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

$includesDir  = realpath(__DIR__ . '/../includes');
$productsFile = ($includesDir !== false) ? realpath($includesDir . DIRECTORY_SEPARATOR . 'products-data.php') : false;
$headerFile   = ($includesDir !== false) ? realpath($includesDir . DIRECTORY_SEPARATOR . 'header.php') : false;

if (
    $productsFile === false
    || strpos($productsFile, $includesDir . DIRECTORY_SEPARATOR) !== 0
    || !is_file($productsFile)
    || !is_readable($productsFile)
    || $headerFile === false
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

$products = require $productsFile;
if (!is_array($products) || empty($products)) {
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/plain; charset=UTF-8');
        header('X-Content-Type-Options: nosniff');
    }
    exit('500 Internal Server Error');
}

$defaultKey = array_key_exists('mf170', $products) ? 'mf170' : (string) array_key_first($products);
$itemKey    = $defaultKey;

if (isset($_GET['item']) && is_string($_GET['item'])) {
    $candidateKey = trim($_GET['item']);
    if (
        $candidateKey !== ''
        && strpos($candidateKey, "\0") === false
        && preg_match('/^[a-z0-9_-]{1,32}$/', $candidateKey) === 1
        && array_key_exists($candidateKey, $products)
        && is_array($products[$candidateKey])
    ) {
        $itemKey = $candidateKey;
    }
}

$product     = $products[$itemKey];
$productName = isset($product['name']) && is_string($product['name']) ? $product['name'] : 'Detail Produk';
$pageTitle   = $productName . ' — Regina Al Barakah Group';
$pageCss     = 'product.css';
$pageJs      = '';
$useTailwind = true;
$bodyClass   = 'bg-surface font-body-base text-body-base text-on-surface antialiased selection:bg-primary-container selection:text-on-primary-fixed';

require_once $headerFile;

$waText = isset($product['wa_text']) && is_string($product['wa_text']) ? $product['wa_text'] : '';
$waUrl  = 'https://wa.me/6281242207221?text=' . rawurlencode($waText);

// Ambil 3 produk lain untuk bagian rekomendasi komponen terkait
$relatedProducts = [];
foreach ($products as $key => $item) {
    if ($key === $itemKey || !is_array($item)) {
        continue;
    }
    $relatedProducts[$key] = $item;
    if (count($relatedProducts) === 3) {
        break;
    }
}
?>

<main class="w-full pt-16 bg-surface min-h-screen">
    <div class="flex flex-col w-full">

        <!-- 1. COMPACT INDUSTRIAL BREADCRUMB & HEADER BAND -->
        <section class="relative w-full bg-[#E5EDF4] text-charcoal -mt-16 pt-28 lg:pt-32 pb-10 overflow-hidden border-b border-charcoal/10">
            <div class="absolute inset-0 z-0 opacity-20">
                <img alt="Gudang Scaffolding Regina Al Barakah" class="w-full h-full object-cover object-center" src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/image/general/hero-section.jpg">
            </div>
            <div class="absolute inset-0 z-[1] bg-gradient-to-b from-[#F5F8FC]/95 via-[#F5F8FC]/85 to-surface"></div>
            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <nav aria-label="Breadcrumb" class="inline-flex flex-wrap items-center gap-2 text-body-xs font-medium text-text-muted">
                        <a class="hover:text-charcoal transition-colors" href="index.php">Beranda</a>
                        <span>/</span>
                        <a class="hover:text-charcoal transition-colors" href="product.php">Produk &amp; Komponen</a>
                        <span>/</span>
                        <span class="text-charcoal font-semibold"><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></span>
                    </nav>
                    <a class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-surface-container-lowest hover:bg-charcoal hover:text-surface-container-lowest text-charcoal font-label-btn text-body-xs border border-charcoal/10 shadow-sm transition-all" href="product.php#katalog">
                        <span class="material-symbols-outlined text-base">arrow_back</span>
                        <span>Kembali ke Katalog</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- 2. MAIN PRODUCT DETAIL SHEET -->
        <section class="w-full bg-surface py-10 lg:py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-surface-container-lowest rounded-sm shadow-xl overflow-hidden border border-charcoal/5">

                    <!-- Industrial Window Top Bar -->
                    <div class="bg-charcoal px-6 py-3.5 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="w-3 h-3 rounded-full bg-status-error"></span>
                            <span class="w-3 h-3 rounded-full bg-primary-container"></span>
                            <span class="w-3 h-3 rounded-full bg-status-ok"></span>
                            <span class="font-label-btn text-body-xs text-surface-container-highest tracking-widest uppercase ml-1">
                                LEMBAR SPESIFIKASI: <?= htmlspecialchars($product['sku'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </div>
                        <span class="text-primary-container font-mono text-body-xs font-semibold tracking-wider">
                            STANDAR K3 / SNI · BAU-BAU
                        </span>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-0">

                        <!-- Kolom Kiri: Visual Studio Produk -->
                        <div class="lg:col-span-5 bg-panel p-6 sm:p-8 flex flex-col justify-between gap-6 border-b lg:border-b-0 lg:border-r border-charcoal/5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-charcoal text-surface-container-lowest text-body-xs font-label-btn rounded-full shadow-sm">
                                    <span class="w-2 h-2 rounded-full bg-status-ok"></span>
                                    <span>READY STOCK GUDANG</span>
                                </span>
                                <span class="font-mono text-body-xs text-text-muted font-semibold">
                                    ID: <?= htmlspecialchars($product['id_code'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </div>

                            <div class="w-full aspect-[4/3] bg-surface-container-lowest/70 rounded-sm p-6 flex items-center justify-center">
                                <img alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>" class="w-full h-full object-contain" src="<?= htmlspecialchars($baseUrl . $product['image'], ENT_QUOTES, 'UTF-8') ?>">
                            </div>

                            <div class="space-y-3">
                                <div class="w-full bg-surface-container-lowest p-3.5 rounded-sm text-center shadow-sm">
                                    <span class="block font-body-xs text-[0.7rem] uppercase tracking-widest text-text-muted mb-0.5">DIMENSI / UKURAN UNIT</span>
                                    <p class="font-mono text-body-xs text-charcoal font-semibold">
                                        <?= htmlspecialchars($product['dimension'], ENT_QUOTES, 'UTF-8') ?>
                                    </p>
                                </div>
                                <div class="grid grid-cols-2 gap-2.5 text-center">
                                    <div class="bg-surface-container-lowest/80 px-3 py-2.5 rounded-sm">
                                        <span class="block font-label-btn text-body-xs text-charcoal">100% SNI</span>
                                        <span class="block font-body-xs text-[0.72rem] text-text-muted">Baja Galvanis</span>
                                    </div>
                                    <div class="bg-surface-container-lowest/80 px-3 py-2.5 rounded-sm">
                                        <span class="block font-label-btn text-body-xs text-charcoal">1–2 JAM KIRIM</span>
                                        <span class="block font-body-xs text-[0.72rem] text-text-muted">Area Bau-Bau</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Data Spesifikasi & Aksi -->
                        <div class="lg:col-span-7 p-6 sm:p-8 lg:p-10 flex flex-col justify-between gap-8">
                            <div class="space-y-6">
                                <div class="space-y-2">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="font-label-eyebrow text-body-xs uppercase tracking-widest text-primary font-bold">
                                            <?= htmlspecialchars($product['category_label'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                        <span class="inline-flex items-center gap-1.5 text-body-xs font-semibold text-status-ok bg-surface-container-low px-3 py-1 rounded-sm">
                                            <span class="material-symbols-outlined text-sm">verified</span>
                                            <span>Lolos Uji Kelayakan Fisik</span>
                                        </span>
                                    </div>
                                    <h1 class="font-headline-lg text-charcoal uppercase tracking-wide leading-none" style="font-size: clamp(2.25rem, 4vw, 3.25rem);">
                                        <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>
                                    </h1>
                                    <p class="font-body-base text-body-base text-text-muted leading-relaxed">
                                        <?= htmlspecialchars($product['subtitle'], ENT_QUOTES, 'UTF-8') ?>
                                    </p>
                                </div>

                                <!-- Info Skema Sewa -->
                                <div class="flex flex-wrap items-center justify-between gap-3 p-4 rounded-sm bg-charcoal text-surface-container-lowest border-l-4 border-primary-container">
                                    <div>
                                        <span class="block font-body-xs text-[0.7rem] uppercase tracking-widest text-primary-container font-bold">SKEMA SEWA FLEKSIBEL</span>
                                        <span class="font-label-btn text-body-sm text-surface-container-lowest">
                                            <?= htmlspecialchars($product['rent_scheme'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </div>
                                    <span class="font-body-xs text-[0.72rem] uppercase tracking-wider px-2.5 py-1 rounded bg-white/10 text-surface-container-high">
                                        Tanpa Minimum Sewa
                                    </span>
                                </div>

                                <!-- Tabel Spesifikasi Teknis -->
                                <div class="space-y-2">
                                    <h2 class="font-headline-sm text-headline-sm text-charcoal uppercase tracking-wide">
                                        SPESIFIKASI TEKNIS UNIT
                                    </h2>
                                    <div class="space-y-1.5 text-body-sm font-body-sm">
                                        <?php foreach ($product['specs'] as $idx => $spec): ?>
                                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 p-3 rounded-sm <?= $idx % 2 === 0 ? 'bg-surface-container-low' : 'bg-surface-container-lowest border border-surface-container' ?>">
                                                <span class="text-text-muted"><?= htmlspecialchars($spec['label'], ENT_QUOTES, 'UTF-8') ?></span>
                                                <span class="font-semibold text-charcoal sm:text-right"><?= htmlspecialchars($spec['value'], ENT_QUOTES, 'UTF-8') ?></span>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                                <!-- Deskripsi Teknis -->
                                <p class="font-body-sm text-body-sm text-text-muted leading-relaxed">
                                    <?= htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8') ?>
                                </p>

                                <!-- Rekomendasi K3 -->
                                <div class="space-y-2">
                                    <span class="block font-body-xs text-body-xs font-bold uppercase tracking-widest text-charcoal">
                                        STANDAR KESELAMATAN K3 LAPANGAN
                                    </span>
                                    <div class="flex flex-wrap gap-2">
                                        <?php foreach ($product['k3_notes'] as $note): ?>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-surface-container-low text-charcoal text-body-xs font-semibold rounded-sm">
                                                <span class="text-status-ok font-bold">✓</span>
                                                <span><?= htmlspecialchars($note, ENT_QUOTES, 'UTF-8') ?></span>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol Aksi Utama -->
                            <div class="space-y-3 pt-4 border-t border-surface-container">
                                <div class="flex flex-col sm:flex-row gap-3">
                                    <a class="flex-1 inline-flex items-center justify-center gap-2.5 h-12 px-6 rounded-full bg-primary-container hover:bg-yellow-hover text-on-primary-fixed font-label-btn text-label-btn shadow-[0_10px_25px_rgba(243,194,67,0.3)] transition-all" href="<?= htmlspecialchars($waUrl, ENT_QUOTES, 'UTF-8') ?>" rel="noopener noreferrer" target="_blank">
                                        <span class="material-symbols-outlined text-xl">chat</span>
                                        <span>Pesan &amp; Konsultasi via WhatsApp</span>
                                    </a>
                                    <a class="inline-flex items-center justify-center gap-2 h-12 px-6 rounded-full bg-charcoal hover:bg-black text-surface-container-lowest font-label-btn text-label-btn transition-all" href="tel:+6281242207221">
                                        <span class="material-symbols-outlined text-lg">call</span>
                                        <span>Hubungi Langsung</span>
                                    </a>
                                </div>
                                <p class="text-center sm:text-left font-body-xs text-body-xs text-text-muted">
                                    Respon cepat estimasi jumlah set, jadwal armada, dan penerbitan SPH resmi (&lt; 15 menit pada jam kerja).
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <!-- 3. APLIKASI PROYEK & JAMINAN LOGISTIK -->
        <section class="w-full bg-surface-container-low py-14 lg:py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                    <!-- Kartu Kiri: Aplikasi Lapangan -->
                    <div class="lg:col-span-7 bg-surface-container-lowest p-8 rounded-sm shadow-sm space-y-5">
                        <div>
                            <span class="font-label-eyebrow text-body-xs uppercase tracking-widest text-primary font-bold">APLIKASI LAPANGAN</span>
                            <h2 class="font-headline-md text-headline-md text-charcoal uppercase tracking-wide mt-1">
                                REKOMENDASI PENGGUNAAN PROYEK
                            </h2>
                        </div>
                        <ul class="space-y-3.5">
                            <?php foreach ($product['applications'] as $app): ?>
                                <li class="flex items-start gap-3">
                                    <span class="material-symbols-outlined text-status-ok text-xl shrink-0 mt-0.5">check_circle</span>
                                    <span class="font-body-base text-body-base text-charcoal/90 leading-relaxed">
                                        <?= htmlspecialchars($app, ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- Kartu Kanan: Standar Layanan Regina Al Barakah -->
                    <div class="lg:col-span-5 bg-charcoal text-surface-container-lowest p-8 rounded-sm border-l-4 border-primary-container shadow-xl flex flex-col justify-between gap-6">
                        <div class="space-y-4">
                            <span class="font-body-xs text-[0.7rem] font-bold uppercase tracking-widest text-primary-container">JAMINAN LAYANAN KAMI</span>
                            <h2 class="font-headline-md text-headline-md text-surface-container-lowest uppercase tracking-wide leading-tight">
                                SIAP KIRIM CEPAT BUTON RAYA &amp; SULTRA
                            </h2>
                            <div class="space-y-3 font-body-sm text-body-sm text-surface-container-high">
                                <div class="flex items-start gap-2.5">
                                    <span class="w-2 h-2 rounded-full bg-status-ok mt-2 shrink-0"></span>
                                    <span>Setiap unit melewati inspeksi fisik &amp; kancing sebelum naik armada.</span>
                                </div>
                                <div class="flex items-start gap-2.5">
                                    <span class="w-2 h-2 rounded-full bg-primary-container mt-2 shrink-0"></span>
                                    <span>Armada logistik mandiri untuk pengantaran cepat ke Bau-Bau, Buton, dan Muna.</span>
                                </div>
                                <div class="flex items-start gap-2.5">
                                    <span class="w-2 h-2 rounded-full bg-primary-container mt-2 shrink-0"></span>
                                    <span>Gratis bantu hitung kubikasi set &amp; penyusunan SPH resmi perusahaan.</span>
                                </div>
                            </div>
                        </div>
                        <a class="w-full inline-flex items-center justify-between h-12 px-6 rounded-full bg-primary-container hover:bg-yellow-hover text-on-primary-fixed font-label-btn text-label-btn transition-all" href="https://wa.me/6281242207221?text=Halo%20Admin%20Regina%20Al%20Barakah,%20saya%20butuh%20estimasi%20hitung%20set%20scaffolding%20dan%20SPH%20resmi" rel="noopener noreferrer" target="_blank">
                            <span>MINTA HITUNG SET &amp; SPH</span>
                            <span class="material-symbols-outlined text-lg">arrow_forward</span>
                        </a>
                    </div>

                </div>
            </div>
        </section>

        <!-- 4. KOMPONEN TERKAIT LAINNYA -->
        <section class="w-full bg-surface-container-lowest py-16 lg:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-wrap items-end justify-between gap-4 mb-10">
                    <div>
                        <span class="font-label-eyebrow text-body-xs font-semibold uppercase tracking-widest text-primary">LENGKAPI KEBUTUHAN PERANCAH</span>
                        <h2 class="font-headline-md text-headline-md text-charcoal uppercase tracking-wide mt-1">
                            KOMPONEN SCAFFOLDING LAINNYA
                        </h2>
                    </div>
                    <a class="inline-flex items-center gap-2 font-label-btn text-label-btn text-charcoal hover:text-primary transition-colors" href="product.php#katalog">
                        <span>Lihat Semua 7 Komponen</span>
                        <span class="material-symbols-outlined text-lg">arrow_forward</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <?php foreach ($relatedProducts as $relKey => $relItem): ?>
                        <a class="catalog-card group bg-surface-container-lowest rounded-sm shadow-md hover:shadow-xl transition-all duration-200 flex flex-col justify-between overflow-hidden border border-charcoal/5" href="product-detail.php?item=<?= urlencode($relKey) ?>">
                            <div>
                                <div class="relative w-full aspect-[4/3] bg-panel flex items-center justify-center overflow-hidden">
                                    <img alt="<?= htmlspecialchars($relItem['name'], ENT_QUOTES, 'UTF-8') ?>" class="w-full h-full object-contain p-5 group-hover:scale-105 transition-transform duration-300" src="<?= htmlspecialchars($baseUrl . $relItem['image'], ENT_QUOTES, 'UTF-8') ?>">
                                    <div class="absolute top-3 left-3 px-3 py-1 bg-charcoal text-surface-container-lowest text-body-xs font-label-btn rounded-full flex items-center gap-1.5 shadow">
                                        <span class="w-2 h-2 rounded-full bg-status-ok"></span>
                                        <span>READY STOCK</span>
                                    </div>
                                </div>
                                <div class="p-6 space-y-2">
                                    <span class="font-body-xs text-body-xs uppercase tracking-widest text-text-muted">
                                        <?= htmlspecialchars($relItem['category_label'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                    <h3 class="font-headline-sm text-headline-sm text-charcoal tracking-wide uppercase">
                                        <?= htmlspecialchars($relItem['name'], ENT_QUOTES, 'UTF-8') ?>
                                    </h3>
                                    <p class="font-body-xs text-body-xs text-text-muted leading-relaxed">
                                        <?= htmlspecialchars($relItem['dimension'], ENT_QUOTES, 'UTF-8') ?>
                                    </p>
                                </div>
                            </div>
                            <div class="px-6 pb-6 pt-1 flex items-center justify-between">
                                <span class="font-label-btn text-label-btn text-charcoal group-hover:text-primary transition-colors">
                                    Lihat Detail Teknis
                                </span>
                                <span class="w-9 h-9 rounded-sm bg-primary-container group-hover:bg-yellow-hover text-on-primary-fixed flex items-center justify-center transition-all">
                                    <span class="material-symbols-outlined text-lg">arrow_forward</span>
                                </span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>