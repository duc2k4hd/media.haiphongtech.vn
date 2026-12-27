/* Trang giới thiệu: hiệu ứng hiện dần khi cuộn (IntersectionObserver, hủy theo dõi sau khi hiện). */
(function () {
  'use strict';

  const P = 'haiphongtech_media_intro_';
  const reveals = document.querySelectorAll('.' + P + 'reveal');

  if (!('IntersectionObserver' in window)) {
    reveals.forEach((element) => element.classList.add(P + 'visible'));
    return;
  }

  // Ngưỡng 0 + rootMargin: khối rất cao trên mobile vẫn chắc chắn được kích hoạt.
  const observer = new IntersectionObserver((entries, self) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add(P + 'visible');
      self.unobserve(entry.target);
    });
  }, { threshold: 0, rootMargin: '0px 0px -8% 0px' });

  reveals.forEach((element) => observer.observe(element));
})();

/* Mốc theo năm: chọn năm và đổi ảnh bìa bằng ảnh nhỏ */
(function () {
  'use strict';
  const P = 'haiphongtech_media_intro_journal';
  const root = document.getElementById(P);
  if (!root) return;
  root.addEventListener('click', (event) => {
    const year = event.target.closest('[data-year]');
    if (year) {
      root.querySelectorAll('[data-year]').forEach((button) => {
        button.classList.toggle(P + '_year_active', button === year);
        button.setAttribute('aria-pressed', String(button === year));
      });
      root.querySelectorAll('[data-year-panel]').forEach((panel) => {
        panel.classList.toggle(P + '_hidden', panel.dataset.yearPanel !== year.dataset.year);
      });
      return;
    }
    const thumb = event.target.closest('.' + P + '_thumb');
    if (!thumb) return;
    const media = thumb.closest('.' + P + '_media');
    const cover = media.querySelector('.' + P + '_cover img');
    if (cover) cover.src = thumb.dataset.src;
    media.querySelectorAll('.' + P + '_thumb').forEach((other) => other.classList.toggle(P + '_thumb_active', other === thumb));
  });
})();
