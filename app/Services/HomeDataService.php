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

/** Gom toàn bộ dữ liệu Trang chủ bằng số câu truy vấn cố định (không N+1). */
final class HomeDataService
{
    /** @return array<string, mixed> */
    public function get(): array
    {
        $raw = Cache::remember('page:home', static function (): array {
            // 12 video ngắn đầu cho dải trượt, phần còn lại cho thư viện video.
            $shorts = Video::published(['type' => 'short'], 24);
            return [
            'sections'     => PageSection::forPage('home'),
            'brands'       => Brand::featured(),
            'solutions'    => Solution::published(),
            'shorts'       => array_slice($shorts, 0, 12),
            'moreShorts'   => array_slice($shorts, 12),
            // Chỉ video dài đã có đường dẫn mới lên Trang chủ.
            'longVideos'   => array_values(array_filter(Video::published(['type' => 'long'], 4), static fn (array $v): bool => (string) $v['video_url'] !== '')),
            'testimonials' => Testimonial::published(),
            'allBrands'    => Brand::published(),
            'productGroups' => (new ProductShowcaseService())->groups(),
            ];
        });
        $raw['sections'] = array_map(PageSection::localize(...), $raw['sections']);
        return $raw;
    }
}
