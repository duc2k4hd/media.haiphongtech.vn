<?php

declare(strict_types=1);

namespace Core;

use RuntimeException;

defined('HPT_APP') or exit;

/** Template engine PHP thuần hỗ trợ layout chung và sections. */
final class View
{
    /** @var array<string, string> */
    private static array $sections = [];
    /** @var list<string> */
    private static array $stack = [];
    /** @var array<string, mixed> Dữ liệu dùng chung cho mọi view trong request. */
    private static array $shared = [];

    public static function share(string $key, mixed $value): void
    {
        self::$shared[$key] = $value;
    }

    /** @param array<string, mixed> $data */
    public static function render(string $view, array $data = [], ?string $layout = 'layouts/main'): string
    {
        self::$sections = [];
        $data += self::$shared;
        $content = self::capture($view, $data);
        if ($layout === null) {
            return $content;
        }
        self::$sections['content'] = $content;
        return self::capture($layout, $data);
    }

    /** @param array<string, mixed> $data */
    public static function partial(string $view, array $data = []): void
    {
        echo self::capture($view, $data + self::$shared);
    }

    public static function start(string $name): void
    {
        self::$stack[] = $name;
        ob_start();
    }

    public static function stop(): void
    {
        $name = array_pop(self::$stack) ?? throw new RuntimeException('Không có section đang mở.');
        self::$sections[$name] = (string) ob_get_clean();
    }

    public static function yield(string $name): string
    {
        return self::$sections[$name] ?? '';
    }

    /** @param array<string, mixed> $data */
    private static function capture(string $view, array $data): string
    {
        $file = HPT_ROOT . "/app/Views/{$view}.php";
        if (!is_file($file)) {
            throw new RuntimeException("Không tìm thấy view: {$view}");
        }
        ob_start();
        try {
            (static function (string $__file, array $__data): void {
                extract($__data, EXTR_SKIP);
                require $__file;
            })($file, $data);
        } catch (\Throwable $exception) {
            ob_end_clean();
            throw $exception;
        }
        return (string) ob_get_clean();
    }
}
