<?php

declare(strict_types=1);

use App\Models\Setting;
use Core\Request;

defined('HPT_APP') or exit;

/** Header một hàng cố định + drawer mobile. */
$path = Request::path();
$contactAnchor = match ($page) {
    'home'  => '#haiphongtech_media_home_cta',
    'intro' => '#haiphongtech_media_intro_cta',
    default => '#haiphongtech_media_layout_contact',
};
$videoBase = '/' . locale() . '/' . locale_info()['paths']['video'] . '/';
$navigation = [
    ['label' => lang('nav.home'), 'href' => page_url('home'), 'active' => $path === page_path('home')],
    ['label' => lang('nav.intro'), 'href' => page_url('intro'), 'active' => $path === page_path('intro')],
    ['label' => lang('nav.videos'), 'href' => page_url('videos'), 'active' => $path === page_path('videos') || str_starts_with($path, $videoBase)],
    ['label' => lang('nav.solutions'), 'href' => page_url('solutions'), 'active' => str_starts_with($path, page_path('solutions'))],
    ['label' => lang('nav.brands'), 'href' => page_url('brands'), 'active' => str_starts_with($path, page_path('brands'))],
    ['label' => lang('nav.life'), 'href' => page_url('life'), 'active' => $path === page_path('life')],
    ['label' => lang('nav.blog'), 'href' => page_url('blogs'), 'active' => $path === page_path('blogs') || str_starts_with($path, page_path('post', ''))],
    ['label' => lang('nav.contact'), 'href' => $contactAnchor, 'active' => false],
];
// Liên kết thật sang đúng trang tương ứng của từng ngôn ngữ (Google theo dõi được, không cần JS).
$languages = [];
foreach (locales() as $code) {
    $languages[$code] = url($meta['alternates'][$code] ?? page_path('home', null, $code));
}
$anchors = match ($page) {
    'home'  => ['services', 'results', 'lab', 'shorts', 'testimonials', 'cta'],
    'intro' => ['origin', 'turning', 'lab', 'ecosystem', 'partners', 'cta'],
    default => [],
};
$hotline = Setting::get('hotline_primary', '0866 555 212');
?>
  <header class="haiphongtech_media_layout_header" id="haiphongtech_media_layout_header">
    <div class="haiphongtech_media_layout_container haiphongtech_media_layout_header_inner">
      <a href="<?= e(page_url('home')) ?>" class="haiphongtech_media_layout_logo">
        <span class="haiphongtech_media_layout_logo_mark">HPT</span>
        <span class="haiphongtech_media_layout_logo_text">
          <span class="haiphongtech_media_layout_logo_name"><?= e(brand_name()) ?></span>
          <span class="haiphongtech_media_layout_logo_sub">MEDIA.HAIPHONGTECH.VN</span>
        </span>
      </a>
      <nav class="haiphongtech_media_layout_nav" aria-label="<?= e(lang('nav.label')) ?>">
<?php foreach ($navigation as $item): ?>
        <a href="<?= e($item['href']) ?>" class="haiphongtech_media_layout_nav_link<?= $item['active'] ? ' haiphongtech_media_layout_nav_active' : '' ?>"<?= $item['active'] ? ' aria-current="page"' : '' ?>><?= e($item['label']) ?></a>
<?php endforeach; ?>
      </nav>
      <div class="haiphongtech_media_layout_header_actions">
        <details class="haiphongtech_media_layout_lang" id="haiphongtech_media_layout_lang">
          <summary class="haiphongtech_media_layout_lang_current" aria-label="<?= e(lang('lang.label')) ?>"><?= e(locale_info()['short']) ?></summary>
          <div class="haiphongtech_media_layout_lang_menu">
<?php foreach ($languages as $code => $href): ?>
<?php $item = locale_info($code); ?>
            <a href="<?= e($href) ?>" lang="<?= e($item['html']) ?>" hreflang="<?= e($item['hreflang']) ?>" class="haiphongtech_media_layout_lang_item<?= locale() === $code ? ' haiphongtech_media_layout_lang_active' : '' ?>"<?= locale() === $code ? ' aria-current="true"' : '' ?>><span><?= e($item['label']) ?></span><small><?= e($item['short']) ?></small></a>
<?php endforeach; ?>
          </div>
        </details>
        <a href="tel:<?= e(phone_digits($hotline)) ?>" class="haiphongtech_media_layout_hotline_pill"><?= e($hotline) ?></a>
        <button type="button" class="haiphongtech_media_layout_cta_btn<?= $page === 'home' ? ' haiphongtech_media_layout_magnetic' : '' ?>" id="haiphongtech_media_layout_open_quote_nav" data-hpt-quote><?= e(lang($page === 'home' ? 'cta.home' : 'cta.default')) ?></button>
        <button type="button" class="haiphongtech_media_layout_burger" id="haiphongtech_media_layout_burger_btn" aria-label="<?= e(lang('nav.open')) ?>" aria-expanded="false">☰</button>
      </div>
    </div>
  </header>
  <nav class="haiphongtech_media_layout_chips" aria-label="<?= e(lang('quick.label')) ?>">
<?php if ($anchors !== []): ?>
<?php foreach ($anchors as $anchor): ?>
    <a href="#haiphongtech_media_<?= e($page) ?>_<?= e($anchor) ?>"><?= e(lang("{$page}.anchor.{$anchor}")) ?></a>
<?php endforeach; ?>
<?php else: ?>
<?php foreach (array_slice($navigation, 1, 6) as $item): ?>
    <a href="<?= e($item['href']) ?>"<?= $item['active'] ? ' class="haiphongtech_media_layout_chips_active" aria-current="page"' : '' ?>><?= e($item['label']) ?></a>
<?php endforeach; ?>
<?php endif; ?>
  </nav>
<?php \Core\View::start('drawer'); ?>
  <div class="haiphongtech_media_layout_drawer" id="haiphongtech_media_layout_drawer">
    <div class="haiphongtech_media_layout_drawer_bg" id="haiphongtech_media_layout_drawer_bg"></div>
    <div class="haiphongtech_media_layout_drawer_panel">
      <div class="haiphongtech_media_layout_drawer_head">
        <strong><?= e(site_name()) ?></strong>
        <button type="button" id="haiphongtech_media_layout_drawer_close" aria-label="<?= e(lang('modal.close')) ?>">✕</button>
      </div>
      <div class="haiphongtech_media_layout_drawer_langs" role="group" aria-label="<?= e(lang('lang.label')) ?>">
<?php foreach ($languages as $code => $href): ?>
<?php $item = locale_info($code); ?>
        <a href="<?= e($href) ?>" lang="<?= e($item['html']) ?>" hreflang="<?= e($item['hreflang']) ?>"<?= locale() === $code ? ' class="haiphongtech_media_layout_lang_active" aria-current="true"' : '' ?>><?= e($item['label']) ?></a>
<?php endforeach; ?>
      </div>
      <div class="haiphongtech_media_layout_drawer_links">
<?php foreach ($navigation as $item): ?>
        <a href="<?= e($item['href']) ?>" class="haiphongtech_media_layout_drawer_link"><?= e($item['label']) ?></a>
<?php endforeach; ?>
<?php if ($anchors !== []): ?>
        <span class="haiphongtech_media_layout_drawer_label"><?= e(lang('nav.on_page')) ?></span>
<?php foreach ($anchors as $anchor): ?>
        <a href="#haiphongtech_media_<?= e($page) ?>_<?= e($anchor) ?>" class="haiphongtech_media_layout_drawer_link"><?= e(lang("{$page}.anchor.{$anchor}")) ?></a>
<?php endforeach; ?>
<?php endif; ?>
      </div>
    </div>
  </div>
<?php \Core\View::stop(); ?>
