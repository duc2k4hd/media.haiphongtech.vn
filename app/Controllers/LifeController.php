<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Moment;
use Core\Cache;
use Core\Controller;

defined('HPT_APP') or exit;

/** Trang Hoạt động /{locale}/activities */
final class LifeController extends Controller
{
    /**
     * Trang chỉ toàn ảnh minh họa (assets/images/life) hoặc chưa có ảnh tải lên nào.
     *
     * @param list<array<string, mixed>> $moments
     */
    public static function onlyDemo(array $moments): bool
    {
        foreach ($moments as $moment) {
            foreach (json_array($moment['images_json']) as $image) {
                if (str_starts_with((string) $image['path'], 'uploads/')) {
                    return false;
                }
            }
        }
        return true;
    }

    public function index(): void
    {
        $moments = Cache::remember('page:life', static fn (): array => Moment::published());

        $chapters = [];
        foreach (array_keys(Moment::CATEGORIES) as $category) {
            $items = array_values(array_filter($moments, static fn (array $m): bool => $m['category'] === $category));
            if ($items !== []) {
                $chapters[$category] = $items;
            }
        }

        $photos = [];
        $videos = [];
        foreach ($chapters as $items) {
            foreach ($items as $item) {
                $title = tr($item, 'title');
                $images = json_array($item['images_json']);
                foreach ($images as $image) {
                    $photos[] = $image + ['title' => $title];
                }
                foreach (preg_split('/\R/', (string) $item['video_urls'], -1, PREG_SPLIT_NO_EMPTY) ?: [] as $index => $url) {
                    $videos[] = ['url' => $url, 'title' => $title, 'poster' => $images[$index] ?? $images[0] ?? null];
                }
            }
        }
        // Ảnh đầu trang: lấy xen kẽ các chuyên mục cho đa dạng.
        $hero = [];
        for ($round = 0; count($hero) < 5 && $round < 6; $round++) {
            foreach ($chapters as $items) {
                $image = json_array($items[0]['images_json'])[$round] ?? null;
                if ($image !== null && count($hero) < 5) {
                    $hero[] = $image + ['title' => tr($items[0], 'title')];
                }
            }
        }

        $this->page('pages/life', [
            'page'     => 'life',
            'chapters' => $chapters,
            'photos'   => $photos,
            'videos'   => $videos,
            'hero'     => $hero,
            'meta'     => [
                'title'       => lang('life.meta_title'),
                'description' => lang('life.meta_description'),
                'alternates'  => alternates('life'),
                'schema_type' => 'CollectionPage',
                'breadcrumbs' => [[lang('nav.life'), page_path('life')]],
                'preload'     => $hero[0]['path'] ?? null,
                'image'       => $hero[0]['path'] ?? '',
                // Chưa có ảnh thật thì không cho lập chỉ mục trang toàn ảnh minh họa.
                'robots'      => self::onlyDemo($moments) ? 'noindex, follow' : null,
            ],
        ]);
    }
}
