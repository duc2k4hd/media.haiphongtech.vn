<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
$images = $section['images'];
$years = array_values((array) ($data['years'] ?? []));
?>
  <section class="haiphongtech_media_intro_origin_section" id="haiphongtech_media_intro_origin">
    <div class="haiphongtech_media_intro_container haiphongtech_media_intro_scrap">
      <div class="haiphongtech_media_intro_scrap_photos">
<?php foreach ([1, 2, 3] as $index => $number): ?>
        <button type="button" class="haiphongtech_media_intro_scrap_photo haiphongtech_media_intro_scrap_<?= $number ?> haiphongtech_media_layout_photo" data-fx="<?= ['left', 'up', 'zoom'][$index] ?>" data-zoom="<?= e(media_url($images['photo_' . $number]['path'] ?? '')) ?>" data-caption="<?= e($years[$index] ?? '') ?>">
          <?= photo($images['photo_' . $number] ?? null, (string) ($years[$index] ?? '')) ?>
          <span class="haiphongtech_media_intro_stamp"><?= e($years[$index] ?? '') ?></span>
        </button>
<?php endforeach; ?>
      </div>
      <div class="haiphongtech_media_intro_scrap_copy">
        <div class="haiphongtech_media_intro_circled" data-fx="draw">
          <span><?= e($data['note'] ?? '') ?></span>
          <svg viewBox="0 0 420 130" preserveAspectRatio="none" aria-hidden="true"><path pathLength="1" d="M58 108 C 10 92, 2 52, 52 28 C 120 -2, 300 2, 372 22 C 424 38, 428 82, 372 102 C 300 128, 140 130, 62 112 C 40 108, 26 112, 6 124" /></svg>
        </div>
        <h2 class="haiphongtech_media_intro_origin_title" data-fx="right"><?= rich($section['title'], 'intro') ?></h2>
        <p class="haiphongtech_media_intro_origin_desc" data-fx="up"><?= rich($data['text'] ?? '', 'intro') ?></p>
      </div>
    </div>
  </section>
