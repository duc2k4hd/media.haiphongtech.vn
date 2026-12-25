<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

/** Danh sách 6 giải pháp công nghiệp. */
?>
<section class="haiphongtech_media_layout_page_hero">
  <div class="haiphongtech_media_layout_container">
    <nav class="haiphongtech_media_layout_page_crumbs" aria-label="Breadcrumb"><a href="<?= e(page_url('home')) ?>"><?= e(lang('pages.breadcrumb.home')) ?></a> / <span><?= e(lang('nav.solutions')) ?></span></nav>
    <h1 class="haiphongtech_media_layout_page_h1"><?= e(lang('pages.solutions.title')) ?></h1>
    <p class="haiphongtech_media_layout_page_sub"><?= e(lang('pages.solutions.sub')) ?></p>
  </div>
</section>
<?= stylesheet_tags('solutions') ?>

<section class="haiphongtech_media_layout_page_section">
  <div class="haiphongtech_media_layout_container">
    <div class="haiphongtech_media_layout_page_grid">
<?php foreach ($solutions as $index => $solution): ?>
<?php
    $specs = json_array($solution['specs_json']);
    $title = tr($solution, 'title');
    $href = page_url('solution', item_slug($solution));
?>
      <article class="haiphongtech_media_layout_page_card">
        <a class="haiphongtech_media_layout_page_cover haiphongtech_media_layout_photo" href="<?= e($href) ?>" tabindex="-1" aria-hidden="true">
          <?= photo(['path' => $solution['cover_path'], 'w' => $solution['cover_w'], 'h' => $solution['cover_h']], $title) ?>
        </a>
        <div class="haiphongtech_media_layout_page_card_body">
          <span class="haiphongtech_media_layout_page_badge"><?= sprintf('%02d', $index + 1) ?> · <?= e(lang('category.' . $solution['category_tag'])) ?></span>
          <h2 class="haiphongtech_media_layout_page_h3"><a href="<?= e($href) ?>"><?= e($title) ?></a></h2>
          <p class="haiphongtech_media_layout_page_text"><?= e(tr($solution, 'excerpt')) ?></p>
          <div class="haiphongtech_media_layout_page_codes">
<?php foreach ((array) tr_value($specs, 'tags') as $tag): ?>
            <span><?= e($tag) ?></span>
<?php endforeach; ?>
          </div>
          <a class="haiphongtech_media_layout_page_more" href="<?= e($href) ?>"><?= e(lang('pages.solutions.detail')) ?> →</a>
        </div>
      </article>
<?php endforeach; ?>
    </div>
  </div>
</section>
