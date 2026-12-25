<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
$images = $section['images'];
?>
<?php $years = array_values((array) ($data['years'] ?? [])); ?>
  <section class="haiphongtech_media_intro_origin_section" id="haiphongtech_media_intro_origin">
    <div class="haiphongtech_media_intro_container haiphongtech_media_intro_origin_grid haiphongtech_media_intro_reveal">
      <div class="haiphongtech_media_intro_origin_collage">
<?php foreach (['haiphongtech_media_intro_origin_photo_tall', 'haiphongtech_media_intro_crop_top', 'haiphongtech_media_intro_crop_right'] as $index => $modifier): ?>
        <div class="haiphongtech_media_intro_origin_photo haiphongtech_media_layout_photo <?= $modifier ?>">
          <?= photo($images['photo_' . ($index + 1)] ?? null, (string) ($years[$index] ?? '')) ?>
          <span class="haiphongtech_media_intro_origin_yr"><?= e($years[$index] ?? '') ?></span>
        </div>
<?php endforeach; ?>
      </div>
      <div class="haiphongtech_media_intro_origin_copy">
        <span class="haiphongtech_media_intro_hand_note"><?= e($data['note'] ?? '') ?></span>
        <h2 class="haiphongtech_media_intro_origin_title"><?= rich($section['title'], 'intro') ?></h2>
        <p class="haiphongtech_media_intro_origin_desc"><?= rich($data['text'] ?? '', 'intro') ?></p>
      </div>
    </div>
  </section>
