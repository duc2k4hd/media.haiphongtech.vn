<?php

declare(strict_types=1);

use Core\View;

defined('HPT_APP') or exit;

/** Trang chủ: render các section đang bật theo đúng thứ tự trong CSDL. */
?>
  <div class="haiphongtech_media_home_progress" id="haiphongtech_media_home_progress"></div>
<?php
$allowed = ['hero', 'partners', 'products', 'services', 'results', 'lab', 'shorts', 'videos', 'brandwall', 'testimonials', 'about', 'faq', 'cta'];
$stylesPrinted = false;
foreach ($sections as $section) {
    if (!in_array($section['key'], $allowed, true)) {
        continue;
    }
    // CSS đặt ngay sau hero (đã có critical CSS); nếu hero bị tắt thì đặt trước section đầu tiên.
    if (!$stylesPrinted && $section['key'] !== 'hero') {
        echo stylesheet_tags('home');
        $stylesPrinted = true;
    }
    View::partial("pages/home/{$section['key']}", [
        'section'      => $section,
        'brands'       => $brands,
        'solutions'    => $solutions,
        'shorts'       => $shorts,
        'testimonials' => $testimonials,
        'productGroups' => $productGroups,
        'longVideos'    => $longVideos,
        'moreShorts'    => $moreShorts,
        'allBrands'     => $allBrands,
    ]);
    if (!$stylesPrinted) {
        echo stylesheet_tags('home');
        $stylesPrinted = true;
    }
}
