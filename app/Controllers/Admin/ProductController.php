<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Brand;
use App\Models\BrandProduct;
use App\Services\ProductImportService;
use Core\Request;
use RuntimeException;

defined('HPT_APP') or exit;

/** Quản lý sản phẩm tiêu biểu của các hãng. */
final class ProductController extends ResourceController
{
    protected const PER_PAGE = 30;

    protected function model(): string { return BrandProduct::class; }
    protected function slug(): string { return 'products'; }
    protected function title(): string { return 'Sản phẩm'; }
    protected function searchColumns(): array { return ['name_vi', 'name_en', 'model_code']; }

    protected function scope(): array
    {
        $brand = (int) Request::query('brand');
        return $brand > 0 ? ['brand_id = :brand', ['brand' => $brand], ['brand' => (string) $brand]] : ['1', [], []];
    }

    protected function chips(): array
    {
        return [
            'missing' => ['Thiếu bản dịch', self::missingSql(['name', 'summary'])],
            'noimage' => ['Chưa có ảnh', "COALESCE(image_path, '') = ''"],
            'draft'   => ['Bản nháp', "status = 'draft'"],
        ];
    }

    /** Dán link sản phẩm haiphongtech.vn để tạo nhanh bản nháp. */
    public function import(): void
    {
        $brandId = (int) Request::input('brand_id');
        $back = '/admin/products' . ($brandId > 0 ? '?brand=' . $brandId : '');
        try {
            $result = (new ProductImportService())->import(Request::input('link'), $brandId);
        } catch (RuntimeException $exception) {
            if ($exception instanceof \PDOException) {
                throw $exception;
            }
            $this->respond($exception->getMessage(), $back, false);
            return;
        }
        if (!$result['existed']) {
            $this->changed('import', 'products', $result['id']);
        }
        $this->respond(
            $result['existed'] ? 'Sản phẩm này đã có, đang mở để sửa.' : 'Đã nhập dạng bản nháp. Kiểm tra lại tên rồi chuyển sang Hiển thị.',
            '/admin/products/' . $result['id'] . '/edit'
        );
    }

    protected function rules(): array
    {
        $rules = [
            'brand_id'   => ['rules' => 'required|int', 'label' => 'hãng'],
            'model_code' => ['rules' => 'max:160', 'label' => 'mã sản phẩm'],
            'link_url'   => ['rules' => 'max:500', 'label' => 'link chi tiết'],
            'sort_order' => ['rules' => 'int', 'label' => 'thứ tự'],
            'status'     => ['rules' => 'required|in:published,draft', 'label' => 'trạng thái'],
        ];
        foreach (locales() as $lang) {
            $code = strtoupper($lang);
            $rules["name_{$lang}"] = ['rules' => ($lang === 'vi' ? 'required|' : '') . 'max:255', 'label' => "tên sản phẩm ({$code})"];
            $rules["summary_{$lang}"] = ['rules' => 'max:600', 'label' => "mô tả ngắn ({$code})"];
        }
        return $rules;
    }

    protected function transform(array $data, ?array $existing): array
    {
        if (Brand::find((int) $data['brand_id']) === null) {
            throw new RuntimeException('Hãng đã chọn không tồn tại.');
        }
        $link = $data['link_url'];
        if ($link !== '') {
            if (!preg_match('#^https://#i', $link)) {
                throw new RuntimeException('Link chi tiết phải bắt đầu bằng https://');
            }
            $same = BrandProduct::findBy('link_url', $link);
            if ($same !== null && (int) $same['id'] !== (int) ($existing['id'] ?? 0)) {
                throw new RuntimeException('Link này đã dùng cho sản phẩm khác.');
            }
        }
        $image = $this->imageInput('image_path', $data['name_vi']);
        $record = [
            'brand_id'   => (int) $data['brand_id'],
            'model_code' => $data['model_code'],
            'link_url'   => $link ?: null,
            'image_path' => $image['path'],
            'image_w'    => $image['w'],
            'image_h'    => $image['h'],
            'sort_order' => (int) $data['sort_order'],
            'status'     => $data['status'],
        ];
        foreach (locales() as $lang) {
            $record["name_{$lang}"] = $data["name_{$lang}"];
            $record["summary_{$lang}"] = $data["summary_{$lang}"];
        }
        return $record;
    }

    protected function formData(): array
    {
        return ['brands' => Brand::all(), 'presetBrand' => (int) Request::query('brand')];
    }

    protected function indexData(array $rows): array
    {
        return ['brands' => array_column(Brand::all(), null, 'id'), 'brandId' => (int) Request::query('brand')];
    }
}
