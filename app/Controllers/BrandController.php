<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Brand;
use App\Models\BrandProduct;
use App\Models\Video;
use Core\Cache;
use Core\Controller;

defined('HPT_APP') or exit;

/** Đối tác hãng: danh sách và trang riêng theo từng ngôn ngữ. */
final class BrandController extends Controller
{
    public function index(): void
    {
        $data = Cache::remember('page:brands', static fn (): array => [
            'brands' => Brand::published(),
            'videos' => BrandProduct::videoCounts(),
        ]);
        $this->page('pages/brands', [
            'page'        => 'brands',
            'brands'      => $data['brands'],
            'videoCounts' => $data['videos'],
            'meta'        => [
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
        $products = BrandProduct::forBrand((int) $brand['id']);
        $others = array_values(array_filter(
            Cache::remember('page:brands_all', Brand::published(...)),
            static fn (array $item): bool => (int) $item['id'] !== (int) $brand['id']
        ));
        // Mỗi hãng gợi ý một nhóm khác nhau, không đổi giữa các lần tải (để cache và Google ổn định).
        if (count($others) > 14) {
            $start = (int) $brand['id'] * 7 % count($others);
            $others = array_slice(array_merge($others, $others), $start, 14);
        }
        $images = array_values(array_filter(array_column($products, 'image_path')));

        $this->page('pages/brand_detail', [
            'page'     => 'brand_detail',
            'brand'    => $brand,
            'products' => $products,
            'videos'   => Video::published(['brand_id' => (int) $brand['id']], 24),
            'others'   => $others,
            'meta'     => [
                'title'       => lang('pages.brand.seo_title', ['brand' => $brand['name']]),
                'description' => mb_substr(tr($brand, 'summary'), 0, 160),
                'alternates'  => alternates('brand', $brand),
                'breadcrumbs' => [[lang('nav.brands'), page_path('brands')], [$brand['name'], page_path('brand', $brand['slug'])]],
                'schema_type' => 'CollectionPage',
                'image'       => $images[0] ?? '',
                'schema'      => $products === [] ? [] : [[
                    '@type'           => 'ItemList',
                    'name'            => lang('pages.brand.products', ['brand' => $brand['name']]),
                    'numberOfItems'   => count($products),
                    'itemListElement' => array_map(static fn (int $i, array $product): array => [
                        '@type'    => 'ListItem',
                        'position' => $i + 1,
                        'name'     => tr($product, 'name'),
                    ], array_keys($products), $products),
                ]],
            ],
        ]);
    }
}
