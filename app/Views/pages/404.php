<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

/** Trang lỗi sạch đẹp (404, 405, 419, 500...). */
?>
<section class="haiphongtech_media_layout_page_error">
  <div class="haiphongtech_media_layout_container">
    <div class="haiphongtech_media_layout_page_error_code"><?= (int) $status ?></div>
    <h1 class="haiphongtech_media_layout_page_h1"><?= e($heading) ?></h1>
    <p class="haiphongtech_media_layout_page_sub"><?= e($description) ?></p>
<?php if ($detail !== ''): ?>
    <pre class="haiphongtech_media_layout_page_error_detail"><?= e($detail) ?></pre>
<?php endif; ?>
    <div class="haiphongtech_media_layout_page_actions">
      <a class="haiphongtech_media_layout_page_btn" href="<?= e(page_url('home')) ?>"><?= e(lang('error.home')) ?></a>
      <a class="haiphongtech_media_layout_page_btn_ghost" href="<?= e(page_url('videos')) ?>"><?= e(lang('nav.videos')) ?></a>
    </div>
  </div>
</section>
<?= stylesheet_tags('error') ?>
