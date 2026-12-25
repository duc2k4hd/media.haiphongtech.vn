<?php

declare(strict_types=1);

use Core\Csrf;

defined('HPT_APP') or exit;
?>
<div class="adm-head"><div><h1>Thư viện Media</h1><p>Ảnh tự thu về tối đa 1600px và chuyển WebP.</p></div></div>
<label class="adm-drop" id="adm-drop">
  <strong>Kéo-thả ảnh vào đây</strong> hoặc bấm để chọn<br>
  <span class="adm-muted">JPG, PNG, WebP · tối đa 12MB/ảnh · 20 ảnh mỗi lần</span>
  <input type="file" accept="image/jpeg,image/png,image/webp,image/svg+xml" multiple hidden>
</label>
<div class="adm-media-grid">
<?php foreach ($result['rows'] as $item): ?>
  <div class="adm-media-item">
    <img src="<?= e(media_url($item['file_path'])) ?>" width="<?= max(1, (int) $item['width']) ?>" height="<?= max(1, (int) $item['height']) ?>" alt="<?= e($item['alt_vi']) ?>" loading="lazy">
    <div class="adm-media-meta">
      <strong title="<?= e($item['file_path']) ?>"><?= e($item['file_name']) ?></strong>
      <?= (int) $item['width'] ?>×<?= (int) $item['height'] ?> · <?= format_bytes((int) $item['file_size']) ?>
      <div class="adm-row" style="margin-top:5px;"><?= adm_copy(absolute_url('/' . ltrim((string) $item['file_path'], '/')), 'Chép link') ?> <a class="adm-btn adm-btn-sm" href="<?= e(media_url($item['file_path'])) ?>" target="_blank" rel="noopener">Xem</a></div>
      <details class="adm-advanced"><summary>Mô tả ảnh (alt)</summary>
      <form method="post" action="<?= e(url('/admin/media/' . (int) $item['id'])) ?>" data-ajax>
        <?= Csrf::field() ?>
        <input class="adm-control" name="alt_vi" value="<?= e($item['alt_vi']) ?>" placeholder="Mô tả (alt) VI" aria-label="Mô tả ảnh tiếng Việt" style="margin-top:6px;">
        <input class="adm-control" name="alt_en" value="<?= e($item['alt_en']) ?>" placeholder="Alt EN" aria-label="Mô tả ảnh tiếng Anh" style="margin-top:4px;">
        <button type="submit" class="adm-btn adm-btn-sm" style="margin-top:6px;">Lưu</button>
      </form>
      </details>
<?php if (str_starts_with((string) $item['file_path'], 'uploads/')): ?>
      <form method="post" action="<?= e(url('/admin/media/' . (int) $item['id'] . '/delete')) ?>" data-ajax data-ajax-remove=".adm-media-item" data-confirm="Xóa ảnh “<?= e($item['file_name']) ?>”?">
        <?= Csrf::field() ?>
        <button type="submit" class="adm-btn adm-btn-sm adm-btn-ghost">Xóa ảnh</button>
      </form>
<?php else: ?>
      <div class="adm-muted">Ảnh mặc định</div>
<?php endif; ?>
    </div>
  </div>
<?php endforeach; ?>
</div>
<div class="adm-card adm-card-flush adm-mt"><?= adm_pagination($result, '/admin/media') ?></div>
