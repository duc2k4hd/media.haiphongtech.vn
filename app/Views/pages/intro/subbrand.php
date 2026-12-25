<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
$images = $section['images'];
?>
<?php $tones = ['var(--hpti-orange)', 'var(--hpti-cyan)', 'var(--hpti-teal)', 'var(--hpti-blue)']; ?>
  <section class="haiphongtech_media_intro_subbrand_section">
    <div class="haiphongtech_media_intro_container haiphongtech_media_intro_reveal">
      <div class="haiphongtech_media_intro_subbrand_pills">
<?php foreach (array_values((array) ($data['pills'] ?? [])) as $index => $pill): ?>
        <span class="haiphongtech_media_intro_sub_pill" style="background:<?= $tones[$index % 4] ?>;"><?= e($pill) ?></span>
<?php endforeach; ?>
      </div>
      <h2 class="haiphongtech_media_intro_section_h2"><?= rich($section['title'], 'intro') ?></h2>
      <p class="haiphongtech_media_intro_section_sub" style="max-width:680px;margin:12px auto 0;"><?= rich($section['subtitle'], 'intro') ?></p>
    </div>
  </section>
