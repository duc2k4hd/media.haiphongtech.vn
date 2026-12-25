<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
$images = $section['images'];
?>
<?php $crops = [2 => ' haiphongtech_media_intro_crop_left', 4 => ' haiphongtech_media_intro_crop_right', 5 => ' haiphongtech_media_intro_crop_right']; ?>
  <section class="haiphongtech_media_intro_gallery_section">
    <div class="haiphongtech_media_intro_container">
      <div class="haiphongtech_media_intro_masonry_5 haiphongtech_media_intro_reveal">
<?php for ($number = 1; $number <= 5; $number++): ?>
        <div class="haiphongtech_media_intro_masonry_item haiphongtech_media_layout_photo<?= $crops[$number] ?? '' ?>"><?= photo($images['photo_' . $number] ?? null) ?></div>
<?php endfor; ?>
      </div>
    </div>
  </section>
