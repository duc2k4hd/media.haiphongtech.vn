<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
$images = $section['images'];
?>
<?php
$statements = array_values((array) ($data['statements'] ?? []));
$photoIndex = 0;
$statementIndex = 0;
$tones = ['haiphongtech_media_intro_bento_tall haiphongtech_media_intro_tile_blue', 'haiphongtech_media_intro_bento_tall haiphongtech_media_intro_tile_orange', 'haiphongtech_media_intro_tile_cyan', 'haiphongtech_media_intro_tile_coral'];
// Thứ tự ô theo bản thiết kế: chuỗi = lớp crop của ô ảnh, null = ô tuyên ngôn.
$layout = ['left', '', null, 'top', '', null, 'right', '', null, 'bottom', null, 'left', 'right'];
?>
  <section class="haiphongtech_media_intro_bento_section">
    <div class="haiphongtech_media_intro_container">
      <div class="haiphongtech_media_intro_bento_grid haiphongtech_media_intro_reveal">
<?php foreach ($layout as $crop): ?>
<?php if ($crop === null): ?>
        <div class="haiphongtech_media_intro_bento_tile haiphongtech_media_intro_bento_statement <?= $tones[$statementIndex] ?>">
          <span><?= rich($statements[$statementIndex++] ?? '', 'intro') ?></span>
        </div>
<?php else: ?>
        <div class="haiphongtech_media_intro_bento_tile haiphongtech_media_layout_photo<?= $crop !== '' ? ' haiphongtech_media_intro_crop_' . $crop : '' ?>"><?= photo($images['tile_' . (++$photoIndex)] ?? null) ?></div>
<?php endif; ?>
<?php endforeach; ?>
      </div>
    </div>
  </section>
