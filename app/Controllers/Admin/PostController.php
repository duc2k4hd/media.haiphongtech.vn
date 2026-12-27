<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Post;
use RuntimeException;

defined('HPT_APP') or exit;

/** Quản lý bài viết blog. */
final class PostController extends ResourceController
{
    protected function model(): string { return Post::class; }
    protected function slug(): string { return 'posts'; }
    protected function title(): string { return 'Bài viết'; }
    protected function searchColumns(): array { return ['title_vi', 'title_en', 'slug', 'body_vi']; }

    protected function chips(): array
    {
        $chips = [];
        foreach (Post::CATEGORIES as $key => $label) {
            $chips[$key] = [$label, "category = '{$key}'"];
        }
        return $chips + [
            'missing' => ['Thiếu bản dịch', self::missingSql(['title', 'excerpt', 'body'])],
            'draft'   => ['Bản nháp', "status = 'draft'"],
        ];
    }

    protected function rules(): array
    {
        $rules = [
            'title_vi'     => ['rules' => 'required|max:200', 'label' => 'tiêu đề'],
            'title_en'     => ['rules' => 'max:200', 'label' => 'tiêu đề (EN)'],
            'slug'         => ['rules' => 'max:160', 'label' => 'slug'],
            'category'     => ['rules' => 'required|in:' . implode(',', array_keys(Post::CATEGORIES)), 'label' => 'chuyên mục'],
            'status'       => ['rules' => 'required|in:published,draft', 'label' => 'trạng thái'],
            'published_at' => ['rules' => 'max:20', 'label' => 'ngày đăng'],
            'is_featured'  => ['rules' => 'max:1', 'label' => 'nổi bật'],
            'source_url'   => ['rules' => 'max:500', 'label' => 'link bài gốc'],
        ];
        foreach (locales() as $lang) {
            $code = strtoupper($lang);
            if ($lang !== 'vi' && $lang !== 'en') {
                $rules["title_{$lang}"] = ['rules' => 'max:200', 'label' => "tiêu đề ({$code})"];
            }
            $rules["excerpt_{$lang}"] = ['rules' => 'max:400', 'label' => "mô tả ngắn ({$code})"];
            $rules["body_{$lang}"] = ['rules' => 'max:200000', 'label' => "nội dung ({$code})"];
        }
        return $rules;
    }

    protected function transform(array $data, ?array $existing): array
    {
        $id = $existing === null ? null : (int) $existing['id'];
        // Slug luôn bằng tiếng Anh: lấy ô slug, không có thì từ tiêu đề EN.
        $source = $data['slug'] !== '' ? $data['slug'] : ($data['title_en'] !== '' ? $data['title_en'] : '');
        if ($source === '' && $existing === null) {
            throw new RuntimeException('Nhập tiêu đề tiếng Anh hoặc slug tiếng Anh để tạo đường dẫn.');
        }
        $data['slug'] = $source === '' ? (string) $existing['slug'] : Post::uniqueSlug($source, $id);

        $time = $data['published_at'] !== '' ? strtotime($data['published_at']) : false;
        $data['published_at'] = $time !== false ? date('Y-m-d H:i:s', $time) : ($existing['published_at'] ?? date('Y-m-d H:i:s'));
        $data['is_featured'] = $data['is_featured'] === '1' ? 1 : 0;
        if ($data['source_url'] !== '' && !str_starts_with($data['source_url'], 'https://')) {
            throw new RuntimeException('Link bài gốc phải bắt đầu bằng https://');
        }
        $data['source_url'] = $data['source_url'] === '' ? null : $data['source_url'];

        $cover = $this->imageInput('cover', $data['title_vi']);
        $data['cover_path'] = $cover['path'];
        $data['cover_w'] = $cover['w'];
        $data['cover_h'] = $cover['h'];
        return $data;
    }

    protected function formData(): array
    {
        return ['categories' => Post::CATEGORIES];
    }
}
