<?php

declare(strict_types=1);

use App\Models\Lead;
use Core\Auth;
use Core\Csrf;

defined('HPT_APP') or exit;

require_once HPT_ROOT . '/app/Views/admin/partials/fields.php';
$next = ['new' => ['contacted', 'Đã gọi'], 'contacted' => ['quoted', 'Đã báo giá'], 'quoted' => ['won', 'Chốt đơn']];
?>
<div class="adm-table-wrap">
  <table class="adm-table adm-table-cards adm-table-leads">
    <thead><tr><th>Khách hàng</th><th>Yêu cầu</th><th>Nguồn</th><th>Trạng thái</th><th>Thao tác nhanh</th></tr></thead>
    <tbody>
<?php foreach ($result['rows'] as $lead): ?>
<?php $digits = phone_digits($lead['phone']); ?>
      <tr>
        <td class="adm-title-cell">
          <strong><?= e($lead['full_name']) ?></strong>
          <div><a href="tel:<?= e($digits) ?>"><?= e($lead['phone']) ?></a></div>
<?php if ($lead['email']): ?>
          <div class="adm-muted"><a href="mailto:<?= e($lead['email']) ?>"><?= e($lead['email']) ?></a></div>
<?php endif; ?>
<?php if ($lead['company']): ?>
          <div class="adm-muted"><?= e($lead['company']) ?></div>
<?php endif; ?>
        </td>
        <td class="adm-cell-wide">
<?php if ($lead['product_code']): ?>
          <span class="adm-badge"><?= e($lead['product_code']) ?></span>
<?php endif; ?>
<?php if ($lead['service_interest']): ?>
          <div><?= e($lead['service_interest']) ?></div>
<?php endif; ?>
<?php if ((string) $lead['message'] !== ''): ?>
          <div class="adm-muted adm-clamp" title="<?= e($lead['message']) ?>"><?= e($lead['message']) ?></div>
<?php endif; ?>
          <details class="adm-note">
            <summary><?= (string) $lead['internal_note'] !== '' ? '📝 ' . e(mb_strimwidth((string) $lead['internal_note'], 0, 48, '…')) : '+ Ghi chú' ?></summary>
            <form method="post" action="<?= e(url('/admin/leads/' . (int) $lead['id'])) ?>" data-ajax>
              <?= Csrf::field() ?>
              <textarea class="adm-control" name="internal_note" rows="2" maxlength="3000" aria-label="Ghi chú nội bộ"><?= "\n" . e($lead['internal_note']) ?></textarea>
              <button type="submit" class="adm-btn adm-btn-sm">Lưu ghi chú</button>
            </form>
          </details>
        </td>
        <td class="adm-cell-meta">
          <span class="adm-badge"><?= e(Lead::CHANNELS[$lead['source_channel']] ?? $lead['source_channel']) ?></span>
<?php if (!empty($lead['locale'])): ?>
          <span class="adm-lang is-ok" title="Khách xem website bằng ngôn ngữ này"><?= e(adm_langs()[$lead['locale']][1] ?? strtoupper($lead['locale'])) ?></span>
<?php endif; ?>
          <div class="adm-muted"><?= format_date($lead['created_at'], 'd/m/Y H:i') ?></div>
          <div class="adm-muted adm-opt"><?= e($lead['source_page']) ?></div>
        </td>
        <td class="adm-cell-meta">
          <select class="adm-status" data-lead-id="<?= (int) $lead['id'] ?>" data-status="<?= e($lead['status']) ?>" aria-label="Trạng thái">
<?php foreach (Lead::STATUSES as $key => $label): ?>
            <option value="<?= $key ?>"<?= $lead['status'] === $key ? ' selected' : '' ?>><?= e($label) ?></option>
<?php endforeach; ?>
          </select>
        </td>
        <td class="adm-cell-actions">
          <div class="adm-row">
            <a class="adm-btn adm-btn-sm adm-btn-primary" href="tel:<?= e($digits) ?>">Gọi</a>
            <a class="adm-btn adm-btn-sm" href="https://zalo.me/<?= e($digits) ?>" target="_blank" rel="noopener">Zalo</a>
            <?= adm_copy((string) $lead['phone'], 'Chép SĐT') ?>
<?php if (isset($next[$lead['status']])): ?>
            <button type="button" class="adm-btn adm-btn-sm adm-btn-ok" data-lead-set="<?= $next[$lead['status']][0] ?>" data-lead-id="<?= (int) $lead['id'] ?>">✓ <?= e($next[$lead['status']][1]) ?></button>
<?php endif; ?>
<?php if (Auth::isAdmin()): ?>
            <form method="post" action="<?= e(url('/admin/leads/' . (int) $lead['id'] . '/delete')) ?>" data-ajax data-ajax-remove="tr" data-confirm="Xóa yêu cầu của “<?= e($lead['full_name']) ?>”?">
              <?= Csrf::field() ?>
              <button type="submit" class="adm-icon-btn adm-danger" aria-label="Xóa yêu cầu" title="Xóa"><?= adm_icon('trash') ?></button>
            </form>
<?php endif; ?>
          </div>
        </td>
      </tr>
<?php endforeach; ?>
<?php if ($result['rows'] === []): ?>
      <tr><td colspan="5" class="adm-empty">Không có yêu cầu phù hợp.</td></tr>
<?php endif; ?>
    </tbody>
  </table>
</div>
<?= adm_pagination($result, '/admin/leads') ?>
