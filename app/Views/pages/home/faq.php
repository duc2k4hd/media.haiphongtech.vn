<?php

declare(strict_types=1);

defined('HPT_APP') or exit;
?>
  <section class="haiphongtech_media_home_section haiphongtech_media_home_section_tint">
    <div class="haiphongtech_media_home_container">
      <div class="haiphongtech_media_home_sec_head haiphongtech_media_home_reveal">
        <h2 class="haiphongtech_media_home_sec_h2"><?= rich($section['title']) ?></h2>
      </div>
      <div class="haiphongtech_media_home_faq_wrap haiphongtech_media_home_reveal">
<?php foreach (array_values((array) ($section['data']['items'] ?? [])) as $index => $item): ?>
        <div class="haiphongtech_media_home_faq_item<?= $index === 0 ? ' haiphongtech_media_home_faq_open' : '' ?>">
          <button type="button" class="haiphongtech_media_home_faq_btn" aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>">
            <span><?= e($item['question'] ?? '') ?></span>
            <span class="haiphongtech_media_home_faq_icon">+</span>
          </button>
          <div class="haiphongtech_media_home_faq_body"><?= rich($item['answer'] ?? '') ?></div>
        </div>
<?php endforeach; ?>
      </div>
    </div>
  </section>
