<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

/** Danh sách hãng phân phối. */
?>
<section class="haiphongtech_media_layout_page_hero">
  <div class="haiphongtech_media_layout_container">
    <nav class="haiphongtech_media_layout_page_crumbs" aria-label="Breadcrumb"><a href="<?= e(page_url('home')) ?>"><?= e(lang('pages.breadcrumb.home')) ?></a> / <span><?= e(lang('nav.brands')) ?></span></nav>
    <h1 class="haiphongtech_media_layout_page_h1"><?= e(lang('pages.brands.title')) ?></h1>
    <p class="haiphongtech_media_layout_page_sub"><?= e(lang('pages.brands.sub')) ?></p>
  </div>
</section>
<?= stylesheet_tags('brands') ?>

<section class="haiphongtech_media_layout_page_section">
  <div class="haiphongtech_media_layout_container">
    <div class="haiphongtech_media_layout_page_grid">
<?php foreach ($brands as $brand): ?>
      <a class="haiphongtech_media_layout_page_box haiphongtech_media_layout_page_linkbox" href="<?= e(page_url('brand', $brand['slug'])) ?>">
<?php if ($brand['logo_path']): ?>
        <img class="haiphongtech_media_layout_page_logo" src="<?= e(media_url($brand['logo_path'])) ?>" width="<?= max(1, (int) $brand['logo_w']) ?>" height="<?= max(1, (int) $brand['logo_h']) ?>" alt="<?= e($brand['name']) ?>" loading="lazy" decoding="async" />
<?php else: ?>
        <span class="haiphongtech_media_layout_page_wordmark"><?= e($brand['short_name']) ?></span>
<?php endif; ?>
        <span class="haiphongtech_media_layout_page_badge"><?= e(tr($brand, 'wall_note')) ?></span>
        <span class="haiphongtech_media_layout_page_text"><?= e(tr($brand, 'summary')) ?></span>
        <span class="haiphongtech_media_layout_page_more"><?= e(lang('pages.brand.view')) ?> →</span>
      </a>
<?php endforeach; ?>
    </div>
  </div>
</section>
