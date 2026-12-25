<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
$images = $section['images'];
?>
<?php $crops = [2 => ' haiphongtech_media_intro_crop_left', 4 => ' haiphongtech_media_intro_crop_right']; ?>
  <section class="haiphongtech_media_intro_partners_section" id="haiphongtech_media_intro_partners">
    <div class="haiphongtech_media_intro_container haiphongtech_media_intro_reveal">
      <div class="haiphongtech_media_intro_section_head">
        <div style="margin-bottom:10px;"><span class="haiphongtech_media_intro_pill_orange"><?= e($data['pill'] ?? '') ?></span></div>
        <h2 class="haiphongtech_media_intro_section_h2"><?= rich($section['title'], 'intro') ?></h2>
      </div>

      <div class="haiphongtech_media_intro_logo_wall">
<?php foreach ($brands as $brand): ?>
        <a class="haiphongtech_media_intro_logo_cell" href="<?= e(page_url('brand', $brand['slug'])) ?>"><span class="haiphongtech_media_intro_logo_brand"><?= e($brand['short_name']) ?></span><span class="haiphongtech_media_intro_logo_cat"><?= e(tr($brand, 'wall_note')) ?></span></a>
<?php endforeach; ?>
      </div>

      <h3 class="haiphongtech_media_intro_more_heading"><?= e($data['more_heading'] ?? '') ?></h3>

      <div class="haiphongtech_media_intro_masonry_5">
<?php for ($number = 1; $number <= 5; $number++): ?>
        <div class="haiphongtech_media_intro_masonry_item haiphongtech_media_layout_photo<?= $crops[$number] ?? '' ?>"><?= photo($images['photo_' . $number] ?? null) ?></div>
<?php endfor; ?>
      </div>
    </div>
  </section>
