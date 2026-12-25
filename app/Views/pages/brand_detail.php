<?php

declare(strict_types=1);

use Core\View;

defined('HPT_APP') or exit;

/** Trang đối tác hãng: dòng sản phẩm, cam kết, video kiểm chứng. */
$lines = [];
foreach (locale_chain() as $code) {
    if ($lines = json_array($brand['product_lines_' . $code] ?? '')) {
        break;
    }
}
$quoteTitle = lang('pages.brand.quote', ['brand' => $brand['name']]);
?>
<section class="haiphongtech_media_layout_page_hero haiphongtech_media_layout_page_hero_compact">
  <div class="haiphongtech_media_layout_container">
    <nav class="haiphongtech_media_layout_page_crumbs" aria-label="Breadcrumb"><a href="<?= e(page_url('home')) ?>"><?= e(lang('pages.breadcrumb.home')) ?></a> / <a href="<?= e(page_url('brands')) ?>"><?= e(lang('nav.brands')) ?></a></nav>
    <h1 class="haiphongtech_media_layout_page_h1"><?= e($brand['name']) ?></h1>
    <p class="haiphongtech_media_layout_page_sub"><?= e(tr($brand, 'summary')) ?></p>
    <div class="haiphongtech_media_layout_page_actions">
      <button type="button" class="haiphongtech_media_layout_page_btn" data-hpt-quote data-title="<?= e($quoteTitle) ?>" data-interest="<?= e($brand['name']) ?>"><?= e($quoteTitle) ?></button>
    </div>
  </div>
</section>
<?= stylesheet_tags('brand_detail') ?>

<section class="haiphongtech_media_layout_page_section">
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

<section class="haiphongtech_media_layout_page_section haiphongtech_media_layout_page_tint">
  <div class="haiphongtech_media_layout_container">
    <h2 class="haiphongtech_media_layout_page_h2"><?= e(lang('pages.brand.videos', ['brand' => $brand['name']])) ?></h2>
<?php if ($videos === []): ?>
    <div class="haiphongtech_media_layout_page_empty">
      <p><?= e(lang('pages.brand.no_videos')) ?></p>
      <button type="button" class="haiphongtech_media_layout_page_btn" data-hpt-quote data-channel="video_cta" data-title="<?= e(lang('pages.videos.request')) ?>" data-interest="<?= e($brand['name']) ?>"><?= e(lang('pages.videos.request')) ?></button>
    </div>
<?php else: ?>
    <div class="haiphongtech_media_layout_page_grid haiphongtech_media_layout_page_grid_4">
<?php foreach ($videos as $video) { View::partial('partials/video_card', ['video' => ['video_type' => 'long'] + $video]); } ?>
    </div>
<?php endif; ?>
  </div>
</section>
