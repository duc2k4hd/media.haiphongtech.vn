<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

defined('HPT_APP') or exit;

/** Mốc hoạt động theo năm trên trang Giới thiệu: chữ 4 ngôn ngữ, nhiều ảnh, nhiều video. */
final class Milestone extends Model
{
    protected const TABLE = 'milestones';
    protected const ORDER = 'year DESC, sort_order, month DESC, id DESC';
    protected const FILLABLE = [
        'year', 'month', 'title_vi', 'title_en', 'title_zh', 'title_ko', 'text_vi', 'text_en', 'text_zh', 'text_ko',
        'images_json', 'video_urls', 'link_url', 'sort_order', 'status',
    ];

    /** @return list<array<string, mixed>> */
    public static function published(): array
    {
        return self::db()->fetchAll("SELECT * FROM milestones WHERE status = 'published' ORDER BY " . self::ORDER);
    }

    /** Các năm đã có mốc, mới nhất trước. @return list<int> */
    public static function years(): array
    {
        return array_map('intval', array_column(self::db()->fetchAll('SELECT DISTINCT year FROM milestones ORDER BY year DESC'), 'year'));
    }
}
