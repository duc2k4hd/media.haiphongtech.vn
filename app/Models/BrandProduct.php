<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

defined('HPT_APP') or exit;

/** Sản phẩm tiêu biểu của từng hãng (liên kết về trang bán hàng haiphongtech.vn). */
final class BrandProduct extends Model
{
    protected const TABLE = 'brand_products';
    protected const ORDER = 'brand_id, sort_order, id';
    protected const FILLABLE = [
        'brand_id', 'name_vi', 'name_en', 'name_zh', 'name_ko', 'model_code',
        'summary_vi', 'summary_en', 'summary_zh', 'summary_ko',
        'image_path', 'image_w', 'image_h', 'link_url', 'sort_order', 'status',
    ];

    /** @return list<array<string, mixed>> */
    public static function forBrand(int $brandId, int $limit = 120): array
    {
        return self::db()->fetchAll(
            "SELECT * FROM brand_products WHERE brand_id = :brand AND status = 'published' ORDER BY sort_order, id LIMIT " . max(1, $limit),
            ['brand' => $brandId]
        );
    }

    /** Số video đang hiển thị của từng hãng. @return array<int, int> */
    public static function videoCounts(): array
    {
        $rows = self::db()->fetchAll("SELECT brand_id, COUNT(*) AS n FROM videos WHERE status = 'published' AND brand_id IS NOT NULL GROUP BY brand_id");
        return array_map('intval', array_column($rows, 'n', 'brand_id'));
    }

    /** Số sản phẩm (mọi trạng thái) theo hãng, cho trang quản trị. @return array<int, int> */
    public static function countsByBrand(): array
    {
        $rows = self::db()->fetchAll('SELECT brand_id, COUNT(*) AS n FROM brand_products GROUP BY brand_id');
        return array_map('intval', array_column($rows, 'n', 'brand_id'));
    }
}
