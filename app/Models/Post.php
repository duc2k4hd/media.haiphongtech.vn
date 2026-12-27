<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

defined('HPT_APP') or exit;

/** Bài viết blog: nội dung 4 ngôn ngữ theo cú pháp đánh dấu đơn giản (PostFormatter). */
final class Post extends Model
{
    public const CATEGORIES = [
        'guide'        => 'Hướng dẫn kỹ thuật',
        'troubleshoot' => 'Xử lý sự cố',
        'product'      => 'Thiết bị',
        'company'      => 'Chuyện công ty',
    ];

    protected const TABLE = 'posts';
    protected const ORDER = 'published_at DESC, id DESC';
    protected const FILLABLE = [
        'slug', 'category', 'title_vi', 'title_en', 'title_zh', 'title_ko', 'excerpt_vi', 'excerpt_en', 'excerpt_zh', 'excerpt_ko',
        'body_vi', 'body_en', 'body_zh', 'body_ko', 'cover_path', 'cover_w', 'cover_h', 'is_featured', 'status', 'published_at',
    ];

    private const VISIBLE = "status = 'published' AND published_at <= NOW()";

    /** Danh sách cho trang blog, không kèm thân bài. @return list<array<string, mixed>> */
    public static function published(int $limit = 200): array
    {
        return self::db()->fetchAll(
            'SELECT id, slug, category, title_vi, title_en, title_zh, title_ko, excerpt_vi, excerpt_en, excerpt_zh, excerpt_ko,
                    cover_path, cover_w, cover_h, is_featured, views, published_at, updated_at,
                    CHAR_LENGTH(body_vi) AS length
             FROM posts WHERE ' . self::VISIBLE . ' ORDER BY ' . self::ORDER . ' LIMIT ' . max(1, $limit)
        );
    }

    /** @return array<string, mixed>|null */
    public static function publishedBySlug(string $slug): ?array
    {
        return self::db()->fetch('SELECT * FROM posts WHERE slug = :slug AND ' . self::VISIBLE . ' LIMIT 1', ['slug' => $slug]);
    }
}
