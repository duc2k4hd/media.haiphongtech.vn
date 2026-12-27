<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Brand;
use App\Models\Video;
use Core\Cache;
use Core\Controller;
use Core\Request;

defined('HPT_APP') or exit;

/** Thư viện video và trang chi tiết theo từng ngôn ngữ. */
final class VideoController extends Controller
{
    public function index(): void
    {
        $data = Cache::remember('page:videos', static fn (): array => [
            'videos' => Video::published([], 500),
            'brands' => Brand::published(),
        ]);

        $type = Request::query('type');
        $filter = [
            'type'  => in_array($type, ['long', 'short'], true) ? $type : '',
            'brand' => preg_match('/^[a-z0-9-]{1,80}$/', Request::query('brand')) ? Request::query('brand') : '',
            'q'     => mb_substr(Request::query('q'), 0, 60),
        ];

        $this->page('pages/videos', $data + [
            'page'   => 'videos',
            'filter' => $filter,
            'meta'   => [
                'title'       => lang('pages.videos.title') . ' | ' . site_name(),
                'description' => lang('pages.videos.sub'),
                'alternates'  => alternates('videos'),
                'schema_type' => 'CollectionPage',
                'breadcrumbs' => [[lang('nav.videos'), page_path('videos')]],
            ],
        ]);
    }

    public function show(string $slug): void
    {
        $video = Video::publishedBySlug($slug) ?? $this->notFound();
        // Slug của ngôn ngữ khác → 301 về đúng URL của ngôn ngữ đang xem.
        if ($slug !== item_slug($video)) {
            $this->redirect(page_path('video', item_slug($video)), 301);
        }

        // Ưu tiên video cùng hãng, thiếu thì bù video khác (tối đa 2 câu truy vấn).
        $related = $video['brand_id'] !== null
            ? Video::published(['brand_id' => (int) $video['brand_id'], 'exclude' => (int) $video['id']], 4)
            : [];
        if (count($related) < 4) {
            $seen = array_column($related, 'id');
            foreach (Video::published(['exclude' => (int) $video['id']], 8) as $candidate) {
                if (count($related) < 4 && !in_array($candidate['id'], $seen, true)) {
                    $related[] = $candidate;
                }
            }
        }

        $title = tr($video, 'title');
        $description = mb_substr(tr($video, 'description'), 0, 160);
        // VideoObject chỉ khai báo khi video thật sự phát được.
        $source = video_source($video['provider'], $video['video_url']);
        $schema = $source === null ? [] : [array_filter([
            '@type'        => 'VideoObject',
            'name'         => $title,
            'description'  => tr($video, 'description') ?: $title,
            'thumbnailUrl' => $video['poster_path'] ? absolute_url('/' . ltrim((string) $video['poster_path'], '/')) : null,
            'uploadDate'   => date(DATE_ATOM, (int) strtotime((string) $video['created_at'])),
            'embedUrl'     => $source['type'] === 'iframe' ? strtok($source['src'], '?') : null,
            'contentUrl'   => $source['type'] === 'mp4' ? $source['src'] : null,
            'inLanguage'   => locale_info()['hreflang'],
        ])];

        $this->page('pages/video_detail', [
            'page'     => 'video_detail',
            'video'    => $video,
            'related'  => $related,
            'viewType' => 'video',
            'viewId'   => (int) $video['id'],
            'meta'     => [
                'title'       => $title . ' | HPT Media Lab',
                'description' => $description,
                'alternates'  => alternates('video', $video),
                'breadcrumbs' => [[lang('nav.videos'), page_path('videos')], [$title, page_path('video', item_slug($video))]],
                'og_type'     => 'video.other',
                // Chưa có video để phát thì trang quá mỏng, không lập chỉ mục.
                'robots'      => $source === null ? 'noindex, follow' : null,
                'image'       => $video['poster_path'],
                'preload'     => $video['poster_path'],
                'schema'      => $schema,
            ],
        ]);
    }
}
