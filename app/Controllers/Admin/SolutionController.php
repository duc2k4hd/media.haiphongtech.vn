<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Solution;
use Core\Request;

defined('HPT_APP') or exit;

/** Quản lý Giải pháp. */
final class SolutionController extends ResourceController
{
    protected function model(): string { return Solution::class; }
    protected function slug(): string { return 'solutions'; }
    protected function title(): string { return 'Giải pháp'; }
    protected function searchColumns(): array { return ['title_vi', 'title_en', 'title_zh', 'title_ko', 'excerpt_vi']; }

    protected function chips(): array
    {
        return [
            'missing' => ['Thiếu bản dịch', self::missingSql(['title', 'excerpt', 'content'])],
            'draft'   => ['Bản nháp', "status = 'draft'"],
        ];
    }

    protected function rules(): array
    {
        $rules = [
            'title_vi'     => ['rules' => 'required|max:200', 'label' => 'tiêu đề tiếng Việt'],
            'slug_en'      => ['rules' => 'max:160', 'label' => 'slug quốc tế'],
            'slug'         => ['rules' => 'max:160', 'label' => 'slug'],
            'category_tag' => ['rules' => 'required|in:device,system,machine', 'label' => 'nhóm'],
            'sort_order'   => ['rules' => 'int', 'label' => 'thứ tự'],
            'status'       => ['rules' => 'required|in:published,draft', 'label' => 'trạng thái'],
        ];
        foreach (locales() as $lang) {
            if ($lang !== 'vi') {
                $rules["title_{$lang}"] = ['rules' => 'max:200', 'label' => "tiêu đề ({$lang})"];
            }
            $rules["excerpt_{$lang}"] = ['rules' => 'max:600', 'label' => "mô tả ngắn ({$lang})"];
            $rules["content_{$lang}"] = ['rules' => 'max:50000', 'label' => "nội dung ({$lang})"];
            $rules["tags_{$lang}"] = ['rules' => 'max:300', 'label' => "thẻ ({$lang})"];
            $rules["problem_{$lang}"] = ['rules' => 'max:1000', 'label' => "bài toán ({$lang})"];
            $rules["equipment_{$lang}"] = ['rules' => 'max:3000', 'label' => "thiết bị ({$lang})"];
            $rules["results_{$lang}"] = ['rules' => 'max:3000', 'label' => "kết quả ({$lang})"];
        }
        return $rules;
    }

    protected function transform(array $data, ?array $existing): array
    {
        $cover = $this->imageInput('cover_path', $data['title_vi']);
        $specs = [];
        foreach (locales() as $lang) {
            $specs["tags_{$lang}"] = array_values(array_filter(array_map('trim', explode(',', $data["tags_{$lang}"]))));
            $specs["problem_{$lang}"] = $data["problem_{$lang}"];
            $specs["equipment_{$lang}"] = $this->lines($data["equipment_{$lang}"]);
            $specs["results_{$lang}"] = $this->lines($data["results_{$lang}"]);
        }
        $id = $existing === null ? null : (int) $existing['id'];
        $enSource = $data['slug_en'] !== '' ? $data['slug_en'] : $data['title_en'];
        $texts = [];
        foreach (locales() as $lang) {
            $texts["title_{$lang}"] = $data["title_{$lang}"];
            $texts["excerpt_{$lang}"] = $data["excerpt_{$lang}"];
            $texts["content_{$lang}"] = clean_html($data["content_{$lang}"]);
        }
        return $texts + [
            'slug_en'      => Solution::uniqueEnSlug($enSource, $id),
            'slug'         => Solution::uniqueSlug($data['slug'] !== '' ? $data['slug'] : $data['title_vi'], $id),
            'category_tag' => $data['category_tag'],
            'cover_path'   => $cover['path'],
            'cover_w'      => $cover['w'],
            'cover_h'      => $cover['h'],
            'specs_json'   => json_encode($specs, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            'is_featured'  => Request::input('is_featured') === '1' ? 1 : 0,
            'sort_order'   => (int) $data['sort_order'],
            'status'       => $data['status'],
        ];
    }
}
