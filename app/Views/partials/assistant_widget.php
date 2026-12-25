<?php

declare(strict_types=1);

use App\Models\Brand;
use App\Models\Setting;
use Core\Cache;

defined('HPT_APP') or exit;

/** Nút nổi Trợ lý HPT: hỏi nhanh nhu cầu rồi gửi thẳng về bảng leads. */
$suffix = $page === 'intro' ? '_intro' : '';
$replace = [
    'zalo'    => Setting::get('zalo_support'),
    'address' => Setting::localized('address_showroom'),
    'hotline' => Setting::get('hotline_primary'),
];
$brandNames = Cache::remember('brand_names', static fn (): array => array_column(Brand::published(), 'name'));
?>
  <div class="haiphongtech_media_layout_float_stack">
    <div class="haiphongtech_media_layout_chat_box" id="haiphongtech_media_layout_chat_box">
      <div class="haiphongtech_media_layout_chat_head">
        <span><?= e(lang('assistant.title')) ?></span>
        <button type="button" id="haiphongtech_media_layout_chat_close" aria-label="<?= e(lang('assistant.close')) ?>">✕</button>
      </div>
      <div class="haiphongtech_media_layout_chat_body" id="haiphongtech_media_layout_chat_body">
        <div><?= e(lang('assistant.greeting' . $suffix)) ?></div>
<?php foreach ([1, 2, 3] as $number): ?>
        <button type="button" class="haiphongtech_media_layout_chat_q" data-interest="<?= e(substr(lang('assistant.q' . $number . $suffix), 3)) ?>" data-reply="<?= e(lang('assistant.a' . $number . $suffix, $replace)) ?>"><?= e(lang('assistant.q' . $number . $suffix)) ?></button>
<?php endforeach; ?>
        <form class="haiphongtech_media_layout_chat_form" id="haiphongtech_media_layout_chat_form" action="<?= e(url('/api/leads')) ?>" method="post" data-hpt-lead>
          <select class="haiphongtech_media_layout_form_input" name="message" aria-label="<?= e(lang('assistant.brand')) ?>">
            <option value=""><?= e(lang('assistant.any_brand')) ?></option>
<?php foreach ($brandNames as $name): ?>
            <option value="<?= e(lang('assistant.brand') . ': ' . $name) ?>"><?= e($name) ?></option>
<?php endforeach; ?>
          </select>
          <input class="haiphongtech_media_layout_form_input" type="text" name="product_code" maxlength="190" placeholder="<?= e(lang('assistant.code')) ?>" aria-label="<?= e(lang('assistant.code')) ?>" />
          <input class="haiphongtech_media_layout_form_input" type="tel" name="phone" required maxlength="30" autocomplete="tel" placeholder="<?= e(lang('assistant.phone')) ?>" aria-label="<?= e(lang('assistant.phone')) ?>" />
          <input type="hidden" name="source_channel" value="assistant" />
          <input type="hidden" name="service_interest" value="" />
          <input class="haiphongtech_media_layout_honeypot" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" />
          <div class="haiphongtech_media_layout_form_error" role="alert"></div>
          <button type="submit" class="haiphongtech_media_layout_chat_send"><?= e(lang('assistant.send')) ?></button>
        </form>
      </div>
    </div>
    <button type="button" class="haiphongtech_media_layout_float_btn" id="haiphongtech_media_layout_chat_toggle"><?= e(lang('assistant.button')) ?></button>
  </div>
