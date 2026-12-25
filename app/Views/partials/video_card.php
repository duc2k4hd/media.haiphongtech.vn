<?php

declare(strict_types=1);

use App\Models\Video;

defined('HPT_APP') or exit;

/** Thẻ video dùng chung: poster WebP + nút Play (Video Facade), không nhúng iframe. */
$title = tr($video, 'title');
$short = $video['video_type'] === 'short';
$codes = Video::codes($video['product_codes']);
$detail = page_url('video', item_slug($video));
$playable = video_source($video['provider'], $video['video_url']) !== null;
$poster = photo(['path' => $video['poster_path'], 'w' => $video['poster_w'], 'h' => $video['poster_h']], $title);
$hidden ??= false;
?>
<article class="haiphongtech_media_layout_page_video<?= $short ? ' haiphongtech_media_layout_page_video_short' : '' ?><?= $hidden ? ' haiphongtech_media_layout_page_hidden' : '' ?>"
  data-type="<?= e($video['video_type']) ?>" data-brand="<?= e($video['brand_slug']) ?>"
  data-search="<?= e(mb_strtolower(implode(' ', [$video['product_codes'], $video['title_vi'], $video['title_en'], $video['title_zh'], $video['title_ko'], $video['brand_name']]))) ?>">
<?php if ($playable): ?>
  <div class="haiphongtech_media_layout_page_thumb haiphongtech_media_layout_photo" <?= video_attributes($video['provider'], $video['video_url'], [
      'id' => (int) $video['id'], 'title' => $title, 'quote_title' => $title, 'text' => '',
      'note' => $title, 'code' => (string) $video['product_codes'], 'vertical' => $short,
  ]) ?>>
    <?= $poster ?>
    <span class="haiphongtech_media_layout_page_play">▶</span>
  </div>
<?php else: ?>
  <a class="haiphongtech_media_layout_page_thumb haiphongtech_media_layout_photo" href="<?= e($detail) ?>" aria-label="<?= e($title) ?>">
    <?= $poster ?>
    <span class="haiphongtech_media_layout_page_play">▶</span>
  </a>
<?php endif; ?>
  <div class="haiphongtech_media_layout_page_video_body">
<?php if ($video['brand_name'] !== null): ?>
    <span class="haiphongtech_media_layout_page_badge"><?= e($video['brand_name']) ?></span>
<?php endif; ?>
    <h3 class="haiphongtech_media_layout_page_h3"><a href="<?= e($detail) ?>"><?= e($title) ?></a></h3>
<?php if ($codes !== []): ?>
    <div class="haiphongtech_media_layout_page_codes">
<?php foreach (array_slice($codes, 0, 4) as $code): ?>
      <span><?= e($code) ?></span>
<?php endforeach; ?>
    </div>
<?php endif; ?>
  </div>
</article>
