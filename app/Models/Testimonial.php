<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

defined('HPT_APP') or exit;

final class Testimonial extends Model
{
    protected const TABLE = 'testimonials';
    protected const ORDER = 'sort_order, id';
    protected const FILLABLE = [
        'author_name', 'author_name_en', 'author_role_vi', 'author_role_en', 'company_name', 'company_name_en',
        'quote_vi', 'quote_en', 'rating', 'avatar_path', 'sort_order', 'status',
        'author_name_zh', 'author_name_ko', 'author_role_zh', 'author_role_ko', 'company_name_zh', 'company_name_ko', 'quote_zh', 'quote_ko',
    ];

    /** @return list<array<string, mixed>> */
    public static function published(): array
    {
        return self::db()->fetchAll("SELECT * FROM testimonials WHERE status = 'published' ORDER BY sort_order, id LIMIT 12");
    }
}
