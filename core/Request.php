<?php

declare(strict_types=1);

namespace Core;

defined('HPT_APP') or exit;

/** Thông tin request hiện tại. */
final class Request
{
    private static ?string $basePath = null;
    private static ?string $path = null;

    public static function method(): string
    {
        return strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
    }

    /** Tiền tố thư mục khi cài trong thư mục con (vd: /hpt), rỗng nếu ở gốc domain. */
    public static function basePath(): string
    {
        if (self::$basePath === null) {
            $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
            $directory = str_ends_with($script, '/index.php') ? substr($script, 0, -strlen('/index.php')) : '';
            self::$basePath = rtrim($directory, '/');
        }
        return self::$basePath;
    }

    public static function path(): string
    {
        if (self::$path === null) {
            $path = rawurldecode((string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH));
            $base = self::basePath();
            if ($base !== '' && str_starts_with($path, $base)) {
                $path = substr($path, strlen($base));
            }
            if ($path === '/index.php') {
                $path = '/';
            }
            $path = '/' . trim($path, '/');
            self::$path = $path;
        }
        return self::$path;
    }

    public static function query(string $key, string $default = ''): string
    {
        $value = $_GET[$key] ?? $default;
        return is_string($value) ? trim($value) : $default;
    }

    public static function input(string $key, string $default = ''): string
    {
        $value = self::all()[$key] ?? $default;
        return is_scalar($value) ? trim((string) $value) : $default;
    }

    /** @return array<string, mixed> Dữ liệu POST (form hoặc JSON). */
    public static function all(): array
    {
        static $data = null;
        if ($data === null) {
            $data = $_POST;
            if (str_contains((string) ($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json')) {
                $decoded = json_decode((string) file_get_contents('php://input'), true);
                $data = is_array($decoded) ? $decoded : [];
            }
        }
        return $data;
    }

    /** Giá trị POST dạng chuỗi nguyên bản (không trim, dùng cho mật khẩu); mảng bị bỏ qua. */
    public static function raw(string $key): string
    {
        $value = self::all()[$key] ?? '';
        return is_scalar($value) ? (string) $value : '';
    }

    public static function wantsJson(): bool
    {
        return str_contains((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json')
            || strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest';
    }

    public static function isSecure(): bool
    {
        if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
            return true;
        }
        return Config::get('app.trust_proxy') === true
            && strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
    }

    public static function ip(): string
    {
        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
        if (Config::get('app.trust_proxy') === true) {
            $forwarded = (string) ($_SERVER['HTTP_CF_CONNECTING_IP'] ?? explode(',', (string) ($_SERVER['HTTP_X_FORWARDED_FOR'] ?? ''))[0]);
            $forwarded = trim($forwarded);
            if (filter_var($forwarded, FILTER_VALIDATE_IP)) {
                $ip = $forwarded;
            }
        }
        return substr($ip, 0, 45);
    }
}
