<?php

declare(strict_types=1);

use Core\Csrf;

defined('HPT_APP') or exit;

$brandName = $brands[$brandId]['name'] ?? null;
?>
<div class="adm-head">
  <h1>Sản phẩm<?= $brandName !== null ? ' · ' . e($brandName) : '' ?></h1>
  <select class="adm-control adm-jump" data-jump aria-label="Lọc theo hãng">
    <option value="<?= e(url('/admin/products')) ?>">Tất cả hãng</option>
<?php foreach ($brands as $brand): ?>
    <option value="<?= e(url('/admin/products') . '?brand=' . (int) $brand['id']) ?>"<?= $brandId === (int) $brand['id'] ? ' selected' : '' ?>><?= e($brand['name']) ?></option>
<?php endforeach; ?>
  </select>
</div>

<form class="adm-card adm-import" method="post" action="<?= e(url('/admin/products/import')) ?>">
  <?= Csrf::field() ?>
  <input class="adm-control" type="url" name="link" required maxlength="500" placeholder="Thêm nhanh: dán link https://haiphongtech.vn/product/…" aria-label="Link sản phẩm trên haiphongtech.vn">
  <select class="adm-control" name="brand_id" aria-label="Hãng">
    <option value="0">Tự nhận diện hãng</option>
<?php foreach ($brands as $brand): ?>
    <option value="<?= (int) $brand['id'] ?>"<?= $brandId === (int) $brand['id'] ? ' selected' : '' ?>><?= e($brand['name']) ?></option>
<?php endforeach; ?>
  </select>
  <button type="submit" class="adm-btn adm-btn-ok"><?= adm_icon('download') ?>Nhập</button>
</form>

<?= adm_toolbar($resource, $query, 'Thêm sản phẩm', $chips, $counts, $current, $keep) ?>
<div class="adm-card adm-card-flush">
  <div class="adm-table-wrap">
    <table class="adm-table adm-table-cards">
      <thead><tr><th>Ảnh</th><th>Tên sản phẩm</th><th>Bản dịch</th><th>Hãng</th><th class="adm-num">Thứ tự</th><th>Hiện</th><th></th></tr></thead>
      <tbody>
<?php foreach ($result['rows'] as $row): ?>
        <tr>
          <td class="adm-cell-thumb"><?php if ($row['image_path']): ?><img class="adm-thumb adm-thumb-contain" src="<?= e(media_url($row['image_path'])) ?>" width="56" height="36" alt="" loading="lazy"><?php endif; ?></td>
          <td class="adm-title-cell"><a href="<?= e(url('/admin/products/' . (int) $row['id'] . '/edit')) ?>"><?= e($row['name_vi']) ?></a><div class="adm-muted"><?= e($row['model_code']) ?></div></td>
          <td class="adm-cell-meta"><?= adm_lang_badges($row, ['name', 'summary']) ?></td>
          <td class="adm-cell-meta"><span class="adm-badge"><?= e($brands[(int) $row['brand_id']]['name'] ?? '—') ?></span></td>
          <td class="adm-num adm-opt"><?= (int) $row['sort_order'] ?></td>
          <td class="adm-cell-toggle"><?= adm_status_toggle('/admin/products/' . (int) $row['id'] . '/toggle', $row['status'] === 'published') ?></td>
          <td class="adm-cell-actions"><?= adm_row_actions('products', (int) $row['id'], (string) $row['name_vi']) ?></td>
        </tr>
<?php endforeach; ?>
<?php if ($result['rows'] === []): ?><tr><td colspan="7" class="adm-empty">Không có sản phẩm phù hợp.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
  <?= adm_pagination($result, '/admin/products', $keep + ['q' => $query, 'f' => $current]) ?>
</div>
