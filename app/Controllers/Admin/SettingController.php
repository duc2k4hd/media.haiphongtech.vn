<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\ActivityLog;
use App\Models\Setting;
use App\Models\User;
use App\Services\LeadNotificationService;
use App\Services\MailSettings;
use Core\Auth;
use Core\Cache;
use Core\Request;
use Core\Secret;
use Core\Session;
use RuntimeException;

defined('HPT_APP') or exit;

/** Cài đặt hệ thống, email báo giá, cache, mật khẩu và tài khoản quản trị. */
final class SettingController extends AdminController
{
    /** Khóa được phép sửa, theo nhóm: key => [nhãn, kiểu, có nhập theo 4 ngôn ngữ]. */
    public const FIELDS = [
        'general' => [
            'company_name' => ['Tên pháp lý', 'text', true], 'slogan' => ['Slogan', 'text', true],
            'logo_path' => ['Logo đầu trang (nên dùng logo ngang, nền trắng hoặc trong suốt)', 'image'], 'favicon_path' => ['Favicon (ảnh vuông, hiện trên tab trình duyệt)', 'image'],
            'site_name' => ['Tên thương hiệu (đuôi mọi tiêu đề trang)', 'text', true], 'tax_code' => ['Mã số thuế', 'text'], 'founded_year' => ['Năm thành lập', 'text'],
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
        'tracking' => [
            'gtm_id' => ['Mã Google Tag Manager (GTM-XXXXXXX)', 'gtm'],
        ],
        'social' => [
            'zalo_url' => ['Link Zalo', 'url'], 'facebook_url' => ['Facebook', 'url'],
            'youtube_url' => ['YouTube', 'url'], 'tiktok_url' => ['TikTok', 'url'],
        ],
    ];

    public function index(): void
    {
        $mail = null;
        if (Auth::isAdmin()) {
            $mail = MailSettings::current();
            $mail['problem'] = MailSettings::problem($mail);
            $mail['has_password'] = $mail['password'] !== '';
            $mail['last'] = MailSettings::lastResult();
            unset($mail['password']); // Mật khẩu không bao giờ được đưa ra giao diện.
        }
        $this->admin('settings/index', [
            'title'        => 'Cài đặt hệ thống',
            'values'       => Setting::values(),
            'cacheStats'   => Cache::stats(),
            'cacheEnabled' => Cache::enabled(),
            'users'        => Auth::isAdmin() ? User::all() : [],
            'mail'         => $mail,
        ]);
    }

    public function update(): void
    {
        $this->requireAdmin();
        $input = Request::all();
        foreach (self::FIELDS as $group => $fields) {
            foreach ($fields as $name => $field) {
                [$label, $type] = $field;
                if ($type === 'image') {
                    $error = $this->saveBrandImage($name, $group);
                    if ($error !== null) {
                        $this->respond("{$label}: {$error}", '/admin/settings', false);
                        return;
                    }
                    continue;
                }
                $keys = empty($field[2]) ? [$name] : array_map(static fn (string $lang): string => "{$name}_{$lang}", locales());
                foreach ($keys as $key) {
                    if (!array_key_exists($key, $input)) {
                        continue;
                    }
                    $value = mb_substr(Request::input($key), 0, 1000);
                    // Nhận mã GTM hoặc cả đoạn mã dán vào; chỉ lưu đúng mã để không chèn được script lạ.
                    if ($type === 'gtm' && $value !== '') {
                        $value = Request::raw($key);
                        if (preg_match('/GTM-[A-Z0-9]{4,12}(?![A-Z0-9])/i', $value, $match) !== 1) {
                            $this->respond("{$label}: mã không hợp lệ, ví dụ GTM-AB12CD3.", '/admin/settings', false);
                            return;
                        }
                        $value = strtoupper($match[0]);
                    }
                    if ($value !== '' && $type === 'url' && !preg_match('#^https?://#i', $value)) {
                        $this->respond("{$label}: liên kết phải bắt đầu bằng http:// hoặc https://", '/admin/settings', false);
                        return;
                    }
                    // Cột setting_group là ENUM, không có 'tracking': lưu chung nhóm general.
                    Setting::put($key, $value, $group === 'tracking' ? 'general' : $group);
                }
            }
        }
        if (array_key_exists('cache_enabled_present', $input)) {
            Setting::put('seo_blog_canonical', ($input['seo_blog_canonical'] ?? '') === '1' ? '1' : '0', 'seo');
            Cache::setEnabled(($input['cache_enabled'] ?? '') === '1');
        }
        $this->changed('update', 'site_settings');
        $this->respond('Đã lưu cài đặt.', '/admin/settings');
    }

    /** Lưu logo/favicon: tải tệp mới, chọn từ thư viện, hoặc bỏ để dùng ảnh mặc định. */
    private function saveBrandImage(string $name, string $group): ?string
    {
        $upload = $_FILES[$name . '_file'] ?? null;
        $hasUpload = is_array($upload) && (int) ($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
        // Không gửi trường này, hoặc giữ nguyên đường dẫn đang dùng: không đổi gì.
        if (!$hasUpload && (!array_key_exists($name, Request::all()) || Request::input($name) === Setting::get($name))) {
            return null;
        }
        try {
            $image = $this->imageInput($name, 'Hải Phòng Tech');
        } catch (RuntimeException $exception) {
            return $exception->getMessage();
        }
        Setting::put($name, (string) ($image['path'] ?? ''), $group);
        return null;
    }

    public function updateMail(): void
    {
        $this->requireAdmin();
        $error = $this->saveMail();
        if ($error !== null) {
            $this->respond($error, '/admin/settings', false);
            return;
        }
        $this->respond('Đã lưu cấu hình email.', '/admin/settings');
    }

    /** Lưu cấu hình đang nhập rồi gửi thử ngay, trả về đúng lỗi của máy chủ mail nếu có. */
    public function testMail(): void
    {
        $this->requireAdmin();
        $error = $this->saveMail();
        if ($error !== null) {
            $this->respond($error, '/admin/settings', false);
            return;
        }
        set_time_limit(90);
        try {
            $recipients = implode(', ', (new LeadNotificationService())->sendTest());
        } catch (RuntimeException $exception) {
            MailSettings::recordResult(false, 'Gửi thử: ' . $exception->getMessage());
            $this->respond('Đã lưu, nhưng gửi thử thất bại. ' . $exception->getMessage(), '/admin/settings', false, ['mail' => MailSettings::lastResult()]);
            return;
        }
        MailSettings::recordResult(true, "Gửi thử → {$recipients}");
        $this->respond("Đã gửi thư thử tới {$recipients}. Hãy kiểm tra hộp thư (cả mục Spam).", '/admin/settings', true, ['mail' => MailSettings::lastResult()]);
    }

    /** Kiểm tra và lưu form email. Trả về thông báo lỗi, hoặc null nếu đã lưu. */
    private function saveMail(): ?string
    {
        $host = strtolower(trim((string) preg_replace('#^[a-z]+://#i', '', Request::input('mail_host')), " /"));
        $port = filter_var(Request::input('mail_port'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 65535]]);
        $encryption = Request::input('mail_encryption');
        $username = Request::input('mail_username');
        $password = Request::raw('mail_password');
        $from = Request::input('mail_from');
        $fromName = trim((string) preg_replace('/[\x00-\x1F\x7F]+/', ' ', Request::input('mail_from_name')));
        $recipients = MailSettings::addresses(Request::input('mail_to'));
        $isEmail = static fn (string $value): bool => strlen($value) <= 190 && filter_var($value, FILTER_VALIDATE_EMAIL) !== false;

        $error = match (true) {
            preg_match('/^[a-z0-9.\-]{1,190}$/', $host) !== 1 => 'Máy chủ SMTP chỉ gồm chữ, số, dấu chấm và gạch ngang (ví dụ mail.tenmien.vn).',
            $port === false => 'Cổng SMTP phải là số từ 1 đến 65535.',
            !isset(MailSettings::ENCRYPTIONS[$encryption]) => 'Kiểu mã hóa không hợp lệ.',
            mb_strlen($username) > 190 || preg_match('/[\x00-\x1F]/', $username) === 1 => 'Tên đăng nhập SMTP không hợp lệ.',
            strlen($password) > 255 || preg_match('/[\x00-\x1F]/', $password) === 1 => 'Mật khẩu SMTP không hợp lệ.',
            !$isEmail($from) => 'Email gửi không hợp lệ.',
            $recipients === [] || count($recipients) > 10 => 'Nhập từ 1 đến 10 email nhận, cách nhau bằng dấu phẩy.',
            array_filter($recipients, static fn (string $r): bool => !$isEmail($r)) !== [] => 'Có email nhận không hợp lệ.',
            default => null,
        };
        if ($error !== null) {
            return $error;
        }

        $values = [
            'mail_enabled' => Request::input('mail_enabled') === '1' ? '1' : '0',
            'mail_host' => $host, 'mail_port' => (string) $port, 'mail_encryption' => $encryption,
            'mail_username' => $username, 'mail_from' => $from,
            'mail_from_name' => mb_substr($fromName !== '' ? $fromName : 'Hải Phòng Tech Media', 0, 100),
            'mail_to' => implode(', ', $recipients),
        ];
        // Ô mật khẩu để trống nghĩa là giữ mật khẩu đã lưu.
        if ($password !== '') {
            try {
                $values['mail_password'] = Secret::encrypt($password);
            } catch (RuntimeException $exception) {
                return $exception->getMessage();
            }
        }
        foreach ($values as $key => $value) {
            Setting::put($key, $value, MailSettings::GROUP);
        }
        ActivityLog::record('update', 'site_settings', null, 'mail');
        return null;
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
