<?php

declare(strict_types=1);

use App\Controllers\Admin\MilestoneController;
use Core\Csrf;

defined('HPT_APP') or exit;

$v = static fn (string $key, mixed $default = ''): mixed => $old[$key] ?? $row[$key] ?? $default;
$err = static fn (string $key): ?string => $errors[$key] ?? null;
$action = $row === null ? "/admin/{$resource}" : "/admin/{$resource}/" . (int) $row['id'];
$images = json_array($row['images_json'] ?? '');
?>
<div class="adm-head"><h1><?= e($title) ?></h1></div>
<?php if ($errors !== []): ?><div class="adm-alert" role="alert"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
<form method="post" action="<?= e(url($action)) ?>" enctype="multipart/form-data" data-save>
  <?= Csrf::field() ?>
  <div class="adm-grid adm-grid-main">
    <div>
      <div class="adm-card">
        <?= adm_lang_tabs($row, ['title', 'text']) ?>
<?php foreach (adm_langs() as $lang => [$name, $short]): ?>
        <div data-pane="<?= $lang ?>"<?= $lang === 'vi' ? '' : ' hidden' ?> lang="<?= $lang ?>">
          <?= adm_input("title_{$lang}", "Tiêu đề ({$short})" . ($lang === 'vi' ? ' *' : ''), $v("title_{$lang}"), ['maxlength' => 200], $err("title_{$lang}")) ?>
          <?= adm_textarea("text_{$lang}", "Nội dung ({$short})", $v("text_{$lang}"), ['rows' => 4, 'maxlength' => 2000], $err("text_{$lang}")) ?>
        </div>
<?php endforeach; ?>
      </div>

      <div class="adm-card">
        <h2 class="adm-card-title">Ảnh (tối đa <?= MilestoneController::MAX_IMAGES ?>)</h2>
<?php if ($images !== []): ?>
        <div class="adm-photos">
<?php foreach ($images as $index => $image): ?>
          <figure class="adm-photo">
            <img src="<?= e(media_url($image['path'])) ?>" width="<?= max(1, (int) $image['w']) ?>" height="<?= max(1, (int) $image['h']) ?>" alt="" loading="lazy">
            <label><input type="radio" name="cover_image" value="<?= e($image['path']) ?>"<?= $index === 0 ? ' checked' : '' ?>> Ảnh bìa</label>
            <label><input type="checkbox" name="remove_images[]" value="<?= e($image['path']) ?>"> Xóa</label>
          </figure>
<?php endforeach; ?>
        </div>
<?php endif; ?>
        <label class="adm-field"><span class="adm-label">Tải thêm ảnh (chọn nhiều ảnh cùng lúc)</span>
          <input class="adm-file" type="file" name="photos[]" multiple accept="image/jpeg,image/png,image/webp">
          <span class="adm-hint">Ảnh được tự động nén sang WebP.</span></label>
        <?= adm_image('add_image', 'Hoặc thêm một ảnh từ thư viện', null, false, true) ?>
      </div>

      <div class="adm-card">
        <?= adm_textarea('video_urls', 'Video (mỗi dòng một đường dẫn YouTube, TikTok hoặc MP4)', $v('video_urls'), ['rows' => 3, 'placeholder' => "https://www.youtube.com/watch?v=…\nhttps://www.youtube.com/shorts/…"], $err('video_urls')) ?>
        <?= adm_input('link_url', 'Liên kết kèm theo (bài viết, tài liệu…)', $v('link_url'), ['maxlength' => 500, 'placeholder' => 'https://…'], $err('link_url')) ?>
      </div>
    </div>
    <aside>
      <div class="adm-card">
<?php if (isset($categories)): ?>
        <?= adm_select('category', 'Chuyên mục *', $categories, $v('category', 'food'), $err('category')) ?>
<?php endif; ?>
        <?= adm_input('year', 'Năm *', $v('year', date('Y')), ['type' => 'number', 'min' => 1990, 'max' => 2100, 'required' => true], $err('year')) ?>
        <?= adm_select('month', 'Tháng', ['' => '— không ghi —'] + array_combine(range(1, 12), array_map(static fn (int $m): string => "Tháng {$m}", range(1, 12))), $v('month')) ?>
        <?= adm_select('status', 'Trạng thái', ['published' => 'Hiển thị', 'draft' => 'Bản nháp'], $v('status', 'published')) ?>
        <?= adm_input('sort_order', 'Thứ tự trong năm (nhỏ đứng trước)', $v('sort_order', 0), ['type' => 'number'], $err('sort_order')) ?>
      </div>
    </aside>
  </div>
  <?= adm_save_bar('Lưu', "/admin/{$resource}") ?>
</form>
