(function () {
    const initAboutPage = () => {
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
        progressBar.className = 'about-read-progress';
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

        // 3. Metric Count-Up (Referensi: repeat)
        const animateCounter = (el) => {
            if (el.dataset.counted === '1') return;
            el.dataset.counted = '1';

            const raw = el.textContent.trim();
            const match = raw.match(/^([\d.]+)(.*)$/);
            if (!match) return;

            const target = parseInt(match[1].replace(/\./g, ''), 10);
            const suffix = match[2] || '';
            if (isNaN(target) || target === 0) return;

            const useDotFormat = match[1].includes('.');
            const duration = 1100;
            const startTime = performance.now();

            const tick = (now) => {
                const elapsed = Math.min(1, (now - startTime) / duration);
                const eased = 1 - Math.pow(1 - elapsed, 3);
                const current = Math.round(target * eased);
                const formatted = useDotFormat
                    ? current.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')
                    : current.toString();

                el.textContent = formatted + suffix;

                if (elapsed < 1) {
                    requestAnimationFrame(tick);
                } else {
                    el.textContent = raw;
                }
            };

            requestAnimationFrame(tick);
        };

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

        // 3b. Hero Metric Count-Up (5+ THN)
        const heroMetric = document.querySelector('main section:first-of-type .grid > a:first-child .font-headline-lg');
        if (heroMetric && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            setTimeout(() => animateCounter(heroMetric), 460);
        }

        // 4. Architectural Stagger Reveal & Checkmark Draw (Referensi: stack & check)
        const revealSelectors = [
            'main section:nth-of-type(2) .grid > div',
            '#profil .grid:first-of-type > div',
            '#visi-misi .divide-y > div',
            '#prinsip .grid > div',
            '#keunggulan .divide-y > div',
            'main section:last-of-type > div',
        ];

        const revealTargets = [];
        revealSelectors.forEach((selector) => {
            document.querySelectorAll(selector).forEach((el, idx) => {
                if (el.classList.contains('rab-reveal')) return;
                el.classList.add('rab-reveal');
                el.style.setProperty('--rab-delay', `${(idx % 4) * 80}ms`);

                el.querySelectorAll('svg path[d*="12.2l2 2"]').forEach((pathEl) => {
                    pathEl.classList.add('rab-check-draw');
                });

                revealTargets.push(el);
            });
        });

        const showElement = (target) => {
            if (target.classList.contains('is-visible')) return;
            target.classList.add('is-visible');

            const metricEl = target.querySelector('.font-headline-lg');
            if (metricEl) animateCounter(metricEl);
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
        document.addEventListener('DOMContentLoaded', initAboutPage, { once: true });
    } else {
        initAboutPage();
    }
})();