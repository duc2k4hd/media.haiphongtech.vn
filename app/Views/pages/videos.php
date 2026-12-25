<?php

declare(strict_types=1);

use Core\View;

defined('HPT_APP') or exit;

/** Thư viện video + Shorts, lọc theo hãng / loại / mã thiết bị. */
$needle = mb_strtolower($filter['q']);
$matches = static fn (array $video): bool => ($filter['type'] === '' || $video['video_type'] === $filter['type'])
    && ($filter['brand'] === '' || $video['brand_slug'] === $filter['brand'])
    && ($needle === '' || str_contains(mb_strtolower(implode(' ', [$video['product_codes'], $video['title_vi'], $video['title_en'], $video['title_zh'], $video['title_ko'], $video['brand_name']])), $needle));
$visible = count(array_filter($videos, $matches));
$usedBrands = array_flip(array_filter(array_column($videos, 'brand_slug')));
$groups = ['long' => lang('pages.videos.long'), 'short' => lang('pages.videos.short')];
?>
<section class="haiphongtech_media_layout_page_hero">
  <div class="haiphongtech_media_layout_container">
    <nav class="haiphongtech_media_layout_page_crumbs" aria-label="Breadcrumb"><a href="<?= e(page_url('home')) ?>"><?= e(lang('pages.breadcrumb.home')) ?></a> / <span><?= e(lang('nav.videos')) ?></span></nav>
    <h1 class="haiphongtech_media_layout_page_h1"><?= e(lang('pages.videos.title')) ?></h1>
    <p class="haiphongtech_media_layout_page_sub"><?= e(lang('pages.videos.sub')) ?></p>
    <form class="haiphongtech_media_layout_page_search" id="haiphongtech_media_layout_video_filter" action="<?= e(page_url('videos')) ?>" method="get" role="search">
      <input type="search" name="q" value="<?= e($filter['q']) ?>" maxlength="60" placeholder="<?= e(lang('pages.videos.search')) ?>" aria-label="<?= e(lang('pages.videos.search')) ?>" autocomplete="off" />
      <input type="hidden" name="type" value="<?= e($filter['type']) ?>" />
      <select name="brand" aria-label="<?= e(lang('pages.videos.brand')) ?>">
        <option value=""><?= e(lang('pages.videos.all_brands')) ?></option>
<?php foreach ($brands as $brand): ?>
<?php if (isset($usedBrands[$brand['slug']])): ?>
        <option value="<?= e($brand['slug']) ?>"<?= $filter['brand'] === $brand['slug'] ? ' selected' : '' ?>><?= e($brand['name']) ?></option>
<?php endif; ?>
<?php endforeach; ?>
      </select>
    </form>
  </div>
</section>
<?= stylesheet_tags('videos') ?>

<section class="haiphongtech_media_layout_page_section">
  <div class="haiphongtech_media_layout_container">
    <div class="haiphongtech_media_layout_page_toolbar">
      <div class="haiphongtech_media_layout_page_tabs">
<?php foreach (['' => lang('pages.videos.all_types')] + $groups as $value => $label): ?>
        <button type="button" class="haiphongtech_media_layout_page_tab<?= $filter['type'] === $value ? ' haiphongtech_media_layout_page_tab_active' : '' ?>" data-type="<?= e($value) ?>" aria-pressed="<?= $filter['type'] === $value ? 'true' : 'false' ?>"><?= e($label) ?></button>
<?php endforeach; ?>
      </div>
      <span class="haiphongtech_media_layout_page_count" aria-live="polite"><span id="haiphongtech_media_layout_video_count"><?= $visible ?></span> <?= e(lang('pages.videos.count')) ?></span>
    </div>

<?php foreach ($groups as $type => $label): ?>
<?php
    $items = array_values(array_filter($videos, static fn (array $v): bool => $v['video_type'] === $type));
    if ($items === []) {
        continue;
    }
    $groupVisible = array_filter($items, $matches) !== [];
?>
    <div class="haiphongtech_media_layout_page_group<?= $groupVisible ? '' : ' haiphongtech_media_layout_page_hidden' ?>">
      <h2 class="haiphongtech_media_layout_page_h2"><?= e($label) ?></h2>
      <div class="haiphongtech_media_layout_page_grid<?= $type === 'short' ? ' haiphongtech_media_layout_page_grid_short' : '' ?>">
<?php foreach ($items as $video) { View::partial('partials/video_card', ['video' => $video, 'hidden' => !$matches($video)]); } ?>
      </div>
    </div>
<?php endforeach; ?>

    <div class="haiphongtech_media_layout_page_empty<?= $visible > 0 ? ' haiphongtech_media_layout_page_hidden' : '' ?>" id="haiphongtech_media_layout_video_empty">
      <p><?= e(lang('pages.videos.empty')) ?></p>
      <button type="button" class="haiphongtech_media_layout_page_btn" data-hpt-quote data-channel="video_cta" data-title="<?= e(lang('pages.videos.request')) ?>"><?= e(lang('pages.videos.request')) ?></button>
    </div>
  </div>
</section>
