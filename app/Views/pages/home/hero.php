<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
?>
  <section class="haiphongtech_media_home_hero" id="haiphongtech_media_home_top">
    <div class="haiphongtech_media_home_hero_orb_1" id="haiphongtech_media_home_orb1"></div>
    <div class="haiphongtech_media_home_hero_orb_2" id="haiphongtech_media_home_orb2"></div>
    <div class="haiphongtech_media_home_hero_shard"></div>

    <div class="haiphongtech_media_home_container haiphongtech_media_home_hero_grid">
      <div>
        <span class="haiphongtech_media_home_hero_kicker">
          <span class="haiphongtech_media_home_hero_dot"></span>
          <span><?= e($data['kicker'] ?? '') ?></span>
        </span>
        <h1 class="haiphongtech_media_home_hero_h1"><?= rich($section['title']) ?></h1>
        <p class="haiphongtech_media_home_hero_p"><?= rich($section['subtitle']) ?></p>
        <div class="haiphongtech_media_home_hero_btns">
          <button type="button" class="haiphongtech_media_home_btn_primary haiphongtech_media_home_magnetic" id="haiphongtech_media_home_open_quote_hero" data-hpt-quote><?= e($data['button_primary'] ?? '') ?></button>
          <a href="#haiphongtech_media_home_shorts" class="haiphongtech_media_home_btn_ghost"><?= e($data['button_secondary'] ?? '') ?></a>
        </div>
        <div class="haiphongtech_media_home_hero_trust">
<?php foreach ((array) ($data['trust'] ?? []) as $item): ?>
          <span><?= e($item) ?></span>
<?php endforeach; ?>
        </div>
      </div>

      <div class="haiphongtech_media_home_hero_stage">
        <div class="haiphongtech_media_home_hero_float_1"><?= e($data['float_top'] ?? '') ?></div>
        <div class="haiphongtech_media_home_hero_float_2"><?= e($data['float_bottom'] ?? '') ?></div>
        <div class="haiphongtech_media_home_hero_card" id="haiphongtech_media_home_tilt_card">
          <div class="haiphongtech_media_home_hero_media haiphongtech_media_layout_photo" id="haiphongtech_media_home_hero_play_trigger" <?= video_attributes(null, $data['video_url'] ?? '', [
              'title'       => (string) ($data['card_action'] ?? ''),
              'quote_title' => (string) ($data['video_modal_title'] ?? ''),
              'text'        => (string) ($data['video_modal_text'] ?? ''),
          ]) ?>>
            <?= photo($section['images']['main'] ?? null, (string) ($data['card_caption'] ?? ''), true) ?>
            <span class="haiphongtech_media_home_hero_play">▶</span>
          </div>
          <div class="haiphongtech_media_home_hero_card_foot">
            <span><?= e($data['card_caption'] ?? '') ?></span>
            <strong style="color:var(--hpth-blue);font-weight:500;"><?= e($data['card_action'] ?? '') ?></strong>
          </div>
        </div>
      </div>
    </div>
  </section>
