<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
$images = $section['images'];
?>
<?php
$cards = array_values((array) ($data['cards'] ?? []));
$tones = ['orange', 'cyan', 'coral'];
$cardIndex = 0;
$photoIndex = 0;
// Chuỗi = ô ảnh (kèm lớp crop), null = ô số liệu.
$layout = ['', null, '', '', null, '', 'right', null];
?>
  <section class="haiphongtech_media_intro_culture_band">
    <div class="haiphongtech_media_intro_container">
      <div class="haiphongtech_media_intro_culture_grid haiphongtech_media_intro_reveal">
<?php foreach ($layout as $crop): ?>
<?php if ($crop === null): ?>
        <div class="haiphongtech_media_intro_culture_tile haiphongtech_media_intro_culture_card haiphongtech_media_intro_tile_<?= $tones[$cardIndex] ?>">
          <div class="haiphongtech_media_intro_culture_big"><?= e($cards[$cardIndex]['big'] ?? '') ?></div>
          <span><?= e($cards[$cardIndex++]['text'] ?? '') ?></span>
        </div>
<?php else: ?>
        <div class="haiphongtech_media_intro_culture_tile haiphongtech_media_layout_photo<?= $crop !== '' ? ' haiphongtech_media_intro_crop_' . $crop : '' ?>"><?= photo($images['tile_' . (++$photoIndex)] ?? null) ?></div>
<?php endif; ?>
<?php endforeach; ?>
      </div>
    </div>
  </section>
