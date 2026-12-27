<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

use App\Controllers\Admin;
use App\Controllers\BlogController;
use App\Controllers\BrandController;
use App\Controllers\HomeController;
use App\Controllers\IntroController;
use App\Controllers\LeadController;
use App\Controllers\LifeController;
use App\Controllers\LocaleController;
use App\Controllers\SeoController;
use App\Controllers\SolutionController;
use App\Controllers\VideoController;
use App\Middleware\AdminAuthMiddleware;
use App\Middleware\CsrfMiddleware;
use Core\Router;

return static function (Router $router): void {
    // ===== Frontend: mỗi ngôn ngữ một bộ URL riêng =====
    foreach (locales() as $code) {
        $router->get(page_path('home', locale: $code), [HomeController::class, 'index']);
        $router->get(page_path('intro', locale: $code), [IntroController::class, 'index']);
        $router->get(page_path('videos', locale: $code), [VideoController::class, 'index']);
        $router->get(page_path('video', '{slug}', $code), [VideoController::class, 'show']);
        $router->get(page_path('solutions', locale: $code), [SolutionController::class, 'index']);
        $router->get(page_path('solution', '{slug}', $code), [SolutionController::class, 'show']);
        $router->get(page_path('brands', locale: $code), [BrandController::class, 'index']);
        $router->get(page_path('brand', '{slug}', $code), [BrandController::class, 'show']);
        $router->get(page_path('life', locale: $code), [LifeController::class, 'index']);
        $router->get(page_path('blogs', locale: $code), [BlogController::class, 'index']);
        $router->get(page_path('post', '{slug}', $code), [BlogController::class, 'show']);
        $router->get("/{$code}/blog", [LocaleController::class, "blog_{$code}"]);
        $router->get("/{$code}/hpt-life", [LocaleController::class, "life_{$code}"]);
    }

    // Slug tiếng Việt cũ: chuyển 301 sang slug tiếng Anh.
    $router->get('/vi/gioi-thieu', [LocaleController::class, 'intro']);
    $router->get('/vi/thu-vien-video', [LocaleController::class, 'videos']);
    $router->get('/vi/giai-phap', [LocaleController::class, 'solutions']);
    $router->get('/vi/giai-phap/{slug}', [LocaleController::class, 'solution']);
    $router->get('/vi/thuong-hieu', [LocaleController::class, 'brands']);
    $router->get('/vi/thuong-hieu/{slug}', [LocaleController::class, 'brand']);

    // ===== SEO =====
    $router->get('/sitemap.xml', [SeoController::class, 'sitemap']);
    $router->get('/robots.txt', [SeoController::class, 'robots']);

    // ===== Tên miền gốc & URL không có mã ngôn ngữ: chuyển 301 sang bản tiếng Việt =====
    $router->get('/', [LocaleController::class, 'root']);
    $router->get('/gioi-thieu', [LocaleController::class, 'intro']);
    $router->get('/thu-vien-video', [LocaleController::class, 'videos']);
    $router->get('/video/{slug}', [LocaleController::class, 'video']);
    $router->get('/giai-phap', [LocaleController::class, 'solutions']);
    $router->get('/giai-phap/{slug}', [LocaleController::class, 'solution']);
    $router->get('/thuong-hieu', [LocaleController::class, 'brands']);
    $router->get('/thuong-hieu/{slug}', [LocaleController::class, 'brand']);
    $router->get('/about', [LocaleController::class, 'intro']);
    $router->get('/videos', [LocaleController::class, 'videos']);
    $router->get('/solutions', [LocaleController::class, 'solutions']);
    $router->get('/brands', [LocaleController::class, 'brands']);
    $router->get('/hpt-life', [LocaleController::class, 'life_vi']);
    $router->get('/activities', [LocaleController::class, 'life_vi']);
    $router->get('/blogs', [LocaleController::class, 'blog_vi']);
    $router->get('/blog', [LocaleController::class, 'blog_vi']);
    $router->get('/blog/{slug}', [LocaleController::class, 'post']);

    // ===== API AJAX công khai =====
    $router->get('/api/csrf', [LeadController::class, 'token']);
    $router->post('/api/leads', [LeadController::class, 'store'], [CsrfMiddleware::class]);
    $router->post('/api/view', [LeadController::class, 'recordView'], [CsrfMiddleware::class]);

    // ===== Đăng nhập quản trị =====
    $router->get('/admin/login', [Admin\AuthController::class, 'showLogin']);
    $router->post('/admin/login', [Admin\AuthController::class, 'login'], [CsrfMiddleware::class]);

    // ===== Khu vực quản trị (đã đăng nhập) =====
    $auth = [AdminAuthMiddleware::class];
    $write = [AdminAuthMiddleware::class, CsrfMiddleware::class];

    $router->post('/admin/logout', [Admin\AuthController::class, 'logout'], $write);
    $router->get('/admin', [Admin\DashboardController::class, 'index'], $auth);
    $router->get('/admin/search', [Admin\DashboardController::class, 'search'], $auth);
    $router->post('/admin/cache/clear', [Admin\SettingController::class, 'clearCache'], $write);

    $router->get('/admin/leads', [Admin\LeadController::class, 'index'], $auth);
    $router->get('/admin/leads/rows', [Admin\LeadController::class, 'rows'], $auth);
    $router->get('/admin/leads/export', [Admin\LeadController::class, 'export'], $auth);
    $router->post('/admin/leads/{id}', [Admin\LeadController::class, 'update'], $write);
    $router->post('/admin/leads/{id}/delete', [Admin\LeadController::class, 'destroy'], $write);

    $router->get('/admin/sections', [Admin\SectionController::class, 'index'], $auth);
    $router->post('/admin/sections/sort', [Admin\SectionController::class, 'sort'], $write);
    $router->get('/admin/sections/{id}/edit', [Admin\SectionController::class, 'edit'], $auth);
    $router->post('/admin/sections/{id}', [Admin\SectionController::class, 'update'], $write);
    $router->post('/admin/sections/{id}/toggle', [Admin\SectionController::class, 'toggle'], $write);

    foreach ([
        'videos'       => Admin\VideoController::class,
        'solutions'    => Admin\SolutionController::class,
        'brands'       => Admin\BrandController::class,
        'testimonials' => Admin\TestimonialController::class,
        'products'     => Admin\ProductController::class,
        'milestones'   => Admin\MilestoneController::class,
        'moments'      => Admin\MomentController::class,
        'posts'        => Admin\PostController::class,
    ] as $resource => $controller) {
        $router->get("/admin/{$resource}", [$controller, 'index'], $auth);
        $router->get("/admin/{$resource}/create", [$controller, 'create'], $auth);
        $router->post("/admin/{$resource}", [$controller, 'store'], $write);
        $router->get("/admin/{$resource}/{id}/edit", [$controller, 'edit'], $auth);
        $router->post("/admin/{$resource}/{id}", [$controller, 'update'], $write);
        $router->post("/admin/{$resource}/{id}/toggle", [$controller, 'toggle'], $write);
        $router->post("/admin/{$resource}/{id}/delete", [$controller, 'destroy'], $write);
    }

    $router->post('/admin/products/import', [Admin\ProductController::class, 'import'], $write);
    $router->post('/admin/videos/{id}/link', [Admin\VideoController::class, 'link'], $write);

    $router->get('/admin/media', [Admin\MediaController::class, 'index'], $auth);
    $router->get('/admin/media/list', [Admin\MediaController::class, 'list'], $auth);
    $router->post('/admin/media/upload', [Admin\MediaController::class, 'upload'], $write);
    $router->post('/admin/media/{id}', [Admin\MediaController::class, 'update'], $write);
    $router->post('/admin/media/{id}/delete', [Admin\MediaController::class, 'destroy'], $write);

    $router->get('/admin/settings', [Admin\SettingController::class, 'index'], $auth);
    $router->post('/admin/settings', [Admin\SettingController::class, 'update'], $write);
    $router->post('/admin/settings/mail', [Admin\SettingController::class, 'updateMail'], $write);
    $router->post('/admin/settings/mail/test', [Admin\SettingController::class, 'testMail'], $write);
    $router->post('/admin/settings/password', [Admin\SettingController::class, 'password'], $write);
    $router->post('/admin/settings/users', [Admin\SettingController::class, 'storeUser'], $write);
    $router->post('/admin/settings/users/{id}/toggle', [Admin\SettingController::class, 'toggleUser'], $write);
};
