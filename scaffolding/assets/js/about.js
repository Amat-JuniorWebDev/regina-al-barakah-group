(function () {
    const initAboutPage = () => {
        const anchorLinks = document.querySelectorAll('main a[href^="#"]');
        if (!anchorLinks.length) return;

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
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAboutPage, { once: true });
    } else {
        initAboutPage();
    }
})();