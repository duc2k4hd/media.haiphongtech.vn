<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Media;
use App\Models\Milestone;
use Core\Request;
use RuntimeException;

defined('HPT_APP') or exit;

/** Quản lý mốc theo năm của trang Giới thiệu. */
final class MilestoneController extends ResourceController
{
    public const MAX_IMAGES = 12;
    private const MAX_VIDEOS = 8;

    protected function model(): string { return Milestone::class; }
    protected function slug(): string { return 'milestones'; }
    protected function title(): string { return 'Mốc theo năm'; }
    protected function searchColumns(): array { return ['title_vi', 'text_vi', 'year']; }

    protected function chips(): array
    {
        $chips = [];
        foreach (Milestone::years() as $year) {
            $chips["y{$year}"] = [(string) $year, "year = {$year}"];
        }
        return $chips + [
            'missing' => ['Thiếu bản dịch', self::missingSql(['title', 'text'])],
            'draft'   => ['Bản nháp', "status = 'draft'"],
        ];
    }

    protected function rules(): array
    {
        $rules = [
            'year'       => ['rules' => 'required|int', 'label' => 'năm'],
            'month'      => ['rules' => 'int', 'label' => 'tháng'],
            'title_vi'   => ['rules' => 'required|max:200', 'label' => 'tiêu đề'],
            'video_urls' => ['rules' => 'max:2000', 'label' => 'video'],
            'link_url'   => ['rules' => 'max:500', 'label' => 'liên kết'],
            'sort_order' => ['rules' => 'int', 'label' => 'thứ tự'],
            'status'     => ['rules' => 'required|in:published,draft', 'label' => 'trạng thái'],
        ];
        foreach (locales() as $lang) {
            $code = strtoupper($lang);
            if ($lang !== 'vi') {
                $rules["title_{$lang}"] = ['rules' => 'max:200', 'label' => "tiêu đề ({$code})"];
            }
            $rules["text_{$lang}"] = ['rules' => 'max:2000', 'label' => "nội dung ({$code})"];
        }
        return $rules;
    }

    protected function transform(array $data, ?array $existing): array
    {
        $data['year'] = (int) $data['year'];
        if ($data['year'] < 1990 || $data['year'] > 2100) {
            throw new RuntimeException('Năm phải nằm trong khoảng 1990–2100.');
        }
        $month = (int) $data['month'];
        $data['month'] = $month >= 1 && $month <= 12 ? $month : null;
        $data['sort_order'] = (int) $data['sort_order'];

        $videos = $this->lines($data['video_urls']);
        foreach ($videos as $url) {
            if (video_source(video_provider($url), $url) === null) {
                throw new RuntimeException('Đường dẫn video không hỗ trợ (dùng YouTube, TikTok hoặc MP4 https): ' . $url);
            }
        }
        if (count($videos) > self::MAX_VIDEOS) {
            throw new RuntimeException('Tối đa ' . self::MAX_VIDEOS . ' video cho một mốc.');
        }
        $data['video_urls'] = implode("\n", $videos);

        if ($data['link_url'] !== '' && preg_match('#^(https://|/(?!/))#i', $data['link_url']) !== 1) {
            throw new RuntimeException('Liên kết phải bắt đầu bằng https:// hoặc /');
        }
        $data['images_json'] = json_encode($this->images($existing, $data['title_vi']), JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        return $data;
    }

    /**
     * Ảnh giữ lại (trừ ảnh đánh dấu xóa) + ảnh tải lên + ảnh chọn từ thư viện; ảnh bìa đứng đầu.
     *
     * @param array<string, mixed>|null $existing
     * @return list<array{path: string, w: int, h: int}>
     */
    private function images(?array $existing, string $alt): array
    {
        $input = Request::all();
        $remove = array_filter((array) ($input['remove_images'] ?? []), 'is_string');
        $images = array_values(array_filter(
            json_array($existing['images_json'] ?? ''),
            static fn (array $image): bool => !in_array($image['path'], $remove, true)
        ));

        $uploads = $_FILES['photos'] ?? null;
        $new = [];
        if (is_array($uploads) && is_array($uploads['error'] ?? null)) {
            foreach ($uploads['error'] as $index => $error) {
                if ((int) $error !== UPLOAD_ERR_NO_FILE) {
                    $new[] = array_combine(array_keys($uploads), array_column($uploads, $index));
                }
            }
        }
        $picked = Request::input('add_image');
        if (count($images) + count($new) + ($picked !== '' ? 1 : 0) > self::MAX_IMAGES) {
            throw new RuntimeException('Tối đa ' . self::MAX_IMAGES . ' ảnh cho một mốc.');
        }
        foreach ($new as $file) {
            $stored = $this->storeUpload($file, $alt);
            $images[] = ['path' => $stored['file_path'], 'w' => (int) $stored['width'], 'h' => (int) $stored['height']];
        }
        if ($picked !== '' && !in_array($picked, array_column($images, 'path'), true)) {
            $media = Media::byPaths([$picked])[$picked] ?? null;
            if ($media !== null) {
                $images[] = ['path' => $picked, 'w' => (int) $media['width'], 'h' => (int) $media['height']];
            }
        }

        $cover = Request::input('cover_image');
        usort($images, static fn (array $a, array $b): int => ($b['path'] === $cover) <=> ($a['path'] === $cover));
        return $images;
    }
}
