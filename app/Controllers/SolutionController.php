<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Solution;
use Core\Cache;
use Core\Controller;

defined('HPT_APP') or exit;

/** Giải pháp: danh sách và chi tiết theo từng ngôn ngữ. */
final class SolutionController extends Controller
{
    public function index(): void
    {
        $this->page('pages/solutions', [
            'page'      => 'solutions',
            'solutions' => Cache::remember('page:solutions', Solution::published(...)),
            'meta'      => [
                'title'       => lang('pages.solutions.title') . ' | ' . brand_name(),
                'description' => lang('pages.solutions.sub'),
                'alternates'  => alternates('solutions'),
                'schema_type' => 'CollectionPage',
                'breadcrumbs' => [[lang('nav.solutions'), page_path('solutions')]],
            ],
        ]);
    }

    public function show(string $slug): void
    {
        $solution = Solution::publishedBySlug($slug) ?? $this->notFound();
        if ($slug !== item_slug($solution)) {
            $this->redirect(page_path('solution', item_slug($solution)), 301);
        }
        $others = array_values(array_filter(
            Cache::remember('page:solutions', Solution::published(...)),
            static fn (array $item): bool => (int) $item['id'] !== (int) $solution['id']
        ));
        $title = tr($solution, 'title');
        $description = mb_substr(tr($solution, 'excerpt'), 0, 160);

        $this->page('pages/solution_detail', [
            'page'     => 'solution_detail',
            'solution' => $solution,
            'others'   => array_slice($others, 0, 3),
            'viewType' => 'solution',
            'viewId'   => (int) $solution['id'],
            'meta'     => [
                'title'       => $title . ' | ' . brand_name(),
                'description' => $description,
                'alternates'  => alternates('solution', $solution),
                'breadcrumbs' => [[lang('nav.solutions'), page_path('solutions')], [$title, page_path('solution', item_slug($solution))]],
                'image'       => $solution['cover_path'],
                'preload'     => $solution['cover_path'],
                'schema'      => [['@type' => 'Service', 'name' => $title, 'description' => $description, 'areaServed' => 'VN']],
            ],
        ]);
    }
}
