<?php

declare(strict_types=1);

use App\Models\Solution;
use Core\Csrf;

defined('HPT_APP') or exit;

$v = static fn (string $key, mixed $default = ''): mixed => $old[$key] ?? $row[$key] ?? $default;
$err = static fn (string $key): ?string => $errors[$key] ?? null;
$action = $row === null ? '/admin/solutions' : '/admin/solutions/' . (int) $row['id'];
$specs = json_array($row['specs_json'] ?? '');
$spec = static function (string $key) use ($specs, $old): string {
    if (isset($old[$key])) {
        return (string) $old[$key];
    }
    $value = $specs[$key] ?? '';
    return is_array($value) ? implode(str_starts_with($key, 'tags_') ? ', ' : "\n", $value) : (string) $value;
};
$view = $row !== null && $row['status'] === 'published' ? page_url('solution', $row['slug'], 'vi') : null;
?>
<div class="adm-head"><h1><?= e($title) ?></h1></div>
<?php if (!empty($errors['_form'])): ?><div class="adm-alert" role="alert"><?= e($errors['_form']) ?></div><?php endif; ?>
<form method="post" action="<?= e(url($action)) ?>" enctype="multipart/form-data" data-save>
  <?= Csrf::field() ?>
  <div class="adm-grid adm-grid-main">
    <div class="adm-card">
      <?= adm_lang_tabs($row, ['title', 'excerpt', 'content']) ?>
<?php foreach (adm_langs() as $lang => [$name, $short]): ?>
      <div data-pane="<?= $lang ?>"<?= $lang === 'vi' ? '' : ' hidden' ?>>
        <?= adm_input("title_{$lang}", "Tiêu đề ({$short})" . ($lang === 'vi' ? ' *' : ''), $v("title_{$lang}"), ['maxlength' => 200, 'lang' => $lang], $err("title_{$lang}")) ?>
        <?= adm_textarea("excerpt_{$lang}", "Mô tả ngắn ({$short})", $v("excerpt_{$lang}"), ['rows' => 2, 'lang' => $lang], $err("excerpt_{$lang}")) ?>
        <?= adm_textarea("problem_{$lang}", "Bài toán nhà máy ({$short})", $spec("problem_{$lang}"), ['rows' => 2, 'lang' => $lang]) ?>
        <?= adm_textarea("content_{$lang}", "Nội dung chi tiết ({$short})", $v("content_{$lang}"), ['rows' => 8, 'lang' => $lang], $err("content_{$lang}"), 'HTML cơ bản: <p> <h2> <h3> <ul> <ol> <li> <strong> <a> <table>. Thẻ khác sẽ bị lọc.') ?>
        <div class="adm-grid adm-grid-2">
          <?= adm_textarea("equipment_{$lang}", "Thiết bị sử dụng ({$short})", $spec("equipment_{$lang}"), ['rows' => 4], null, 'Mỗi dòng một mục') ?>
          <?= adm_textarea("results_{$lang}", "Kết quả đạt được ({$short})", $spec("results_{$lang}"), ['rows' => 4], null, 'Mỗi dòng một mục') ?>
        </div>
        <?= adm_input("tags_{$lang}", "Thẻ trên card ({$short})", $spec("tags_{$lang}"), ['maxlength' => 300], null, 'Phân tách bằng dấu phẩy') ?>
      </div>
<?php endforeach; ?>
    </div>
    <aside>
      <div class="adm-card">
        <?= adm_select('status', 'Trạng thái', ['published' => 'Hiển thị', 'draft' => 'Bản nháp'], $v('status', 'published')) ?>
        <?= adm_select('category_tag', 'Nhóm lọc ở Trang chủ', Solution::CATEGORIES, $v('category_tag', 'device'), $err('category_tag')) ?>
        <?= adm_switch('is_featured', 'Nổi bật', (bool) (int) ($old === [] ? ($row['is_featured'] ?? 1) : ($old['is_featured'] ?? 0))) ?>
        <details class="adm-advanced">
          <summary>Đường dẫn &amp; thứ tự</summary>
          <?= adm_input('slug', 'Slug dự phòng (khi chưa có bản EN)', $v('slug'), ['maxlength' => 160, 'placeholder' => 'Tự sinh từ tiêu đề']) ?>
          <?= adm_input('slug_en', 'Slug trên web (tiếng Anh, dùng cho cả 4 ngôn ngữ)', $v('slug_en'), ['maxlength' => 160, 'placeholder' => 'Tự sinh từ tiêu đề EN']) ?>
          <?= adm_input('sort_order', 'Thứ tự', $v('sort_order', 0), ['type' => 'number'], $err('sort_order')) ?>
        </details>
      </div>
      <div class="adm-card"><?= adm_image('cover_path', 'Ảnh bìa', $v('cover_path', '') ?: null) ?></div>
    </aside>
  </div>
  <?= adm_save_bar('Lưu giải pháp', '/admin/solutions', $view) ?>
</form>
