<?php

declare(strict_types=1);

use Core\Csrf;

defined('HPT_APP') or exit;

$v = static fn (string $key, mixed $default = ''): mixed => $old[$key] ?? $row[$key] ?? $default;
$err = static fn (string $key): ?string => $errors[$key] ?? null;
$action = $row === null ? '/admin/videos' : '/admin/videos/' . (int) $row['id'];
$brandOptions = ['' => '— Không gắn hãng —'] + array_column($brands, 'name', 'id');
$view = $row !== null && $row['status'] === 'published' ? page_url('video', $row['slug'], 'vi') : null;
?>
<div class="adm-head"><h1><?= e($title) ?></h1></div>
<?php if (!empty($errors['_form'])): ?><div class="adm-alert" role="alert"><?= e($errors['_form']) ?></div><?php endif; ?>
<form method="post" action="<?= e(url($action)) ?>" enctype="multipart/form-data" data-save>
  <?= Csrf::field() ?>
  <div class="adm-grid adm-grid-main">
    <div>
      <div class="adm-card">
        <?= adm_input('video_url', 'Link video', $v('video_url'), ['maxlength' => 500, 'placeholder' => 'https://youtu.be/… · https://www.tiktok.com/@kenh/video/…'], $err('video_url'), 'Để trống: website hiện form xin video thay vì trình phát.') ?>
        <div class="adm-grid adm-grid-3 adm-grid-keep">
          <?= adm_select('provider', 'Nguồn', ['youtube' => 'YouTube', 'tiktok' => 'TikTok', 'mp4' => 'MP4'], $v('provider', 'youtube'), $err('provider')) ?>
          <?= adm_select('video_type', 'Loại', ['long' => 'Video ngang', 'short' => 'Shorts dọc'], $v('video_type', 'long'), $err('video_type')) ?>
          <?= adm_input('duration_text', 'Thời lượng', $v('duration_text'), ['maxlength' => 20, 'placeholder' => '1:20']) ?>
        </div>
        <div class="adm-grid adm-grid-2">
          <?= adm_input('product_codes', 'Mã thiết bị (phẩy)', $v('product_codes'), ['maxlength' => 500, 'placeholder' => 'CP1E, ATV320'], $err('product_codes')) ?>
          <?= adm_select('brand_id', 'Hãng', $brandOptions, $v('brand_id'), $err('brand_id')) ?>
        </div>
      </div>
      <div class="adm-card">
        <?= adm_lang_tabs($row, ['title']) ?>
<?php foreach (adm_langs() as $lang => [$name, $short]): ?>
        <div data-pane="<?= $lang ?>"<?= $lang === 'vi' ? '' : ' hidden' ?>>
          <?= adm_input("title_{$lang}", "Tiêu đề ({$short})" . ($lang === 'vi' ? ' *' : ''), $v("title_{$lang}"), ['maxlength' => 220, 'lang' => $lang] + ($lang === 'vi' ? ['required' => true] : []), $err("title_{$lang}")) ?>
          <?= adm_textarea("description_{$lang}", "Mô tả ({$short})", $v("description_{$lang}"), ['rows' => 3, 'lang' => $lang], $err("description_{$lang}")) ?>
          <div class="adm-grid adm-grid-2">
            <?= adm_input("tag_{$lang}", "Nhãn trên poster ({$short})", $v("tag_{$lang}"), ['maxlength' => 40], $err("tag_{$lang}")) ?>
            <?= adm_input("meta_{$lang}", "Dòng phụ ({$short})", $v("meta_{$lang}"), ['maxlength' => 120], $err("meta_{$lang}")) ?>
          </div>
        </div>
<?php endforeach; ?>
      </div>
    </div>
    <aside>
      <div class="adm-card">
        <?= adm_select('status', 'Trạng thái', ['published' => 'Hiển thị', 'draft' => 'Bản nháp'], $v('status', 'published')) ?>
        <?= adm_switch('is_featured', 'Video nổi bật', (bool) (int) ($old === [] ? ($row['is_featured'] ?? 0) : ($old['is_featured'] ?? 0))) ?>
        <details class="adm-advanced">
          <summary>Đường dẫn &amp; thứ tự</summary>
          <?= adm_input('slug', 'Slug dự phòng (khi chưa có bản EN)', $v('slug'), ['maxlength' => 160, 'placeholder' => 'Tự sinh từ tiêu đề'], $err('slug')) ?>
          <?= adm_input('slug_en', 'Slug trên web (tiếng Anh, dùng cho cả 4 ngôn ngữ)', $v('slug_en'), ['maxlength' => 160, 'placeholder' => 'Tự sinh từ tiêu đề EN'], $err('slug_en')) ?>
          <?= adm_input('sort_order', 'Thứ tự', $v('sort_order', 0), ['type' => 'number'], $err('sort_order')) ?>
        </details>
      </div>
      <div class="adm-card"><?= adm_image('poster_path', 'Poster', $v('poster_path', '') ?: null) ?></div>
    </aside>
  </div>
  <?= adm_save_bar('Lưu video', '/admin/videos', $view) ?>
</form>
