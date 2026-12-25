<?php

declare(strict_types=1);

use App\Models\Setting;

defined('HPT_APP') or exit;

/** Thanh nút nhanh cố định đáy màn hình trên mobile: Gọi, Zalo, Video, Trợ lý, Báo giá. */
$hotline = Setting::get('hotline_primary', '0866 555 212');
$zalo = Setting::get('zalo_support');
$icon = static fn (string $path): string => '<svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . $path . '"/></svg>';
?>
  <nav class="haiphongtech_media_layout_mobile_bar" aria-label="<?= e(lang('quick.label')) ?>">
    <a href="tel:<?= e(phone_digits($hotline)) ?>" class="haiphongtech_media_layout_mobile_call"><?= $icon('M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z') ?><span><?= e(lang('quick.call')) ?></span></a>
    <a href="https://zalo.me/<?= e(phone_digits($zalo)) ?>" target="_blank" rel="noopener"><?= $icon('M12 4C7 4 3 7.3 3 11.4c0 2.3 1.3 4.4 3.3 5.700L5.500 20.500l3.900-2c.8.2 1.700.3 2.600.3 5 0 9-3.300 9-7.400S17 4 12 4z') ?><span><?= e(lang('quick.zalo')) ?></span></a>
    <a href="<?= e(page_url('videos')) ?>"><?= $icon('M4 5h16a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zM10 9l5 3-5 3z') ?><span><?= e(lang('quick.videos')) ?></span></a>
    <button type="button" data-hpt-chat><?= $icon('M12 3v3M7 6h10a3 3 0 0 1 3 3v7a3 3 0 0 1-3 3H7a3 3 0 0 1-3-3V9a3 3 0 0 1 3-3zM9 12h.01M15 12h.01M9 15.500h6') ?><span><?= e(lang('quick.assistant')) ?></span></button>
    <button type="button" id="haiphongtech_media_layout_mobile_quote" class="haiphongtech_media_layout_mobile_quote" data-hpt-quote><?= $icon('M7 3h7l5 5v12a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1zM14 3v5h5M9 13h7M9 17h5') ?><span><?= e(lang('quick.quote')) ?></span></button>
  </nav>
