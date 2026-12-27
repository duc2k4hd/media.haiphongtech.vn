<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Post;
use App\Services\PostFormatter;
use Core\Cache;
use Core\Controller;

defined('HPT_APP') or exit;

/** Blog: /{locale}/blogs và /{locale}/blog/{slug} */
final class BlogController extends Controller
{
    public function index(): void
    {
        $posts = $this->posts();
        $featured = null;
        foreach ($posts as $post) {
            if ((int) $post['is_featured'] === 1) {
                $featured = $post;
                break;
            }
        }
        $featured ??= $posts[0] ?? null;
        $popular = $posts;
        usort($popular, static fn (array $a, array $b): int => (int) $b['views'] <=> (int) $a['views']);

        $this->page('pages/blogs', [
            'page'     => 'blogs',
            'posts'    => $posts,
            'featured' => $featured,
            'popular'  => array_slice($popular, 0, 5),
            'meta'     => [
                'title'       => lang('blog.meta_title'),
                'description' => lang('blog.meta_description'),
                'alternates'  => alternates('blogs'),
                'schema_type' => 'CollectionPage',
                'breadcrumbs' => [[lang('nav.blog'), page_path('blogs')]],
                'preload'     => $featured['cover_path'] ?? null,
                'image'       => $featured['cover_path'] ?? '',
            ],
        ]);
    }

    public function show(string $slug): void
    {
        $post = Post::publishedBySlug($slug) ?? $this->notFound();
        if (!Post::available($post, locale())) {
            $this->redirect(page_path('post', (string) $post['slug'], 'vi'), 302);
        }
        $posts = $this->posts();
        $ids = array_map('intval', array_column($posts, 'id'));
        $at = (int) array_search((int) $post['id'], $ids, true);

        // Bài liên quan: cùng chuyên mục trước, thiếu thì bù bài mới nhất.
        $others = array_values(array_filter($posts, static fn (array $p): bool => (int) $p['id'] !== (int) $post['id']));
        usort($others, static fn (array $a, array $b): int => ($b['category'] === $post['category']) <=> ($a['category'] === $post['category']));

        $title = tr($post, 'title');
        $content = (new PostFormatter())->render(tr($post, 'body'));
        $path = page_path('post', $post['slug']);
        $this->page('pages/blog_detail', [
            'page'     => 'blog_detail',
            'post'     => $post,
            'content'  => $content,
            'minutes'  => self::minutes(mb_strlen((string) $post['body_vi'])),
            'related'  => array_slice($others, 0, 3),
            'newer'    => $at > 0 ? $posts[$at - 1] : null,
            'older'    => $posts[$at + 1] ?? null,
            'viewType' => 'post',
            'viewId'   => (int) $post['id'],
            'meta'     => [
                'title'       => $title . ' | ' . site_name(),
                'description' => mb_substr(tr($post, 'excerpt'), 0, 160),
                'alternates'  => Post::alternatePaths($post),
                'canonical'   => Post::canonicalSource($post),
                'published'   => date(DATE_ATOM, (int) strtotime((string) $post['published_at'])),
                'modified'    => date(DATE_ATOM, (int) strtotime((string) $post['updated_at'])),
                'breadcrumbs' => [[lang('nav.blog'), page_path('blogs')], [$title, $path]],
                'og_type'     => 'article',
                'image'       => $post['cover_path'],
                'preload'     => $post['cover_path'],
                'schema'      => [array_filter([
                    '@type'         => 'BlogPosting',
                    'headline'      => $title,
                    'description'   => tr($post, 'excerpt'),
                    'image'         => $post['cover_path'] ? absolute_url('/' . ltrim((string) $post['cover_path'], '/')) : null,
                    'datePublished' => date(DATE_ATOM, (int) strtotime((string) $post['published_at'])),
                    'dateModified'  => date(DATE_ATOM, (int) strtotime((string) $post['updated_at'])),
                    'inLanguage'    => locale_info()['hreflang'],
                    'mainEntityOfPage' => absolute_url($path),
                    'author'        => ['@type' => 'Organization', 'name' => site_name()],
                    'publisher'     => ['@id' => absolute_url('/') . '#organization'],
                ])],
            ],
        ]);
    }

    /** Số phút đọc ước tính từ độ dài bài tiếng Việt. */
    public static function minutes(int $characters): int
    {
        return max(1, (int) ceil($characters / 900));
    }

    /** @return list<array<string, mixed>> */
    private function posts(): array
    {
        $all = Cache::remember('page:blogs', static fn (): array => Post::published());
        return array_values(array_filter($all, static fn (array $post): bool => Post::available($post, locale())));
    }
}
