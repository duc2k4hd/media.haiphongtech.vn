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
