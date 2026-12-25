<?php

declare(strict_types=1);

use App\Controllers\Admin\SectionController;

defined('HPT_APP') or exit;
?>
<div class="adm-head">
  <div><h1>Nội dung trang</h1><p>Kéo-thả hoặc dùng mũi tên để đổi thứ tự.</p></div>
  <a class="adm-btn" href="<?= e(page_url($current === 'home' ? 'home' : 'intro', null, 'vi')) ?>" target="_blank" rel="noopener"><?= adm_icon('external') ?>Xem trang</a>
</div>
<div class="adm-tabs">
<?php foreach (SectionController::PAGES as $key => $label): ?>
  <a class="adm-tab<?= $current === $key ? ' is-active' : '' ?>" href="<?= e(url('/admin/sections') . '?page=' . $key) ?>"><?= e($label) ?></a>
<?php endforeach; ?>
</div>
<div class="adm-card adm-card-flush" id="adm-sortable" data-page="<?= e($current) ?>">
<?php foreach ($sections as $section): ?>
  <div class="adm-sort-item" draggable="true" data-id="<?= (int) $section['id'] ?>">
    <span class="adm-handle" aria-hidden="true">⋮⋮</span>
    <div class="adm-sort-main">
      <a href="<?= e(url('/admin/sections/' . (int) $section['id'] . '/edit')) ?>"><?= e($section['admin_label']) ?></a>
      <div class="adm-muted" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= e(plain($section['title_vi'])) ?></div>
    </div>
    <span class="adm-opt"><?= adm_lang_badges($section, ['title']) ?></span>
    <button type="button" class="adm-icon-btn" data-move="up" aria-label="Đưa lên"><?= adm_icon('up') ?></button>
    <button type="button" class="adm-icon-btn" data-move="down" aria-label="Đưa xuống"><?= adm_icon('down') ?></button>
    <?= adm_status_toggle('/admin/sections/' . (int) $section['id'] . '/toggle', (int) $section['is_active'] === 1) ?>
    <a class="adm-icon-btn adm-opt" href="<?= e(url('/admin/sections/' . (int) $section['id'] . '/edit')) ?>" aria-label="Sửa"><?= adm_icon('edit') ?></a>
  </div>
<?php endforeach; ?>
</div>
