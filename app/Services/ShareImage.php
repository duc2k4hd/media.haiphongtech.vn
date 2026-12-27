<?php

declare(strict_types=1);

namespace App\Services;

use Throwable;

defined('HPT_APP') or exit;

/**
 * Ảnh chia sẻ 1200×630 định dạng JPG (Zalo, Facebook, iMessage xem trước ổn định hơn WebP),
 * tạo một lần từ ảnh trong dự án và lưu ở uploads/og/.
 */
final class ShareImage
{
    private const W = 1200;
    private const H = 630;

    /** @return array{path: string, w: ?int, h: ?int} đường dẫn gốc nếu không tạo được */
    public static function for(string $path): array
    {
        $path = ltrim($path, '/');
        $original = ['path' => $path, 'w' => null, 'h' => null];
        if (preg_match('#^(assets|uploads)/[A-Za-z0-9_\-./]+\.(webp|png|jpe?g)$#i', $path) !== 1 || str_contains($path, '..')) {
            return $original;
        }
        $source = HPT_ROOT . '/' . $path;
        if (!is_file($source)) {
            return $original;
        }
        $target = 'uploads/og/' . substr(sha1($path . filemtime($source)), 0, 20) . '.jpg';
        $result = ['path' => $target, 'w' => self::W, 'h' => self::H];
        if (is_file(HPT_ROOT . '/' . $target)) {
            return $result;
        }
        try {
            $image = @imagecreatefromstring((string) file_get_contents($source));
            if ($image === false || (!is_dir(HPT_ROOT . '/uploads/og') && !@mkdir(HPT_ROOT . '/uploads/og', 0775, true))) {
                return $original;
            }
            $w = imagesx($image);
            $h = imagesy($image);
            $canvas = imagecreatetruecolor(self::W, self::H);
            imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
            // Ảnh gần tỉ lệ 1.91 thì cắt phủ kín; ảnh dọc/vuông thì đặt trọn ở giữa để không mất sản phẩm.
            $cover = abs($w / $h - self::W / self::H) < 0.55;
            $scale = $cover ? max(self::W / $w, self::H / $h) : min(self::W / $w, self::H / $h);
            $dw = (int) round($w * $scale);
            $dh = (int) round($h * $scale);
            imagecopyresampled($canvas, $image, (int) ((self::W - $dw) / 2), (int) ((self::H - $dh) / 2), 0, 0, $dw, $dh, $w, $h);
            return imagejpeg($canvas, HPT_ROOT . '/' . $target, 82) ? $result : $original;
        } catch (Throwable) {
            return $original;
        }
    }
}
