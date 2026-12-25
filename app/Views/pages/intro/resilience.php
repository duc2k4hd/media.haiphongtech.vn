<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
$images = $section['images'];
?>
  <section class="haiphongtech_media_intro_resilience_section">
    <div class="haiphongtech_media_intro_container haiphongtech_media_intro_reveal">
      <div class="haiphongtech_media_intro_section_head" style="margin-bottom:28px;">
        <h2 class="haiphongtech_media_intro_section_h2"><?= rich($section['title'], 'intro') ?></h2>
      </div>
      <div class="haiphongtech_media_intro_resilience_box">
        <div class="haiphongtech_media_intro_resilience_img haiphongtech_media_layout_photo"><?= photo($images['photo'] ?? null, plain($section['title'])) ?></div>
        <div class="haiphongtech_media_intro_resilience_callout">
          <div class="haiphongtech_media_intro_resilience_yr"><?= e($data['period'] ?? '') ?></div>
          <p class="haiphongtech_media_intro_resilience_text"><?= rich($data['text'] ?? '', 'intro') ?></p>
        </div>
      </div>
    </div>
  </section>
