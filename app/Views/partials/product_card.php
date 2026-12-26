<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

/** Thẻ sản phẩm tiêu biểu: ảnh, tên theo ngôn ngữ, nút báo giá và xem chi tiết. */
$name = tr($product, 'name');
$summary = tr($product, 'summary');
$link = preg_match('#^https://#', (string) $product['link_url']) ? (string) $product['link_url'] : '';
?>
<article class="haiphongtech_media_layout_page_product" data-search="<?= e(mb_strtolower($product['model_code'] . ' ' . $name . ' ' . $product['name_vi'])) ?>">
  <div class="haiphongtech_media_layout_page_product_img">
<?php if ($product['image_path']): ?>
    <img src="<?= e(media_url($product['image_path'])) ?>" width="<?= max(1, (int) $product['image_w']) ?>" height="<?= max(1, (int) $product['image_h']) ?>" alt="<?= e($name) ?>" loading="lazy" decoding="async" />
<?php else: ?>
    <span><?= e($brand['short_name']) ?></span>
<?php endif; ?>
  </div>
  <div class="haiphongtech_media_layout_page_product_body">
    <h3 class="haiphongtech_media_layout_page_product_name" title="<?= e($name) ?>"><?= e($name) ?></h3>
<?php if ($summary !== ''): ?>
    <p class="haiphongtech_media_layout_page_product_text"><?= e($summary) ?></p>
<?php endif; ?>
    <div class="haiphongtech_media_layout_page_product_actions">
      <button type="button" data-hpt-quote data-title="<?= e(lang('pages.brand.quote', ['brand' => $brand['name']])) ?>" data-note="<?= e($name) ?>" data-code="<?= e($product['model_code']) ?>" data-interest="<?= e($brand['name']) ?>"><?= e(lang('pages.brand.item_quote')) ?></button>
<?php if ($link !== ''): ?>
      <a href="<?= e($link) ?>" target="_blank" rel="noopener" aria-label="<?= e(lang('pages.brand.item_detail') . ': ' . $name) ?>"><?= e(lang('pages.brand.item_detail')) ?> ↗</a>
<?php endif; ?>
    </div>
  </div>
</article>
