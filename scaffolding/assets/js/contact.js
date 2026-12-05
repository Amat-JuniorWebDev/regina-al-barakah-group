(function () {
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
    };

    window.handleFormSubmit = function (event) {
        event.preventDefault();

        const fullName = (document.getElementById('fullName')?.value || '').trim();
        const companyName = (document.getElementById('companyName')?.value || '').trim();
        const location = (document.getElementById('location')?.value || '').trim();
        const duration = (document.getElementById('duration')?.value || '').trim();
        const notes = (document.getElementById('notes')?.value || '').trim();

        const selectedChips = Array.from(document.querySelectorAll('#chipGroup .chip-item.active'))
            .map((chip) => chip.getAttribute('data-val') || chip.textContent.replace(/^[✓+]\s*/, '').trim())
            .filter(Boolean);

        const lines = [
            'Halo Admin 1 Regina Al Barakah Group,',
            'Saya ingin konsultasi sewa scaffolding & permintaan penawaran (SPH) dengan rincian berikut:',
            '',
            '*Nama Lengkap:* ' + (fullName || '-'),
            '*Perusahaan / Proyek:* ' + (companyName || '-'),
            '*Lokasi Proyek:* ' + (location || '-'),
            '*Estimasi Jumlah & Durasi:* ' + (duration || '-'),
            '*Komponen Dibutuhkan:* ' + (selectedChips.length ? selectedChips.join(', ') : '-'),
        ];

        if (notes) {
            lines.push('*Catatan Tambahan:* ' + notes);
        }

        const waUrl = 'https://wa.me/6281242207221?text=' + encodeURIComponent(lines.join('\n'));
        window.open(waUrl, '_blank', 'noopener,noreferrer');
    };

    const initContactPage = () => {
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
        document.addEventListener('DOMContentLoaded', initContactPage, { once: true });
    } else {
        initContactPage();
    }
})();