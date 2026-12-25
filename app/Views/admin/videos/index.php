<?php

declare(strict_types=1);

use Core\Csrf;

defined('HPT_APP') or exit;
?>
<div class="adm-head"><h1>Video &amp; Shorts</h1></div>
<?= adm_toolbar($resource, $query, 'Thêm video', $chips, $counts, $current) ?>
<div class="adm-card adm-card-flush">
  <div class="adm-table-wrap">
    <table class="adm-table adm-table-cards">
      <thead><tr><th>Poster</th><th>Tiêu đề</th><th>Bản dịch</th><th>Loại · Hãng</th><th>Link video</th><th class="adm-num">Xem</th><th>Hiện</th><th></th></tr></thead>
      <tbody>
<?php foreach ($result['rows'] as $row): ?>
<?php $edit = url('/admin/videos/' . (int) $row['id'] . '/edit'); ?>
        <tr>
          <td class="adm-cell-thumb"><?php if ($row['poster_path']): ?><img class="adm-thumb" src="<?= e(media_url($row['poster_path'])) ?>" width="56" height="36" alt="" loading="lazy"><?php endif; ?></td>
          <td class="adm-title-cell"><a href="<?= e($edit) ?>"><?= e($row['title_vi']) ?></a><?php if ($row['product_codes']): ?><div class="adm-muted"><?= e($row['product_codes']) ?></div><?php endif; ?></td>
          <td class="adm-cell-meta"><?= adm_lang_badges($row, ['title']) ?></td>
          <td class="adm-cell-meta adm-muted"><span class="adm-badge"><?= $row['video_type'] === 'short' ? 'Shorts' : 'Dài' ?></span> <?= e($brands[(int) $row['brand_id']]['name'] ?? '') ?></td>
          <td class="adm-cell-meta">
<?php if ($row['video_url']): ?>
            <a class="adm-btn adm-btn-sm" href="<?= e($row['video_url']) ?>" target="_blank" rel="noopener">▶ Mở</a>
<?php else: ?>
            <details class="adm-pop">
              <summary class="adm-btn adm-btn-sm adm-btn-warn">+ Gắn link</summary>
              <form class="adm-pop-body" method="post" action="<?= e(url('/admin/videos/' . (int) $row['id'] . '/link')) ?>" data-ajax data-ajax-reload>
                <?= Csrf::field() ?>
                <input class="adm-control" name="video_url" type="url" required maxlength="500" placeholder="Dán link YouTube / TikTok / MP4" aria-label="Link video">
                <button type="submit" class="adm-btn adm-btn-sm adm-btn-primary">Lưu link</button>
              </form>
            </details>
<?php endif; ?>
          </td>
          <td class="adm-num adm-opt"><?= number_format((int) $row['views'], 0, ',', '.') ?></td>
          <td class="adm-cell-toggle"><?= adm_status_toggle('/admin/videos/' . (int) $row['id'] . '/toggle', $row['status'] === 'published') ?></td>
          <td class="adm-cell-actions"><?= adm_row_actions('videos', (int) $row['id'], (string) $row['title_vi']) ?></td>
        </tr>
<?php endforeach; ?>
<?php if ($result['rows'] === []): ?><tr><td colspan="8" class="adm-empty">Không có video phù hợp.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
  <?= adm_pagination($result, '/admin/videos', ['q' => $query, 'f' => $current]) ?>
</div>
