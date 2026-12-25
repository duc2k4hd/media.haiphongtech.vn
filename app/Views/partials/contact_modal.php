<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

/** Modal yêu cầu báo giá EPC 24h, trình phát video và toast. */
$suffix = $page === 'intro' ? '_intro' : '';
?>
  <div class="haiphongtech_media_layout_modal" id="haiphongtech_media_layout_modal" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="haiphongtech_media_layout_modal_title">
    <div class="haiphongtech_media_layout_modal_card">
      <button type="button" class="haiphongtech_media_layout_modal_close" id="haiphongtech_media_layout_modal_close" aria-label="<?= e(lang('modal.close')) ?>">✕</button>
      <h3 class="haiphongtech_media_layout_modal_title" id="haiphongtech_media_layout_modal_title" data-default="<?= e(lang('modal.title')) ?>"><?= e(lang('modal.title')) ?></h3>
      <p class="haiphongtech_media_layout_modal_sub" id="haiphongtech_media_layout_modal_sub" data-default="<?= e(lang('modal.sub' . $suffix)) ?>"><?= e(lang('modal.sub' . $suffix)) ?></p>
      <form id="haiphongtech_media_layout_quote_form" action="<?= e(url('/api/leads')) ?>" method="post" data-hpt-lead>
        <div class="haiphongtech_media_layout_form_group">
          <label class="haiphongtech_media_layout_form_label" for="haiphongtech_media_layout_f_name"><?= e(lang('modal.name' . $suffix)) ?></label>
          <input class="haiphongtech_media_layout_form_input" id="haiphongtech_media_layout_f_name" name="full_name" type="text" required maxlength="160" autocomplete="name" placeholder="<?= e(lang('modal.name_ph' . $suffix)) ?>" />
        </div>
        <div class="haiphongtech_media_layout_form_group">
          <label class="haiphongtech_media_layout_form_label" for="haiphongtech_media_layout_f_phone"><?= e(lang('modal.phone')) ?></label>
          <input class="haiphongtech_media_layout_form_input" id="haiphongtech_media_layout_f_phone" name="phone" type="tel" required maxlength="30" autocomplete="tel" placeholder="<?= e(lang('modal.phone_ph')) ?>" />
        </div>
        <div class="haiphongtech_media_layout_form_group">
          <label class="haiphongtech_media_layout_form_label" for="haiphongtech_media_layout_f_note"><?= e(lang('modal.note' . $suffix)) ?></label>
          <input class="haiphongtech_media_layout_form_input" id="haiphongtech_media_layout_f_note" name="message" type="text" maxlength="2000" placeholder="<?= e(lang('modal.note_ph' . $suffix)) ?>" />
        </div>
        <input type="hidden" name="source_channel" value="form" />
        <input type="hidden" name="product_code" value="" />
        <input type="hidden" name="service_interest" value="" />
        <input class="haiphongtech_media_layout_honeypot" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" />
        <div class="haiphongtech_media_layout_form_error" role="alert"></div>
        <button type="submit" class="haiphongtech_media_layout_submit"><?= e(lang('modal.submit')) ?></button>
      </form>
    </div>
  </div>

  <div class="haiphongtech_media_layout_modal" id="haiphongtech_media_layout_player">
    <div class="haiphongtech_media_layout_player_card" id="haiphongtech_media_layout_player_card">
      <div class="haiphongtech_media_layout_player_frame" id="haiphongtech_media_layout_player_frame"></div>
      <div class="haiphongtech_media_layout_player_bar">
        <button type="button" id="haiphongtech_media_layout_player_quote"><?= e(lang('player.quote')) ?></button>
        <button type="button" id="haiphongtech_media_layout_player_close"><?= e(lang('player.close')) ?></button>
      </div>
    </div>
  </div>

  <div class="haiphongtech_media_layout_toast" id="haiphongtech_media_layout_toast" role="status" aria-live="polite"></div>
