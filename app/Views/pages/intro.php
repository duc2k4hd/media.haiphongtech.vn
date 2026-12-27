<?php

declare(strict_types=1);

use Core\View;

defined('HPT_APP') or exit;

/** Trang giới thiệu: render các section đang bật theo đúng thứ tự trong CSDL. */
$allowed = [
    'hero', 'stage', 'origin', 'timeline', 'bento', 'turning', 'structure', 'method', 'team', 'market',
    'resilience', 'now', 'subbrand', 'lab', 'ecosystem', 'culture', 'journal', 'solutions', 'gallery', 'partners', 'cta',
];
$stylesPrinted = false;
foreach ($sections as $section) {
    if (!in_array($section['key'], $allowed, true)) {
        continue;
    }
    if (!$stylesPrinted && $section['key'] !== 'hero') {
        echo stylesheet_tags('intro');
        $stylesPrinted = true;
    }
    View::partial("pages/intro/{$section['key']}", [
        'section'   => $section,
        'brands'    => $brands,
        'labVideos' => $labVideos,
        'milestones' => $milestones,
    ]);
    if (!$stylesPrinted) {
        echo stylesheet_tags('intro');
        $stylesPrinted = true;
    }
}
?>
  <dialog class="haiphongtech_media_intro_zoom" id="haiphongtech_media_intro_zoom">
    <button type="button" aria-label="<?= e(lang('modal.close')) ?>">✕</button>
    <figure><img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="" width="900" height="900"><figcaption></figcaption></figure>
  </dialog>
