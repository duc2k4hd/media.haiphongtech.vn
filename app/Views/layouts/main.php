<?php

declare(strict_types=1);

use App\Models\Setting;
use App\Services\SeoService;
use App\Services\ShareImage;
use Core\View;

defined('HPT_APP') or exit;

/** Layout chung cho toàn bộ Frontend. */
$page ??= 'default';
$meta ??= [];
$content = View::yield('content');
$title = (string) ($meta['title'] ?? '') ?: site_name();
$description = (string) ($meta['description'] ?? '') ?: Setting::localized('seo_home_description');
$ogImage = (string) ($meta['image'] ?? '') ?: Setting::get('og_image', 'assets/images/factory.webp');
$bodyClass = match ($page) {
    'home'  => 'haiphongtech_media_home_body',
    'intro' => 'haiphongtech_media_intro_body',
    default => 'haiphongtech_media_layout_body',
};
$script = match ($page) {
    'home', 'intro', 'life'  => "assets/js/{$page}.js",
    'blogs', 'blog_detail'   => 'assets/js/blog.js',
    'videos', 'video_detail', 'brands', 'brand_detail' => 'assets/js/pages.js',
    default                  => null,
};
$extraFonts = $page === 'intro' ? '&family=Anton&family=Patrick+Hand' : '';
$fonts = 'https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=Plus+Jakarta+Sans:wght@400;500;600' . $extraFonts . '&display=swap';
$title = SeoService::title($title);
$description = SeoService::description($description);
$seo = (new SeoService())->head($meta, $title, $description);
$info = locale_info();
// Chỉ in khi mã đúng định dạng, kể cả khi giá trị bị sửa thẳng trong CSDL.
$gtm = Setting::get('gtm_id');
$gtm = preg_match('/^GTM-[A-Z0-9]{4,12}$/', $gtm) === 1 ? $gtm : '';
$ogType = (string) ($meta['og_type'] ?? 'website');
$share = preg_match('#^https?://#', $ogImage) ? ['path' => $ogImage, 'w' => null, 'h' => null] : ShareImage::for($ogImage);
$ogImageUrl = preg_match('#^https?://#', $share['path']) ? $share['path'] : absolute_url('/' . $share['path']);
?>
<!DOCTYPE html>
<html lang="<?= e($info['html']) ?>">
<head>
  <meta charset="UTF-8" />
<?php if ($gtm !== ''): ?>
  <!-- Google Tag Manager -->
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','<?= e($gtm) ?>');</script>
  <!-- End Google Tag Manager -->
<?php endif; ?>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($title) ?></title>
  <meta name="description" content="<?= e($description) ?>" />
<?php if (!empty($meta['robots'])): ?>
  <meta name="robots" content="<?= e($meta['robots']) ?>" />
<?php endif; ?>
<?php if ($seo['canonical'] !== null): ?>
  <link rel="canonical" href="<?= e($seo['canonical']) ?>" />
<?php foreach ($seo['hreflang'] as $code => $href): ?>
  <link rel="alternate" hreflang="<?= e($code) ?>" href="<?= e($href) ?>" />
<?php endforeach; ?>
<?php if ($seo['x_default'] !== null): ?>
  <link rel="alternate" hreflang="x-default" href="<?= e($seo['x_default']) ?>" />
<?php endif; ?>
  <meta property="og:url" content="<?= e($seo['canonical']) ?>" />
<?php endif; ?>
  <meta property="og:type" content="<?= e($ogType) ?>" />
  <meta property="og:site_name" content="<?= e(site_name()) ?>" />
  <meta property="og:title" content="<?= e($title) ?>" />
  <meta property="og:description" content="<?= e($description) ?>" />
  <meta property="og:image" content="<?= e($ogImageUrl) ?>" />
<?php if ($share['w'] !== null): ?>
  <meta property="og:image:width" content="<?= (int) $share['w'] ?>" />
  <meta property="og:image:height" content="<?= (int) $share['h'] ?>" />
<?php endif; ?>
  <meta property="og:image:alt" content="<?= e($title) ?>" />
<?php if (!empty($meta['published'])): ?>
  <meta property="article:published_time" content="<?= e($meta['published']) ?>" />
  <meta property="article:modified_time" content="<?= e($meta['modified'] ?? $meta['published']) ?>" />
<?php endif; ?>
  <meta property="og:locale" content="<?= e($info['og']) ?>" />
<?php foreach (locales() as $code): ?>
<?php if ($code !== locale() && isset($seo['hreflang'][locale_info($code)['hreflang']])): ?>
  <meta property="og:locale:alternate" content="<?= e(locale_info($code)['og']) ?>" />
<?php endif; ?>
<?php endforeach; ?>
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="theme-color" content="#0b4fd9" />
<?php $favicon = brand_image('favicon'); ?>
  <link rel="icon" href="<?= e(asset($favicon['path'])) ?>" type="<?= e($favicon['type']) ?>" />
  <link rel="apple-touch-icon" href="<?= e(asset($favicon['path'])) ?>" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="<?= e($fonts) ?>" rel="stylesheet" />
<?php if (!empty($meta['preload'])): ?>
  <link rel="preload" as="image" href="<?= e(media_url((string) $meta['preload'])) ?>" fetchpriority="high" />
<?php endif; ?>
  <style><?= critical_css(...page_stylesheets($page)) ?></style>
  <noscript><style>[class*="_reveal"]{opacity:1!important;transform:none!important}</style></noscript>
  <script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@graph' => $seo['graph']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
  <script>document.documentElement.classList.add('hpt_js')</script>
  <script src="<?= e(asset('assets/js/layout.js')) ?>" defer></script>
<?php if ($script !== null): ?>
  <script src="<?= e(asset($script)) ?>" defer></script>
<?php endif; ?>
</head>
<body class="<?= e($bodyClass) ?>" data-base="<?= e(url('/')) ?>" data-locale="<?= e(locale()) ?>" data-error-text="<?= e(lang('lead.error')) ?>"<?php if (!empty($viewId)): ?> data-view-type="<?= e($viewType ?? '') ?>" data-view-id="<?= (int) $viewId ?>"<?php endif; ?>>
<?php if ($gtm !== ''): ?>
  <!-- Google Tag Manager (noscript) -->
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?= e($gtm) ?>" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  <!-- End Google Tag Manager (noscript) -->
<?php endif; ?>
  <a class="haiphongtech_media_layout_skip" href="#noi-dung"><?= e(lang('skip')) ?></a>
<?php View::partial('partials/header', ['page' => $page, 'meta' => $meta]); ?>

  <main id="noi-dung">
<?= $content ?>
<?php if (!str_contains($content, 'data-hpt-styles')): ?>
<?= stylesheet_tags($page) ?>
<?php endif; ?>
  </main>

<?php
View::partial('partials/footer', ['page' => $page, 'meta' => $meta]);
View::partial('partials/mobile_bar', ['page' => $page]);
View::partial('partials/assistant_widget', ['page' => $page]);
View::partial('partials/contact_modal', ['page' => $page]);
?>
</body>
</html>
