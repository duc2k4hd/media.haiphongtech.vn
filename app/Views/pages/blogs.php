<?php

declare(strict_types=1);

use App\Controllers\BlogController;
use App\Models\Post;

defined('HPT_APP') or exit;

/** Trang blog: đầu trang chữ lớn, bài nổi bật, danh sách kiểu mục lục tạp chí và cột đọc nhiều. */
$p = 'haiphongtech_media_blog_';
$minutes = static fn (array $post): string => lang('blog.minutes', ['n' => BlogController::minutes((int) $post['length'])]);
$cover = static fn (array $post, bool $eager = false): string => photo(['path' => $post['cover_path'], 'w' => $post['cover_w'], 'h' => $post['cover_h']], tr($post, 'title'), $eager);
$used = array_unique(array_column($posts, 'category'));
?>
<div class="haiphongtech_media_blog_page" id="haiphongtech_media_blog_page">
  <header class="haiphongtech_media_blog_masthead">
    <div class="haiphongtech_media_blog_container">
      <span class="haiphongtech_media_blog_kicker"><?= e(lang('blog.kicker')) ?></span>
      <h1 class="haiphongtech_media_blog_h1">
<?php foreach (preg_split('/(?<=[,，])\s*/u', lang('blog.title')) ?: [] as $index => $part): ?>
        <span><i style="--d:<?= $index * 160 ?>ms"><?= e($part) ?></i></span>
<?php endforeach; ?>
      </h1>
      <p class="haiphongtech_media_blog_lead"><?= e(lang('blog.lead')) ?></p>
      <div class="haiphongtech_media_blog_tools">
        <input type="search" id="haiphongtech_media_blog_search" placeholder="<?= e(lang('blog.search')) ?>" aria-label="<?= e(lang('blog.search')) ?>">
        <div class="haiphongtech_media_blog_filters" role="group" aria-label="<?= e(lang('quick.label')) ?>">
          <button type="button" class="haiphongtech_media_blog_on" data-cat="" aria-pressed="true"><?= e(lang('blog.all')) ?></button>
<?php foreach (array_keys(Post::CATEGORIES) as $category): ?>
<?php if (in_array($category, $used, true)): ?>
          <button type="button" data-cat="<?= e($category) ?>" aria-pressed="false"><?= e(lang("blog.cat.{$category}")) ?></button>
<?php endif; ?>
<?php endforeach; ?>
        </div>
      </div>
    </div>
    <span class="haiphongtech_media_blog_blob haiphongtech_media_blog_blob_1" data-drift="0.18"></span>
    <span class="haiphongtech_media_blog_blob haiphongtech_media_blog_blob_2" data-drift="-0.12"></span>
  </header>

<?php if ($featured !== null): ?>
  <section class="haiphongtech_media_blog_container haiphongtech_media_blog_feature" data-post data-cat="<?= e($featured['category']) ?>">
    <a class="haiphongtech_media_blog_feature_img haiphongtech_media_layout_photo" href="<?= e(page_url('post', $featured['slug'])) ?>" data-fx="clip" tabindex="-1" aria-hidden="true"><?= $cover($featured, true) ?></a>
    <div class="haiphongtech_media_blog_feature_text" data-fx="right">
      <span class="haiphongtech_media_blog_flag">★ <?= e(lang('blog.featured')) ?></span>
      <h2><a href="<?= e(page_url('post', $featured['slug'])) ?>"><?= e(tr($featured, 'title')) ?></a></h2>
      <p><?= e(tr($featured, 'excerpt')) ?></p>
      <span class="haiphongtech_media_blog_meta"><?= e(lang("blog.cat.{$featured['category']}")) ?> · <?= format_date($featured['published_at']) ?> · <?= e($minutes($featured)) ?></span>
      <a class="haiphongtech_media_blog_btn" href="<?= e(page_url('post', $featured['slug'])) ?>"><?= e(lang('blog.read')) ?> →</a>
    </div>
  </section>
<?php endif; ?>

  <div class="haiphongtech_media_blog_container haiphongtech_media_blog_columns">
    <section class="haiphongtech_media_blog_list">
<?php $number = 0; ?>
<?php foreach ($posts as $post): ?>
<?php if ($featured !== null && (int) $post['id'] === (int) $featured['id']) { continue; } $number++; ?>
      <article class="haiphongtech_media_blog_row" data-post data-cat="<?= e($post['category']) ?>" data-search="<?= e(mb_strtolower($post['title_vi'] . ' ' . tr($post, 'title') . ' ' . tr($post, 'excerpt'))) ?>" data-fx="up">
        <span class="haiphongtech_media_blog_num"><?= sprintf('%02d', $number) ?></span>
        <div class="haiphongtech_media_blog_row_text">
          <span class="haiphongtech_media_blog_tag haiphongtech_media_blog_tag_<?= e($post['category']) ?>"><?= e(lang("blog.cat.{$post['category']}")) ?></span>
          <h2><a href="<?= e(page_url('post', $post['slug'])) ?>"><?= e(tr($post, 'title')) ?></a></h2>
          <p><?= e(tr($post, 'excerpt')) ?></p>
          <span class="haiphongtech_media_blog_meta"><?= format_date($post['published_at']) ?> · <?= e($minutes($post)) ?></span>
        </div>
        <div class="haiphongtech_media_blog_row_img haiphongtech_media_layout_photo"><?= $cover($post) ?></div>
      </article>
<?php endforeach; ?>
<?php if ($number > 20): ?>
      <button type="button" class="haiphongtech_media_blog_btn haiphongtech_media_blog_more" data-step="20"><?= e(lang('blog.more')) ?></button>
<?php endif; ?>
      <p class="haiphongtech_media_blog_empty" hidden><?= e(lang('blog.empty')) ?></p>
    </section>

    <aside class="haiphongtech_media_blog_aside">
<?php if ($popular !== []): ?>
      <div data-fx="right">
        <h2><?= e(lang('blog.popular')) ?></h2>
        <ol class="haiphongtech_media_blog_popular">
<?php foreach ($popular as $post): ?>
          <li><a href="<?= e(page_url('post', $post['slug'])) ?>"><?= e(tr($post, 'title')) ?></a><small><?= e(lang('blog.views', ['n' => (int) $post['views']])) ?></small></li>
<?php endforeach; ?>
        </ol>
      </div>
<?php endif; ?>
      <div class="haiphongtech_media_blog_ask" data-fx="zoom">
        <h2><?= e(lang('blog.ask_title')) ?></h2>
        <p><?= e(lang('blog.ask_text')) ?></p>
        <button type="button" class="haiphongtech_media_blog_btn" data-hpt-quote data-title="<?= e(lang('blog.ask_button')) ?>"><?= e(lang('blog.ask_button')) ?></button>
      </div>
    </aside>
  </div>
</div>
