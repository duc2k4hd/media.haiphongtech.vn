<?php

declare(strict_types=1);

defined('HPT_APP') or exit;
?>
<div class="adm-head"><div><h1>Đánh giá</h1><p>Chỉ đăng đánh giá có thật và đã được khách đồng ý.</p></div></div>
<?= adm_toolbar($resource, $query, 'Thêm đánh giá', $chips, $counts, $current) ?>
<div class="adm-card adm-card-flush">
  <div class="adm-table-wrap">
    <table class="adm-table adm-table-cards">
      <thead><tr><th>Người đánh giá</th><th>Bản dịch</th><th>Nội dung</th><th>Sao</th><th>Hiện</th><th></th></tr></thead>
      <tbody>
<?php foreach ($result['rows'] as $row): ?>
        <tr>
          <td class="adm-title-cell"><a href="<?= e(url('/admin/testimonials/' . (int) $row['id'] . '/edit')) ?>"><?= e($row['author_name']) ?></a><div class="adm-muted"><?= e($row['author_role_vi']) ?></div></td>
          <td class="adm-cell-meta"><?= adm_lang_badges($row, ['quote']) ?></td>
          <td class="adm-opt" style="max-width:380px;"><?= e(mb_strimwidth((string) $row['quote_vi'], 0, 120, '…')) ?></td>
          <td class="adm-cell-meta" style="color:#f59e0b;white-space:nowrap;"><?= str_repeat('★', (int) $row['rating']) ?></td>
          <td class="adm-cell-toggle"><?= adm_status_toggle('/admin/testimonials/' . (int) $row['id'] . '/toggle', $row['status'] === 'published') ?></td>
          <td class="adm-cell-actions"><?= adm_row_actions('testimonials', (int) $row['id'], (string) $row['author_name']) ?></td>
        </tr>
<?php endforeach; ?>
<?php if ($result['rows'] === []): ?><tr><td colspan="6" class="adm-empty">Không có đánh giá phù hợp.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
  <?= adm_pagination($result, '/admin/testimonials', ['q' => $query, 'f' => $current]) ?>
</div>
