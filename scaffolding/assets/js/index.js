// Interaksi khusus halaman Beranda (Accordion FAQ & Tab Filter)
document.addEventListener('DOMContentLoaded', () => {
  // 1. Toggle Accordion FAQ (sesuai struktur .faq-item / .faq-header / .faq-ans)
  const faqItems = document.querySelectorAll('.faq-item');
  faqItems.forEach((item) => {
    const header = item.querySelector('.faq-header');
    const ans = item.querySelector('.faq-ans');
    const icon = item.querySelector('.faq-sq-icon');

    if (!header || !ans || !icon) return;

    header.addEventListener('click', () => {
      const isOpen = ans.style.display !== 'none';

      // Tutup item lain
      faqItems.forEach((other) => {
        const otherAns = other.querySelector('.faq-ans');
        const otherIcon = other.querySelector('.faq-sq-icon');
        if (otherAns) otherAns.style.display = 'none';
        if (otherIcon) otherIcon.textContent = '+';
      });

      // Buka jika sebelumnya tertutup
      if (!isOpen) {
        ans.style.display = 'block';
        icon.textContent = '−';
      }
    });
  });

  // 2. Active state tombol Filter Tab
  const filterTabs = document.querySelectorAll('.filter-tab');
  filterTabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      filterTabs.forEach((t) => t.classList.remove('active'));
      tab.classList.add('active');
    });
  });
});