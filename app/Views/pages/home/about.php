<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

/** Giới thiệu công ty: nội dung chữ cho người đọc và công cụ tìm kiếm, kèm bảng thông tin. */
$data = $section['data'];
?>
  <section class="haiphongtech_media_home_section" id="haiphongtech_media_home_about">
    <div class="haiphongtech_media_home_container haiphongtech_media_home_about">
      <div>
        <h2 class="haiphongtech_media_home_sec_h2"><?= rich($section['title']) ?></h2>
<?php foreach ((array) ($data['blocks'] ?? []) as $block): ?>
        <h3 class="haiphongtech_media_home_about_h3"><?= e($block['title'] ?? '') ?></h3>
        <p class="haiphongtech_media_home_about_p"><?= rich($block['text'] ?? '') ?></p>
<?php endforeach; ?>
      </div>
      <aside>
        <div class="haiphongtech_media_home_about_photo haiphongtech_media_layout_photo">
          <?= photo($section['images']['visual'] ?? null, (string) $section['subtitle']) ?>
        </div>
        <h3 class="haiphongtech_media_home_about_h3"><?= e($section['subtitle']) ?></h3>
        <dl class="haiphongtech_media_home_about_facts">
<?php foreach ((array) ($data['rows'] ?? []) as $row): ?>
          <div><dt><?= e($row['label'] ?? '') ?></dt><dd><?= e($row['value'] ?? '') ?></dd></div>
<?php endforeach; ?>
        </dl>
        <button type="button" class="haiphongtech_media_home_btn_primary" data-hpt-quote><?= e($data['button'] ?? '') ?></button>
      </aside>
    </div>
  </section>
