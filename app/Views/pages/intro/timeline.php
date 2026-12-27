<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

/** Hành trình: mỗi mốc là một thẻ ghim, cuộn tiếp thì mốc sau trượt lên chồng lên mốc trước. */
if ($milestones === []) {
    return;
}
// Kể theo thứ tự thời gian: năm cũ trước.
$items = $milestones;
usort($items, static fn (array $a, array $b): int => [(int) $a['year'], (int) $a['month'], (int) $a['sort_order']] <=> [(int) $b['year'], (int) $b['month'], (int) $b['sort_order']]);
?>
  <section class="haiphongtech_media_intro_pile_section" id="haiphongtech_media_intro_pile">
    <div class="haiphongtech_media_intro_container">
      <div class="haiphongtech_media_intro_section_head haiphongtech_media_intro_reveal">
        <h2 class="haiphongtech_media_intro_section_h2"><?= rich($section['title'], 'intro') ?></h2>
      </div>
      <div class="haiphongtech_media_intro_pile">
<?php foreach ($items as $index => $item): ?>
<?php
    $title = tr($item, 'title');
    $images = json_array($item['images_json']);
    $videos = preg_split('/\R/', (string) $item['video_urls'], -1, PREG_SPLIT_NO_EMPTY) ?: [];
?>
        <article class="haiphongtech_media_intro_pile_card" style="--i:<?= $index ?>">
          <div class="haiphongtech_media_intro_pile_inner">
            <div class="haiphongtech_media_intro_pile_photos haiphongtech_media_intro_pile_count_<?= min(count($images), 3) ?>">
<?php foreach (array_slice($images, 0, 3) as $n => $image): ?>
              <button type="button" class="haiphongtech_media_intro_pile_photo haiphongtech_media_layout_photo" data-zoom="<?= e(media_url($image['path'])) ?>" data-caption="<?= e($item['year'] . ' · ' . $title) ?>"><?= photo($image, $title . ' ' . ($n + 1)) ?></button>
<?php endforeach; ?>
              <span class="haiphongtech_media_intro_stamp"><?= (int) $item['year'] ?></span>
            </div>
            <div class="haiphongtech_media_intro_pile_text">
              <span class="haiphongtech_media_intro_pile_date"><?= $item['month'] !== null ? sprintf('%02d/', (int) $item['month']) : '' ?><?= (int) $item['year'] ?></span>
              <h3><?= e($title) ?></h3>
<?php if (tr($item, 'text') !== ''): ?>
              <p><?= rich(tr($item, 'text'), 'intro') ?></p>
<?php endif; ?>
<?php if ($videos !== [] || $item['link_url']): ?>
              <div class="haiphongtech_media_intro_pile_links">
<?php foreach (array_slice($videos, 0, 4) as $n => $url): ?>
                <span <?= video_attributes(video_provider($url), $url, ['title' => $title, 'quote_title' => $title, 'vertical' => str_contains($url, '/shorts/') || str_contains($url, 'tiktok')]) ?>>▶ Video<?= count($videos) > 1 ? ' ' . ($n + 1) : '' ?></span>
<?php endforeach; ?>
<?php if ($item['link_url']): ?>
                <a href="<?= e($item['link_url']) ?>"<?= str_starts_with((string) $item['link_url'], 'https://') ? ' target="_blank" rel="noopener"' : '' ?>>↗</a>
<?php endif; ?>
              </div>
<?php endif; ?>
            </div>
          </div>
        </article>
<?php endforeach; ?>
      </div>
    </div>
  </section>
