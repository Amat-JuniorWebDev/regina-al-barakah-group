// Interaksi & Animasi halaman Beranda (FAQ, Filter Kategori, Scroll Stack)
document.addEventListener('DOMContentLoaded', () => {
  // 1. Toggle Accordion FAQ + Animasi Flip Ikon
  const faqItems = document.querySelectorAll('.faq-item');
  faqItems.forEach((item) => {
    const header = item.querySelector('.faq-header');
    const ans = item.querySelector('.faq-ans');
    const icon = item.querySelector('.faq-sq-icon');

    if (!header || !ans || !icon) return;

    // Tandai item yang terbuka sejak awal
    if (ans.style.display !== 'none') {
      item.classList.add('is-open');
    }

    header.addEventListener('click', () => {
      const isOpen = ans.style.display !== 'none';

      // Tutup item lain
      faqItems.forEach((other) => {
        const otherAns = other.querySelector('.faq-ans');
        const otherIcon = other.querySelector('.faq-sq-icon');
        if (otherAns) otherAns.style.display = 'none';
        if (otherIcon) otherIcon.textContent = '+';
        other.classList.remove('is-open');
      });

      // Buka jika sebelumnya tertutup
      if (!isOpen) {
        ans.style.display = 'block';
        icon.textContent = '−';
        item.classList.add('is-open');
      }
    });
  });

  // 2. Filter Kategori Produk + Animasi Swap
  const filterTabs = document.querySelectorAll('.filter-tab[data-filter]');
  const productCards = document.querySelectorAll('.spec-card[data-category]');

  filterTabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      const selectedFilter = tab.dataset.filter;

      filterTabs.forEach((t) => {
        const isActive = t === tab;
        t.classList.toggle('active', isActive);
        t.setAttribute('aria-pressed', isActive ? 'true' : 'false');
      });

      productCards.forEach((card) => {
        const cardCategory = card.dataset.category;
        const shouldShow = selectedFilter === 'all' || cardCategory === selectedFilter;
        card.style.display = shouldShow ? '' : 'none';

        if (shouldShow) {
          card.classList.remove('is-swapping');
          void card.offsetWidth; // reset animasi agar berulang mulus
          card.classList.add('is-swapping');
        }
      });
    });
  });

  // 3. Animasi Stack on Scroll (Aman: jika browser tidak mendukung, konten tetap tampil)
  if ('IntersectionObserver' in window) {
    const stackGroups = [
      document.querySelectorAll('.catalog-grid .spec-card, .catalog-action-cell'),
      document.querySelectorAll('.bento-tile-main, .bento-step'),
      document.querySelectorAll('.metric-card'),
      document.querySelectorAll('.faq-item')
    ];

    const observer = new IntersectionObserver(
      (entries, obs) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            obs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
    );

    stackGroups.forEach((group) => {
      group.forEach((el, index) => {
        el.style.setProperty('--stack-delay', `${index * 80}ms`);
        el.classList.add('js-stack-ready');
        observer.observe(el);
      });
    });
  }
});