/* Nhịp sống HPT: hiện dần khi cuộn, ảnh trôi, chữ xoay vòng, chuyên mục, video, xem ảnh, pháo giấy. */
(function () {
  'use strict';

  const P = 'haiphongtech_media_life_';
  const page = document.getElementById(P + 'page');
  if (!page) return;
  const all = (selector) => Array.from(page.querySelectorAll(selector));
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const observable = 'IntersectionObserver' in window;

  /* 1. Hiện dần khi cuộn tới */
  const moving = all('[data-motion]');
  if (observable) {
    const reveal = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add(P + 'in');
        observer.unobserve(entry.target);
      });
    }, { threshold: 0.08, rootMargin: '0px 0px -6% 0px' });
    // Khung đang bị clip-path che hết thì không được coi là giao nhau: theo dõi phần tử cha.
    const clipped = new Map();
    const parents = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        clipped.get(entry.target).forEach((element) => element.classList.add(P + 'in'));
        observer.unobserve(entry.target);
      });
    }, { threshold: 0.08 });
    moving.forEach((element) => {
      if (element.dataset.motion !== 'clip') {
        reveal.observe(element);
        return;
      }
      const parent = element.parentElement;
      clipped.set(parent, (clipped.get(parent) || []).concat(element));
      parents.observe(parent);
    });
  } else {
    moving.forEach((element) => element.classList.add(P + 'in'));
  }

  /* 2. Ảnh đầu trang trôi theo cuộn (một vòng rAF) */
  const floats = all('[data-speed]');
  if (!reduced && floats.length) {
    let ticking = false;
    window.addEventListener('scroll', () => {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(() => {
        const y = window.scrollY;
        if (y < 1100) floats.forEach((item) => { item.style.transform = 'translate3d(0,' + (y * parseFloat(item.dataset.speed)).toFixed(1) + 'px,0)'; });
        ticking = false;
      });
    }, { passive: true });
  }

  /* 3. Từ khóa xoay vòng */
  const words = all('.' + P + 'rotator b');
  if (!reduced && words.length > 1) {
    let current = 0;
    setInterval(() => {
      const previous = words[current];
      current = (current + 1) % words.length;
      previous.classList.remove(P + 'on');
      previous.classList.add(P + 'off');
      words[current].classList.remove(P + 'off');
      words[current].classList.add(P + 'on');
    }, 2200);
  }

  /* 4. Đánh dấu chuyên mục đang xem */
  const links = all('.' + P + 'nav a');
  if (observable && links.length) {
    const spy = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        links.forEach((link) => {
          const active = link.getAttribute('href') === '#' + entry.target.id;
          link.classList.toggle(P + 'on', active);
          if (active) link.parentElement.scrollTo({ left: link.offsetLeft - 40, behavior: 'smooth' });
        });
      });
    }, { rootMargin: '-30% 0px -60% 0px' });
    links.forEach((link) => {
      const target = document.getElementById(link.getAttribute('href').slice(1));
      if (target) spy.observe(target);
    });
  }

  /* 5. Nút cuộn dải video */
  const reel = document.getElementById(P + 'reel');
  all('[data-scroll]').forEach((button) => {
    button.addEventListener('click', () => reel.scrollBy({ left: Number(button.dataset.scroll) * 520, behavior: 'smooth' }));
  });

  /* 6. Xem ảnh lớn, chuyển bằng nút hoặc phím mũi tên */
  const box = document.getElementById(P + 'lightbox');
  if (box && typeof box.showModal === 'function') {
    const image = box.querySelector('img');
    const caption = box.querySelector('figcaption');
    const sources = [];
    all('[data-full]').forEach((element) => {
      if (!sources.some((item) => item.src === element.dataset.full)) sources.push({ src: element.dataset.full, text: element.dataset.caption });
    });
    let index = 0;
    const show = (next) => {
      index = (next + sources.length) % sources.length;
      image.src = sources[index].src;
      image.alt = sources[index].text;
      caption.textContent = sources[index].text;
    };
    page.addEventListener('click', (event) => {
      const trigger = event.target.closest('[data-full]');
      if (!trigger) return;
      show(sources.findIndex((item) => item.src === trigger.dataset.full));
      box.showModal();
    });
    box.addEventListener('click', (event) => {
      const step = event.target.closest('[data-step]');
      if (step) show(index + Number(step.dataset.step));
      else if (event.target === box || event.target.closest('[data-close]')) box.close();
    });
    box.addEventListener('keydown', (event) => {
      if (event.key === 'ArrowLeft') show(index - 1);
      if (event.key === 'ArrowRight') show(index + 1);
    });
  }

  /* 7. Pháo giấy */
  const colors = ['#ff5a1f', '#ffc53d', '#12b981', '#3b82f6', '#ec4899', '#ffffff'];
  function burst(x, y) {
    if (reduced || !Element.prototype.animate) return;
    for (let i = 0; i < 90; i += 1) {
      const piece = document.createElement('span');
      piece.className = P + 'piece';
      piece.style.cssText = 'left:' + x + 'px;top:' + y + 'px;background:' + colors[i % colors.length];
      document.body.append(piece);
      const angle = Math.random() * Math.PI * 2;
      const power = 120 + Math.random() * 260;
      const dx = Math.cos(angle) * power;
      const dy = Math.sin(angle) * power - 160;
      piece.animate([
        { transform: 'translate3d(0,0,0) rotate(0deg)', opacity: 1 },
        { transform: 'translate3d(' + dx + 'px,' + dy + 'px,0) rotate(' + (Math.random() * 500) + 'deg)', opacity: 1, offset: 0.45 },
        { transform: 'translate3d(' + dx * 1.2 + 'px,' + (dy + 420) + 'px,0) rotate(' + (Math.random() * 900) + 'deg)', opacity: 0 }
      ], { duration: 1500 + Math.random() * 900, easing: 'cubic-bezier(.2,.6,.4,1)' }).onfinish = () => piece.remove();
    }
  }
  const button = document.getElementById(P + 'confetti');
  if (button) {
    button.addEventListener('click', () => {
      const rect = button.getBoundingClientRect();
      burst(rect.left + rect.width / 2, rect.top);
    });
  }
})();
