<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
$images = $section['images'];
?>
  <section class="haiphongtech_media_intro_stage_section">
    <div class="haiphongtech_media_intro_container">
      <div class="haiphongtech_media_intro_stage_grid haiphongtech_media_intro_reveal">
        <div class="haiphongtech_media_intro_stage_side haiphongtech_media_layout_photo haiphongtech_media_intro_crop_left">
          <?= photo($images['side_left'] ?? null, (string) ($data['side_left'] ?? '')) ?>
          <span class="haiphongtech_media_intro_stage_side_cap"><?= e($data['side_left'] ?? '') ?></span>
        </div>
        <div class="haiphongtech_media_intro_video_card haiphongtech_media_layout_photo" id="haiphongtech_media_intro_open_video_hero" <?= video_attributes(null, $data['video_url'] ?? '', [
            'title'       => (string) ($data['video_caption'] ?? ''),
            'quote_title' => (string) ($data['video_modal_title'] ?? ''),
            'text'        => (string) ($data['video_modal_text'] ?? ''),
        ]) ?>>
          <?= photo($images['video'] ?? null) ?>
          <div class="haiphongtech_media_intro_video_overlay">
            <div class="haiphongtech_media_intro_video_years">
              <span><?= e($data['year_from'] ?? '') ?></span>
              <span class="haiphongtech_media_intro_video_arrow">▶</span>
              <span><?= e($data['year_to'] ?? '') ?></span>
            </div>
            <p class="haiphongtech_media_intro_video_caption"><?= e($data['video_caption'] ?? '') ?></p>
          </div>
        </div>
        <div class="haiphongtech_media_intro_stage_side haiphongtech_media_layout_photo haiphongtech_media_intro_crop_right">
          <?= photo($images['side_right'] ?? null, (string) ($data['side_right'] ?? '')) ?>
          <span class="haiphongtech_media_intro_stage_side_cap"><?= e($data['side_right'] ?? '') ?></span>
        </div>
      </div>

      <p class="haiphongtech_media_intro_stage_quote haiphongtech_media_intro_reveal"><?= rich($data['quote'] ?? '', 'intro') ?></p>

      <div class="haiphongtech_media_intro_era_strip haiphongtech_media_intro_reveal">
<?php
$eras = array_values((array) ($data['eras'] ?? []));
$now = array_pop($eras);
$fan = [];
foreach ($images as $slot => $image) {
    if ($slot === 'era_3' || str_starts_with((string) $slot, 'now_')) {
        $fan[] = $image;
    }
}
?>
<?php foreach ($eras as $index => $era): ?>
        <div class="haiphongtech_media_intro_era_item haiphongtech_media_layout_photo<?= $index === 0 ? ' haiphongtech_media_intro_crop_left' : '' ?>">
          <?= photo($images['era_' . ($index + 1)] ?? null, (string) ($era['text'] ?? '')) ?>
          <div class="haiphongtech_media_intro_era_label">
            <span class="haiphongtech_media_intro_era_year"><?= e($era['year'] ?? '') ?></span>
            <span class="haiphongtech_media_intro_era_desc"><?= e($era['text'] ?? '') ?></span>
          </div>
        </div>
<?php endforeach; ?>
<?php if ($now !== null && $fan !== []): ?>
        <div class="haiphongtech_media_intro_fan" data-fan>
<?php foreach ($fan as $index => $image): ?>
          <button type="button" class="haiphongtech_media_intro_fan_slice haiphongtech_media_layout_photo<?= $index === intdiv(count($fan), 2) ? ' haiphongtech_media_intro_fan_open' : '' ?>" aria-label="<?= e($now['year'] . ' ' . ($index + 1)) ?>"><?= photo($image, (string) ($now['text'] ?? '')) ?></button>
<?php endforeach; ?>
          <div class="haiphongtech_media_intro_era_label">
            <span class="haiphongtech_media_intro_era_year"><?= e($now['year'] ?? '') ?></span>
            <span class="haiphongtech_media_intro_era_desc"><?= e($now['text'] ?? '') ?></span>
          </div>
        </div>
<?php endif; ?>
      </div>
    </div>
  </section>
