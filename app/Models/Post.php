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
        'body_vi', 'body_en', 'body_zh', 'body_ko', 'cover_path', 'cover_w', 'cover_h', 'is_featured', 'status', 'published_at', 'source_url',
    ];

    private const VISIBLE = "status = 'published' AND published_at <= NOW()";

    /** Danh sách cho trang blog, không kèm thân bài. @return list<array<string, mixed>> */
    public static function published(int $limit = 5000): array
    {
        return self::db()->fetchAll(
            'SELECT id, slug, category, title_vi, title_en, title_zh, title_ko, excerpt_vi, excerpt_en, excerpt_zh, excerpt_ko,
                    cover_path, cover_w, cover_h, is_featured, views, published_at, updated_at, source_url,
                    CHAR_LENGTH(body_vi) AS length, COALESCE(body_en, \'\') <> \'\' AS has_en, COALESCE(body_zh, \'\') <> \'\' AS has_zh,
                    COALESCE(body_ko, \'\') <> \'\' AS has_ko
             FROM posts WHERE ' . self::VISIBLE . ' ORDER BY ' . self::ORDER . ' LIMIT ' . max(1, $limit)
        );
    }

    /**
     * Bài có bản viết cho ngôn ngữ này không. Tiếng Việt là bản gốc; ngôn ngữ khác chỉ hiện khi đã dịch,
     * tránh đưa nội dung tiếng Việt vào URL ngôn ngữ khác.
     *
     * @param array<string, mixed> $post
     */
    public static function available(array $post, string $locale): bool
    {
        return $locale === 'vi' || (isset($post["has_{$locale}"]) ? (bool) $post["has_{$locale}"] : trim((string) ($post["body_{$locale}"] ?? '')) !== '');
    }

    /** @param array<string, mixed> $post @return array<string, string> đường dẫn theo các ngôn ngữ có bản viết */
    public static function alternatePaths(array $post): array
    {
        $paths = [];
        foreach (locales() as $code) {
            if (self::available($post, $code)) {
                $paths[$code] = page_path('post', (string) $post['slug'], $code);
            }
        }
        return $paths;
    }

    /**
     * Bản gốc ở website khác, khi Cài đặt yêu cầu khai báo canonical về đó (mặc định bật).
     *
     * @param array<string, mixed> $post
     */
    public static function canonicalSource(array $post): ?string
    {
        $source = (string) ($post['source_url'] ?? '');
        return $source !== '' && Setting::get('seo_blog_canonical', '1') === '1' ? $source : null;
    }

    /** @return array<string, mixed>|null */
    public static function publishedBySlug(string $slug): ?array
    {
        return self::db()->fetch('SELECT * FROM posts WHERE slug = :slug AND ' . self::VISIBLE . ' LIMIT 1', ['slug' => $slug]);
    }
}
