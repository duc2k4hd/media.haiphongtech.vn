<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

defined('HPT_APP') or exit;

/** Nội dung động từng section của Trang chủ và Giới thiệu. */
final class PageSection extends Model
{
    protected const TABLE = 'page_sections';
    protected const ORDER = 'page_key, sort_order, id';
    protected const FILLABLE = [
        'title_vi', 'title_en', 'title_zh', 'title_ko', 'subtitle_vi', 'subtitle_en', 'subtitle_zh', 'subtitle_ko',
        'payload_vi', 'payload_en', 'payload_zh', 'payload_ko', 'images_json', 'sort_order', 'is_active',
    ];

    /** @return list<array<string, mixed>> */
    public static function forPage(string $page, bool $activeOnly = true): array
    {
        $sql = 'SELECT * FROM page_sections WHERE page_key = :page'
            . ($activeOnly ? ' AND is_active = 1' : '')
            . ' ORDER BY sort_order, id';
        return self::db()->fetchAll($sql, ['page' => $page]);
    }

    /**
     * Chuẩn hóa một dòng theo ngôn ngữ hiện tại.
     *
     * @param array<string, mixed> $row
     * @return array{key: string, title: string, subtitle: string, data: array<mixed>, images: array<mixed>}
     */
    public static function localize(array $row): array
    {
        // Nền tiếng Việt, phủ dần bản dự phòng rồi bản của ngôn ngữ đang xem.
        $data = [];
        foreach (array_reverse(locale_chain()) as $code) {
            foreach (json_array($row['payload_' . $code] ?? '') as $key => $value) {
                if ($value !== '' && $value !== [] && $value !== null) {
                    $data[$key] = $value;
                }
            }
        }
        return [
            'key'      => (string) $row['section_key'],
            'title'    => tr($row, 'title'),
            'subtitle' => tr($row, 'subtitle'),
            'data'     => $data,
            'images'   => json_array($row['images_json']),
        ];
    }
}
