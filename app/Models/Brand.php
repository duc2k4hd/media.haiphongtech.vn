<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

defined('HPT_APP') or exit;

final class Brand extends Model
{
    protected const TABLE = 'brands';
    protected const ORDER = 'sort_order, name';
    protected const FILLABLE = [
        'name', 'short_name', 'slug', 'logo_path', 'logo_w', 'logo_h', 'catalog_url', 'catalog_count', 'tagline_vi', 'tagline_en',
        'wall_note_vi', 'wall_note_en', 'summary_vi', 'summary_en', 'product_lines_vi', 'product_lines_en',
        'tagline_zh', 'tagline_ko', 'wall_note_zh', 'wall_note_ko', 'summary_zh', 'summary_ko', 'product_lines_zh', 'product_lines_ko',
        'is_featured', 'sort_order', 'status',
    ];

    /** Đối tác tiêu biểu cho dải marquee và tường logo (giữ đúng bố cục thiết kế). @return list<array<string, mixed>> */
    public static function featured(): array
    {
        return self::db()->fetchAll("SELECT * FROM brands WHERE status = 'published' AND is_featured = 1 ORDER BY sort_order, name");
    }

    /** @return list<array<string, mixed>> */
    public static function published(): array
    {
        return self::db()->fetchAll("SELECT * FROM brands WHERE status = 'published' ORDER BY sort_order, name");
    }
}
