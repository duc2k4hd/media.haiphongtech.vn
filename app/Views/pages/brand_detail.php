<?php

declare(strict_types=1);

use Core\View;

defined('HPT_APP') or exit;

/** Trang hãng: nhận diện, sản phẩm tiêu biểu, video thực tế, dòng sản phẩm và hãng khác. */
$lines = [];
foreach (locale_chain() as $code) {
    if ($lines = json_array($brand['product_lines_' . $code] ?? '')) {
        break;
    }
}
$quoteTitle = lang('pages.brand.quote', ['brand' => $brand['name']]);
$catalog = preg_match('#^https://#', (string) $brand['catalog_url']) ? (string) $brand['catalog_url'] : '';
$total = number_format((int) $brand['catalog_count'], 0, ',', '.');
?>
<section class="haiphongtech_media_layout_page_hero haiphongtech_media_layout_page_hero_compact">
  <div class="haiphongtech_media_layout_container">
    <nav class="haiphongtech_media_layout_page_crumbs" aria-label="Breadcrumb"><a href="<?= e(page_url('home')) ?>"><?= e(lang('pages.breadcrumb.home')) ?></a> / <a href="<?= e(page_url('brands')) ?>"><?= e(lang('nav.brands')) ?></a></nav>
    <div class="haiphongtech_media_layout_page_brandhead">
<?php if ($brand['logo_path']): ?>
      <span class="haiphongtech_media_layout_page_brandhead_logo"><img src="<?= e(media_url($brand['logo_path'])) ?>" width="<?= max(1, (int) $brand['logo_w']) ?>" height="<?= max(1, (int) $brand['logo_h']) ?>" alt="<?= e($brand['name']) ?>" fetchpriority="high" /></span>
<?php endif; ?>
      <div>
        <h1 class="haiphongtech_media_layout_page_h1"><?= e($brand['name']) ?></h1>
        <p class="haiphongtech_media_layout_page_meta"><?= e(tr($brand, 'wall_note')) ?></p>
      </div>
    </div>
    <p class="haiphongtech_media_layout_page_sub"><?= e(tr($brand, 'summary')) ?></p>
    <div class="haiphongtech_media_layout_page_actions">
      <button type="button" class="haiphongtech_media_layout_page_btn" data-hpt-quote data-title="<?= e($quoteTitle) ?>" data-interest="<?= e($brand['name']) ?>"><?= e($quoteTitle) ?></button>
<?php if ($catalog !== ''): ?>
      <a class="haiphongtech_media_layout_page_btn_ghost" href="<?= e($catalog) ?>" target="_blank" rel="noopener"><?= e(lang('pages.brand.catalog_short')) ?> ↗</a>
<?php endif; ?>
    </div>
  </div>
</section>
<?= stylesheet_tags('brand_detail') ?>

<nav class="haiphongtech_media_layout_page_jump" aria-label="<?= e($brand['name']) ?>">
  <div class="haiphongtech_media_layout_container">
<?php if ($products !== []): ?><a href="#san-pham"><?= e(lang('pages.brand.nav_products')) ?> <b><?= count($products) ?></b></a><?php endif; ?>
<?php if ($videos !== []): ?><a href="#video"><?= e(lang('pages.brand.nav_videos')) ?> <b><?= count($videos) ?></b></a><?php endif; ?>
    <a href="#dong-san-pham"><?= e(lang('pages.brand.nav_info')) ?></a>
  </div>
</nav>

<?php if ($products !== []): ?>
<section class="haiphongtech_media_layout_page_section" id="san-pham">
  <div class="haiphongtech_media_layout_container">
    <div class="haiphongtech_media_layout_page_toolbar">
      <h2 class="haiphongtech_media_layout_page_h2"><?= e(lang('pages.brand.products', ['brand' => $brand['name']])) ?></h2>
<?php if (count($products) > 6): ?>
      <input class="haiphongtech_media_layout_form_input haiphongtech_media_layout_page_filter" type="search" id="haiphongtech_media_layout_product_search" placeholder="<?= e(lang('pages.brand.filter')) ?>" aria-label="<?= e(lang('pages.brand.filter')) ?>" autocomplete="off" />
<?php endif; ?>
    </div>
    <div class="haiphongtech_media_layout_page_products" id="haiphongtech_media_layout_products">
<?php foreach ($products as $product) { View::partial('partials/product_card', ['product' => $product, 'brand' => $brand]); } ?>
    </div>
    <p class="haiphongtech_media_layout_page_empty haiphongtech_media_layout_page_hidden" id="haiphongtech_media_layout_product_empty"><?= e(lang('pages.brand.no_match')) ?></p>
<?php if (count($products) > 6): ?>
    <button type="button" class="haiphongtech_media_layout_page_showall" id="haiphongtech_media_layout_show_all"><?= e(lang('pages.brand.show_all')) ?> (<?= count($products) - 6 ?>)</button>
<?php endif; ?>
<?php if ($catalog !== '' && (int) $brand['catalog_count'] > 0): ?>
    <p class="haiphongtech_media_layout_page_catalog"><a href="<?= e($catalog) ?>" target="_blank" rel="noopener"><?= e(lang('pages.brand.catalog', ['count' => $total, 'brand' => $brand['name']])) ?> →</a></p>
<?php endif; ?>
  </div>
</section>
<?php endif; ?>

<section class="haiphongtech_media_layout_page_section haiphongtech_media_layout_page_tint" id="video">
  <div class="haiphongtech_media_layout_container">
    <div class="haiphongtech_media_layout_page_toolbar">
      <h2 class="haiphongtech_media_layout_page_h2"><?= e(lang('pages.brand.videos', ['brand' => $brand['name']])) ?></h2>
<?php if ($videos !== []): ?>
      <a class="haiphongtech_media_layout_page_more" href="<?= e(page_url('videos') . '?brand=' . $brand['slug']) ?>"><?= e(lang('pages.brand.all_videos')) ?> →</a>
<?php endif; ?>
    </div>
<?php if ($videos === []): ?>
    <div class="haiphongtech_media_layout_page_empty">
      <p><?= e(lang('pages.brand.no_videos')) ?></p>
      <button type="button" class="haiphongtech_media_layout_page_btn" data-hpt-quote data-channel="video_cta" data-title="<?= e(lang('pages.videos.request')) ?>" data-interest="<?= e($brand['name']) ?>"><?= e(lang('pages.videos.request')) ?></button>
    </div>
<?php else: ?>
    <div class="haiphongtech_media_layout_page_grid haiphongtech_media_layout_page_grid_short">
<?php foreach (array_slice($videos, 0, 10) as $video) { View::partial('partials/video_card', ['video' => $video]); } ?>
    </div>
<?php endif; ?>
  </div>
</section>

<section class="haiphongtech_media_layout_page_section" id="dong-san-pham">
  <div class="haiphongtech_media_layout_container haiphongtech_media_layout_page_two">
    <div class="haiphongtech_media_layout_page_box">
      <h2 class="haiphongtech_media_layout_page_box_title"><?= e(lang('pages.brand.lines')) ?></h2>
      <ul class="haiphongtech_media_layout_page_checks">
<?php foreach ($lines as $line): ?>
        <li><?= e($line) ?></li>
<?php endforeach; ?>
      </ul>
    </div>
    <div class="haiphongtech_media_layout_page_box">
      <h2 class="haiphongtech_media_layout_page_box_title"><?= e(lang('pages.brand.commit')) ?></h2>
      <ul class="haiphongtech_media_layout_page_checks">
        <li><?= e(lang('footer.commit_1')) ?></li>
        <li><?= e(lang('footer.commit_2')) ?></li>
        <li><?= e(lang('footer.commit_3')) ?></li>
      </ul>
    </div>
  </div>
</section>

<?php if ($others !== []): ?>
<section class="haiphongtech_media_layout_page_section haiphongtech_media_layout_page_tint">
  <div class="haiphongtech_media_layout_container">
    <h2 class="haiphongtech_media_layout_page_h2"><?= e(lang('pages.brand.others')) ?></h2>
    <div class="haiphongtech_media_layout_page_otherbrands">
<?php foreach ($others as $item): ?>
      <a href="<?= e(page_url('brand', $item['slug'])) ?>"><?= e($item['name']) ?></a>
<?php endforeach; ?>
      <a class="haiphongtech_media_layout_page_otherbrands_all" href="<?= e(page_url('brands')) ?>"><?= e(lang('nav.brands')) ?> →</a>
    </div>
  </div>
</section>
<?php endif; ?>
