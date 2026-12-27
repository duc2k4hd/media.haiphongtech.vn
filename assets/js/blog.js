/* Blog: hiện dần, lọc và tìm bài, tiến độ đọc, mục lục, chép link, xem ảnh. */
(function () {
  'use strict';
  const P = 'haiphongtech_media_blog_';
  const page = document.getElementById(P + 'page');
  if (!page) return;
  const all = (selector) => Array.from(page.querySelectorAll(selector));
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const fx = all('[data-fx]');
  if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries, self) => {
      entries.filter((entry) => entry.isIntersecting).forEach((entry, index) => {
        // Khung đang bị clip che hết không tính là giao nhau, nên theo dõi phần tử cha.
        const targets = entry.target.hasAttribute('data-fx') ? [entry.target] : Array.from(entry.target.querySelectorAll(':scope > [data-fx="clip"]'));
        targets.forEach((target) => {
          target.style.transitionDelay = (index * 70) + 'ms';
          target.classList.add(P + 'in');
        });
        self.unobserve(entry.target);
      });
    }, { threshold: 0.04, rootMargin: '0px 0px -5% 0px' });
    fx.forEach((element) => observer.observe(element.dataset.fx === 'clip' ? element.parentElement : element));
  } else {
    fx.forEach((element) => element.classList.add(P + 'in'));
  }

  /* Lọc theo chuyên mục và ô tìm */
  const search = document.getElementById(P + 'search');
  const buttons = all('.' + P + 'filters button');
  const posts = all('[data-post]');
  const empty = page.querySelector('.' + P + 'empty');
  const more = page.querySelector('.' + P + 'more');
  const step = Number(more?.dataset.step || 0) || Infinity;
  let limit = step;
  let category = '';
  function filter() {
    const query = (search?.value || '').trim().toLowerCase();
    let shown = 0;
    let rows = 0;
    posts.forEach((post) => {
      const feature = !post.dataset.search;
      const visible = (!category || post.dataset.cat === category) && (!query || (!feature && post.dataset.search.includes(query)));
      // Danh sách dài hiện theo từng đợt; bài nổi bật không tính vào đợt.
      const overflow = visible && !feature && ++rows > limit;
      post.hidden = !visible || overflow;
      if (visible) shown += 1;
      if (visible && !overflow && (category || query || rows > step)) {
        post.classList.add(P + 'in');
        post.querySelectorAll('[data-fx]').forEach((element) => element.classList.add(P + 'in'));
      }
    });
    if (empty) empty.hidden = shown > 0;
    if (more) more.hidden = rows <= limit;
  }
  more?.addEventListener('click', () => { limit += step; filter(); });
  if (more) filter();
  buttons.forEach((button) => button.addEventListener('click', () => {
    category = button.dataset.cat;
    limit = step;
    buttons.forEach((other) => {
      other.classList.toggle(P + 'on', other === button);
      other.setAttribute('aria-pressed', String(other === button));
    });
    filter();
  }));
  search?.addEventListener('input', () => { limit = step; filter(); });

  /* Cuộn: tiến độ đọc, ảnh trôi, mục lục, nút lên đầu trang */
  const progress = document.getElementById(P + 'progress');
  const body = page.querySelector('.' + P + 'body');
  const top = document.getElementById(P + 'top');
  const drifting = all('[data-drift]');
  const links = all('.' + P + 'toc a');
  const headings = links.map((link) => document.getElementById(link.hash.slice(1)));
  let ticking = false;
  function frame() {
    const y = window.scrollY;
    if (progress && body) {
      const rect = body.getBoundingClientRect();
      const done = Math.max(0, Math.min(1, (window.innerHeight * 0.6 - rect.top) / rect.height));
      progress.style.transform = 'scaleX(' + done.toFixed(4) + ')';
    }
    if (!reduced && y < 1000) drifting.forEach((item) => { item.style.transform = 'translate3d(0,' + (y * Number(item.dataset.drift)).toFixed(1) + 'px,0)'; });
    if (links.length) {
      let active = 0;
      headings.forEach((heading, index) => { if (heading && heading.getBoundingClientRect().top < 160) active = index; });
      links.forEach((link, index) => link.classList.toggle(P + 'on', index === active));
    }
    if (top) top.hidden = y < 700;
    ticking = false;
  }
  window.addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(frame); } }, { passive: true });
  frame();
  top?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

  all('[data-copy]').forEach((button) => button.addEventListener('click', async () => {
    const label = button.textContent;
    try {
      await navigator.clipboard.writeText(button.dataset.copy);
      button.textContent = '✓ ' + button.dataset.done;
    } catch (error) {
      window.prompt('', button.dataset.copy);
    }
    setTimeout(() => { button.textContent = label; }, 2000);
  }));

  const box = document.getElementById(P + 'zoom');
  if (box && typeof box.showModal === 'function') {
    page.addEventListener('click', (event) => {
      const trigger = event.target.closest('[data-zoom]');
      if (!trigger) return;
      box.querySelector('img').src = trigger.dataset.zoom;
      box.querySelector('img').alt = trigger.dataset.caption;
      box.showModal();
    });
    box.addEventListener('click', () => box.close());
  }
})();
