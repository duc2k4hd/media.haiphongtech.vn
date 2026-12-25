<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Testimonial;

defined('HPT_APP') or exit;

/** Quản lý Đánh giá từ kỹ sư & nhà thầu. */
final class TestimonialController extends ResourceController
{
    protected function model(): string { return Testimonial::class; }
    protected function slug(): string { return 'testimonials'; }
    protected function title(): string { return 'Đánh giá'; }
    protected function searchColumns(): array { return ['author_name', 'company_name', 'quote_vi']; }

    protected function chips(): array
    {
        return [
            'missing' => ['Thiếu bản dịch', self::missingSql(['quote'])],
            'draft'   => ['Bản nháp', "status = 'draft'"],
        ];
    }

    protected function rules(): array
    {
        $rules = [
            'author_name'  => ['rules' => 'required|max:120', 'label' => 'chức danh / người đánh giá'],
            'company_name' => ['rules' => 'max:160', 'label' => 'đơn vị'],
            'quote_vi'     => ['rules' => 'required|max:1000', 'label' => 'nội dung đánh giá'],
            'rating'       => ['rules' => 'required|in:1,2,3,4,5', 'label' => 'số sao'],
            'sort_order'   => ['rules' => 'int', 'label' => 'thứ tự'],
            'status'       => ['rules' => 'required|in:published,draft', 'label' => 'trạng thái'],
        ];
        foreach (locales() as $lang) {
            $code = strtoupper($lang);
            $rules["author_role_{$lang}"] = ['rules' => 'max:160', 'label' => "vai trò ({$code})"];
            if ($lang !== 'vi') {
                $rules["author_name_{$lang}"] = ['rules' => 'max:120', 'label' => "chức danh ({$code})"];
                $rules["company_name_{$lang}"] = ['rules' => 'max:160', 'label' => "đơn vị ({$code})"];
                $rules["quote_{$lang}"] = ['rules' => 'max:1000', 'label' => "nội dung ({$code})"];
            }
        }
        return $rules;
    }

    protected function transform(array $data, ?array $existing): array
    {
        $data['rating'] = (int) $data['rating'];
        $data['sort_order'] = (int) $data['sort_order'];
        return $data;
    }
}
