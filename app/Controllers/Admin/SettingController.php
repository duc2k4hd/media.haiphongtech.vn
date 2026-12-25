<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Setting;
use App\Models\User;
use Core\Auth;
use Core\Cache;
use Core\Request;
use Core\Session;

defined('HPT_APP') or exit;

/** Cài đặt hệ thống, cache, mật khẩu và tài khoản quản trị. */
final class SettingController extends AdminController
{
    /** Khóa được phép sửa, theo nhóm: key => [nhãn, kiểu, có nhập theo 4 ngôn ngữ]. */
    public const FIELDS = [
        'general' => [
            'company_name' => ['Tên pháp lý', 'text', true], 'slogan' => ['Slogan', 'text', true],
            'site_name' => ['Tên website', 'text'], 'tax_code' => ['Mã số thuế', 'text'], 'founded_year' => ['Năm thành lập', 'text'],
            'certification' => ['Chứng nhận', 'text'], 'website' => ['Website chính', 'url'],
        ],
        'contact' => [
            'hotline_primary' => ['Hotline chính', 'tel'], 'hotline_secondary' => ['Hotline phụ', 'tel'],
            'zalo_support' => ['Zalo Kỹ thuật / Bảo hành', 'tel'], 'email_primary' => ['Email chính', 'email'],
            'email_sales' => ['Email kinh doanh', 'email'],
            'address_showroom' => ['Showroom / Kho KD', 'textarea', true], 'address_registered' => ['Địa chỉ ĐKKD', 'textarea', true],
        ],
        'seo' => [
            'seo_home_title' => ['Tiêu đề Trang chủ', 'text', true], 'seo_home_description' => ['Mô tả Trang chủ (mặc định)', 'textarea', true],
            'seo_intro_title' => ['Tiêu đề Giới thiệu', 'text', true], 'seo_intro_description' => ['Mô tả Giới thiệu', 'textarea', true],
            'og_image' => ['Ảnh chia sẻ mạng xã hội (đường dẫn)', 'text'],
        ],
        'social' => [
            'zalo_url' => ['Link Zalo', 'url'], 'facebook_url' => ['Facebook', 'url'],
            'youtube_url' => ['YouTube', 'url'], 'tiktok_url' => ['TikTok', 'url'],
        ],
    ];

    public function index(): void
    {
        $this->admin('settings/index', [
            'title'        => 'Cài đặt hệ thống',
            'values'       => Setting::values(),
            'cacheStats'   => Cache::stats(),
            'cacheEnabled' => Cache::enabled(),
            'users'        => Auth::isAdmin() ? User::all() : [],
        ]);
    }

    public function update(): void
    {
        $this->requireAdmin();
        $input = Request::all();
        foreach (self::FIELDS as $group => $fields) {
            foreach ($fields as $name => $field) {
                [$label, $type] = $field;
                $keys = empty($field[2]) ? [$name] : array_map(static fn (string $lang): string => "{$name}_{$lang}", locales());
                foreach ($keys as $key) {
                    if (!array_key_exists($key, $input)) {
                        continue;
                    }
                    $value = mb_substr(Request::input($key), 0, 1000);
                    if ($value !== '' && $type === 'url' && !preg_match('#^https?://#i', $value)) {
                        $this->respond("{$label}: liên kết phải bắt đầu bằng http:// hoặc https://", '/admin/settings', false);
                        return;
                    }
                    Setting::put($key, $value, $group);
                }
            }
        }
        if (array_key_exists('cache_enabled_present', $input)) {
            Cache::setEnabled(($input['cache_enabled'] ?? '') === '1');
        }
        $this->changed('update', 'site_settings');
        $this->respond('Đã lưu cài đặt.', '/admin/settings');
    }

    public function clearCache(): void
    {
        $this->changed('clear_cache', 'cache');
        $back = Request::input('back', '/admin');
        $this->respond('Đã xóa toàn bộ cache.', preg_match('#^/admin[A-Za-z0-9\-_/]*$#', $back) ? $back : '/admin');
    }

    public function password(): void
    {
        $current = Request::raw('current_password');
        $new = Request::raw('new_password');
        $confirm = Request::raw('confirm_password');
        $user = User::find((int) Auth::id());

        $error = match (true) {
            $user === null || !password_verify($current, (string) $user['password_hash']) => 'Mật khẩu hiện tại không đúng.',
            mb_strlen($new) < 10 => 'Mật khẩu mới cần tối thiểu 10 ký tự.',
            $new !== $confirm => 'Xác nhận mật khẩu không khớp.',
            $new === $current => 'Mật khẩu mới phải khác mật khẩu cũ.',
            default => null,
        };
        if ($error !== null) {
            $this->respond($error, '/admin/settings', false);
            return;
        }
        User::update((int) $user['id'], ['password_hash' => Auth::hash($new), 'must_change_password' => 0]);
        Session::start();
        session_regenerate_id(true);
        $this->changed('password', 'users', (int) $user['id']);
        $this->respond('Đã đổi mật khẩu.', '/admin/settings');
    }

    public function storeUser(): void
    {
        $this->requireAdmin();
        ['data' => $data, 'errors' => $errors] = $this->validate(Request::all(), [
            'full_name' => ['rules' => 'required|max:120', 'label' => 'họ tên'],
            'email'     => ['rules' => 'required|email|max:190', 'label' => 'email'],
            'role'      => ['rules' => 'required|in:admin,editor', 'label' => 'vai trò'],
            'password'  => ['rules' => 'required|min:10|max:200', 'label' => 'mật khẩu tạm'],
        ]);
        $email = mb_strtolower($data['email']);
        if ($errors === [] && User::findBy('email', $email) !== null) {
            $errors['email'] = 'Email đã tồn tại.';
        }
        if ($errors !== []) {
            $this->respond(implode(' ', $errors), '/admin/settings', false);
            return;
        }
        $id = User::create([
            'full_name' => $data['full_name'], 'email' => $email, 'role' => $data['role'],
            'password_hash' => Auth::hash($data['password']), 'is_active' => 1, 'must_change_password' => 1,
        ]);
        $this->changed('create', 'users', $id, $email);
        $this->respond('Đã tạo tài khoản. Người dùng sẽ phải đổi mật khẩu khi đăng nhập.', '/admin/settings');
    }

    public function toggleUser(int $id): void
    {
        $this->requireAdmin();
        $user = User::find($id) ?? $this->notFound();
        if ($id === Auth::id()) {
            $this->respond('Không thể tự khóa tài khoản của bạn.', '/admin/settings', false);
            return;
        }
        $active = (int) $user['is_active'] === 1 ? 0 : 1;
        User::update($id, ['is_active' => $active]);
        $this->changed('toggle', 'users', $id, (string) $active);
        $this->respond($active ? 'Đã mở khóa tài khoản.' : 'Đã khóa tài khoản.', '/admin/settings', true, ['active' => (bool) $active]);
    }
}
