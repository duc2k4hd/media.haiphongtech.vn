<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
$images = $section['images'];
?>
<?php $crops = [1 => ' haiphongtech_media_intro_crop_left', 4 => ' haiphongtech_media_intro_crop_right', 5 => ' haiphongtech_media_intro_crop_right']; ?>
  <section class="haiphongtech_media_intro_team_section">
    <div class="haiphongtech_media_intro_container haiphongtech_media_intro_reveal">
      <div class="haiphongtech_media_intro_section_head">
        <h2 class="haiphongtech_media_intro_section_h2"><?= rich($section['title'], 'intro') ?></h2>
      </div>
      <div class="haiphongtech_media_intro_team_hero haiphongtech_media_layout_photo"><?= photo($images['hero'] ?? null, plain($section['title'])) ?></div>
      <div class="haiphongtech_media_intro_team_strip">
<?php for ($number = 1; $number <= 5; $number++): ?>
        <div class="haiphongtech_media_intro_team_thumb haiphongtech_media_layout_photo<?= $crops[$number] ?? '' ?>"><?= photo($images['thumb_' . $number] ?? null) ?></div>
<?php endfor; ?>
      </div>
    </div>
  </section>
