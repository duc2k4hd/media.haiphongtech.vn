<?php

declare(strict_types=1);

use Core\Csrf;

defined('HPT_APP') or exit;

$v = static fn (string $key, mixed $default = ''): mixed => $old[$key] ?? $row[$key] ?? $default;
$err = static fn (string $key): ?string => $errors[$key] ?? null;
$action = $row === null ? '/admin/brands' : '/admin/brands/' . (int) $row['id'];
$lines = static fn (string $key): string => isset($old[$key]) ? (string) $old[$key] : implode("\n", json_array($row[$key] ?? ''));
$view = $row !== null && $row['status'] === 'published' ? page_url('brand', $row['slug'], 'vi') : null;
?>
<div class="adm-head"><h1><?= e($title) ?></h1>
<?php if ($row !== null): ?>
  <div class="adm-row">
    <a class="adm-btn" href="<?= e(url('/admin/products') . '?brand=' . (int) $row['id']) ?>"><?= adm_icon('products') ?><?= (int) ($productCounts[$row['id']] ?? 0) ?> sản phẩm</a>
    <a class="adm-btn adm-btn-primary" href="<?= e(url('/admin/products/create') . '?brand=' . (int) $row['id']) ?>"><?= adm_icon('plus') ?>Thêm sản phẩm</a>
  </div>
<?php endif; ?>
</div>
<?php if (!empty($errors['_form'])): ?><div class="adm-alert" role="alert"><?= e($errors['_form']) ?></div><?php endif; ?>
<form method="post" action="<?= e(url($action)) ?>" enctype="multipart/form-data" data-save>
  <?= Csrf::field() ?>
  <div class="adm-grid adm-grid-main">
    <div>
      <div class="adm-card">
        <div class="adm-grid adm-grid-2">
          <?= adm_input('name', 'Tên hãng *', $v('name'), ['required' => true, 'maxlength' => 120], $err('name')) ?>
          <?= adm_input('short_name', 'Tên trên tường logo', $v('short_name'), ['maxlength' => 60, 'placeholder' => 'VD: MITSUBISHI']) ?>
        </div>
      </div>
      <div class="adm-card">
        <?= adm_lang_tabs($row, ['summary', 'tagline', 'wall_note']) ?>
<?php foreach (adm_langs() as $lang => [$name, $short]): ?>
        <div data-pane="<?= $lang ?>"<?= $lang === 'vi' ? '' : ' hidden' ?>>
          <div class="adm-grid adm-grid-2">
            <?= adm_input("tagline_{$lang}", "Nhãn marquee ({$short})", $v("tagline_{$lang}"), ['maxlength' => 160, 'lang' => $lang]) ?>
            <?= adm_input("wall_note_{$lang}", "Ghi chú tường logo ({$short})", $v("wall_note_{$lang}"), ['maxlength' => 160, 'lang' => $lang]) ?>
          </div>
          <?= adm_textarea("summary_{$lang}", "Giới thiệu ({$short})", $v("summary_{$lang}"), ['rows' => 3, 'lang' => $lang], $err("summary_{$lang}")) ?>
          <?= adm_textarea("product_lines_{$lang}", "Dòng sản phẩm sẵn kho ({$short})", $lines("product_lines_{$lang}"), ['rows' => 5, 'lang' => $lang], null, 'Mỗi dòng một mục') ?>
        </div>
<?php endforeach; ?>
      </div>
    </div>
    <aside>
      <div class="adm-card">
        <?= adm_select('status', 'Trạng thái', ['published' => 'Hiển thị', 'draft' => 'Bản nháp'], $v('status', 'published')) ?>
        <?= adm_switch('is_featured', 'Đối tác tiêu biểu', (bool) (int) ($old === [] ? ($row['is_featured'] ?? 1) : ($old['is_featured'] ?? 0))) ?>
        <details class="adm-advanced">
          <summary>Đường dẫn &amp; thứ tự</summary>
          <?= adm_input('slug', 'Slug', $v('slug'), ['maxlength' => 160, 'placeholder' => 'Tự sinh nếu để trống']) ?>
          <?= adm_input('sort_order', 'Thứ tự', $v('sort_order', 0), ['type' => 'number'], $err('sort_order')) ?>
        </details>
      </div>
      <div class="adm-card">
        <?= adm_input('catalog_url', 'Link danh mục trên haiphongtech.vn', $v('catalog_url'), ['maxlength' => 255, 'placeholder' => 'https://haiphongtech.vn/thuong-hieu/…']) ?>
        <?= adm_input('catalog_count', 'Số mã hàng đang bán', $v('catalog_count'), ['type' => 'number', 'min' => 0], $err('catalog_count')) ?>
      </div>
      <div class="adm-card"><?= adm_image('logo_path', 'Logo (không bắt buộc)', $v('logo_path', '') ?: null) ?></div>
    </aside>
  </div>
  <?= adm_save_bar('Lưu hãng', '/admin/brands', $view) ?>
</form>
