<?php
$pageTitle   = 'Tentang Kami — Regina Al Barakah Group | Sewa Scaffolding Sultra';
$pageCss     = 'about.css';
$pageJs      = 'about.js';
$useTailwind = true;
$bodyClass   = 'bg-surface font-body-base text-body-base text-on-surface antialiased selection:bg-primary-container selection:text-on-primary-fixed';

require_once __DIR__ . '/../includes/header.php';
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

        <!-- 2. 4-METRIC TABULAR STRIP (Hairline Architectural Grid) -->
        <section class="w-full bg-surface-container-lowest border-b border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-line py-2">
                    <div class="py-8 px-4 sm:px-6 flex flex-col justify-between group hover:bg-surface-container-low/50 transition-colors">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 rounded-sm bg-surface-container-low border border-line flex items-center justify-center text-charcoal group-hover:border-primary-container transition-colors">
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" viewBox="0 0 24 24">
                                    <rect height="18" rx="2" width="18" x="3" y="4"></rect>
                                    <line x1="16" x2="16" y1="2" y2="6"></line>
                                    <line x1="8" x2="8" y1="2" y2="6"></line>
                                    <line x1="3" x2="21" y1="10" y2="10"></line>
                                    <path d="M8 14h.01M12 14h.01M16 14h.01M8 17h.01M12 17h.01" stroke="#F3C243" stroke-width="2"></path>
                                </svg>
                            </div>
                            <span class="font-mono text-[0.6875rem] font-semibold text-text-muted tracking-widest uppercase">SEJAK 2021</span>
                        </div>
                        <div>
                            <div class="font-display-hero text-headline-lg lg:text-metric-stat text-charcoal leading-none tracking-tight">5+ THN</div>
                            <div class="flex items-center gap-1.5 mt-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary-container"></span>
                                <span class="font-body-sm text-body-xs font-semibold text-text-muted uppercase tracking-wider">Berjalan Sejak 2021</span>
                            </div>
                        </div>
                    </div>

                    <div class="py-8 px-4 sm:px-6 flex flex-col justify-between group hover:bg-surface-container-low/50 transition-colors">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 rounded-sm bg-surface-container-low border border-line flex items-center justify-center text-charcoal group-hover:border-primary-container transition-colors">
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path d="M12 2l7 4v6c0 5-3.5 9.5-7 10-3.5-.5-7-5-7-10V6l7-4z"></path>
                                    <path d="m9 12 2 2 4-4" stroke="#F3C243" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                                </svg>
                            </div>
                            <span class="font-mono text-[0.6875rem] font-semibold text-primary-container tracking-widest uppercase bg-charcoal px-2 py-0.5 rounded-[2px]">MUTU SNI</span>
                        </div>
                        <div>
                            <div class="font-display-hero text-headline-lg lg:text-metric-stat text-primary-container leading-none tracking-tight">100%</div>
                            <div class="flex items-center gap-1.5 mt-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary-container"></span>
                                <span class="font-body-sm text-body-xs font-semibold text-text-muted uppercase tracking-wider">Beban Standar SNI</span>
                            </div>
                        </div>
                    </div>

                    <div class="py-8 px-4 sm:px-6 flex flex-col justify-between group hover:bg-surface-container-low/50 transition-colors">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 rounded-sm bg-surface-container-low border border-line flex items-center justify-center text-charcoal group-hover:border-primary-container transition-colors">
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" viewBox="0 0 24 24">
                                    <rect height="18" rx="1" width="16" x="4" y="3"></rect>
                                    <line x1="4" x2="20" y1="9" y2="9"></line>
                                    <line x1="4" x2="20" y1="15" y2="15"></line>
                                    <line stroke="#F3C243" stroke-width="1.5" x1="4" x2="20" y1="3" y2="21"></line>
                                    <line stroke="#F3C243" stroke-width="1.5" x1="20" x2="4" y1="3" y2="21"></line>
                                </svg>
                            </div>
                            <span class="font-mono text-[0.6875rem] font-semibold text-text-muted tracking-widest uppercase">IN-STOCK READY</span>
                        </div>
                        <div>
                            <div class="font-display-hero text-headline-lg lg:text-metric-stat text-charcoal leading-none tracking-tight">1.000+ SET</div>
                            <div class="flex items-center gap-1.5 mt-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary-container"></span>
                                <span class="font-body-sm text-body-xs font-semibold text-text-muted uppercase tracking-wider">Unit Ready Stock</span>
                            </div>
                        </div>
                    </div>

                    <div class="py-8 px-4 sm:px-6 flex flex-col justify-between group hover:bg-surface-container-low/50 transition-colors">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 rounded-sm bg-surface-container-low border border-line flex items-center justify-center text-charcoal group-hover:border-status-ok transition-colors">
                                <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path d="M12 3a9 9 0 0 0-9 9v4a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-4a9 9 0 0 0-9-9z"></path>
                                    <path d="M2 18h20v2a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1v-2z" fill="#1B191E"></path>
                                    <path d="M12 3v5" stroke="#2E9E5B" stroke-width="2"></path>
                                </svg>
                            </div>
                            <span class="font-mono text-[0.6875rem] font-semibold text-status-ok tracking-widest uppercase bg-status-ok/10 px-2 py-0.5 rounded-[2px]">ZERO ACCIDENT</span>
                        </div>
                        <div>
                            <div class="font-display-hero text-headline-lg lg:text-metric-stat text-status-ok leading-none tracking-tight">0 KASUS</div>
                            <div class="flex items-center gap-1.5 mt-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-status-ok"></span>
                                <span class="font-body-sm text-body-xs font-semibold text-text-muted uppercase tracking-wider">Insiden Keselamatan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. PROFIL & SEJARAH PERUSAHAAN (Editorial Split) -->
        <section class="w-full bg-surface-container-lowest py-space-3xl scroll-mt-20" id="profil">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-2xl items-center">
                    <div class="lg:col-span-5 flex flex-col">
                        <div class="relative w-full aspect-[4/3] bg-panel rounded-[2px] overflow-hidden">
                            <img class="w-full h-full object-cover grayscale contrast-125" data-alt="Pristine heavy equipment industrial storage yard with neatly stacked galvanized steel scaffolding main frames, joint pins, and cross braces under bright daylight, Bau-Bau Sulawesi Tenggara." src="https://lh3.googleusercontent.com/aida-public/AB6AXuAJw9dzXH8DefFJPWjmHdeCXhkP0gAGBDbw2eCvudve69UuUeXpHNl0xkmdqV1So55PNE5tpV1WJU-_GGq-aKMiEGczQhtK8zNF4J-lsTxIewXVEgd3efqvYflmu5fWe8BPhZafdZ81QJcEiZmWKF9Ya0esVlRogYlmNf3Z69MKdsOxioxlZXzc061m5mxw-aorhVOPkih83R8deGVYGr7kE5u6ooB8Di-gSf27OzDk" alt="Yard Scaffolding Regina Al Barakah Bau-Bau">
                            <div class="absolute top-3 left-3 bg-charcoal/90 text-surface px-3 py-1 font-label-eyebrow text-body-xs uppercase tracking-widest rounded-[2px]">Est. 2021 • Pionir Buton</div>
                            <div class="absolute bottom-0 inset-x-0 bg-charcoal text-surface px-space-md py-space-xs flex items-center justify-between">
                                <span class="font-label-eyebrow text-[0.75rem] tracking-[0.2em] uppercase text-primary-container">MATERIAL AMAN &amp; TERSTANDARISASI</span>
                                <span class="material-symbols-outlined text-primary-container text-sm">lock</span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center pt-2 px-1 text-text-muted font-body-xs">
                            <span>Logistics Yard: Kota Bau-Bau</span>
                            <span>Ref: PT-RAB-CORP</span>
                        </div>
                    </div>

                    <div class="lg:col-span-7 flex flex-col gap-space-md">
                        <div class="flex items-center gap-space-xs">
                            <span class="w-8 h-[2px] bg-primary-container"></span>
                            <span class="font-label-eyebrow text-label-eyebrow text-text-muted tracking-[0.28em] uppercase">PROFIL KORPORASI</span>
                        </div>
                        <h2 class="font-headline-lg text-headline-lg text-charcoal leading-none uppercase">SEJARAH &amp; KOMITMEN KAMI</h2>
                        <div class="flex flex-col gap-space-sm font-body-base text-body-base text-secondary leading-relaxed">
                            <p>Berdiri tegak sejak tahun 2021 di Pulau Buton, <strong class="text-charcoal font-semibold">Regina Al Barakah Group</strong> mengawali misinya sebagai jawaban atas kebutuhan infrastruktur konstruksi yang aman, presisi, dan terjangkau di kawasan Sulawesi Tenggara. Kami menyadari bahwa integritas proyek besar maupun renovasi skala mandiri bertumpu langsung pada keselamatan kerja di ketinggian.</p>
                            <p>Dengan yard terpusat di Kota Bau-Bau, kami menyediakan material scaffolding pipa baja galvanis berkualitas tinggi yang melalui inspeksi teknis berlapis. Setiap pipa, kancing pengunci, dan tangga pijakan diuji ketahanan bebannya demi mematuhi standar Keselamatan dan Kesehatan Kerja (K3) serta SNI.</p>
                            <p>Kami bangga telah menjadi mitra tepercaya berbagai kontraktor BUMN, pengembang swasta lokal, hingga pembangunan perumahan masyarakat di Kepulauan Buton, Muna, dan sekitarnya tanpa membatasi kuota minimal pemesanan.</p>
                        </div>
                        <div class="grid grid-cols-2 gap-space-md pt-space-xs">
                            <div class="p-space-md bg-surface-container-low rounded-[2px]">
                                <span class="font-headline-sm text-headline-sm text-charcoal block leading-none">FLEKSIBEL &amp; ADAPTIF</span>
                                <span class="font-body-xs text-body-xs text-secondary mt-1 block">Layanan sewa harian, bulanan, hingga tahunan disesuaikan dengan kurva cashflow proyek Anda.</span>
                            </div>
                            <div class="p-space-md bg-surface-container-low rounded-[2px]">
                                <span class="font-headline-sm text-headline-sm text-charcoal block leading-none">0 MINIMUM ORDER</span>
                                <span class="font-body-xs text-body-xs text-secondary mt-1 block">Mendukung renovasi toko swadaya sampai kebutuhan ratusan set proyek gedung bertingkat.</span>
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
                    <div class="lg:col-span-5 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-surface/10 pb-space-xl lg:pb-0 lg:pr-space-2xl">
                        <div class="flex flex-col gap-space-sm">
                            <span class="font-label-eyebrow text-label-eyebrow text-primary-container tracking-[0.28em] uppercase">VISI PERUSAHAAN</span>
                            <p class="font-display-statement-mobile lg:font-display-hero text-headline-lg lg:text-headline-lg text-surface leading-[0.95] uppercase">MENJADI PENYEDIA LAYANAN PENYEWAAN &amp; MODUL SCAFFOLDING NOMOR SATU DI SULAWESI TENGGARA.</p>
                        </div>
                        <div class="pt-space-xl flex items-center gap-space-xs text-surface/50 font-body-xs">
                            <span class="w-2 h-2 rounded-full bg-status-ok"></span>
                            <span>Target Pencapaian • Standar Industri Nasional 2026</span>
                        </div>
                    </div>

                    <div class="lg:col-span-7 flex flex-col justify-center">
                        <span class="font-label-eyebrow text-label-eyebrow text-primary-container tracking-[0.28em] uppercase mb-space-md block">MISI KAMI</span>
                        <div class="flex flex-col divide-y divide-surface/10">
                            <div class="py-space-md flex items-start gap-space-md">
                                <div class="w-6 h-6 rounded-[2px] bg-primary-container text-charcoal flex items-center justify-center shrink-0 mt-1">
                                    <span class="material-symbols-outlined text-[16px] font-bold">check</span>
                                </div>
                                <div class="flex flex-col">
                                    <h3 class="font-headline-sm text-headline-sm text-surface uppercase leading-none">MUTU SNI</h3>
                                    <p class="font-body-base text-body-sm text-surface/75 mt-1 leading-relaxed">Menjamin kualitas pipa baja galvanis dan kelengkapan standar keselamatan K3 pada setiap unit perancah sebelum meninggalkan yard logistik.</p>
                                </div>
                            </div>
                            <div class="py-space-md flex items-start gap-space-md">
                                <div class="w-6 h-6 rounded-[2px] bg-primary-container text-charcoal flex items-center justify-center shrink-0 mt-1">
                                    <span class="material-symbols-outlined text-[16px] font-bold">check</span>
                                </div>
                                <div class="flex flex-col">
                                    <h3 class="font-headline-sm text-headline-sm text-surface uppercase leading-none">BIAYA TRANSPARAN</h3>
                                    <p class="font-body-base text-body-sm text-surface/75 mt-1 leading-relaxed">Skema harga sewa fleksibel dan jelas tanpa biaya tersembunyi untuk efisiensi anggaran kontraktor serta kepastian kalkulasi tender proyek.</p>
                                </div>
                            </div>
                            <div class="py-space-md flex items-start gap-space-md">
                                <div class="w-6 h-6 rounded-[2px] bg-primary-container text-charcoal flex items-center justify-center shrink-0 mt-1">
                                    <span class="material-symbols-outlined text-[16px] font-bold">check</span>
                                </div>
                                <div class="flex flex-col">
                                    <h3 class="font-headline-sm text-headline-sm text-surface uppercase leading-none">ARMADA MANDIRI</h3>
                                    <p class="font-body-base text-body-sm text-surface/75 mt-1 leading-relaxed">Pengiriman dan penjemputan alat tepat waktu dengan armada logistik mandiri langsung ke lokasi tapak proyek di seluruh penjuru Sultra.</p>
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
                            <span class="px-space-md py-1 bg-charcoal text-surface font-label-eyebrow text-[0.75rem] uppercase tracking-widest rounded-full">SNI Certified</span>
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
                            <span class="px-space-md py-1 bg-charcoal text-surface font-label-eyebrow text-[0.75rem] uppercase tracking-widest rounded-full">Armada Mandiri</span>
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
                            <span class="px-space-md py-1 bg-charcoal text-surface font-label-eyebrow text-[0.75rem] uppercase tracking-widest rounded-full">Hemat Terukur</span>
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
                            <span class="px-space-md py-1 bg-charcoal text-surface font-label-eyebrow text-[0.75rem] uppercase tracking-widest rounded-full">Konsultasi Gratis</span>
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