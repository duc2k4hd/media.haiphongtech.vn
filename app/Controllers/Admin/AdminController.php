<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\ActivityLog;
use App\Models\Lead;
use App\Models\Media;
use Core\Auth;
use Core\Cache;
use Core\Controller;
use Core\HttpException;
use Core\ImageOptimizer;
use Core\Request;
use Core\Session;
use RuntimeException;

defined('HPT_APP') or exit;

/** Nền chung cho mọi controller khu vực /admin. */
abstract class AdminController extends Controller
{
    /** @param array<string, mixed> $data */
    protected function admin(string $view, array $data = [], int $status = 200): void
    {
        // View nội dung chạy trước layout nên phải nạp hàm giao diện tại đây.
        require_once HPT_ROOT . '/app/Views/admin/partials/fields.php';
        $this->view('admin/' . $view, $data + [
            'user'     => Auth::user(),
            'flash'    => Session::pullFlash(),
            'newLeads' => Lead::count("status = 'new'"),
        ], 'layouts/admin', $status);
    }

    /**
     * Điều kiện SQL "còn thiếu bản dịch": có tiếng Việt nhưng trống ở EN, ZH hoặc KO.
     *
     * @param list<string> $fields tên cột không gồm hậu tố ngôn ngữ
     */
    public static function missingSql(array $fields): string
    {
        $parts = [];
        foreach ($fields as $field) {
            foreach (['en', 'zh', 'ko'] as $lang) {
                $parts[] = "(COALESCE({$field}_vi, '') <> '' AND COALESCE({$field}_{$lang}, '') = '')";
            }
        }
        return '(' . implode(' OR ', $parts) . ')';
    }

    /** Trả JSON cho AJAX, hoặc flash + chuyển trang cho form thường. */
    protected function respond(string $message, string $redirect, bool $ok = true, array $extra = [], int $status = 200): void
    {
        if (Request::wantsJson()) {
            $this->json(['ok' => $ok, 'message' => $message] + $extra, $ok ? $status : ($status === 200 ? 422 : $status));
            return;
        }
        Session::flash($message, $ok ? 'success' : 'error');
        $this->redirect($redirect);
    }

    /** Ghi nhật ký và xóa cache để thay đổi hiển thị ngay ngoài website. */
    protected function changed(string $action, string $table, ?int $id = null, string $detail = '', string ...$cacheTags): void
    {
        ActivityLog::record($action, $table, $id, $detail);
        Cache::flush(...$cacheTags);
    }

    protected function requireAdmin(): void
    {
        if (!Auth::isAdmin()) {
            throw new HttpException(403, 'Chỉ quản trị viên (admin) được thực hiện thao tác này.');
        }
    }

    /**
     * Xử lý ảnh tải lên: tối ưu WebP, ghi vào thư viện media.
     *
     * @param array<string, mixed> $file
     * @return array{id: int, file_path: string, width: int, height: int, file_name: string}
     */
    protected function storeUpload(array $file, string $alt = ''): array
    {
        $result = ImageOptimizer::upload($file, Auth::isAdmin());
        $id = Media::create($result + [
            'alt_vi'      => mb_substr($alt !== '' ? $alt : pathinfo($result['file_name'], PATHINFO_FILENAME), 0, 255),
            'uploaded_by' => Auth::id(),
        ]);
        return $result + ['id' => $id];
    }

    /**
     * Đọc ô chọn ảnh: ưu tiên tệp tải trực tiếp, sau đó ảnh chọn từ thư viện.
     * Kích thước luôn lấy từ CSDL, không tin dữ liệu trình duyệt gửi lên.
     *
     * @return array{path: ?string, w: ?int, h: ?int}
     */
    protected function imageInput(string $field, string $alt = ''): array
    {
        $upload = $_FILES[$field . '_file'] ?? null;
        if (is_array($upload) && (int) ($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $stored = $this->storeUpload($upload, $alt);
            return ['path' => $stored['file_path'], 'w' => $stored['width'], 'h' => $stored['height']];
        }
        $path = Request::input($field);
        if ($path === '') {
            return ['path' => null, 'w' => null, 'h' => null];
        }
        $media = Media::byPaths([$path])[$path] ?? null;
        if ($media === null) {
            throw new RuntimeException('Ảnh đã chọn không còn trong thư viện media.');
        }
        return ['path' => $path, 'w' => (int) $media['width'], 'h' => (int) $media['height']];
    }

    /** Tách textarea mỗi dòng một mục. @return list<string> */
    protected function lines(string $value): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/u', $value) ?: []), static fn (string $l): bool => $l !== ''));
    }
}
