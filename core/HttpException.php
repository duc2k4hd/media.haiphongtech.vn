<?php

declare(strict_types=1);

namespace Core;

use RuntimeException;

defined('HPT_APP') or exit;

/** Lỗi HTTP (403, 404, 405, 419...) được App chuyển thành trang lỗi thân thiện. */
final class HttpException extends RuntimeException
{
    public function __construct(public readonly int $status, string $message = '')
    {
        parent::__construct($message, $status);
    }
}
