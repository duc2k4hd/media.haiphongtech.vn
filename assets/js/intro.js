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

/* Hiệu ứng tương tác: hiện theo hướng, chồng mốc, tường ảnh trôi, quạt ảnh, đếm năm, xem ảnh lớn */
(function () {
  'use strict';
  const P = 'haiphongtech_media_intro_';
  const all = (selector, scope) => Array.from((scope || document).querySelectorAll(selector));
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const observable = 'IntersectionObserver' in window;

  /* Hiện theo hướng (kèm độ trễ so le) và nét vẽ tay */
  const fx = all('[data-fx]');
  const show = (element) => element.classList.add(P + 'fx_in');
  if (observable) {
    const observer = new IntersectionObserver((entries, self) => {
      entries.filter((entry) => entry.isIntersecting).forEach((entry, index) => {
        entry.target.style.transitionDelay = (index * 70) + 'ms';
        show(entry.target);
        self.unobserve(entry.target);
      });
    }, { threshold: 0.05, rootMargin: '0px 0px -5% 0px' });
    fx.forEach((element) => observer.observe(element));
  } else {
    fx.forEach(show);
  }

  /* Năm lớn đếm lên khi cuộn tới */
  if (observable && !reduced) {
    const years = all('.' + P + 'turning_year, .' + P + 'big_2026').filter((element) => /^\d{4}$/.test(element.textContent.trim()));
    const counter = new IntersectionObserver((entries, self) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const element = entry.target;
        const target = Number(element.textContent.trim());
        const start = performance.now();
        const step = (now) => {
          const t = Math.min(1, (now - start) / 1200);
          element.textContent = Math.round(target - 26 * Math.pow(1 - t, 3));
          if (t < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
        self.unobserve(element);
      });
    }, { threshold: 0.6 });
    years.forEach((element) => counter.observe(element));
  }

  /* Một vòng rAF: cột tường ảnh trôi lệch, thẻ mốc bị che thì lùi nhỏ dần */
  const columns = all('[data-drift]');
  const cards = all('.' + P + 'pile_card');
  let ticking = false;
  function frame() {
    const height = window.innerHeight;
    const wide = window.innerWidth > 900;
    const drift = columns.map((column) => {
      const rect = column.parentElement.getBoundingClientRect();
      return wide && rect.bottom > 0 && rect.top < height ? (rect.top + rect.height / 2 - height / 2) * Number(column.dataset.drift) : null;
    });
    const scales = cards.map((card, index) => {
      const next = cards[index + 1];
      if (!next) return 1;
      const covered = 1 - (next.getBoundingClientRect().top - card.getBoundingClientRect().top) / card.offsetHeight;
      return 1 - Math.max(0, Math.min(1, covered)) * 0.07;
    });
    columns.forEach((column, index) => { if (drift[index] !== null) column.style.transform = 'translate3d(0,' + drift[index].toFixed(1) + 'px,0)'; });
    cards.forEach((card, index) => { card.firstElementChild.style.transform = 'scale(' + scales[index].toFixed(3) + ')'; });
    ticking = false;
  }
  if (!reduced && (columns.length || cards.length)) {
    const request = () => { if (!ticking) { ticking = true; requestAnimationFrame(frame); } };
    window.addEventListener('scroll', request, { passive: true });
    window.addEventListener('resize', request, { passive: true });
    request();
  }

  /* Quạt ảnh "Hiện tại": rê / bấm để mở lát, tự chuyển khi không ai chạm */
  all('[data-fan]').forEach((fan) => {
    const slices = all('.' + P + 'fan_slice', fan);
    let current = slices.findIndex((slice) => slice.classList.contains(P + 'fan_open'));
    let paused = false;
    const open = (index) => {
      current = index;
      slices.forEach((slice, i) => slice.classList.toggle(P + 'fan_open', i === index));
    };
    slices.forEach((slice, index) => {
      slice.addEventListener('pointerenter', () => open(index));
      slice.addEventListener('click', () => open(index));
    });
    fan.addEventListener('pointerenter', () => { paused = true; });
    fan.addEventListener('pointerleave', () => { paused = false; });
    if (!reduced) setInterval(() => { if (!paused && !document.hidden) open((current + 1) % slices.length); }, 2600);
  });

  /* Xem ảnh lớn */
  const box = document.getElementById(P + 'zoom');
  if (box && typeof box.showModal === 'function') {
    document.addEventListener('click', (event) => {
      const trigger = event.target.closest('[data-zoom]');
      if (!trigger) return;
      box.querySelector('img').src = trigger.dataset.zoom;
      box.querySelector('figcaption').textContent = trigger.dataset.caption || '';
      box.showModal();
    });
    box.addEventListener('click', () => box.close());
  }
})();
