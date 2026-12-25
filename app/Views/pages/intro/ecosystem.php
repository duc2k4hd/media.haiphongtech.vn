<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
$images = $section['images'];
?>
  <section class="haiphongtech_media_intro_matrix_section" id="haiphongtech_media_intro_ecosystem">
    <div class="haiphongtech_media_intro_container haiphongtech_media_intro_reveal">
      <div class="haiphongtech_media_intro_section_head">
        <h2 class="haiphongtech_media_intro_section_h2"><?= rich($section['title'], 'intro') ?></h2>
      </div>

      <div class="haiphongtech_media_intro_matrix_card">
        <div class="haiphongtech_media_intro_matrix_top">
          <strong style="font-size:17px;color:var(--hpti-navy);"><?= e($data['matrix_title'] ?? '') ?></strong>
          <span style="font-size:12.5px;color:var(--hpti-text-muted);"><?= e($data['matrix_domains'] ?? '') ?></span>
        </div>
<?php foreach ((array) ($data['rows'] ?? []) as $row): ?>
        <div class="haiphongtech_media_intro_matrix_row">
          <div class="haiphongtech_media_intro_matrix_group"><?= e($row['group'] ?? '') ?></div>
<?php foreach (['col_left', 'col_right'] as $column): ?>
          <ul class="haiphongtech_media_intro_matrix_list">
<?php foreach ((array) ($row[$column] ?? []) as $item): ?>
            <li><?= e($item) ?></li>
<?php endforeach; ?>
          </ul>
<?php endforeach; ?>
        </div>
<?php endforeach; ?>
      </div>

      <div class="haiphongtech_media_intro_v2_box">
        <div class="haiphongtech_media_intro_v2_pills">
<?php foreach ((array) ($data['upgrade_pills'] ?? []) as $pill): ?>
          <span class="haiphongtech_media_intro_v2_pill"><?= e($pill) ?></span>
<?php endforeach; ?>
        </div>
        <h2 class="haiphongtech_media_intro_section_h2"><?= rich($data['upgrade_title'] ?? '', 'intro') ?></h2>
        <p class="haiphongtech_media_intro_section_sub"><?= rich($data['upgrade_text'] ?? '', 'intro') ?></p>
      </div>
    </div>
  </section>
