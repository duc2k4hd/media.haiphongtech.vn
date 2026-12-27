<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Solution;
use App\Models\Video;
use Core\Controller;

defined('HPT_APP') or exit;

/** Chuyển hướng 301 từ tên miền gốc và các URL không có mã ngôn ngữ. */
final class LocaleController extends Controller
{
    public function root(): void
    {
        $this->permanent(page_path('home', locale: 'vi'));
    }

    public function intro(): void
    {
        $this->permanent(page_path('intro', locale: 'vi'));
    }

    public function videos(): void
    {
        $this->permanent(page_path('videos', locale: 'vi'));
    }

    public function video(string $slug): void
    {
        $video = Video::publishedBySlug($slug) ?? $this->notFound();
        $this->permanent(page_path('video', item_slug($video, 'vi'), 'vi'));
    }

    public function solutions(): void
    {
        $this->permanent(page_path('solutions', locale: 'vi'));
    }

    public function solution(string $slug): void
    {
        $solution = Solution::publishedBySlug($slug) ?? $this->notFound();
        $this->permanent(page_path('solution', item_slug($solution, 'vi'), 'vi'));
    }

    public function brands(): void
    {
        $this->permanent(page_path('brands', locale: 'vi'));
    }

    public function brand(string $slug): void
    {
        $this->permanent(page_path('brand', $slug, 'vi'));
    }

    /** /activities và slug cũ hpt-life: chuyển về trang Hoạt động. */
    public function life_vi(): void
    {
        $this->permanent(page_path('life', locale: 'vi'));
    }

    public function life_en(): void
    {
        $this->permanent(page_path('life', locale: 'en'));
    }

    public function life_zh(): void
    {
        $this->permanent(page_path('life', locale: 'zh'));
    }

    public function life_ko(): void
    {
        $this->permanent(page_path('life', locale: 'ko'));
    }

    public function blog_vi(): void
    {
        $this->permanent(page_path('blogs', locale: 'vi'));
    }

    public function blog_en(): void
    {
        $this->permanent(page_path('blogs', locale: 'en'));
    }

    public function blog_zh(): void
    {
        $this->permanent(page_path('blogs', locale: 'zh'));
    }

    public function blog_ko(): void
    {
        $this->permanent(page_path('blogs', locale: 'ko'));
    }

    public function post(string $slug): void
    {
        $this->permanent(page_path('post', $slug, 'vi'));
    }

    private function permanent(string $path): never
    {
        header('Cache-Control: public, max-age=3600');
        $this->redirect($path, 301);
    }
}
