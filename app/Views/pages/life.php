<?php

declare(strict_types=1);

use App\Models\Setting;

defined('HPT_APP') or exit;

/**
 * Trang Nhịp sống HPT: đầu trang ảnh ghép, dải chữ nghiêng, các chương theo chuyên mục
 * (ba kiểu bố cục luân phiên), dải video, tường ảnh và lời mời.
 */
$p = 'haiphongtech_media_life_';
$hotline = Setting::get('hotline_primary', '0866 555 212');
$zalo = phone_digits(Setting::get('zalo_support'));
$words = explode('|', lang('life.words'));
$marquee = explode('|', lang('life.marquee'));
$layouts = ['split', 'bleed', 'scatter'];

/** Ảnh bấm để xem lớn; ảnh trong assets/images/life được ghi chú là ảnh minh họa. */
$shot = static function (array $image, string $title, string $class, string $motion = 'up', int $delay = 0) use ($p): string {
    $demo = str_starts_with((string) $image['path'], 'assets/images/life/');
    return '<button type="button" class="' . $p . 'shot ' . $class . '" data-motion="' . $motion . '" style="--d:' . $delay . 'ms" data-full="' . e(media_url($image['path'])) . '" data-caption="' . e($title) . '">'
        . photo($image, $title)
        . ($demo ? '<span class="' . $p . 'demo">' . e(lang('life.demo')) . '</span>' : '')
        . '</button>';
};
$player = static fn (string $url, string $title): string => video_attributes(video_provider($url), $url, [
    'title' => $title, 'quote_title' => $title, 'note' => $title,
    'vertical' => str_contains($url, '/shorts/') || str_contains($url, 'tiktok'),
]);
?>
<div class="haiphongtech_media_life_page" id="haiphongtech_media_life_page">
  <section class="haiphongtech_media_life_hero" id="haiphongtech_media_life_top">
    <div class="haiphongtech_media_life_container haiphongtech_media_life_hero_grid">
      <div class="haiphongtech_media_life_hero_copy">
        <span class="haiphongtech_media_life_kicker"><?= e(lang('life.kicker')) ?></span>
        <h1 class="haiphongtech_media_life_h1">
          <span><i><?= e(lang('life.title_1')) ?></i></span>
          <span><i><?= e(lang('life.title_2')) ?></i></span>
        </h1>
        <p class="haiphongtech_media_life_rotator" aria-label="<?= e(implode(', ', $words)) ?>">
<?php foreach ($words as $index => $word): ?>
          <b<?= $index === 0 ? ' class="haiphongtech_media_life_on"' : '' ?> aria-hidden="true"><?= e($word) ?></b>
<?php endforeach; ?>
        </p>
        <p class="haiphongtech_media_life_lead"><?= e(lang('life.lead')) ?></p>
        <div class="haiphongtech_media_life_buttons">
          <a class="haiphongtech_media_life_btn haiphongtech_media_life_btn_hot" href="#haiphongtech_media_life_chapters"><?= e(lang('life.btn_explore')) ?> ↓</a>
<?php if ($videos !== []): ?>
          <a class="haiphongtech_media_life_btn" href="#haiphongtech_media_life_videos">▶ <?= e(lang('life.btn_videos')) ?></a>
<?php endif; ?>
          <a class="haiphongtech_media_life_btn" href="#haiphongtech_media_life_join"><?= e(lang('life.btn_join')) ?></a>
        </div>
      </div>
      <div class="haiphongtech_media_life_collage">
<?php foreach ($hero as $index => $image): ?>
        <div class="haiphongtech_media_life_float haiphongtech_media_life_float_<?= $index + 1 ?>" data-speed="<?= [0.10, -0.08, 0.16, -0.12, 0.06][$index] ?>">
          <div class="haiphongtech_media_life_frame haiphongtech_media_layout_photo"><?= photo($image, (string) $image['title'], $index === 0) ?></div>
        </div>
<?php endforeach; ?>
      </div>
    </div>
  </section>

  <div class="haiphongtech_media_life_ribbons" aria-hidden="true">
<?php foreach (['a', 'b'] as $row): ?>
    <div class="haiphongtech_media_life_ribbon haiphongtech_media_life_ribbon_<?= $row ?>">
      <div class="haiphongtech_media_life_track">
<?php for ($copy = 0; $copy < 4; $copy++): ?>
<?php foreach ($marquee as $word): ?>
        <span><?= e($word) ?></span><em>✦</em>
<?php endforeach; ?>
<?php endfor; ?>
      </div>
    </div>
<?php endforeach; ?>
  </div>

<?php if ($chapters === []): ?>
  <p class="haiphongtech_media_life_empty" id="haiphongtech_media_life_chapters"><?= e(lang('life.empty')) ?></p>
<?php else: ?>
  <nav class="haiphongtech_media_life_nav" aria-label="<?= e(lang('quick.label')) ?>">
<?php foreach (array_keys($chapters) as $category): ?>
    <a href="#haiphongtech_media_life_<?= e($category) ?>"><?= e(lang("life.cat.{$category}")) ?></a>
<?php endforeach; ?>
<?php if ($videos !== []): ?>
    <a href="#haiphongtech_media_life_videos">▶ Video</a>
<?php endif; ?>
    <a href="#haiphongtech_media_life_wall"><?= e(lang('life.wall_title')) ?></a>
  </nav>

  <div id="haiphongtech_media_life_chapters">
<?php $number = 0; ?>
<?php foreach ($chapters as $category => $items): ?>
<?php $layout = $layouts[$number % count($layouts)]; $number++; ?>
    <section class="haiphongtech_media_life_chapter haiphongtech_media_life_tone_<?= e($category) ?>" id="haiphongtech_media_life_<?= e($category) ?>">
      <div class="haiphongtech_media_life_container">
        <header class="haiphongtech_media_life_head">
          <span class="haiphongtech_media_life_num" data-motion="zoom"><?= sprintf('%02d', $number) ?></span>
          <div data-motion="right">
            <span class="haiphongtech_media_life_tag"><?= e(lang("life.cat.{$category}")) ?></span>
            <h2 class="haiphongtech_media_life_h2"><?= e(lang("life.head.{$category}")) ?></h2>
          </div>
        </header>

<?php foreach ($items as $position => $item): ?>
<?php
    $title = tr($item, 'title');
    $text = tr($item, 'text');
    $images = json_array($item['images_json']);
    $urls = preg_split('/\R/', (string) $item['video_urls'], -1, PREG_SPLIT_NO_EMPTY) ?: [];
    // Mốc thứ hai trở đi trong cùng chương đổi sang kiểu kế tiếp để trang không lặp.
    $style = $layouts[($number - 1 + $position) % count($layouts)];
    $date = $item['month'] !== null ? sprintf('%02d/%d', (int) $item['month'], (int) $item['year']) : (string) $item['year'];
?>
        <article class="haiphongtech_media_life_story haiphongtech_media_life_story_<?= $style ?><?= $position % 2 === 1 ? ' haiphongtech_media_life_flip' : '' ?>">
          <div class="haiphongtech_media_life_copy" data-motion="<?= $position % 2 === 1 ? 'right' : 'left' ?>">
            <span class="haiphongtech_media_life_date"><?= e($date) ?></span>
            <h3 class="haiphongtech_media_life_h3"><?= e($title) ?></h3>
<?php if ($text !== ''): ?>
            <p><?= rich($text) ?></p>
<?php endif; ?>
<?php if ($urls !== [] || $item['link_url']): ?>
            <div class="haiphongtech_media_life_links">
<?php foreach (array_slice($urls, 0, 4) as $index => $url): ?>
              <span class="haiphongtech_media_life_link" <?= $player($url, $title) ?>>▶ <?= e(lang('life.watch')) ?><?= count($urls) > 1 ? ' ' . ($index + 1) : '' ?></span>
<?php endforeach; ?>
<?php if ($item['link_url']): ?>
              <a class="haiphongtech_media_life_link" href="<?= e($item['link_url']) ?>"<?= str_starts_with((string) $item['link_url'], 'https://') ? ' target="_blank" rel="noopener"' : '' ?>><?= e(lang('life.more')) ?> ↗</a>
<?php endif; ?>
            </div>
<?php endif; ?>
          </div>
<?php if ($images !== []): ?>
          <div class="haiphongtech_media_life_media haiphongtech_media_life_media_<?= min(count($images), 4) ?>">
<?php foreach (array_slice($images, 0, 4) as $index => $image): ?>
            <?= $shot($image, $title, $p . 'm' . ($index + 1), $style === 'scatter' ? 'spin' : ($index === 0 ? 'clip' : 'zoom'), $index * 110) ?>

<?php endforeach; ?>
          </div>
<?php endif; ?>
        </article>
<?php endforeach; ?>
      </div>
    </section>
<?php endforeach; ?>
  </div>

<?php if ($videos !== []): ?>
  <section class="haiphongtech_media_life_videos" id="haiphongtech_media_life_videos">
    <div class="haiphongtech_media_life_container haiphongtech_media_life_bar">
      <h2 class="haiphongtech_media_life_h2" data-motion="left"><?= e(lang('life.videos_title')) ?></h2>
      <div class="haiphongtech_media_life_arrows">
        <button type="button" data-scroll="-1" aria-label="<?= e(lang('shorts.prev')) ?>">←</button>
        <button type="button" data-scroll="1" aria-label="<?= e(lang('shorts.next')) ?>">→</button>
      </div>
    </div>
    <div class="haiphongtech_media_life_reel" id="haiphongtech_media_life_reel">
<?php foreach ($videos as $index => $video): ?>
      <div class="haiphongtech_media_life_clip haiphongtech_media_layout_photo" data-motion="up" style="--d:<?= ($index % 6) * 90 ?>ms" <?= $player($video['url'], (string) $video['title']) ?>>
        <?= $video['poster'] !== null ? photo($video['poster'], (string) $video['title']) : '' ?>
        <span class="haiphongtech_media_life_play">▶</span>
        <span class="haiphongtech_media_life_clip_title"><?= e($video['title']) ?></span>
      </div>
<?php endforeach; ?>
    </div>
  </section>
<?php endif; ?>

  <section class="haiphongtech_media_life_wall" id="haiphongtech_media_life_wall">
    <div class="haiphongtech_media_life_container haiphongtech_media_life_bar">
      <h2 class="haiphongtech_media_life_h2" data-motion="left"><?= e(lang('life.wall_title')) ?></h2>
      <p data-motion="right"><?= e(lang('life.wall_hint')) ?></p>
    </div>
<?php foreach ([0, 1] as $row): ?>
<?php $slice = array_values(array_filter($photos, static fn (int $i): bool => $i % 2 === $row, ARRAY_FILTER_USE_KEY)); ?>
    <div class="haiphongtech_media_life_strip haiphongtech_media_life_strip_<?= $row ?>">
      <div class="haiphongtech_media_life_track">
<?php foreach ([false, true] as $duplicate): ?>
<?php foreach ($slice as $image): ?>
        <button type="button" class="haiphongtech_media_life_tile haiphongtech_media_layout_photo" data-full="<?= e(media_url($image['path'])) ?>" data-caption="<?= e($image['title']) ?>"<?= $duplicate ? ' aria-hidden="true" tabindex="-1"' : '' ?>><?= photo($image, (string) $image['title']) ?></button>
<?php endforeach; ?>
<?php endforeach; ?>
      </div>
    </div>
<?php endforeach; ?>
  </section>
<?php endif; ?>

  <section class="haiphongtech_media_life_join" id="haiphongtech_media_life_join">
    <div class="haiphongtech_media_life_container">
      <h2 class="haiphongtech_media_life_join_h2" data-motion="zoom"><?= e(lang('life.cta_title')) ?></h2>
      <p data-motion="up"><?= e(lang('life.cta_text')) ?></p>
      <div class="haiphongtech_media_life_buttons" data-motion="up">
        <a class="haiphongtech_media_life_btn haiphongtech_media_life_btn_hot" href="tel:<?= e(phone_digits($hotline)) ?>">☎ <?= e(lang('life.call')) ?></a>
        <a class="haiphongtech_media_life_btn" href="https://zalo.me/<?= e($zalo) ?>" target="_blank" rel="noopener"><?= e(lang('life.zalo')) ?></a>
        <button type="button" class="haiphongtech_media_life_btn" data-hpt-quote data-title="<?= e(lang('life.quote')) ?>"><?= e(lang('life.quote')) ?></button>
        <button type="button" class="haiphongtech_media_life_btn haiphongtech_media_life_btn_fun" id="haiphongtech_media_life_confetti">🎉 <?= e(lang('life.party')) ?></button>
      </div>
    </div>
  </section>

  <dialog class="haiphongtech_media_life_lightbox" id="haiphongtech_media_life_lightbox">
    <button type="button" data-close aria-label="<?= e(lang('life.close')) ?>">✕</button>
    <button type="button" data-step="-1" aria-label="<?= e(lang('shorts.prev')) ?>">‹</button>
    <figure><img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="" width="1200" height="900"><figcaption></figcaption></figure>
    <button type="button" data-step="1" aria-label="<?= e(lang('shorts.next')) ?>">›</button>
  </dialog>
</div>
