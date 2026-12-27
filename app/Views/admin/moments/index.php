<?php

declare(strict_types=1);

use App\Models\Moment;

defined('HPT_APP') or exit;
?>
<div class="adm-head"><div><h1>Nhịp sống HPT</h1><p>Ảnh và video hoạt động ở trang /hpt-life. Ảnh trong thư mục assets là ảnh minh họa, hãy thay bằng ảnh thật.</p></div></div>
<?= adm_toolbar($resource, $query, 'Thêm khoảnh khắc', $chips, $counts, $current) ?>
<div class="adm-card adm-card-flush">
  <div class="adm-table-wrap">
    <table class="adm-table adm-table-cards">
      <thead><tr><th>Ảnh</th><th>Tiêu đề</th><th>Chuyên mục</th><th>Bản dịch</th><th>Ảnh / Video</th><th>Hiện</th><th></th></tr></thead>
      <tbody>
<?php foreach ($result['rows'] as $row): ?>
<?php $images = json_array($row['images_json']); $videos = array_filter(preg_split('/\R/', (string) $row['video_urls']) ?: []); ?>
        <tr>
          <td class="adm-cell-meta"><?php if ($images !== []): ?><img src="<?= e(media_url($images[0]['path'])) ?>" width="64" height="48" alt="" loading="lazy" style="object-fit:cover;border-radius:6px;"><?php endif; ?></td>
          <td class="adm-title-cell"><a href="<?= e(url('/admin/moments/' . (int) $row['id'] . '/edit')) ?>"><?= e($row['title_vi']) ?></a><div class="adm-muted"><?= $row['month'] !== null ? sprintf('%02d/', (int) $row['month']) : '' ?><?= (int) $row['year'] ?></div></td>
          <td class="adm-cell-meta"><span class="adm-badge"><?= e(Moment::CATEGORIES[$row['category']] ?? $row['category']) ?></span></td>
          <td class="adm-cell-meta"><?= adm_lang_badges($row, ['title', 'text']) ?></td>
          <td class="adm-cell-meta"><?= count($images) ?> ảnh · <?= count($videos) ?> video</td>
          <td class="adm-cell-toggle"><?= adm_status_toggle('/admin/moments/' . (int) $row['id'] . '/toggle', $row['status'] === 'published') ?></td>
          <td class="adm-cell-actions"><?= adm_row_actions('moments', (int) $row['id'], (string) $row['title_vi']) ?></td>
        </tr>
<?php endforeach; ?>
<?php if ($result['rows'] === []): ?><tr><td colspan="7" class="adm-empty">Chưa có khoảnh khắc nào phù hợp.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
  <?= adm_pagination($result, '/admin/moments', ['q' => $query, 'f' => $current]) ?>
</div>
