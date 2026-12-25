<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

$data = $section['data'];
$images = $section['images'];
?>
  <section class="haiphongtech_media_intro_lab_band" id="haiphongtech_media_intro_lab">
    <div class="haiphongtech_media_intro_container haiphongtech_media_intro_reveal">
      <div class="haiphongtech_media_intro_lab_head">
        <span class="haiphongtech_media_intro_pill_cyan"><?= e($data['pill'] ?? '') ?></span>
        <h2 class="haiphongtech_media_intro_lab_h2"><?= rich($section['title'], 'intro') ?></h2>
      </div>

      <div class="haiphongtech_media_intro_lab_stage">
        <div class="haiphongtech_media_intro_lab_main_img haiphongtech_media_layout_photo"><?= photo($images['main'] ?? null, plain($section['title'])) ?></div>
        <div class="haiphongtech_media_intro_lab_kpis">
<?php foreach ((array) ($data['kpis'] ?? []) as $kpi): ?>
          <div class="haiphongtech_media_intro_lab_kpi">
            <div class="haiphongtech_media_intro_lab_kpi_val"><?= e($kpi['value'] ?? '') ?></div>
            <div class="haiphongtech_media_intro_lab_kpi_lbl"><?= e($kpi['label'] ?? '') ?></div>
          </div>
<?php endforeach; ?>
        </div>
      </div>

      <div class="haiphongtech_media_intro_lab_videos">
<?php foreach ($labVideos as $video): ?>
<?php $title = tr($video, 'title'); ?>
        <div class="haiphongtech_media_intro_lab_vid_card" <?= video_attributes($video['provider'], $video['video_url'], [
            'id'          => (int) $video['id'],
            'title'       => $title,
            'quote_title' => 'Video Lab: ' . $title,
            'text'        => (string) ($data['video_modal_text'] ?? ''),
            'note'        => $title,
            'code'        => (string) $video['product_codes'],
        ]) ?>>
          <div class="haiphongtech_media_intro_lab_vid_thumb haiphongtech_media_layout_photo">
            <?= photo(['path' => $video['poster_path'], 'w' => $video['poster_w'], 'h' => $video['poster_h']], $title) ?>
            <span class="haiphongtech_media_intro_lab_vid_play">▶</span>
          </div>
          <div class="haiphongtech_media_intro_lab_vid_title"><?= e($title) ?></div>
        </div>
<?php endforeach; ?>
      </div>

      <div style="text-align:center;">
        <button type="button" class="haiphongtech_media_intro_btn_orange_lg" id="haiphongtech_media_intro_open_quote_lab" data-hpt-quote data-channel="video_cta"><?= e($data['button'] ?? '') ?></button>
      </div>
    </div>
  </section>
