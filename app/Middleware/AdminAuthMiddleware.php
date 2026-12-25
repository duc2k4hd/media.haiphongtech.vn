<?php

declare(strict_types=1);

namespace App\Middleware;

use Core\Auth;
use Core\HttpException;
use Core\Request;
use Core\Session;

defined('HPT_APP') or exit;

/** Chỉ cho người đã đăng nhập vào /admin; buộc đổi mật khẩu mặc định. */
final class AdminAuthMiddleware
{
    public function handle(): void
    {
        header('Cache-Control: no-store, private');
        header('X-Robots-Tag: noindex, nofollow');

        $user = Auth::user();
        if ($user === null) {
            if (Request::wantsJson()) {
                throw new HttpException(401, 'Phiên đăng nhập đã hết hạn.');
            }
            header('Location: ' . url('/admin/login'), true, 303);
            exit;
        }

        $allowed = in_array(Request::path(), ['/admin/settings/password', '/admin/logout'], true)
            || (Request::method() === 'GET' && Request::path() === '/admin/settings');
        if ((int) $user['must_change_password'] === 1 && !$allowed) {
            if (Request::wantsJson()) {
                throw new HttpException(403, 'Vui lòng đổi mật khẩu mặc định trước.');
            }
            Session::flash('Hãy đổi mật khẩu mặc định trước khi tiếp tục.', 'warning');
            header('Location: ' . url('/admin/settings') . '#account', true, 303);
            exit;
        }
    }
}
