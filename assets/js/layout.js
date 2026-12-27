/* Layout chung: header, drawer, modal báo giá, trình phát video, Trợ lý HPT, form AJAX. */
(function () {
  'use strict';

  const P = 'haiphongtech_media_layout_';
  const body = document.body;
  const base = body.dataset.base || '/';
  const byId = (name) => document.getElementById(P + name);

  const header = byId('header');
  const drawer = byId('drawer');
  const modal = byId('modal');
  const modalTitle = byId('modal_title');
  const modalSub = byId('modal_sub');
  const player = byId('player');
  const playerCard = byId('player_card');
  const playerFrame = byId('player_frame');
  const playerQuote = byId('player_quote');
  const chatBox = byId('chat_box');
  const toast = byId('toast');

  let toastTimer = null;
  function showToast(message) {
    if (!toast) return;
    toast.textContent = message;
    toast.classList.add(P + 'show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.classList.remove(P + 'show'), 3200);
  }

  /* ---------- Đổ bóng header khi cuộn (passive + rAF) ---------- */
  let ticking = false;
  function updateHeader() {
    if (header) header.classList.toggle(P + 'scrolled', window.scrollY > 18);
    ticking = false;
  }
  window.addEventListener('scroll', () => {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(updateHeader);
  }, { passive: true });
  updateHeader();

  /* ---------- Drawer mobile ---------- */
  function setDrawer(open) {
    if (!drawer) return;
    drawer.classList.toggle(P + 'open', open);
    const burger = byId('burger_btn');
    if (burger) burger.setAttribute('aria-expanded', String(open));
  }
  byId('burger_btn')?.addEventListener('click', () => setDrawer(true));
  byId('drawer_bg')?.addEventListener('click', () => setDrawer(false));
  byId('drawer_close')?.addEventListener('click', () => setDrawer(false));
  drawer?.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setDrawer(false)));

  /* ---------- Menu ngôn ngữ: đóng khi bấm ra ngoài ---------- */
  const langMenu = byId('lang');
  document.addEventListener('click', (event) => {
    if (langMenu?.open && !langMenu.contains(event.target)) langMenu.open = false;
  });

  /* ---------- Footer thu gọn trên mobile ---------- */
  document.querySelectorAll('.' + P + 'footer_h4').forEach((heading) => {
    heading.addEventListener('click', () => heading.parentElement.classList.toggle(P + 'footer_open'));
  });
  /* ---------- CSRF: lấy token khi cần, vì HTML được cache toàn trang ---------- */
  let tokenPromise = null;
  function csrfToken(refresh) {
    if (refresh || !tokenPromise) {
      tokenPromise = fetch(base + 'api/csrf', { credentials: 'same-origin', headers: { Accept: 'application/json' } })
        .then((response) => response.json())
        .then((data) => data.token)
        .catch((error) => { tokenPromise = null; throw error; });
    }
    return tokenPromise;
  }

  async function post(path, payload, retried) {
    const token = await csrfToken(retried);
    const response = await fetch(base + path, {
      method: 'POST',
      credentials: 'same-origin',
      keepalive: true,
      headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-Token': token, 'X-HPT-Locale': body.dataset.locale || 'vi' },
      body: JSON.stringify(payload)
    });
    if (response.status === 419 && !retried) return post(path, payload, true);
    let data = {};
    try { data = await response.json(); } catch (error) { data = { ok: false }; }
    return data;
  }

  async function submitLead(form) {
    const errorBox = form.querySelector('.' + P + 'form_error');
    const button = form.querySelector('[type="submit"]');
    if (errorBox) errorBox.textContent = '';
    if (button) button.disabled = true;
    try {
      const payload = Object.fromEntries(new FormData(form).entries());
      payload.source_page = location.pathname;
      const data = await post('api/leads', payload);
      if (data.ok) {
        // Sự kiện cho Google Tag Manager (không kèm thông tin cá nhân của khách).
        window.dataLayer?.push({ event: 'generate_lead', lead_channel: payload.source_channel || 'form' });
        form.reset();
        closeModal();
        chatBox?.classList.remove(P + 'open');
        showToast(data.message);
        return;
      }
      const message = data.errors ? Object.values(data.errors).join(' ') : (data.message || body.dataset.errorText);
      if (errorBox) errorBox.textContent = message;
      else showToast(message);
    } catch (error) {
      if (errorBox) errorBox.textContent = body.dataset.errorText;
      else showToast(body.dataset.errorText);
    } finally {
      if (button) button.disabled = false;
    }
  }

  document.querySelectorAll('form[data-hpt-lead]').forEach((form) => {
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      submitLead(form);
    });
  });

  /* ---------- Modal báo giá ---------- */
  let lastFocus = null;
  function openModal(options) {
    if (!modal) return;
    const data = options || {};
    lastFocus = document.activeElement;
    modalTitle.textContent = data.title || modalTitle.dataset.default;
    modalSub.textContent = data.text || modalSub.dataset.default;
    const form = modal.querySelector('form');
    form.elements.source_channel.value = data.channel || 'form';
    form.elements.product_code.value = data.code || '';
    form.elements.service_interest.value = data.interest || '';
    if (data.note) form.elements.message.value = data.note;
    form.querySelector('.' + P + 'form_error').textContent = '';
    modal.classList.add(P + 'open');
    modal.setAttribute('aria-hidden', 'false');
    csrfToken().catch(() => {});
    setTimeout(() => form.elements.full_name.focus(), 30);
  }
  function closeModal() {
    if (!modal || !modal.classList.contains(P + 'open')) return;
    modal.classList.remove(P + 'open');
    modal.setAttribute('aria-hidden', 'true');
    lastFocus?.focus?.();
  }
  byId('modal_close')?.addEventListener('click', closeModal);
  modal?.addEventListener('click', (event) => { if (event.target === modal) closeModal(); });

  /* ---------- Video Facade: chỉ tạo iframe/video khi người dùng bấm ---------- */
  let playing = null;
  function createMedia(type, src, title) {
    if (type === 'mp4') {
      const video = document.createElement('video');
      video.src = src;
      video.controls = true;
      video.autoplay = true;
      video.playsInline = true;
      return video;
    }
    const frame = document.createElement('iframe');
    frame.src = src;
    frame.title = title || 'Video';
    frame.allow = 'accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture; fullscreen';
    frame.allowFullscreen = true;
    frame.referrerPolicy = 'strict-origin-when-cross-origin';
    return frame;
  }
  function recordView(type, id) {
    if (id) post('api/view', { type: type, id: Number(id) }).catch(() => {});
  }
  function openPlayer(trigger) {
    const data = trigger.dataset;
    playing = trigger;
    playerFrame.replaceChildren(createMedia(data.videoType, data.videoSrc, data.title));
    playerCard.classList.toggle(P + 'player_vertical', data.videoVertical === '1');
    player.classList.add(P + 'open');
    recordView('video', data.videoId);
  }
  function closePlayer() {
    if (!player || !player.classList.contains(P + 'open')) return;
    player.classList.remove(P + 'open');
    playerFrame.replaceChildren();
    playing = null;
  }
  byId('player_close')?.addEventListener('click', closePlayer);
  player?.addEventListener('click', (event) => { if (event.target === player) closePlayer(); });
  playerQuote?.addEventListener('click', () => {
    const data = playing ? playing.dataset : {};
    closePlayer();
    openModal({ title: data.title, note: data.note, code: data.code, channel: 'video_cta' });
  });

  /* ---------- Ủy quyền sự kiện cho mọi nút mở modal / video ---------- */
  function handleTrigger(trigger) {
    if (trigger.hasAttribute('data-video-src')) {
      if (trigger.hasAttribute('data-video-inline')) {
        const media = createMedia(trigger.dataset.videoType, trigger.dataset.videoSrc, trigger.dataset.title);
        trigger.replaceChildren(media);
        trigger.removeAttribute('data-video-src');
        recordView('video', trigger.dataset.videoId);
        return;
      }
      openPlayer(trigger);
      return;
    }
    openModal({
      title: trigger.dataset.title,
      text: trigger.dataset.text,
      note: trigger.dataset.note,
      code: trigger.dataset.code,
      interest: trigger.dataset.interest,
      channel: trigger.dataset.channel
    });
  }
  document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-hpt-quote], [data-video-src]');
    if (!trigger || trigger.dataset.suppressClick === '1') return;
    event.preventDefault();
    handleTrigger(trigger);
  });
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') { closeModal(); closePlayer(); setDrawer(false); if (langMenu) langMenu.open = false; return; }
    if ((event.key === 'Enter' || event.key === ' ') && event.target.matches('[role="button"][data-hpt-quote], [role="button"][data-video-src]')) {
      event.preventDefault();
      handleTrigger(event.target);
    }
  });

  /* ---------- Trợ lý HPT ---------- */
  function toggleChat() {
    if (!chatBox) return;
    chatBox.classList.toggle(P + 'open');
    if (chatBox.classList.contains(P + 'open')) csrfToken().catch(() => {});
  }
  byId('chat_toggle')?.addEventListener('click', toggleChat);
  document.querySelectorAll('[data-hpt-chat]').forEach((button) => button.addEventListener('click', toggleChat));
  byId('chat_close')?.addEventListener('click', () => chatBox.classList.remove(P + 'open'));
  chatBox?.querySelectorAll('.' + P + 'chat_q').forEach((button) => {
    button.addEventListener('click', () => {
      const chatBody = byId('chat_body');
      const form = byId('chat_form');
      chatBody.querySelector('.' + P + 'chat_ans')?.remove();
      const answer = document.createElement('div');
      answer.className = P + 'chat_ans';
      answer.textContent = button.dataset.reply;
      chatBody.insertBefore(answer, form);
      form.elements.service_interest.value = button.dataset.interest;
      form.classList.add(P + 'open');
      chatBox.scrollTop = chatBox.scrollHeight;
    });
  });

  /* ---------- Nút CTA "nam châm" trên desktop ---------- */
  if (window.matchMedia('(pointer: fine)').matches && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.querySelectorAll('.' + P + 'magnetic, .haiphongtech_media_home_magnetic').forEach((button) => {
      let frame = 0;
      button.addEventListener('mousemove', (event) => {
        cancelAnimationFrame(frame);
        frame = requestAnimationFrame(() => {
          const rect = button.getBoundingClientRect();
          const dx = (event.clientX - (rect.left + rect.width / 2)) * 0.16;
          const dy = (event.clientY - (rect.top + rect.height / 2)) * 0.16;
          button.style.transform = 'translate3d(' + dx.toFixed(1) + 'px,' + dy.toFixed(1) + 'px,0)';
        });
      }, { passive: true });
      button.addEventListener('mouseleave', () => {
        cancelAnimationFrame(frame);
        button.style.transform = 'translate3d(0,0,0)';
      });
    });
  }

  /* ---------- Đếm lượt xem trang chi tiết (trang được cache nên đếm bằng AJAX) ---------- */
  if (body.dataset.viewType && body.dataset.viewId) {
    const key = 'hpt_view_' + body.dataset.viewType + '_' + body.dataset.viewId;
    let seen = false;
    try { seen = sessionStorage.getItem(key) === '1'; sessionStorage.setItem(key, '1'); } catch (error) { seen = false; }
    if (!seen) {
      const run = () => recordView(body.dataset.viewType, body.dataset.viewId);
      if ('requestIdleCallback' in window) requestIdleCallback(run, { timeout: 4000 });
      else setTimeout(run, 1500);
    }
  }
})();
