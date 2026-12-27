/* Trang chủ: thanh tiến trình, parallax, dải ảnh cuộn, tilt 3D, reveal, counter, tabs, shorts, FAQ. */
(function () {
  'use strict';

  const P = 'haiphongtech_media_home_';
  const byId = (name) => document.getElementById(P + name);
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* 1. Một vòng rAF duy nhất cho mọi hiệu ứng cuộn: đọc layout trước, ghi sau */
  const progressBar = byId('progress');
  const orb1 = byId('orb1');
  const orb2 = byId('orb2');
  const ribbon = byId('ribbon');
  let maxScroll = 1;
  let viewport = window.innerHeight;
  let ticking = false;

  function measure() {
    viewport = window.innerHeight;
    maxScroll = Math.max(1, document.documentElement.scrollHeight - viewport);
  }
  function onScrollFrame() {
    const y = window.scrollY;
    const rect = ribbon && !reducedMotion ? ribbon.parentElement.getBoundingClientRect() : null;

    if (progressBar) progressBar.style.transform = 'scaleX(' + Math.min(1, y / maxScroll).toFixed(4) + ')';
    if (!reducedMotion && y < 900) {
      if (orb1) orb1.style.transform = 'translate3d(0,' + (y * 0.16).toFixed(1) + 'px,0)';
      if (orb2) orb2.style.transform = 'translate3d(0,' + (-y * 0.12).toFixed(1) + 'px,0)';
    }
    if (rect && rect.top < viewport && rect.bottom > 0) {
      const percent = (viewport - rect.top) / (viewport + rect.height);
      ribbon.style.transform = 'translate3d(' + (-Math.max(0, Math.min(1, percent)) * 220).toFixed(1) + 'px,0,0)';
    }
    ticking = false;
  }
  function requestFrame() {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(onScrollFrame);
  }
  window.addEventListener('scroll', requestFrame, { passive: true });
  window.addEventListener('resize', () => { measure(); requestFrame(); }, { passive: true });
  if ('ResizeObserver' in window) new ResizeObserver(() => { measure(); requestFrame(); }).observe(document.body);
  measure();
  requestFrame();

  /* 2. Tilt 3D thẻ hero (chỉ desktop) */
  const tiltCard = byId('tilt_card');
  if (tiltCard && !reducedMotion && window.matchMedia('(pointer: fine)').matches) {
    let frame = 0;
    tiltCard.addEventListener('mousemove', (event) => {
      cancelAnimationFrame(frame);
      frame = requestAnimationFrame(() => {
        const r = tiltCard.getBoundingClientRect();
        const rx = ((event.clientY - r.top) / r.height - 0.5) * -8;
        const ry = ((event.clientX - r.left) / r.width - 0.5) * 8;
        tiltCard.style.transform = 'rotateX(' + rx.toFixed(2) + 'deg) rotateY(' + ry.toFixed(2) + 'deg)';
      });
    }, { passive: true });
    tiltCard.addEventListener('mouseleave', () => {
      cancelAnimationFrame(frame);
      tiltCard.style.transform = 'rotateX(0deg) rotateY(0deg)';
    });
  }

  /* 3. Scroll reveal có hướng + đếm số */
  const revealElements = document.querySelectorAll('.' + P + 'reveal, .' + P + 'reveal_left, .' + P + 'reveal_right, .' + P + 'reveal_scale');
  const counters = document.querySelectorAll('.' + P + 'counter');

  if ('IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add(P + 'inview');
        observer.unobserve(entry.target);
      });
    }, { threshold: 0.1 });
    revealElements.forEach((element) => revealObserver.observe(element));

    const counterObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const element = entry.target;
        const target = parseInt(element.dataset.target, 10) || 0;
        const start = performance.now();
        const duration = reducedMotion ? 1 : 1100;
        const step = (now) => {
          const t = Math.min(1, (now - start) / duration);
          element.textContent = Math.round(target * (1 - Math.pow(1 - t, 3)));
          if (t < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
        observer.unobserve(element);
      });
    }, { threshold: 0.3 });
    counters.forEach((counter) => counterObserver.observe(counter));
  } else {
    revealElements.forEach((element) => element.classList.add(P + 'inview'));
    counters.forEach((counter) => { counter.textContent = counter.dataset.target; });
  }

  /* 4. Tabs lọc 6 lĩnh vực */
  const tabs = document.querySelectorAll('.' + P + 'tab_btn');
  const cards = document.querySelectorAll('.' + P + 'service_card');
  tabs.forEach((button) => {
    button.addEventListener('click', () => {
      const filter = button.dataset.filter;
      tabs.forEach((tab) => {
        tab.classList.toggle(P + 'tab_active', tab === button);
        tab.setAttribute('aria-pressed', String(tab === button));
      });
      cards.forEach((card) => {
        const visible = filter === 'all' || card.dataset.cat === filter;
        card.classList.toggle(P + 'hidden', !visible);
        if (visible) card.classList.add(P + 'inview');
      });
      // Trên mobile các thẻ là dải vuốt ngang: đưa về thẻ đầu sau khi lọc.
      cards[0]?.parentElement.scrollTo({ left: 0 });
    });
  });

  /* Danh mục thiết bị: bấm ô nhóm để đổi lưới sản phẩm */
  const groupButtons = document.querySelectorAll('.' + P + 'cat');
  groupButtons.forEach((button) => {
    button.addEventListener('click', () => {
      groupButtons.forEach((other) => {
        other.classList.toggle(P + 'cat_active', other === button);
        other.setAttribute('aria-pressed', String(other === button));
      });
      document.querySelectorAll('[data-group-panel]').forEach((panel) => {
        panel.classList.toggle(P + 'hidden', panel.dataset.groupPanel !== button.dataset.group);
        panel.scrollLeft = 0;
      });
    });
  });

  /* 5. Carousel Shorts: nút điều hướng + kéo chuột (mobile vuốt tự nhiên) */
  const track = byId('shorts_track');
  if (track) {
    byId('short_prev')?.addEventListener('click', () => track.scrollBy({ left: -270, behavior: 'smooth' }));
    byId('short_next')?.addEventListener('click', () => track.scrollBy({ left: 270, behavior: 'smooth' }));

    let startX = 0;
    let startScroll = 0;
    let moved = false;
    let frame = 0;
    const onMove = (event) => {
      const delta = event.clientX - startX;
      if (Math.abs(delta) > 6) {
        moved = true;
        track.classList.add(P + 'dragging');
      }
      if (!moved) return;
      cancelAnimationFrame(frame);
      frame = requestAnimationFrame(() => { track.scrollLeft = startScroll - delta; });
    };
    const onUp = () => {
      window.removeEventListener('pointermove', onMove);
      track.classList.remove(P + 'dragging');
      if (moved) {
        // Chặn click phát sinh ngay sau thao tác kéo.
        track.querySelectorAll('.' + P + 'short_card').forEach((card) => { card.dataset.suppressClick = '1'; });
        setTimeout(() => track.querySelectorAll('.' + P + 'short_card').forEach((card) => { delete card.dataset.suppressClick; }), 60);
      }
    };
    track.addEventListener('pointerdown', (event) => {
      if (event.pointerType !== 'mouse' || event.button !== 0) return;
      startX = event.clientX;
      startScroll = track.scrollLeft;
      moved = false;
      window.addEventListener('pointermove', onMove, { passive: true });
      window.addEventListener('pointerup', onUp, { once: true });
    });
    track.addEventListener('dragstart', (event) => event.preventDefault());
  }

  /* 6. FAQ accordion */
  const items = document.querySelectorAll('.' + P + 'faq_item');
  items.forEach((item) => {
    const button = item.querySelector('.' + P + 'faq_btn');
    button.addEventListener('click', () => {
      const wasOpen = item.classList.contains(P + 'faq_open');
      items.forEach((other) => {
        other.classList.remove(P + 'faq_open');
        other.querySelector('.' + P + 'faq_btn').setAttribute('aria-expanded', 'false');
      });
      if (!wasOpen) {
        item.classList.add(P + 'faq_open');
        button.setAttribute('aria-expanded', 'true');
      }
    });
  });
})();
