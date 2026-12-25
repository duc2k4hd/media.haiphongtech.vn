<?php

declare(strict_types=1);

namespace Core;

defined('HPT_APP') or exit;

/** Truy cập cấu hình theo dạng "file.key". */
final class Config
{
    /** @var array<string, array<string, mixed>> */
    private static array $items = [];

    public static function get(string $key, mixed $default = null): mixed
    {
        $segments = explode('.', $key);
        $file = array_shift($segments);
        self::$items[$file] ??= is_file(HPT_ROOT . "/config/{$file}.php") ? require HPT_ROOT . "/config/{$file}.php" : [];

        $value = self::$items[$file];
        foreach ($segments as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }
        return $value;
    }
}
