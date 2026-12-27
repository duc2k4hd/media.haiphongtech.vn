<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

use Core\Config;
use Core\Env;
use Core\Request;

function env(string $key, ?string $default = null): ?string
{
    return Env::get($key, $default);
}

function env_bool(string $key, bool $default = false): bool
{
    $value = Env::get($key);
    return $value === null || $value === '' ? $default : in_array(strtolower($value), ['1', 'true', 'yes', 'on'], true);
}

/** Escape chống XSS cho mọi dữ liệu xuất ra view. */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = '/'): string
{
    return Request::basePath() . '/' . ltrim($path, '/');
}

/**
 * URL tuyệt đối theo APP_URL. Không lấy từ Host header vì HTML được cache toàn trang
 * (tránh đầu độc cache); chưa cấu hình APP_URL thì trả đường dẫn từ gốc.
 */
function absolute_url(string $path = '/'): string
{
    $base = (string) Config::get('app.url', '');
    return $base === '' ? url($path) : $base . '/' . ltrim($path, '/');
}

function asset_version(string $path): string
{
    static $versions = [];
    return $versions[$path] ??= (string) (@filemtime(HPT_ROOT . '/' . ltrim($path, '/')) ?: '1');
}

/** URL tài sản tĩnh kèm ?v= để cache trình duyệt 1 năm vẫn cập nhật đúng. */
function asset(string $path): string
{
    return url($path) . '?v=' . asset_version($path);
}

/** URL cho ảnh lưu trong DB (assets/... hoặc uploads/...). */
function media_url(?string $path): string
{
    $path = ltrim((string) $path, '/');
    if ($path === '') {
        return '';
    }
    if (str_starts_with($path, 'assets/') || str_starts_with($path, 'uploads/')) {
        return asset($path);
    }
    return preg_match('#^https://#i', $path) ? $path : '';
}

/**
 * Logo hoặc favicon đang dùng (đổi được trong Cài đặt), kèm kích thước thật để không nhảy bố cục.
 *
 * @param 'logo'|'favicon' $kind
 * @return array{path: string, w: int, h: int, type: string}
 */
function brand_image(string $kind): array
{
    $default = $kind === 'logo' ? 'assets/images/logo.webp' : 'assets/images/favicon.png';
    $path = ltrim(\App\Models\Setting::get($kind . '_path', $default), '/');
    if (preg_match('#^(assets|uploads)/[A-Za-z0-9_\-./]+$#', $path) !== 1 || str_contains($path, '..') || !is_file(HPT_ROOT . '/' . $path)) {
        $path = $default;
    }
    $size = @getimagesize(HPT_ROOT . '/' . $path);
    $svg = str_ends_with(strtolower($path), '.svg');
    return [
        'path' => $path,
        'w'    => $size[0] ?? ($kind === 'logo' ? 240 : 192),
        'h'    => $size[1] ?? ($kind === 'logo' ? 48 : 192),
        'type' => $svg ? 'image/svg+xml' : (string) ($size['mime'] ?? 'image/png'),
    ];
}

/** @return list<string> Mã ngôn ngữ được hỗ trợ. */
function locales(): array
{
    return array_keys((array) Config::get('app.locales', []));
}

/** @return array{html: string, hreflang: string, og: string, label: string, short: string, paths: array<string, string>} */
function locale_info(?string $code = null): array
{
    return (array) Config::get('app.locales.' . ($code ?? locale()));
}

function locale(?string $set = null): string
{
    static $current = null;
    if ($set !== null && in_array($set, locales(), true)) {
        $current = $set;
    }
    return $current ??= (string) Config::get('app.default_locale', 'vi');
}

/** Thứ tự dự phòng khi thiếu bản dịch: ngôn ngữ hiện tại → Anh → Việt. @return list<string> */
function locale_chain(?string $locale = null): array
{
    $locale ??= locale();
    return match ($locale) {
        'vi'    => ['vi'],
        'en'    => ['en', 'vi'],
        default => [$locale, 'en', 'vi'],
    };
}

/**
 * Đường dẫn chuẩn của một trang theo ngôn ngữ (chưa gồm thư mục cài đặt).
 * Trang: home, intro, videos, video, solutions, solution, brands, brand.
 */
function page_path(string $page, ?string $slug = null, ?string $locale = null): string
{
    $locale ??= locale();
    $paths = locale_info($locale)['paths'];
    return match ($page) {
        'home'     => "/{$locale}",
        'video'    => "/{$locale}/{$paths['video']}/{$slug}",
        'solution' => "/{$locale}/{$paths['solutions']}/{$slug}",
        'brand'    => "/{$locale}/{$paths['brands']}/{$slug}",
        'post'     => "/{$locale}/{$paths['post']}/{$slug}",
        default    => "/{$locale}/{$paths[$page]}",
    };
}

function page_url(string $page, ?string $slug = null, ?string $locale = null): string
{
    return url(page_path($page, $slug, $locale));
}

/** Slug của video/giải pháp: mọi ngôn ngữ dùng slug tiếng Anh, chưa có thì dùng slug gốc. */
function item_slug(array $row, ?string $locale = null): string
{
    return !empty($row['slug_en']) ? (string) $row['slug_en'] : (string) ($row['slug'] ?? '');
}

/** Tên thương hiệu: có dấu cho tiếng Việt, chữ Latin không dấu cho ngôn ngữ khác. */
function brand_name(): string
{
    return locale() === 'vi' ? 'Hải Phòng Tech' : 'Hai Phong Tech';
}

/** Tên thương hiệu của website theo ngôn ngữ, lấy từ Cài đặt trong admin. */
function site_name(): string
{
    $fallback = locale() === 'vi' ? \App\Models\Setting::get('site_name', 'Hải Phòng Tech Media') : brand_name() . ' Media';
    return \App\Models\Setting::get('site_name_' . locale(), $fallback);
}

/** URL tương đương ở mọi ngôn ngữ (dùng cho hreflang và nút chuyển ngôn ngữ). @return array<string, string> */
function alternates(string $page, ?array $row = null): array
{
    $result = [];
    foreach (locales() as $code) {
        $result[$code] = page_path($page, $row === null ? null : item_slug($row, $code), $code);
    }
    return $result;
}
/** Chuỗi giao diện theo ngôn ngữ (app/Lang/{vi,en}.php). */
function lang(string $key, array $replace = []): string
{
    static $lines = [];
    $locale = locale();
    $lines[$locale] ??= require HPT_ROOT . "/app/Lang/{$locale}.php";
    $text = (string) ($lines[$locale][$key] ?? $key);
    foreach ($replace as $name => $value) {
        $text = str_replace(':' . $name, (string) $value, $text);
    }
    return $text;
}

/** Lấy cột đa ngôn ngữ {field}_{locale}, thiếu thì dùng bản dự phòng. */
function tr(array $row, string $field): string
{
    foreach (locale_chain() as $code) {
        $value = (string) ($row[$field . '_' . $code] ?? '');
        if ($value !== '') {
            return $value;
        }
    }
    return '';
}

/** Như tr() cho cột mà bản tiếng Việt không có hậu tố (author_name, company_name). */
function tr_base(array $row, string $field): string
{
    foreach (locale_chain() as $code) {
        $value = (string) ($row[$code === 'vi' ? $field : $field . '_' . $code] ?? '');
        if ($value !== '') {
            return $value;
        }
    }
    return '';
}

/** Giá trị {key}_{locale} trong một mảng JSON (specs, dòng sản phẩm). */
function tr_value(array $values, string $key): mixed
{
    foreach (locale_chain() as $code) {
        if (!empty($values[$key . '_' . $code])) {
            return $values[$key . '_' . $code];
        }
    }
    return [];
}
/** @return array<mixed> */
function json_array(mixed $value): array
{
    if (is_array($value)) {
        return $value;
    }
    $decoded = json_decode((string) $value, true);
    return is_array($decoded) ? $decoded : [];
}

/**
 * Định dạng chữ an toàn cho nội dung quản trị:
 *   {blue:...} {orange:...} {cyan:...} {coral:...} {grad:...}  nhãn màu
 *   {em:...} nghiêng nhấn mạnh, {accent:...} chữ cam, **đậm**, xuống dòng.
 */
function rich(?string $text, string $page = 'home'): string
{
    $html = e($text);
    $prefix = $page === 'intro' ? 'haiphongtech_media_intro_' : 'haiphongtech_media_home_';
    $classes = [
        'blue'   => $prefix . 'pill_blue',
        'orange' => $prefix . 'pill_orange',
        'cyan'   => $prefix . 'pill_cyan',
        'coral'  => $prefix . 'pill_coral',
        'grad'   => $prefix . 'grad_text',
        'em'     => $prefix . 'method_em',
        'accent' => $prefix . 'accent_text',
    ];
    $html = preg_replace_callback(
        '/\{(blue|orange|cyan|coral|grad|em|accent):([^{}]*)\}/u',
        static fn (array $m): string => '<span class="' . $classes[$m[1]] . '">' . $m[2] . '</span>',
        $html
    ) ?? $html;
    $html = preg_replace('/\*\*(.+?)\*\*/su', '<strong>$1</strong>', $html) ?? $html;
    return str_replace(["\r\n", "\n"], '<br />', $html);
}

/** Bỏ ký hiệu định dạng để dùng trong thuộc tính / thẻ title. */
function plain(?string $text): string
{
    $text = preg_replace('/\{(?:blue|orange|cyan|coral|grad|em|accent):([^{}]*)\}/u', '$1', (string) $text) ?? '';
    return trim((string) preg_replace('/\s+/u', ' ', str_replace('**', '', $text)));
}

/**
 * Thẻ <img> nền cho khung ảnh: luôn có width/height, object-fit cover.
 *
 * @param array{path?: string, w?: int, h?: int}|null $image
 */
function photo(?array $image, string $alt = '', bool $eager = false): string
{
    $source = media_url($image['path'] ?? '');
    if ($source === '') {
        return '';
    }
    return sprintf(
        '<img class="haiphongtech_media_layout_photo_img" src="%s" width="%d" height="%d" alt="%s" %s />',
        e($source),
        max(1, (int) ($image['w'] ?? 1)),
        max(1, (int) ($image['h'] ?? 1)),
        e($alt),
        $eager ? 'fetchpriority="high" decoding="sync"' : 'loading="lazy" decoding="async"'
    );
}

function format_date(?string $value, string $format = 'd/m/Y'): string
{
    $time = $value === null ? false : strtotime($value);
    return $time === false ? '' : date($format, $time);
}

function format_bytes(int $bytes): string
{
    return match (true) {
        $bytes >= 1_048_576 => number_format($bytes / 1_048_576, 1, ',', '.') . ' MB',
        $bytes >= 1024      => number_format($bytes / 1024, 1, ',', '.') . ' KB',
        default             => $bytes . ' B',
    };
}

/** Số điện thoại chỉ còn chữ số, dùng cho tel: và zalo.me. */
function phone_digits(string $phone): string
{
    return preg_replace('/[^\d+]/', '', $phone) ?? '';
}

/** Slug tiếng Việt không dấu. */
function slugify(string $text): string
{
    $text = mb_strtolower(trim($text), 'UTF-8');
    if (class_exists(\Normalizer::class)) {
        $text = \Normalizer::normalize($text, \Normalizer::FORM_C) ?: $text;
    }
    $map = [
        'a' => 'àáạảãâầấậẩẫăằắặẳẵ',
        'e' => 'èéẹẻẽêềếệểễ',
        'i' => 'ìíịỉĩ',
        'o' => 'òóọỏõôồốộổỗơờớợởỡ',
        'u' => 'ùúụủũưừứựửữ',
        'y' => 'ỳýỵỷỹ',
        'd' => 'đ',
    ];
    foreach ($map as $ascii => $characters) {
        $text = str_replace(mb_str_split($characters), $ascii, $text);
    }
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    return substr(trim($text, '-'), 0, 160);
}

/** Lọc HTML nội dung bài viết theo danh sách thẻ cho phép. */
function clean_html(string $html): string
{
    if (trim($html) === '') {
        return '';
    }
    $allowed = ['p', 'br', 'h2', 'h3', 'h4', 'ul', 'ol', 'li', 'strong', 'b', 'em', 'i', 'a', 'blockquote', 'table', 'thead', 'tbody', 'tr', 'th', 'td'];
    $dropWithContent = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'template', 'noscript', 'svg', 'math'];

    $document = \Dom\HTMLDocument::createFromString(
        '<!DOCTYPE html><html><body>' . $html . '</body></html>',
        LIBXML_NOERROR,
        'UTF-8'
    );

    $walk = static function (\Dom\Node $node) use (&$walk, $allowed, $dropWithContent): void {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child instanceof \Dom\Comment) {
                $node->removeChild($child);
                continue;
            }
            if (!$child instanceof \Dom\Element) {
                continue;
            }
            $tag = strtolower($child->localName);
            if (in_array($tag, $dropWithContent, true)) {
                $node->removeChild($child);
                continue;
            }
            $walk($child);
            if (!in_array($tag, $allowed, true)) {
                while ($child->firstChild !== null) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }
            foreach (iterator_to_array($child->attributes) as $attribute) {
                $keepLink = $tag === 'a' && $attribute->name === 'href'
                    && preg_match('#^(https?://|mailto:|tel:|/|\#)#i', trim($attribute->value));
                if (!$keepLink) {
                    $child->removeAttribute($attribute->name);
                }
            }
            if ($tag === 'a') {
                $child->setAttribute('rel', 'noopener noreferrer');
            }
        }
    };

    $body = $document->body;
    if ($body === null) {
        return '';
    }
    $walk($body);
    return trim($body->innerHTML);
}

/**
 * Chuyển URL video sang thông tin phát theo Video Facade.
 *
 * @return array{type: 'iframe'|'mp4', src: string}|null
 */
function video_source(?string $provider, ?string $videoUrl): ?array
{
    $videoUrl = trim((string) $videoUrl);
    if ($videoUrl === '') {
        return null;
    }
    if ($provider === 'youtube') {
        if (preg_match('#(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:[^\#]*&)?v=|shorts/|embed/|live/))([A-Za-z0-9_-]{11})#', $videoUrl, $m)) {
            return ['type' => 'iframe', 'src' => "https://www.youtube-nocookie.com/embed/{$m[1]}?autoplay=1&rel=0&playsinline=1"];
        }
        return null;
    }
    if ($provider === 'tiktok') {
        if (preg_match('#tiktok\.com/(?:@[^/]+/video/|embed/v2/|player/v1/)(\d{6,25})#', $videoUrl, $m)) {
            return ['type' => 'iframe', 'src' => "https://www.tiktok.com/player/v1/{$m[1]}?autoplay=1"];
        }
        return null;
    }
    if ($provider === 'mp4' && preg_match('#^(https://[^\s"\']+|/?uploads/[A-Za-z0-9_\-./]+)\.mp4(\?[^\s"\']*)?$#i', $videoUrl) && !str_contains($videoUrl, '..')) {
        return ['type' => 'mp4', 'src' => str_starts_with($videoUrl, 'https://') ? $videoUrl : url($videoUrl)];
    }
    return null;
}

/** Nhúng vùng @critical của các file CSS vào <head> (đã nén nhẹ). */
function critical_css(string ...$files): string
{
    $css = '';
    foreach ($files as $file) {
        $source = (string) @file_get_contents(HPT_ROOT . '/' . $file);
        if (preg_match_all('#/\*@critical\*/(.*?)/\*@endcritical\*/#s', $source, $matches)) {
            $css .= implode('', $matches[1]);
        }
    }
    $css = preg_replace(['#/\*.*?\*/#s', '/\s+/', '/\s*([{};,])\s*/'], ['', ' ', '$1'], $css) ?? '';
    return trim($css);
}

/** @return list<string> File CSS của một trang: layout + đúng một file riêng. */
function page_stylesheets(string $page): array
{
    $own = match ($page) {
        'home', 'intro', 'life' => $page,
        'blogs', 'blog_detail'  => 'blog',
        default         => 'pages',
    };
    return ['assets/css/layout.css', "assets/css/{$own}.css"];
}

/**
 * Thẻ <link> CSS đặt ngay sau khối hero trong <body>: header + hero hiển thị
 * tức thì nhờ critical CSS, phần dưới chờ CSS nên không bị giật bố cục.
 */
function stylesheet_tags(string $page): string
{
    $html = '';
    foreach (page_stylesheets($page) as $file) {
        $html .= '<link rel="stylesheet" href="' . e(asset($file)) . '" data-hpt-styles />' . "\n";
    }
    return $html;
}

/** Đoán nhà cung cấp video từ URL. */
function video_provider(?string $videoUrl): string
{
    $videoUrl = strtolower((string) $videoUrl);
    return match (true) {
        str_contains($videoUrl, 'tiktok.com') => 'tiktok',
        (bool) preg_match('/\.mp4(\?|$)/', $videoUrl) => 'mp4',
        default => 'youtube',
    };
}

/**
 * Thuộc tính cho phần tử bấm xem video: phát bằng Facade nếu có URL,
 * chưa có URL thì mở form xin video (lead kênh video_cta).
 *
 * @param array{id?: int, title: string, quote_title: string, text: string, note?: string, code?: string, vertical?: bool} $options
 */
function video_attributes(?string $provider, ?string $videoUrl, array $options): string
{
    $source = video_source($provider ?: video_provider($videoUrl), $videoUrl);
    $attributes = $source !== null
        ? [
            'data-video-src'      => $source['src'],
            'data-video-type'     => $source['type'],
            'data-video-id'       => (string) ($options['id'] ?? ''),
            'data-video-vertical' => ($options['vertical'] ?? false) ? '1' : '0',
            'data-title'          => $options['title'],
            'data-note'           => $options['note'] ?? '',
            'data-code'           => $options['code'] ?? '',
        ]
        : [
            'data-hpt-quote' => '',
            'data-channel'   => 'video_cta',
            'data-title'     => $options['quote_title'],
            'data-text'      => $options['text'],
            'data-note'      => $options['note'] ?? '',
            'data-code'      => $options['code'] ?? '',
        ];
    $html = 'role="button" tabindex="0" aria-label="' . e($options['title']) . '"';
    foreach ($attributes as $name => $value) {
        $html .= ' ' . $name . '="' . e($value) . '"';
    }
    return $html;
}
