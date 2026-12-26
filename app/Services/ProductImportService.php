<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Brand;
use App\Models\BrandProduct;
use App\Models\Media;
use Core\Auth;
use Core\ImageOptimizer;
use DOMDocument;
use DOMXPath;
use RuntimeException;

defined('HPT_APP') or exit;

/** Nhập một sản phẩm từ link haiphongtech.vn: tên 4 ngôn ngữ, mã, ảnh. */
final class ProductImportService
{
    private const PRODUCT_URL = '#^https://haiphongtech\.vn/product/[A-Za-z0-9\-_%]+/?$#';
    private const IMAGE_URL = '#^https://haiphongtech\.vn/wp-content/uploads/[^\s"\'?\#]+\.(jpe?g|png|webp)$#i';

    /**
     * @return array{id: int, existed: bool}
     * @throws RuntimeException khi link hoặc nội dung không dùng được
     */
    public function import(string $url, int $brandId = 0): array
    {
        $url = strtok(trim($url), '?#') ?: '';
        if (!preg_match(self::PRODUCT_URL, $url)) {
            throw new RuntimeException('Chỉ nhận link dạng https://haiphongtech.vn/product/…');
        }
        $url = rtrim($url, '/') . '/';
        $existing = BrandProduct::findBy('link_url', $url);
        if ($existing !== null) {
            return ['id' => (int) $existing['id'], 'existed' => true];
        }

        $page = $this->fetch($url, 3 * 1024 * 1024);
        $document = new DOMDocument();
        @$document->loadHTML('<?xml encoding="utf-8">' . $page);
        $xpath = new DOMXPath($document);
        $title = trim((string) $xpath->evaluate('string(//h1[contains(@class,"product-title") or contains(@class,"product_title")])'));
        if ($title === '') {
            throw new RuntimeException('Không đọc được tên sản phẩm từ trang này.');
        }
        $sku = trim((string) $xpath->evaluate('string(//span[@class="sku"])'));
        $image = (string) $xpath->evaluate('string(//meta[@property="og:image"]/@content)');

        $brand = $brandId > 0 ? Brand::find($brandId) : $this->guessBrand($title);
        if ($brand === null) {
            throw new RuntimeException('Chưa xác định được hãng, hãy chọn hãng rồi nhập lại.');
        }
        $names = $this->names($title, (string) $brand['name']);
        $stored = preg_match(self::IMAGE_URL, $image) ? $this->storeImage($image, $names['vi']) : null;

        $id = BrandProduct::create([
            'brand_id'   => (int) $brand['id'],
            'name_vi'    => $names['vi'],
            'name_en'    => $names['en'],
            'name_zh'    => $names['zh'],
            'name_ko'    => $names['ko'],
            'model_code' => mb_substr($sku !== '' && strcasecmp($sku, 'N/A') !== 0 ? $sku : $names['code'], 0, 160),
            'image_path' => $stored['file_path'] ?? null,
            'image_w'    => $stored['width'] ?? null,
            'image_h'    => $stored['height'] ?? null,
            'link_url'   => $url,
            'sort_order' => 500,
            'status'     => 'draft',
        ]);
        return ['id' => $id, 'existed' => false];
    }

    /**
     * Tên 4 ngôn ngữ: hãng + mã/thông số giữ nguyên + loại sản phẩm đã dịch.
     * Không nhận ra loại thì để trống bản dịch để admin điền (website hiện tạm tên tiếng Việt).
     *
     * @return array{vi: string, en: string, zh: string, ko: string, code: string}
     */
    public function names(string $original, string $brand): array
    {
        $terms = require HPT_ROOT . '/config/product_terms.php';
        $vi = trim((string) preg_replace('/\s+/u', ' ', str_replace("\u{200B}", '', $original)));
        $low = mb_strtolower($vi);

        $type = null;
        foreach ($terms['types'] as $pattern => $translated) {
            if (preg_match('#(' . $pattern . ')#u', $low)) {
                $type = $translated;
                break;
            }
        }

        $text = str_replace(['×', '…'], ['x', '–'], $vi);
        $text = (string) preg_replace(['/(\d)\s*[–~]\s*(\d)/u', '/(\d),(\d)/'], ['$1-$2', '$1.$2'], $text);
        $brandWords = array_filter(preg_split('/[\s\-+]+/', mb_strtolower($brand)) ?: []);
        preg_match_all('/[\p{L}\p{N}\.\/\*\+\-_()#&Ø²°]+/u', $text, $matches);
        $keep = [];
        foreach ($matches[0] as $token) {
            $token = trim($token, '.()-/');
            if (substr_count($token, '(') > substr_count($token, ')')) {
                $token .= ')';
            }
            if ($token === '' || preg_match('/[^\x20-\x7EØ²°]/u', $token) || in_array(strtolower($token), $brandWords, true)) {
                continue;
            }
            $isCode = preg_match('/^[A-Z]{2,6}$/', $token) && !in_array($token, ['AC', 'DC', 'CB'], true);
            if (preg_match('/^(mm|mm2|m|cm|inch|A|V|W|kW|mA|kHz|GHz|Gbps|pixels|Pin|ft|kA)$/i', $token) && $keep !== [] && preg_match('/\d$/', (string) end($keep))) {
                $keep[count($keep) - 1] .= $token;
            } elseif ($isCode || preg_match('/\d/', $token) || preg_match('/^[A-Z][A-Z0-9]+(?:-[A-Z0-9]+)+(\([A-Za-z0-9]+\))?$/', $token)) {
                $keep[] = $token;
            }
        }
        $attributes = [];
        foreach ($terms['attributes'] as $pattern => $forms) {
            if (preg_match('#' . $pattern . '#u', $low, $found)) {
                $value = $found[1] ?? '';
                if ($value !== '' && ($at = array_search($value, $keep, true)) !== false) {
                    array_splice($keep, $at, 1);
                }
                $attributes[] = array_map(static fn (string $form): string => sprintf($form, $value), $forms);
            }
        }
        // Không lặp lại chữ đã có trong tên loại (PLC, HMI, MCCB, LED).
        if ($type !== null) {
            $keep = array_filter($keep, static fn (string $word): bool => !preg_match('/^[A-Z]+$/', $word) || !preg_match('/\b' . $word . '\b/', $type[0]));
        }
        $code = implode(' ', array_unique($keep));
        $result = ['vi' => mb_substr($vi, 0, 255), 'en' => '', 'zh' => '', 'ko' => '', 'code' => mb_substr($code, 0, 160)];
        if ($type !== null) {
            foreach (['en' => 0, 'zh' => 1, 'ko' => 2] as $lang => $index) {
                $extra = implode(', ', array_column($attributes, $index));
                $result[$lang] = mb_substr(trim((string) preg_replace('/ +/', ' ', "{$brand} {$code} {$type[$index]}")) . ($extra !== '' ? " ({$extra})" : ''), 0, 255);
            }
        }
        return $result;
    }

    /** @return array<string, mixed>|null */
    private function guessBrand(string $title): ?array
    {
        foreach (Brand::all() as $brand) {
            if (preg_match('#(?<![\p{L}\p{N}])' . preg_quote((string) $brand['name'], '#') . '(?![\p{L}\p{N}])#iu', $title)) {
                return $brand;
            }
        }
        return null;
    }

    /** @return array{file_path: string, width: int, height: int} */
    private function storeImage(string $url, string $alt): array
    {
        $temporary = tempnam(sys_get_temp_dir(), 'hpt');
        if ($temporary === false) {
            throw new RuntimeException('Không tạo được tệp tạm.');
        }
        try {
            file_put_contents($temporary, $this->fetch($url, 12 * 1024 * 1024));
            $result = ImageOptimizer::process($temporary, basename($url));
        } finally {
            @unlink($temporary);
        }
        Media::create($result + ['alt_vi' => mb_substr($alt, 0, 255), 'uploaded_by' => Auth::id()]);
        return $result;
    }

    /** Chỉ tải từ haiphongtech.vn, không theo chuyển hướng, có giới hạn dung lượng. */
    private function fetch(string $url, int $limit): string
    {
        if (!function_exists('curl_init')) {
            throw new RuntimeException('Máy chủ chưa bật extension curl.');
        }
        $body = '';
        $handle = curl_init($url);
        curl_setopt_array($handle, [
            CURLOPT_PROTOCOLS      => CURLPROTO_HTTPS,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_TIMEOUT        => 20,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_USERAGENT      => 'HPT-Media-Import/1.0',
            CURLOPT_WRITEFUNCTION  => static function ($handle, string $chunk) use (&$body, $limit): int {
                $body .= $chunk;
                return strlen($body) > $limit ? 0 : strlen($chunk);
            },
        ]);
        $ok = curl_exec($handle);
        $status = curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
        $error = curl_error($handle);
        unset($handle);
        if ($ok === false || $status !== 200 || $body === '') {
            throw new RuntimeException('Không tải được từ haiphongtech.vn (' . ($status ?: $error) . ').');
        }
        return $body;
    }
}
