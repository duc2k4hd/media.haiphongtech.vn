<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Brand;
use App\Models\Moment;
use App\Models\Post;
use App\Models\Solution;
use App\Models\Video;
use Core\Cache;
use Core\Controller;

defined('HPT_APP') or exit;

/** sitemap.xml (URL của cả 4 ngôn ngữ) và robots.txt. */
final class SeoController extends Controller
{
    public function sitemap(): void
    {
        $xml = Cache::remember('sitemap', fn (): string => $this->build());
        header('Content-Type: application/xml; charset=UTF-8');
        header('Cache-Control: public, max-age=3600');
        echo $xml;
    }

    public function robots(): void
    {
        header('Content-Type: text/plain; charset=UTF-8');
        header('Cache-Control: public, max-age=3600');
        echo "User-agent: *\n",
            "Disallow: ", url('/admin'), "\n",
            "Disallow: ", url('/api/'), "\n",
            "Allow: /\n\n",
            "Sitemap: ", absolute_url('/sitemap.xml'), "\n";
    }

    private function build(): string
    {
        $entries = [];
        $pages = ['home', 'intro', 'videos', 'solutions', 'brands', 'blogs'];
        if (!LifeController::onlyDemo(Moment::published())) {
            $pages[] = 'life';
        }
        foreach ($pages as $page) {
            $entries[] = [alternates($page), null];
        }
        foreach (Video::published([], 5000) as $video) {
            if ((string) $video['video_url'] === '') {
                continue;
            }
            $entries[] = [alternates('video', $video), $video['updated_at'] ?? $video['created_at']];
        }
        foreach (Solution::published() as $solution) {
            $entries[] = [alternates('solution', $solution), $solution['updated_at'] ?? null];
        }
        foreach (Post::published() as $post) {
            if (Post::canonicalSource($post) !== null) {
                continue;
            }
            $entries[] = [Post::alternatePaths($post), $post['updated_at']];
        }
        foreach (Brand::published() as $brand) {
            $entries[] = [alternates('brand', $brand), $brand['updated_at'] ?? null];
        }

        // hreflang khai báo trong <head> từng trang (SeoService). Không lặp lại bằng xhtml:link ở đây:
        // namespace XHTML khiến trình duyệt hiển thị sitemap thành chữ thô thay vì cây XML.
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($entries as [$alternates, $modified]) {
            foreach ($alternates as $path) {
                $xml .= "  <url>\n    <loc>" . e(absolute_url($path)) . "</loc>\n"
                    . ($modified ? '    <lastmod>' . date('Y-m-d', (int) strtotime((string) $modified)) . "</lastmod>\n" : '')
                    . "  </url>\n";
            }
        }
        return $xml . '</urlset>' . "\n";
    }
}
