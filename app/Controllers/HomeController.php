<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Setting;
use App\Services\HomeDataService;
use Core\Controller;

defined('HPT_APP') or exit;

/** Trang chủ /{locale} */
final class HomeController extends Controller
{
    public function index(): void
    {
        $data = (new HomeDataService())->get();
        $preload = null;
        $schema = [];
        foreach ($data['sections'] as $section) {
            if ($section['key'] === 'hero') {
                $preload = $section['images']['main']['path'] ?? null;
            }
            if ($section['key'] === 'faq' && !empty($section['data']['items'])) {
                $schema[] = [
                    '@type'      => 'FAQPage',
                    'inLanguage' => locale_info()['hreflang'],
                    'mainEntity' => array_map(static fn (array $item): array => [
                        '@type'          => 'Question',
                        'name'           => plain($item['question'] ?? ''),
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => plain($item['answer'] ?? '')],
                    ], array_values($section['data']['items'])),
                ];
            }
        }
        $this->page('pages/home', $data + [
            'page' => 'home',
            'meta' => [
                'title'       => Setting::localized('seo_home_title'),
                'description' => Setting::localized('seo_home_description'),
                'alternates'  => alternates('home'),
                'preload'     => $preload,
                'schema'      => $schema,
            ],
        ]);
    }
}
