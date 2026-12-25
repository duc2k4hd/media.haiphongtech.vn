<?php

declare(strict_types=1);

namespace App\Middleware;

use Core\Request;

defined('HPT_APP') or exit;

/**
 * Ngôn ngữ lấy từ đoạn đầu URL (/vi, /en, /zh, /ko) — không dùng cookie,
 * để mỗi phiên bản có địa chỉ riêng cho công cụ tìm kiếm.
 * API AJAX nhận ngôn ngữ qua header X-HPT-Locale; /admin luôn dùng tiếng Việt.
 */
final class LocaleMiddleware
{
    public function handle(): void
    {
        $first = explode('/', trim(Request::path(), '/'))[0];
        if ($first === 'api') {
            $first = (string) ($_SERVER['HTTP_X_HPT_LOCALE'] ?? '');
        }
        locale(in_array($first, locales(), true) ? $first : 'vi');
    }
}
