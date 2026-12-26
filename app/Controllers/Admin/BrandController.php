<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Brand;
use App\Models\BrandProduct;
use Core\Request;

defined('HPT_APP') or exit;

/** Quản lý Hãng phân phối. */
final class BrandController extends ResourceController
{
    protected const PER_PAGE = 60;

    protected function model(): string { return Brand::class; }
    protected function slug(): string { return 'brands'; }
    protected function title(): string { return 'Hãng phân phối'; }
    protected function searchColumns(): array { return ['name', 'short_name', 'summary_vi']; }

    protected function indexData(array $rows): array
    {
        return ['productCounts' => BrandProduct::countsByBrand()];
    }

    protected function formData(): array
    {
        return ['productCounts' => BrandProduct::countsByBrand()];
    }

    protected function chips(): array
    {
        return [
            'missing' => ['Thiếu bản dịch', self::missingSql(['summary', 'tagline', 'wall_note'])],
            'draft'   => ['Bản nháp', "status = 'draft'"],
        ];
    }

    protected function rules(): array
    {
        $rules = [
            'name'       => ['rules' => 'required|max:120', 'label' => 'tên hãng'],
            'short_name' => ['rules' => 'max:60', 'label' => 'tên hiển thị trên tường logo'],
            'slug'       => ['rules' => 'max:160', 'label' => 'slug'],
            'catalog_url'   => ['rules' => 'max:255', 'label' => 'link danh mục'],
            'catalog_count' => ['rules' => 'int', 'label' => 'số mã hàng'],
            'sort_order' => ['rules' => 'int', 'label' => 'thứ tự'],
            'status'     => ['rules' => 'required|in:published,draft', 'label' => 'trạng thái'],
        ];
        foreach (locales() as $lang) {
            $rules["tagline_{$lang}"] = ['rules' => 'max:160', 'label' => "nhãn marquee ({$lang})"];
            $rules["wall_note_{$lang}"] = ['rules' => 'max:160', 'label' => "ghi chú tường logo ({$lang})"];
            $rules["summary_{$lang}"] = ['rules' => 'max:2000', 'label' => "giới thiệu ({$lang})"];
            $rules["product_lines_{$lang}"] = ['rules' => 'max:3000', 'label' => "dòng sản phẩm ({$lang})"];
        }
        return $rules;
    }

    protected function transform(array $data, ?array $existing): array
    {
        if ($data['catalog_url'] !== '' && !preg_match('#^https://#i', $data['catalog_url'])) {
            throw new \RuntimeException('Link danh mục phải bắt đầu bằng https://');
        }
        $logo = $this->imageInput('logo_path', $data['name']);
        $encode = fn (string $value): string => json_encode($this->lines($value), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $texts = [];
        foreach (locales() as $lang) {
            foreach (['tagline', 'wall_note', 'summary'] as $field) {
                $texts["{$field}_{$lang}"] = $data["{$field}_{$lang}"];
            }
            $texts["product_lines_{$lang}"] = $encode($data["product_lines_{$lang}"]);
        }
        return $texts + [
            'name'             => $data['name'],
            'short_name'       => $data['short_name'] !== '' ? $data['short_name'] : mb_strtoupper($data['name']),
            'slug'             => Brand::uniqueSlug($data['slug'] !== '' ? $data['slug'] : $data['name'], $existing === null ? null : (int) $existing['id']),
            'catalog_url'      => $data['catalog_url'] ?: null,
            'catalog_count'    => $data['catalog_count'] === '' ? null : (int) $data['catalog_count'],
            'logo_path'        => $logo['path'],
            'logo_w'           => $logo['w'],
            'logo_h'           => $logo['h'],
            'is_featured'      => Request::input('is_featured') === '1' ? 1 : 0,
            'sort_order'       => (int) $data['sort_order'],
            'status'           => $data['status'],
        ];
    }
}
