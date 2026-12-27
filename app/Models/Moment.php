<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

defined('HPT_APP') or exit;

/** Khoảnh khắc trên trang Nhịp sống HPT: ăn uống, du lịch, tiệc, gắn kết, hậu trường. */
final class Moment extends Model
{
    /** Khóa => tên trong admin. Thứ tự này là thứ tự các chương trên website. */
    public const CATEGORIES = [
        'food'  => 'Ăn uống',
        'trip'  => 'Du lịch',
        'party' => 'Tiệc & sinh nhật',
        'team'  => 'Gắn kết đội ngũ',
        'work'  => 'Hậu trường công việc',
    ];

    protected const TABLE = 'moments';
    protected const ORDER = 'sort_order, year DESC, month DESC, id DESC';
    protected const FILLABLE = [
        'category', 'year', 'month', 'title_vi', 'title_en', 'title_zh', 'title_ko', 'text_vi', 'text_en', 'text_zh', 'text_ko',
        'images_json', 'video_urls', 'link_url', 'sort_order', 'status',
    ];

    /** @return list<array<string, mixed>> */
    public static function published(): array
    {
        return self::db()->fetchAll("SELECT * FROM moments WHERE status = 'published' ORDER BY " . self::ORDER);
    }
}
