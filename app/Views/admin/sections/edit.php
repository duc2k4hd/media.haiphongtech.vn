<?php

declare(strict_types=1);

use Core\Csrf;

defined('HPT_APP') or exit;

/** Trình soạn section 4 ngôn ngữ, dựng form theo đúng cấu trúc payload. */
$labels = [
    'kicker' => 'Dòng nhãn đầu', 'button' => 'Nút bấm', 'button_primary' => 'Nút chính', 'button_secondary' => 'Nút phụ',
    'trust' => 'Cam kết dưới nút', 'float_top' => 'Thẻ nổi trên', 'float_bottom' => 'Thẻ nổi dưới', 'card_caption' => 'Chú thích thẻ',
    'card_action' => 'Chữ hành động', 'video_url' => 'URL video (YouTube/TikTok/MP4, để trống: mở form xin video)',
    'video_modal_title' => 'Tiêu đề hộp xin video', 'video_modal_text' => 'Mô tả hộp xin video', 'video_caption' => 'Chú thích video',
    'chips' => 'Nhãn nhỏ', 'tab_all' => 'Tab: Tất cả', 'tab_device' => 'Tab: Vật tư', 'tab_system' => 'Tab: Tủ điện', 'tab_machine' => 'Tab: Lập trình',
    'stats' => 'Số liệu', 'value' => 'Giá trị', 'suffix' => 'Hậu tố', 'label' => 'Nhãn', 'ribbon' => 'Chú thích dải ảnh',
    'badge' => 'Nhãn trên ảnh', 'badges' => 'Nhãn màu', 'pill' => 'Nhãn màu', 'pills' => 'Các nhãn màu', 'subpill' => 'Nhãn phụ', 'checks' => 'Danh sách điểm ✓',
    'items' => 'Danh sách mục', 'question' => 'Câu hỏi', 'answer' => 'Trả lời', 'title_small' => 'Chữ nhỏ', 'title_large' => 'Chữ lớn',
    'card_tag' => 'Nhãn trên ảnh', 'card_left' => 'Dòng trái', 'card_right' => 'Dòng phải', 'side_left' => 'Chú thích ảnh trái', 'side_right' => 'Chú thích ảnh phải',
    'year_from' => 'Năm bắt đầu', 'year_to' => 'Năm kết thúc', 'quote' => 'Trích dẫn', 'eras' => '3 giai đoạn', 'year' => 'Năm', 'text' => 'Nội dung',
    'note' => 'Ghi chú', 'years' => 'Năm trên ảnh', 'title' => 'Tiêu đề', 'statements' => '4 tuyên ngôn', 'blocks' => '4 khối', 'tag' => 'Nhãn',
    'name' => 'Tên', 'role' => 'Mô tả', 'screen_brands' => 'Dòng hãng', 'screen_status' => 'Trạng thái', 'cards' => 'Các thẻ', 'big' => 'Số lớn',
    'period' => 'Giai đoạn', 'word' => 'Chữ lớn', 'kpis' => 'Chỉ số', 'matrix_title' => 'Tiêu đề bảng', 'matrix_domains' => 'Tên miền',
    'rows' => 'Hàng ma trận', 'group' => 'Nhóm', 'col_left' => 'Cột trái', 'col_right' => 'Cột phải', 'upgrade_pills' => 'Nhãn nâng cấp',
    'upgrade_title' => 'Tiêu đề nâng cấp', 'upgrade_text' => 'Mô tả nâng cấp', 'more_heading' => 'Tiêu đề phụ',
    'button_explore' => 'Nút khám phá', 'button_contact' => 'Nút liên hệ',
    'button_all' => 'Nút xem tất cả', 'link_label' => 'Chữ của liên kết', 'button_quote' => 'Nút báo giá',
];
// Các danh sách gắn với bố cục/ảnh cố định: chỉ sửa, không thêm bớt.
$fixed = ['statements', 'blocks', 'cards', 'eras', 'ribbon', 'years', 'rows', 'stats', 'kpis'];
if ($section['section_key'] === 'timeline') {
    $fixed[] = 'items';
}
$longKeys = ['text', 'quote', 'answer', 'upgrade_text', 'video_modal_text', 'role', 'trust_text'];
$token = 0;

// MySQL tự sắp lại khóa JSON, nên trả form về thứ tự đọc tự nhiên.
$order = array_flip([
    'kicker', 'title_small', 'title_large', 'year', 'word', 'period', 'year_from', 'year_to', 'pill', 'subpill', 'note', 'badge', 'group', 'tag',
    'name', 'role', 'big', 'question', 'answer', 'title', 'value', 'suffix', 'label', 'text', 'quote', 'items', 'col_left', 'col_right',
    'button', 'button_primary', 'button_secondary', 'button_explore', 'button_contact', 'trust', 'checks', 'chips', 'pills', 'badges',
    'tab_all', 'tab_device', 'tab_system', 'tab_machine', 'stats', 'ribbon', 'cards', 'blocks', 'eras', 'kpis', 'statements', 'years',
    'float_top', 'float_bottom', 'card_tag', 'card_left', 'card_right', 'card_caption', 'card_action', 'side_left', 'side_right',
    'screen_brands', 'screen_status', 'matrix_title', 'matrix_domains', 'rows', 'upgrade_pills', 'upgrade_title', 'upgrade_text',
    'more_heading', 'video_caption', 'video_url', 'video_modal_title', 'video_modal_text',
]);
$sortKeys = static function (array $value) use ($order): array {
    uksort($value, static fn (string|int $a, string|int $b): int => ($order[$a] ?? 999) <=> ($order[$b] ?? 999));
    return $value;
};

$render = static function (mixed $template, mixed $value, string $name, string $key) use (&$render, &$token, $labels, $fixed, $longKeys, $sortKeys): string {
    $label = $labels[$key] ?? $key;
    if (!is_array($template)) {
        $value = is_scalar($value) ? (string) $value : '';
        return in_array($key, $longKeys, true) || mb_strlen($value) > 70 || str_contains($value, "\n")
            ? adm_textarea($name, $label, $value)
            : adm_input($name, $label, $value);
    }
    if (!array_is_list($template)) {
        $html = '';
        foreach ($sortKeys($template) as $childKey => $child) {
            $html .= $render($child, is_array($value) ? ($value[$childKey] ?? '') : '', "{$name}[{$childKey}]", (string) $childKey);
        }
        return $html;
    }

    $itemTemplate = $template[0] ?? '';
    $values = is_array($value) && $value !== [] ? array_values($value) : $template;
    $canEdit = !in_array($key, $fixed, true);
    $placeholder = '__i' . (++$token) . '__';
    $item = static function (mixed $itemValue, int|string $index) use (&$render, $itemTemplate, $name, $key, $label, $canEdit): string {
        $inner = is_array($itemTemplate)
            ? $render($itemTemplate, $itemValue, "{$name}[{$index}]", $key)
            : '<div class="adm-field"><textarea class="adm-control" rows="' . (mb_strlen((string) (is_scalar($itemValue) ? $itemValue : '')) > 80 ? 3 : 1) . '" name="' . e("{$name}[{$index}]") . '" aria-label="' . e($label) . '">' . "\n" . e(is_scalar($itemValue) ? $itemValue : '') . '</textarea></div>';
        return '<div class="adm-item" data-repeat-item>' . $inner
            . ($canEdit ? '<div class="adm-row adm-row-end"><button type="button" class="adm-btn adm-btn-sm adm-btn-ghost" data-repeat-remove>Xóa mục này</button></div>' : '')
            . '</div>';
    };

    $html = '<fieldset class="adm-group" data-repeat data-token="' . $placeholder . '" data-next="' . count($values) . '"><legend>' . e($label) . '</legend><div data-repeat-items>';
    foreach ($values as $index => $itemValue) {
        $html .= $item($itemValue, $index);
    }
    $html .= '</div>';
    if ($canEdit) {
        $blank = is_array($itemTemplate) ? [] : '';
        $html .= '<template>' . $item($blank, $placeholder) . '</template><div class="adm-field"><button type="button" class="adm-btn adm-btn-sm" data-repeat-add>' . adm_icon('plus') . 'Thêm mục</button></div>';
    }
    return $html . '</fieldset>';
};

$schema = [];
foreach ($payloads as $payload) {
    $schema += $payload;
}
$schema = $sortKeys($schema);
$pageLabel = $section['page_key'] === 'home' ? 'Trang chủ' : 'Trang giới thiệu';
?>
<div class="adm-head">
  <div><h1><?= e($section['admin_label']) ?></h1><p><?= e($pageLabel) ?> · <?= e($section['section_key']) ?></p></div>
</div>

<form method="post" action="<?= e(url('/admin/sections/' . (int) $section['id'])) ?>" data-save>
  <?= Csrf::field() ?>
  <div class="adm-grid adm-grid-main">
    <div class="adm-card">
      <?= adm_lang_tabs($section, ['title']) ?>
<?php foreach (adm_langs() as $lang => [$name, $short]): ?>
      <div data-pane="<?= $lang ?>"<?= $lang === 'vi' ? '' : ' hidden' ?> lang="<?= $lang ?>">
        <?= adm_textarea('title_' . $lang, "Tiêu đề ({$short})", $section['title_' . $lang], ['rows' => 2], null, 'Định dạng: {blue:chữ} {orange:chữ} {cyan:chữ} {grad:chữ} · **đậm** · xuống dòng') ?>
        <?= adm_textarea('subtitle_' . $lang, "Mô tả ({$short})", $section['subtitle_' . $lang], ['rows' => 2]) ?>
<?php foreach ($schema as $key => $template): ?>
        <?= $render($template, $payloads[$lang][$key] ?? '', "payload_{$lang}[{$key}]", (string) $key) ?>
<?php endforeach; ?>
      </div>
<?php endforeach; ?>
    </div>

    <aside>
      <div class="adm-card">
        <?= adm_switch('is_active', 'Hiển thị section', (int) $section['is_active'] === 1) ?>
        <p class="adm-muted">Ô để trống ở EN / 中 / KO sẽ hiển thị bản dự phòng (tiếng Anh, rồi tiếng Việt).</p>
      </div>
<?php if ($images !== []): ?>
      <div class="adm-card">
        <h2 class="adm-card-title">Hình ảnh (dùng chung 4 ngôn ngữ)</h2>
        <div class="adm-image-grid">
<?php foreach ($images as $slot => $image): ?>
          <?= adm_image("images[{$slot}]", (string) $slot, $image['path'] ?? '', false, false) ?>
<?php endforeach; ?>
        </div>
      </div>
<?php endif; ?>
    </aside>
  </div>
  <?= adm_save_bar('Lưu thay đổi', '/admin/sections?page=' . $section['page_key'], page_url($section['page_key'] === 'home' ? 'home' : 'intro', null, 'vi')) ?>
</form>
