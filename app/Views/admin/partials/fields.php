<?php

declare(strict_types=1);

use Core\Csrf;

defined('HPT_APP') or exit;

/** Hàm dựng giao diện dùng chung cho /admin (icon, trường form, phân trang, thao tác dòng). */

if (function_exists('adm_icon')) {
    return;
}

function adm_icon(string $name): string
{
    $paths = [
        'home'     => '<path d="M3 11l9-8 9 8M5 10v10h14V10"/>',
        'leads'    => '<path d="M4 5h16v11H9l-5 4z"/><path d="M8 9h8M8 12h5"/>',
        'sections' => '<rect x="3" y="4" width="18" height="6" rx="1.5"/><rect x="3" y="14" width="18" height="6" rx="1.5"/>',
        'videos'   => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M10 9l5 3-5 3z"/>',
        'solutions'=> '<path d="M12 3l9 5-9 5-9-5z"/><path d="M3 13l9 5 9-5"/>',
        'brands'   => '<path d="M3 12V4h8l10 10-8 8z"/><circle cx="7.5" cy="8.5" r="1.3"/>',
        'testimonials' => '<path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1L3.2 9.5l6.1-.9z"/>',
        'media'    => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="1.8"/><path d="M21 16l-5-5-9 9"/>',
        'settings' => '<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M19 5l-2 2M7 17l-2 2"/>',
        'search'   => '<circle cx="11" cy="11" r="6.5"/><path d="M16 16l5 5"/>',
        'sun'      => '<circle cx="12" cy="12" r="4"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M19 5l-2 2M7 17l-2 2"/>',
        'external' => '<path d="M14 4h6v6M20 4l-9 9M18 14v5H5V6h5"/>',
        'refresh'  => '<path d="M20 11a8 8 0 10-2 6M20 4v7h-7"/>',
        'menu'     => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'logout'   => '<path d="M9 4H5v16h4M16 8l4 4-4 4M20 12H9"/>',
        'plus'     => '<path d="M12 5v14M5 12h14"/>',
        'edit'     => '<path d="M4 20h4L19 9l-4-4L4 16z"/>',
        'trash'    => '<path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/>',
        'up'       => '<path d="M6 15l6-6 6 6"/>',
        'down'     => '<path d="M6 9l6 6 6-6"/>',
        'download' => '<path d="M12 4v11M7 11l5 5 5-5M4 20h16"/>',
        'products' => '<path d="M12 3l8 4.5v9L12 21l-8-4.500v-9z"/><path d="M4 7.5l8 4.500 8-4.500M12 12v9"/>',
        'phone'    => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A15 15 0 013 6a2 2 0 012-2"/>',
    ];
    return '<svg class="adm-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($paths[$name] ?? '') . '</svg>';
}

function adm_error(?string $error): string
{
    return $error ? '<span class="adm-field-error">' . e($error) . '</span>' : '';
}

/** @param array<string, string|int|bool> $attributes */
function adm_attributes(array $attributes): string
{
    $html = '';
    foreach ($attributes as $key => $value) {
        if ($value === false) {
            continue;
        }
        $html .= $value === true ? ' ' . $key : ' ' . $key . '="' . e($value) . '"';
    }
    return $html;
}

/** @param array<string, string|int|bool> $attributes */
function adm_input(string $name, string $label, mixed $value, array $attributes = [], ?string $error = null, string $hint = ''): string
{
    $attributes += ['type' => 'text'];
    return '<label class="adm-field"><span class="adm-label">' . e($label) . '</span>'
        . '<input class="adm-control" name="' . e($name) . '" value="' . e($value) . '"' . adm_attributes($attributes) . '>'
        . ($hint !== '' ? '<span class="adm-hint">' . e($hint) . '</span>' : '')
        . adm_error($error) . '</label>';
}

/** @param array<string, string|int|bool> $attributes */
function adm_textarea(string $name, string $label, mixed $value, array $attributes = [], ?string $error = null, string $hint = ''): string
{
    $attributes += ['rows' => 3];
    return '<label class="adm-field"><span class="adm-label">' . e($label) . '</span>'
        . '<textarea class="adm-control" name="' . e($name) . '"' . adm_attributes($attributes) . '>' . "\n" . e($value) . '</textarea>'
        . ($hint !== '' ? '<span class="adm-hint">' . e($hint) . '</span>' : '')
        . adm_error($error) . '</label>';
}

/** @param array<string|int, string> $options */
function adm_select(string $name, string $label, array $options, mixed $value, ?string $error = null): string
{
    $html = '<label class="adm-field"><span class="adm-label">' . e($label) . '</span><select class="adm-control" name="' . e($name) . '">';
    foreach ($options as $key => $text) {
        $html .= '<option value="' . e($key) . '"' . ((string) $key === (string) $value ? ' selected' : '') . '>' . e($text) . '</option>';
    }
    return $html . '</select>' . adm_error($error) . '</label>';
}

function adm_switch(string $name, string $label, bool $checked): string
{
    return '<label class="adm-switch"><input type="checkbox" name="' . e($name) . '" value="1"' . ($checked ? ' checked' : '') . '>'
        . '<span class="adm-switch-track" aria-hidden="true"></span><span>' . e($label) . '</span></label>';
}

/** Ô chọn ảnh: từ thư viện hoặc tải trực tiếp. */
function adm_image(string $name, string $label, ?string $path, bool $direct = true, bool $clearable = true): string
{
    $id = 'img-' . preg_replace('/[^a-z0-9]+/i', '-', $name);
    $preview = $path ? media_url($path) : '';
    $html = '<div class="adm-field adm-image-field"><span class="adm-label">' . e($label) . '</span>'
        . '<div class="adm-image-preview' . ($preview === '' ? ' is-empty' : '') . '" id="' . e($id) . '-preview">'
        . ($preview !== '' ? '<img src="' . e($preview) . '" alt="" width="160" height="100" loading="lazy">' : '<span>Chưa có ảnh</span>')
        . '</div><input type="hidden" name="' . e($name) . '" id="' . e($id) . '" value="' . e($path) . '">'
        . '<div class="adm-row"><button type="button" class="adm-btn adm-btn-sm" data-picker="' . e($id) . '">Chọn từ thư viện</button>';
    if ($clearable) {
        $html .= '<button type="button" class="adm-btn adm-btn-sm adm-btn-ghost" data-picker-clear="' . e($id) . '">Bỏ ảnh</button>';
    }
    $html .= '</div>';
    if ($direct) {
        $html .= '<input class="adm-file" type="file" name="' . e($name) . '_file" accept="image/jpeg,image/png,image/webp">'
            . '<span class="adm-hint">Ảnh tải lên được tự động nén sang WebP, tối đa 1600px.</span>';
    }
    return $html . '</div>';
}

/** @param array{page: int, pages: int, total: int} $result @param array<string, string> $query */
function adm_pagination(array $result, string $path, array $query = []): string
{
    if ($result['pages'] <= 1) {
        return '<div class="adm-pagination"><span>' . $result['total'] . ' mục</span></div>';
    }
    $link = static fn (int $page): string => url($path) . '?' . http_build_query(array_filter($query, static fn ($v) => $v !== '') + ['page' => $page]);
    $html = '<div class="adm-pagination"><span>' . $result['total'] . ' mục · trang ' . $result['page'] . '/' . $result['pages'] . '</span><span class="adm-row">';
    if ($result['page'] > 1) {
        $html .= '<a class="adm-btn adm-btn-sm" data-page="' . ($result['page'] - 1) . '" href="' . e($link($result['page'] - 1)) . '">← Trước</a>';
    }
    if ($result['page'] < $result['pages']) {
        $html .= '<a class="adm-btn adm-btn-sm" data-page="' . ($result['page'] + 1) . '" href="' . e($link($result['page'] + 1)) . '">Sau →</a>';
    }
    return $html . '</span></div>';
}

/** Công tắc hiển thị + nút sửa / xóa cho một dòng tài nguyên. */
function adm_status_toggle(string $action, bool $active): string
{
    return '<form method="post" action="' . e(url($action)) . '" data-ajax data-ajax-toggle>' . Csrf::field()
        . '<button type="submit" class="adm-toggle' . ($active ? ' is-on' : '') . '" role="switch" aria-checked="' . ($active ? 'true' : 'false') . '" aria-label="Hiển thị ngoài website"><span></span></button></form>';
}

function adm_row_actions(string $resource, int $id, string $name, string $warning = 'Thao tác này không thể hoàn tác.'): string
{
    return '<div class="adm-row adm-row-end">'
        . '<a class="adm-icon-btn" href="' . e(url("/admin/{$resource}/{$id}/edit")) . '" aria-label="Sửa ' . e($name) . '" title="Sửa">' . adm_icon('edit') . '</a>'
        . '<form method="post" action="' . e(url("/admin/{$resource}/{$id}/delete")) . '" data-ajax data-ajax-remove="tr" data-confirm="Xóa “' . e($name) . '”? ' . e($warning) . '">' . Csrf::field()
        . '<button type="submit" class="adm-icon-btn adm-danger" aria-label="Xóa ' . e($name) . '" title="Xóa">' . adm_icon('trash') . '</button></form></div>';
}

/** Ngôn ngữ nội dung trong quản trị. @return array<string, array{0: string, 1: string}> mã => [tên, nhãn ngắn] */
function adm_langs(): array
{
    return ['vi' => ['Tiếng Việt', 'VI'], 'en' => ['English', 'EN'], 'zh' => ['中文', '中'], 'ko' => ['한국어', 'KO']];
}

/**
 * Một ngôn ngữ đã đủ nội dung chưa: mọi trường có bản tiếng Việt đều phải có bản tương ứng.
 *
 * @param array<string, mixed> $row
 * @param list<string> $fields tên cột không gồm hậu tố ngôn ngữ
 */
function adm_lang_ok(array $row, array $fields, string $lang): bool
{
    foreach ($fields as $field) {
        $vi = trim((string) ($row[$field . '_vi'] ?? ''));
        $value = trim((string) ($row[$field . '_' . $lang] ?? ''));
        // Bản tiếng Việt chỉ bắt buộc ở trường đầu (tên/tiêu đề); trường phụ để trống thì không cần dịch.
        if ($value === '' && ($vi !== '' || ($lang === 'vi' && $field === $fields[0]))) {
            return false;
        }
    }
    return true;
}

/** Bốn nhãn nhỏ VI/EN/中/KO cho biết bản dịch nào còn thiếu. */
function adm_lang_badges(array $row, array $fields): string
{
    $html = '<span class="adm-langs">';
    foreach (adm_langs() as $lang => [$name, $short]) {
        $ok = adm_lang_ok($row, $fields, $lang);
        $html .= '<span class="adm-lang ' . ($ok ? 'is-ok' : 'is-miss') . '" title="' . e($name . ($ok ? ': đủ nội dung' : ': còn thiếu')) . '">' . e($short) . '</span>';
    }
    return $html . '</span>';
}

/** Tab chọn ngôn ngữ của form; chấm cam = còn thiếu. */
function adm_lang_tabs(?array $row, array $fields): string
{
    $html = '<div class="adm-tabs adm-tabs-lang" role="tablist">';
    foreach (adm_langs() as $lang => [$name]) {
        $miss = $row !== null && !adm_lang_ok($row, $fields, $lang);
        $html .= '<button type="button" class="adm-tab' . ($lang === 'vi' ? ' is-active' : '') . '" data-tab="' . $lang . '" role="tab" aria-selected="' . ($lang === 'vi' ? 'true' : 'false') . '">'
            . e($name) . ($miss ? '<span class="adm-dot" title="Còn thiếu bản dịch"></span>' : '') . '</button>';
    }
    return $html . '</div>';
}

/** Thanh lưu dính đáy form: luôn thấy nút Lưu, không phải cuộn. */
function adm_save_bar(string $label, string $back, ?string $view = null): string
{
    return '<div class="adm-savebar"><a class="adm-btn" href="' . e(url($back)) . '">← Danh sách</a>'
        . ($view !== null ? '<a class="adm-btn" href="' . e($view) . '" target="_blank" rel="noopener">' . adm_icon('external') . '<span class="adm-hide-sm">Xem trên web</span></a>' : '')
        . '<span class="adm-savebar-hint adm-hide-sm">Ctrl + S để lưu</span>'
        . '<button type="submit" class="adm-btn adm-btn-primary">' . e($label) . '</button></div>';
}

/**
 * Thanh công cụ trang danh sách: chip lọc nhanh có số đếm, ô tìm kiếm, nút thêm.
 *
 * @param array<string, array{0: string, 1: string}> $chips
 * @param array<string, int> $counts
 */
function adm_toolbar(string $resource, string $query, string $addLabel, array $chips, array $counts, string $current, array $keep = []): string
{
    $html = '<div class="adm-toolbar"><nav class="adm-chips" aria-label="Lọc nhanh">';
    foreach (['' => ['Tất cả', '']] + $chips as $key => [$label]) {
        $count = $counts[$key === '' ? 'total' : $key] ?? 0;
        $html .= '<a class="adm-chip' . ($current === $key ? ' is-active' : '') . ($count === 0 && $key !== '' ? ' is-zero' : '') . '" href="'
            . e(url("/admin/{$resource}") . (($params = $keep + ($key === '' ? [] : ['f' => $key])) === [] ? '' : '?' . http_build_query($params))) . '">' . e($label) . '<b>' . $count . '</b></a>';
    }
    $html .= '</nav><form class="adm-searchform" method="get" action="' . e(url("/admin/{$resource}")) . '" role="search">';
    foreach ($keep as $name => $value) {
        $html .= '<input type="hidden" name="' . e($name) . '" value="' . e($value) . '">';
    }
    return $html
        . ($current !== '' ? '<input type="hidden" name="f" value="' . e($current) . '">' : '')
        . '<input class="adm-control adm-search" type="search" name="q" value="' . e($query) . '" placeholder="Tìm kiếm…" aria-label="Tìm kiếm"></form>'
        . '<a class="adm-btn adm-btn-primary" href="' . e(url("/admin/{$resource}/create") . ($keep === [] ? '' : '?' . http_build_query($keep))) . '">' . adm_icon('plus') . '<span>' . e($addLabel) . '</span></a></div>';
}

/** Nút chép vào bộ nhớ tạm (số điện thoại, đường dẫn ảnh...). */
function adm_copy(string $value, string $label = 'Chép', string $class = 'adm-btn adm-btn-sm'): string
{
    return '<button type="button" class="' . e($class) . '" data-copy="' . e($value) . '">' . e($label) . '</button>';
}
