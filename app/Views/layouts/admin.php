<?php

declare(strict_types=1);

use Core\Csrf;
use Core\Request;
use Core\View;

defined('HPT_APP') or exit;

/** Layout chung cho toàn bộ /admin. */
require_once HPT_ROOT . '/app/Views/admin/partials/fields.php';

$path = Request::path();
$menu = [
    ['/admin', 'home', 'Tổng quan'],
    ['/admin/leads', 'leads', 'Yêu cầu báo giá'],
    ['/admin/sections', 'sections', 'Nội dung trang'],
    ['/admin/videos', 'videos', 'Video & Shorts'],
    ['/admin/solutions', 'solutions', 'Giải pháp'],
    ['/admin/brands', 'brands', 'Hãng phân phối'],
    ['/admin/products', 'products', 'Sản phẩm'],
    ['/admin/milestones', 'sections', 'Mốc theo năm'],
    ['/admin/moments', 'media', 'Hoạt động'],
    ['/admin/posts', 'sections', 'Bài viết'],
    ['/admin/testimonials', 'testimonials', 'Đánh giá'],
    ['/admin/media', 'media', 'Thư viện Media'],
    ['/admin/settings', 'settings', 'Cài đặt'],
];
$currentLabel = 'Tổng quan';
foreach ($menu as [$href, , $label]) {
    if ($href !== '/admin' && str_starts_with($path, $href)) {
        $currentLabel = $label;
    }
}
$commands = array_map(static fn (array $item): array => ['group' => 'Điều hướng', 'label' => $item[2], 'url' => url($item[0])], $menu);
foreach (['videos' => 'Thêm video mới', 'solutions' => 'Thêm giải pháp', 'brands' => 'Thêm hãng', 'products' => 'Thêm sản phẩm', 'testimonials' => 'Thêm đánh giá', 'milestones' => 'Thêm mốc theo năm', 'moments' => 'Thêm hoạt động', 'posts' => 'Viết bài mới'] as $slug => $label) {
    $commands[] = ['group' => 'Tạo mới', 'label' => $label, 'url' => url("/admin/{$slug}/create")];
}
$commands[] = ['group' => 'Thao tác', 'label' => 'Chuyển chế độ Sáng / Tối', 'action' => 'theme'];
$commands[] = ['group' => 'Thao tác', 'label' => 'Xóa toàn bộ cache', 'action' => 'cache'];
foreach (adm_langs() as $lang => [$name]) {
    $commands[] = ['group' => 'Thao tác', 'label' => 'Xem website — ' . $name, 'url' => page_url('home', null, $lang), 'blank' => true];
}
$createLinks = [
    ['/admin/videos/create', 'videos', 'Video mới'],
    ['/admin/solutions/create', 'solutions', 'Giải pháp mới'],
    ['/admin/testimonials/create', 'testimonials', 'Đánh giá mới'],
    ['/admin/brands/create', 'brands', 'Hãng mới'],
    ['/admin/products/create', 'products', 'Sản phẩm mới'],
    ['/admin/media', 'media', 'Tải ảnh lên'],
];
$json = static fn (mixed $value): string => (string) json_encode($value, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="noindex, nofollow" />
  <meta name="csrf-token" content="<?= e(Csrf::token()) ?>" />
  <title><?= e($title ?? 'Quản trị') ?> · HPT Admin</title>
  <link rel="icon" href="<?= e(asset(brand_image('favicon')['path'])) ?>" type="<?= e(brand_image('favicon')['type']) ?>" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <script>
    try {
      var t = localStorage.getItem('hpt_admin_theme') || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
      document.documentElement.dataset.theme = t;
      if (localStorage.getItem('hpt_admin_rail') === '1') document.documentElement.dataset.rail = '1';
    } catch (e) {}
  </script>
  <link rel="stylesheet" href="<?= e(asset('assets/css/admin.css')) ?>" />
  <script src="<?= e(asset('assets/js/admin.js')) ?>" defer></script>
</head>
<body data-base="<?= e(url('/')) ?>"<?php if (!empty($flash)): ?> data-flash="<?= e($flash['message']) ?>" data-flash-type="<?= e($flash['type']) ?>"<?php endif; ?>>
  <aside class="adm-sidebar" id="adm-sidebar">
    <a class="adm-brand" href="<?= e(url('/admin')) ?>">
      <img class="adm-brand-mark" src="<?= e(asset(brand_image('favicon')['path'])) ?>" width="32" height="32" alt="">
      <span class="adm-brand-text"><strong>Hải Phòng Tech</strong><small>Media Admin</small></span>
    </a>
    <nav class="adm-nav" aria-label="Phân hệ quản trị">
<?php foreach ($menu as [$href, $icon, $label]): ?>
<?php $active = $href === '/admin' ? $path === '/admin' : str_starts_with($path, $href); ?>
      <a href="<?= e(url($href)) ?>" class="adm-nav-link<?= $active ? ' is-active' : '' ?>" title="<?= e($label) ?>"<?= $active ? ' aria-current="page"' : '' ?>>
        <?= adm_icon($icon) ?><span><?= e($label) ?></span>
<?php if ($href === '/admin/leads' && $newLeads > 0): ?>
        <em class="adm-count"><?= (int) $newLeads ?></em>
<?php endif; ?>
      </a>
<?php endforeach; ?>
    </nav>
    <div class="adm-sidebar-foot">
      <div class="adm-user"><strong><?= e($user['full_name']) ?></strong><small><?= e($user['role']) ?></small></div>
      <form method="post" action="<?= e(url('/admin/logout')) ?>"><?= Csrf::field() ?><button class="adm-icon-btn" type="submit" title="Đăng xuất" aria-label="Đăng xuất"><?= adm_icon('logout') ?></button></form>
    </div>
  </aside>
  <div class="adm-backdrop" id="adm-backdrop"></div>

  <div class="adm-shell">
    <header class="adm-topbar">
      <button type="button" class="adm-icon-btn" id="adm-menu" aria-label="Thu gọn / mở menu"><?= adm_icon('menu') ?></button>
      <nav class="adm-crumbs" aria-label="Breadcrumb"><a href="<?= e(url('/admin')) ?>">Admin</a><span>/</span><strong><?= e($currentLabel) ?></strong></nav>
      <button type="button" class="adm-search-btn" id="adm-palette-open"><?= adm_icon('search') ?><span>Tìm nhanh…</span><kbd>Ctrl K</kbd></button>
      <button type="button" class="adm-icon-btn" id="adm-theme" title="Sáng / Tối" aria-label="Chuyển chế độ sáng tối"><?= adm_icon('sun') ?></button>
      <details class="adm-pop adm-pop-right adm-hide-sm">
        <summary class="adm-btn adm-btn-sm adm-btn-primary"><?= adm_icon('plus') ?>Thêm</summary>
        <div class="adm-pop-body adm-menu">
<?php foreach ($createLinks as [$href, $icon, $label]): ?>
          <a href="<?= e(url($href)) ?>"><?= adm_icon($icon) ?><?= e($label) ?></a>
<?php endforeach; ?>
        </div>
      </details>
      <a class="adm-btn adm-btn-sm adm-btn-leads" href="<?= e(url('/admin/leads?status=new')) ?>" title="Lead mới"><?= adm_icon('leads') ?><span class="adm-hide-sm">Lead mới</span><b><?= (int) $newLeads ?></b></a>
      <details class="adm-pop adm-pop-right">
        <summary class="adm-btn adm-btn-sm" aria-label="Xem website"><?= adm_icon('external') ?><span class="adm-hide-sm">Xem web</span></summary>
        <div class="adm-pop-body adm-menu">
<?php foreach (adm_langs() as $lang => [$name, $short]): ?>
          <a href="<?= e(page_url('home', null, $lang)) ?>" target="_blank" rel="noopener"><span class="adm-lang is-ok"><?= e($short) ?></span><?= e($name) ?></a>
<?php endforeach; ?>
        </div>
      </details>
      <form method="post" action="<?= e(url('/admin/cache/clear')) ?>" data-ajax id="adm-cache-form"><?= Csrf::field() ?><button class="adm-btn adm-btn-sm" type="submit"><?= adm_icon('refresh') ?><span class="adm-hide-sm">Xóa Cache</span></button></form>
    </header>
    <main class="adm-main">
      <?= View::yield('content') ?>
    </main>
  </div>

  <details class="adm-pop adm-fab">
    <summary aria-label="Thêm mới"><?= adm_icon('plus') ?></summary>
    <div class="adm-pop-body adm-menu">
<?php foreach ($createLinks as [$href, $icon, $label]): ?>
      <a href="<?= e(url($href)) ?>"><?= adm_icon($icon) ?><?= e($label) ?></a>
<?php endforeach; ?>
    </div>
  </details>
  <nav class="adm-tabbar" aria-label="Điều hướng nhanh">
<?php foreach ([['/admin', 'home', 'Tổng quan'], ['/admin/leads', 'leads', 'Lead'], ['/admin/videos', 'videos', 'Video'], ['/admin/sections', 'sections', 'Nội dung']] as [$href, $icon, $label]): ?>
<?php $active = $href === '/admin' ? $path === '/admin' : str_starts_with($path, $href); ?>
    <a href="<?= e(url($href)) ?>"<?= $active ? ' class="is-active" aria-current="page"' : '' ?>><?= adm_icon($icon) ?><span><?= e($label) ?></span><?php if ($href === '/admin/leads' && $newLeads > 0): ?><em><?= (int) $newLeads ?></em><?php endif; ?></a>
<?php endforeach; ?>
    <button type="button" data-open-menu><?= adm_icon('menu') ?><span>Menu</span></button>
  </nav>

  <div class="adm-modal" id="adm-confirm" hidden>
    <div class="adm-dialog" role="alertdialog" aria-modal="true" aria-labelledby="adm-confirm-text">
      <p id="adm-confirm-text"></p>
      <div class="adm-row adm-row-end"><button type="button" class="adm-btn" data-confirm-cancel>Hủy</button><button type="button" class="adm-btn adm-btn-danger" data-confirm-ok>Đồng ý</button></div>
    </div>
  </div>

  <div class="adm-modal adm-modal-top" id="adm-palette" hidden>
    <div class="adm-dialog adm-palette" role="dialog" aria-modal="true" aria-label="Tìm nhanh">
      <input type="text" id="adm-palette-input" placeholder="Gõ tên trang, video, giải pháp, khách hàng…" autocomplete="off" />
      <ul id="adm-palette-list" role="listbox"></ul>
    </div>
  </div>

  <div class="adm-modal" id="adm-picker" hidden>
    <div class="adm-dialog adm-picker" role="dialog" aria-modal="true" aria-label="Thư viện ảnh">
      <div class="adm-row adm-between">
        <strong>Chọn ảnh từ thư viện</strong>
        <span class="adm-row">
          <label class="adm-btn adm-btn-sm">Tải ảnh mới<input type="file" id="adm-picker-upload" accept="image/jpeg,image/png,image/webp" multiple hidden></label>
          <button type="button" class="adm-btn adm-btn-sm" data-picker-close>Đóng</button>
        </span>
      </div>
      <div class="adm-media-grid" id="adm-picker-grid"></div>
      <div class="adm-row adm-row-end"><button type="button" class="adm-btn adm-btn-sm" id="adm-picker-more" hidden>Xem thêm</button></div>
    </div>
  </div>

  <div class="adm-toasts" id="adm-toasts" aria-live="polite"></div>
  <script type="application/json" id="adm-commands"><?= $json($commands) ?></script>
</body>
</html>
