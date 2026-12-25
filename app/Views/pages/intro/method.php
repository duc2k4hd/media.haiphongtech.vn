<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
$images = $section['images'];
?>
<?php $badgeTones = ['orange', 'blue', 'cyan']; ?>
  <section class="haiphongtech_media_intro_method_section">
    <div class="haiphongtech_media_intro_container haiphongtech_media_intro_method_grid haiphongtech_media_intro_reveal">
      <div>
        <h2 class="haiphongtech_media_intro_method_h2"><?= rich($section['title'], 'intro') ?></h2>
        <p class="haiphongtech_media_intro_method_p"><?= rich($data['text'] ?? '', 'intro') ?></p>
        <button type="button" class="haiphongtech_media_intro_cta_btn" id="haiphongtech_media_intro_open_quote_method" data-hpt-quote><?= e($data['button'] ?? '') ?></button>
        <div class="haiphongtech_media_intro_mini_stats">
<?php foreach ((array) ($data['stats'] ?? []) as $stat): ?>
          <div class="haiphongtech_media_intro_mini_stat">
            <div class="haiphongtech_media_intro_mini_num"><?= e($stat['value'] ?? '') ?></div>
            <div class="haiphongtech_media_intro_mini_lbl"><?= e($stat['label'] ?? '') ?></div>
          </div>
<?php endforeach; ?>
        </div>
      </div>

      <div class="haiphongtech_media_intro_method_visual">
        <div class="haiphongtech_media_intro_float_badges">
<?php foreach (array_values((array) ($data['badges'] ?? [])) as $index => $badge): ?>
          <span class="haiphongtech_media_intro_fbadge haiphongtech_media_intro_fbadge_<?= $badgeTones[$index % 3] ?>"><?= e($badge) ?></span>
<?php endforeach; ?>
        </div>
        <div class="haiphongtech_media_intro_method_screen haiphongtech_media_layout_photo">
          <?= photo($images['screen'] ?? null, (string) ($data['screen_brands'] ?? '')) ?>
          <div class="haiphongtech_media_intro_method_overlay_bar">
            <span><strong><?= e($data['screen_brands'] ?? '') ?></strong></span>
            <span style="color:#10b981;font-weight:500;"><?= e($data['screen_status'] ?? '') ?></span>
          </div>
        </div>
      </div>
    </div>
  </section>
