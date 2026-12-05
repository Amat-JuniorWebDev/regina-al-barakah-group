<?php
$pageTitle   = 'Kontak Kami — Regina Al Barakah Group | Sewa Scaffolding Sultra';
$pageCss     = 'contact.css';
$pageJs      = 'contact.js';
$useTailwind = true;
$bodyClass   = 'bg-surface font-body-base text-body-base text-on-surface antialiased selection:bg-primary-container selection:text-on-primary-fixed';

require_once __DIR__ . '/../includes/header.php';
?>

<main class="w-full pt-16 bg-surface min-h-screen">
    <div class="flex flex-col w-full">

        <!-- 1. ARCHITECTURAL CONTACT HERO (SERAGAM DENGAN BERANDA, PRODUK & TENTANG KAMI) -->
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
                        <span class="font-body-xs text-[0.68rem] font-bold uppercase tracking-[0.14em] text-primary-container">KONTAK KAMI · RESPON CEPAT &lt; 15 MENIT</span>
                    </div>
                    <h1 class="font-headline-lg text-headline-lg text-charcoal tracking-wide uppercase leading-[0.98]" style="font-size: clamp(2.5rem, 5.2vw, 4.35rem);">HUBUNGI SEWA SCAFFOLDING TERPERCAYA</h1>
                    <p class="font-body-base text-[0.94rem] sm:text-body-base text-charcoal/85 leading-relaxed max-w-2xl font-medium">Hubungi tim admin &amp; logistik resmi Regina Al Barakah Group untuk permohonan Surat Penawaran Harga (SPH), cek ketersediaan stok gudang Bau-Bau, dan jadwal mobilisasi proyek.</p>
                </div>

                <!-- Action Bar & 3-Card Asymmetric Bento Strip (Sejajar Penuh Desktop & Mobile) -->
                <div class="flex flex-col gap-3.5">
                    <!-- Baris Tombol Utama + Quick-Jump Dock -->
                    <div class="flex flex-col lg:flex-row lg:items-stretch lg:justify-between gap-2.5 lg:gap-3.5">
                        <!-- Tombol Split-Cap (Seragam dengan Beranda, Produk & Tentang Kami) -->
                        <a class="group inline-flex items-center justify-between gap-4 w-full lg:w-auto h-[46px] lg:h-[44px] pl-5 pr-1.5 bg-primary-container hover:bg-yellow-hover text-[#17151A] rounded-[7px] border border-[#17151A]/15 shadow-[0_10px_24px_rgba(23,21,26,0.16)] transition-all hover:-translate-y-0.5 shrink-0" href="#channels">
                            <span class="font-body-xs text-[0.8125rem] font-bold uppercase tracking-[0.06em] leading-none">Lihat Saluran Kontak</span>
                            <span class="w-[34px] h-[34px] rounded-[5px] bg-[#17151A] text-primary-container inline-flex items-center justify-center shrink-0">
                                <svg class="transition-transform duration-200 group-hover:translate-y-0.5" fill="none" height="14" stroke="currentColor" stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" viewBox="0 0 24 24" width="14" aria-hidden="true">
                                    <path d="M12 5v14M6 13l6 6 6-6"></path>
                                </svg>
                            </span>
                        </a>

                        <!-- Dock 4 Pintasan Saluran Kontak (Grid 2x2 di Mobile, 1 Baris Rapi di Desktop) -->
                        <nav aria-label="Pintasan Saluran Kontak" class="grid grid-cols-2 lg:flex lg:items-center gap-px bg-[#17151A]/12 border border-[#17151A]/12 rounded-[7px] overflow-hidden shadow-[0_10px_24px_rgba(10,10,10,0.08)]">
                            <a class="group bg-white/95 hover:bg-[#17151A] text-[#17151A] hover:text-white px-3.5 lg:px-4 h-[42px] lg:h-[44px] inline-flex items-center justify-between lg:justify-center gap-2 transition-colors" href="#admin-sewa">
                                <span class="font-body-xs text-[0.78rem] font-semibold whitespace-nowrap">Admin 1 (Sewa)</span>
                                <span class="font-mono text-[0.65rem] font-semibold text-[#8C8A94] group-hover:text-primary-container">01</span>
                            </a>
                            <a class="group bg-white/95 hover:bg-[#17151A] text-[#17151A] hover:text-white px-3.5 lg:px-4 h-[42px] lg:h-[44px] inline-flex items-center justify-between lg:justify-center gap-2 transition-colors" href="#admin-teknis">
                                <span class="font-body-xs text-[0.78rem] font-semibold whitespace-nowrap">Admin 2 (Teknis)</span>
                                <span class="font-mono text-[0.65rem] font-semibold text-[#8C8A94] group-hover:text-primary-container">02</span>
                            </a>
                            <a class="group bg-white/95 hover:bg-[#17151A] text-[#17151A] hover:text-white px-3.5 lg:px-4 h-[42px] lg:h-[44px] inline-flex items-center justify-between lg:justify-center gap-2 transition-colors" href="#lokasi-yard">
                                <span class="font-body-xs text-[0.78rem] font-semibold whitespace-nowrap">Lokasi Yard</span>
                                <span class="font-mono text-[0.65rem] font-semibold text-[#8C8A94] group-hover:text-primary-container">03</span>
                            </a>
                            <a class="group bg-white/95 hover:bg-[#17151A] text-[#17151A] hover:text-white px-3.5 lg:px-4 h-[42px] lg:h-[44px] inline-flex items-center justify-between lg:justify-center gap-2 transition-colors" href="#form-wa">
                                <span class="font-body-xs text-[0.78rem] font-semibold whitespace-nowrap">Formulir WA</span>
                                <span class="font-mono text-[0.65rem] font-semibold text-[#8C8A94] group-hover:text-primary-container">04</span>
                            </a>
                        </nav>
                    </div>

                    <!-- 3-Card Asymmetric Bento Strip (Ikon Arsitektural Seragam dengan Beranda, Produk & Tentang Kami) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-3 lg:gap-3.5 items-stretch">
                        <!-- Kartu 1: Jangkar Gelap -->
                        <a class="group lg:col-span-3 bg-[#17151A] text-white rounded-[10px] p-4 sm:p-5 border border-white/10 hover:border-primary-container/55 shadow-[0_14px_32px_rgba(10,10,10,0.24)] flex flex-col justify-between min-h-[138px] lg:min-h-[148px] transition-all hover:-translate-y-0.5" href="#admin-sewa">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <div class="font-headline-lg text-white leading-[0.92] tracking-wide" style="font-size: 2.6rem;">&lt; 15 MNT</div>
                                    <div class="font-body-xs text-[0.8125rem] text-[#D1D0D4] font-medium mt-1">Respon Admin &amp; Penawaran SPH</div>
                                </div>
                                <span class="w-9 h-9 rounded-[7px] bg-white/[0.05] border border-white/12 group-hover:border-primary-container/50 group-hover:bg-primary-container/10 text-primary-container inline-flex items-center justify-center shrink-0 transition-colors" aria-hidden="true">
                                    <svg fill="none" height="18" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewBox="0 0 24 24" width="18">
                                        <circle cx="12" cy="12" r="9"></circle>
                                        <path d="M12 7v5l3 2"></path>
                                    </svg>
                                </span>
                            </div>
                            <div class="flex items-center gap-2 mt-4 font-body-xs text-[0.72rem] text-[#A09EA6] leading-snug">
                                <svg class="text-primary-container shrink-0" fill="none" height="13" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" viewBox="0 0 24 24" width="13" aria-hidden="true">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92Z"></path>
                                </svg>
                                <span>Layanan darurat proyek siaga 24 jam</span>
                            </div>
                        </a>

                        <!-- Kartu 2: Putih Jalur Layanan Resmi -->
                        <a class="group lg:col-span-4 bg-white text-[#17151A] rounded-[10px] p-4 sm:p-5 border border-[#17151A]/10 hover:border-[#17151A]/25 shadow-[0_14px_32px_rgba(10,10,10,0.14)] flex flex-col justify-between min-h-[138px] lg:min-h-[148px] transition-all hover:-translate-y-0.5" href="#channels">
                            <div class="flex items-start justify-between gap-3">
                                <div class="font-body-base text-[0.94rem] font-semibold leading-snug text-[#17151A]">
                                    Saluran resmi sewa &amp;<br>koordinasi teknis proyek:
                                </div>
                                <span class="w-9 h-9 rounded-[7px] bg-[#F5F5F7] border border-[#17151A]/12 group-hover:border-[#17151A]/25 group-hover:bg-[#EFEFF2] text-[#17151A] inline-flex items-center justify-center shrink-0 transition-colors" aria-hidden="true">
                                    <svg fill="none" height="18" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" viewBox="0 0 24 24" width="18">
                                        <path d="M12 3l7 3v5c0 4.5-3 8.2-7 10-4-1.8-7-5.5-7-10V6l7-3Z"></path>
                                        <path d="M9.2 12.2l2 2 3.8-4" stroke="#B8820E" stroke-width="1.8"></path>
                                    </svg>
                                </span>
                            </div>
                            <div class="flex flex-wrap items-center gap-1.5 mt-4 font-body-xs text-[0.75rem] font-semibold text-[#3A3840]">
                                <span>Admin 1 Sewa</span>
                                <span class="text-primary-container font-bold">•</span>
                                <span>Admin 2 Teknis</span>
                                <span class="text-primary-container font-bold">•</span>
                                <span>SPH Resmi</span>
                                <span class="text-primary-container font-bold">•</span>
                                <span>Gratis</span>
                            </div>
                        </a>

                        <!-- Kartu 3: Putih Alur Pemesanan & Yard Bau-Bau -->
                        <a class="group md:col-span-2 lg:col-span-5 bg-white text-[#17151A] rounded-[10px] p-4 sm:p-5 border border-[#17151A]/10 hover:border-[#17151A]/25 shadow-[0_14px_32px_rgba(10,10,10,0.14)] flex flex-col justify-between min-h-[138px] lg:min-h-[148px] overflow-hidden transition-all hover:-translate-y-0.5" href="#form-wa">
                            <div class="flex items-center gap-1.5 sm:gap-2 font-body-xs text-[0.6875rem] sm:text-[0.75rem] font-semibold text-[#4A4852]">
                                <span class="inline-flex items-center gap-1 text-[#B8820E] font-bold whitespace-nowrap">
                                    <svg class="shrink-0" fill="none" height="13" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" viewBox="0 0 24 24" width="13" aria-hidden="true">
                                        <path d="M4 5h16v11H8l-4 4V5Z"></path>
                                    </svg>
                                    <span>Isi Form</span>
                                </span>
                                <span class="flex-1 h-px bg-[#E2E0E6] min-w-[8px]"></span>
                                <span class="inline-flex items-center gap-1 whitespace-nowrap">
                                    <svg class="shrink-0 opacity-80" fill="none" height="13" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" viewBox="0 0 24 24" width="13" aria-hidden="true">
                                        <rect height="16" rx="1" width="16" x="4" y="4"></rect>
                                        <path d="M4 10h16M10 10v10"></path>
                                    </svg>
                                    <span>Estimasi WA</span>
                                </span>
                                <span class="flex-1 h-px bg-[#E2E0E6] min-w-[8px]"></span>
                                <span class="inline-flex items-center gap-1 text-[#8C8A94] whitespace-nowrap">
                                    <svg class="shrink-0 opacity-80" fill="none" height="14" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" viewBox="0 0 24 24" width="14" aria-hidden="true">
                                        <path d="M3 6h11v10H3V6Zm11 4h4l3 3v3h-7v-6Z"></path>
                                        <circle cx="7.5" cy="17.5" r="1.75"></circle>
                                        <circle cx="17.5" cy="17.5" r="1.75"></circle>
                                    </svg>
                                    <span>Kirim Armada</span>
                                </span>
                            </div>
                            <div class="flex items-center sm:items-end justify-between gap-3 mt-3">
                                <p class="font-body-sm text-[0.82rem] sm:text-[0.84rem] font-medium text-[#3A3840] leading-snug max-w-[66%] sm:max-w-[62%]">
                                    Kirim rincian kebutuhan alat via formulir instan langsung ke WhatsApp Admin 1.
                                </p>
                                <img alt="Unit Scaffolding Regina Al Barakah" class="w-[78px] h-[62px] sm:w-24 sm:h-[74px] object-contain mix-blend-multiply shrink-0 sm:-mb-1 sm:-mr-1" src="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>/assets/image/products/mf17.jpg">
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. SEKAT PEMBATAS INDUSTRIAL -->
        <div class="w-full bg-[#111014] border-t-2 border-primary-container/80 border-b border-white/10 relative z-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5">
                <div class="grid grid-cols-2 lg:flex lg:items-center lg:justify-between gap-x-4 gap-y-2.5 text-[0.6875rem] sm:text-xs font-body-xs">
                    <!-- Kiri: Status Saluran & Sertifikasi -->
                    <div class="col-span-2 sm:col-span-1 lg:col-span-auto flex flex-wrap items-center gap-x-4 gap-y-2 lg:gap-x-5">
                        <div class="inline-flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-status-ok shrink-0"></span>
                            <span class="font-semibold uppercase tracking-[0.11em] text-white whitespace-nowrap">Saluran Resmi Terverifikasi</span>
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

                    <!-- Kanan: Layanan Logistik -->
                    <div class="col-span-2 sm:col-span-1 lg:col-span-auto pt-2.5 sm:pt-0 border-t border-white/10 sm:border-t-0 flex items-center justify-between lg:justify-end gap-3">
                        <span class="inline-flex items-center gap-1.5 text-[#8C8A94] uppercase tracking-[0.12em] font-medium whitespace-nowrap">
                            <svg class="text-primary-container/80 shrink-0" fill="none" height="13" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" viewBox="0 0 24 24" width="13" aria-hidden="true">
                                <path d="M12 21s-6-5.3-6-10a6 6 0 1 1 12 0c0 4.7-6 10-6 10Z"></path>
                                <circle cx="12" cy="11" r="2"></circle>
                            </svg>
                            <span class="hidden xl:inline">Layanan Logistik</span>
                            <span class="xl:hidden">Area Kirim</span>
                        </span>
                        <span class="text-primary-container font-semibold uppercase tracking-[0.12em] whitespace-nowrap">Bau-Bau · Buton · Muna · Sultra</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. STRIP 4 STATISTIK / METRIK PERSIS SCREEN_15 -->
        <section class="w-full bg-surface-container-lowest border-b border-line">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-line py-2">
                    <div class="py-8 px-4 sm:px-6 flex flex-col justify-between group hover:bg-surface-container-low/50 transition-colors">
                        <div class="flex items-baseline gap-2">
                            <div class="font-display-hero text-headline-lg lg:text-metric-stat text-charcoal leading-none tracking-tight">1.000+</div>
                            <span class="font-mono text-[0.7rem] font-bold text-primary-container uppercase bg-charcoal px-2 py-0.5 rounded-[2px] tracking-wider">SET READY</span>
                        </div>
                        <div class="flex items-center gap-1.5 mt-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-primary-container flex-shrink-0"></span>
                            <span class="font-body-sm text-body-xs font-medium text-text-muted">Kapasitas stok gudang siap kirim</span>
                        </div>
                    </div>

                    <div class="py-8 px-4 sm:px-6 flex flex-col justify-between group hover:bg-surface-container-low/50 transition-colors">
                        <div class="flex items-baseline gap-2">
                            <div class="font-display-hero text-headline-lg lg:text-metric-stat text-charcoal leading-none tracking-tight">AMAN</div>
                            <span class="font-mono text-[0.7rem] font-bold text-status-ok uppercase bg-status-ok/10 px-2 py-0.5 rounded-[2px] tracking-wider">BERSERTIFIKASI</span>
                        </div>
                        <div class="flex items-center gap-1.5 mt-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-status-ok flex-shrink-0"></span>
                            <span class="font-body-sm text-body-xs font-medium text-text-muted">Teruji untuk konstruksi bertingkat &amp; K3</span>
                        </div>
                    </div>

                    <div class="py-8 px-4 sm:px-6 flex flex-col justify-between group hover:bg-surface-container-low/50 transition-colors">
                        <div class="flex items-baseline gap-2">
                            <div class="font-display-hero text-headline-lg lg:text-metric-stat text-charcoal leading-none tracking-tight">HARGA</div>
                            <span class="font-mono text-[0.7rem] font-bold text-primary-container uppercase bg-charcoal px-2 py-0.5 rounded-[2px] tracking-wider">FLEKSIBEL</span>
                        </div>
                        <div class="flex items-center gap-1.5 mt-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-primary-container flex-shrink-0"></span>
                            <span class="font-body-sm text-body-xs font-medium text-text-muted">Harian, mingguan, bulanan &amp; kontrak</span>
                        </div>
                    </div>

                    <div class="py-8 px-4 sm:px-6 flex flex-col justify-between group hover:bg-surface-container-low/50 transition-colors">
                        <div class="flex items-baseline gap-2">
                            <div class="font-display-hero text-headline-lg lg:text-metric-stat text-charcoal leading-none tracking-tight">KONSULTASI</div>
                            <span class="font-mono text-[0.7rem] font-bold text-primary-container uppercase bg-charcoal px-2 py-0.5 rounded-[2px] tracking-wider">GRATIS</span>
                        </div>
                        <div class="flex items-center gap-1.5 mt-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-primary-container flex-shrink-0"></span>
                            <span class="font-body-sm text-body-xs font-medium text-text-muted">Bantuan hitung estimasi kebutuhan alat</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 3: PUSAT OPERASIONAL & SALURAN KONTAK RESMI -->
        <section class="w-full bg-[#F6F6F6] py-space-3xl scroll-mt-20" id="channels">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-space-2xl">
                <div class="flex flex-col gap-space-xs max-w-2xl">
                    <span class="font-label-eyebrow text-body-xs text-primary-container bg-charcoal px-space-sm py-0.5 rounded-[2px] w-fit uppercase font-semibold">
                        HUBUNGI KAMI LANGSUNG
                    </span>
                    <h2 class="font-headline-lg text-headline-lg text-charcoal uppercase tracking-tight leading-none mt-space-xs">
                        SALURAN KONTAK RESMI
                    </h2>
                    <p class="font-body-base text-body-base text-text-muted">
                        Pilih jalur komunikasi sesuai kebutuhan untuk mendapatkan penanganan cepat dan tepat dari tim kami.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg">
                    <div class="bg-primary-container text-[#0A0A0A] p-space-xl rounded-[2px] shadow-[0_10px_30px_rgba(10,10,10,0.07)] flex flex-col justify-between gap-space-lg relative overflow-hidden scroll-mt-24" id="admin-sewa">
                        <div class="flex flex-col gap-space-md">
                            <div class="flex items-center justify-between gap-space-sm flex-wrap">
                                <span class="inline-flex items-center gap-space-xs bg-[#0A0A0A]/10 px-space-sm py-1 rounded-full font-label-eyebrow text-body-xs font-semibold uppercase tracking-wider">
                                    <span class="w-2 h-2 rounded-full bg-status-ok inline-block"></span>
                                    <span>Online</span>
                                </span>
                                <span class="font-label-eyebrow text-body-xs font-bold tracking-[0.2em] uppercase text-[#0A0A0A]/70">
                                    JALUR PRIORITAS
                                </span>
                            </div>
                            <div class="flex flex-col">
                                <h3 class="font-headline-sm text-headline-sm text-[#0A0A0A] tracking-wider uppercase">
                                    ADMIN 1 — KONSULTASI SEWA (PRIORITAS)
                                </h3>
                                <a class="font-metric-stat text-metric-stat text-[#0A0A0A] font-bold tracking-tight mt-space-xs hover:opacity-80 transition-opacity" href="tel:+6281242207221">
                                    +62 812-4220-7221
                                </a>
                            </div>
                            <p class="font-body-base text-body-base text-[#0A0A0A]/85 leading-relaxed">
                                Penawaran harga, Surat Penawaran Harga (SPH), kontrak sewa &amp; faktur proyek.
                            </p>
                        </div>
                        <div class="pt-space-sm">
                            <a class="inline-flex items-center justify-center gap-space-xs bg-charcoal text-on-primary px-space-lg py-space-sm rounded-full font-label-btn text-label-btn hover:bg-tertiary transition-all shadow-[0_8px_20px_rgba(0,0,0,0.25)] w-full sm:w-auto" href="https://wa.me/6281242207221?text=Halo%20Admin%201%20Regina%20Al%20Barakah,%20saya%20ingin%20konsultasi%20sewa%20scaffolding%20dan%20permintaan%20SPH%20proyek." rel="noopener noreferrer" target="_blank">
                                <span class="material-symbols-outlined text-[20px]">chat</span>
                                <span>Chat Admin 1 via WhatsApp</span>
                            </a>
                        </div>
                    </div>

                    <div class="bg-charcoal text-on-primary p-space-xl rounded-[2px] shadow-[0_10px_30px_rgba(10,10,10,0.07)] flex flex-col justify-between gap-space-lg relative overflow-hidden scroll-mt-24" id="admin-teknis">
                        <div class="flex flex-col gap-space-md">
                            <div class="flex items-center justify-between gap-space-sm flex-wrap">
                                <span class="inline-flex items-center gap-space-xs bg-surface-container-highest/15 px-space-sm py-1 rounded-full font-label-eyebrow text-body-xs font-semibold uppercase tracking-wider text-surface-bright">
                                    <span class="w-2 h-2 rounded-full bg-status-ok inline-block"></span>
                                    <span>Online</span>
                                </span>
                                <span class="font-label-eyebrow text-body-xs font-bold tracking-[0.2em] uppercase text-primary-container">
                                    TIM TEKNIS
                                </span>
                            </div>
                            <div class="flex flex-col">
                                <h3 class="font-headline-sm text-headline-sm text-on-primary tracking-wider uppercase">
                                    ADMIN 2 — TEKNIS &amp; ARMADA LAPANGAN
                                </h3>
                                <a class="font-metric-stat text-metric-stat text-on-primary font-bold tracking-tight mt-space-xs hover:text-primary-container transition-colors" href="tel:+6282188253433">
                                    +62 821-8825-3433
                                </a>
                            </div>
                            <p class="font-body-base text-body-base text-surface-container-high/85 leading-relaxed">
                                Penjadwalan armada pengiriman, bongkar pasang &amp; penjemputan alat di lokasi.
                            </p>
                        </div>
                        <div class="pt-space-sm">
                            <a class="inline-flex items-center justify-center gap-space-xs bg-primary-container text-charcoal px-space-lg py-space-sm rounded-full font-label-btn text-label-btn hover:bg-yellow-hover transition-all shadow-[0_8px_20px_rgba(243,194,67,0.3)] w-full sm:w-auto" href="https://wa.me/6282188253433?text=Halo%20Admin%202%20Regina%20Al%20Barakah,%20saya%20ingin%20koordinasi%20teknis%20dan%20jadwal%20armada%20lapangan." rel="noopener noreferrer" target="_blank">
                                <span class="material-symbols-outlined text-[20px]">chat</span>
                                <span>Chat Admin 2 via WhatsApp</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg bg-surface-container-lowest p-space-xl rounded-[2px] shadow-[0_10px_30px_rgba(10,10,10,0.07)] scroll-mt-24" id="lokasi-yard">
                    <div class="lg:col-span-6 flex flex-col justify-between gap-space-lg pr-0 lg:pr-space-md">
                        <div class="flex flex-col gap-space-sm">
                            <div class="flex items-center gap-space-xs text-primary font-label-eyebrow text-body-xs font-semibold uppercase tracking-wider">
                                <span class="material-symbols-outlined text-[18px]">warehouse</span>
                                <span>LOKASI YARD &amp; KANTOR PUSAT</span>
                            </div>
                            <h3 class="font-headline-md text-headline-md text-charcoal uppercase tracking-wide">PUSAT LOGISTIK &amp; WORKSHOP SCAFFOLDING</h3>
                            <p class="font-body-base text-body-base text-charcoal font-semibold flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-primary text-[20px]">pin_drop</span>
                                <span>Kawasan Yard Baru, Kota Bau-Bau, Sulawesi Tenggara</span>
                            </p>
                            <p class="font-body-sm text-body-sm text-text-muted leading-relaxed">Akses mudah untuk truk logistik dan penjemputan material langsung. Lokasi strategis menjangkau Kota Bau-Bau, Kab. Buton, Buton Selatan, Buton Tengah, hingga penyeberangan Muna tanpa hambatan tonase.</p>
                        </div>

                        <div class="flex flex-col divide-y divide-line border-t border-b border-line my-1">
                            <div class="py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                                <span class="font-body-sm text-body-xs font-semibold text-text-muted uppercase tracking-wider">Email Resmi</span>
                                <a class="font-body-sm text-body-sm font-semibold text-charcoal hover:text-primary transition-colors" href="mailto:rulbtn5@gmail.com">rulbtn5@gmail.com</a>
                            </div>
                            <div class="py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                                <span class="font-body-sm text-body-xs font-semibold text-text-muted uppercase tracking-wider">Jam Operasional Gudang</span>
                                <span class="font-body-sm text-body-sm font-semibold text-charcoal">Senin – Sabtu | 08:00 – 17:00 WITA</span>
                            </div>
                            <div class="py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                                <span class="font-body-sm text-body-xs font-semibold text-text-muted uppercase tracking-wider">Layanan Darurat</span>
                                <div class="flex items-center gap-1.5 text-status-ok font-semibold text-body-sm">
                                    <span class="w-2 h-2 rounded-full bg-status-ok inline-block shadow-[0_0_6px_#2E9E5B]"></span>
                                    <span>Emergency Proyek: 24 Jam Siaga</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <a class="inline-flex items-center justify-center gap-2 bg-charcoal text-surface-container-lowest px-space-lg py-space-sm rounded-full font-label-btn text-label-btn hover:bg-black transition-all shadow-[0_10px_25px_rgba(0,0,0,0.18)]" href="https://maps.google.com/?q=Bau-Bau,Sulawesi+Tenggara" rel="noopener noreferrer" target="_blank">
                                <span>Buka Petunjuk Arah Google Maps ↗</span>
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-6 flex flex-col gap-3">
                        <div class="relative w-full rounded-[2px] overflow-hidden border border-line bg-surface-container-high shadow-sm">
                            <div class="flex items-center justify-between px-3.5 py-2 bg-charcoal text-surface-container-lowest border-b border-white/10">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-status-ok shadow-[0_0_6px_#2E9E5B]"></span>
                                    <span class="font-body-xs text-[0.7rem] font-bold uppercase tracking-wider text-primary-container">LIVE MAP • KAWASAN YARD BARU BAU-BAU</span>
                                </div>
                                <span class="font-mono text-[0.68rem] text-surface-container-high/80 uppercase tracking-widest hidden sm:inline">NAVIGASI GPS AKTIF</span>
                            </div>
                            <div class="relative w-full aspect-video min-h-[260px] bg-surface-container">
                                <iframe allowfullscreen="" class="w-full h-full border-0 absolute inset-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps?q=Bau-Bau,+Sulawesi+Tenggara&amp;output=embed" title="Peta Lokasi Yard Regina Al Barakah Bau-Bau"></iframe>
                            </div>
                        </div>
                        <div class="flex items-center justify-between text-body-xs text-text-muted px-1">
                            <span class="flex items-center gap-1.5 font-medium">
                                <span class="material-symbols-outlined text-[16px] text-primary">local_shipping</span>
                                <span>Akses Tronton &amp; Truk Colt Diesel Terbuka</span>
                            </span>
                            <a class="text-primary font-semibold hover:underline inline-flex items-center gap-1" href="https://maps.google.com/?q=Bau-Bau,Sulawesi+Tenggara" rel="noopener noreferrer" target="_blank">
                                <span>Lihat Rute di Maps</span>
                                <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 4: FORMULIR KONSULTASI SEWA SCAFFOLDING -->
        <section class="w-full bg-surface-container-lowest py-space-3xl scroll-mt-20" id="form-wa">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-space-2xl">
                <div class="flex flex-col gap-space-xs max-w-2xl">
                    <span class="font-label-eyebrow text-body-xs text-primary font-semibold tracking-wider uppercase">
                        ESTIMASI KEBUTUHAN ALAT
                    </span>
                    <h2 class="font-headline-lg text-headline-lg text-charcoal uppercase tracking-tight leading-none">
                        FORMULIR KONSULTASI SEWA PROYEK
                    </h2>
                    <p class="font-body-base text-body-base text-text-muted">
                        Lengkapi rincian proyek di bawah untuk menghasilkan pesan permintaan penawaran instan yang langsung terhubung ke WhatsApp Admin 1.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
                    <div class="lg:col-span-7 flex flex-col gap-space-xl">
                        <div class="grid grid-cols-3 gap-space-sm pb-space-xs">
                            <div class="flex items-center gap-space-xs">
                                <div class="w-8 h-8 rounded-[2px] bg-primary-container text-charcoal flex items-center justify-center font-bold text-body-sm flex-shrink-0">
                                    1
                                </div>
                                <span class="font-body-xs text-body-xs font-semibold text-charcoal leading-tight">Isi Rincian</span>
                            </div>
                            <div class="flex items-center gap-space-xs">
                                <div class="w-8 h-8 rounded-[2px] bg-surface-container-high text-charcoal flex items-center justify-center font-bold text-body-sm flex-shrink-0">
                                    2
                                </div>
                                <span class="font-body-xs text-body-xs font-semibold text-text-muted leading-tight">Estimasi WA</span>
                            </div>
                            <div class="flex items-center gap-space-xs">
                                <div class="w-8 h-8 rounded-[2px] bg-surface-container-high text-charcoal flex items-center justify-center font-bold text-body-sm flex-shrink-0">
                                    3
                                </div>
                                <span class="font-body-xs text-body-xs font-semibold text-text-muted leading-tight">Kirim Armada</span>
                            </div>
                        </div>

                        <form class="flex flex-col gap-space-md" id="rentalContactForm" onsubmit="handleFormSubmit(event)">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                                <div class="flex flex-col gap-space-xs">
                                    <label class="font-body-sm text-body-sm font-semibold text-charcoal" for="fullName">Nama Lengkap (wajib)</label>
                                    <input class="w-full h-12 px-space-md bg-surface-bright rounded-[2px] text-body-base font-body-base text-charcoal border-0 shadow-[inset_0_0_0_1px_#D5D5D5] focus:outline-none focus:shadow-[inset_0_0_0_2px_#0A0A0A]" id="fullName" placeholder="Nama penanggung jawab" required="" type="text">
                                </div>
                                <div class="flex flex-col gap-space-xs">
                                    <label class="font-body-sm text-body-sm font-semibold text-charcoal" for="companyName">Nama Perusahaan / Proyek</label>
                                    <input class="w-full h-12 px-space-md bg-surface-bright rounded-[2px] text-body-base font-body-base text-charcoal border-0 shadow-[inset_0_0_0_1px_#D5D5D5] focus:outline-none focus:shadow-[inset_0_0_0_2px_#0A0A0A]" id="companyName" placeholder="PT / CV / Kontraktor / Perorangan" type="text">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
                                <div class="flex flex-col gap-space-xs">
                                    <label class="font-body-sm text-body-sm font-semibold text-charcoal" for="location">Lokasi Proyek (wajib)</label>
                                    <input class="w-full h-12 px-space-md bg-surface-bright rounded-[2px] text-body-base font-body-base text-charcoal border-0 shadow-[inset_0_0_0_1px_#D5D5D5] focus:outline-none focus:shadow-[inset_0_0_0_2px_#0A0A0A]" id="location" placeholder="Contoh: Wolio, Kota Bau-Bau" required="" type="text">
                                </div>
                                <div class="flex flex-col gap-space-xs">
                                    <label class="font-body-sm text-body-sm font-semibold text-charcoal" for="duration">Estimasi Jumlah &amp; Durasi Sewa</label>
                                    <input class="w-full h-12 px-space-md bg-surface-bright rounded-[2px] text-body-base font-body-base text-charcoal border-0 shadow-[inset_0_0_0_1px_#D5D5D5] focus:outline-none focus:shadow-[inset_0_0_0_2px_#0A0A0A]" id="duration" placeholder="Contoh: 20 set untuk 1 bulan" type="text">
                                </div>
                            </div>

                            <div class="flex flex-col gap-space-xs">
                                <label class="font-body-sm text-body-sm font-semibold text-charcoal">Kebutuhan Komponen Scaffolding (Pilih yang Diperlukan)</label>
                                <div class="flex flex-wrap gap-space-xs pt-space-xs" id="chipGroup">
                                    <button class="chip-item active px-space-md py-space-xs rounded-[2px] font-body-sm text-body-sm font-medium transition-all bg-primary-container text-charcoal shadow-sm" data-val="Scaffolding T170/T190" onclick="toggleChip(this)" type="button">
                                        ✓ Scaffolding T170/T190
                                    </button>
                                    <button class="chip-item px-space-md py-space-xs rounded-[2px] font-body-sm text-body-sm font-medium transition-all bg-surface-container-high text-charcoal" data-val="Jack Base T60" onclick="toggleChip(this)" type="button">
                                        + Jack Base T60
                                    </button>
                                    <button class="chip-item px-space-md py-space-xs rounded-[2px] font-body-sm text-body-sm font-medium transition-all bg-surface-container-high text-charcoal" data-val="Catwalk Plat Besi" onclick="toggleChip(this)" type="button">
                                        + Catwalk Plat Besi
                                    </button>
                                    <button class="chip-item px-space-md py-space-xs rounded-[2px] font-body-sm text-body-sm font-medium transition-all bg-surface-container-high text-charcoal" data-val="Roda Nylon 6 Inch" onclick="toggleChip(this)" type="button">
                                        + Roda Nylon 6 Inch
                                    </button>
                                    <button class="chip-item px-space-md py-space-xs rounded-[2px] font-body-sm text-body-sm font-medium transition-all bg-surface-container-high text-charcoal" data-val="Ladder Frame T90" onclick="toggleChip(this)" type="button">
                                        + Ladder Frame T90
                                    </button>
                                    <button class="chip-item px-space-md py-space-xs rounded-[2px] font-body-sm text-body-sm font-medium transition-all bg-surface-container-high text-charcoal" data-val="U-Head T60" onclick="toggleChip(this)" type="button">
                                        + U-Head T60
                                    </button>
                                    <button class="chip-item px-space-md py-space-xs rounded-[2px] font-body-sm text-body-sm font-medium transition-all bg-surface-container-high text-charcoal" data-val="Pipe Support Ts-90" onclick="toggleChip(this)" type="button">
                                        + Pipe Support Ts-90
                                    </button>
                                    <button class="chip-item px-space-md py-space-xs rounded-[2px] font-body-sm text-body-sm font-medium transition-all bg-surface-container-high text-charcoal" data-val="Lainnya" onclick="toggleChip(this)" type="button">
                                        + Lainnya
                                    </button>
                                </div>
                            </div>

                            <div class="flex flex-col gap-space-xs">
                                <label class="font-body-sm text-body-sm font-semibold text-charcoal" for="notes">Catatan Tambahan &amp; Spesifikasi Lapangan</label>
                                <textarea class="w-full p-space-md bg-surface-bright rounded-[2px] text-body-base font-body-base text-charcoal border-0 shadow-[inset_0_0_0_1px_#D5D5D5] focus:outline-none focus:shadow-[inset_0_0_0_2px_#0A0A0A]" id="notes" placeholder="Tuliskan estimasi jumlah set yang dibutuhkan atau denah elevasi bila ada..." rows="4"></textarea>
                            </div>

                            <button class="w-full h-14 bg-primary-container text-charcoal rounded-full font-label-btn text-label-btn font-bold hover:bg-yellow-hover transition-all flex items-center justify-center gap-space-xs shadow-[0_10px_24px_rgba(243,194,67,0.35)] mt-space-xs" type="submit">
                                <span class="material-symbols-outlined text-[22px] text-charcoal">chat</span>
                                <span class="text-charcoal">Kirim via WhatsApp (Admin 1)</span>
                            </button>
                        </form>
                    </div>

                    <div class="lg:col-span-5 relative bg-charcoal text-on-primary p-space-xl rounded-[2px] shadow-[0_12px_32px_rgba(0,0,0,0.3)] overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-[4px] bg-primary-container"></div>
                        <div class="flex flex-col gap-space-lg">
                            <div>
                                <span class="font-label-eyebrow text-body-xs text-primary-container font-semibold tracking-wider uppercase">PANDUAN PEMESANAN</span>
                                <h3 class="font-headline-sm text-headline-sm text-on-primary tracking-wide uppercase mt-space-xs">PROSES CEPAT &amp; AMANAH</h3>
                            </div>
                            <ul class="flex flex-col gap-space-md">
                                <li class="flex items-start gap-space-sm">
                                    <span class="material-symbols-outlined text-primary-container text-[20px] mt-0.5">check_circle</span>
                                    <span class="font-body-sm text-body-sm text-surface-container-high/90 leading-relaxed">
                                        Respon langsung dari Admin 1 dalam &lt; 15 menit pada jam kerja aktif.
                                    </span>
                                </li>
                                <li class="flex items-start gap-space-sm">
                                    <span class="material-symbols-outlined text-primary-container text-[20px] mt-0.5">check_circle</span>
                                    <span class="font-body-sm text-body-sm text-surface-container-high/90 leading-relaxed">
                                        Penerbitan draf Surat Penawaran Harga (SPH) resmi format PDF sesuai regulasi pengadaan.
                                    </span>
                                </li>
                                <li class="flex items-start gap-space-sm">
                                    <span class="material-symbols-outlined text-primary-container text-[20px] mt-0.5">check_circle</span>
                                    <span class="font-body-sm text-body-sm text-surface-container-high/90 leading-relaxed">
                                        Konfirmasi ketersediaan stok riil di gudang Bau-Bau secara realtime hari ini.
                                    </span>
                                </li>
                                <li class="flex items-start gap-space-sm">
                                    <span class="material-symbols-outlined text-primary-container text-[20px] mt-0.5">check_circle</span>
                                    <span class="font-body-sm text-body-sm text-surface-container-high/90 leading-relaxed">
                                        Koordinasi jadwal mobilisasi armada mandiri tepat waktu hingga site Anda.
                                    </span>
                                </li>
                            </ul>
                            <div class="bg-surface-container-highest/10 p-space-md rounded-[2px] border-l-2 border-primary-container flex flex-col gap-space-xs">
                                <span class="font-body-xs text-body-xs uppercase text-surface-container-high/70 tracking-wider">Layanan Darurat &amp; Telepon Langsung</span>
                                <a class="font-headline-sm text-headline-sm text-primary-container tracking-wider hover:underline" href="tel:+6281242207221">
                                    +62 812-4220-7221
                                </a>
                                <span class="font-body-xs text-body-xs text-surface-container-high/60">
                                    Tersedia Senin – Sabtu 08:00 – 17:00 WITA
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
</main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>