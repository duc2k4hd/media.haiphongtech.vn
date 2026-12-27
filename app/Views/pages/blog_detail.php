<?php

declare(strict_types=1);

use App\Models\Setting;

defined('HPT_APP') or exit;

/** Trang bài viết: bìa lớn, thanh tiến độ đọc, mục lục ghim, nút chia sẻ, bài liên quan. */
$title = tr($post, 'title');
$url = absolute_url(page_path('post', $post['slug']));
$zalo = phone_digits(Setting::get('zalo_support'));
$hotline = Setting::get('hotline_primary', '0866 555 212');
// Bài nhập từ website công ty thường có mô tả trùng đoạn mở đầu: khi đó không in lại.
$normalize = static fn (string $text): string => mb_substr((string) preg_replace('/[^\p{L}\p{N}]+/u', '', $text), 0, 60);
$intro = tr($post, 'excerpt');
if ($intro !== '' && str_contains($normalize(html_entity_decode(strip_tags(mb_substr($content['html'], 0, 1500)))), $normalize($intro))) {
    $intro = '';
}
?>
<div class="haiphongtech_media_blog_page" id="haiphongtech_media_blog_page">
  <div class="haiphongtech_media_blog_progress" id="haiphongtech_media_blog_progress"></div>
  <article>
    <header class="haiphongtech_media_blog_hero">
      <div class="haiphongtech_media_blog_hero_img haiphongtech_media_layout_photo" data-drift="0.22"><?= photo(['path' => $post['cover_path'], 'w' => $post['cover_w'], 'h' => $post['cover_h']], $title, true) ?></div>
      <div class="haiphongtech_media_blog_container haiphongtech_media_blog_hero_text">
        <a class="haiphongtech_media_blog_back" href="<?= e(page_url('blogs')) ?>">← <?= e(lang('blog.back')) ?></a>
        <span class="haiphongtech_media_blog_tag haiphongtech_media_blog_tag_<?= e($post['category']) ?>"><?= e(lang("blog.cat.{$post['category']}")) ?></span>
        <h1><?= e($title) ?></h1>
        <p class="haiphongtech_media_blog_meta"><?= format_date($post['published_at']) ?> · <?= e(lang('blog.minutes', ['n' => $minutes])) ?> · <?= e(lang('blog.views', ['n' => (int) $post['views']])) ?></p>
      </div>
    </header>

    <div class="haiphongtech_media_blog_container haiphongtech_media_blog_layout">
      <aside class="haiphongtech_media_blog_side">
<?php if (count($content['headings']) > 1): ?>
        <nav class="haiphongtech_media_blog_toc" aria-label="<?= e(lang('blog.toc')) ?>">
          <strong><?= e(lang('blog.toc')) ?></strong>
<?php foreach ($content['headings'] as $heading): ?>
          <a href="#<?= e($heading['id']) ?>"><?= e($heading['text']) ?></a>
<?php endforeach; ?>
        </nav>
<?php endif; ?>
        <div class="haiphongtech_media_blog_share">
          <strong><?= e(lang('blog.share')) ?></strong>
          <button type="button" data-copy="<?= e($url) ?>" data-done="<?= e(lang('blog.copied')) ?>"><?= e(lang('blog.copy')) ?></button>
          <a href="https://www.facebook.com/sharer/sharer.php?u=<?= e(rawurlencode($url)) ?>" target="_blank" rel="noopener">Facebook</a>
          <a href="https://zalo.me/<?= e($zalo) ?>" target="_blank" rel="noopener">Zalo</a>
        </div>
      </aside>

      <div class="haiphongtech_media_blog_body">
<?php if ($intro !== ''): ?>
        <p class="haiphongtech_media_blog_intro" data-fx="up"><?= e($intro) ?></p>
<?php endif; ?>
        <?= $content['html'] ?>
        <div class="haiphongtech_media_blog_ask haiphongtech_media_blog_ask_wide" data-fx="zoom">
          <h2><?= e(lang('blog.ask_title')) ?></h2>
          <p><?= e(lang('blog.ask_text')) ?></p>
          <div>
            <button type="button" class="haiphongtech_media_blog_btn" data-hpt-quote data-title="<?= e(lang('blog.ask_button')) ?>" data-note="<?= e($title) ?>"><?= e(lang('blog.ask_button')) ?></button>
            <a class="haiphongtech_media_blog_btn haiphongtech_media_blog_btn_line" href="tel:<?= e(phone_digits($hotline)) ?>">☎ <?= e($hotline) ?></a>
          </div>
        </div>
      </div>
    </div>
  </article>

<?php if ($newer !== null || $older !== null): ?>
  <nav class="haiphongtech_media_blog_container haiphongtech_media_blog_siblings">
<?php foreach (['older' => [$older, '←'], 'newer' => [$newer, '→']] as $key => [$item, $arrow]): ?>
<?php if ($item !== null): ?>
    <a class="haiphongtech_media_blog_sibling_<?= $key ?>" href="<?= e(page_url('post', $item['slug'])) ?>" data-fx="<?= $key === 'older' ? 'left' : 'right' ?>"><small><?= $arrow ?> <?= e(lang("blog.{$key}")) ?></small><span><?= e(tr($item, 'title')) ?></span></a>
<?php endif; ?>
<?php endforeach; ?>
  </nav>
<?php endif; ?>

<?php if ($related !== []): ?>
  <section class="haiphongtech_media_blog_container haiphongtech_media_blog_related">
    <h2 data-fx="left"><?= e(lang('blog.related')) ?></h2>
    <div>
<?php foreach ($related as $item): ?>
      <a href="<?= e(page_url('post', $item['slug'])) ?>" data-fx="up">
        <span class="haiphongtech_media_blog_related_img haiphongtech_media_layout_photo"><?= photo(['path' => $item['cover_path'], 'w' => $item['cover_w'], 'h' => $item['cover_h']], tr($item, 'title')) ?></span>
        <strong><?= e(tr($item, 'title')) ?></strong>
      </a>
<?php endforeach; ?>
    </div>
  </section>
<?php endif; ?>

  <button type="button" class="haiphongtech_media_blog_top" id="haiphongtech_media_blog_top" aria-label="<?= e(lang('blog.top')) ?>" hidden>↑</button>
  <dialog class="haiphongtech_media_blog_zoom" id="haiphongtech_media_blog_zoom">
    <button type="button" aria-label="<?= e(lang('modal.close')) ?>">✕</button>
    <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="" width="1200" height="900">
  </dialog>
</div>
