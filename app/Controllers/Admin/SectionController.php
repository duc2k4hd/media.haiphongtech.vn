<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Media;
use App\Models\PageSection;
use Core\Database;
use Core\Request;

defined('HPT_APP') or exit;

/** Quản lý nội dung động của Trang chủ và Trang giới thiệu. */
final class SectionController extends AdminController
{
    public const PAGES = ['home' => 'Trang chủ', 'intro' => 'Trang giới thiệu'];

    public function index(): void
    {
        $page = Request::query('page', 'home');
        $page = isset(self::PAGES[$page]) ? $page : 'home';
        $this->admin('sections/index', [
            'title'    => 'Nội dung trang',
            'current'  => $page,
            'sections' => PageSection::forPage($page, false),
        ]);
    }

    public function edit(int $id): void
    {
        $section = PageSection::find($id) ?? $this->notFound();
        $this->admin('sections/edit', [
            'title'   => 'Sửa: ' . $section['admin_label'],
            'section' => $section,
            'payloads' => $this->payloads($section),
            'images'  => json_array($section['images_json']),
        ]);
    }

    public function update(int $id): void
    {
        $section = PageSection::find($id) ?? $this->notFound();
        $input = Request::all();
        $payloads = $this->payloads($section);
        // Cấu trúc hiện có là khuôn mẫu: không cho phép chèn khóa lạ.
        $schema = [];
        foreach ($payloads as $payload) {
            $schema += $payload;
        }

        $images = json_array($section['images_json']);
        $posted = is_array($input['images'] ?? null) ? $input['images'] : [];
        $paths = array_filter(array_map(static fn (string $slot): string => (string) ($posted[$slot] ?? ''), array_keys($images)));
        $media = Media::byPaths(array_values($paths));
        foreach (array_keys($images) as $slot) {
            $path = (string) ($posted[$slot] ?? '');
            if ($path !== '' && isset($media[$path])) {
                $images[$slot] = ['path' => $path, 'w' => (int) $media[$path]['width'], 'h' => (int) $media[$path]['height']];
            }
        }

        $data = [
            'images_json' => $this->encode($images),
            'is_active'   => isset($input['is_active']) ? 1 : 0,
        ];
        foreach ($payloads as $lang => $current) {
            $data["title_{$lang}"] = $this->text($input["title_{$lang}"] ?? '');
            $data["subtitle_{$lang}"] = $this->text($input["subtitle_{$lang}"] ?? '');
            $data["payload_{$lang}"] = $this->encode($this->shape($schema, $input["payload_{$lang}"] ?? [], '', $current));
        }
        PageSection::update($id, $data);
        $this->changed('update', 'page_sections', $id, $section['page_key'] . '/' . $section['section_key'], (string) $section['page_key']);
        $this->respond('Đã lưu và xóa cache trang.', "/admin/sections/{$id}/edit");
    }

    public function toggle(int $id): void
    {
        $section = PageSection::find($id) ?? $this->notFound();
        $active = (int) $section['is_active'] === 1 ? 0 : 1;
        PageSection::update($id, ['is_active' => $active]);
        $this->changed('toggle', 'page_sections', $id, $section['section_key'] . ' = ' . $active, (string) $section['page_key']);
        $this->respond($active ? 'Đã bật section.' : 'Đã ẩn section.', '/admin/sections?page=' . $section['page_key'], true, ['active' => (bool) $active]);
    }

    public function sort(): void
    {
        $page = Request::input('page');
        $ids = Request::all()['ids'] ?? [];
        if (!isset(self::PAGES[$page]) || !is_array($ids) || $ids === []) {
            $this->respond('Dữ liệu sắp xếp không hợp lệ.', '/admin/sections', false);
            return;
        }
        Database::instance()->transaction(static function (Database $db) use ($page, $ids): void {
            foreach (array_values($ids) as $index => $id) {
                $db->run(
                    'UPDATE page_sections SET sort_order = :sort WHERE id = :id AND page_key = :page',
                    ['sort' => ($index + 1) * 10, 'id' => (int) $id, 'page' => $page]
                );
            }
        });
        $this->changed('sort', 'page_sections', null, $page, $page);
        $this->respond('Đã lưu thứ tự hiển thị.', '/admin/sections?page=' . $page);
    }

    private function text(mixed $value): string
    {
        return is_scalar($value) ? mb_substr(trim(str_replace("\r\n", "\n", (string) $value)), 0, 5000) : '';
    }

    /** @param array<string, mixed> $section @return array<string, array<mixed>> payload theo từng ngôn ngữ */
    private function payloads(array $section): array
    {
        $result = [];
        foreach (locales() as $lang) {
            $result[$lang] = json_array($section['payload_' . $lang] ?? '');
        }
        return $result;
    }

    /**
     * Ép dữ liệu gửi lên theo đúng hình dạng của khuôn mẫu.
     * $current: nội dung đang lưu của chính ngôn ngữ đó (giữ lại khi danh sách gửi lên rỗng).
     */
    private function shape(mixed $template, mixed $input, string $key = '', mixed $current = []): mixed
    {
        if (!is_array($template)) {
            // Hậu tố số liệu cần giữ dấu cách đầu, ví dụ " Tháng".
            if ($key === 'suffix') {
                return is_scalar($input) ? mb_substr(rtrim((string) $input), 0, 40) : '';
            }
            return $this->text($input);
        }
        $input = is_array($input) ? $input : [];
        if (array_is_list($template)) {
            $itemTemplate = $template[0] ?? '';
            $result = [];
            foreach (array_slice(array_values($input), 0, 60) as $item) {
                $shaped = $this->shape($itemTemplate, $item, $key);
                if ($shaped !== '' && $shaped !== [] && !(is_array($shaped) && $this->blank($shaped))) {
                    $result[] = $shaped;
                }
            }
            // Không để mất cấu trúc: danh sách rỗng thì giữ nội dung cũ của chính ngôn ngữ này.
            return $result === [] ? (is_array($current) ? $current : []) : $result;
        }
        $result = [];
        foreach ($template as $key => $child) {
            $result[$key] = $this->shape($child, $input[$key] ?? '', (string) $key, is_array($current) ? ($current[$key] ?? []) : []);
        }
        return $result;
    }

    private function blank(array $value): bool
    {
        foreach ($value as $item) {
            if (is_array($item) ? !$this->blank($item) : $item !== '') {
                return false;
            }
        }
        return true;
    }

    private function encode(mixed $value): string
    {
        return json_encode($value === [] ? (object) [] : $value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }
}
