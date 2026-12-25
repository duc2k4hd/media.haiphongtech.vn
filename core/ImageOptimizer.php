<?php

declare(strict_types=1);

namespace Core;

use finfo;
use RuntimeException;

defined('HPT_APP') or exit;

/** Kiểm tra MIME thật, resize tối đa 1600px, chuyển sang WebP và trả về width/height. */
final class ImageOptimizer
{
    public const MAX_EDGE = 1600;
    public const QUALITY = 80;
    private const MAX_BYTES = 12 * 1024 * 1024;
    private const MAX_PIXELS = 32_000_000;

    private const ALLOWED = [
        'image/jpeg'    => 'jpg',
        'image/png'     => 'png',
        'image/webp'    => 'webp',
        'image/svg+xml' => 'svg',
    ];

    /**
     * @param array{name?: string, tmp_name?: string, error?: int, size?: int} $file Phần tử của $_FILES
     * @return array{file_name: string, file_path: string, mime_type: string, file_size: int, width: int, height: int}
     */
    public static function upload(array $file, bool $allowSvg = false): array
    {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error !== UPLOAD_ERR_OK) {
            throw new RuntimeException(match ($error) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Tệp vượt quá dung lượng cho phép của máy chủ.',
                UPLOAD_ERR_NO_FILE => 'Chưa chọn tệp.',
                default => 'Tải tệp lên thất bại.',
            });
        }
        $temporary = (string) ($file['tmp_name'] ?? '');
        if (!is_uploaded_file($temporary)) {
            throw new RuntimeException('Tệp tải lên không hợp lệ.');
        }
        return self::process($temporary, (string) ($file['name'] ?? 'image'), $allowSvg);
    }

    /** @return array{file_name: string, file_path: string, mime_type: string, file_size: int, width: int, height: int} */
    public static function process(string $source, string $originalName, bool $allowSvg = false): array
    {
        $size = (int) filesize($source);
        if ($size <= 0 || $size > self::MAX_BYTES) {
            throw new RuntimeException('Ảnh phải nhỏ hơn 12MB.');
        }
        $mime = (string) (new finfo(FILEINFO_MIME_TYPE))->file($source);
        if ($mime === 'image/svg') {
            $mime = 'image/svg+xml';
        }
        if (!isset(self::ALLOWED[$mime]) || ($mime === 'image/svg+xml' && !$allowSvg)) {
            throw new RuntimeException('Chỉ chấp nhận ảnh JPG, PNG, WebP (SVG chỉ dành cho quản trị viên).');
        }

        $relativeDirectory = 'uploads/' . date('Y') . '/' . date('m');
        $directory = HPT_ROOT . '/' . $relativeDirectory;
        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new RuntimeException('Không tạo được thư mục uploads.');
        }
        $baseName = date('dHis') . '-' . bin2hex(random_bytes(6));
        $displayName = mb_substr(basename($originalName), 0, 180);

        if ($mime === 'image/svg+xml') {
            [$width, $height] = self::inspectSvg($source);
            $target = "{$directory}/{$baseName}.svg";
            if (!copy($source, $target)) {
                throw new RuntimeException('Không lưu được tệp SVG.');
            }
            return self::result($displayName, "{$relativeDirectory}/{$baseName}.svg", $mime, $target, $width, $height);
        }

        $info = getimagesize($source);
        if ($info === false || $info[0] * $info[1] > self::MAX_PIXELS) {
            throw new RuntimeException('Ảnh hỏng hoặc kích thước quá lớn (tối đa 32 megapixel).');
        }
        // Giải nén ảnh cần nhiều RAM hơn mức mặc định 128M.
        if (ini_parse_quantity((string) ini_get('memory_limit')) > 0 && ini_parse_quantity((string) ini_get('memory_limit')) < 384 * 1024 * 1024) {
            @ini_set('memory_limit', '384M');
        }
        $image = match ($mime) {
            'image/jpeg' => imagecreatefromjpeg($source),
            'image/png'  => imagecreatefrompng($source),
            'image/webp' => imagecreatefromwebp($source),
        };
        if ($image === false) {
            throw new RuntimeException('Không đọc được dữ liệu ảnh.');
        }
        if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
            $orientation = (int) (@exif_read_data($source)['Orientation'] ?? 1);
            $angle = [3 => 180, 6 => -90, 8 => 90][$orientation] ?? 0;
            if ($angle !== 0) {
                $image = imagerotate($image, $angle, 0) ?: $image;
            }
        }

        $width = imagesx($image);
        $height = imagesy($image);
        $scale = min(1.0, self::MAX_EDGE / max($width, $height));
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));

        $canvas = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagecopyresampled($canvas, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        $target = "{$directory}/{$baseName}.webp";
        if (!imagewebp($canvas, $target, self::QUALITY)) {
            throw new RuntimeException('Không chuyển được ảnh sang WebP.');
        }
        return self::result($displayName, "{$relativeDirectory}/{$baseName}.webp", 'image/webp', $target, $newWidth, $newHeight);
    }

    /** @return array{file_name: string, file_path: string, mime_type: string, file_size: int, width: int, height: int} */
    private static function result(string $name, string $path, string $mime, string $absolute, int $width, int $height): array
    {
        clearstatcache(true, $absolute);
        return [
            'file_name' => $name,
            'file_path' => $path,
            'mime_type' => $mime,
            'file_size' => (int) filesize($absolute),
            'width'     => $width,
            'height'    => $height,
        ];
    }

    /**
     * Từ chối SVG chứa mã thực thi và đọc kích thước.
     *
     * @return array{int, int}
     */
    private static function inspectSvg(string $source): array
    {
        $svg = (string) file_get_contents($source);
        $decoded = html_entity_decode($svg, ENT_QUOTES | ENT_XML1, 'UTF-8');
        if (preg_match('/<\s*(script|foreignObject|iframe|embed|object)\b|\son[a-z]+\s*=|javascript\s*:|<!ENTITY|data:text\/html/i', $decoded)) {
            throw new RuntimeException('SVG chứa nội dung không an toàn.');
        }
        $width = 0;
        $height = 0;
        if (preg_match('/<svg\b[^>]*\bviewBox\s*=\s*["\']\s*[\d.\-]+[\s,]+[\d.\-]+[\s,]+([\d.]+)[\s,]+([\d.]+)/i', $svg, $match)) {
            [$width, $height] = [(int) round((float) $match[1]), (int) round((float) $match[2])];
        } elseif (
            preg_match('/<svg\b[^>]*\bwidth\s*=\s*["\']([\d.]+)/i', $svg, $w)
            && preg_match('/<svg\b[^>]*\bheight\s*=\s*["\']([\d.]+)/i', $svg, $h)
        ) {
            [$width, $height] = [(int) round((float) $w[1]), (int) round((float) $h[1])];
        }
        return [max(1, $width ?: 300), max(1, $height ?: 150)];
    }
}
