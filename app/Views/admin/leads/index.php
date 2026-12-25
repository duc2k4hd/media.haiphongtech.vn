<?php

declare(strict_types=1);

use App\Models\Lead;
use Core\View;

defined('HPT_APP') or exit;

$query = http_build_query(array_filter($filter, static fn (string $v): bool => $v !== ''));
$more = $filter['channel'] !== '' || $filter['from'] !== '' || $filter['to'] !== '';
?>
<div class="adm-head">
  <h1>Yêu cầu báo giá</h1>
  <a class="adm-btn" id="adm-lead-export" href="<?= e(url('/admin/leads/export') . ($query !== '' ? '?' . $query : '')) ?>"><?= adm_icon('download') ?>Xuất CSV</a>
</div>

<nav class="adm-chips adm-mb" aria-label="Lọc theo trạng thái">
<?php foreach (['' => 'Tất cả'] + Lead::STATUSES as $key => $label): ?>
  <a class="adm-chip<?= $filter['status'] === $key ? ' is-active' : '' ?>" href="<?= e(url('/admin/leads') . ($key === '' ? '' : '?status=' . $key)) ?>"><?= e($label) ?><b><?= (int) $counts[$key === '' ? 'total' : $key] ?></b></a>
<?php endforeach; ?>
</nav>

<form class="adm-card adm-filter" id="adm-lead-filter" method="get" action="<?= e(url('/admin/leads')) ?>">
  <input type="hidden" name="status" value="<?= e($filter['status']) ?>">
  <input class="adm-control" type="search" name="q" value="<?= e($filter['q']) ?>" placeholder="Tìm tên, SĐT, mã thiết bị…" aria-label="Tìm kiếm" autocomplete="off">
  <details class="adm-advanced"<?= $more ? ' open' : '' ?>>
    <summary>Lọc thêm</summary>
    <div class="adm-grid adm-grid-3">
      <?= adm_select('channel', 'Kênh nguồn', ['' => 'Tất cả'] + Lead::CHANNELS, $filter['channel']) ?>
      <?= adm_input('from', 'Từ ngày', $filter['from'], ['type' => 'date']) ?>
      <?= adm_input('to', 'Đến ngày', $filter['to'], ['type' => 'date']) ?>
    </div>
  </details>
</form>

<div class="adm-card adm-card-flush adm-mt" id="adm-lead-results">
<?php View::partial('admin/leads/rows', ['result' => $result]); ?>
</div>
