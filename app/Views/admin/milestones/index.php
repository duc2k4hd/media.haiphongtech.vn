<?php

declare(strict_types=1);

defined('HPT_APP') or exit;
?>
<div class="adm-head"><div><h1>Mốc theo năm</h1><p>Hiển thị ở trang Giới thiệu, chia theo năm, năm mới nhất trước.</p></div></div>
<?= adm_toolbar($resource, $query, 'Thêm mốc', $chips, $counts, $current) ?>
<div class="adm-card adm-card-flush">
  <div class="adm-table-wrap">
    <table class="adm-table adm-table-cards">
      <thead><tr><th>Thời gian</th><th>Tiêu đề</th><th>Bản dịch</th><th>Ảnh / Video</th><th>Hiện</th><th></th></tr></thead>
      <tbody>
<?php foreach ($result['rows'] as $row): ?>
<?php $images = json_array($row['images_json']); $videos = array_filter(preg_split('/\R/', (string) $row['video_urls']) ?: []); ?>
        <tr>
          <td class="adm-cell-meta" style="white-space:nowrap;"><?= $row['month'] !== null ? sprintf('%02d/', (int) $row['month']) : '' ?><?= (int) $row['year'] ?></td>
          <td class="adm-title-cell"><a href="<?= e(url('/admin/milestones/' . (int) $row['id'] . '/edit')) ?>"><?= e($row['title_vi']) ?></a></td>
          <td class="adm-cell-meta"><?= adm_lang_badges($row, ['title', 'text']) ?></td>
          <td class="adm-cell-meta"><span class="adm-badge"><?= count($images) ?> ảnh</span> <span class="adm-badge"><?= count($videos) ?> video</span></td>
          <td class="adm-cell-toggle"><?= adm_status_toggle('/admin/milestones/' . (int) $row['id'] . '/toggle', $row['status'] === 'published') ?></td>
          <td class="adm-cell-actions"><?= adm_row_actions('milestones', (int) $row['id'], (string) $row['title_vi']) ?></td>
        </tr>
<?php endforeach; ?>
<?php if ($result['rows'] === []): ?><tr><td colspan="6" class="adm-empty">Chưa có mốc nào phù hợp.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
  <?= adm_pagination($result, '/admin/milestones', ['q' => $query, 'f' => $current]) ?>
</div>
