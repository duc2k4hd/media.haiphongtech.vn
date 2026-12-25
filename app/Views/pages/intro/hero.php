<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
$images = $section['images'];
?>
  <section class="haiphongtech_media_intro_hero" id="haiphongtech_media_intro_top">
    <div class="haiphongtech_media_intro_hero_right_photo haiphongtech_media_layout_photo"><?= photo($images['right'] ?? null, '', true) ?></div>
    <div class="haiphongtech_media_intro_hero_shard_1"></div>
    <div class="haiphongtech_media_intro_hero_shard_2"></div>
    <div class="haiphongtech_media_intro_hero_shard_3"></div>
    <div class="haiphongtech_media_intro_hero_shard_4"></div>

    <div class="haiphongtech_media_intro_container haiphongtech_media_intro_hero_inner">
      <div class="haiphongtech_media_intro_hero_left">
        <span class="haiphongtech_media_intro_hero_kicker">
          <span class="haiphongtech_media_intro_hero_dot"></span>
          <span><?= e($data['kicker'] ?? '') ?></span>
        </span>
        <h1 class="haiphongtech_media_intro_hero_big">
          <span class="haiphongtech_media_intro_hero_about"><?= e($data['title_small'] ?? '') ?></span>
          <span class="haiphongtech_media_intro_hero_brand"><?= e($data['title_large'] ?? '') ?></span>
        </h1>
        <p class="haiphongtech_media_intro_hero_sub"><?= rich($section['subtitle'], 'intro') ?></p>
        <div class="haiphongtech_media_intro_hero_badges">
<?php foreach ((array) ($data['chips'] ?? []) as $chip): ?>
          <span class="haiphongtech_media_intro_hero_chip"><?= e($chip) ?></span>
<?php endforeach; ?>
        </div>
      </div>

      <div class="haiphongtech_media_intro_hero_center_card">
        <div class="haiphongtech_media_intro_hero_center_img haiphongtech_media_layout_photo">
          <?= photo($images['card'] ?? null, (string) ($data['card_tag'] ?? ''), true) ?>
          <span class="haiphongtech_media_intro_hero_center_tag"><?= e($data['card_tag'] ?? '') ?></span>
        </div>
        <div class="haiphongtech_media_intro_hero_center_meta">
          <span><?= e($data['card_left'] ?? '') ?></span>
          <strong><?= e($data['card_right'] ?? '') ?></strong>
        </div>
      </div>
    </div>
  </section>
