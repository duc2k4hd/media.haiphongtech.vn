<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Brand;
use App\Models\Milestone;
use App\Models\PageSection;
use App\Models\Video;
use Core\Cache;

defined('HPT_APP') or exit;

/** Gom toàn bộ dữ liệu trang Giới thiệu bằng 4 câu truy vấn cố định. */
final class IntroDataService
{
    /** @return array<string, mixed> */
    public function get(): array
    {
        $raw = Cache::remember('page:intro', static fn (): array => [
            'sections'  => PageSection::forPage('intro'),
            'brands'    => Brand::featured(),
            'labVideos' => Video::published(['type' => 'long'], 4),
            'milestones' => Milestone::published(),
        ]);
        $raw['sections'] = array_map(PageSection::localize(...), $raw['sections']);
        return $raw;
    }
}
