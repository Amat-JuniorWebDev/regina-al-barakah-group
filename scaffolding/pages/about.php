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

$pageTitle   = 'Tentang Kami — Regina Al Barakah Group | Sewa Scaffolding Sultra';
$pageCss     = 'about.css';
$pageJs      = 'about.js';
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

        <!-- 1. ARCHITECTURAL CORPORATE HERO (SERAGAM DENGAN BERANDA & PRODUK) -->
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
                        <span class="font-body-xs text-[0.68rem] font-bold uppercase tracking-[0.14em] text-primary-container">TENTANG KAMI · SEJAK 2021</span>
                    </div>
                    <h1 class="font-headline-lg text-headline-lg text-charcoal tracking-wide uppercase leading-[0.98]" style="font-size: clamp(2.5rem, 5.2vw, 4.35rem);">DEDIKASI NYATA MENDUKUNG PEMBANGUNAN SULTRA</h1>
                    <p class="font-body-base text-[0.94rem] sm:text-body-base text-charcoal/85 leading-relaxed max-w-2xl font-medium">Pusat Jasa Sewa Scaffolding Bulanan Terbesar Dan Terlengkap Di Wilayah Kabupaten Buton Dan Sekitarnya.</p>
                </div>

                <!-- Action Bar & 3-Card Asymmetric Bento Strip (Sejajar Penuh Desktop & Mobile) -->
                <div class="flex flex-col gap-3.5">
                    <!-- Baris Tombol Utama + Quick-Jump Dock -->
                    <div class="flex flex-col lg:flex-row lg:items-stretch lg:justify-between gap-2.5 lg:gap-3.5">
                        <!-- Tombol Split-Cap (Seragam dengan Beranda & Produk) -->
                        <a class="group inline-flex items-center justify-between gap-4 w-full lg:w-auto h-[46px] lg:h-[44px] pl-5 pr-1.5 bg-primary-container hover:bg-yellow-hover text-[#17151A] rounded-[7px] border border-[#17151A]/15 shadow-[0_10px_24px_rgba(23,21,26,0.16)] transition-all hover:-translate-y-0.5 shrink-0" href="#profil">
                            <span class="font-body-xs text-[0.8125rem] font-bold uppercase tracking-[0.06em] leading-none">Pelajari Profil</span>
                            <span class="w-[34px] h-[34px] rounded-[5px] bg-[#17151A] text-primary-container inline-flex items-center justify-center shrink-0">
                                <svg class="transition-transform duration-200 group-hover:translate-y-0.5" fill="none" height="14" stroke="currentColor" stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" viewBox="0 0 24 24" width="14" aria-hidden="true">
                                    <path d="M12 5v14M6 13l6 6 6-6"></path>
                                </svg>
                            </span>
                        </a>

                        <!-- Dock 4 Pintasan Bagian Profil (Grid 2x2 di Mobile, 1 Baris Rapi di Desktop) -->
                        <nav aria-label="Pintasan Profil Perusahaan" class="grid grid-cols-2 lg:flex lg:items-center gap-px bg-[#17151A]/12 border border-[#17151A]/12 rounded-[7px] overflow-hidden shadow-[0_10px_24px_rgba(10,10,10,0.08)]">
                            <a class="group bg-white/95 hover:bg-[#17151A] text-[#17151A] hover:text-white px-3.5 lg:px-4 h-[42px] lg:h-[44px] inline-flex items-center justify-between lg:justify-center gap-2 transition-colors" href="#profil">
                                <span class="font-body-xs text-[0.78rem] font-semibold whitespace-nowrap">Sejarah</span>
                                <span class="font-mono text-[0.65rem] font-semibold text-[#8C8A94] group-hover:text-primary-container">01</span>
                            </a>
                            <a class="group bg-white/95 hover:bg-[#17151A] text-[#17151A] hover:text-white px-3.5 lg:px-4 h-[42px] lg:h-[44px] inline-flex items-center justify-between lg:justify-center gap-2 transition-colors" href="#visi-misi">
                                <span class="font-body-xs text-[0.78rem] font-semibold whitespace-nowrap">Visi Misi</span>
                                <span class="font-mono text-[0.65rem] font-semibold text-[#8C8A94] group-hover:text-primary-container">02</span>
                            </a>
                            <a class="group bg-white/95 hover:bg-[#17151A] text-[#17151A] hover:text-white px-3.5 lg:px-4 h-[42px] lg:h-[44px] inline-flex items-center justify-between lg:justify-center gap-2 transition-colors" href="#prinsip">
                                <span class="font-body-xs text-[0.78rem] font-semibold whitespace-nowrap">Nilai Utama</span>
                                <span class="font-mono text-[0.65rem] font-semibold text-[#8C8A94] group-hover:text-primary-container">03</span>
                            </a>
                            <a class="group bg-white/95 hover:bg-[#17151A] text-[#17151A] hover:text-white px-3.5 lg:px-4 h-[42px] lg:h-[44px] inline-flex items-center justify-between lg:justify-center gap-2 transition-colors" href="#keunggulan">
                                <span class="font-body-xs text-[0.78rem] font-semibold whitespace-nowrap">Keunggulan</span>
                                <span class="font-mono text-[0.65rem] font-semibold text-[#8C8A94] group-hover:text-primary-container">04</span>
                            </a>
                        </nav>
                    </div>

                    <!-- 3-Card Asymmetric Bento Strip (Ikon Arsitektural Seragam dengan Beranda & Produk) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-3 lg:gap-3.5 items-stretch">
                        <!-- Kartu 1: Jangkar Gelap -->
                        <a class="group lg:col-span-3 bg-[#17151A] text-white rounded-[10px] p-4 sm:p-5 border border-white/10 hover:border-primary-container/55 shadow-[0_14px_32px_rgba(10,10,10,0.24)] flex flex-col justify-between min-h-[138px] lg:min-h-[148px] transition-all hover:-translate-y-0.5" href="#profil">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <div class="font-headline-lg text-white leading-[0.92] tracking-wide" style="font-size: 2.6rem;">5+ THN</div>
                                    <div class="font-body-xs text-[0.8125rem] text-[#D1D0D4] font-medium mt-1">Pionir Scaffolding Pulau Buton</div>
                                </div>
                                <span class="w-9 h-9 rounded-[7px] bg-white/[0.05] border border-white/12 group-hover:border-primary-container/50 group-hover:bg-primary-container/10 text-primary-container inline-flex items-center justify-center shrink-0 transition-colors" aria-hidden="true">
                                    <svg fill="none" height="18" stroke="currentColor" stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.6" viewBox="0 0 24 24" width="18">
                                        <path d="M5 4v16M19 4v16M5 7h14M5 17h14M5 7l14 10M19 7L5 17"></path>
                                    </svg>
                                </span>
                            </div>
                            <div class="flex items-center gap-2 mt-4 font-body-xs text-[0.72rem] text-[#A09EA6] leading-snug">
                                <svg class="text-primary-container shrink-0" fill="none" height="13" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" viewBox="0 0 24 24" width="13" aria-hidden="true">
                                    <path d="M12 21s-6-5.3-6-10a6 6 0 1 1 12 0c0 4.7-6 10-6 10Z"></path>
                                    <circle cx="12" cy="11" r="2"></circle>
                                </svg>
                                <span>Yard terpusat Bau-Bau sejak 2021</span>
                            </div>
                        </a>

                        <!-- Kartu 2: Putih Komitmen Mutu & K3 -->
                        <a class="group lg:col-span-4 bg-white text-[#17151A] rounded-[10px] p-4 sm:p-5 border border-[#17151A]/10 hover:border-[#17151A]/25 shadow-[0_14px_32px_rgba(10,10,10,0.14)] flex flex-col justify-between min-h-[138px] lg:min-h-[148px] transition-all hover:-translate-y-0.5" href="#visi-misi">
                            <div class="flex items-start justify-between gap-3">
                                <div class="font-body-base text-[0.94rem] font-semibold leading-snug text-[#17151A]">
                                    Komitmen mutu &amp;<br>keselamatan kerja K3:
                                </div>
                                <span class="w-9 h-9 rounded-[7px] bg-[#F5F5F7] border border-[#17151A]/12 group-hover:border-[#17151A]/25 group-hover:bg-[#EFEFF2] text-[#17151A] inline-flex items-center justify-center shrink-0 transition-colors" aria-hidden="true">
                                    <svg fill="none" height="18" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewBox="0 0 24 24" width="18">
                                        <path d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6l7-3Z"></path>
                                        <path d="M9.2 12.2l2 2 3.8-4" stroke="#B8820E" stroke-width="1.8"></path>
                                    </svg>
                                </span>
                            </div>
                            <div class="flex flex-wrap items-center gap-1.5 mt-4 font-body-xs text-[0.75rem] font-semibold text-[#3A3840]">
                                <span>100% SNI</span>
                                <span class="text-primary-container font-bold">•</span>
                                <span>0 Kasus K3</span>
                                <span class="text-primary-container font-bold">•</span>
                                <span>Uji Beban</span>
                                <span class="text-primary-container font-bold">•</span>
                                <span>Galvanis</span>
                            </div>
                        </a>

                        <!-- Kartu 3: Putih Mitra & Jangkauan Proyek -->
                        <a class="group md:col-span-2 lg:col-span-5 bg-white text-[#17151A] rounded-[10px] p-4 sm:p-5 border border-[#17151A]/10 hover:border-[#17151A]/25 shadow-[0_14px_32px_rgba(10,10,10,0.14)] flex flex-col justify-between min-h-[138px] lg:min-h-[148px] overflow-hidden transition-all hover:-translate-y-0.5" href="#keunggulan">
                            <div class="flex items-center gap-1.5 sm:gap-2 font-body-xs text-[0.6875rem] sm:text-[0.75rem] font-semibold text-[#4A4852]">
                                <span class="inline-flex items-center gap-1 text-[#B8820E] font-bold whitespace-nowrap">
                                    <svg class="shrink-0" fill="none" height="13" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" viewBox="0 0 24 24" width="13" aria-hidden="true">
                                        <path d="M3 21h18M5 21V7l7-4 7 4v14M9 11h2M13 11h2M9 15h2M13 15h2"></path>
                                    </svg>
                                    <span>BUMN &amp; Swasta</span>
                                </span>
                                <span class="flex-1 h-px bg-[#E2E0E6] min-w-[8px]"></span>
                                <span class="inline-flex items-center gap-1 whitespace-nowrap">
                                    <svg class="shrink-0 opacity-80" fill="none" height="13" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" viewBox="0 0 24 24" width="13" aria-hidden="true">
                                        <path d="M9 11l3 3L22 4"></path>
                                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                                    </svg>
                                    <span>0 Minimum</span>
                                </span>
                                <span class="flex-1 h-px bg-[#E2E0E6] min-w-[8px]"></span>
                                <span class="inline-flex items-center gap-1 text-[#8C8A94] whitespace-nowrap">
                                    <svg class="shrink-0 opacity-80" fill="none" height="14" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" viewBox="0 0 24 24" width="14" aria-hidden="true">
                                        <path d="M3 6h11v10H3V6Zm11 4h4l3 3v3h-7v-6Z"></path>
                                        <circle cx="7.5" cy="17.5" r="1.75"></circle>
                                        <circle cx="17.5" cy="17.5" r="1.75"></circle>
                                    </svg>
                                    <span>Armada Mandiri</span>
                                </span>
                            </div>
                            <div class="flex items-center sm:items-end justify-between gap-3 mt-3">
                                <p class="font-body-sm text-[0.82rem] sm:text-[0.84rem] font-medium text-[#3A3840] leading-snug max-w-[66%] sm:max-w-[62%]">
                                    Melayani proyek BUMN, swasta, renovasi mandiri hingga industri berat Sultra.
                                </p>
                                <img alt="Unit Scaffolding Regina Al Barakah" class="w-[78px] h-[62px] sm:w-24 sm:h-[74px] object-contain mix-blend-multiply shrink-0 sm:-mb-1 sm:-mr-1" src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/image/products/mf17.jpg">
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- SEKAT PEMBATAS INDUSTRIAL -->
        <div class="w-full bg-[#111014] border-t-2 border-primary-container/80 border-b border-white/10 relative z-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5">
                <div class="grid grid-cols-2 lg:flex lg:items-center lg:justify-between gap-x-4 gap-y-2.5 text-[0.6875rem] sm:text-xs font-body-xs">
                    <!-- Kiri: Status Korporasi & Sertifikasi -->
                    <div class="col-span-2 sm:col-span-1 lg:col-span-auto flex flex-wrap items-center gap-x-4 gap-y-2 lg:gap-x-5">
                        <div class="inline-flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-status-ok shrink-0"></span>
                            <span class="font-semibold uppercase tracking-[0.11em] text-white whitespace-nowrap">Profil Korporasi Resmi</span>
                        </div>
                        <span class="hidden sm:inline-block w-px h-3.5 bg-white/15" aria-hidden="true"></span>
                        <div class="inline-flex items-center gap-1.5 text-[#A8A6B0]">
                            <svg class="text-primary-container shrink-0" fill="none" height="14" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" viewBox="0 0 24 24" width="14" aria-hidden="true">
                                <path d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6l7-3Z"></path>
                                <path d="M9.2 12.2l2 2 3.8-4"></path>
                            </svg>
                            <span class="font-medium uppercase tracking-[0.1em] whitespace-nowrap">Sertifikasi K3 &amp; Standar SNI</span>
                        </div>
                    </div>

                    <!-- Kanan: Logistik Regional -->
                    <div class="col-span-2 sm:col-span-1 lg:col-span-auto pt-2.5 sm:pt-0 border-t border-white/10 sm:border-t-0 flex items-center justify-between lg:justify-end gap-3">
                        <span class="inline-flex items-center gap-1.5 text-[#8C8A94] uppercase tracking-[0.12em] font-medium whitespace-nowrap">
                            <svg class="text-primary-container/80 shrink-0" fill="none" height="13" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" viewBox="0 0 24 24" width="13" aria-hidden="true">
                                <path d="M12 21s-6-5.3-6-10a6 6 0 1 1 12 0c0 4.7-6 10-6 10Z"></path>
                                <circle cx="12" cy="11" r="2"></circle>
                            </svg>
                            <span class="hidden xl:inline">Logistik Regional</span>
                            <span class="xl:hidden">Area Kirim</span>
                        </span>
                        <span class="text-primary-container font-semibold uppercase tracking-[0.12em] whitespace-nowrap">Bau-Bau · Buton · Muna</span>
                    </div>
                </div>
            </div>
        </div>

       <!-- 2. 4-METRIC TABULAR STRIP (Editorial Architectural Ledger) -->
        <section class="w-full bg-surface-container-lowest border-b border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-px bg-line border-x border-line">
                    <!-- Metrik 01 -->
                    <div class="group relative bg-surface-container-lowest hover:bg-surface-container-low/40 px-4 py-6 sm:px-7 sm:py-8 flex flex-col justify-between min-h-[164px] sm:min-h-[188px] transition-colors">
                        <span class="absolute top-0 inset-x-0 h-[2px] bg-transparent group-hover:bg-primary-container transition-colors" aria-hidden="true"></span>
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-[0.65rem] font-semibold uppercase tracking-[0.15em] text-text-muted">
                                <span class="text-primary mr-1">01</span>/ SEJAK 2021
                            </span>
                            <svg class="w-4 h-4 text-charcoal/50 group-hover:text-charcoal transition-colors shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewBox="0 0 24 24">
                                <rect height="16" rx="1.5" width="18" x="3" y="5"></rect>
                                <path d="M8 3v4M16 3v4M3 10h18"></path>
                                <path d="M8 14h4" stroke="#775a00"></path>
                            </svg>
                        </div>
                        <div class="my-4 sm:my-5 flex items-baseline gap-1.5">
                            <span class="font-headline-lg text-charcoal leading-none tracking-[0.01em]" style="font-size: clamp(2.35rem, 3.6vw, 3.35rem);">5+</span>
                            <span class="font-headline-sm text-[1.35rem] sm:text-[1.6rem] text-text-muted leading-none tracking-[0.04em]">THN</span>
                        </div>
                        <div class="border-t border-line/70 pt-3">
                            <div class="font-body-xs text-[0.78rem] sm:text-[0.82rem] font-semibold text-charcoal leading-snug">Berjalan Sejak 2021</div>
                            <div class="font-body-xs text-[0.7rem] text-text-muted leading-snug mt-0.5 hidden sm:block">Pionir layanan sewa Pulau Buton</div>
                        </div>
                    </div>

                    <!-- Metrik 02 -->
                    <div class="group relative bg-surface-container-lowest hover:bg-surface-container-low/40 px-4 py-6 sm:px-7 sm:py-8 flex flex-col justify-between min-h-[164px] sm:min-h-[188px] transition-colors">
                        <span class="absolute top-0 inset-x-0 h-[2px] bg-transparent group-hover:bg-primary-container transition-colors" aria-hidden="true"></span>
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-[0.65rem] font-semibold uppercase tracking-[0.15em] text-text-muted">
                                <span class="text-primary mr-1">02</span>/ MUTU SNI
                            </span>
                            <svg class="w-4 h-4 text-charcoal/50 group-hover:text-charcoal transition-colors shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewBox="0 0 24 24">
                                <path d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6l7-3Z"></path>
                                <path d="M9.2 12.2l2 2 3.8-4" stroke="#775a00" stroke-width="1.8"></path>
                            </svg>
                        </div>
                        <div class="my-4 sm:my-5 flex items-baseline gap-0.5">
                            <span class="font-headline-lg text-charcoal leading-none tracking-[0.01em]" style="font-size: clamp(2.35rem, 3.6vw, 3.35rem);">100</span>
                            <span class="font-headline-sm text-[1.5rem] sm:text-[1.8rem] text-primary leading-none">%</span>
                        </div>
                        <div class="border-t border-line/70 pt-3">
                            <div class="font-body-xs text-[0.78rem] sm:text-[0.82rem] font-semibold text-charcoal leading-snug">Beban Standar SNI</div>
                            <div class="font-body-xs text-[0.7rem] text-text-muted leading-snug mt-0.5 hidden sm:block">Pipa galvanis teruji kelayakan fisik</div>
                        </div>
                    </div>

                    <!-- Metrik 03 -->
                    <div class="group relative bg-surface-container-lowest hover:bg-surface-container-low/40 px-4 py-6 sm:px-7 sm:py-8 flex flex-col justify-between min-h-[164px] sm:min-h-[188px] transition-colors">
                        <span class="absolute top-0 inset-x-0 h-[2px] bg-transparent group-hover:bg-primary-container transition-colors" aria-hidden="true"></span>
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-[0.65rem] font-semibold uppercase tracking-[0.15em] text-text-muted">
                                <span class="text-primary mr-1">03</span>/ IN-STOCK
                            </span>
                            <svg class="w-4 h-4 text-charcoal/50 group-hover:text-charcoal transition-colors shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.6" viewBox="0 0 24 24">
                                <path d="M5 4v16M19 4v16M5 7h14M5 17h14"></path>
                                <path d="M5 7l14 10M19 7L5 17" stroke="#775a00"></path>
                            </svg>
                        </div>
                        <div class="my-4 sm:my-5 flex items-baseline gap-1.5">
                            <span class="font-headline-lg text-charcoal leading-none tracking-[0.01em]" style="font-size: clamp(2.35rem, 3.6vw, 3.35rem);">1.000+</span>
                            <span class="font-headline-sm text-[1.35rem] sm:text-[1.6rem] text-text-muted leading-none tracking-[0.04em]">SET</span>
                        </div>
                        <div class="border-t border-line/70 pt-3">
                            <div class="font-body-xs text-[0.78rem] sm:text-[0.82rem] font-semibold text-charcoal leading-snug">Unit Ready Stock</div>
                            <div class="font-body-xs text-[0.7rem] text-text-muted leading-snug mt-0.5 hidden sm:block">Stok langsung di yard Bau-Bau</div>
                        </div>
                    </div>

                    <!-- Metrik 04 -->
                    <div class="group relative bg-surface-container-lowest hover:bg-surface-container-low/40 px-4 py-6 sm:px-7 sm:py-8 flex flex-col justify-between min-h-[164px] sm:min-h-[188px] transition-colors">
                        <span class="absolute top-0 inset-x-0 h-[2px] bg-transparent group-hover:bg-status-ok transition-colors" aria-hidden="true"></span>
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-[0.65rem] font-semibold uppercase tracking-[0.15em] text-text-muted">
                                <span class="text-status-ok mr-1">04</span>/ ZERO ACCIDENT
                            </span>
                            <svg class="w-4 h-4 text-charcoal/50 group-hover:text-status-ok transition-colors shrink-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewBox="0 0 24 24">
                                <path d="M4 15a8 8 0 0 1 16 0v2H4v-2Z"></path>
                                <path d="M2 17h20v2H2v-2Z"></path>
                                <path d="M12 7v5" stroke="#2E9E5B" stroke-width="1.8"></path>
                            </svg>
                        </div>
                        <div class="my-4 sm:my-5 flex items-baseline gap-1.5">
                            <span class="font-headline-lg text-charcoal leading-none tracking-[0.01em]" style="font-size: clamp(2.35rem, 3.6vw, 3.35rem);">0</span>
                            <span class="font-headline-sm text-[1.35rem] sm:text-[1.6rem] text-status-ok leading-none tracking-[0.04em]">KASUS</span>
                        </div>
                        <div class="border-t border-line/70 pt-3">
                            <div class="font-body-xs text-[0.78rem] sm:text-[0.82rem] font-semibold text-charcoal leading-snug">Insiden Keselamatan</div>
                            <div class="font-body-xs text-[0.7rem] text-text-muted leading-snug mt-0.5 hidden sm:block">Inspeksi rutin standar K3 proyek</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    <!-- 3. PROFIL & SEJARAH PERUSAHAAN (Editorial Split) -->
        <section class="w-full bg-surface-container-lowest py-space-3xl scroll-mt-20" id="profil">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-2xl items-start">
                    <!-- Kolom Kiri: Photo Plate Editorial -->
                    <div class="lg:col-span-5 flex flex-col border border-line bg-surface-container-lowest">
                        <div class="relative w-full aspect-[4/3] bg-panel overflow-hidden">
                            <img class="w-full h-full object-cover" src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/image/general/kantor.jpg" alt="Yard Scaffolding Regina Al Barakah Bau-Bau">
                            <div class="absolute top-0 left-0 z-10 inline-flex items-center gap-2.5 bg-white/95 border-r border-b border-charcoal/12 pl-3 pr-3.5 py-2">
                                <span class="w-[3px] h-3 bg-primary-container shrink-0"></span>
                                <span class="font-mono text-[0.68rem] font-bold uppercase tracking-[0.14em] text-charcoal leading-none">EST. 2021</span>
                                <span class="text-charcoal/25 text-xs leading-none" aria-hidden="true">/</span>
                                <span class="font-mono text-[0.65rem] font-semibold uppercase tracking-[0.12em] text-text-muted leading-none">PIONIR BUTON</span>
                            </div>
                        </div>
                        <div class="border-t border-line bg-surface-container-low/60 px-4 py-2.5 flex items-center justify-between gap-2">
                            <div class="inline-flex items-center gap-2">
                                <svg class="text-primary shrink-0" fill="none" height="14" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" viewBox="0 0 24 24" width="14" aria-hidden="true">
                                    <path d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6l7-3Z"></path>
                                    <path d="M9.2 12.2l2 2 3.8-4"></path>
                                </svg>
                                <span class="font-mono text-[0.68rem] font-semibold uppercase tracking-[0.14em] text-charcoal">Material Aman &amp; Terstandarisasi</span>
                            </div>
                            <span class="font-mono text-[0.65rem] font-semibold uppercase tracking-[0.12em] text-text-muted shrink-0">SNI · K3</span>
                        </div>
                        <div class="grid grid-cols-2 divide-x divide-line border-t border-line bg-surface-container-lowest">
                            <div class="px-4 py-3">
                                <span class="block font-mono text-[0.625rem] uppercase tracking-[0.14em] text-text-muted">Yard Logistik</span>
                                <span class="block font-body-xs text-[0.8rem] font-semibold text-charcoal mt-0.5">Kota Bau-Bau, Sultra</span>
                            </div>
                            <div class="px-4 py-3">
                                <span class="block font-mono text-[0.625rem] uppercase tracking-[0.14em] text-text-muted">Referensi</span>
                                <span class="block font-mono text-[0.8rem] font-semibold text-charcoal tracking-wider mt-0.5">RAB-CORP</span>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Narasi & 2 Kartu Editorial -->
                    <div class="lg:col-span-7 flex flex-col gap-6">
                        <div class="border-b border-line pb-5">
                            <div class="flex items-center justify-between gap-4 mb-3">
                                <span class="font-mono text-[0.7rem] font-semibold uppercase tracking-[0.18em] text-primary">01 / PROFIL KORPORASI</span>
                                <span class="hidden sm:inline-block font-mono text-[0.68rem] uppercase tracking-[0.14em] text-text-muted">BAU-BAU · SULAWESI TENGGARA</span>
                            </div>
                            <h2 class="font-headline-lg text-charcoal uppercase leading-[0.95] tracking-[0.015em]" style="font-size: clamp(2.4rem, 4vw, 3.5rem);">SEJARAH &amp; KOMITMEN KAMI</h2>
                        </div>

                        <div class="flex flex-col gap-3.5 font-body-base text-[0.95rem] sm:text-body-base text-secondary leading-[1.7]">
                            <p>Berdiri tegak sejak tahun 2021 di Pulau Buton, <strong class="text-charcoal font-semibold">Regina Al Barakah Group</strong> mengawali misinya sebagai jawaban atas kebutuhan infrastruktur konstruksi yang aman, presisi, dan terjangkau di kawasan Sulawesi Tenggara. Kami menyadari bahwa integritas proyek besar maupun renovasi skala mandiri bertumpu langsung pada keselamatan kerja di ketinggian.</p>
                            <p>Dengan yard terpusat di Kota Bau-Bau, kami menyediakan material scaffolding pipa baja galvanis berkualitas tinggi yang melalui inspeksi teknis berlapis. Setiap pipa, kancing pengunci, dan tangga pijakan diuji ketahanan bebannya demi mematuhi standar Keselamatan dan Kesehatan Kerja (K3) serta SNI.</p>
                            <p>Kami bangga telah menjadi mitra tepercaya berbagai kontraktor BUMN, pengembang swasta lokal, hingga pembangunan perumahan masyarakat di Kepulauan Buton, Muna, dan sekitarnya tanpa membatasi kuota minimal pemesanan.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                            <div class="bg-surface-container-lowest border border-line border-t-2 border-t-charcoal p-5 flex flex-col gap-3 transition-colors hover:border-charcoal/30">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="w-9 h-9 border border-line bg-surface-container-low inline-flex items-center justify-center text-charcoal shrink-0" aria-hidden="true">
                                        <svg fill="none" height="17" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewBox="0 0 24 24" width="17">
                                            <rect height="16" rx="1.5" width="18" x="3" y="5"></rect>
                                            <path d="M8 3v4M16 3v4M3 10h18"></path>
                                            <path d="M8 14h4M8 17h7" stroke="#775a00"></path>
                                        </svg>
                                    </span>
                                    <span class="font-mono text-[0.65rem] font-semibold uppercase tracking-[0.14em] text-text-muted">SKEMA SEWA</span>
                                </div>
                                <div>
                                    <h3 class="font-headline-sm text-headline-sm text-charcoal uppercase tracking-[0.02em] leading-none">FLEKSIBEL &amp; ADAPTIF</h3>
                                    <p class="font-body-xs text-[0.82rem] text-secondary leading-relaxed mt-1.5">Layanan sewa harian, bulanan, hingga tahunan disesuaikan dengan kurva cashflow proyek Anda.</p>
                                </div>
                            </div>

                            <div class="bg-surface-container-lowest border border-line border-t-2 border-t-primary-container p-5 flex flex-col gap-3 transition-colors hover:border-charcoal/30">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="w-9 h-9 border border-line bg-surface-container-low inline-flex items-center justify-center text-charcoal shrink-0" aria-hidden="true">
                                        <svg fill="none" height="17" stroke="currentColor" stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.6" viewBox="0 0 24 24" width="17">
                                            <path d="M5 4v16M19 4v16M5 7h14M5 17h14"></path>
                                            <path d="M5 7l14 10M19 7L5 17" stroke="#775a00"></path>
                                        </svg>
                                    </span>
                                    <span class="font-mono text-[0.65rem] font-semibold uppercase tracking-[0.14em] text-text-muted">TANPA KUOTA</span>
                                </div>
                                <div>
                                    <h3 class="font-headline-sm text-headline-sm text-charcoal uppercase tracking-[0.02em] leading-none">0 MINIMUM ORDER</h3>
                                    <p class="font-body-xs text-[0.82rem] text-secondary leading-relaxed mt-1.5">Mendukung renovasi toko swadaya sampai kebutuhan ratusan set proyek gedung bertingkat.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. VISI & MISI KORPORASI -->
        <section class="w-full bg-charcoal text-surface py-space-3xl border-y border-line/10 scroll-mt-20" id="visi-misi">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-2xl">
                    <!-- Kolom Kiri: Visi & Metadata Target -->
                    <div class="lg:col-span-5 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-white/10 pb-space-xl lg:pb-0 lg:pr-space-2xl">
                        <div class="flex flex-col gap-3">
                            <span class="font-mono text-[0.7rem] font-semibold text-primary-container tracking-[0.2em] uppercase">02 / VISI PERUSAHAAN</span>
                            <p class="font-display-statement-mobile lg:font-display-hero text-headline-lg lg:text-headline-lg text-surface leading-[0.95] uppercase">MENJADI PENYEDIA LAYANAN PENYEWAAN &amp; MODUL SCAFFOLDING NOMOR SATU DI SULAWESI TENGGARA.</p>
                        </div>
                        <div class="mt-10 pt-5 border-t border-white/15 flex items-center justify-between gap-4">
                            <div class="flex items-start gap-3">
                                <span class="w-8 h-8 rounded-[3px] border border-white/15 bg-white/[0.04] text-primary-container inline-flex items-center justify-center shrink-0 mt-0.5" aria-hidden="true">
                                    <svg fill="none" height="15" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewBox="0 0 24 24" width="15">
                                        <circle cx="12" cy="12" r="9"></circle>
                                        <circle cx="12" cy="12" r="4"></circle>
                                        <path d="M12 3v3M12 18v3M3 12h3M18 12h3"></path>
                                    </svg>
                                </span>
                                <div class="flex flex-col">
                                    <span class="font-mono text-[0.65rem] uppercase tracking-[0.16em] text-white/45">TARGET PENCAPAIAN</span>
                                    <span class="font-body-sm text-[0.85rem] font-medium text-white/90 mt-0.5">Standar Industri Nasional 2026</span>
                                </div>
                            </div>
                            <span class="font-mono text-[0.68rem] font-semibold uppercase tracking-[0.14em] text-primary-container border border-primary-container/30 px-2.5 py-1 rounded-[2px] shrink-0">SNI · K3</span>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Misi Bernomor Editorial -->
                    <div class="lg:col-span-7 flex flex-col justify-center">
                        <div class="flex items-center justify-between pb-4 border-b border-white/15 mb-2">
                            <span class="font-mono text-[0.7rem] font-semibold text-primary-container tracking-[0.2em] uppercase">MISI KAMI</span>
                            <span class="font-mono text-[0.68rem] uppercase tracking-[0.14em] text-white/40">03 PILAR OPERASIONAL</span>
                        </div>
                        <div class="flex flex-col divide-y divide-white/10">
                            <div class="group py-6 flex items-start gap-4 sm:gap-6">
                                <span class="font-mono text-sm font-semibold text-primary-container/85 tracking-widest pt-1 w-7 shrink-0">01</span>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between gap-3">
                                        <h3 class="font-headline-sm text-[1.6rem] text-white uppercase tracking-[0.03em] leading-none group-hover:text-primary-container transition-colors">MUTU SNI</h3>
                                        <span class="w-8 h-8 rounded-[3px] border border-white/12 bg-white/[0.03] text-white/70 group-hover:border-primary-container/40 group-hover:text-primary-container inline-flex items-center justify-center shrink-0 transition-colors" aria-hidden="true">
                                            <svg fill="none" height="15" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewBox="0 0 24 24" width="15">
                                                <path d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6l7-3Z"></path>
                                                <path d="M9.2 12.2l2 2 3.8-4"></path>
                                            </svg>
                                        </span>
                                    </div>
                                    <p class="font-body-sm text-[0.9rem] text-white/70 mt-2 leading-relaxed max-w-xl">Menjamin kualitas pipa baja galvanis dan kelengkapan standar keselamatan K3 pada setiap unit perancah sebelum meninggalkan yard logistik.</p>
                                </div>
                            </div>

                            <div class="group py-6 flex items-start gap-4 sm:gap-6">
                                <span class="font-mono text-sm font-semibold text-primary-container/85 tracking-widest pt-1 w-7 shrink-0">02</span>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between gap-3">
                                        <h3 class="font-headline-sm text-[1.6rem] text-white uppercase tracking-[0.03em] leading-none group-hover:text-primary-container transition-colors">BIAYA TRANSPARAN</h3>
                                        <span class="w-8 h-8 rounded-[3px] border border-white/12 bg-white/[0.03] text-white/70 group-hover:border-primary-container/40 group-hover:text-primary-container inline-flex items-center justify-center shrink-0 transition-colors" aria-hidden="true">
                                            <svg fill="none" height="15" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewBox="0 0 24 24" width="15">
                                                <path d="M5 3h14v18l-3-2-4 2-4-2-3 2V3Z"></path>
                                                <path d="M9 8h6M9 12h6M9 16h3"></path>
                                            </svg>
                                        </span>
                                    </div>
                                    <p class="font-body-sm text-[0.9rem] text-white/70 mt-2 leading-relaxed max-w-xl">Skema harga sewa fleksibel dan jelas tanpa biaya tersembunyi untuk efisiensi anggaran kontraktor serta kepastian kalkulasi tender proyek.</p>
                                </div>
                            </div>

                            <div class="group py-6 flex items-start gap-4 sm:gap-6">
                                <span class="font-mono text-sm font-semibold text-primary-container/85 tracking-widest pt-1 w-7 shrink-0">03</span>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between gap-3">
                                        <h3 class="font-headline-sm text-[1.6rem] text-white uppercase tracking-[0.03em] leading-none group-hover:text-primary-container transition-colors">ARMADA MANDIRI</h3>
                                        <span class="w-8 h-8 rounded-[3px] border border-white/12 bg-white/[0.03] text-white/70 group-hover:border-primary-container/40 group-hover:text-primary-container inline-flex items-center justify-center shrink-0 transition-colors" aria-hidden="true">
                                            <svg fill="none" height="15" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewBox="0 0 24 24" width="15">
                                                <path d="M3 6h11v10H3V6Zm11 4h4l3 3v3h-7v-6Z"></path>
                                                <circle cx="7.5" cy="17.5" r="1.75"></circle>
                                                <circle cx="17.5" cy="17.5" r="1.75"></circle>
                                            </svg>
                                        </span>
                                    </div>
                                    <p class="font-body-sm text-[0.9rem] text-white/70 mt-2 leading-relaxed max-w-xl">Pengiriman dan penjemputan alat tepat waktu dengan armada logistik mandiri langsung ke lokasi tapak proyek di seluruh penjuru Sultra.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. 6 PRINSIP & NILAI UTAMA -->
        <section class="w-full bg-surface-container-lowest py-space-3xl scroll-mt-20" id="prinsip">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col mb-space-2xl">
                    <span class="font-label-eyebrow text-label-eyebrow text-text-muted tracking-[0.28em] uppercase">PANDUAN OPERASIONAL</span>
                    <h2 class="font-headline-lg text-headline-lg text-charcoal uppercase leading-none mt-1">6 PRINSIP &amp; NILAI UTAMA</h2>
                    <p class="font-body-base text-secondary max-w-2xl mt-2">Kompas integritas operasional kami dalam mendukung keselamatan setiap pekerja di atas struktur scaffolding kami.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 border border-line divide-y lg:divide-y-0 md:divide-x divide-line bg-surface-container-lowest">
                    <div class="p-space-xl flex flex-col justify-between min-h-[220px] hover:bg-surface-container-low transition-colors">
                        <div class="flex items-center justify-between">
                            <span class="font-headline-sm text-headline-sm text-primary-container">01</span>
                            <span class="font-label-eyebrow text-[0.6875rem] text-text-muted uppercase tracking-widest">K3 / SAFETY</span>
                        </div>
                        <div>
                            <h3 class="font-headline-sm text-headline-sm text-charcoal uppercase mb-2">KEAMANAN UTAMA</h3>
                            <p class="font-body-sm text-body-sm text-secondary leading-relaxed">Setiap komponen melalui inspeksi fisik rutin, uji ketebalan pipa galvanis, dan mekanisme penguncian presisi sebelum dimobilisasi.</p>
                        </div>
                    </div>

                    <div class="p-space-xl flex flex-col justify-between min-h-[220px] hover:bg-surface-container-low transition-colors">
                        <div class="flex items-center justify-between">
                            <span class="font-headline-sm text-headline-sm text-primary-container">02</span>
                            <span class="font-label-eyebrow text-[0.6875rem] text-text-muted uppercase tracking-widest">TRANSPARENCY</span>
                        </div>
                        <div>
                            <h3 class="font-headline-sm text-headline-sm text-charcoal uppercase mb-2">INTEGRITAS HARGA</h3>
                            <p class="font-body-sm text-body-sm text-secondary leading-relaxed">Transparansi penuh dalam penawaran SPH, skema sewa fleksibel, dan tanpa biaya tak terduga bagi mitra kerja.</p>
                        </div>
                    </div>

                    <div class="p-space-xl flex flex-col justify-between min-h-[220px] hover:bg-surface-container-low transition-colors">
                        <div class="flex items-center justify-between">
                            <span class="font-headline-sm text-headline-sm text-primary-container">03</span>
                            <span class="font-label-eyebrow text-[0.6875rem] text-text-muted uppercase tracking-widest">SPEED • REACH</span>
                        </div>
                        <div>
                            <h3 class="font-headline-sm text-headline-sm text-charcoal uppercase mb-2">EFISIENSI LOGISTIK</h3>
                            <p class="font-body-sm text-body-sm text-secondary leading-relaxed">Ketepatan jadwal distribusi armada darat dan penyeberangan laut untuk menjamin kelancaran timeline proyek Anda.</p>
                        </div>
                    </div>

                    <div class="p-space-xl flex flex-col justify-between min-h-[220px] border-t border-line hover:bg-surface-container-low transition-colors">
                        <div class="flex items-center justify-between">
                            <span class="font-headline-sm text-headline-sm text-primary-container">04</span>
                            <span class="font-label-eyebrow text-[0.6875rem] text-text-muted uppercase tracking-widest">SUPPLY CHAIN</span>
                        </div>
                        <div>
                            <h3 class="font-headline-sm text-headline-sm text-charcoal uppercase mb-2">STOK BERLANJUT</h3>
                            <p class="font-body-sm text-body-sm text-secondary leading-relaxed">Kapasitas ribuan set perancah siap pakai di yard Bau-Bau untuk menangani proyek skala kecil hingga skala besar.</p>
                        </div>
                    </div>

                    <div class="p-space-xl flex flex-col justify-between min-h-[220px] border-t border-line hover:bg-surface-container-low transition-colors">
                        <div class="flex items-center justify-between">
                            <span class="font-headline-sm text-headline-sm text-primary-container">05</span>
                            <span class="font-label-eyebrow text-[0.6875rem] text-text-muted uppercase tracking-widest">CONSULTANCY</span>
                        </div>
                        <div>
                            <h3 class="font-headline-sm text-headline-sm text-charcoal uppercase mb-2">FOKUS PELANGGAN</h3>
                            <p class="font-body-sm text-body-sm text-secondary leading-relaxed">Layanan konsultasi teknis dan perhitungan kubikasi kebutuhan set secara tanggap dan bebas biaya bagi kontraktor.</p>
                        </div>
                    </div>

                    <div class="p-space-xl flex flex-col justify-between min-h-[220px] border-t border-line hover:bg-surface-container-low transition-colors">
                        <div class="flex items-center justify-between">
                            <span class="font-headline-sm text-headline-sm text-primary-container">06</span>
                            <span class="font-label-eyebrow text-[0.6875rem] text-text-muted uppercase tracking-widest">EXCELLENCE</span>
                        </div>
                        <div>
                            <h3 class="font-headline-sm text-headline-sm text-charcoal uppercase mb-2">PROFESIONALISME</h3>
                            <p class="font-body-sm text-body-sm text-secondary leading-relaxed">Standar operasional ketat, dokumentasi kontrak resmi, dan dukungan teknis lapangan berpengalaman di industri berat.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. 4 KEUNGGULAN — "MENGAPA MEMILIH KAMI?" -->
        <section class="w-full bg-surface-container-low py-space-3xl border-t border-line scroll-mt-20" id="keunggulan">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-space-2xl gap-space-md">
                    <div>
                        <span class="font-label-eyebrow text-label-eyebrow text-text-muted tracking-[0.28em] uppercase">MENGAPA MEMILIH KAMI?</span>
                        <h2 class="font-headline-lg text-headline-lg text-charcoal uppercase leading-none mt-1">KEUNGGULAN &amp; STANDAR LAYANAN</h2>
                    </div>
                    <p class="font-body-sm text-secondary max-w-md">Standar operasional yang membedakan kami di industri konstruksi, fabrikasi, dan sipil Sulawesi Tenggara.</p>
                </div>

                <div class="flex flex-col border-y border-line bg-surface-container-lowest divide-y divide-line">
                    <div class="py-space-lg px-space-md lg:px-space-xl flex flex-col lg:flex-row items-start lg:items-center justify-between gap-space-md hover:bg-surface-container-low transition-colors group">
                        <div class="lg:w-1/4">
                            <h3 class="font-headline-md text-headline-md text-charcoal uppercase group-hover:text-primary transition-colors">KUALITAS TERJAMIN</h3>
                        </div>
                        <div class="lg:w-2/4">
                            <p class="font-body-base text-body-sm text-secondary">Inspeksi fisik ketat pada setiap sambungan pipa, kancing snap-pin, dan kunci pengaman guna menjamin stabilitas struktural mutlak.</p>
                        </div>
                        <div class="lg:w-1/4 flex lg:justify-end">
                            <div class="inline-flex items-center gap-3 pl-3.5 border-l-2 border-primary-container">
                                <svg class="text-charcoal/75 shrink-0" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewBox="0 0 24 24" width="16" aria-hidden="true">
                                    <path d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6l7-3Z"></path>
                                    <path d="M9.2 12.2l2 2 3.8-4"></path>
                                </svg>
                                <div class="flex flex-col">
                                    <span class="font-mono text-[0.72rem] font-semibold uppercase tracking-[0.14em] text-charcoal leading-none">SNI Certified</span>
                                    <span class="font-mono text-[0.6rem] uppercase tracking-[0.12em] text-text-muted mt-1 leading-none">Uji Fisik &amp; Beban</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="py-space-lg px-space-md lg:px-space-xl flex flex-col lg:flex-row items-start lg:items-center justify-between gap-space-md hover:bg-surface-container-low transition-colors group">
                        <div class="lg:w-1/4">
                            <h3 class="font-headline-md text-headline-md text-charcoal uppercase group-hover:text-primary transition-colors">FAST DELIVERY</h3>
                        </div>
                        <div class="lg:w-2/4">
                            <p class="font-body-base text-body-sm text-secondary">Armada angkut milik sendiri untuk respon pengiriman cepat ke lapangan tanpa perantara pihak ketiga.</p>
                        </div>
                        <div class="lg:w-1/4 flex lg:justify-end">
                            <div class="inline-flex items-center gap-3 pl-3.5 border-l-2 border-primary-container">
                                <svg class="text-charcoal/75 shrink-0" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewBox="0 0 24 24" width="16" aria-hidden="true">
                                    <path d="M3 6h11v10H3V6Zm11 4h4l3 3v3h-7v-6Z"></path>
                                    <circle cx="7.5" cy="17.5" r="1.75"></circle>
                                    <circle cx="17.5" cy="17.5" r="1.75"></circle>
                                </svg>
                                <div class="flex flex-col">
                                    <span class="font-mono text-[0.72rem] font-semibold uppercase tracking-[0.14em] text-charcoal leading-none">Armada Mandiri</span>
                                    <span class="font-mono text-[0.6rem] uppercase tracking-[0.12em] text-text-muted mt-1 leading-none">Tanpa Perantara</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="py-space-lg px-space-md lg:px-space-xl flex flex-col lg:flex-row items-start lg:items-center justify-between gap-space-md hover:bg-surface-container-low transition-colors group">
                        <div class="lg:w-1/4">
                            <h3 class="font-headline-md text-headline-md text-charcoal uppercase group-hover:text-primary transition-colors">HARGA FLEKSIBEL</h3>
                        </div>
                        <div class="lg:w-2/4">
                            <p class="font-body-base text-body-sm text-secondary">Pilihan sewa harian, mingguan, bulanan, hingga kontrak proyek resmi jangka panjang dengan efisiensi terukur.</p>
                        </div>
                        <div class="lg:w-1/4 flex lg:justify-end">
                            <div class="inline-flex items-center gap-3 pl-3.5 border-l-2 border-primary-container">
                                <svg class="text-charcoal/75 shrink-0" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewBox="0 0 24 24" width="16" aria-hidden="true">
                                    <rect height="16" rx="1" width="16" x="4" y="4"></rect>
                                    <path d="M4 10h16M10 10v10"></path>
                                </svg>
                                <div class="flex flex-col">
                                    <span class="font-mono text-[0.72rem] font-semibold uppercase tracking-[0.14em] text-charcoal leading-none">Hemat Terukur</span>
                                    <span class="font-mono text-[0.6rem] uppercase tracking-[0.12em] text-text-muted mt-1 leading-none">Skema Fleksibel</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="py-space-lg px-space-md lg:px-space-xl flex flex-col lg:flex-row items-start lg:items-center justify-between gap-space-md hover:bg-surface-container-low transition-colors group">
                        <div class="lg:w-1/4">
                            <h3 class="font-headline-md text-headline-md text-charcoal uppercase group-hover:text-primary transition-colors">SUPPORT TEKNIS</h3>
                        </div>
                        <div class="lg:w-2/4">
                            <p class="font-body-base text-body-sm text-secondary">Bantuan hitung estimasi kebutuhan set scaffolding dan konsultasi teknis gratis bersama tim ahli lapangan kami.</p>
                        </div>
                        <div class="lg:w-1/4 flex lg:justify-end">
                            <div class="inline-flex items-center gap-3 pl-3.5 border-l-2 border-primary-container">
                                <svg class="text-charcoal/75 shrink-0" fill="none" height="16" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewBox="0 0 24 24" width="16" aria-hidden="true">
                                    <path d="M4 5h16v11H8l-4 4V5Z"></path>
                                    <path d="M8 10h8M8 13h5"></path>
                                </svg>
                                <div class="flex flex-col">
                                    <span class="font-mono text-[0.72rem] font-semibold uppercase tracking-[0.14em] text-charcoal leading-none">Konsultasi Gratis</span>
                                    <span class="font-mono text-[0.6rem] uppercase tracking-[0.12em] text-text-muted mt-1 leading-none">Tim Ahli Lapangan</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </section>

        <!-- 8. CLOSING ARCHITECTURAL CTA BAND -->
        <section class="w-full bg-surface-container-lowest py-space-3xl">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col items-center text-center">
                <div class="w-12 h-1 bg-primary-container mb-space-md"></div>
                <h2 class="font-headline-lg text-headline-lg text-charcoal uppercase leading-tight max-w-3xl">SIAP BERKOLABORASI UNTUK PROYEK ANDA?</h2>
                <p class="font-body-base text-lead text-secondary max-w-xl mt-space-xs mb-space-xl">Konsultasikan kebutuhan perancah baja aman dan efisien bersama tim teknis Regina Al Barakah Group sekarang.</p>
                <div class="flex flex-wrap items-center justify-center gap-space-md">
                    <a class="inline-flex items-center gap-space-xs px-space-xl py-space-md rounded-full bg-primary-container text-charcoal font-label-btn text-label-btn hover:bg-yellow-hover transition-transform hover:scale-105 shadow-[0_12px_32px_rgba(243,194,67,0.3)]" href="https://wa.me/6281242207221?text=Halo%20Regina%20Al%20Barakah,%20mohon%20penawaran%20harga%20scaffolding" rel="noopener noreferrer" target="_blank">
                        <span class="material-symbols-outlined text-[20px]">chat</span>
                        <span>Konsultasi Sewa (Admin 1)</span>
                    </a>
                    <a class="inline-flex items-center gap-space-xs px-space-xl py-space-md rounded-full bg-charcoal text-surface-container-lowest hover:bg-black font-label-btn text-label-btn transition-colors" href="product.php#katalog">
                        <span class="material-symbols-outlined text-[20px]">construction</span>
                        <span>Lihat Katalog Produk</span>
                    </a>
                </div>
            </div>
        </section>

    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>