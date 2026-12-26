<?php

declare(strict_types=1);

use App\Models\Lead;

defined('HPT_APP') or exit;

/** Vẽ biểu đồ SVG thuần: cột cho lead, đường cho lượt xem (mỗi chỉ số một biểu đồ, một trục). */
$chart = static function (array $series, string $key, string $type, string $unit): string {
    $width = 640;
    $height = 190;
    $left = 34;
    $bottom = 22;
    $plotWidth = $width - $left - 6;
    $plotHeight = $height - $bottom - 8;
    $values = array_column($series, $key);
    $max = max(4, ...$values);
    $step = (int) ceil($max / 4);
    $top = $step * 4;
    $count = count($values);
    $slot = $plotWidth / $count;
    $x = static fn (int $i): float => round($left + $slot * $i + $slot / 2, 2);
    $y = static fn (int $v): float => round(8 + $plotHeight - $v / $top * $plotHeight, 2);
    $base = $y(0);

    $svg = '<svg viewBox="0 0 ' . $width . ' ' . $height . '" role="img" aria-label="' . e($unit) . ' 30 ngày gần nhất">';
    for ($i = 0; $i <= 4; $i++) {
        $gy = $y($step * $i);
        $svg .= '<line class="grid" x1="' . $left . '" x2="' . ($width - 6) . '" y1="' . $gy . '" y2="' . $gy . '"/><text x="' . ($left - 8) . '" y="' . ($gy + 4) . '" text-anchor="end">' . ($step * $i) . '</text>';
    }
    if ($type === 'line') {
        $points = implode(' ', array_map(static fn (int $i, int $v): string => $x($i) . ',' . $y($v), array_keys($values), $values));
        $svg .= '<polygon class="area" points="' . $x(0) . ',' . $base . ' ' . $points . ' ' . $x($count - 1) . ',' . $base . '"/><polyline class="line" points="' . $points . '"/>';
    }
    foreach ($series as $i => $day) {
        $value = (int) $day[$key];
        $svg .= '<g data-tip="' . e($day['label'] . ': ' . $value . ' ' . $unit) . '"><rect class="hit" x="' . round($left + $slot * $i, 2) . '" y="8" width="' . round($slot, 2) . '" height="' . $plotHeight . '"/>';
        if ($type === 'column' && $value > 0) {
            $barWidth = round(max(4, $slot - 6), 2);
            $barX = round($x($i) - $barWidth / 2, 2);
            $barY = $y($value);
            $radius = min(4, $barWidth / 2, $base - $barY);
            $svg .= '<path class="col" d="M' . $barX . ' ' . $base . 'V' . ($barY + $radius) . 'q0-' . $radius . ' ' . $radius . '-' . $radius
                . 'h' . ($barWidth - 2 * $radius) . 'q' . $radius . ' 0 ' . $radius . ' ' . $radius . 'V' . $base . 'z"/>';
        }
        if ($type === 'line') {
            $svg .= '<circle class="dot" cx="' . $x($i) . '" cy="' . $y($value) . '" r="4"/>';
        }
        $svg .= '</g>';
        if ($i % 7 === 1) {
            $svg .= '<text x="' . $x($i) . '" y="' . ($height - 6) . '" text-anchor="middle">' . e($day['label']) . '</text>';
        }
    }
    return $svg . '</svg>';
};

$total = (int) ($kpi['leads_total'] ?? 0);
$rate = $total > 0 ? (int) round((int) $kpi['leads_handled'] / $total * 100) : 0;
$num = static fn (mixed $value): string => number_format((int) $value, 0, ',', '.');
$cards = [
    ['Lead mới (24h)', $num($kpi['new_leads_24h'] ?? 0), $total . ' tổng cộng', '/admin/leads?status=new'],
    ['Lượt xem video', $num($kpi['video_views'] ?? 0), 'cộng dồn', '/admin/videos'],
    ['Giải pháp · Hãng', ((int) ($kpi['solutions'] ?? 0)) . ' · ' . ((int) ($kpi['brands'] ?? 0)), 'đang hiển thị', '/admin/solutions'],
    ['Đã xử lý lead', $rate . '%', (int) ($kpi['leads_handled'] ?? 0) . '/' . $total, '/admin/leads'],
];
$quick = [
    ['/admin/videos/create', 'videos', 'Thêm video'],
    ['/admin/solutions/create', 'solutions', 'Thêm giải pháp'],
    ['/admin/testimonials/create', 'testimonials', 'Thêm đánh giá'],
    ['/admin/media', 'media', 'Tải ảnh'],
    ['/admin/sections?page=home', 'sections', 'Sửa trang chủ'],
    ['/admin/sections?page=intro', 'sections', 'Sửa giới thiệu'],
    ['/admin/settings#set-seo', 'search', 'SEO'],
    ['/admin/settings#set-contact', 'phone', 'Liên hệ'],
];
$tasks = array_values(array_filter([
    [(int) ($todo['video_nolink'] ?? 0), 'video đang hiện nhưng chưa có link', '/admin/videos?f=nolink'],
    [(int) ($todo['video_missing'] ?? 0), 'video thiếu bản dịch', '/admin/videos?f=missing'],
    [(int) ($todo['solution_missing'] ?? 0), 'giải pháp thiếu bản dịch', '/admin/solutions?f=missing'],
    [(int) ($todo['brand_missing'] ?? 0), 'hãng thiếu bản dịch', '/admin/brands?f=missing'],
    [(int) ($todo['product_missing'] ?? 0), 'sản phẩm thiếu bản dịch', '/admin/products?f=missing'],
    [(int) ($todo['testimonial_missing'] ?? 0), 'đánh giá thiếu bản dịch', '/admin/testimonials?f=missing'],
    [(int) ($todo['section_missing'] ?? 0), 'khối nội dung thiếu bản dịch', '/admin/sections'],
    [(int) ($todo['video_draft'] ?? 0), 'video còn là bản nháp', '/admin/videos?f=draft'],
], static fn (array $task): bool => $task[0] > 0));
$next = ['new' => ['contacted', 'Đã gọi'], 'contacted' => ['quoted', 'Đã báo giá'], 'quoted' => ['won', 'Chốt đơn']];
?>
<div class="adm-head"><h1>Tổng quan</h1><p>Xin chào, <?= e($user['full_name']) ?>.</p></div>

<div class="adm-kpis">
<?php foreach ($cards as [$label, $value, $note, $href]): ?>
  <a class="adm-kpi" href="<?= e(url($href)) ?>">
    <span class="adm-kpi-label"><?= e($label) ?></span>
    <span class="adm-kpi-value"><?= e($value) ?></span>
    <span class="adm-muted"><?= e($note) ?></span>
  </a>
<?php endforeach; ?>
</div>

<nav class="adm-quick" aria-label="Thao tác nhanh">
<?php foreach ($quick as [$href, $icon, $label]): ?>
  <a href="<?= e(url($href)) ?>"><?= adm_icon($icon) ?><span><?= e($label) ?></span></a>
<?php endforeach; ?>
</nav>

<div class="adm-grid adm-grid-dash">
  <section class="adm-card adm-card-flush">
    <h2 class="adm-card-title adm-row adm-between">Yêu cầu mới nhất <a class="adm-btn adm-btn-sm" href="<?= e(url('/admin/leads')) ?>">Tất cả →</a></h2>
    <ul class="adm-leadlist">
<?php foreach ($latest as $lead): ?>
      <li>
        <div class="adm-leadlist-main">
          <a href="<?= e(url('/admin/leads') . '?q=' . rawurlencode($lead['phone'])) ?>"><strong><?= e($lead['full_name']) ?></strong> <span class="adm-muted"><?= e($lead['phone']) ?></span></a>
          <div class="adm-muted adm-ellipsis"><?= format_date($lead['created_at'], 'd/m H:i') ?> · <?= e($lead['product_code'] ?: $lead['service_interest'] ?: mb_strimwidth((string) $lead['message'], 0, 70, '…') ?: '—') ?></div>
        </div>
        <span class="adm-pill" data-status="<?= e($lead['status']) ?>" data-status-label="<?= (int) $lead['id'] ?>"><?= e(Lead::STATUSES[$lead['status']] ?? $lead['status']) ?></span>
        <div class="adm-leadlist-actions">
          <a class="adm-icon-btn" href="tel:<?= e(phone_digits($lead['phone'])) ?>" aria-label="Gọi <?= e($lead['phone']) ?>" title="Gọi"><?= adm_icon('phone') ?></a>
          <a class="adm-btn adm-btn-sm" href="https://zalo.me/<?= e(phone_digits($lead['phone'])) ?>" target="_blank" rel="noopener">Zalo</a>
<?php if (isset($next[$lead['status']])): ?>
          <button type="button" class="adm-btn adm-btn-sm adm-btn-ok" data-lead-set="<?= $next[$lead['status']][0] ?>" data-lead-id="<?= (int) $lead['id'] ?>">✓ <?= e($next[$lead['status']][1]) ?></button>
<?php endif; ?>
        </div>
      </li>
<?php endforeach; ?>
<?php if ($latest === []): ?>
      <li class="adm-empty">Chưa có yêu cầu nào.</li>
<?php endif; ?>
    </ul>
  </section>

  <div>
    <section class="adm-card">
      <h2 class="adm-card-title">Cần làm</h2>
<?php if ($tasks === []): ?>
      <p class="adm-muted">✓ Mọi thứ đã đầy đủ.</p>
<?php else: ?>
      <ul class="adm-todo">
<?php foreach ($tasks as [$count, $label, $href]): ?>
        <li><a href="<?= e(url($href)) ?>"><b><?= $count ?></b><span><?= e($label) ?></span><em>→</em></a></li>
<?php endforeach; ?>
      </ul>
<?php endif; ?>
    </section>
    <details class="adm-card adm-advanced">
      <summary>Hoạt động gần đây</summary>
<?php foreach ($activity as $log): ?>
      <div class="adm-log">
        <span><?= e($log['full_name'] ?? 'Hệ thống') ?> · <?= e($log['action']) ?> <span class="adm-muted"><?= e(trim($log['target_table'] . ' ' . ($log['target_id'] ? '#' . $log['target_id'] : ''))) ?></span></span>
        <span class="adm-muted"><?= format_date($log['created_at'], 'd/m H:i') ?></span>
      </div>
<?php endforeach; ?>
<?php if ($activity === []): ?>
      <p class="adm-muted">Chưa có hoạt động.</p>
<?php endif; ?>
    </details>
  </div>
</div>

<div class="adm-grid adm-grid-2 adm-mt">
<?php foreach ([['leads', 'column', 'yêu cầu', 'Yêu cầu tư vấn'], ['views', 'line', 'lượt xem', 'Lượt xem video & giải pháp']] as [$key, $type, $unit, $heading]): ?>
  <section class="adm-card">
    <h2 class="adm-card-title"><?= e($heading) ?> <span class="adm-muted">· 30 ngày · <?= array_sum(array_column($series, $key)) ?></span></h2>
    <div class="adm-chart"><?= $chart($series, $key, $type, $unit) ?></div>
    <details class="adm-data">
      <summary>Xem bảng số liệu</summary>
      <table class="adm-table"><thead><tr><th>Ngày</th><th class="adm-num"><?= e($unit) ?></th></tr></thead><tbody>
<?php foreach (array_reverse($series) as $day): ?>
        <tr><td><?= e($day['label']) ?></td><td class="adm-num"><?= (int) $day[$key] ?></td></tr>
<?php endforeach; ?>
      </tbody></table>
    </details>
  </section>
<?php endforeach; ?>
</div>
