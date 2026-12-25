<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
?>
  <section class="haiphongtech_media_home_section" id="haiphongtech_media_home_lab">
    <div class="haiphongtech_media_home_container haiphongtech_media_home_lab_grid">
      <div class="haiphongtech_media_home_lab_visual haiphongtech_media_layout_photo haiphongtech_media_home_reveal_left">
        <?= photo($section['images']['visual'] ?? null, (string) ($data['badge'] ?? '')) ?>
        <span class="haiphongtech_media_home_lab_badge"><?= e($data['badge'] ?? '') ?></span>
      </div>
      <div class="haiphongtech_media_home_reveal_right">
        <span class="haiphongtech_media_home_pill_cyan" style="margin-bottom:12px;"><?= e($data['pill'] ?? '') ?></span>
        <h2 class="haiphongtech_media_home_sec_h2"><?= rich($section['title']) ?></h2>
        <ul class="haiphongtech_media_home_check_list">
<?php foreach ((array) ($data['checks'] ?? []) as $check): ?>
          <li class="haiphongtech_media_home_check_item"><span class="haiphongtech_media_home_check_dot">✓</span><span><?= rich($check) ?></span></li>
<?php endforeach; ?>
        </ul>
        <button type="button" class="haiphongtech_media_home_btn_primary haiphongtech_media_home_magnetic" id="haiphongtech_media_home_open_quote_lab" data-hpt-quote data-interest="<?= e($data['badge'] ?? '') ?>"><?= e($data['button'] ?? '') ?></button>
      </div>
    </div>
  </section>
