(function () {
    let stepItems = [];
    let submitTimer = null;
    let resetTimer = null;

    const updateFormSteps = (stepLevel) => {
        if (!stepItems.length) return;
        stepItems.forEach((item, idx) => {
            item.classList.remove('is-step-active', 'is-step-done');
            if (idx < stepLevel) {
                item.classList.add('is-step-done');
            } else if (idx === stepLevel) {
                item.classList.add('is-step-active');
            }
        });
    };

    const syncFormProgress = () => {
        const fullName = (document.getElementById('fullName')?.value || '').trim();
        const location = (document.getElementById('location')?.value || '').trim();

        if (fullName && location) {
            updateFormSteps(1);
        } else {
            updateFormSteps(0);
        }
    };

    const triggerShake = (inputEl) => {
        if (!inputEl) return;
        inputEl.classList.add('rab-input-error');
        inputEl.classList.remove('rab-shake');
        void inputEl.offsetWidth;
        inputEl.classList.add('rab-shake');
    };

    window.toggleChip = function (btn) {
        if (!btn) return;

        const isActive = btn.classList.toggle('active');
        const label = btn.getAttribute('data-val') || btn.textContent.replace(/^[✓+]\s*/, '').trim();

        if (isActive) {
            btn.classList.remove('bg-surface-container-high');
            btn.classList.add('bg-primary-container', 'shadow-sm');
            btn.textContent = '✓ ' + label;
        } else {
            btn.classList.remove('bg-primary-container', 'shadow-sm');
            btn.classList.add('bg-surface-container-high');
            btn.textContent = '+ ' + label;
        }

        btn.classList.remove('is-toggled');
        void btn.offsetWidth;
        btn.classList.add('is-toggled');
    };

    window.handleFormSubmit = function (event) {
        event.preventDefault();

        const fullNameEl = document.getElementById('fullName');
        const locationEl = document.getElementById('location');
        const fullName = (fullNameEl?.value || '').trim();
        const companyName = (document.getElementById('companyName')?.value || '').trim();
        const location = (locationEl?.value || '').trim();
        const duration = (document.getElementById('duration')?.value || '').trim();
        const notes = (document.getElementById('notes')?.value || '').trim();

        // Validasi dengan efek shake (Referensi: shake)
        let firstInvalid = null;
        if (!fullName) {
            triggerShake(fullNameEl);
            firstInvalid = fullNameEl;
        }
        if (!location) {
            triggerShake(locationEl);
            if (!firstInvalid) firstInvalid = locationEl;
        }
        if (firstInvalid) {
            firstInvalid.focus();
            return;
        }

        const selectedChips = Array.from(document.querySelectorAll('#chipGroup .chip-item.active'))
            .map((chip) => chip.getAttribute('data-val') || chip.textContent.replace(/^[✓+]\s*/, '').trim())
            .filter(Boolean);

        const lines = [
            'Halo Admin 1 Regina Al Barakah Group,',
            'Saya ingin konsultasi sewa scaffolding & permintaan penawaran (SPH) dengan rincian berikut:',
            '',
            '*Nama Lengkap:* ' + fullName,
            '*Perusahaan / Proyek:* ' + (companyName || '-'),
            '*Lokasi Proyek:* ' + location,
            '*Estimasi Jumlah & Durasi:* ' + (duration || '-'),
            '*Komponen Dibutuhkan:* ' + (selectedChips.length ? selectedChips.join(', ') : '-'),
        ];

        if (notes) {
            lines.push('*Catatan Tambahan:* ' + notes);
        }

        const waUrl = 'https://wa.me/6281242207221?text=' + encodeURIComponent(lines.join('\n'));

        // Buka WhatsApp langsung dalam gesture klik agar tidak diblokir Safari mobile
        window.open(waUrl, '_blank', 'noopener,noreferrer');

        // Umpan balik visual: step 3 + spinner -> check (Referensi: track, spinner, check)
        updateFormSteps(2);
        const submitBtn = document.querySelector('#rentalContactForm button[type="submit"]');
        if (!submitBtn) return;

        if (!submitBtn.dataset.originalHtml) {
            submitBtn.dataset.originalHtml = submitBtn.innerHTML;
        }

        clearTimeout(submitTimer);
        clearTimeout(resetTimer);

        submitBtn.innerHTML = '<span class="rab-btn-spinner" aria-hidden="true"></span><span class="text-charcoal">Menyiapkan Pesan WhatsApp...</span>';

        submitTimer = setTimeout(() => {
            submitBtn.innerHTML =
                '<svg class="rab-btn-check" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#1B191E" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 13l4 4L19 7"></path></svg>' +
                '<span class="text-charcoal">Pesan Siap di WhatsApp</span>';

            resetTimer = setTimeout(() => {
                submitBtn.innerHTML = submitBtn.dataset.originalHtml;
                syncFormProgress();
            }, 1900);
        }, 420);
    };

    const initContactPage = () => {
        // 1. Smooth Scroll Anchor dengan Offset Navbar
        const anchorLinks = document.querySelectorAll('main a[href^="#"]');
        anchorLinks.forEach((link) => {
            link.addEventListener('click', (e) => {
                const targetId = link.getAttribute('href');
                if (!targetId || targetId === '#') return;

                const targetEl = document.querySelector(targetId);
                if (!targetEl) return;

                e.preventDefault();
                const navEl = document.querySelector('.site-nav-wrapper');
                const offset = navEl ? navEl.offsetHeight + 16 : 80;
                const targetTop = targetEl.getBoundingClientRect().top + window.scrollY - offset;

                window.scrollTo({
                    top: Math.max(0, targetTop),
                    behavior: 'smooth',
                });

                if (history.replaceState) {
                    history.replaceState(null, '', targetId);
                }
            });
        });

        // 2. Top Reading Progress Bar (Referensi: progress)
        const progressBar = document.createElement('div');
        progressBar.className = 'contact-read-progress';
        progressBar.setAttribute('aria-hidden', 'true');
        document.body.appendChild(progressBar);

        const updateProgress = () => {
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const ratio = docHeight > 0 ? Math.min(1, Math.max(0, window.scrollY / docHeight)) : 0;
            progressBar.style.transform = `scaleX(${ratio})`;
        };

        window.addEventListener('scroll', updateProgress, { passive: true });
        window.addEventListener('resize', updateProgress, { passive: true });
        updateProgress();

        // 3. Inisialisasi Step Flow Track & Custom Shake Validation
        const formEl = document.getElementById('rentalContactForm');
        if (formEl) {
            formEl.noValidate = true;

            const stepContainer = formEl.previousElementSibling;
            if (stepContainer) {
                stepItems = Array.from(stepContainer.children);
                stepItems.forEach((item) => {
                    item.classList.add('rab-step-item');
                    const badge = item.querySelector('div');
                    const label = item.querySelector('span');
                    if (badge) badge.classList.add('rab-step-badge');
                    if (label) label.classList.add('rab-step-label');
                });
                syncFormProgress();
            }

            ['fullName', 'location'].forEach((id) => {
                const input = document.getElementById(id);
                if (!input) return;
                input.addEventListener('input', () => {
                    input.classList.remove('rab-input-error', 'rab-shake');
                    syncFormProgress();
                });
            });
        }

        // 3a. Hero Editorial Masked Headline Reveal
        const heroHeading = document.querySelector('main section:first-of-type .max-w-3xl > h1');
        if (heroHeading && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            const rawHeading = heroHeading.textContent.trim();
            const words = rawHeading.split(/\s+/);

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

        // 3b. Hero Metric Count-Up (< 15 MNT)
        const heroMetric = document.querySelector('main section:first-of-type .grid > a:first-child .font-headline-lg');
        if (heroMetric && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            const raw = heroMetric.textContent.trim();
            const match = raw.match(/^([^\d]*)(\d+)(.*)$/);
            if (match) {
                const prefix = match[1];
                const target = parseInt(match[2], 10);
                const suffix = match[3];
                const duration = 950;

                setTimeout(() => {
                    const startTime = performance.now();
                    const tick = (now) => {
                        const elapsed = Math.min(1, (now - startTime) / duration);
                        const eased = 1 - Math.pow(1 - elapsed, 3);
                        const current = Math.max(1, Math.round(target * eased));
                        heroMetric.textContent = prefix + current + suffix;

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

        // 4. Architectural Stack Reveal (Referensi: stack)
        const revealSelectors = [
            'main section:nth-of-type(2) .grid > div',
            '#admin-sewa',
            '#admin-teknis',
            '#lokasi-yard',
            '#form-wa .grid.lg\\:grid-cols-12 > div',
        ];

        const revealTargets = [];
        revealSelectors.forEach((selector) => {
            document.querySelectorAll(selector).forEach((el, idx) => {
                if (el.classList.contains('rab-reveal')) return;
                el.classList.add('rab-reveal');
                el.style.setProperty('--rab-delay', `${(idx % 4) * 75}ms`);
                revealTargets.push(el);
            });
        });

        const showElement = (target) => {
            if (target.classList.contains('is-visible')) return;
            target.classList.add('is-visible');
        };

        const checkVisibleOnScroll = () => {
            const triggerBottom = window.innerHeight * 0.94;
            revealTargets.forEach((el) => {
                if (el.classList.contains('is-visible')) return;
                const rect = el.getBoundingClientRect();
                if (rect.top < triggerBottom && rect.bottom > 0) {
                    showElement(el);
                }
            });
        };

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;
                        showElement(entry.target);
                        observer.unobserve(entry.target);
                    });
                },
                { threshold: 0.08, rootMargin: '0px 0px -24px 0px' }
            );

            requestAnimationFrame(() => {
                revealTargets.forEach((el) => observer.observe(el));
                checkVisibleOnScroll();
            });

            window.addEventListener('scroll', checkVisibleOnScroll, { passive: true });
        } else {
            revealTargets.forEach((el) => showElement(el));
        }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initContactPage, { once: true });
    } else {
        initContactPage();
    }
})();