<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\ActivityLog;
use Core\Database;
use Core\Request;
use DateTimeImmutable;

defined('HPT_APP') or exit;

final class DashboardController extends AdminController
{
    public function index(): void
    {
        $db = Database::instance();

        // Một câu lấy toàn bộ chỉ số KPI.
        $kpi = $db->fetch(
            "SELECT
                (SELECT COUNT(*) FROM leads WHERE status = 'new' AND created_at >= NOW() - INTERVAL 1 DAY) AS new_leads_24h,
                (SELECT COALESCE(SUM(views), 0) FROM videos) AS video_views,
                (SELECT COUNT(*) FROM solutions WHERE status = 'published') AS solutions,
                (SELECT COUNT(*) FROM brands WHERE status = 'published') AS brands,
                (SELECT COUNT(*) FROM leads) AS leads_total,
                (SELECT COUNT(*) FROM leads WHERE status <> 'new') AS leads_handled"
        ) ?? [];

        // Việc cần làm: một câu đếm cho tất cả.
        $todo = $db->fetch(
            "SELECT
                (SELECT COUNT(*) FROM videos WHERE status = 'published' AND COALESCE(video_url, '') = '') AS video_nolink,
                (SELECT COUNT(*) FROM videos WHERE " . self::missingSql(['title']) . ") AS video_missing,
                (SELECT COUNT(*) FROM solutions WHERE " . self::missingSql(['title', 'excerpt', 'content']) . ") AS solution_missing,
                (SELECT COUNT(*) FROM brands WHERE " . self::missingSql(['summary', 'tagline', 'wall_note']) . ") AS brand_missing,
                (SELECT COUNT(*) FROM testimonials WHERE " . self::missingSql(['quote']) . ") AS testimonial_missing,
                (SELECT COUNT(*) FROM brand_products WHERE " . self::missingSql(['name', 'summary']) . ") AS product_missing,
                (SELECT COUNT(*) FROM page_sections WHERE " . self::missingSql(['title']) . ") AS section_missing,
                (SELECT COUNT(*) FROM videos WHERE status = 'draft') AS video_draft"
        ) ?? [];

        $start = new DateTimeImmutable('today -29 days');
        $from = $start->format('Y-m-d');
        $leadRows = $db->fetchAll('SELECT DATE(created_at) AS d, COUNT(*) AS n FROM leads WHERE created_at >= :from GROUP BY DATE(created_at)', ['from' => $from]);
        $viewRows = $db->fetchAll('SELECT stat_date AS d, SUM(total) AS n FROM daily_stats WHERE stat_date >= :from GROUP BY stat_date', ['from' => $from]);
        $leadsByDay = array_column($leadRows, 'n', 'd');
        $viewsByDay = array_column($viewRows, 'n', 'd');

        $series = [];
        for ($offset = 0; $offset < 30; $offset++) {
            $day = $start->modify("+{$offset} days");
            $key = $day->format('Y-m-d');
            $series[] = ['label' => $day->format('d/m'), 'leads' => (int) ($leadsByDay[$key] ?? 0), 'views' => (int) ($viewsByDay[$key] ?? 0)];
        }

        $this->admin('dashboard', [
            'title'    => 'Tổng quan',
            'kpi'      => $kpi,
            'todo'     => $todo,
            'series'   => $series,
            'latest'   => $db->fetchAll('SELECT * FROM leads ORDER BY created_at DESC, id DESC LIMIT 7'),
            'activity' => ActivityLog::latest(8),
        ]);
    }

    /** Dữ liệu cho Command Palette (Ctrl/Cmd + K). */
    public function search(): void
    {
        $query = mb_substr(Request::query('q'), 0, 60);
        if (mb_strlen($query) < 2) {
            $this->json(['ok' => true, 'items' => []]);
            return;
        }
        $like = '%' . addcslashes($query, '%_\\') . '%';
        $rows = Database::instance()->fetchAll(
            "(SELECT 'Video' AS kind, id, title_vi AS label FROM videos WHERE title_vi LIKE :a OR product_codes LIKE :b LIMIT 5)
             UNION ALL (SELECT 'Giải pháp', id, title_vi FROM solutions WHERE title_vi LIKE :c LIMIT 4)
             UNION ALL (SELECT 'Hãng', id, name FROM brands WHERE name LIKE :d LIMIT 4)
             UNION ALL (SELECT 'Sản phẩm', id, name_vi FROM brand_products WHERE name_vi LIKE :g OR model_code LIKE :h LIMIT 5)
             UNION ALL (SELECT 'Lead', id, CONCAT(full_name, ' · ', phone) FROM leads WHERE full_name LIKE :e OR phone LIKE :f ORDER BY id DESC LIMIT 5)",
            ['a' => $like, 'b' => $like, 'c' => $like, 'd' => $like, 'e' => $like, 'f' => $like, 'g' => $like, 'h' => $like]
        );
        $paths = ['Video' => 'videos', 'Giải pháp' => 'solutions', 'Hãng' => 'brands', 'Sản phẩm' => 'products'];
        $items = array_map(static fn (array $row): array => [
            'group' => $row['kind'],
            'label' => $row['label'],
            'url'   => isset($paths[$row['kind']])
                ? url('/admin/' . $paths[$row['kind']] . '/' . (int) $row['id'] . '/edit')
                : url('/admin/leads') . '?q=' . rawurlencode(explode(' · ', (string) $row['label'])[0]),
        ], $rows);
        $this->json(['ok' => true, 'items' => $items]);
    }
}
