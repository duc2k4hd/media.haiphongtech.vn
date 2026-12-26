<?php

declare(strict_types=1);

namespace Core;

use RuntimeException;

defined('HPT_APP') or exit;

/**
 * Mã hóa bí mật lưu trong CSDL (mật khẩu SMTP). Khóa nằm ở storage/keys/ (web không truy cập được,
 * không đưa lên git), nên lộ bản sao lưu CSDL không làm lộ mật khẩu.
 */
final class Secret
{
    private const CIPHER = 'aes-256-gcm';
    private const PREFIX = 'v1:';

    public static function encrypt(string $plain): string
    {
        $iv = random_bytes(12);
        $tag = '';
        $encrypted = openssl_encrypt($plain, self::CIPHER, self::key(), OPENSSL_RAW_DATA, $iv, $tag);
        if ($encrypted === false) {
            throw new RuntimeException('Không mã hóa được dữ liệu.');
        }
        return self::PREFIX . base64_encode($iv . $tag . $encrypted);
    }

    /** Trả về chuỗi rỗng nếu dữ liệu hỏng hoặc khóa đã thay đổi (cần nhập lại). */
    public static function decrypt(string $stored): string
    {
        if (!str_starts_with($stored, self::PREFIX)) {
            return '';
        }
        $binary = base64_decode(substr($stored, strlen(self::PREFIX)), true);
        if ($binary === false || strlen($binary) < 28) {
            return '';
        }
        $plain = openssl_decrypt(substr($binary, 28), self::CIPHER, self::key(), OPENSSL_RAW_DATA, substr($binary, 0, 12), substr($binary, 12, 16));
        return $plain === false ? '' : $plain;
    }

    private static function key(): string
    {
        $directory = HPT_ROOT . '/storage/keys';
        $file = $directory . '/app.key';
        if (!is_file($file)) {
            if (!is_dir($directory) && !@mkdir($directory, 0750, true) && !is_dir($directory)) {
                throw new RuntimeException('Không tạo được thư mục storage/keys (kiểm tra quyền ghi).');
            }
            // Chế độ 'x': không ghi đè nếu một request khác vừa tạo khóa.
            $handle = @fopen($file, 'x');
            if ($handle !== false) {
                fwrite($handle, base64_encode(random_bytes(32)));
                fclose($handle);
                @chmod($file, 0640);
            }
        }
        $key = base64_decode(trim((string) @file_get_contents($file)), true);
        if ($key === false || strlen($key) !== 32) {
            throw new RuntimeException('Khóa storage/keys/app.key không đọc được.');
        }
        return $key;
    }
}
