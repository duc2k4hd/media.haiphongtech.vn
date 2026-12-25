<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Brand;
use App\Models\PageSection;
use App\Models\Solution;
use App\Models\Testimonial;
use App\Models\Video;
use Core\Cache;

defined('HPT_APP') or exit;

/** Gom toàn bộ dữ liệu Trang chủ bằng 5 câu truy vấn cố định (không N+1). */
final class HomeDataService
{
    /** @return array<string, mixed> */
    public function get(): array
    {
        $raw = Cache::remember('page:home', static fn (): array => [
            'sections'     => PageSection::forPage('home'),
            'brands'       => Brand::published(),
            'solutions'    => Solution::published(),
            'shorts'       => Video::published(['type' => 'short'], 12),
            'testimonials' => Testimonial::published(),
        ]);
        $raw['sections'] = array_map(PageSection::localize(...), $raw['sections']);
        return $raw;
    }
}
