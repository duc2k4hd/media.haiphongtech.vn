<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

/** Mốc theo năm: tab chọn năm, mỗi mốc gồm ảnh bìa (bấm xem video nếu có), ảnh phụ và nội dung. */
if ($milestones === []) {
    return;
}
$years = [];
foreach ($milestones as $item) {
    $years[(int) $item['year']][] = $item;
}
$first = array_key_first($years);
?>
  <section class="haiphongtech_media_intro_journal" id="haiphongtech_media_intro_journal">
    <div class="haiphongtech_media_intro_container">
      <div class="haiphongtech_media_intro_section_head haiphongtech_media_intro_reveal">
        <h2 class="haiphongtech_media_intro_section_h2"><?= rich($section['title'], 'intro') ?></h2>
<?php if ($section['subtitle'] !== ''): ?>
        <p class="haiphongtech_media_intro_journal_sub"><?= rich($section['subtitle'], 'intro') ?></p>
<?php endif; ?>
      </div>

      <div class="haiphongtech_media_intro_journal_years">
<?php foreach (array_keys($years) as $year): ?>
        <button type="button" class="haiphongtech_media_intro_journal_year<?= $year === $first ? ' haiphongtech_media_intro_journal_year_active' : '' ?>" data-year="<?= $year ?>" aria-pressed="<?= $year === $first ? 'true' : 'false' ?>"><?= $year ?></button>
<?php endforeach; ?>
      </div>

<?php foreach ($years as $year => $items): ?>
      <div class="haiphongtech_media_intro_journal_list<?= $year === $first ? '' : ' haiphongtech_media_intro_journal_hidden' ?>" data-year-panel="<?= $year ?>">
<?php foreach ($items as $item): ?>
<?php
    $title = tr($item, 'title');
    $images = json_array($item['images_json']);
    $videos = array_values(array_filter(preg_split('/\R/', (string) $item['video_urls']) ?: []));
    $cover = $images[0] ?? null;
    if ($cover === null && $videos !== [] && preg_match('#(?:youtu\.be/|shorts/|[?&]v=|embed/)([A-Za-z0-9_-]{11})#', $videos[0], $match)) {
        $cover = ['path' => "https://i.ytimg.com/vi/{$match[1]}/hqdefault.jpg", 'w' => 480, 'h' => 360];
    }
    $player = static fn (string $url): string => video_attributes(video_provider($url), $url, [
        'title' => $title, 'quote_title' => $title, 'note' => $title, 'vertical' => str_contains($url, '/shorts/') || str_contains($url, 'tiktok'),
    ]);
    $date = $item['month'] !== null ? sprintf('%02d/%d', (int) $item['month'], $year) : (string) $year;
?>
        <article class="haiphongtech_media_intro_journal_item<?= $cover === null ? ' haiphongtech_media_intro_journal_text_only' : '' ?>">
<?php if ($cover !== null): ?>
          <div class="haiphongtech_media_intro_journal_media">
            <div class="haiphongtech_media_intro_journal_cover haiphongtech_media_layout_photo" <?= $videos !== [] ? $player($videos[0]) : '' ?>>
              <?= photo($cover, $title) ?>
<?php if ($videos !== []): ?>
              <span class="haiphongtech_media_intro_journal_play">▶</span>
<?php endif; ?>
            </div>
<?php if (count($images) > 1): ?>
            <div class="haiphongtech_media_intro_journal_thumbs">
<?php foreach ($images as $index => $image): ?>
              <button type="button" class="haiphongtech_media_intro_journal_thumb<?= $index === 0 ? ' haiphongtech_media_intro_journal_thumb_active' : '' ?>" data-src="<?= e(media_url($image['path'])) ?>" aria-label="<?= e($title . ' ' . ($index + 1)) ?>">
                <img src="<?= e(media_url($image['path'])) ?>" width="<?= max(1, (int) $image['w']) ?>" height="<?= max(1, (int) $image['h']) ?>" alt="" loading="lazy" decoding="async" />
              </button>
<?php endforeach; ?>
            </div>
<?php endif; ?>
          </div>
<?php endif; ?>
          <div class="haiphongtech_media_intro_journal_body">
            <span class="haiphongtech_media_intro_journal_date"><?= e($date) ?></span>
            <h3 class="haiphongtech_media_intro_journal_h3"><?= e($title) ?></h3>
<?php if (tr($item, 'text') !== ''): ?>
            <p class="haiphongtech_media_intro_journal_p"><?= rich(tr($item, 'text'), 'intro') ?></p>
<?php endif; ?>
<?php if (count($videos) > 1 || $item['link_url']): ?>
            <div class="haiphongtech_media_intro_journal_links">
<?php foreach (array_slice($videos, 1) as $index => $url): ?>
              <span class="haiphongtech_media_intro_journal_link" <?= $player($url) ?>>▶ Video <?= $index + 2 ?></span>
<?php endforeach; ?>
<?php if ($item['link_url']): ?>
              <a class="haiphongtech_media_intro_journal_link" href="<?= e($item['link_url']) ?>"<?= str_starts_with((string) $item['link_url'], 'https://') ? ' target="_blank" rel="noopener"' : '' ?>><?= e($section['data']['link_label'] ?? '') ?> ↗</a>
<?php endif; ?>
            </div>
<?php endif; ?>
          </div>
        </article>
<?php endforeach; ?>
      </div>
<?php endforeach; ?>
    </div>
  </section>
