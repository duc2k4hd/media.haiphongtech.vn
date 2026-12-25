<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

defined('HPT_APP') or exit;

final class Solution extends Model
{
    protected const TABLE = 'solutions';
    protected const ORDER = 'sort_order, id';
    protected const FILLABLE = [
        'title_vi', 'title_en', 'title_zh', 'title_ko', 'slug', 'slug_en', 'category_tag', 'excerpt_vi', 'excerpt_en', 'excerpt_zh', 'excerpt_ko',
        'content_vi', 'content_en', 'content_zh', 'content_ko',
        'cover_path', 'cover_w', 'cover_h', 'specs_json', 'is_featured', 'sort_order', 'status',
    ];
    public const CATEGORIES = ['device' => 'Vật tư & Thiết bị', 'system' => 'Tủ điện & Tích hợp', 'machine' => 'Lập trình & Chế tạo máy'];

    /** Danh sách (không nạp nội dung dài). @return list<array<string, mixed>> */
    public static function published(): array
    {
        return self::db()->fetchAll(
            "SELECT id, title_vi, title_en, title_zh, title_ko, slug, slug_en, category_tag, excerpt_vi, excerpt_en, excerpt_zh, excerpt_ko, cover_path, cover_w, cover_h, specs_json, updated_at
             FROM solutions WHERE status = 'published' ORDER BY sort_order, id"
        );
    }

    /** Slug tiếng Anh không trùng, dùng cho URL /en, /zh, /ko. */
    public static function uniqueEnSlug(string $source, ?int $ignoreId = null): ?string
    {
        $base = slugify($source);
        if ($base === '') {
            return null;
        }
        $slug = $base;
        for ($index = 2; ; $index++) {
            $row = self::db()->fetch('SELECT id FROM solutions WHERE slug_en = :a OR slug = :b LIMIT 1', ['a' => $slug, 'b' => $slug]);
            if ($row === null || (int) $row['id'] === $ignoreId) {
                return $slug;
            }
            $slug = $base . '-' . $index;
        }
    }

    /** @return array<string, mixed>|null */
    public static function publishedBySlug(string $slug): ?array
    {
        return self::db()->fetch(
            "SELECT * FROM solutions WHERE (slug = :slug OR slug_en = :slug_en) AND status = 'published' LIMIT 1",
            ['slug' => $slug, 'slug_en' => $slug]
        );
    }
}
