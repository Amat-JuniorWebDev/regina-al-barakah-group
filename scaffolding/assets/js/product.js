// Filter Functionality & Technical Spec Dialog Modal
document.addEventListener('DOMContentLoaded', () => {
    // Filter Functionality
    const filterBtns = document.querySelectorAll('#catalog-filters .filter-btn');
    const catalogCards = document.querySelectorAll('.catalog-card');

    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetCategory = btn.getAttribute('data-filter');

            // Toggle active filter button styling
            filterBtns.forEach((b) => {
                b.classList.remove('bg-primary-container', 'text-on-primary-fixed');
                b.classList.add('bg-surface-container-low', 'text-charcoal');
            });
            btn.classList.remove('bg-surface-container-low', 'text-charcoal');
            btn.classList.add('bg-primary-container', 'text-on-primary-fixed');

            // Filter catalog cards
            catalogCards.forEach((card) => {
                const cardCategory = card.getAttribute('data-category');
                if (targetCategory === 'all' || cardCategory === targetCategory) {
                    card.classList.remove('hidden');
                    card.classList.add('is-visible');
                    card.classList.remove('is-swapping');
                    void card.offsetWidth;
                    card.classList.add('is-swapping');
                } else {
                    card.classList.add('hidden');
                }
            });
        });
    });

    // Modal Spec Details Map
    const specDetails = {
        mf170: {
            title: 'SCAFFOLDING T170 / T190 (MAINFRAME)',
            specs: [
                { label: 'Diameter Pipa Utama', val: '1¼ Inch Galvanis Hot-Dip SNI' },
                { label: 'Toleransi Tebal', val: '1.8 mm – 2.0 mm Presisi' },
                { label: 'Beban Maksimal', val: '1.800 kg per susun' },
                { label: 'Kelengkapan 1 Set', val: '2 Mainframe + 2 Cross Brace + 4 Joint Pin' }
            ],
            desc: 'Komponen utama beban vertikal. Siap susun bertingkat untuk fasad luar, cor dak gedung, dan scaffolding interior dengan standar kelayakan K3.',
            waText: 'Halo%20Admin,%20saya%20butuh%20info%20sewa%20Mainframe%20Scaffolding%20T170/T190'
        },
        jb60: {
            title: 'JACK BASE T60 (BASE ADJUSTER)',
            specs: [
                { label: 'Tinggi Batang', val: '60 cm (Solid / Hollow)' },
                { label: 'Base Plate', val: '150 mm × 150 mm × 6 mm' },
                { label: 'Ulir Pengatur', val: 'Heavy Duty Cold Rolled Acme Thread' },
                { label: 'Fungsi Utama', val: 'Stabilisasi dan elevasi dasar tanah tidak rata' }
            ],
            desc: 'Wajib digunakan pada tanah dasar proyek konstruksi untuk menjaga level perancah tetap tegak lurus sempurna tanpa risiko pergeseran pondasi.',
            waText: 'Halo%20Admin,%20saya%20butuh%20info%20sewa%20Jack%20Base%20T60'
        },
        catwalk: {
            title: 'CATWALK PLAT BESI ANTI-SLIP',
            specs: [
                { label: 'Panjang Efektif', val: '182.9 cm (Sesuai bentang frame)' },
                { label: 'Lebar Platform', val: '40 cm / 50 cm' },
                { label: 'Permukaan', val: 'Embossed Holes (Anti Licin & Saluran Air)' },
                { label: 'Sistem Pengunci', val: 'Heavy Safety Hook dengan lock pin' }
            ],
            desc: 'Menjamin keselamatan kerja mandor di ketinggian. Menahan pijakan beban pekerja dan material adukan semen secara aman sesuai regulasi keselamatan kerja sipil.',
            waText: 'Halo%20Admin,%20saya%20butuh%20info%20sewa%20Catwalk%20Plat%20Besi'
        },
        wheel: {
            title: 'RODA NYLON 6 INCH DENGAN REM',
            specs: [
                { label: 'Ukuran Roda', val: '6 Inci Heavy-Duty Nylon' },
                { label: 'Mekanisme Rem', val: 'Double Brake (Kunci putar & gelinding)' },
                { label: 'Kapasitas Roda', val: '350 kg per unit roda' },
                { label: 'Sambungan Pipa', val: 'Insert Stem Pasangan Pipa 1¼ Inch' }
            ],
            desc: 'Memungkinkan scaffolding dipindahkan dengan efisien tanpa perlu bongkar pasang ulang saat pengerjaan plafon gedung, pengecatan dinding, atau pemasangan instalasi MEP.',
            waText: 'Halo%20Admin,%20saya%20butuh%20info%20sewa%20Roda%20Nylon%206%20Inch'
        },
        ladder: {
            title: 'LADDER FRAME T90 (LADDER AKSES)',
            specs: [
                { label: 'Tinggi', val: '90 cm' },
                { label: 'Lebar', val: '121.9 cm' },
                { label: 'Material', val: 'Pipa Galvanis SNI 1¼ Inch' },
                { label: 'Fungsi', val: 'Akses bertingkat dan penyesuaian elevasi setengah' }
            ],
            desc: 'Komponen modul perantara untuk menjangkau ketinggian kerja spesifik yang tidak dapat diakomodir oleh Mainframe standar 170cm.',
            waText: 'Halo%20Admin,%20saya%20butuh%20info%20sewa%20Ladder%20Frame%20T90'
        },
        uhead: {
            title: 'U-HEAD T60 (HEAD JACK PENAHAN BALOK)',
            specs: [
                { label: 'Tinggi Batang', val: '60 cm Ulir Adjustable' },
                { label: 'Ukuran U-Cup', val: '150 mm × 150 mm × 50 mm' },
                { label: 'Fungsi Utama', val: 'Dudukan kasau kayu atau balok baja IWF/H-Beam' },
                { label: 'Kapasitas Beban', val: 'Sesuai standar penopang cor dak' }
            ],
            desc: 'Dipasang di bagian atas tiang mainframe sebagai penopang gelagar cor beton agar tidak bergeser saat pemadatan semen cor basah.',
            waText: 'Halo%20Admin,%20saya%20butuh%20info%20sewa%20U-Head%20T60'
        },
        pipesupport: {
            title: 'PIPE SUPPORT TS-90 (PROP TELESKOPIK)',
            specs: [
                { label: 'Jangkauan', val: 'Adjustable 2.2 meter s/d 3.8 meter' },
                { label: 'Sistem Pin', val: 'Heavy Duty G-Pin + Ulir Fine-Tune' },
                { label: 'Kekuatan Beban', val: 'Hingga 2.200 kg per tiang tegak' },
                { label: 'Proteksi', val: 'Anti Karat Galvanized Finishing' }
            ],
            desc: 'Solusi cepat dan hemat ruang untuk penahan sementara balok gantung, tangga cor beton, dan perbaikan kolom struktur tanpa perlu mendirikan full tower.',
            waText: 'Halo%20Admin,%20saya%20butuh%20info%20sewa%20Pipe%20Support%20TS-90'
        }
    };

    const dialog = document.getElementById('technicalSpecDialog');
    const dialogTitle = document.getElementById('dialogTitle');
    const dialogContent = document.getElementById('dialogContent');
    const dialogWaLink = document.getElementById('dialogWaLink');

    window.openSpecDialog = function openSpecDialog(key) {
        const data = specDetails[key];
        if (!data || !dialog) return;

        dialogTitle.textContent = data.title;

        const specsHtml = data.specs
            .map(
                (s) => `
                    <div class="flex justify-between py-1.5 px-3 bg-surface-container-low rounded-sm text-body-sm font-body-sm">
                        <span class="text-text-muted">${s.label}</span>
                        <span class="font-semibold text-charcoal">${s.val}</span>
                    </div>
                `
            )
            .join('');

        dialogContent.innerHTML = `
            <div class="space-y-3">
                <div class="space-y-1.5">
                    ${specsHtml}
                </div>
                <p class="font-body-base text-body-base text-text-muted pt-2 leading-relaxed">${data.desc}</p>
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-surface-container rounded-sm">
                    <span class="w-2 h-2 rounded-full bg-status-ok"></span>
                    <span class="font-body-xs text-body-xs font-semibold uppercase text-charcoal">Siap Kirim Cepat dari Gudang Bau-Bau</span>
                </div>
            </div>
        `;

        dialogWaLink.href = `https://wa.me/6281242207221?text=${data.waText}`;
        dialog.showModal();
    };

    window.closeSpecDialog = function closeSpecDialog() {
        if (dialog) dialog.close();
    };

    // Close dialog on backdrop click
    if (dialog) {
        dialog.addEventListener('click', (e) => {
            const dialogDimensions = dialog.getBoundingClientRect();
            if (
                e.clientX < dialogDimensions.left ||
                e.clientX > dialogDimensions.right ||
                e.clientY < dialogDimensions.top ||
                e.clientY > dialogDimensions.bottom
            ) {
                dialog.close();
            }
        });
    }

    // Scroll Animations: Tunggu Tailwind CDN selesai merender layout (Fix Vercel)
    const initScrollAnimations = () => {
        if (!('IntersectionObserver' in window)) return;

        const stackGroups = [
            document.querySelectorAll('#katalog .grid > div'),
            document.querySelectorAll('section.bg-surface-container-low .max-w-4xl')
        ];

        const stackObserver = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.08, rootMargin: '0px 0px -24px 0px' }
        );

        stackGroups.forEach((group) => {
            group.forEach((el, index) => {
                const rect = el.getBoundingClientRect();
                if (rect.bottom < 0) return;

                el.style.setProperty('--stack-delay', `${Math.min(index, 5) * 70}ms`);
                el.classList.add('js-prod-stack');
                stackObserver.observe(el);
            });
        });

        const checkEls = document.querySelectorAll('#katalog .text-status-ok.material-symbols-outlined, section.bg-surface-container-low .flex.flex-wrap.gap-2 > span');
        const checkObserver = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-checked');
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.2 }
        );

        checkEls.forEach((el, index) => {
            el.style.setProperty('--check-delay', `${index * 90}ms`);
            el.classList.add('js-prod-check');
            checkObserver.observe(el);
        });
    };

    // Pastikan padding Tailwind (py-20 pada #katalog) sudah aktif sebelum mengunci posisi scroll
    const katalogSection = document.getElementById('katalog');
    let tailwindCheckTries = 0;

    const waitForTailwindLayout = () => {
        const isTailwindReady =
            !katalogSection ||
            parseFloat(window.getComputedStyle(katalogSection).paddingTop) >= 40;

        if (isTailwindReady || tailwindCheckTries >= 30) {
            requestAnimationFrame(() => {
                requestAnimationFrame(initScrollAnimations);
            });
        } else {
            tailwindCheckTries += 1;
            setTimeout(waitForTailwindLayout, 50);
        }
    };

    // Hero Editorial Masked Headline & Metric Count-Up (Seragam dengan Tentang Kami & Kontak)
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const heroHeading = document.querySelector('main section:first-of-type .max-w-3xl > h1');

    if (heroHeading && !reduceMotion) {
        const rawHeading = heroHeading.textContent.trim();
        const words = rawHeading.split(/\s+/).filter(Boolean);

        if (words.length) {
            heroHeading.setAttribute('aria-label', rawHeading);
            heroHeading.textContent = '';

            words.forEach((word, idx) => {
                const mask = document.createElement('span');
                mask.className = 'rab-word-mask';
                mask.setAttribute('aria-hidden', 'true');

                const inner = document.createElement('span');
                inner.className = 'rab-word-inner';
                inner.style.setProperty('--rab-word-delay', `${150 + idx * 65}ms`);
                inner.textContent = word;

                mask.appendChild(inner);
                heroHeading.appendChild(mask);

                if (idx < words.length - 1) {
                    heroHeading.appendChild(document.createTextNode(' '));
                }
            });
        }
    }

    const heroMetric = document.querySelector('main section:first-of-type .grid > a:first-child .font-headline-lg');
    if (heroMetric && !reduceMotion) {
        const raw = heroMetric.textContent.trim();
        const match = raw.match(/^([\d.]+)(.*)$/);

        if (match) {
            const target = parseInt(match[1].replace(/\./g, ''), 10);
            const suffix = match[2] || '';
            const duration = 900;

            if (!isNaN(target) && target > 0) {
                setTimeout(() => {
                    const startTime = performance.now();
                    const tick = (now) => {
                        const elapsed = Math.min(1, (now - startTime) / duration);
                        const eased = 1 - Math.pow(1 - elapsed, 3);
                        const current = Math.max(1, Math.round(target * eased));
                        heroMetric.textContent = current + suffix;

                        if (elapsed < 1) {
                            requestAnimationFrame(tick);
                        } else {
                            heroMetric.textContent = raw;
                        }
                    };
                    requestAnimationFrame(tick);
                }, 460);
            }
        }
    }

    waitForTailwindLayout();
});