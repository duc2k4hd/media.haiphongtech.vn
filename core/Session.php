<?php

declare(strict_types=1);

namespace Core;

defined('HPT_APP') or exit;

/**
 * Session chỉ khởi tạo khi thật sự cần, để trang công khai phục vụ từ cache
 * mà không phải ghi file session.
 */
final class Session
{
    public const PUBLIC_NAME = 'hpt_sid';
    public const ADMIN_NAME = 'hpt_admin';

    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        $isAdmin = self::isAdminContext();
        session_name($isAdmin ? self::ADMIN_NAME : self::PUBLIC_NAME);
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => Request::basePath() . '/',
            'secure'   => Request::isSecure(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        session_start();
    }

    public static function isAdminContext(): bool
    {
        return Request::path() === '/admin' || str_starts_with(Request::path(), '/admin/');
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        self::start();
        return $_SESSION[$key] ?? $default;
    }

    public static function put(string $key, mixed $value): void
    {
        self::start();
        $_SESSION[$key] = $value;
    }

    public static function forget(string $key): void
    {
        self::start();
        unset($_SESSION[$key]);
    }

    /** Ghi thông báo hiển thị một lần ở request kế tiếp. */
    public static function flash(string $message, string $type = 'success'): void
    {
        self::put('_flash', ['message' => $message, 'type' => $type]);
    }

    /** @return array{message: string, type: string}|null */
    public static function pullFlash(): ?array
    {
        $flash = self::get('_flash');
        self::forget('_flash');
        return is_array($flash) ? $flash : null;
    }
}
