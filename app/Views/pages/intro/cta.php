<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
$images = $section['images'];
?>
  <section class="haiphongtech_media_intro_closing_cta" id="haiphongtech_media_intro_cta">
    <div class="haiphongtech_media_intro_container haiphongtech_media_intro_reveal">
      <p class="haiphongtech_media_intro_closing_top_note"><?= e($data['note'] ?? '') ?></p>
      <button type="button" class="haiphongtech_media_intro_btn_orange_lg" id="haiphongtech_media_intro_open_quote_explore" data-hpt-quote><?= e($data['button_explore'] ?? '') ?></button>

      <div class="haiphongtech_media_intro_closing_quote_wrap">
        <p class="haiphongtech_media_intro_closing_lead"><?= rich($section['subtitle'], 'intro') ?></p>
        <span class="haiphongtech_media_intro_closing_qmark">“</span>
        <h2 class="haiphongtech_media_intro_closing_h2"><?= rich($section['title'], 'intro') ?></h2>
        <button type="button" class="haiphongtech_media_intro_btn_coral_xl" id="haiphongtech_media_intro_open_quote_final" data-hpt-quote><?= e($data['button_contact'] ?? '') ?></button>
      </div>
    </div>
  </section>
