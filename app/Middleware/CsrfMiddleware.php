<?php

declare(strict_types=1);

namespace App\Middleware;

use Core\Csrf;
use Core\HttpException;

defined('HPT_APP') or exit;

/** Bắt buộc CSRF token hợp lệ cho mọi request thay đổi dữ liệu. */
final class CsrfMiddleware
{
    public function handle(): void
    {
        $length = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
        $limit = ini_parse_quantity((string) ini_get('post_max_size'));
        if ($limit > 0 && $length > $limit) {
            throw new HttpException(413, lang('error.413.text'));
        }
        if (!Csrf::verify(Csrf::fromRequest())) {
            throw new HttpException(419);
        }
    }
}
