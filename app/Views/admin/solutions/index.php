<?php

declare(strict_types=1);

use App\Models\Solution;

defined('HPT_APP') or exit;
?>
<div class="adm-head"><h1>Giải pháp</h1></div>
<?= adm_toolbar($resource, $query, 'Thêm giải pháp', $chips, $counts, $current) ?>
<div class="adm-card adm-card-flush">
  <div class="adm-table-wrap">
    <table class="adm-table adm-table-cards">
      <thead><tr><th>Ảnh</th><th>Tiêu đề</th><th>Bản dịch</th><th>Nhóm</th><th class="adm-num">Thứ tự</th><th class="adm-num">Xem</th><th>Hiện</th><th></th></tr></thead>
      <tbody>
<?php foreach ($result['rows'] as $row): ?>
        <tr>
          <td class="adm-cell-thumb"><?php if ($row['cover_path']): ?><img class="adm-thumb" src="<?= e(media_url($row['cover_path'])) ?>" width="56" height="36" alt="" loading="lazy"><?php endif; ?></td>
          <td class="adm-title-cell"><a href="<?= e(url('/admin/solutions/' . (int) $row['id'] . '/edit')) ?>"><?= e($row['title_vi']) ?></a><div class="adm-muted adm-opt"><?= e(page_path('solution', $row['slug'], 'vi')) ?></div></td>
          <td class="adm-cell-meta"><?= adm_lang_badges($row, ['title', 'excerpt', 'content']) ?></td>
          <td class="adm-cell-meta"><span class="adm-badge"><?= e(Solution::CATEGORIES[$row['category_tag']] ?? $row['category_tag']) ?></span></td>
          <td class="adm-num adm-opt"><?= (int) $row['sort_order'] ?></td>
          <td class="adm-num adm-opt"><?= number_format((int) $row['views'], 0, ',', '.') ?></td>
          <td class="adm-cell-toggle"><?= adm_status_toggle('/admin/solutions/' . (int) $row['id'] . '/toggle', $row['status'] === 'published') ?></td>
          <td class="adm-cell-actions"><?= adm_row_actions('solutions', (int) $row['id'], (string) $row['title_vi']) ?></td>
        </tr>
<?php endforeach; ?>
<?php if ($result['rows'] === []): ?><tr><td colspan="8" class="adm-empty">Không có giải pháp phù hợp.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
  <?= adm_pagination($result, '/admin/solutions', ['q' => $query, 'f' => $current]) ?>
</div>
