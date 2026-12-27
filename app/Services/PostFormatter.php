<?php

declare(strict_types=1);

namespace App\Services;

defined('HPT_APP') or exit;

/**
 * Biến cú pháp đánh dấu đơn giản thành HTML. Mọi ký tự HTML của người viết đều được escape,
 * chỉ các thẻ do lớp này sinh ra mới xuất hiện trong trang.
 *
 *   ## Mục lớn · ### Mục nhỏ · - gạch đầu dòng · 1. đánh số · > trích dẫn
 *   :: mẹo · !! cảnh báo · |cột|cột| bảng · --- ngắt đoạn
 *   ![chú thích](assets/... hoặc uploads/...)  (các dòng ảnh liền nhau thành lưới ảnh)
 *   @video https://youtube... | ảnh-bìa
 *   **đậm** · `mã` · [chữ](https://... hoặc /đường-dẫn)
 */
final class PostFormatter
{
    private const P = 'haiphongtech_media_blog_';

    /** @var list<array{id: string, text: string}> Mục lục của lần render gần nhất. */
    private array $headings = [];

    /** @return array{html: string, headings: list<array{id: string, text: string}>} */
    public function render(string $source): array
    {
        $this->headings = [];
        $lines = preg_split('/\R/u', $source) ?: [];
        $html = '';
        $total = count($lines);
        for ($i = 0; $i < $total; $i++) {
            $line = trim($lines[$i]);
            if ($line === '') {
                continue;
            }
            // Gom các dòng liên tiếp cùng loại.
            $take = static function (string $pattern) use (&$i, $lines, $total): array {
                $found = [];
                while ($i < $total && preg_match($pattern, trim($lines[$i]), $m) === 1) {
                    $found[] = $m;
                    $i++;
                }
                $i--;
                return $found;
            };

            if (preg_match('/^(##|###)\s+(.+)$/u', $line, $m) === 1) {
                // Chưa có mục lớn nào thì mục nhỏ được nâng lên, tránh nhảy từ H1 xuống H3.
                if ($this->headings === []) {
                    $m[1] = '##';
                }
                if ($m[1] === '##') {
                    $id = 'muc-' . (count($this->headings) + 1);
                    $this->headings[] = ['id' => $id, 'text' => str_replace('**', '', $m[2])];
                    $html .= '<h2 id="' . $id . '" data-fx="left">' . $this->inline($m[2]) . '</h2>';
                } else {
                    $html .= '<h3 data-fx="up">' . $this->inline($m[2]) . '</h3>';
                }
            } elseif (str_starts_with($line, '![')) {
                $html .= $this->gallery($take('/^!\[([^\]]*)\]\(([^)\s]+)\)$/u'));
            } elseif (str_starts_with($line, '- ')) {
                $html .= $this->list('ul', $take('/^-\s+(.+)$/u'));
            } elseif (preg_match('/^\d+\.\s/', $line) === 1) {
                $html .= $this->list('ol', $take('/^\d+\.\s+(.+)$/u'));
            } elseif (str_starts_with($line, '|')) {
                $html .= $this->table($take('/^\|(.+)\|$/u'));
            } elseif (preg_match('/^(>|::|!!)\s+(.+)$/u', $line, $m) === 1) {
                $class = ['>' => 'quote', '::' => 'tip', '!!' => 'warn'][$m[1]];
                $html .= '<aside class="' . self::P . $class . '" data-fx="' . ($class === 'quote' ? 'zoom' : 'right') . '">' . $this->inline($m[2]) . '</aside>';
            } elseif ($line === '---') {
                $html .= '<hr>';
            } elseif (preg_match('/^@video\s+(\S+)(?:\s*\|\s*(\S+))?$/u', $line, $m) === 1) {
                $html .= $this->video($m[1], $m[2] ?? '');
            } else {
                $html .= '<p data-fx="up">' . $this->inline($line) . '</p>';
            }
        }
        return ['html' => $html, 'headings' => $this->headings];
    }

    private function inline(string $text): string
    {
        $html = e($text);
        $html = preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $html) ?? $html;
        $html = preg_replace('/`([^`]+)`/u', '<code>$1</code>', $html) ?? $html;
        return preg_replace_callback(
            '/\[([^\]]+)\]\((https:\/\/[^\s)]+|\/(?!\/)[^\s)]*)\)/u',
            static fn (array $m): string => '<a href="' . $m[2] . '"' . (str_starts_with($m[2], 'https://') ? ' target="_blank" rel="noopener"' : '') . '>' . $m[1] . '</a>',
            $html
        ) ?? $html;
    }

    /** @param list<array<int, string>> $items */
    private function list(string $tag, array $items): string
    {
        $html = "<{$tag}>";
        foreach ($items as $item) {
            $html .= '<li data-fx="left">' . $this->inline($item[1]) . '</li>';
        }
        return $html . "</{$tag}>";
    }

    /** @param list<array<int, string>> $rows */
    private function table(array $rows): string
    {
        $html = '<div class="' . self::P . 'table" data-fx="up"><table>';
        foreach ($rows as $index => $row) {
            $cell = $index === 0 ? 'th' : 'td';
            $html .= '<tr>';
            foreach (explode('|', $row[1]) as $value) {
                $html .= "<{$cell}>" . $this->inline(trim($value)) . "</{$cell}>";
            }
            $html .= '</tr>';
        }
        return $html . '</table></div>';
    }

    /** @param list<array<int, string>> $images */
    private function gallery(array $images): string
    {
        $figures = '';
        foreach ($images as $index => [, $caption, $path]) {
            $source = media_url($path);
            if ($source === '') {
                continue;
            }
            [$width, $height] = $this->size($path);
            $figures .= '<figure data-fx="' . ['zoom', 'up', 'right'][$index % 3] . '">'
                . '<button type="button" data-zoom="' . e($source) . '" data-caption="' . e($caption) . '">'
                . '<img src="' . e($source) . '" width="' . $width . '" height="' . $height . '" alt="' . e($caption) . '" loading="lazy" decoding="async"></button>'
                . ($caption !== '' ? '<figcaption>' . e($caption) . '</figcaption>' : '') . '</figure>';
        }
        return $figures === '' ? '' : '<div class="' . self::P . 'gallery ' . self::P . 'gallery_' . min(count($images), 3) . '">' . $figures . '</div>';
    }

    private function video(string $url, string $poster): string
    {
        if (video_source(video_provider($url), $url) === null) {
            return '';
        }
        $vertical = str_contains($url, '/shorts/') || str_contains($url, 'tiktok');
        $image = '';
        if ($poster !== '' && media_url($poster) !== '') {
            [$width, $height] = $this->size($poster);
            $image = '<img src="' . e(media_url($poster)) . '" width="' . $width . '" height="' . $height . '" alt="" loading="lazy" decoding="async">';
        }
        return '<div class="' . self::P . 'video' . ($vertical ? ' ' . self::P . 'video_vertical' : '') . '" data-fx="zoom" '
            . video_attributes(video_provider($url), $url, ['title' => 'Video', 'quote_title' => 'Video', 'vertical' => $vertical])
            . '>' . $image . '<span>▶</span></div>';
    }

    /** Kích thước thật của ảnh trong dự án (chống nhảy bố cục). @return array{0: int, 1: int} */
    private function size(string $path): array
    {
        $local = preg_match('#^(assets|uploads)/[A-Za-z0-9_\-./]+$#', $path) === 1 && !str_contains($path, '..');
        $size = $local ? @getimagesize(HPT_ROOT . '/' . $path) : false;
        return $size ? [$size[0], $size[1]] : [1200, 800];
    }
}
