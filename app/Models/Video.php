<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

defined('HPT_APP') or exit;

final class Video extends Model
{
    protected const TABLE = 'videos';
    protected const ORDER = 'sort_order, id DESC';
    protected const FILLABLE = [
        'title_vi', 'title_en', 'title_zh', 'title_ko', 'slug', 'slug_en', 'video_type', 'provider', 'video_url', 'poster_path', 'poster_w', 'poster_h',
        'duration_text', 'brand_id', 'tag_vi', 'tag_en', 'tag_zh', 'tag_ko', 'meta_vi', 'meta_en', 'meta_zh', 'meta_ko', 'product_codes',
        'description_vi', 'description_en', 'description_zh', 'description_ko', 'is_featured', 'sort_order', 'status',
    ];

    private const SELECT = 'SELECT v.*, b.name AS brand_name, b.slug AS brand_slug
        FROM videos v LEFT JOIN brands b ON b.id = v.brand_id';

    /**
     * Video đã xuất bản kèm hãng (một câu JOIN duy nhất, không N+1).
     *
     * @param array{type?: string, brand_id?: int, q?: string, exclude?: int} $filter
     * @return list<array<string, mixed>>
     */
    public static function published(array $filter = [], int $limit = 200): array
    {
        $where = ["v.status = 'published'"];
        $params = [];
        if (!empty($filter['type'])) {
            $where[] = 'v.video_type = :type';
            $params['type'] = $filter['type'];
        }
        if (!empty($filter['brand_id'])) {
            $where[] = 'v.brand_id = :brand';
            $params['brand'] = (int) $filter['brand_id'];
        }
        if (!empty($filter['exclude'])) {
            $where[] = 'v.id <> :exclude';
            $params['exclude'] = (int) $filter['exclude'];
        }
        if (isset($filter['q']) && $filter['q'] !== '') {
            $like = '%' . addcslashes($filter['q'], '%_\\') . '%';
            $where[] = '(v.product_codes LIKE :q1 OR v.title_vi LIKE :q2 OR v.title_en LIKE :q3 OR b.name LIKE :q4 OR v.title_zh LIKE :q5 OR v.title_ko LIKE :q6)';
            $params += ['q1' => $like, 'q2' => $like, 'q3' => $like, 'q4' => $like, 'q5' => $like, 'q6' => $like];
        }
        return self::db()->fetchAll(
            self::SELECT . ' WHERE ' . implode(' AND ', $where) . " ORDER BY COALESCE(v.video_url, '') = '', v.sort_order, v.id DESC LIMIT " . max(1, $limit),
            $params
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
            $row = self::db()->fetch('SELECT id FROM videos WHERE slug_en = :a OR slug = :b LIMIT 1', ['a' => $slug, 'b' => $slug]);
            if ($row === null || (int) $row['id'] === $ignoreId) {
                return $slug;
            }
            $slug = $base . '-' . $index;
        }
    }

    /** @return array<string, mixed>|null */
    public static function publishedBySlug(string $slug): ?array
    {
        return self::db()->fetch(self::SELECT . " WHERE (v.slug = :slug OR v.slug_en = :slug_en) AND v.status = 'published' LIMIT 1", ['slug' => $slug, 'slug_en' => $slug]);
    }

    /** @return list<string> */
    public static function codes(?string $codes): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $codes)), static fn (string $c): bool => $c !== ''));
    }
}
