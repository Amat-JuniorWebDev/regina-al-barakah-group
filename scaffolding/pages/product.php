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

$pageTitle   = 'Regina Al Barakah Group - Rental Scaffolding Industri Bau-Bau';
$pageCss     = 'product.css';
$pageJs      = 'product.js';
$useTailwind = true;
$bodyClass   = 'bg-surface font-body-base text-body-base text-on-surface antialiased selection:bg-primary-container selection:text-on-primary-fixed';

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

<main class="w-full pt-16 bg-surface min-h-screen">
    <div class="flex flex-col w-full">

    <!-- COMPACT INDUSTRIAL HERO -->
        <section class="relative w-full bg-[#E5EDF4] text-charcoal -mt-16 pt-7 sm:pt-10 lg:pt-32 pb-10 lg:pb-14 overflow-hidden flex flex-col justify-between border-b border-charcoal/10">
            <div class="absolute inset-0 z-0 opacity-40">
                <img alt="Yard Scaffolding Regina Al Barakah" class="w-full h-full object-cover object-bottom filter saturate-110" src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/image/general/hero-section.jpg">
            </div>
            <div class="absolute inset-0 z-[1] bg-gradient-to-b from-[#F5F8FC]/95 via-[#F5F8FC]/65 to-charcoal/90"></div>
            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full pt-0 lg:pt-6 pb-0 lg:pb-2 flex flex-col gap-6 lg:gap-8">
                <!-- Header Teks -->
                <div class="max-w-3xl flex flex-col items-start gap-3.5">
                    <div class="inline-flex items-center gap-2 bg-[#17151A] text-surface-container-lowest px-3.5 py-1.5 rounded-md border border-white/10 shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-status-ok"></span>
                        <span class="font-body-xs text-[0.68rem] font-bold uppercase tracking-[0.14em] text-primary-container">STOK READY GUDANG BAU-BAU</span>
                    </div>
                    <h1 class="font-headline-lg text-headline-lg text-charcoal tracking-wide uppercase leading-[0.98]" style="font-size: clamp(2.5rem, 5.2vw, 4.35rem);">KATALOG PRODUK &amp; STANDAR INDUSTRI</h1>
                    <p class="font-body-base text-[0.94rem] sm:text-body-base text-charcoal/85 leading-relaxed max-w-2xl font-medium">7 komponen utama perancah pipa baja galvanis standar SNI, siap kirim cepat untuk proyek di Kota Bau-Bau, Kab. Buton, Muna, dan seluruh Sulawesi Tenggara.</p>
                </div>

                <!-- Action Bar & 3-Card Bento Wrapper (Sejajar Penuh Desktop & Mobile) -->
                <div class="flex flex-col gap-3.5">
                    <!-- Baris Tombol Utama + Quick-Jump Dock -->
                    <div class="flex flex-col lg:flex-row lg:items-stretch lg:justify-between gap-2.5 lg:gap-3.5">
                        <!-- Tombol Split-Cap (Seragam dengan Beranda) -->
                        <a class="group inline-flex items-center justify-between gap-4 w-full lg:w-auto h-[46px] lg:h-[44px] pl-5 pr-1.5 bg-primary-container hover:bg-yellow-hover text-[#17151A] rounded-[7px] border border-[#17151A]/15 shadow-[0_10px_24px_rgba(23,21,26,0.16)] transition-all hover:-translate-y-0.5 shrink-0" href="#katalog">
                            <span class="font-body-xs text-[0.8125rem] font-bold uppercase tracking-[0.06em] leading-none">Lihat Katalog</span>
                            <span class="w-[34px] h-[34px] rounded-[5px] bg-[#17151A] text-primary-container inline-flex items-center justify-center shrink-0">
                                <svg class="transition-transform duration-200 group-hover:translate-y-0.5" fill="none" height="14" stroke="currentColor" stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" viewBox="0 0 24 24" width="14" aria-hidden="true">
                                    <path d="M12 5v14M6 13l6 6 6-6"></path>
                                </svg>
                            </span>
                        </a>

                        <!-- Dock 4 Pintasan Komponen (Grid 2x2 di Mobile, 1 Baris Rapi di Desktop) -->
                        <nav aria-label="Pintasan Komponen Utama" class="grid grid-cols-2 lg:flex lg:items-center gap-px bg-[#17151A]/12 border border-[#17151A]/12 rounded-[7px] overflow-hidden shadow-[0_10px_24px_rgba(10,10,10,0.08)]">
                            <a class="group bg-white/95 hover:bg-[#17151A] text-[#17151A] hover:text-white px-3.5 lg:px-4 h-[42px] lg:h-[44px] inline-flex items-center justify-between lg:justify-center gap-2 transition-colors" href="product-detail.php?item=mf170">
                                <span class="font-body-xs text-[0.78rem] font-semibold whitespace-nowrap">Main Frame</span>
                                <span class="font-mono text-[0.65rem] font-semibold text-[#8C8A94] group-hover:text-primary-container">01</span>
                            </a>
                            <a class="group bg-white/95 hover:bg-[#17151A] text-[#17151A] hover:text-white px-3.5 lg:px-4 h-[42px] lg:h-[44px] inline-flex items-center justify-between lg:justify-center gap-2 transition-colors" href="product-detail.php?item=jb60">
                                <span class="font-body-xs text-[0.78rem] font-semibold whitespace-nowrap">Jack Base</span>
                                <span class="font-mono text-[0.65rem] font-semibold text-[#8C8A94] group-hover:text-primary-container">02</span>
                            </a>
                            <a class="group bg-white/95 hover:bg-[#17151A] text-[#17151A] hover:text-white px-3.5 lg:px-4 h-[42px] lg:h-[44px] inline-flex items-center justify-between lg:justify-center gap-2 transition-colors" href="product-detail.php?item=catwalk">
                                <span class="font-body-xs text-[0.78rem] font-semibold whitespace-nowrap">Catwalk Plat</span>
                                <span class="font-mono text-[0.65rem] font-semibold text-[#8C8A94] group-hover:text-primary-container">03</span>
                            </a>
                            <a class="group bg-white/95 hover:bg-[#17151A] text-[#17151A] hover:text-white px-3.5 lg:px-4 h-[42px] lg:h-[44px] inline-flex items-center justify-between lg:justify-center gap-2 transition-colors" href="product-detail.php?item=wheel">
                                <span class="font-body-xs text-[0.78rem] font-semibold whitespace-nowrap">Roda Caster</span>
                                <span class="font-mono text-[0.65rem] font-semibold text-[#8C8A94] group-hover:text-primary-container">04</span>
                            </a>
                        </nav>
                    </div>

                    <!-- 3-Card Asymmetric Bento Strip (Ikon Arsitektural Seragam dengan Beranda) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-3 lg:gap-3.5 items-stretch">
                        <!-- Kartu 1: Jangkar Gelap -->
                        <a class="group lg:col-span-3 bg-[#17151A] text-white rounded-[10px] p-4 sm:p-5 border border-white/10 hover:border-primary-container/55 shadow-[0_14px_32px_rgba(10,10,10,0.24)] flex flex-col justify-between min-h-[138px] lg:min-h-[148px] transition-all hover:-translate-y-0.5" href="#katalog">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <div class="font-headline-lg text-white leading-[0.92] tracking-wide" style="font-size: 2.6rem;">7 UNIT</div>
                                    <div class="font-body-xs text-[0.8125rem] text-[#D1D0D4] font-medium mt-1">Komponen Perancah Lengkap</div>
                                </div>
                                <span class="w-9 h-9 rounded-[7px] bg-white/[0.05] border border-white/12 group-hover:border-primary-container/50 group-hover:bg-primary-container/10 text-primary-container inline-flex items-center justify-center shrink-0 transition-colors" aria-hidden="true">
                                    <svg fill="none" height="18" stroke="currentColor" stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.6" viewBox="0 0 24 24" width="18">
                                        <path d="M5 4v16M19 4v16M5 7h14M5 17h14M5 7l14 10M19 7L5 17"></path>
                                    </svg>
                                </span>
                            </div>
                            <div class="flex items-center gap-2 mt-4 font-body-xs text-[0.72rem] text-[#A09EA6] leading-snug">
                                <svg class="text-primary-container shrink-0" fill="none" height="13" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" viewBox="0 0 24 24" width="13" aria-hidden="true">
                                    <rect height="16" rx="1.5" width="18" x="3" y="5"></rect>
                                    <path d="M8 3v4M16 3v4M3 10h18"></path>
                                </svg>
                                <span>Sewa harian, mingguan &amp; bulanan tanpa minimum</span>
                            </div>
                        </a>

                        <!-- Kartu 2: Putih Standar Keselamatan -->
                        <a class="group lg:col-span-4 bg-white text-[#17151A] rounded-[10px] p-4 sm:p-5 border border-[#17151A]/10 hover:border-[#17151A]/25 shadow-[0_14px_32px_rgba(10,10,10,0.14)] flex flex-col justify-between min-h-[138px] lg:min-h-[148px] transition-all hover:-translate-y-0.5" href="#katalog">
                            <div class="flex items-start justify-between gap-3">
                                <div class="font-body-base text-[0.94rem] font-semibold leading-snug text-[#17151A]">
                                    Bekerja sesuai<br>standar keselamatan:
                                </div>
                                <span class="w-9 h-9 rounded-[7px] bg-[#F5F5F7] border border-[#17151A]/12 group-hover:border-[#17151A]/25 group-hover:bg-[#EFEFF2] text-[#17151A] inline-flex items-center justify-center shrink-0 transition-colors" aria-hidden="true">
                                    <svg fill="none" height="18" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewBox="0 0 24 24" width="18">
                                        <path d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6l7-3Z"></path>
                                        <path d="M9.2 12.2l2 2 3.8-4" stroke="#B8820E" stroke-width="1.8"></path>
                                    </svg>
                                </span>
                            </div>
                            <div class="flex flex-wrap items-center gap-1.5 mt-4 font-body-xs text-[0.75rem] font-semibold text-[#3A3840]">
                                <span>SNI</span>
                                <span class="text-primary-container font-bold">•</span>
                                <span>Galvanis</span>
                                <span class="text-primary-container font-bold">•</span>
                                <span>Lolos Uji K3</span>
                                <span class="text-primary-container font-bold">•</span>
                                <span>Anti Karat</span>
                            </div>
                        </a>

                        <!-- Kartu 3: Putih Alur & Visual Produk -->
                        <a class="group md:col-span-2 lg:col-span-5 bg-white text-[#17151A] rounded-[10px] p-4 sm:p-5 border border-[#17151A]/10 hover:border-[#17151A]/25 shadow-[0_14px_32px_rgba(10,10,10,0.14)] flex flex-col justify-between min-h-[138px] lg:min-h-[148px] overflow-hidden transition-all hover:-translate-y-0.5" href="https://wa.me/6281242207221?text=Halo%20Admin%20Regina%20Al%20Barakah,%20saya%20ingin%20konsultasi%20katalog%20dan%20pengiriman%20scaffolding." rel="noopener noreferrer" target="_blank">
                            <div class="flex items-center gap-1.5 sm:gap-2 font-body-xs text-[0.6875rem] sm:text-[0.75rem] font-semibold text-[#4A4852]">
                                <span class="inline-flex items-center gap-1 text-[#B8820E] font-bold whitespace-nowrap">
                                    <svg class="shrink-0" fill="none" height="13" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" viewBox="0 0 24 24" width="13" aria-hidden="true">
                                        <rect height="7" rx="1" width="7" x="3" y="3"></rect>
                                        <rect height="7" rx="1" width="7" x="14" y="3"></rect>
                                        <rect height="7" rx="1" width="7" x="3" y="14"></rect>
                                        <rect height="7" rx="1" width="7" x="14" y="14"></rect>
                                    </svg>
                                    <span>Pilih Unit</span>
                                </span>
                                <span class="flex-1 h-px bg-[#E2E0E6] min-w-[8px]"></span>
                                <span class="inline-flex items-center gap-1 whitespace-nowrap">
                                    <svg class="shrink-0 opacity-80" fill="none" height="13" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" viewBox="0 0 24 24" width="13" aria-hidden="true">
                                        <rect height="16" rx="1" width="16" x="4" y="4"></rect>
                                        <path d="M4 10h16M10 10v10"></path>
                                    </svg>
                                    <span>Hitung Set</span>
                                </span>
                                <span class="flex-1 h-px bg-[#E2E0E6] min-w-[8px]"></span>
                                <span class="inline-flex items-center gap-1 text-[#8C8A94] whitespace-nowrap">
                                    <svg class="shrink-0 opacity-80" fill="none" height="14" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" viewBox="0 0 24 24" width="14" aria-hidden="true">
                                        <path d="M3 6h11v10H3V6Zm11 4h4l3 3v3h-7v-6Z"></path>
                                        <circle cx="7.5" cy="17.5" r="1.75"></circle>
                                        <circle cx="17.5" cy="17.5" r="1.75"></circle>
                                    </svg>
                                    <span>Kirim 1–2 Jam</span>
                                </span>
                            </div>
                            <div class="flex items-center sm:items-end justify-between gap-3 mt-3">
                                <p class="font-body-sm text-[0.82rem] sm:text-[0.84rem] font-medium text-[#3A3840] leading-snug max-w-[66%] sm:max-w-[62%]">
                                    Pengiriman armada mandiri ke lokasi proyek Bau-Bau, Buton &amp; Muna.
                                </p>
                                <img alt="Main Frame Scaffolding SNI" class="w-[78px] h-[62px] sm:w-24 sm:h-[74px] object-contain mix-blend-multiply shrink-0 sm:-mb-1 sm:-mr-1" src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/image/products/mf17.jpg">
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- INDUSTRIAL SPEC DIVIDER BAND -->
        <div class="w-full bg-[#111014] border-t-2 border-primary-container/80 border-b border-white/10 relative z-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5">
                <div class="grid grid-cols-2 lg:flex lg:items-center lg:justify-between gap-x-4 gap-y-2.5 text-[0.6875rem] sm:text-xs font-body-xs">
                    <!-- Kiri: Status K3 & Sertifikasi -->
                    <div class="col-span-2 sm:col-span-1 lg:col-span-auto flex flex-wrap items-center gap-x-4 gap-y-2 lg:gap-x-5">
                        <div class="inline-flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-status-ok shrink-0"></span>
                            <span class="font-semibold uppercase tracking-[0.11em] text-white whitespace-nowrap">Unit Tersedia &amp; Uji K3</span>
                        </div>
                        <span class="hidden sm:inline-block w-px h-3.5 bg-white/15" aria-hidden="true"></span>
                        <div class="inline-flex items-center gap-1.5 text-[#A8A6B0]">
                            <svg class="text-primary-container shrink-0" fill="none" height="14" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" viewBox="0 0 24 24" width="14" aria-hidden="true">
                                <path d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6l7-3Z"></path>
                                <path d="M9.2 12.2l2 2 3.8-4"></path>
                            </svg>
                            <span class="font-medium uppercase tracking-[0.1em] whitespace-nowrap">Katalog Resmi Perancah SNI</span>
                        </div>
                    </div>

                    <!-- Kanan: Area Layanan Logistik -->
                    <div class="col-span-2 sm:col-span-1 lg:col-span-auto pt-2.5 sm:pt-0 border-t border-white/10 sm:border-t-0 flex items-center justify-between lg:justify-end gap-3">
                        <span class="inline-flex items-center gap-1.5 text-[#8C8A94] uppercase tracking-[0.12em] font-medium whitespace-nowrap">
                            <svg class="text-primary-container/80 shrink-0" fill="none" height="13" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" viewBox="0 0 24 24" width="13" aria-hidden="true">
                                <path d="M12 21s-6-5.3-6-10a6 6 0 1 1 12 0c0 4.7-6 10-6 10Z"></path>
                                <circle cx="12" cy="11" r="2"></circle>
                            </svg>
                            <span class="hidden xl:inline">Logistik Sultra</span>
                            <span class="xl:hidden">Area Kirim</span>
                        </span>
                        <span class="text-primary-container font-semibold uppercase tracking-[0.12em] whitespace-nowrap">Bau-Bau · Buton · Muna</span>
                    </div>
                </div>
            </div>
        </div>
        </section>

        <!-- 7-ITEM COMPONENT CATALOG SECTION -->
        <section class="w-full bg-surface-container-lowest pt-5 pb-16 lg:pt-7 lg:pb-24 scroll-mt-20" id="katalog">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- Sticky Filter Bar -->
                <div class="sticky top-20 z-30 bg-surface-container-lowest/95 backdrop-blur-md py-4 mb-10 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex flex-wrap items-center gap-2" id="catalog-filters">
                        <button class="filter-btn h-10 px-5 rounded-sm font-label-btn text-label-btn bg-primary-container text-on-primary-fixed transition-all cursor-pointer" data-filter="all">
                            Semua (7)
                        </button>
                        <button class="filter-btn h-10 px-5 rounded-sm font-label-btn text-label-btn bg-surface-container-low text-charcoal hover:bg-surface-container transition-all cursor-pointer" data-filter="frame">
                            Frame (2)
                        </button>
                        <button class="filter-btn h-10 px-5 rounded-sm font-label-btn text-label-btn bg-surface-container-low text-charcoal hover:bg-surface-container transition-all cursor-pointer" data-filter="platform">
                            Platform (1)
                        </button>
                        <button class="filter-btn h-10 px-5 rounded-sm font-label-btn text-label-btn bg-surface-container-low text-charcoal hover:bg-surface-container transition-all cursor-pointer" data-filter="support">
                            Aksesoris &amp; Penyangga (4)
                        </button>
                    </div>
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-surface-container-low rounded-full">
                        <span class="material-symbols-outlined text-status-ok text-base font-bold">check_circle</span>
                        <span class="font-body-xs text-body-xs font-semibold text-charcoal tracking-wide">Semua unit lolos uji kelayakan fisik</span>
                    </div>
                </div>

                <!-- Balanced 3x3 Grid (9 Cells) -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    <!-- Cell 1: Structural Title Bento Card -->
                    <div class="bg-surface-container p-8 rounded-sm flex flex-col justify-between shadow-sm min-h-[440px]">
                        <div class="space-y-4">
                            <span class="font-headline-md text-headline-md text-primary-container block leading-none">01</span>
                            <h2 class="font-headline-md text-headline-md text-charcoal tracking-wide uppercase leading-tight">
                                KOMPONEN SCAFFOLDING SIAP SEWA
                            </h2>
                            <p class="font-body-base text-body-base text-text-muted leading-relaxed">
                                Perancah pipa baja galvanis SNI presisi, tanpa batasan minimum sewa. Tersedia untuk proyek gedung bertingkat, ruko komersial, perbaikan dermaga pelabuhan Buton, hingga pemeliharaan smelter di wilayah Sulawesi Tenggara.
                            </p>
                        </div>
                        <div class="pt-6">
                            <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-surface-container-lowest rounded-sm">
                                <span class="w-2.5 h-2.5 rounded-full bg-status-ok"></span>
                                <span class="font-body-xs text-body-xs font-semibold uppercase tracking-wider text-charcoal">PERALATAN TERKALIBRASI &amp; BERSIH</span>
                            </div>
                        </div>
                    </div>

                    <!-- Cell 2: Scaffolding T170 / T190 (Frame Utama) -->
                    <div class="catalog-card group bg-surface-container-lowest rounded-sm shadow-md hover:shadow-xl transition-all duration-200 flex flex-col justify-between overflow-hidden" data-category="frame">
                        <div>
                            <div class="relative w-full aspect-[4/3] bg-panel flex items-center justify-center overflow-hidden">
                                <img class="w-full h-full object-contain p-4 group-hover:scale-105 transition-transform duration-300" data-alt="High quality studio shot of a heavy duty galvanized steel scaffolding main frame ladder section standing upright against pure neutral background, clean metallic sheen, industrial precision" src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/image/products/mf17.jpg">
                                <div class="absolute top-0 left-0 z-10 inline-flex items-center gap-2 bg-white/95 border-r border-b border-[#17151A]/12 rounded-br-[4px] pl-2.5 pr-3 py-1.5">
                                    <span class="w-[3px] h-2.5 bg-status-ok shrink-0"></span>
                                    <span class="font-mono text-[0.65rem] font-bold uppercase tracking-[0.14em] text-[#17151A] leading-none">READY STOCK</span>
                                </div>
                            </div>
                            <div class="p-6 space-y-4">
                                <div>
                                    <span class="font-body-xs text-body-xs uppercase tracking-widest text-text-muted">FRAME UTAMA</span>
                                    <h3 class="font-headline-sm text-headline-sm text-charcoal tracking-wide uppercase">SCAFFOLDING T170 / T190</h3>
                                </div>
                                <div class="space-y-2 text-body-sm font-body-sm text-charcoal">
                                    <div class="flex justify-between py-1 bg-surface-container-low px-2 rounded-sm">
                                        <span class="text-text-muted">Tipe Dimensi</span>
                                        <span class="font-semibold">T170 cm / T190 cm</span>
                                    </div>
                                    <div class="flex justify-between py-1 px-2">
                                        <span class="text-text-muted">Material</span>
                                        <span class="font-semibold">Pipa Galvanis SNI 1¼"</span>
                                    </div>
                                    <div class="flex justify-between py-1 bg-surface-container-low px-2 rounded-sm">
                                        <span class="text-text-muted">Skema Sewa</span>
                                        <span class="font-semibold">Harian · Mingguan · Bulanan</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="px-6 pb-6 pt-2 flex items-center justify-between">
                            <a class="font-label-btn text-label-btn text-charcoal hover:text-primary transition-colors cursor-pointer flex items-center gap-1" href="product-detail.php?item=mf170">
                                <span>Lihat Detail Teknis</span>
                            </a>
                            <a aria-label="Lihat Detail Scaffolding T170 / T190" class="w-9 h-9 rounded-sm bg-primary-container hover:bg-yellow-hover text-on-primary-fixed flex items-center justify-center transition-all cursor-pointer" href="product-detail.php?item=mf170">
                                <span class="material-symbols-outlined text-lg">arrow_forward</span>
                            </a>
                        </div>
                    </div>

                    <!-- Cell 3: Jack Base T60 (Aksesoris Kaki) -->
                    <div class="catalog-card group bg-surface-container-lowest rounded-sm shadow-md hover:shadow-xl transition-all duration-200 flex flex-col justify-between overflow-hidden" data-category="support">
                        <div>
                            <div class="relative w-full aspect-[4/3] bg-panel flex items-center justify-center overflow-hidden">
                                <img class="w-full h-full object-contain p-6 group-hover:scale-105 transition-transform duration-300" data-alt="Technical product photography of heavy duty scaffolding solid steel jack base screw jack with wide square base plate and threaded rod, isolated on neutral grey background" src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/image/products/jb60.jpg">
                                <div class="absolute top-0 left-0 z-10 inline-flex items-center gap-2 bg-white/95 border-r border-b border-[#17151A]/12 rounded-br-[4px] pl-2.5 pr-3 py-1.5">
                                    <span class="w-[3px] h-2.5 bg-status-ok shrink-0"></span>
                                    <span class="font-mono text-[0.65rem] font-bold uppercase tracking-[0.14em] text-[#17151A] leading-none">READY STOCK</span>
                                </div>
                            </div>
                            <div class="p-6 space-y-4">
                                <div>
                                    <span class="font-body-xs text-body-xs uppercase tracking-widest text-text-muted">AKSESORIS KAKI</span>
                                    <h3 class="font-headline-sm text-headline-sm text-charcoal tracking-wide uppercase">JACK BASE T60</h3>
                                </div>
                                <div class="space-y-2 text-body-sm font-body-sm text-charcoal">
                                    <div class="flex justify-between py-1 bg-surface-container-low px-2 rounded-sm">
                                        <span class="text-text-muted">Tinggi Efektif</span>
                                        <span class="font-semibold">60 cm (Solid / Hollow)</span>
                                    </div>
                                    <div class="flex justify-between py-1 px-2">
                                        <span class="text-text-muted">Fungsi</span>
                                        <span class="font-semibold">Perata Kontur Tanah / Level</span>
                                    </div>
                                    <div class="flex justify-between py-1 bg-surface-container-low px-2 rounded-sm">
                                        <span class="text-text-muted">Skema Sewa</span>
                                        <span class="font-semibold">Harian · Mingguan · Bulanan</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="px-6 pb-6 pt-2 flex items-center justify-between">
                            <a class="font-label-btn text-label-btn text-charcoal hover:text-primary transition-colors cursor-pointer flex items-center gap-1" href="product-detail.php?item=jb60">
                                <span>Lihat Detail Teknis</span>
                            </a>
                            <a aria-label="Lihat Detail Jack Base T60" class="w-9 h-9 rounded-sm bg-primary-container hover:bg-yellow-hover text-on-primary-fixed flex items-center justify-center transition-all cursor-pointer" href="product-detail.php?item=jb60">
                                <span class="material-symbols-outlined text-lg">arrow_forward</span>
                            </a>
                        </div>
                    </div>

                    <!-- Cell 4: Catwalk Plat Besi (Platform) -->
                    <div class="catalog-card group bg-surface-container-lowest rounded-sm shadow-md hover:shadow-xl transition-all duration-200 flex flex-col justify-between overflow-hidden" data-category="platform">
                        <div>
                            <div class="relative w-full aspect-[4/3] bg-panel flex items-center justify-center overflow-hidden">
                                <img class="w-full h-full object-contain p-6 group-hover:scale-105 transition-transform duration-300" data-alt="Perforated steel catwalk plank scaffolding platform board with safety side hooks and anti-slip surface texture photographed on neutral studio light background" src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/image/products/catwalk.jpg">
                                <div class="absolute top-0 left-0 z-10 inline-flex items-center gap-2 bg-white/95 border-r border-b border-[#17151A]/12 rounded-br-[4px] pl-2.5 pr-3 py-1.5">
                                    <span class="w-[3px] h-2.5 bg-status-ok shrink-0"></span>
                                    <span class="font-mono text-[0.65rem] font-bold uppercase tracking-[0.14em] text-[#17151A] leading-none">READY STOCK</span>
                                </div>
                            </div>
                            <div class="p-6 space-y-4">
                                <div>
                                    <span class="font-body-xs text-body-xs uppercase tracking-widest text-text-muted">PLATFORM LANTAI KERJA</span>
                                    <h3 class="font-headline-sm text-headline-sm text-charcoal tracking-wide uppercase">CATWALK PLAT BESI</h3>
                                </div>
                                <div class="space-y-2 text-body-sm font-body-sm text-charcoal">
                                    <div class="flex justify-between py-1 bg-surface-container-low px-2 rounded-sm">
                                        <span class="text-text-muted">Konstruksi</span>
                                        <span class="font-semibold">Plat Baja Berlubang Anti-Slip</span>
                                    </div>
                                    <div class="flex justify-between py-1 px-2">
                                        <span class="text-text-muted">Sistem Kait</span>
                                        <span class="font-semibold">Double Lock Hook Otomatis</span>
                                    </div>
                                    <div class="flex justify-between py-1 bg-surface-container-low px-2 rounded-sm">
                                        <span class="text-text-muted">Skema Sewa</span>
                                        <span class="font-semibold">Harian · Mingguan · Bulanan</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="px-6 pb-6 pt-2 flex items-center justify-between">
                            <a class="font-label-btn text-label-btn text-charcoal hover:text-primary transition-colors cursor-pointer flex items-center gap-1" href="product-detail.php?item=catwalk">
                                <span>Lihat Detail Teknis</span>
                            </a>
                            <a aria-label="Lihat Detail Catwalk Plat Besi" class="w-9 h-9 rounded-sm bg-primary-container hover:bg-yellow-hover text-on-primary-fixed flex items-center justify-center transition-all cursor-pointer" href="product-detail.php?item=catwalk">
                                <span class="material-symbols-outlined text-lg">arrow_forward</span>
                            </a>
                        </div>
                    </div>

                    <!-- Cell 5: Roda Nylon 6 Inch (Mobilisasi) -->
                    <div class="catalog-card group bg-surface-container-lowest rounded-sm shadow-md hover:shadow-xl transition-all duration-200 flex flex-col justify-between overflow-hidden" data-category="support">
                        <div>
                            <div class="relative w-full aspect-[4/3] bg-panel flex items-center justify-center overflow-hidden">
                                <img class="w-full h-full object-contain p-6 group-hover:scale-105 transition-transform duration-300" data-alt="Heavy-duty 6 inch industrial black nylon castor wheel for mobile scaffolding with galvanized metal bracket and red safety dual foot brake lever isolated on crisp neutral studio surface" src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/image/products/roda6.jpg">
                                <div class="absolute top-0 left-0 z-10 inline-flex items-center gap-2 bg-white/95 border-r border-b border-[#17151A]/12 rounded-br-[4px] pl-2.5 pr-3 py-1.5">
                                    <span class="w-[3px] h-2.5 bg-status-ok shrink-0"></span>
                                    <span class="font-mono text-[0.65rem] font-bold uppercase tracking-[0.14em] text-[#17151A] leading-none">READY STOCK</span>
                                </div>
                            </div>
                            <div class="p-6 space-y-4">
                                <div>
                                    <span class="font-body-xs text-body-xs uppercase tracking-widest text-text-muted">AKSESORIS MOBILISASI</span>
                                    <h3 class="font-headline-sm text-headline-sm text-charcoal tracking-wide uppercase">RODA NYLON 6 INCH</h3>
                                </div>
                                <div class="space-y-2 text-body-sm font-body-sm text-charcoal">
                                    <div class="flex justify-between py-1 bg-surface-container-low px-2 rounded-sm">
                                        <span class="text-text-muted">Diameter</span>
                                        <span class="font-semibold">6 Inci Heavy-Duty Poly/Nylon</span>
                                    </div>
                                    <div class="flex justify-between py-1 px-2">
                                        <span class="text-text-muted">Fitur Keamanan</span>
                                        <span class="font-semibold">Brake Lock Ganda (Rem Pijak)</span>
                                    </div>
                                    <div class="flex justify-between py-1 bg-surface-container-low px-2 rounded-sm">
                                        <span class="text-text-muted">Skema Sewa</span>
                                        <span class="font-semibold">Harian · Mingguan · Bulanan</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="px-6 pb-6 pt-2 flex items-center justify-between">
                            <a class="font-label-btn text-label-btn text-charcoal hover:text-primary transition-colors cursor-pointer flex items-center gap-1" href="product-detail.php?item=wheel">
                                <span>Lihat Detail Teknis</span>
                            </a>
                            <a aria-label="Lihat Detail Roda Nylon 6 Inch" class="w-9 h-9 rounded-sm bg-primary-container hover:bg-yellow-hover text-on-primary-fixed flex items-center justify-center transition-all cursor-pointer" href="product-detail.php?item=wheel">
                                <span class="material-symbols-outlined text-lg">arrow_forward</span>
                            </a>
                        </div>
                    </div>

                    <!-- Cell 6: Ladder Frame T90 (Frame Tambahan) -->
                    <div class="catalog-card group bg-surface-container-lowest rounded-sm shadow-md hover:shadow-xl transition-all duration-200 flex flex-col justify-between overflow-hidden" data-category="frame">
                        <div>
                            <div class="relative w-full aspect-[4/3] bg-panel flex items-center justify-center overflow-hidden">
                                <img class="w-full h-full object-contain p-6 group-hover:scale-105 transition-transform duration-300" data-alt="Galvanized steel ladder frame 90 cm scaffolding extension component clean product studio photo on paper gray backdrop, solid engineering welds" src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/image/products/lf90.jpg">
                                <div class="absolute top-0 left-0 z-10 inline-flex items-center gap-2 bg-white/95 border-r border-b border-[#17151A]/12 rounded-br-[4px] pl-2.5 pr-3 py-1.5">
                                    <span class="w-[3px] h-2.5 bg-status-ok shrink-0"></span>
                                    <span class="font-mono text-[0.65rem] font-bold uppercase tracking-[0.14em] text-[#17151A] leading-none">READY STOCK</span>
                                </div>
                            </div>
                            <div class="p-6 space-y-4">
                                <div>
                                    <span class="font-body-xs text-body-xs uppercase tracking-widest text-text-muted">FRAME TAMBAHAN</span>
                                    <h3 class="font-headline-sm text-headline-sm text-charcoal tracking-wide uppercase">LADDER FRAME T90</h3>
                                </div>
                                <div class="space-y-2 text-body-sm font-body-sm text-charcoal">
                                    <div class="flex justify-between py-1 bg-surface-container-low px-2 rounded-sm">
                                        <span class="text-text-muted">Tinggi Efektif</span>
                                        <span class="font-semibold">90 cm (Akses Naik / Turun)</span>
                                    </div>
                                    <div class="flex justify-between py-1 px-2">
                                        <span class="text-text-muted">Standar K3</span>
                                        <span class="font-semibold">Anak Tangga Rapat Anti-Slip</span>
                                    </div>
                                    <div class="flex justify-between py-1 bg-surface-container-low px-2 rounded-sm">
                                        <span class="text-text-muted">Skema Sewa</span>
                                        <span class="font-semibold">Harian · Mingguan · Bulanan</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="px-6 pb-6 pt-2 flex items-center justify-between">
                            <a class="font-label-btn text-label-btn text-charcoal hover:text-primary transition-colors cursor-pointer flex items-center gap-1" href="product-detail.php?item=ladder">
                                <span>Lihat Detail Teknis</span>
                            </a>
                            <a aria-label="Lihat Detail Ladder Frame T90" class="w-9 h-9 rounded-sm bg-primary-container hover:bg-yellow-hover text-on-primary-fixed flex items-center justify-center transition-all cursor-pointer" href="product-detail.php?item=ladder">
                                <span class="material-symbols-outlined text-lg">arrow_forward</span>
                            </a>
                        </div>
                    </div>

                    <!-- Cell 7: U-Head T60 (Aksesoris Atas) -->
                    <div class="catalog-card group bg-surface-container-lowest rounded-sm shadow-md hover:shadow-xl transition-all duration-200 flex flex-col justify-between overflow-hidden" data-category="support">
                        <div>
                            <div class="relative w-full aspect-[4/3] bg-panel flex items-center justify-center overflow-hidden">
                                <img class="w-full h-full object-contain p-6 group-hover:scale-105 transition-transform duration-300" data-alt="Adjustable scaffolding U head jack 60 cm screw support with heavy steel U-channel cradle for timber support beam concrete formwork, industrial studio photo" src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/image/products/uh60.jpg">
                                <div class="absolute top-0 left-0 z-10 inline-flex items-center gap-2 bg-white/95 border-r border-b border-[#17151A]/12 rounded-br-[4px] pl-2.5 pr-3 py-1.5">
                                    <span class="w-[3px] h-2.5 bg-status-ok shrink-0"></span>
                                    <span class="font-mono text-[0.65rem] font-bold uppercase tracking-[0.14em] text-[#17151A] leading-none">READY STOCK</span>
                                </div>
                            </div>
                            <div class="p-6 space-y-4">
                                <div>
                                    <span class="font-body-xs text-body-xs uppercase tracking-widest text-text-muted">AKSESORIS ATAS</span>
                                    <h3 class="font-headline-sm text-headline-sm text-charcoal tracking-wide uppercase">U-HEAD T60</h3>
                                </div>
                                <div class="space-y-2 text-body-sm font-body-sm text-charcoal">
                                    <div class="flex justify-between py-1 bg-surface-container-low px-2 rounded-sm">
                                        <span class="text-text-muted">Tinggi Efektif</span>
                                        <span class="font-semibold">60 cm Adjustable Ulir</span>
                                    </div>
                                    <div class="flex justify-between py-1 px-2">
                                        <span class="text-text-muted">Aplikasi</span>
                                        <span class="font-semibold">Penahan Balok Gelagar Dak Cor</span>
                                    </div>
                                    <div class="flex justify-between py-1 bg-surface-container-low px-2 rounded-sm">
                                        <span class="text-text-muted">Skema Sewa</span>
                                        <span class="font-semibold">Harian · Mingguan · Bulanan</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="px-6 pb-6 pt-2 flex items-center justify-between">
                            <a class="font-label-btn text-label-btn text-charcoal hover:text-primary transition-colors cursor-pointer flex items-center gap-1" href="product-detail.php?item=uhead">
                                <span>Lihat Detail Teknis</span>
                            </a>
                            <a aria-label="Lihat Detail U-Head T60" class="w-9 h-9 rounded-sm bg-primary-container hover:bg-yellow-hover text-on-primary-fixed flex items-center justify-center transition-all cursor-pointer" href="product-detail.php?item=uhead">
                                <span class="material-symbols-outlined text-lg">arrow_forward</span>
                            </a>
                        </div>
                    </div>

                    <!-- Cell 8: Pipe Support TS-90 (Penyangga Tunggal / Prop) -->
                    <div class="catalog-card group bg-surface-container-lowest rounded-sm shadow-md hover:shadow-xl transition-all duration-200 flex flex-col justify-between overflow-hidden" data-category="support">
                        <div>
                            <div class="relative w-full aspect-[4/3] bg-panel flex items-center justify-center overflow-hidden">
                                <img class="w-full h-full object-contain p-6 group-hover:scale-105 transition-transform duration-300" data-alt="Heavy duty adjustable telescopic steel acrow prop pipe support TS-90 for structural beam shoring with safety pin pin locking collar, isolated on light background" src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/image/products/ts90.jpg">
                                <div class="absolute top-0 left-0 z-10 inline-flex items-center gap-2 bg-white/95 border-r border-b border-[#17151A]/12 rounded-br-[4px] pl-2.5 pr-3 py-1.5">
                                    <span class="w-[3px] h-2.5 bg-status-ok shrink-0"></span>
                                    <span class="font-mono text-[0.65rem] font-bold uppercase tracking-[0.14em] text-[#17151A] leading-none">READY STOCK</span>
                                </div>
                            </div>
                            <div class="p-6 space-y-4">
                                <div>
                                    <span class="font-body-xs text-body-xs uppercase tracking-widest text-text-muted">PENYANGGA TUNGGAL / PROP</span>
                                    <h3 class="font-headline-sm text-headline-sm text-charcoal tracking-wide uppercase">PIPE SUPPORT TS-90</h3>
                                </div>
                                <div class="space-y-2 text-body-sm font-body-sm text-charcoal">
                                    <div class="flex justify-between py-1 bg-surface-container-low px-2 rounded-sm">
                                        <span class="text-text-muted">Tipe Teleskopik</span>
                                        <span class="font-semibold">TS-90 Adjustable (Hingga 3.8m)</span>
                                    </div>
                                    <div class="flex justify-between py-1 px-2">
                                        <span class="text-text-muted">Kapasitas Beban</span>
                                        <span class="font-semibold">Cor Beton &amp; Balok Struktur</span>
                                    </div>
                                    <div class="flex justify-between py-1 bg-surface-container-low px-2 rounded-sm">
                                        <span class="text-text-muted">Skema Sewa</span>
                                        <span class="font-semibold">Harian · Mingguan · Bulanan</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="px-6 pb-6 pt-2 flex items-center justify-between">
                            <a class="font-label-btn text-label-btn text-charcoal hover:text-primary transition-colors cursor-pointer flex items-center gap-1" href="product-detail.php?item=mf170">
                                <span>Lihat Detail Teknis</span>
                            </a>
                            <a aria-label="Lihat Detail Scaffolding T170 / T190" class="w-9 h-9 rounded-sm bg-primary-container hover:bg-yellow-hover text-on-primary-fixed flex items-center justify-center transition-all cursor-pointer" href="product-detail.php?item=mf170">
                                <span class="material-symbols-outlined text-lg">arrow_forward</span>
                            </a>
                        </div>
                    </div>

                    <!-- Cell 9: CTA Calculation Cell -->
                    <div class="bg-charcoal text-surface-container-lowest p-8 rounded-sm flex flex-col justify-between shadow-xl relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-primary-container/10 rounded-full blur-2xl pointer-events-none"></div>
                        <div class="space-y-4 relative z-10">
                            <div class="w-12 h-12 rounded-sm bg-primary-container flex items-center justify-center text-on-primary-fixed">
                                <span class="material-symbols-outlined text-2xl">request_quote</span>
                            </div>
                            <h3 class="font-headline-md text-headline-md text-surface-container-lowest tracking-wide uppercase leading-tight">
                                BUTUH ESTIMASI KUBIKASI &amp; SPH RESMI?
                            </h3>
                            <p class="font-body-sm text-body-sm text-surface-container-high leading-relaxed">
                                Kirimkan gambar elevasi kerja atau rincian dimensi proyek Anda. Tim logistik teknis kami menyusun rincian Surat Penawaran Harga (SPH) resmi lengkap dengan jadwal mobilisasi armada ke site Buton Raya.
                            </p>
                        </div>
                        <div class="pt-6 relative z-10">
                            <a class="w-full inline-flex items-center justify-between h-12 px-6 rounded-full bg-primary-container text-on-primary-fixed hover:bg-yellow-hover font-label-btn text-label-btn transition-all duration-150 shadow-md" href="https://wa.me/6281242207221?text=Halo%20Admin%20Regina%20Al%20Barakah,%20saya%20butuh%20estimasi%20hitung%20set%20scaffolding%20dan%20SPH%20resmi">
                                <span>KONSULTASI HITUNG SET GRATIS</span>
                                <span class="material-symbols-outlined text-lg">arrow_forward</span>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- PRODUCT DETAIL MODAL UI PREVIEW SECTION -->
        <section class="w-full bg-surface-container-low py-20 lg:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto space-y-3 mb-12">
                    <span class="font-label-eyebrow text-body-xs font-semibold uppercase tracking-widest text-primary">SPESIFIKASI TEKNIS &amp; INSPEKSI FISIK</span>
                    <h2 class="font-headline-lg text-headline-lg text-charcoal tracking-wide uppercase leading-tight">
                        DETAIL UNIT MAIN FRAME SNI
                    </h2>
                    <p class="font-body-base text-body-base text-text-muted">
                        Standar toleransi ketebalan pipa, penguncian kancing snap-pin presisi, dan rekomendasi K3 untuk kestabilan struktur di lapangan.
                    </p>
                </div>

                <!-- High-Fidelity Dialog/Modal Container -->
                <div class="max-w-4xl mx-auto bg-surface-container-lowest rounded-sm shadow-2xl overflow-hidden">
                    <!-- Top Window Bar -->
                    <div class="h-12 bg-charcoal px-6 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="w-3 h-3 rounded-full bg-status-error"></span>
                            <span class="w-3 h-3 rounded-full bg-primary-container"></span>
                            <span class="w-3 h-3 rounded-full bg-status-ok"></span>
                            <span class="font-label-btn text-body-xs text-surface-container-highest tracking-widest uppercase ml-2">LEMBAR SPESIFIKASI: SKU-RAB-MF170</span>
                        </div>
                        <span class="text-surface-container-highest font-mono text-body-xs">STANDAR K3 / SNI</span>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-0">
                        <!-- Left Column Image Panel -->
                        <div class="lg:col-span-5 bg-panel p-8 flex flex-col justify-between items-center relative min-h-[360px]">
                            <div class="w-full flex justify-between items-center">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-surface-container-lowest text-charcoal text-body-xs font-semibold rounded-full shadow-sm">
                                    <span class="w-2 h-2 rounded-full bg-status-ok"></span>
                                    READY STOCK GUDANG
                                </span>
                                <span class="font-mono text-body-xs text-text-muted">ID: MF-170-SNI</span>
                            </div>
                            <div class="my-6 w-full max-h-72 flex items-center justify-center">
                                <img class="max-h-64 object-contain" data-alt="Detailed studio technical photograph of industrial main frame scaffolding component standing vertical showing reinforced corner joints and galvanized finish" src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/image/products/mf17.jpg">
                            </div>
                            <div class="w-full bg-surface-container-lowest/80 backdrop-blur-sm p-3 rounded-sm text-center">
                                <p class="font-mono text-body-xs text-charcoal font-semibold">DIMENSI TERPASANG: 170 cm × 121.9 cm × 182.9 cm</p>
                            </div>
                        </div>

                        <!-- Right Column Specification Data -->
                        <div class="lg:col-span-7 p-8 lg:p-10 flex flex-col justify-between space-y-6">
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <span class="font-label-eyebrow text-body-xs uppercase tracking-widest text-primary font-bold">ITEM UTAMA PERANCAH</span>
                                    <span class="text-body-xs font-semibold text-status-ok bg-surface-container px-2.5 py-0.5 rounded-sm">Lolos Uji Beban</span>
                                </div>
                                <h3 class="font-headline-md text-headline-md text-charcoal uppercase tracking-wide leading-tight mb-4">
                                    SCAFFOLDING T170 / T190
                                </h3>

                                <!-- 4-Row Specs Table with soft backgrounds -->
                                <div class="space-y-1.5 text-body-sm font-body-sm">
                                    <div class="flex items-center justify-between p-2.5 bg-surface-container-low rounded-sm">
                                        <span class="text-text-muted">Diameter Pipa Utama</span>
                                        <span class="font-semibold text-charcoal">1¼ Inch Galvanis Hot-Dip</span>
                                    </div>
                                    <div class="flex items-center justify-between p-2.5 bg-surface-container-lowest rounded-sm">
                                        <span class="text-text-muted">Toleransi Ketebalan Dinding</span>
                                        <span class="font-semibold text-charcoal">1.8 mm – 2.0 mm (SNI Mutu Baja)</span>
                                    </div>
                                    <div class="flex items-center justify-between p-2.5 bg-surface-container-low rounded-sm">
                                        <span class="text-text-muted">Maksimal Beban Aman</span>
                                        <span class="font-semibold text-charcoal">1.800 kg / Tower Terangkai</span>
                                    </div>
                                    <div class="flex items-center justify-between p-2.5 bg-surface-container-lowest rounded-sm">
                                        <span class="text-text-muted">Kelengkapan 1 Set</span>
                                        <span class="font-semibold text-charcoal">2 Mainframe + 2 Cross Brace + 4 Joint Pin</span>
                                    </div>
                                </div>

                                <p class="font-body-sm text-body-sm text-text-muted mt-4 leading-relaxed">
                                    Main Frame Regina Al Barakah diproduksi dengan presisi sambungan kancing snap-pin yang memudahkan pemasangan mandor di lapangan tanpa risiko goyang, longgar, atau deformasi saat menahan beban cor beton basah.
                                </p>

                                <!-- K3 Recommendations -->
                                <div class="mt-4 pt-4 flex flex-wrap gap-2">
                                    <span class="px-2.5 py-1 bg-surface-container-low text-charcoal text-body-xs font-semibold rounded-sm">✓ Wajib Base Plate</span>
                                    <span class="px-2.5 py-1 bg-surface-container-low text-charcoal text-body-xs font-semibold rounded-sm">✓ Ikatan Tie-Back &gt; 4m</span>
                                    <span class="px-2.5 py-1 bg-surface-container-low text-charcoal text-body-xs font-semibold rounded-sm">✓ Inspeksi Rutin Penguncian</span>
                                </div>
                            </div>

                            <div class="space-y-2 pt-2">
                                <a class="w-full inline-flex items-center justify-center gap-3 h-12 px-6 rounded-full bg-primary-container text-on-primary-fixed hover:bg-yellow-hover font-label-btn text-label-btn transition-all shadow-md" href="https://wa.me/6281242207221?text=Halo%20Admin%20Regina%20Al%20Barakah,%20saya%20ingin%20sewa%20Mainframe%20Scaffolding%20T170/T190" rel="noopener noreferrer" target="_blank">
                                    <span class="material-symbols-outlined text-xl">chat</span>
                                    <span>Pesan via WhatsApp (Admin 1)</span>
                                </a>
                                <p class="text-center font-body-xs text-body-xs text-text-muted">Respon cepat estimasi biaya dan ketersediaan &lt; 15 menit</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CLOSING ACTION BAND -->
        <section class="w-full bg-surface-container-lowest py-20 lg:py-24">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
                <span class="font-label-eyebrow text-body-xs font-semibold uppercase tracking-widest text-primary">SIAP KIRIM BAU-BAU &amp; KEPULAUAN BUTON</span>
                <h2 class="font-headline-lg text-headline-lg text-charcoal uppercase tracking-tight leading-none">
                    SIAP SEWA SCAFFOLDING UNTUK PROYEK ANDA?
                </h2>
                <p class="font-lead text-lead text-text-muted max-w-2xl mx-auto leading-relaxed">
                    Konsultasikan rencana struktur scaffolding, perhitungan jumlah set, dan jadwal mobilisasi armada ke lokasi proyek Anda hari ini.
                </p>
                <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a class="w-full sm:w-auto inline-flex items-center justify-center h-12 px-8 rounded-full bg-primary-container text-on-primary-fixed hover:bg-yellow-hover font-label-btn text-label-btn transition-all shadow-[0_12px_32px_rgba(243,194,67,0.3)]" href="https://wa.me/6281242207221?text=Halo%20Admin%20Regina%20Al%20Barakah,%20saya%20ingin%20konsultasi%20sewa%20scaffolding">
                        Konsultasi Sewa (Admin 1)
                    </a>
                    <a class="w-full sm:w-auto inline-flex items-center justify-center h-12 px-8 rounded-full bg-charcoal text-surface-container-lowest hover:bg-black font-label-btn text-label-btn transition-all" href="#katalog">
                        Lihat Panduan Spesifikasi
                    </a>
                </div>
            </div>
        </section>

        <!-- DYNAMIC SPECIFICATION DETAIL DIALOG MODAL -->
        <dialog class="p-0 rounded-sm bg-transparent backdrop:bg-black/60 max-w-2xl w-full mx-auto my-auto shadow-2xl" id="technicalSpecDialog">
            <div class="bg-surface-container-lowest rounded-sm overflow-hidden flex flex-col">
                <div class="h-12 bg-charcoal px-6 flex items-center justify-between text-surface-container-lowest">
                    <span class="font-headline-sm text-headline-sm uppercase tracking-wider" id="dialogTitle">SPESIFIKASI PRODUK</span>
                    <button class="w-8 h-8 flex items-center justify-center text-surface-container-lowest hover:text-primary-container text-2xl font-bold cursor-pointer" onclick="closeSpecDialog()">×</button>
                </div>
                <div class="p-6 sm:p-8 space-y-4" id="dialogContent">
                    <!-- Content will be rendered dynamically -->
                </div>
                <div class="p-6 bg-surface-container-low flex justify-end gap-3">
                    <button class="h-10 px-5 rounded-full bg-surface-container-highest text-charcoal font-label-btn text-label-btn hover:bg-surface-dim cursor-pointer" onclick="closeSpecDialog()">Tutup</button>
                    <a class="h-10 px-6 rounded-full bg-primary-container text-on-primary-fixed font-label-btn text-label-btn hover:bg-yellow-hover inline-flex items-center gap-2" href="#" id="dialogWaLink" rel="noopener noreferrer" target="_blank">
                        <span>Booking via WhatsApp</span>
                        <span class="material-symbols-outlined text-base">arrow_forward</span>
                    </a>
                </div>
            </div>
        </dialog>

    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>