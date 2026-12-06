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

        // 4. SVG Checkmark Draw (Referensi: check)
        document.querySelectorAll('main svg path[d*="12.2l2 2"]').forEach((pathEl) => {
            pathEl.classList.add('rab-check-draw');
        });

        // 5. Architectural Stagger Reveal (Referensi: stack)
        const revealSelectors = [
            'main section:nth-of-type(2) .grid > div',
            '#profil .grid > div',
            '#visi-misi .divide-y > div',
            '#prinsip .grid > div',
            '#keunggulan .divide-y > div',
            'main section:last-of-type > div',
        ];

        const revealTargets = [];
        revealSelectors.forEach((selector) => {
            document.querySelectorAll(selector).forEach((el, idx) => {
                el.classList.add('rab-reveal');
                el.style.setProperty('--rab-delay', `${(idx % 4) * 70}ms`);
                revealTargets.push(el);
            });
        });

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;
                        const target = entry.target;
                        target.classList.add('is-visible');

                        const metricEl = target.querySelector('.font-headline-lg');
                        if (metricEl) animateCounter(metricEl);

                        observer.unobserve(target);
                    });
                },
                { threshold: 0.14, rootMargin: '0px 0px -30px 0px' }
            );

            revealTargets.forEach((el) => observer.observe(el));

            // Fallback pengaman agar elemen tidak pernah tertahan tersembunyi
            setTimeout(() => {
                revealTargets.forEach((el) => {
                    if (!el.classList.contains('is-visible')) {
                        el.classList.add('is-visible');
                    }
                });
            }, 2200);
        } else {
            revealTargets.forEach((el) => el.classList.add('is-visible'));
        }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAboutPage, { once: true });
    } else {
        initAboutPage();
    }
})();