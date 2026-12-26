<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Setting;
use Core\Config;
use Core\Secret;

defined('HPT_APP') or exit;

/**
 * Cấu hình gửi mail báo giá. Thứ tự ưu tiên: trang Cài đặt trong admin (các khóa mail_*),
 * rồi tới .env (khi có SMTP_HOST), cuối cùng là giá trị mặc định bên dưới.
 */
final class MailSettings
{
    /** Nhóm lưu trong site_settings (cột ENUM); các khóa được nhận diện bằng tiền tố mail_. */
    public const GROUP = 'general';

    public const ENCRYPTIONS = [
        'ssl'  => 'SSL/TLS (thường cổng 465)',
        'tls'  => 'STARTTLS (thường cổng 587)',
        'none' => 'Không mã hóa (không khuyến nghị)',
    ];

    private const DEFAULTS = [
        'host'       => 'mail.haiphongtech.vn',
        'port'       => '465',
        'encryption' => 'ssl',
        'username'   => 'no-reply@haiphongtech.vn',
        'from'       => 'no-reply@haiphongtech.vn',
        'from_name'  => 'Hải Phòng Tech Media',
        'to'         => 'haiphongtech.invoice@gmail.com',
    ];

    /**
     * @return array{enabled: bool, host: string, port: int, encryption: string, username: string,
     *               password: string, from: string, from_name: string, to: list<string>}
     */
    public static function current(): array
    {
        $saved = Setting::mail();
        $env = (array) Config::get('app.smtp');
        if (($env['host'] ?? '') === '') {
            $env = [];
        }
        $value = static function (string $name) use ($saved, $env): string {
            if (array_key_exists("mail_{$name}", $saved)) {
                return (string) $saved["mail_{$name}"];
            }
            $fromEnv = (string) ($env[$name] ?? '');
            return $fromEnv !== '' ? $fromEnv : self::DEFAULTS[$name];
        };

        $password = (string) ($saved['mail_password'] ?? '');
        $password = $password !== '' ? Secret::decrypt($password) : (string) ($env['password'] ?? '');

        return [
            'enabled'    => ($saved['mail_enabled'] ?? '1') === '1',
            'host'       => $value('host'),
            'port'       => (int) $value('port'),
            'encryption' => $value('encryption'),
            'username'   => $value('username'),
            'password'   => $password,
            'from'       => $value('from'),
            'from_name'  => $value('from_name'),
            'to'         => self::addresses($value('to')),
        ];
    }

    /**
     * Lý do chưa thể gửi mail, hoặc null nếu cấu hình đã đủ.
     *
     * @param array<string, mixed> $config kết quả của current()
     */
    public static function problem(array $config): ?string
    {
        return match (true) {
            $config['host'] === '' => 'Chưa nhập máy chủ SMTP.',
            $config['to'] === [] => 'Chưa nhập email nhận.',
            $config['username'] !== '' && $config['password'] === '' => 'Chưa nhập mật khẩu SMTP.',
            default => null,
        };
    }

    /** Tách chuỗi nhiều email (phẩy, chấm phẩy, khoảng trắng). @return list<string> */
    public static function addresses(string $value): array
    {
        return array_values(array_unique(preg_split('/[\s,;]+/', trim($value), -1, PREG_SPLIT_NO_EMPTY) ?: []));
    }

    /** Ghi lại kết quả lần gửi gần nhất để hiển thị trong admin. */
    public static function recordResult(bool $ok, string $detail): void
    {
        $status = json_encode(
            ['ok' => $ok, 'at' => date('Y-m-d H:i:s'), 'detail' => mb_substr($detail, 0, 500)],
            JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
        );
        Setting::put('mail_last_status', (string) $status, self::GROUP);
    }

    /** @return array{ok: bool, at: string, detail: string}|null */
    public static function lastResult(): ?array
    {
        $data = json_decode(Setting::mail()['mail_last_status'] ?? '', true);
        return is_array($data) && isset($data['ok'], $data['at'], $data['detail']) ? $data : null;
    }
}
