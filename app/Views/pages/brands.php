<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

/** Danh sách mọi hãng: logo, lĩnh vực, số sản phẩm và video. */
?>
<section class="haiphongtech_media_layout_page_hero haiphongtech_media_layout_page_hero_compact">
  <div class="haiphongtech_media_layout_container">
    <nav class="haiphongtech_media_layout_page_crumbs" aria-label="Breadcrumb"><a href="<?= e(page_url('home')) ?>"><?= e(lang('pages.breadcrumb.home')) ?></a> / <span><?= e(lang('nav.brands')) ?></span></nav>
    <h1 class="haiphongtech_media_layout_page_h1"><?= e(lang('pages.brands.title')) ?></h1>
    <p class="haiphongtech_media_layout_page_sub"><?= e(lang('pages.brands.sub')) ?></p>
    <div class="haiphongtech_media_layout_page_search">
      <input type="search" id="haiphongtech_media_layout_brand_search" placeholder="<?= e(lang('pages.brands.search')) ?>" aria-label="<?= e(lang('pages.brands.search')) ?>" autocomplete="off" />
    </div>
  </div>
</section>
<?= stylesheet_tags('brands') ?>

<section class="haiphongtech_media_layout_page_section">
  <div class="haiphongtech_media_layout_container">
    <div class="haiphongtech_media_layout_page_brands">
<?php foreach ($brands as $brand): ?>
<?php $videoCount = $videoCounts[$brand['id']] ?? 0; ?>
      <a class="haiphongtech_media_layout_page_brandcard" href="<?= e(page_url('brand', $brand['slug'])) ?>" data-search="<?= e(mb_strtolower($brand['name'] . ' ' . tr($brand, 'wall_note'))) ?>">
        <span class="haiphongtech_media_layout_page_brandlogo">
<?php if ($brand['logo_path']): ?>
          <img src="<?= e(media_url($brand['logo_path'])) ?>" width="<?= max(1, (int) $brand['logo_w']) ?>" height="<?= max(1, (int) $brand['logo_h']) ?>" alt="<?= e($brand['name']) ?>" loading="lazy" decoding="async" />
<?php else: ?>
          <span class="haiphongtech_media_layout_page_wordmark"><?= e($brand['short_name']) ?></span>
<?php endif; ?>
        </span>
        <strong><?= e($brand['name']) ?></strong>
        <span class="haiphongtech_media_layout_page_brandnote"><?= e(tr($brand, 'wall_note')) ?></span>
        <span class="haiphongtech_media_layout_page_brandmeta">
<?php if ((int) $brand['catalog_count'] > 0): ?>
          <span><?= e(lang('pages.brands.items', ['count' => number_format((int) $brand['catalog_count'], 0, ',', '.')])) ?></span>
<?php endif; ?>
<?php if ($videoCount > 0): ?>
          <span>▶ <?= e(lang('pages.brands.videos', ['count' => $videoCount])) ?></span>
<?php endif; ?>
        </span>
      </a>
<?php endforeach; ?>
    </div>
    <p class="haiphongtech_media_layout_page_empty haiphongtech_media_layout_page_hidden" id="haiphongtech_media_layout_brand_empty"><?= e(lang('pages.brands.no_match')) ?></p>
  </div>
</section>
