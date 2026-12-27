<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

defined('HPT_APP') or exit;

/** Chuyển hướng 301 khi đổi slug, để link cũ và thứ hạng không mất. */
final class Redirect extends Model
{
    protected const TABLE = 'redirects';
    protected const KEY = 'from_path';

    public static function target(string $path): ?string
    {
        $row = self::db()->fetch('SELECT to_path FROM redirects WHERE from_path = :p', ['p' => $path]);
        return $row === null ? null : (string) $row['to_path'];
    }

    public static function record(string $from, string $to): void
    {
        if ($from === $to) {
            return;
        }
        // Gộp chuỗi chuyển hướng và bỏ bản ghi quay vòng.
        self::db()->run('UPDATE redirects SET to_path = :t WHERE to_path = :f', ['t' => $to, 'f' => $from]);
        self::db()->run('DELETE FROM redirects WHERE from_path = :t OR from_path = to_path', ['t' => $to]);
        self::db()->run('INSERT INTO redirects (from_path, to_path) VALUES (:f, :t) ON DUPLICATE KEY UPDATE to_path = :t2', ['f' => $from, 't' => $to, 't2' => $to]);
    }
}
