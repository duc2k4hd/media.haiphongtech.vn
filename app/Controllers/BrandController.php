<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Brand;
use App\Models\Video;
use Core\Cache;
use Core\Controller;

defined('HPT_APP') or exit;

/** Đối tác hãng: danh sách và trang riêng theo từng ngôn ngữ. */
final class BrandController extends Controller
{
    public function index(): void
    {
        $this->page('pages/brands', [
            'page'   => 'brands',
            'brands' => Cache::remember('page:brands', Brand::published(...)),
            'meta'   => [
                'title'       => lang('pages.brands.title') . ' | ' . brand_name(),
                'description' => lang('pages.brands.sub'),
                'alternates'  => alternates('brands'),
                'schema_type' => 'CollectionPage',
                'breadcrumbs' => [[lang('nav.brands'), page_path('brands')]],
            ],
        ]);
    }

    public function show(string $slug): void
    {
        $brand = Brand::findBy('slug', $slug);
        if ($brand === null || $brand['status'] !== 'published') {
            $this->notFound();
        }
        $this->page('pages/brand_detail', [
            'page'   => 'brand_detail',
            'brand'  => $brand,
            'videos' => Video::published(['brand_id' => (int) $brand['id']], 24),
            'meta'   => [
                'title'       => lang('pages.brand.seo_title', ['brand' => $brand['name']]),
                'description' => mb_substr(tr($brand, 'summary'), 0, 160),
                'alternates'  => alternates('brand', $brand),
                'breadcrumbs' => [[lang('nav.brands'), page_path('brands')], [$brand['name'], page_path('brand', $brand['slug'])]],
            ],
        ]);
    }
}
