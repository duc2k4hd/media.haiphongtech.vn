<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
$images = $section['images'];
?>
<?php $tones = ['blue', 'cobalt', 'cyan']; ?>
  <section class="haiphongtech_media_intro_solutions_section">
    <div class="haiphongtech_media_intro_container haiphongtech_media_intro_reveal">
      <div class="haiphongtech_media_intro_section_head">
        <div style="margin-bottom:10px;"><span class="haiphongtech_media_intro_pill_blue"><?= e($data['pill'] ?? '') ?></span></div>
        <h2 class="haiphongtech_media_intro_section_h2"><?= rich($section['title'], 'intro') ?></h2>
      </div>

      <div class="haiphongtech_media_intro_sol_grid">
<?php foreach (array_values((array) ($data['cards'] ?? [])) as $index => $card): ?>
        <div class="haiphongtech_media_intro_sol_card haiphongtech_media_intro_sol_<?= $tones[$index % 3] ?>">
          <div class="haiphongtech_media_intro_sol_body">
            <h3 class="haiphongtech_media_intro_sol_title"><?= e($card['title'] ?? '') ?></h3>
            <ul class="haiphongtech_media_intro_sol_list">
<?php foreach ((array) ($card['items'] ?? []) as $item): ?>
              <li><?= e($item) ?></li>
<?php endforeach; ?>
            </ul>
          </div>
          <div class="haiphongtech_media_intro_sol_photo haiphongtech_media_layout_photo"><?= photo($images['card_' . ($index + 1)] ?? null, (string) ($card['title'] ?? '')) ?></div>
        </div>
<?php endforeach; ?>
      </div>
    </div>
  </section>
