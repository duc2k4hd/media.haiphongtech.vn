<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
$images = $section['images'];
?>
  <section class="haiphongtech_media_intro_market_section">
    <div class="haiphongtech_media_intro_container haiphongtech_media_intro_reveal">
      <div class="haiphongtech_media_intro_section_head" style="margin-bottom:24px;">
        <div style="margin-bottom:10px;"><span class="haiphongtech_media_intro_pill_blue"><?= e($data['pill'] ?? '') ?></span></div>
        <h2 class="haiphongtech_media_intro_section_h2"><?= rich($section['title'], 'intro') ?></h2>
      </div>
      <div class="haiphongtech_media_intro_market_grid">
<?php foreach (array_values((array) ($data['cards'] ?? [])) as $index => $card): ?>
        <div class="haiphongtech_media_intro_market_card">
          <div class="haiphongtech_media_intro_market_img haiphongtech_media_layout_photo"><?= photo($images['card_' . ($index + 1)] ?? null, (string) ($card['title'] ?? '')) ?></div>
          <h3><?= e($card['title'] ?? '') ?></h3>
          <p><?= rich($card['text'] ?? '', 'intro') ?></p>
        </div>
<?php endforeach; ?>
      </div>
    </div>
  </section>
