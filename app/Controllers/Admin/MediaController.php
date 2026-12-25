<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Media;
use Core\Database;
use Core\Request;
use RuntimeException;

defined('HPT_APP') or exit;

/** Thư viện Media: upload kéo-thả, tự chuyển WebP, chọn ảnh cho form. */
final class MediaController extends AdminController
{
    private const PER_PAGE = 24;

    public function index(): void
    {
        $this->admin('media/index', [
            'title'  => 'Thư viện Media',
            'result' => Media::paginate((int) Request::query('page', '1'), self::PER_PAGE),
        ]);
    }

    /** JSON cho hộp chọn ảnh. */
    public function list(): void
    {
        $result = Media::paginate((int) Request::query('page', '1'), self::PER_PAGE);
        $this->json([
            'ok'    => true,
            'page'  => $result['page'],
            'pages' => $result['pages'],
            'items' => array_map([$this, 'present'], $result['rows']),
        ]);
    }

    public function upload(): void
    {
        $files = $_FILES['files'] ?? null;
        if (!is_array($files) || !is_array($files['name'] ?? null)) {
            $this->respond('Chưa chọn tệp hoặc tệp vượt quá giới hạn máy chủ.', '/admin/media', false);
            return;
        }
        $items = [];
        $errors = [];
        foreach (array_slice(array_keys($files['name']), 0, 20) as $index) {
            $file = [];
            foreach (['name', 'tmp_name', 'error', 'size'] as $key) {
                $file[$key] = $files[$key][$index];
            }
            try {
                $stored = $this->storeUpload($file);
                $items[] = $this->present($stored);
            } catch (RuntimeException $exception) {
                if ($exception instanceof \PDOException) {
                    throw $exception;
                }
                $errors[] = $file['name'] . ': ' . $exception->getMessage();
            }
        }
        if ($items !== []) {
            $this->changed('upload', 'media_library', null, count($items) . ' tệp');
        }
        $message = $items === [] ? implode(' ', $errors) : 'Đã tải lên ' . count($items) . ' ảnh.' . ($errors ? ' Lỗi: ' . implode(' ', $errors) : '');
        $this->respond($message, '/admin/media', $items !== [], ['items' => $items]);
    }

    public function update(int $id): void
    {
        Media::find($id) ?? $this->notFound();
        Media::update($id, [
            'alt_vi' => mb_substr(Request::input('alt_vi'), 0, 255),
            'alt_en' => mb_substr(Request::input('alt_en'), 0, 255),
        ]);
        $this->changed('update', 'media_library', $id);
        $this->respond('Đã lưu mô tả ảnh.', '/admin/media');
    }

    public function destroy(int $id): void
    {
        $media = Media::find($id) ?? $this->notFound();
        $path = (string) $media['file_path'];

        if (!str_starts_with($path, 'uploads/')) {
            $this->respond('Ảnh mặc định của hệ thống không thể xóa.', '/admin/media', false);
            return;
        }
        $used = (int) Database::instance()->value(
            'SELECT (SELECT COUNT(*) FROM videos WHERE poster_path = :a)
                  + (SELECT COUNT(*) FROM solutions WHERE cover_path = :b)
                  + (SELECT COUNT(*) FROM brands WHERE logo_path = :c)
                  + (SELECT COUNT(*) FROM page_sections WHERE images_json LIKE :d)',
            ['a' => $path, 'b' => $path, 'c' => $path, 'd' => '%' . basename($path) . '%']
        );
        if ($used > 0) {
            $this->respond("Ảnh đang được dùng ở {$used} nơi, hãy thay ảnh ở đó trước khi xóa.", '/admin/media', false, [], 409);
            return;
        }

        // Chỉ xóa tệp thật sự nằm trong thư mục uploads/.
        $root = realpath(HPT_ROOT . '/uploads');
        $file = realpath(HPT_ROOT . '/' . $path);
        if ($root !== false && $file !== false && str_starts_with($file, $root . DIRECTORY_SEPARATOR) && is_file($file)) {
            unlink($file);
        }
        Media::delete($id);
        $this->changed('delete', 'media_library', $id, $path);
        $this->respond('Đã xóa ảnh.', '/admin/media');
    }

    /** @param array<string, mixed> $row @return array<string, mixed> */
    private function present(array $row): array
    {
        return [
            'id'     => (int) $row['id'],
            'name'   => $row['file_name'],
            'path'   => $row['file_path'],
            'url'    => media_url($row['file_path']),
            'width'  => (int) $row['width'],
            'height' => (int) $row['height'],
            'size'   => format_bytes((int) $row['file_size']),
        ];
    }
}
