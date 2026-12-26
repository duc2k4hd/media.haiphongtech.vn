/* Thư viện video: lọc tức thì theo loại, hãng và mã thiết bị. */
(function () {
  'use strict';

  const P = 'haiphongtech_media_layout_';
  const form = document.getElementById(P + 'video_filter');
  if (!form) return;

  const cards = Array.from(document.querySelectorAll('.' + P + 'page_video'));
  const groups = document.querySelectorAll('.' + P + 'page_group');
  const tabs = document.querySelectorAll('.' + P + 'page_tab');
  const count = document.getElementById(P + 'video_count');
  const empty = document.getElementById(P + 'video_empty');
  const input = form.elements.q;
  const brand = form.elements.brand;
  const type = form.elements.type;
  let frame = 0;

  // Bỏ dấu tiếng Việt để gõ "bien tan" vẫn ra "biến tần".
  const fold = (text) => text.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd');
  const index = new Map(cards.map((card) => [card, fold(card.dataset.search)]));

  function apply() {
    const needle = fold(input.value.trim());
    const compact = needle.replace(/[\s-]/g, '');
    let visible = 0;
    cards.forEach((card) => {
      const text = index.get(card);
      const match = (!type.value || card.dataset.type === type.value)
        && (!brand.value || card.dataset.brand === brand.value)
        && (!needle || text.includes(needle) || text.replace(/[\s-]/g, '').includes(compact));
      card.classList.toggle(P + 'page_hidden', !match);
      if (match) visible++;
    });
    groups.forEach((group) => {
      group.classList.toggle(P + 'page_hidden', !group.querySelector('.' + P + 'page_video:not(.' + P + 'page_hidden)'));
    });
    count.textContent = visible;
    empty.classList.toggle(P + 'page_hidden', visible > 0);

    const params = new URLSearchParams();
    if (input.value.trim()) params.set('q', input.value.trim());
    if (type.value) params.set('type', type.value);
    if (brand.value) params.set('brand', brand.value);
    const query = params.toString();
    history.replaceState(null, '', location.pathname + (query ? '?' + query : ''));
  }
  function schedule() {
    cancelAnimationFrame(frame);
    frame = requestAnimationFrame(apply);
  }

  form.addEventListener('submit', (event) => { event.preventDefault(); apply(); });
  input.addEventListener('input', schedule);
  brand.addEventListener('change', schedule);
  tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      type.value = tab.dataset.type;
      tabs.forEach((other) => {
        other.classList.toggle(P + 'page_tab_active', other === tab);
        other.setAttribute('aria-pressed', String(other === tab));
      });
      schedule();
    });
  });
  if (input.value || type.value || brand.value) apply();
})();
/* Trang hãng: lọc tức thì danh sách hãng và sản phẩm; mở rộng danh sách sản phẩm trên mobile. */
(function () {
  'use strict';

  const P = 'haiphongtech_media_layout_';
  const fold = (text) => text.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd');
  const grid = document.getElementById(P + 'products');
  const showAll = document.getElementById(P + 'show_all');

  function openAll() {
    grid?.classList.add(P + 'page_products_open');
    showAll?.remove();
  }
  showAll?.addEventListener('click', openAll);

  function bind(inputId, selector, emptyId, onType) {
    const input = document.getElementById(P + inputId);
    if (!input) return;
    const items = Array.from(document.querySelectorAll(selector));
    const empty = document.getElementById(P + emptyId);
    const index = new Map(items.map((item) => [item, fold(item.dataset.search)]));
    let frame = 0;
    input.addEventListener('input', () => {
      cancelAnimationFrame(frame);
      frame = requestAnimationFrame(() => {
        const needle = fold(input.value.trim());
        const compact = needle.replace(/[\s-]/g, '');
        if (needle && onType) onType();
        let visible = 0;
        items.forEach((item) => {
          const text = index.get(item);
          const match = !needle || text.includes(needle) || text.replace(/[\s-]/g, '').includes(compact);
          item.classList.toggle(P + 'page_hidden', !match);
          if (match) visible++;
        });
        empty?.classList.toggle(P + 'page_hidden', visible > 0);
      });
    });
  }
  bind('brand_search', '.' + P + 'page_brandcard', 'brand_empty');
  bind('product_search', '.' + P + 'page_product', 'product_empty', openAll);
})();
