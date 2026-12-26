<?php

declare(strict_types=1);

defined('HPT_APP') or exit;
?>
<div class="adm-head"><h1>Hãng phân phối</h1></div>
<?= adm_toolbar($resource, $query, 'Thêm hãng', $chips, $counts, $current) ?>
<div class="adm-card adm-card-flush">
  <div class="adm-table-wrap">
    <table class="adm-table adm-table-cards">
      <thead><tr><th>Hãng</th><th>Sản phẩm</th><th>Bản dịch</th><th>Nhãn marquee</th><th class="adm-num">Thứ tự</th><th>Hiện</th><th></th></tr></thead>
      <tbody>
<?php foreach ($result['rows'] as $row): ?>
        <tr>
          <td class="adm-title-cell"><a href="<?= e(url('/admin/brands/' . (int) $row['id'] . '/edit')) ?>"><?= e($row['name']) ?></a><div class="adm-muted adm-opt"><?= e(page_path('brand', $row['slug'], 'vi')) ?></div></td>
          <td class="adm-cell-meta"><span class="adm-row"><a class="adm-btn adm-btn-sm" href="<?= e(url('/admin/products') . '?brand=' . (int) $row['id']) ?>"><?= (int) ($productCounts[$row['id']] ?? 0) ?> SP</a><a class="adm-btn adm-btn-sm adm-btn-ok" href="<?= e(url('/admin/products/create') . '?brand=' . (int) $row['id']) ?>" title="Thêm sản phẩm cho hãng này">+</a></span></td>
          <td class="adm-cell-meta"><?= adm_lang_badges($row, ['summary', 'tagline', 'wall_note']) ?></td>
          <td class="adm-cell-meta adm-muted"><?= e($row['tagline_vi']) ?></td>
          <td class="adm-num adm-opt"><?= (int) $row['sort_order'] ?></td>
          <td class="adm-cell-toggle"><?= adm_status_toggle('/admin/brands/' . (int) $row['id'] . '/toggle', $row['status'] === 'published') ?></td>
          <td class="adm-cell-actions"><?= adm_row_actions('brands', (int) $row['id'], (string) $row['name'], 'Sản phẩm của hãng cũng bị xóa. Không thể hoàn tác.') ?></td>
        </tr>
<?php endforeach; ?>
<?php if ($result['rows'] === []): ?><tr><td colspan="7" class="adm-empty">Không có hãng phù hợp.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
  <?= adm_pagination($result, '/admin/brands', ['q' => $query, 'f' => $current]) ?>
</div>
