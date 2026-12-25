<?php

declare(strict_types=1);

use App\Models\Video;
use Core\View;

defined('HPT_APP') or exit;

/** Xem video (Facade) + mã thiết bị + CTA báo giá. */
$title = tr($video, 'title');
$codes = Video::codes($video['product_codes']);
$short = $video['video_type'] === 'short';
$source = video_source($video['provider'], $video['video_url']);
$poster = photo(['path' => $video['poster_path'], 'w' => $video['poster_w'], 'h' => $video['poster_h']], $title, true);
?>
<section class="haiphongtech_media_layout_page_hero haiphongtech_media_layout_page_hero_compact">
  <div class="haiphongtech_media_layout_container">
    <nav class="haiphongtech_media_layout_page_crumbs" aria-label="Breadcrumb"><a href="<?= e(page_url('home')) ?>"><?= e(lang('pages.breadcrumb.home')) ?></a> / <a href="<?= e(page_url('videos')) ?>"><?= e(lang('nav.videos')) ?></a></nav>
    <h1 class="haiphongtech_media_layout_page_h1"><?= e($title) ?></h1>
    <p class="haiphongtech_media_layout_page_meta">
<?php if ($video['brand_name'] !== null): ?>
      <a href="<?= e(page_url('brand', $video['brand_slug'])) ?>"><?= e($video['brand_name']) ?></a> ·
<?php endif; ?>
      <?= format_date($video['created_at']) ?><?= $video['duration_text'] ? ' · ' . e($video['duration_text']) : '' ?> · <?= number_format((int) $video['views'], 0, ',', '.') ?> <?= e(lang('pages.videos.views')) ?>
    </p>
  </div>
</section>
<?= stylesheet_tags('video_detail') ?>

<section class="haiphongtech_media_layout_page_section">
  <div class="haiphongtech_media_layout_container haiphongtech_media_layout_page_split">
    <div>
<?php if ($source !== null): ?>
      <div class="haiphongtech_media_layout_page_player haiphongtech_media_layout_photo<?= $short ? ' haiphongtech_media_layout_page_player_short' : '' ?>" data-video-inline <?= video_attributes($video['provider'], $video['video_url'], [
          'id' => (int) $video['id'], 'title' => $title, 'quote_title' => $title, 'text' => '',
      ]) ?>>
        <?= $poster ?>
        <span class="haiphongtech_media_layout_page_play">▶</span>
      </div>
<?php else: ?>
      <div class="haiphongtech_media_layout_page_player haiphongtech_media_layout_photo<?= $short ? ' haiphongtech_media_layout_page_player_short' : '' ?>">
        <?= $poster ?>
        <div class="haiphongtech_media_layout_page_pending">
          <p><?= e(lang('pages.videos.pending')) ?></p>
          <button type="button" class="haiphongtech_media_layout_page_btn" data-hpt-quote data-channel="video_cta" data-title="<?= e($title) ?>" data-note="<?= e($title) ?>" data-code="<?= e($video['product_codes']) ?>"><?= e(lang('pages.videos.ask')) ?></button>
        </div>
      </div>
<?php endif; ?>
      <div class="haiphongtech_media_layout_page_prose"><p><?= nl2br(e(tr($video, 'description'))) ?></p></div>
    </div>

    <aside class="haiphongtech_media_layout_page_aside">
      <div class="haiphongtech_media_layout_page_box">
        <h2 class="haiphongtech_media_layout_page_box_title"><?= e(lang('pages.videos.codes')) ?></h2>
        <ul class="haiphongtech_media_layout_page_code_list">
<?php foreach ($codes as $code): ?>
          <li><a href="<?= e(page_url('videos') . '?q=' . rawurlencode($code)) ?>" rel="nofollow"><?= e($code) ?></a></li>
<?php endforeach; ?>
        </ul>
        <button type="button" class="haiphongtech_media_layout_page_btn haiphongtech_media_layout_page_btn_block" data-hpt-quote data-channel="video_cta" data-title="<?= e(lang('pages.videos.quote_code')) ?>" data-note="<?= e(implode(', ', $codes)) ?>" data-code="<?= e($video['product_codes']) ?>"><?= e(lang('pages.videos.quote_code')) ?></button>
      </div>
    </aside>
  </div>
</section>

<?php if ($related !== []): ?>
<section class="haiphongtech_media_layout_page_section haiphongtech_media_layout_page_tint">
  <div class="haiphongtech_media_layout_container">
    <h2 class="haiphongtech_media_layout_page_h2"><?= e(lang('pages.videos.related')) ?></h2>
    <div class="haiphongtech_media_layout_page_grid haiphongtech_media_layout_page_grid_4">
<?php foreach ($related as $item) { View::partial('partials/video_card', ['video' => ['video_type' => 'long'] + $item]); } ?>
    </div>
  </div>
</section>
<?php endif; ?>
