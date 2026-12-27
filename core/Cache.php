<?php

declare(strict_types=1);

namespace Core;

defined('HPT_APP') or exit;

/**
 * Cache dạng file: Full-Page Cache (HTML theo URL + ngôn ngữ) và Fragment Cache.
 * Admin thay đổi dữ liệu thì gọi flush() để xóa ngay.
 */
final class Cache
{
    private static function directory(string $type): string
    {
        $directory = HPT_ROOT . "/storage/cache/{$type}";
        if (!is_dir($directory)) {
            @mkdir($directory, 0775, true);
        }
        return $directory;
    }

    private static function disabledFlag(): string
    {
        return HPT_ROOT . '/storage/cache/.disabled';
    }

    public static function enabled(): bool
    {
        return Config::get('app.cache_enabled') === true && !is_file(self::disabledFlag());
    }

    /** Công tắc bật/tắt Page Cache từ trang cài đặt. */
    public static function setEnabled(bool $enabled): void
    {
        if ($enabled) {
            @unlink(self::disabledFlag());
            return;
        }
        @file_put_contents(self::disabledFlag(), '1');
        self::flush();
    }

    /** Nhãn nhóm trang, dùng để xóa cache có chọn lọc. */
    public static function tagForPath(string $path): string
    {
        $segments = explode('/', trim($path, '/'));
        if (!in_array($segments[0], locales(), true)) {
            return 'misc';
        }
        return match ($segments[1] ?? '') {
            ''                                  => 'home',
            'gioi-thieu', 'about'               => 'intro',
            'thu-vien-video', 'videos', 'video' => 'video',
            'giai-phap', 'solutions'            => 'solution',
            'thuong-hieu', 'brands'             => 'brand',
            'activities'                        => 'life',
            'blogs', 'blog'                     => 'blog',
            default                             => 'misc',
        };
    }
    private static function pageFile(string $path, string $locale): string
    {
        $key = hash('sha256', $locale . '|' . Request::basePath() . '|' . $path);
        return self::directory('pages') . '/' . self::tagForPath($path) . "_{$key}.html";
    }

    public static function getPage(string $path, string $locale): ?string
    {
        if (!self::enabled()) {
            return null;
        }
        $file = self::pageFile($path, $locale);
        $modified = @filemtime($file);
        if ($modified === false || $modified + (int) Config::get('app.cache_ttl', 3600) < time()) {
            return null;
        }
        $html = @file_get_contents($file);
        return $html === false || $html === '' ? null : $html;
    }

    public static function putPage(string $path, string $locale, string $html): void
    {
        if (self::enabled()) {
            self::write(self::pageFile($path, $locale), $html);
        }
    }

    /** Fragment cache: tính một lần, dùng lại cho đến khi hết hạn hoặc bị flush. */
    public static function remember(string $key, callable $callback, ?int $ttl = null): mixed
    {
        if (!self::enabled()) {
            return $callback();
        }
        $file = self::directory('data') . '/' . hash('sha256', $key) . '.json';
        $modified = @filemtime($file);
        if ($modified !== false && $modified + ($ttl ?? (int) Config::get('app.cache_ttl', 3600)) >= time()) {
            $decoded = json_decode((string) @file_get_contents($file), true);
            if (is_array($decoded) && array_key_exists('value', $decoded)) {
                return $decoded['value'];
            }
        }
        $value = $callback();
        $encoded = json_encode(['value' => $value], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($encoded !== false) {
            self::write($file, $encoded);
        }
        return $value;
    }

    /** Ghi nguyên tử để request khác không đọc phải file dở dang. */
    private static function write(string $file, string $contents): void
    {
        $temporary = $file . '.' . bin2hex(random_bytes(6)) . '.tmp';
        if (@file_put_contents($temporary, $contents, LOCK_EX) === false) {
            return;
        }
        if (!@rename($temporary, $file)) {
            @unlink($temporary);
        }
    }

    /**
     * Xóa cache. Không truyền tag: xóa toàn bộ. Có tag: xóa trang thuộc nhóm đó.
     * Fragment cache luôn được xóa để dữ liệu mới xuất hiện ngay.
     */
    public static function flush(string ...$tags): void
    {
        $patterns = $tags === []
            ? [self::directory('pages') . '/*.html']
            : array_map(static fn (string $tag): string => self::directory('pages') . "/{$tag}_*.html", $tags);
        $patterns[] = self::directory('data') . '/*.json';

        foreach ($patterns as $pattern) {
            foreach (glob($pattern) ?: [] as $file) {
                @unlink($file);
            }
        }
    }

    /** @return array{files: int, bytes: int} */
    public static function stats(): array
    {
        $files = array_merge(
            glob(self::directory('pages') . '/*.html') ?: [],
            glob(self::directory('data') . '/*.json') ?: []
        );
        return [
            'files' => count($files),
            'bytes' => array_sum(array_map(static fn (string $f): int => (int) @filesize($f), $files)),
        ];
    }
}
