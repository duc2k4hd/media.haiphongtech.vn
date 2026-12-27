<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

/** Thư viện video: video dài 16:9 và thêm các video ngắn ngoài dải trượt. */
$data = $section['data'];
?>
  <section class="haiphongtech_media_home_section" id="haiphongtech_media_home_videos">
    <div class="haiphongtech_media_home_container">
      <div class="haiphongtech_media_home_sec_head haiphongtech_media_home_reveal">
        <h2 class="haiphongtech_media_home_sec_h2"><?= rich($section['title']) ?></h2>
        <p class="haiphongtech_media_home_sec_sub"><?= rich($section['subtitle']) ?></p>
      </div>

<?php foreach (['long' => $longVideos, 'short' => $moreShorts] as $kind => $videos): ?>
<?php if ($videos !== []): ?>
      <div class="haiphongtech_media_home_videos_<?= $kind ?>">
<?php foreach ($videos as $video): ?>
<?php $title = tr($video, 'title'); ?>
        <article class="haiphongtech_media_home_video">
          <div class="haiphongtech_media_home_video_thumb haiphongtech_media_layout_photo" <?= video_attributes($video['provider'], $video['video_url'], [
              'id' => (int) $video['id'], 'title' => $title, 'quote_title' => $title, 'text' => (string) ($data['video_modal_text'] ?? ''),
              'note' => $title, 'code' => (string) $video['product_codes'], 'vertical' => $kind === 'short',
          ]) ?>>
            <?= photo(['path' => $video['poster_path'], 'w' => $video['poster_w'], 'h' => $video['poster_h']], $title) ?>
            <span class="haiphongtech_media_home_short_play">▶</span>
          </div>
          <h3 class="haiphongtech_media_home_video_title"><a href="<?= e(page_url('video', item_slug($video))) ?>"><?= e($title) ?></a></h3>
        </article>
<?php endforeach; ?>
      </div>
<?php endif; ?>
<?php endforeach; ?>

      <p class="haiphongtech_media_home_more"><a class="haiphongtech_media_home_btn_outline" href="<?= e(page_url('videos')) ?>"><?= e($data['button_all'] ?? '') ?></a></p>
    </div>
  </section>
