<?php

declare(strict_types=1);

use Core\Csrf;

defined('HPT_APP') or exit;

$v = static fn (string $key, mixed $default = ''): mixed => $old[$key] ?? $row[$key] ?? $default;
$err = static fn (string $key): ?string => $errors[$key] ?? null;
$action = $row === null ? '/admin/products' : '/admin/products/' . (int) $row['id'];
$brandId = (int) $v('brand_id', $presetBrand);
$brandSlug = array_column($brands, 'slug', 'id')[$brandId] ?? null;
?>
<div class="adm-head">
  <h1><?= e($title) ?></h1>
<?php if ($row !== null): ?>
  <a class="adm-btn adm-btn-primary" href="<?= e(url('/admin/products/create') . '?brand=' . $brandId) ?>"><?= adm_icon('plus') ?>Thêm sản phẩm khác</a>
<?php endif; ?>
</div>
<?php if (!empty($errors['_form'])): ?><div class="adm-alert" role="alert"><?= e($errors['_form']) ?></div><?php endif; ?>
<form method="post" action="<?= e(url($action)) ?>" enctype="multipart/form-data" data-save>
  <?= Csrf::field() ?>
  <div class="adm-grid adm-grid-main">
    <div>
      <div class="adm-card">
        <div class="adm-grid adm-grid-2">
          <?= adm_select('brand_id', 'Hãng *', ['' => '— Chọn hãng —'] + array_column($brands, 'name', 'id'), $brandId ?: '', $err('brand_id')) ?>
          <?= adm_input('model_code', 'Mã sản phẩm', $v('model_code'), ['maxlength' => 160, 'placeholder' => 'VD: E3Z-D61'], $err('model_code')) ?>
        </div>
        <?= adm_input('link_url', 'Link chi tiết', $v('link_url'), ['maxlength' => 500, 'placeholder' => 'https://haiphongtech.vn/product/…'], $err('link_url'), 'Nút "Chi tiết" trên website mở link này.') ?>
      </div>
      <div class="adm-card">
        <?= adm_lang_tabs($row, ['name', 'summary']) ?>
<?php foreach (adm_langs() as $lang => [$name, $short]): ?>
        <div data-pane="<?= $lang ?>"<?= $lang === 'vi' ? '' : ' hidden' ?>>
          <?= adm_input("name_{$lang}", "Tên sản phẩm ({$short})" . ($lang === 'vi' ? ' *' : ''), $v("name_{$lang}"), ['maxlength' => 255, 'lang' => $lang], $err("name_{$lang}")) ?>
          <?= adm_textarea("summary_{$lang}", "Mô tả ngắn ({$short})", $v("summary_{$lang}"), ['rows' => 3, 'maxlength' => 600, 'lang' => $lang], $err("summary_{$lang}")) ?>
        </div>
<?php endforeach; ?>
      </div>
    </div>
    <aside>
      <div class="adm-card">
        <?= adm_select('status', 'Trạng thái', ['published' => 'Hiển thị', 'draft' => 'Bản nháp'], $v('status', 'published')) ?>
        <?= adm_input('sort_order', 'Thứ tự', $v('sort_order', 0), ['type' => 'number'], $err('sort_order')) ?>
      </div>
      <div class="adm-card"><?= adm_image('image_path', 'Ảnh sản phẩm', $v('image_path', '') ?: null) ?></div>
    </aside>
  </div>
  <?= adm_save_bar('Lưu sản phẩm', '/admin/products' . ($brandId > 0 ? '?brand=' . $brandId : ''), $row !== null && $row['status'] === 'published' && $brandSlug !== null ? page_url('brand', $brandSlug, 'vi') : null) ?>
</form>
