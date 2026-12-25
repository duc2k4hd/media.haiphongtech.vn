<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
$images = $section['images'];
?>
  <section class="haiphongtech_media_intro_now_section">
    <div class="haiphongtech_media_intro_container haiphongtech_media_intro_reveal">
      <div class="haiphongtech_media_intro_now_display">
        <span class="haiphongtech_media_intro_now_2022"><?= e($data['year'] ?? '') ?></span>
        <span class="haiphongtech_media_intro_now_arrow">↗</span>
        <span class="haiphongtech_media_intro_now_word"><?= e($data['word'] ?? '') ?></span>
      </div>
      <div class="haiphongtech_media_intro_now_banner haiphongtech_media_layout_photo"><?= photo($images['banner'] ?? null, plain($section['title'])) ?></div>
    </div>
  </section>
