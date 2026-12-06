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
          card.classList.add('is-visible');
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

  // 4. Modal Lihat Detail Gambar Produk (+ Mode Zoom)
  const productModal = document.querySelector('[data-product-modal]');
  if (productModal) {
    const modalStage = productModal.querySelector('[data-modal-stage]');
    const modalImg = productModal.querySelector('[data-modal-img]');
    const modalTitle = productModal.querySelector('[data-modal-title]');
    const modalSpecs = productModal.querySelector('[data-modal-specs]');
    const modalWa = productModal.querySelector('[data-modal-wa]');
    const zoomBtn = productModal.querySelector('[data-modal-zoom]');
    const closeTriggers = productModal.querySelectorAll('[data-modal-close]');

    const resetZoom = () => {
      modalStage.classList.remove('is-zoomed');
      modalStage.scrollTop = 0;
      modalStage.scrollLeft = 0;
      if (zoomBtn) {
        zoomBtn.textContent = 'Perbesar Gambar';
        zoomBtn.setAttribute('aria-pressed', 'false');
      }
    };

    const toggleZoom = () => {
      const zoomed = modalStage.classList.toggle('is-zoomed');
      if (zoomBtn) {
        zoomBtn.textContent = zoomed ? 'Perkecil Gambar' : 'Perbesar Gambar';
        zoomBtn.setAttribute('aria-pressed', zoomed ? 'true' : 'false');
      }
    };

    const openProductModal = (card) => {
      const img = card.querySelector('.spec-card__panel img');
      const title = card.querySelector('.spec-card__title');
      const specs = card.querySelector('.spec-rows');
      const waLink = card.querySelector('.spec-card__footer .sq-btn');

      if (!img || !title) return;

      modalImg.src = img.getAttribute('src');
      modalImg.alt = img.getAttribute('alt') || title.textContent.trim();
      modalTitle.textContent = title.textContent.trim();

      modalSpecs.innerHTML = '';
      if (specs) {
        modalSpecs.appendChild(specs.cloneNode(true));
      }

      if (waLink && modalWa) {
        modalWa.href = waLink.getAttribute('href');
      }

      resetZoom();
      productModal.hidden = false;
      document.body.classList.add('no-scroll');
    };

    const closeProductModal = () => {
      productModal.hidden = true;
      document.body.classList.remove('no-scroll');
      resetZoom();
    };

    // Aktifkan klik & keyboard pada setiap panel gambar produk
    document.querySelectorAll('.spec-card').forEach((card) => {
      const panel = card.querySelector('.spec-card__panel');
      if (!panel) return;

      panel.setAttribute('role', 'button');
      panel.setAttribute('tabindex', '0');
      panel.setAttribute('aria-label', `Lihat detail gambar ${card.querySelector('.spec-card__title')?.textContent.trim() || 'produk'}`);

      panel.addEventListener('click', () => openProductModal(card));
      panel.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          openProductModal(card);
        }
      });
    });

    if (zoomBtn) zoomBtn.addEventListener('click', toggleZoom);
    modalImg.addEventListener('click', toggleZoom);
    closeTriggers.forEach((el) => el.addEventListener('click', closeProductModal));

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !productModal.hidden) {
        closeProductModal();
      }
    });
  }

  // 5. Hero Editorial Masked Headline & Metric Count-Up (Seragam dengan Tentang Kami & Kontak)
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const heroHeading = document.querySelector('.hero .hero-h1');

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
        inner.style.setProperty('--rab-word-delay', `${120 + idx * 75}ms`);
        inner.textContent = word;

        mask.appendChild(inner);
        heroHeading.appendChild(mask);

        if (idx < words.length - 1) {
          heroHeading.appendChild(document.createTextNode(' '));
        }
      });
    }
  }

  const heroMetric = document.querySelector('.hero .hero-bento-metric');
  if (heroMetric && !reduceMotion) {
    const raw = heroMetric.textContent.trim();
    const match = raw.match(/^([\d.]+)(.*)$/);

    if (match) {
      const target = parseInt(match[1].replace(/\./g, ''), 10);
      const suffix = match[2] || '';
      const useDot = match[1].includes('.');
      const duration = 1050;

      if (!isNaN(target) && target > 0) {
        setTimeout(() => {
          const startTime = performance.now();
          const tick = (now) => {
            const elapsed = Math.min(1, (now - startTime) / duration);
            const eased = 1 - Math.pow(1 - elapsed, 3);
            const current = Math.round(target * eased);
            const formatted = useDot
              ? current.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')
              : current.toString();

            heroMetric.textContent = formatted + suffix;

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
});