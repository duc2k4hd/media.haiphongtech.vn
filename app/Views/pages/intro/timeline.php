<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
$images = $section['images'];
?>
  <section class="haiphongtech_media_intro_timeline_section">
    <div class="haiphongtech_media_intro_container">
      <div class="haiphongtech_media_intro_section_head haiphongtech_media_intro_reveal">
        <h2 class="haiphongtech_media_intro_section_h2"><?= rich($section['title'], 'intro') ?></h2>
      </div>

      <div class="haiphongtech_media_intro_curve_wrap">
        <svg class="haiphongtech_media_intro_curve_svg" viewBox="0 0 800 1120" fill="none" preserveAspectRatio="none" aria-hidden="true">
          <path d="M400 20 C 660 110, 660 270, 400 360 C 140 450, 140 620, 400 720 C 660 820, 660 980, 400 1090" stroke="#0b4fd9" stroke-opacity="0.22" stroke-width="2.5" stroke-dasharray="8 8" />
        </svg>

        <div class="haiphongtech_media_intro_milestone_list">
<?php foreach (array_values((array) ($data['items'] ?? [])) as $index => $item): ?>
          <div class="haiphongtech_media_intro_milestone_row<?= $index % 2 === 1 ? ' haiphongtech_media_intro_milestone_row_rev' : '' ?> haiphongtech_media_intro_reveal">
            <div class="haiphongtech_media_intro_milestone_card haiphongtech_media_layout_photo">
              <?= photo($images['item_' . ($index + 1)] ?? null, (string) ($item['title'] ?? '')) ?>
              <span class="haiphongtech_media_intro_milestone_year_stamp"><?= e($item['year'] ?? '') ?></span>
            </div>
            <div class="haiphongtech_media_intro_milestone_text">
              <span class="haiphongtech_media_intro_milestone_badge"><?= e($item['badge'] ?? '') ?></span>
              <h3 class="haiphongtech_media_intro_milestone_h3"><?= e($item['title'] ?? '') ?></h3>
              <p class="haiphongtech_media_intro_milestone_p"><?= rich($item['text'] ?? '', 'intro') ?></p>
            </div>
          </div>
<?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>
