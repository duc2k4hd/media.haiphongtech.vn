<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

/** Chi tiết case study: bài toán, thiết bị, kết quả + form tư vấn theo lĩnh vực. */
$specs = json_array($solution['specs_json']);
$spec = static fn (string $key): mixed => tr_value($specs, $key) ?: '';
$title = tr($solution, 'title');
?>
<section class="haiphongtech_media_layout_page_hero haiphongtech_media_layout_page_hero_compact">
  <div class="haiphongtech_media_layout_container">
    <nav class="haiphongtech_media_layout_page_crumbs" aria-label="Breadcrumb"><a href="<?= e(page_url('home')) ?>"><?= e(lang('pages.breadcrumb.home')) ?></a> / <a href="<?= e(page_url('solutions')) ?>"><?= e(lang('nav.solutions')) ?></a></nav>
    <h1 class="haiphongtech_media_layout_page_h1"><?= e($title) ?></h1>
    <p class="haiphongtech_media_layout_page_sub"><?= e(tr($solution, 'excerpt')) ?></p>
  </div>
</section>
<?= stylesheet_tags('solution_detail') ?>

<section class="haiphongtech_media_layout_page_section">
  <div class="haiphongtech_media_layout_container haiphongtech_media_layout_page_split">
    <div>
<?php if ($solution['cover_path']): ?>
      <div class="haiphongtech_media_layout_page_banner haiphongtech_media_layout_photo">
        <?= photo(['path' => $solution['cover_path'], 'w' => $solution['cover_w'], 'h' => $solution['cover_h']], $title, true) ?>
      </div>
<?php endif; ?>
<?php if ($spec('problem') !== ''): ?>
      <div class="haiphongtech_media_layout_page_callout">
        <h2 class="haiphongtech_media_layout_page_box_title"><?= e(lang('pages.solutions.problem')) ?></h2>
        <p><?= e($spec('problem')) ?></p>
      </div>
<?php endif; ?>
      <div class="haiphongtech_media_layout_page_prose"><?= clean_html(tr($solution, 'content')) ?></div>
      <div class="haiphongtech_media_layout_page_two">
<?php foreach (['equipment', 'results'] as $key): ?>
<?php if (!empty($spec($key))): ?>
        <div class="haiphongtech_media_layout_page_box">
          <h2 class="haiphongtech_media_layout_page_box_title"><?= e(lang('pages.solutions.' . $key)) ?></h2>
          <ul class="haiphongtech_media_layout_page_checks">
<?php foreach ((array) $spec($key) as $item): ?>
            <li><?= e($item) ?></li>
<?php endforeach; ?>
          </ul>
        </div>
<?php endif; ?>
<?php endforeach; ?>
      </div>
    </div>

    <aside class="haiphongtech_media_layout_page_aside">
      <form class="haiphongtech_media_layout_page_box haiphongtech_media_layout_page_sticky" action="<?= e(url('/api/leads')) ?>" method="post" data-hpt-lead>
        <h2 class="haiphongtech_media_layout_page_box_title"><?= e(lang('pages.solutions.form')) ?></h2>
        <p class="haiphongtech_media_layout_modal_sub"><?= e(lang('pages.solutions.form_sub')) ?></p>
        <div class="haiphongtech_media_layout_form_group">
          <label class="haiphongtech_media_layout_form_label" for="haiphongtech_media_layout_s_name"><?= e(lang('modal.name')) ?></label>
          <input class="haiphongtech_media_layout_form_input" id="haiphongtech_media_layout_s_name" name="full_name" required maxlength="160" autocomplete="name" />
        </div>
        <div class="haiphongtech_media_layout_form_group">
          <label class="haiphongtech_media_layout_form_label" for="haiphongtech_media_layout_s_phone"><?= e(lang('modal.phone')) ?></label>
          <input class="haiphongtech_media_layout_form_input" id="haiphongtech_media_layout_s_phone" name="phone" type="tel" required maxlength="30" autocomplete="tel" />
        </div>
        <div class="haiphongtech_media_layout_form_group">
          <label class="haiphongtech_media_layout_form_label" for="haiphongtech_media_layout_s_email">Email</label>
          <input class="haiphongtech_media_layout_form_input" id="haiphongtech_media_layout_s_email" name="email" type="email" maxlength="190" autocomplete="email" />
        </div>
        <div class="haiphongtech_media_layout_form_group">
          <label class="haiphongtech_media_layout_form_label" for="haiphongtech_media_layout_s_msg"><?= e(lang('modal.note')) ?></label>
          <textarea class="haiphongtech_media_layout_form_input" id="haiphongtech_media_layout_s_msg" name="message" rows="4" maxlength="2000"></textarea>
        </div>
        <input type="hidden" name="service_interest" value="<?= e($title) ?>" />
        <input type="hidden" name="source_channel" value="form" />
        <input class="haiphongtech_media_layout_honeypot" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" />
        <div class="haiphongtech_media_layout_form_error" role="alert"></div>
        <button type="submit" class="haiphongtech_media_layout_submit"><?= e(lang('modal.submit')) ?></button>
      </form>
    </aside>
  </div>
</section>

<?php if ($others !== []): ?>
<section class="haiphongtech_media_layout_page_section haiphongtech_media_layout_page_tint">
  <div class="haiphongtech_media_layout_container">
    <h2 class="haiphongtech_media_layout_page_h2"><?= e(lang('pages.solutions.others')) ?></h2>
    <div class="haiphongtech_media_layout_page_grid">
<?php foreach ($others as $item): ?>
      <a class="haiphongtech_media_layout_page_box haiphongtech_media_layout_page_linkbox" href="<?= e(page_url('solution', item_slug($item))) ?>">
        <strong class="haiphongtech_media_layout_page_h3"><?= e(tr($item, 'title')) ?></strong>
        <span class="haiphongtech_media_layout_page_text"><?= e(tr($item, 'excerpt')) ?></span>
      </a>
<?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
