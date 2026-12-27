<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Moment;

defined('HPT_APP') or exit;

/** Quản lý trang Nhịp sống HPT: dùng chung phần ảnh và video với Mốc theo năm, thêm chuyên mục. */
final class MomentController extends MilestoneController
{
    protected function model(): string { return Moment::class; }
    protected function slug(): string { return 'moments'; }
    protected function title(): string { return 'Nhịp sống HPT'; }

    protected function chips(): array
    {
        $chips = [];
        foreach (Moment::CATEGORIES as $key => $label) {
            $chips[$key] = [$label, "category = '{$key}'"];
        }
        return $chips + [
            'missing' => ['Thiếu bản dịch', self::missingSql(['title', 'text'])],
            'draft'   => ['Bản nháp', "status = 'draft'"],
        ];
    }

    protected function rules(): array
    {
        return parent::rules() + [
            'category' => ['rules' => 'required|in:' . implode(',', array_keys(Moment::CATEGORIES)), 'label' => 'chuyên mục'],
        ];
    }

    protected function formData(): array
    {
        return ['categories' => Moment::CATEGORIES];
    }
}
