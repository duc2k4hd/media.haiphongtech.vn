<?php

declare(strict_types=1);

use App\Models\Post;

defined('HPT_APP') or exit;
?>
<div class="adm-head"><div><h1>Bài viết</h1><p>Hiển thị ở trang /blogs. Bài đặt ngày đăng trong tương lai sẽ chờ tới ngày đó.</p></div></div>
<?= adm_toolbar($resource, $query, 'Viết bài', $chips, $counts, $current) ?>
<div class="adm-card adm-card-flush">
  <div class="adm-table-wrap">
    <table class="adm-table adm-table-cards">
      <thead><tr><th>Bìa</th><th>Tiêu đề</th><th>Chuyên mục</th><th>Bản dịch</th><th>Lượt xem</th><th>Hiện</th><th></th></tr></thead>
      <tbody>
<?php foreach ($result['rows'] as $row): ?>
        <tr>
          <td class="adm-cell-meta"><?php if ($row['cover_path']): ?><img src="<?= e(media_url($row['cover_path'])) ?>" width="64" height="48" alt="" loading="lazy" style="object-fit:cover;border-radius:6px;"><?php endif; ?></td>
          <td class="adm-title-cell"><a href="<?= e(url('/admin/posts/' . (int) $row['id'] . '/edit')) ?>"><?= (int) $row['is_featured'] === 1 ? '★ ' : '' ?><?= e($row['title_vi']) ?></a><div class="adm-muted">/blog/<?= e($row['slug']) ?> · <?= format_date($row['published_at']) ?></div></td>
          <td class="adm-cell-meta"><span class="adm-badge"><?= e(Post::CATEGORIES[$row['category']] ?? $row['category']) ?></span></td>
          <td class="adm-cell-meta"><?= adm_lang_badges($row, ['title', 'excerpt', 'body']) ?></td>
          <td class="adm-cell-meta"><?= (int) $row['views'] ?></td>
          <td class="adm-cell-toggle"><?= adm_status_toggle('/admin/posts/' . (int) $row['id'] . '/toggle', $row['status'] === 'published') ?></td>
          <td class="adm-cell-actions"><?= adm_row_actions('posts', (int) $row['id'], (string) $row['title_vi']) ?></td>
        </tr>
<?php endforeach; ?>
<?php if ($result['rows'] === []): ?><tr><td colspan="7" class="adm-empty">Chưa có bài viết phù hợp.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
  <?= adm_pagination($result, '/admin/posts', ['q' => $query, 'f' => $current]) ?>
</div>
