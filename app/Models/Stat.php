<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

defined('HPT_APP') or exit;

/** Thống kê lượt xem theo ngày (daily_stats). */
final class Stat extends Model
{
    protected const TABLE = 'daily_stats';

    /** @param 'video'|'solution' $type */
    public static function addView(string $type, int $id): bool
    {
        $table = $type === 'video' ? 'videos' : 'solutions';
        $updated = self::db()->run("UPDATE {$table} SET views = views + 1 WHERE id = :id AND status = 'published'", ['id' => $id])->rowCount();
        if ($updated === 0) {
            return false;
        }
        self::db()->run(
            'INSERT INTO daily_stats (stat_date, metric, total) VALUES (CURDATE(), :metric, 1)
             ON DUPLICATE KEY UPDATE total = total + 1',
            ['metric' => $type . '_view']
        );
        return true;
    }
}
