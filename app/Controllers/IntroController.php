<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Setting;
use App\Services\IntroDataService;
use Core\Controller;

defined('HPT_APP') or exit;

/** Trang giới thiệu /{locale}/about (vi: /vi/gioi-thieu) */
final class IntroController extends Controller
{
    public function index(): void
    {
        $data = (new IntroDataService())->get();
        $preload = null;
        foreach ($data['sections'] as $section) {
            if ($section['key'] === 'hero') {
                $preload = $section['images']['right']['path'] ?? null;
            }
        }
        $this->page('pages/intro', $data + [
            'page' => 'intro',
            'meta' => [
                'title'       => Setting::localized('seo_intro_title'),
                'description' => Setting::localized('seo_intro_description'),
                'alternates'  => alternates('intro'),
                'schema_type' => 'AboutPage',
                'breadcrumbs' => [[lang('nav.intro'), page_path('intro')]],
                'preload'     => $preload,
            ],
        ]);
    }
}
