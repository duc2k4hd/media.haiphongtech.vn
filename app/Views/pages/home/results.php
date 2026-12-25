<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
$crops = [4 => ' haiphongtech_media_home_crop_right', 5 => ' haiphongtech_media_home_crop_left'];
?>
  <section class="haiphongtech_media_home_stats_band" id="haiphongtech_media_home_results">
    <div class="haiphongtech_media_home_container">
      <div class="haiphongtech_media_home_sec_head haiphongtech_media_home_reveal">
        <h2 class="haiphongtech_media_home_sec_h2" style="color:#fff;"><?= rich($section['title']) ?></h2>
        <p class="haiphongtech_media_home_sec_sub" style="color:rgba(255,255,255,0.82);"><?= rich($section['subtitle']) ?></p>
      </div>

      <div class="haiphongtech_media_home_stats_grid">
<?php foreach ((array) ($data['stats'] ?? []) as $index => $stat): ?>
        <div class="haiphongtech_media_home_stat_card haiphongtech_media_home_reveal_scale" style="--hpt-delay:<?= $index * 80 ?>ms;">
          <div class="haiphongtech_media_home_stat_num"><span class="haiphongtech_media_home_counter" data-target="<?= (int) ($stat['value'] ?? 0) ?>">0</span><?= e($stat['suffix'] ?? '') ?></div>
          <div class="haiphongtech_media_home_stat_lbl"><?= e($stat['label'] ?? '') ?></div>
        </div>
<?php endforeach; ?>
      </div>

      <div class="haiphongtech_media_home_scroll_ribbon_wrap">
        <div class="haiphongtech_media_home_scroll_ribbon" id="haiphongtech_media_home_ribbon">
<?php foreach ((array) ($data['ribbon'] ?? []) as $index => $caption): ?>
          <div class="haiphongtech_media_home_ribbon_card haiphongtech_media_layout_photo<?= $crops[$index] ?? '' ?>">
            <?= photo($section['images']['ribbon_' . ($index + 1)] ?? null, (string) $caption) ?>
            <span class="haiphongtech_media_home_ribbon_cap"><?= e($caption) ?></span>
          </div>
<?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>
