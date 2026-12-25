<?php

declare(strict_types=1);

use Core\Csrf;

defined('HPT_APP') or exit;

$v = static fn (string $key, mixed $default = ''): mixed => $old[$key] ?? $row[$key] ?? $default;
$err = static fn (string $key): ?string => $errors[$key] ?? null;
$action = $row === null ? '/admin/testimonials' : '/admin/testimonials/' . (int) $row['id'];
?>
<div class="adm-head"><h1><?= e($title) ?></h1></div>
<?php if (!empty($errors['_form'])): ?><div class="adm-alert" role="alert"><?= e($errors['_form']) ?></div><?php endif; ?>
<form method="post" action="<?= e(url($action)) ?>" data-save>
  <?= Csrf::field() ?>
  <div class="adm-grid adm-grid-main">
    <div class="adm-card">
      <?= adm_lang_tabs($row, ['quote']) ?>
<?php foreach (adm_langs() as $lang => [$name, $short]): ?>
<?php $suffix = $lang === 'vi' ? '' : '_' . $lang; $required = $lang === 'vi' ? ' *' : ''; ?>
      <div data-pane="<?= $lang ?>"<?= $lang === 'vi' ? '' : ' hidden' ?>>
        <?= adm_textarea("quote_{$lang}", "Nội dung đánh giá ({$short}){$required}", $v("quote_{$lang}"), ['rows' => 3, 'maxlength' => 1000, 'lang' => $lang], $err("quote_{$lang}")) ?>
        <div class="adm-grid adm-grid-3">
          <?= adm_input('author_name' . $suffix, "Chức danh / tên ({$short}){$required}", $v('author_name' . $suffix), ['maxlength' => 120], $err('author_name' . $suffix)) ?>
          <?= adm_input("author_role_{$lang}", "Vai trò / lĩnh vực ({$short})", $v("author_role_{$lang}"), ['maxlength' => 160]) ?>
          <?= adm_input('company_name' . $suffix, "Đơn vị ({$short})", $v('company_name' . $suffix), ['maxlength' => 160]) ?>
        </div>
      </div>
<?php endforeach; ?>
    </div>
    <aside>
      <div class="adm-card">
        <?= adm_select('status', 'Trạng thái', ['published' => 'Hiển thị', 'draft' => 'Bản nháp'], $v('status', 'published')) ?>
        <?= adm_select('rating', 'Số sao', [5 => '★★★★★', 4 => '★★★★', 3 => '★★★', 2 => '★★', 1 => '★'], $v('rating', 5), $err('rating')) ?>
        <?= adm_input('sort_order', 'Thứ tự', $v('sort_order', 0), ['type' => 'number'], $err('sort_order')) ?>
      </div>
    </aside>
  </div>
  <?= adm_save_bar('Lưu đánh giá', '/admin/testimonials') ?>
</form>
