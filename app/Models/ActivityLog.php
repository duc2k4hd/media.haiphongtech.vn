<?php

declare(strict_types=1);

namespace App\Models;

use Core\Auth;
use Core\Model;
use Core\Request;

defined('HPT_APP') or exit;

/** Nhật ký thao tác quản trị. */
final class ActivityLog extends Model
{
    protected const TABLE = 'activity_logs';
    protected const ORDER = 'created_at DESC, id DESC';
    protected const FILLABLE = ['user_id', 'action', 'target_table', 'target_id', 'detail', 'ip_address'];

    public static function record(string $action, ?string $table = null, ?int $id = null, string $detail = ''): void
    {
        self::create([
            'user_id'      => Auth::id(),
            'action'       => $action,
            'target_table' => $table,
            'target_id'    => $id,
            'detail'       => mb_substr($detail, 0, 500),
            'ip_address'   => Request::ip(),
        ]);
    }

    /** @return list<array<string, mixed>> */
    public static function latest(int $limit = 8): array
    {
        return self::db()->fetchAll(
            'SELECT a.*, u.full_name FROM activity_logs a LEFT JOIN users u ON u.id = a.user_id
             ORDER BY a.id DESC LIMIT ' . max(1, $limit)
        );
    }
}
