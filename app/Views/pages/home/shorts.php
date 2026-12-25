<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
?>
  <section class="haiphongtech_media_home_section haiphongtech_media_home_section_tint" id="haiphongtech_media_home_shorts">
    <div class="haiphongtech_media_home_container">
      <div class="haiphongtech_media_home_shorts_head haiphongtech_media_home_reveal">
        <div>
          <span class="haiphongtech_media_home_pill_orange" style="margin-bottom:8px;"><?= e($data['pill'] ?? '') ?></span>
          <h2 class="haiphongtech_media_home_sec_h2"><?= rich($section['title']) ?></h2>
        </div>
        <div class="haiphongtech_media_home_shorts_controls">
          <button type="button" class="haiphongtech_media_home_circle_btn" id="haiphongtech_media_home_short_prev" aria-label="<?= e(lang('shorts.prev')) ?>">←</button>
          <button type="button" class="haiphongtech_media_home_circle_btn" id="haiphongtech_media_home_short_next" aria-label="<?= e(lang('shorts.next')) ?>">→</button>
        </div>
      </div>

      <div class="haiphongtech_media_home_shorts_track" id="haiphongtech_media_home_shorts_track">
<?php foreach ($shorts as $index => $video): ?>
<?php $title = tr($video, 'title'); ?>
        <div class="haiphongtech_media_home_short_card haiphongtech_media_layout_photo<?= $index === 4 ? ' haiphongtech_media_home_crop_right' : '' ?>" <?= video_attributes($video['provider'], $video['video_url'], [
            'id'          => (int) $video['id'],
            'title'       => $title,
            'quote_title' => 'Video Shorts: ' . $title,
            'text'        => (string) ($data['video_modal_text'] ?? ''),
            'note'        => $title,
            'code'        => (string) $video['product_codes'],
            'vertical'    => true,
        ]) ?>>
          <?= photo(['path' => $video['poster_path'], 'w' => $video['poster_w'], 'h' => $video['poster_h']], $title) ?>
          <span class="haiphongtech_media_home_short_tag"><?= e(tr($video, 'tag') ?: mb_strtoupper((string) $video['brand_name'])) ?></span>
          <span class="haiphongtech_media_home_short_play">▶</span>
          <div class="haiphongtech_media_home_short_info">
            <div class="haiphongtech_media_home_short_title"><?= e($title) ?></div>
            <div class="haiphongtech_media_home_short_meta"><?= e(tr($video, 'meta')) ?></div>
          </div>
        </div>
<?php endforeach; ?>
      </div>
    </div>
  </section>
