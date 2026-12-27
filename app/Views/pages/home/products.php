<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

/** Danh mục thiết bị: ô nhóm có ảnh làm tab, lưới sản phẩm bên dưới. */
$data = $section['data'];
?>
  <section class="haiphongtech_media_home_section" id="haiphongtech_media_home_products">
    <div class="haiphongtech_media_home_container">
      <div class="haiphongtech_media_home_sec_head haiphongtech_media_home_reveal">
        <h2 class="haiphongtech_media_home_sec_h2"><?= rich($section['title']) ?></h2>
        <p class="haiphongtech_media_home_sec_sub"><?= rich($section['subtitle']) ?></p>
      </div>

      <div class="haiphongtech_media_home_cats">
<?php foreach ($productGroups as $index => $group): ?>
<?php $first = $group['products'][0]; ?>
        <button type="button" class="haiphongtech_media_home_cat<?= $index === 0 ? ' haiphongtech_media_home_cat_active' : '' ?>" data-group="<?= e($group['key']) ?>" aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>">
          <img src="<?= e(media_url($first['image_path'])) ?>" width="<?= max(1, (int) $first['image_w']) ?>" height="<?= max(1, (int) $first['image_h']) ?>" alt="" loading="lazy" decoding="async" />
          <span><?= e(tr($group['names'], 'name')) ?></span>
        </button>
<?php endforeach; ?>
      </div>

<?php foreach ($productGroups as $index => $group): ?>
      <div class="haiphongtech_media_home_products<?= $index === 0 ? '' : ' haiphongtech_media_home_hidden' ?>" data-group-panel="<?= e($group['key']) ?>">
        <h3 class="haiphongtech_media_layout_sr_only"><?= e(tr($group['names'], 'name')) ?></h3>
<?php foreach ($group['products'] as $product): ?>
<?php $name = tr($product, 'name'); $brandUrl = page_url('brand', $product['brand_slug']); ?>
        <article class="haiphongtech_media_home_product">
          <a class="haiphongtech_media_home_product_img" href="<?= e($brandUrl) ?>">
            <img src="<?= e(media_url($product['image_path'])) ?>" width="<?= max(1, (int) $product['image_w']) ?>" height="<?= max(1, (int) $product['image_h']) ?>" alt="<?= e($name) ?>" loading="lazy" decoding="async" />
          </a>
          <a class="haiphongtech_media_home_product_brand" href="<?= e($brandUrl) ?>"><?= e($product['brand_name']) ?></a>
          <h4 class="haiphongtech_media_home_product_name" title="<?= e($name) ?>"><?= e($name) ?></h4>
          <button type="button" class="haiphongtech_media_home_product_quote" data-hpt-quote data-note="<?= e($name) ?>" data-code="<?= e($product['model_code']) ?>" data-interest="<?= e($product['brand_name']) ?>"><?= e($data['button_quote'] ?? '') ?></button>
        </article>
<?php endforeach; ?>
      </div>
<?php endforeach; ?>

      <p class="haiphongtech_media_home_more"><a class="haiphongtech_media_home_btn_outline" href="<?= e(page_url('brands')) ?>"><?= e($data['button_all'] ?? '') ?></a></p>
    </div>
  </section>
