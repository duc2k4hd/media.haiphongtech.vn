/* Admin: theme, sidebar, toast, xác nhận, AJAX, Command Palette, chọn ảnh, upload, sắp xếp, biểu đồ. */
(function () {
  'use strict';

  const root = document.documentElement;
  const base = document.body.dataset.base || '/';
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const $ = (selector, scope) => (scope || document).querySelector(selector);
  const $$ = (selector, scope) => Array.from((scope || document).querySelectorAll(selector));
  const store = (key, value) => { try { localStorage.setItem(key, value); } catch (error) { /* bỏ qua */ } };
  const el = (tag, props, children) => {
    const node = Object.assign(document.createElement(tag), props || {});
    (children || []).forEach((child) => node.append(child));
    return node;
  };

  /* ---------- Toast ---------- */
  function toast(message, type) {
    if (!message) return;
    const node = el('div', { className: 'adm-toast' + (type && type !== 'success' ? ' is-' + type : ''), textContent: message });
    $('#adm-toasts').append(node);
    setTimeout(() => node.remove(), type === 'error' ? 6000 : 3500);
  }
  toast(document.body.dataset.flash, document.body.dataset.flashType);

  async function request(url, options) {
    const response = await fetch(url, Object.assign({
      credentials: 'same-origin',
      headers: { Accept: 'application/json', 'X-CSRF-Token': csrf, 'X-Requested-With': 'XMLHttpRequest' }
    }, options));
    if (response.status === 401) { location.href = base + 'admin/login'; throw new Error('401'); }
    let data;
    try { data = await response.json(); } catch (error) { data = { ok: false, message: 'Máy chủ trả về lỗi (' + response.status + ').' }; }
    return data;
  }

  /* ---------- Theme & sidebar ---------- */
  function toggleTheme() {
    root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
    store('hpt_admin_theme', root.dataset.theme);
  }
  $('#adm-theme')?.addEventListener('click', toggleTheme);
  const sidebar = $('#adm-sidebar');
  $('#adm-menu')?.addEventListener('click', () => {
    if (matchMedia('(max-width: 860px)').matches) {
      sidebar.classList.toggle('is-open');
      return;
    }
    const rail = root.dataset.rail === '1' ? '0' : '1';
    root.dataset.rail = rail;
    store('hpt_admin_rail', rail);
  });
  $('#adm-backdrop')?.addEventListener('click', () => sidebar.classList.remove('is-open'));

  /* ---------- Hộp xác nhận (thay cho confirm của trình duyệt) ---------- */
  const confirmBox = $('#adm-confirm');
  let confirmResolve = null;
  function ask(message) {
    $('#adm-confirm-text').textContent = message;
    confirmBox.hidden = false;
    $('[data-confirm-cancel]', confirmBox).focus();
    return new Promise((resolve) => { confirmResolve = resolve; });
  }
  function answer(value) {
    confirmBox.hidden = true;
    confirmResolve?.(value);
    confirmResolve = null;
  }
  $('[data-confirm-ok]')?.addEventListener('click', () => answer(true));
  $('[data-confirm-cancel]')?.addEventListener('click', () => answer(false));

  /* ---------- Form AJAX ---------- */
  document.addEventListener('submit', async (event) => {
    const form = event.target;
    if (form.dataset.confirm && form.dataset.confirmed !== '1') {
      event.preventDefault();
      if (await ask(form.dataset.confirm)) {
        form.dataset.confirmed = '1';
        form.requestSubmit();
      }
      return;
    }
    delete form.dataset.confirmed;
    if (!form.hasAttribute('data-ajax')) return;
    event.preventDefault();
    const button = event.submitter || $('[type="submit"]', form);
    const action = event.submitter?.getAttribute('formaction') || form.action;
    const label = button?.dataset.busy ? button.textContent : '';
    if (button) {
      button.disabled = true;
      if (label) button.textContent = button.dataset.busy;
    }
    try {
      const data = await request(action, { method: 'POST', body: new FormData(form) });
      if (form.id === 'set-mail') showMailStatus(form, data);
      toast(data.message, data.ok ? 'success' : 'error');
      if (!data.ok) return;
      if (form.hasAttribute('data-ajax-toggle') && typeof data.active === 'boolean') {
        const toggle = $('.adm-toggle', form);
        toggle.classList.toggle('is-on', data.active);
        toggle.setAttribute('aria-checked', String(data.active));
      }
      if (form.dataset.ajaxRemove) form.closest(form.dataset.ajaxRemove)?.remove();
      if (form.hasAttribute('data-ajax-reload')) setTimeout(() => location.reload(), 600);
    } catch (error) {
      toast('Không kết nối được máy chủ.', 'error');
    } finally {
      if (button) {
        button.disabled = false;
        if (label) button.textContent = label;
      }
    }
  });

  /* ---------- Cấu hình email báo giá ---------- */
  function showMailStatus(form, data) {
    const status = $('[data-mail-status]', form);
    // Có data.mail nghĩa là cấu hình đã được lưu, dù gửi thử thất bại.
    if (data.ok || data.mail) {
      const password = form.elements.mail_password;
      if (password.value) {
        password.value = '';
        password.placeholder = '••••••••  (đã lưu)';
      }
    }
    if (!data.mail && !data.ok) return;
    status.className = 'adm-mail-status ' + (data.ok ? 'is-ok' : 'is-bad');
    status.textContent = data.message;
  }
  const mailForm = $('#set-mail');
  if (mailForm) {
    const { mail_host: host, mail_port: port, mail_encryption: encryption } = mailForm.elements;
    mailForm.addEventListener('click', (event) => {
      const preset = event.target.closest('[data-mail-preset]');
      if (!preset) return;
      [host.value, port.value, encryption.value] = preset.dataset.mailPreset.split('|');
    });
    // Đổi kiểu mã hóa thì đổi luôn cổng mặc định tương ứng.
    encryption.addEventListener('change', () => {
      const standard = { ssl: '465', tls: '587' }[encryption.value];
      if (standard && ['25', '465', '587'].includes(port.value)) port.value = standard;
    });
  }

  /* ---------- Đổi trạng thái Lead nhanh ---------- */
  document.addEventListener('change', async (event) => {
    const select = event.target.closest('select[data-lead-id]');
    if (!select) return;
    const body = new FormData();
    body.set('status', select.value);
    const data = await request(base + 'admin/leads/' + select.dataset.leadId, { method: 'POST', body });
    toast(data.message, data.ok ? 'success' : 'error');
    if (data.ok) select.dataset.status = select.value;
  });

  /* ---------- Lọc Lead tức thì ---------- */
  const leadFilter = $('#adm-lead-filter');
  if (leadFilter) {
    let timer = 0;
    let sequence = 0;
    const load = async (page) => {
      const params = new URLSearchParams(new FormData(leadFilter));
      Array.from(params.keys()).forEach((key) => { if (!params.get(key)) params.delete(key); });
      const query = params.toString();
      $('#adm-lead-export').href = base + 'admin/leads/export' + (query ? '?' + query : '');
      history.replaceState(null, '', location.pathname + (query ? '?' + query : ''));
      if (page) params.set('page', page);
      const current = ++sequence;
      const data = await request(base + 'admin/leads/rows?' + params.toString());
      if (current === sequence && data.ok) $('#adm-lead-results').innerHTML = data.html;
    };
    leadFilter.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(load, 250); });
    leadFilter.addEventListener('submit', (event) => { event.preventDefault(); load(); });
    $('#adm-lead-results').addEventListener('click', (event) => {
      const link = event.target.closest('a[data-page]');
      if (!link) return;
      event.preventDefault();
      load(link.dataset.page);
    });
  }

  /* ---------- Command Palette Ctrl/Cmd + K ---------- */
  const palette = $('#adm-palette');
  const paletteInput = $('#adm-palette-input');
  const paletteList = $('#adm-palette-list');
  const commands = JSON.parse($('#adm-commands')?.textContent || '[]');
  let results = [];
  let cursor = 0;
  let searchTimer = 0;
  const fold = (text) => text.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd');

  function renderPalette() {
    paletteList.replaceChildren(...results.map((item, index) => {
      const row = el('li', { className: index === cursor ? 'is-active' : '' }, [el('span', { textContent: item.label }), el('small', { textContent: item.group })]);
      row.setAttribute('role', 'option');
      row.addEventListener('click', () => run(item));
      row.addEventListener('mousemove', () => { if (cursor !== index) { cursor = index; renderPalette(); } });
      return row;
    }));
    paletteList.children[cursor]?.scrollIntoView({ block: 'nearest' });
  }
  function searchPalette() {
    const needle = fold(paletteInput.value.trim());
    const local = commands.filter((item) => !needle || fold(item.label).includes(needle));
    results = local;
    cursor = 0;
    renderPalette();
    clearTimeout(searchTimer);
    if (needle.length < 2) return;
    const typed = paletteInput.value;
    searchTimer = setTimeout(async () => {
      const data = await request(base + 'admin/search?q=' + encodeURIComponent(typed.trim()));
      if (typed !== paletteInput.value || !data.ok) return;
      results = local.concat(data.items);
      renderPalette();
    }, 200);
  }
  function openPalette() {
    palette.hidden = false;
    paletteInput.value = '';
    searchPalette();
    paletteInput.focus();
  }
  function run(item) {
    palette.hidden = true;
    if (item.action === 'theme') { toggleTheme(); return; }
    if (item.action === 'cache') { $('#adm-cache-form').requestSubmit(); return; }
    if (item.blank) { window.open(item.url, '_blank', 'noopener'); return; }
    location.href = item.url;
  }
  $('#adm-palette-open')?.addEventListener('click', openPalette);
  paletteInput?.addEventListener('input', searchPalette);
  paletteInput?.addEventListener('keydown', (event) => {
    if (event.key === 'ArrowDown') { cursor = Math.min(results.length - 1, cursor + 1); renderPalette(); event.preventDefault(); }
    if (event.key === 'ArrowUp') { cursor = Math.max(0, cursor - 1); renderPalette(); event.preventDefault(); }
    if (event.key === 'Enter' && results[cursor]) { event.preventDefault(); run(results[cursor]); }
  });

  /* ---------- Chọn ảnh từ thư viện ---------- */
  const picker = $('#adm-picker');
  const pickerGrid = $('#adm-picker-grid');
  const pickerMore = $('#adm-picker-more');
  let pickerTarget = null;
  let pickerPage = 1;

  function setImage(id, path, url) {
    const input = document.getElementById(id);
    const preview = document.getElementById(id + '-preview');
    input.value = path;
    input.dispatchEvent(new Event('change', { bubbles: true }));
    if (!preview) return;
    preview.classList.toggle('is-empty', !path);
    preview.replaceChildren(path ? el('img', { src: url, alt: '', width: 160, height: 100 }) : el('span', { textContent: 'Chưa có ảnh' }));
    const file = input.parentElement.querySelector('input[type="file"]');
    if (file) file.value = '';
  }
  function mediaButton(item) {
    const button = el('button', { type: 'button', className: 'adm-media-item' }, [
      el('img', { src: item.url, alt: item.name, width: item.width, height: item.height, loading: 'lazy' }),
      el('div', { className: 'adm-media-meta' }, [el('strong', { textContent: item.name }), item.width + '×' + item.height + ' · ' + item.size])
    ]);
    button.addEventListener('click', () => { setImage(pickerTarget, item.path, item.url); picker.hidden = true; });
    return button;
  }
  async function loadMedia(page) {
    const data = await request(base + 'admin/media/list?page=' + page);
    if (!data.ok) return toast(data.message, 'error');
    pickerPage = data.page;
    if (page === 1) pickerGrid.replaceChildren();
    pickerGrid.append(...data.items.map(mediaButton));
    pickerMore.hidden = data.page >= data.pages;
  }
  async function uploadFiles(files) {
    const body = new FormData();
    Array.from(files).forEach((file) => body.append('files[]', file));
    toast('Đang tải lên ' + files.length + ' ảnh…', 'warning');
    const data = await request(base + 'admin/media/upload', { method: 'POST', body });
    toast(data.message, data.ok ? 'success' : 'error');
    return data;
  }
  document.addEventListener('click', (event) => {
    const open = event.target.closest('[data-picker]');
    if (open) {
      pickerTarget = open.dataset.picker;
      picker.hidden = false;
      loadMedia(1);
      return;
    }
    const clear = event.target.closest('[data-picker-clear]');
    if (clear) setImage(clear.dataset.pickerClear, '', '');
  });
  $('[data-picker-close]')?.addEventListener('click', () => { picker.hidden = true; });
  pickerMore?.addEventListener('click', () => loadMedia(pickerPage + 1));
  $('#adm-picker-upload')?.addEventListener('change', async (event) => {
    if (!event.target.files.length) return;
    const data = await uploadFiles(event.target.files);
    event.target.value = '';
    if (data.ok) loadMedia(1);
  });

  /* ---------- Kéo-thả upload ở trang Media ---------- */
  const drop = $('#adm-drop');
  if (drop) {
    const send = async (files) => {
      if (!files.length) return;
      const data = await uploadFiles(files);
      if (data.ok) setTimeout(() => location.reload(), 900);
    };
    ['dragenter', 'dragover'].forEach((type) => drop.addEventListener(type, (event) => { event.preventDefault(); drop.classList.add('is-over'); }));
    ['dragleave', 'drop'].forEach((type) => drop.addEventListener(type, (event) => { event.preventDefault(); drop.classList.remove('is-over'); }));
    drop.addEventListener('drop', (event) => send(event.dataTransfer.files));
    $('input[type="file"]', drop).addEventListener('change', (event) => send(event.target.files));
  }

  /* ---------- Sắp xếp section (kéo-thả hoặc nút lên/xuống) ---------- */
  const sortable = $('#adm-sortable');
  if (sortable) {
    let dragged = null;
    const save = async () => {
      const body = new FormData();
      body.set('page', sortable.dataset.page);
      $$('.adm-sort-item', sortable).forEach((item) => body.append('ids[]', item.dataset.id));
      const data = await request(base + 'admin/sections/sort', { method: 'POST', body });
      toast(data.message, data.ok ? 'success' : 'error');
    };
    sortable.addEventListener('dragstart', (event) => {
      dragged = event.target.closest('.adm-sort-item');
      dragged?.classList.add('is-dragging');
      event.dataTransfer.effectAllowed = 'move';
    });
    sortable.addEventListener('dragover', (event) => {
      const over = event.target.closest('.adm-sort-item');
      if (!dragged || !over || over === dragged) return;
      event.preventDefault();
      const rect = over.getBoundingClientRect();
      over[event.clientY > rect.top + rect.height / 2 ? 'after' : 'before'](dragged);
    });
    sortable.addEventListener('drop', (event) => event.preventDefault());
    sortable.addEventListener('dragend', () => {
      if (!dragged) return;
      dragged.classList.remove('is-dragging');
      dragged = null;
      save();
    });
    sortable.addEventListener('click', (event) => {
      const button = event.target.closest('[data-move]');
      if (!button) return;
      const item = button.closest('.adm-sort-item');
      const up = button.dataset.move === 'up';
      const sibling = up ? item.previousElementSibling : item.nextElementSibling;
      if (!sibling) return;
      sibling[up ? 'before' : 'after'](item);
      save();
    });
  }

  /* ---------- Trình soạn section: tab ngôn ngữ, thêm/bớt mục ---------- */
  $$('.adm-tab').forEach((tab) => {
    tab.addEventListener('click', () => {
      $$('.adm-tab').forEach((other) => {
        other.classList.toggle('is-active', other === tab);
        other.setAttribute('aria-selected', String(other === tab));
      });
      $$('[data-pane]').forEach((pane) => { pane.hidden = pane.dataset.pane !== tab.dataset.tab; });
    });
  });
  document.addEventListener('click', (event) => {
    const add = event.target.closest('[data-repeat-add]');
    if (add) {
      const list = add.closest('[data-repeat]');
      const template = $(':scope > template', list);
      const holder = $(':scope > [data-repeat-items]', list);
      const index = Number(list.dataset.next || 0);
      list.dataset.next = String(index + 1);
      holder.insertAdjacentHTML('beforeend', template.innerHTML.split(list.dataset.token).join(String(index)));
      return;
    }
    const remove = event.target.closest('[data-repeat-remove]');
    if (!remove) return;
    const item = remove.closest('[data-repeat-item]');
    if (item.parentElement.children.length <= 1) {
      toast('Cần giữ ít nhất 1 mục. Muốn ẩn hẳn, hãy tắt section.', 'warning');
      return;
    }
    item.remove();
  });

  /* ---------- Tooltip biểu đồ ---------- */
  $$('.adm-chart').forEach((chart) => {
    const tip = el('div', { className: 'adm-tip', hidden: true });
    chart.append(tip);
    chart.addEventListener('pointermove', (event) => {
      const group = event.target.closest('g[data-tip]');
      if (!group) { tip.hidden = true; return; }
      const box = chart.getBoundingClientRect();
      tip.textContent = group.dataset.tip;
      tip.hidden = false;
      const x = Math.min(event.clientX - box.left + 10, box.width - tip.offsetWidth);
      tip.style.transform = 'translate(' + x + 'px,' + Math.max(0, event.clientY - box.top - 34) + 'px)';
    });
    chart.addEventListener('pointerleave', () => { tip.hidden = true; });
  });

  /* ---------- Nút nhanh: chép, đổi trạng thái lead, menu, Ctrl+S ---------- */
  async function copyText(value) {
    try {
      await navigator.clipboard.writeText(value);
    } catch (error) {
      const area = el('textarea', { value: value });
      document.body.append(area);
      area.select();
      document.execCommand('copy');
      area.remove();
    }
    toast('Đã chép: ' + value, 'success');
  }
  document.addEventListener('click', async (event) => {
    const copy = event.target.closest('[data-copy]');
    if (copy) { copyText(copy.dataset.copy); return; }

    const set = event.target.closest('[data-lead-set]');
    if (set) {
      set.disabled = true;
      const body = new FormData();
      body.set('status', set.dataset.leadSet);
      const data = await request(base + 'admin/leads/' + set.dataset.leadId, { method: 'POST', body });
      toast(data.message, data.ok ? 'success' : 'error');
      if (data.ok) setTimeout(() => location.reload(), 500);
      else set.disabled = false;
      return;
    }

    if (event.target.closest('[data-open-menu]')) { sidebar.classList.add('is-open'); return; }

    // Đóng menu bật lên khi bấm ra ngoài.
    $$('details.adm-pop[open]').forEach((pop) => { if (!pop.contains(event.target)) pop.open = false; });
  });
  document.addEventListener('keydown', (event) => {
    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 's') {
      const form = $('form[data-save]');
      if (!form) return;
      event.preventDefault();
      const invalid = form.querySelector(':invalid');
      if (invalid) {
        const pane = invalid.closest('[data-pane]');
        if (pane?.hidden) $('.adm-tab[data-tab="' + pane.dataset.pane + '"]')?.click();
      }
      form.requestSubmit();
    }
  });
  // Trường bắt buộc nằm ở tab đang ẩn: tự mở đúng tab để người dùng thấy lỗi.
  document.addEventListener('invalid', (event) => {
    const pane = event.target.closest('[data-pane]');
    if (pane?.hidden) $('.adm-tab[data-tab="' + pane.dataset.pane + '"]')?.click();
    const details = event.target.closest('details');
    if (details) details.open = true;
  }, true);

  /* ---------- Chọn nhanh để chuyển trang (lọc theo hãng) ---------- */
  document.addEventListener('change', (event) => {
    const jump = event.target.closest('select[data-jump]');
    if (jump) location.href = jump.value;
  });

  /* ---------- Phím tắt chung & đóng hộp thoại ---------- */
  document.addEventListener('keydown', (event) => {
    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
      event.preventDefault();
      palette.hidden ? openPalette() : (palette.hidden = true);
      return;
    }
    if (event.key === 'Escape') {
      palette.hidden = true;
      picker.hidden = true;
      if (!confirmBox.hidden) answer(false);
      sidebar?.classList.remove('is-open');
      $$('details.adm-pop[open]').forEach((pop) => { pop.open = false; });
    }
  });
  [palette, picker, confirmBox].forEach((modal) => modal?.addEventListener('click', (event) => {
    if (event.target !== modal) return;
    if (modal === confirmBox) answer(false);
    else modal.hidden = true;
  }));
})();

/* Soạn bài viết: chèn cú pháp và ảnh vào đúng ô nội dung của ngôn ngữ đang mở */
(function () {
  'use strict';
  const editor = document.querySelector('[data-post-editor]');
  if (!editor) return;
  const area = () => Array.from(editor.querySelectorAll('textarea[data-body]')).find((t) => !t.closest('[data-pane]').hidden);
  const insert = (text) => {
    const target = area();
    if (!target) return;
    const start = target.selectionStart;
    target.setRangeText(text, start, target.selectionEnd, 'end');
    target.focus();
  };
  editor.addEventListener('click', (event) => {
    const button = event.target.closest('[data-snippet]');
    if (button) insert(button.dataset.snippet);
  });
  const picked = document.getElementById('post-insert');
  picked.addEventListener('change', () => {
    if (picked.value) insert('\n![Chú thích ảnh](' + picked.value + ')\n');
    picked.value = '';
  });
})();
