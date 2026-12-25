<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
$images = $section['images'];
?>
  <section class="haiphongtech_media_intro_turning_band" id="haiphongtech_media_intro_turning">
    <div class="haiphongtech_media_intro_container haiphongtech_media_intro_reveal">
      <div class="haiphongtech_media_intro_turning_flex">
        <span class="haiphongtech_media_intro_turning_year"><?= e($data['year'] ?? '') ?></span>
        <span class="haiphongtech_media_intro_pill_coral"><?= e($section['title']) ?></span>
      </div>
      <p class="haiphongtech_media_intro_turning_sub"><?= rich($data['text'] ?? '', 'intro') ?></p>
    </div>
  </section>
