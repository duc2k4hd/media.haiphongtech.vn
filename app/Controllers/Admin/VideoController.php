<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Brand;
use App\Models\Video;
use Core\Request;
use RuntimeException;

defined('HPT_APP') or exit;

/** Quản lý Thư viện Video & Shorts. */
final class VideoController extends ResourceController
{
    protected function model(): string { return Video::class; }
    protected function slug(): string { return 'videos'; }
    protected function title(): string { return 'Video'; }
    protected function searchColumns(): array { return ['title_vi', 'title_en', 'title_zh', 'title_ko', 'product_codes']; }

    protected function chips(): array
    {
        return [
            'long'    => ['Video dài', "video_type = 'long'"],
            'short'   => ['Shorts', "video_type = 'short'"],
            'nolink'  => ['Chưa có link', "COALESCE(video_url, '') = ''"],
            'missing' => ['Thiếu bản dịch', self::missingSql(['title'])],
            'draft'   => ['Bản nháp', "status = 'draft'"],
        ];
    }

    /** Gắn nhanh link video ngay trên danh sách; nguồn được nhận diện từ URL. */
    public function link(int $id): void
    {
        $video = Video::find($id) ?? $this->notFound();
        $url = mb_substr(Request::input('video_url'), 0, 500);
        $provider = video_provider($url);
        if ($url === '' || video_source($provider, $url) === null) {
            $this->respond('Link không hợp lệ (YouTube, TikTok dạng /video/ID, hoặc MP4).', '/admin/videos', false);
            return;
        }
        Video::update($id, ['video_url' => $url, 'provider' => $provider]);
        $this->changed('update', 'videos', $id, 'gắn link: ' . $video['title_vi']);
        $this->respond('Đã gắn link video.', '/admin/videos');
    }

    protected function rules(): array
    {
        $rules = [
            'title_vi'      => ['rules' => 'required|max:220', 'label' => 'tiêu đề tiếng Việt'],
            'slug'          => ['rules' => 'max:160', 'label' => 'slug'],
            'slug_en'       => ['rules' => 'max:160', 'label' => 'slug quốc tế'],
            'video_type'    => ['rules' => 'required|in:long,short', 'label' => 'loại video'],
            'provider'      => ['rules' => 'required|in:youtube,tiktok,mp4', 'label' => 'nguồn video'],
            'video_url'     => ['rules' => 'max:500', 'label' => 'URL video'],
            'duration_text' => ['rules' => 'max:20', 'label' => 'thời lượng'],
            'brand_id'      => ['rules' => 'int', 'label' => 'hãng'],
            'product_codes' => ['rules' => 'max:500', 'label' => 'mã thiết bị'],
            'sort_order'    => ['rules' => 'int', 'label' => 'thứ tự'],
            'status'        => ['rules' => 'required|in:published,draft', 'label' => 'trạng thái'],
        ];
        foreach (locales() as $lang) {
            $code = strtoupper($lang);
            if ($lang !== 'vi') {
                $rules["title_{$lang}"] = ['rules' => 'max:220', 'label' => "tiêu đề ({$code})"];
            }
            $rules["tag_{$lang}"] = ['rules' => 'max:40', 'label' => "nhãn ({$code})"];
            $rules["meta_{$lang}"] = ['rules' => 'max:120', 'label' => "dòng phụ ({$code})"];
            $rules["description_{$lang}"] = ['rules' => 'max:5000', 'label' => "mô tả ({$code})"];
        }
        return $rules;
    }

    protected function transform(array $data, ?array $existing): array
    {
        if ($data['video_url'] !== '' && video_source($data['provider'], $data['video_url']) === null) {
            throw new RuntimeException('URL video không khớp nguồn đã chọn (YouTube, TikTok dạng /video/ID, hoặc MP4 https/uploads).');
        }
        $poster = $this->imageInput('poster_path', $data['title_vi']);
        $id = $existing === null ? null : (int) $existing['id'];
        $enSource = $data['slug_en'] !== '' ? $data['slug_en'] : $data['title_en'];

        $record = [
            'slug'          => Video::uniqueSlug($data['slug'] !== '' ? $data['slug'] : $data['title_vi'], $id),
            'slug_en'       => Video::uniqueEnSlug($enSource, $id),
            'video_type'    => $data['video_type'],
            'provider'      => $data['provider'],
            'video_url'     => $data['video_url'] ?: null,
            'poster_path'   => $poster['path'],
            'poster_w'      => $poster['w'],
            'poster_h'      => $poster['h'],
            'duration_text' => $data['duration_text'] ?: null,
            'brand_id'      => $data['brand_id'] !== '' && Brand::find((int) $data['brand_id']) !== null ? (int) $data['brand_id'] : null,
            'product_codes' => implode(', ', Video::codes($data['product_codes'])),
            'is_featured'   => Request::input('is_featured') === '1' ? 1 : 0,
            'sort_order'    => (int) $data['sort_order'],
            'status'        => $data['status'],
        ];
        foreach (locales() as $lang) {
            foreach (['title', 'tag', 'meta', 'description'] as $field) {
                $record["{$field}_{$lang}"] = $data["{$field}_{$lang}"];
            }
        }
        return $record;
    }

    protected function formData(): array
    {
        return ['brands' => Brand::all()];
    }

    protected function indexData(array $rows): array
    {
        return ['brands' => Brand::whereIn(array_map(static fn (array $r): int => (int) $r['brand_id'], $rows))];
    }
}
