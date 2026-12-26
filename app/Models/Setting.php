<?php

declare(strict_types=1);

namespace App\Models;

use Core\Cache;
use Core\Model;

defined('HPT_APP') or exit;

/** Cấu hình toàn trang (site_settings), nạp một lần mỗi request. */
final class Setting extends Model
{
    protected const TABLE = 'site_settings';
    protected const KEY = 'setting_key';
    protected const ORDER = 'setting_group, setting_key';

    /** @var array<string, string>|null */
    private static ?array $values = null;

    /**
     * Toàn bộ cấu hình trừ các khóa mail_*: chúng chứa mật khẩu và trạng thái gửi,
     * không được ghi vào tệp cache.
     *
     * @return array<string, string>
     */
    public static function values(): array
    {
        return self::$values ??= Cache::remember('settings', static function (): array {
            $rows = self::db()->fetchAll("SELECT setting_key, setting_value FROM site_settings WHERE setting_key NOT LIKE 'mail|_%' ESCAPE '|'");
            return array_column($rows, 'setting_value', 'setting_key');
        });
    }

    /** Cấu hình gửi mail (khóa mail_*), đọc trực tiếp từ CSDL, không qua cache. @return array<string, string> */
    public static function mail(): array
    {
        $rows = self::db()->fetchAll("SELECT setting_key, setting_value FROM site_settings WHERE setting_key LIKE 'mail|_%' ESCAPE '|'");
        return array_column($rows, 'setting_value', 'setting_key');
    }

    public static function get(string $key, string $default = ''): string
    {
        $value = self::values()[$key] ?? '';
        return $value !== '' && $value !== null ? (string) $value : $default;
    }

    /** Giá trị đa ngôn ngữ {key}_{locale}, thiếu thì dùng bản dự phòng. */
    public static function localized(string $key, string $default = ''): string
    {
        foreach (locale_chain() as $code) {
            $value = self::get($key . '_' . $code);
            if ($value !== '') {
                return $value;
            }
        }
        return $default;
    }

    public static function put(string $key, string $value, string $group): void
    {
        self::db()->run(
            'INSERT INTO site_settings (setting_key, setting_value, setting_group) VALUES (:k, :v, :g)
             ON DUPLICATE KEY UPDATE setting_value = :v2, setting_group = :g2',
            ['k' => $key, 'v' => $value, 'g' => $group, 'v2' => $value, 'g2' => $group]
        );
        self::$values = null;
    }
}
