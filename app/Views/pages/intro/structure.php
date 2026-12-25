<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
$images = $section['images'];
?>
  <section class="haiphongtech_media_intro_board_section">
    <div class="haiphongtech_media_intro_container haiphongtech_media_intro_reveal">
      <div class="haiphongtech_media_intro_big_2026"><?= e($data['year'] ?? '') ?></div>
      <div><span class="haiphongtech_media_intro_pill_coral"><?= e($data['pill'] ?? '') ?></span></div>
      <h2 class="haiphongtech_media_intro_board_company"><?= e($section['title']) ?></h2>
      <span class="haiphongtech_media_intro_board_subpill"><?= e($data['subpill'] ?? '') ?></span>

      <div class="haiphongtech_media_intro_board_grid">
<?php foreach (array_values((array) ($data['blocks'] ?? [])) as $index => $block): ?>
        <div class="haiphongtech_media_intro_board_card">
          <div class="haiphongtech_media_intro_board_photo haiphongtech_media_layout_photo<?= $index === 0 ? ' haiphongtech_media_intro_crop_left' : '' ?>">
            <?= photo($images['block_' . ($index + 1)] ?? null, (string) ($block['name'] ?? '')) ?>
            <span class="haiphongtech_media_intro_board_tag"><?= e($block['tag'] ?? '') ?></span>
          </div>
          <div class="haiphongtech_media_intro_board_body">
            <div class="haiphongtech_media_intro_board_name"><?= e($block['name'] ?? '') ?></div>
            <div class="haiphongtech_media_intro_board_role"><?= e($block['role'] ?? '') ?></div>
          </div>
        </div>
<?php endforeach; ?>
      </div>
    </div>
  </section>
