<?php

declare(strict_types=1);

namespace App\Services;

use Core\Database;

defined('HPT_APP') or exit;

/** Danh mục thiết bị trên Trang chủ: xếp sản phẩm có ảnh vào nhóm, trộn đều các hãng. */
final class ProductShowcaseService
{
    private const PER_GROUP = 8;

    /** Khóa => [biểu thức trên tên tiếng Việt, tên vi, en, zh, ko]. Thứ tự là thứ tự ưu tiên xếp nhóm. */
    private const GROUPS = [
        'inverter' => ['/biến tần/iu', 'Biến tần', 'Inverters', '变频器', '인버터'],
        'sensor'   => ['/cảm biến/iu', 'Cảm biến', 'Sensors', '传感器', '센서'],
        'plc'      => ['/\bPLC\b/u', 'PLC', 'PLCs', 'PLC', 'PLC'],
        'hmi'      => ['/\bHMI\b|màn hình/iu', 'Màn hình HMI', 'HMI panels', '触摸屏', 'HMI'],
        'servo'    => ['/servo|động cơ/iu', 'Servo & động cơ', 'Servo & motors', '伺服与电机', '서보·모터'],
        'breaker'  => ['/aptomat|cầu dao|\bMCCB\b|\bMCB\b|contactor|khởi động từ/iu', 'Đóng cắt điện', 'Switchgear', '开关电器', '차단기·개폐기'],
        'relay'    => ['/rơ ?le|relay|timer|bộ đặt thời gian/iu', 'Rơ le & Timer', 'Relays & timers', '继电器与定时器', '릴레이·타이머'],
        'power'    => ['/bộ nguồn|nguồn tổ ong/iu', 'Bộ nguồn', 'Power supplies', '开关电源', '전원 공급기'],
    ];

    /** @return list<array{key: string, names: array<string, string>, products: list<array<string, mixed>>}> */
    public function groups(): array
    {
        $rows = Database::instance()->fetchAll(
            "SELECT p.name_vi, p.name_en, p.name_zh, p.name_ko, p.model_code, p.image_path, p.image_w, p.image_h,
                    b.name AS brand_name, b.slug AS brand_slug
             FROM brand_products p JOIN brands b ON b.id = p.brand_id
             WHERE p.status = 'published' AND b.status = 'published' AND p.image_path <> ''
             ORDER BY p.sort_order, b.sort_order, p.id"
        );

        $found = [];
        foreach ($rows as $row) {
            // Cáp và dây nối nhắc tên thiết bị khác nhưng không thuộc nhóm đó.
            if (preg_match('/^(cáp|dây)\b/iu', (string) $row['name_vi']) === 1) {
                continue;
            }
            foreach (self::GROUPS as $key => [$pattern]) {
                if (preg_match($pattern, (string) $row['name_vi']) === 1) {
                    $found[$key][(string) $row['brand_slug']][] = $row;
                    break;
                }
            }
        }

        $groups = [];
        foreach (self::GROUPS as $key => [, $vi, $en, $zh, $ko]) {
            $products = [];
            // Lấy lần lượt mỗi hãng một sản phẩm để một hãng không chiếm cả nhóm.
            for ($round = 0; count($products) < self::PER_GROUP; $round++) {
                $added = false;
                foreach ($found[$key] ?? [] as $list) {
                    if (isset($list[$round]) && count($products) < self::PER_GROUP) {
                        $products[] = $list[$round];
                        $added = true;
                    }
                }
                if (!$added) {
                    break;
                }
            }
            if ($products !== []) {
                $groups[] = ['key' => $key, 'names' => ['name_vi' => $vi, 'name_en' => $en, 'name_zh' => $zh, 'name_ko' => $ko], 'products' => $products];
            }
        }
        return $groups;
    }
}
