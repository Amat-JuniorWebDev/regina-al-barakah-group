(function () {
    const initMobileNav = () => {
        const toggleBtn = document.querySelector('[data-nav-toggle]');
        const closeBtn = document.querySelector('[data-nav-close]');
        const drawer = document.querySelector('[data-nav-drawer]');
        const overlay = document.querySelector('[data-nav-overlay]');

        if (!toggleBtn || !drawer || !overlay) return;
        if (toggleBtn.dataset.navBound === 'true') return;
        toggleBtn.dataset.navBound = 'true';

        const isOpen = () => !drawer.hasAttribute('hidden');

        const openDrawer = () => {
            drawer.removeAttribute('hidden');
            overlay.removeAttribute('hidden');
            document.body.classList.add('no-scroll');
            toggleBtn.setAttribute('aria-expanded', 'true');
        };

        const closeDrawer = () => {
            drawer.setAttribute('hidden', '');
            overlay.setAttribute('hidden', '');
            document.body.classList.remove('no-scroll');
            toggleBtn.setAttribute('aria-expanded', 'false');
        };

        toggleBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            if (isOpen()) {
                closeDrawer();
            } else {
                openDrawer();
            }
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', (e) => {
                e.preventDefault();
                closeDrawer();
            });
        }

        overlay.addEventListener('click', closeDrawer);

        drawer.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', closeDrawer);
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && isOpen()) {
                closeDrawer();
            }
        });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initMobileNav, { once: true });
    } else {
        initMobileNav();
    }
})();