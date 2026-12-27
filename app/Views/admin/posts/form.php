<?php

declare(strict_types=1);

use Core\Csrf;

defined('HPT_APP') or exit;

$v = static fn (string $key, mixed $default = ''): mixed => $old[$key] ?? $row[$key] ?? $default;
$err = static fn (string $key): ?string => $errors[$key] ?? null;
$action = $row === null ? '/admin/posts' : '/admin/posts/' . (int) $row['id'];
$view = $row !== null && $row['status'] === 'published' ? page_url('post', $row['slug'], 'vi') : null;
// Nút chèn nhanh: nhãn => đoạn cú pháp được chèn tại con trỏ.
$snippets = [
    'Mục lớn' => "\n## Tiêu đề mục\n", 'Mục nhỏ' => "\n### Tiêu đề nhỏ\n", 'Đậm' => '**chữ đậm**', 'Danh sách' => "\n- Ý thứ nhất\n- Ý thứ hai\n",
    'Đánh số' => "\n1. Bước một\n2. Bước hai\n", 'Mẹo' => "\n:: Mẹo: nội dung\n", 'Cảnh báo' => "\n!! Lưu ý an toàn: nội dung\n", 'Trích dẫn' => "\n> Câu trích dẫn\n",
    'Bảng' => "\n|Cột 1|Cột 2|\n|Giá trị|Giá trị|\n", 'Video' => "\n@video https://www.youtube.com/shorts/ID\n", 'Liên kết' => '[chữ hiển thị](https://)',
];
?>
<div class="adm-head"><h1><?= e($title) ?></h1></div>
<?php if ($errors !== []): ?><div class="adm-alert" role="alert"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
<form method="post" action="<?= e(url($action)) ?>" enctype="multipart/form-data" data-save>
  <?= Csrf::field() ?>
  <div class="adm-grid adm-grid-main">
    <div class="adm-card" data-post-editor>
      <?= adm_lang_tabs($row, ['title', 'excerpt', 'body']) ?>
      <div class="adm-snippets" role="toolbar" aria-label="Chèn nhanh">
<?php foreach ($snippets as $label => $snippet): ?>
        <button type="button" class="adm-btn adm-btn-sm" data-snippet="<?= e($snippet) ?>"><?= e($label) ?></button>
<?php endforeach; ?>
        <button type="button" class="adm-btn adm-btn-sm adm-btn-primary" data-picker="post-insert">Chèn ảnh</button>
        <input type="hidden" id="post-insert">
      </div>
<?php foreach (adm_langs() as $lang => [$name, $short]): ?>
      <div data-pane="<?= $lang ?>"<?= $lang === 'vi' ? '' : ' hidden' ?> lang="<?= $lang ?>">
        <?= adm_input("title_{$lang}", "Tiêu đề ({$short})" . ($lang === 'vi' ? ' *' : ''), $v("title_{$lang}"), ['maxlength' => 200], $err("title_{$lang}")) ?>
        <?= adm_textarea("excerpt_{$lang}", "Mô tả ngắn ({$short})", $v("excerpt_{$lang}"), ['rows' => 2, 'maxlength' => 400], $err("excerpt_{$lang}")) ?>
        <?= adm_textarea("body_{$lang}", "Nội dung ({$short})", $v("body_{$lang}"), ['rows' => 20, 'maxlength' => 200000, 'data-body' => $lang], $err("body_{$lang}")) ?>
      </div>
<?php endforeach; ?>
    </div>
    <aside>
      <div class="adm-card">
        <?= adm_select('status', 'Trạng thái', ['published' => 'Đăng', 'draft' => 'Bản nháp'], $v('status', 'draft')) ?>
        <?= adm_select('category', 'Chuyên mục *', $categories, $v('category', 'guide'), $err('category')) ?>
        <?= adm_input('published_at', 'Ngày đăng', $v('published_at') !== '' ? date('Y-m-d\TH:i', (int) strtotime((string) $v('published_at'))) : '', ['type' => 'datetime-local']) ?>
        <?= adm_input('slug', 'Slug tiếng Anh (/blog/…)', $v('slug'), ['maxlength' => 160, 'placeholder' => 'Tự sinh từ tiêu đề EN'], $err('slug')) ?>
        <?= adm_switch('is_featured', 'Bài nổi bật đầu trang', (int) $v('is_featured', 0) === 1) ?>
        <?= adm_input('source_url', 'Link bài gốc (nếu đăng lại)', $v('source_url'), ['maxlength' => 500, 'placeholder' => 'https://…'], $err('source_url')) ?>
      </div>
      <div class="adm-card"><?= adm_image('cover', 'Ảnh bìa', $v('cover_path', null) ?: null) ?></div>
    </aside>
  </div>
  <?= adm_save_bar('Lưu bài viết', '/admin/posts', $view) ?>
</form>
