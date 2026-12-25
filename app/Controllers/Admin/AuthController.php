<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\ActivityLog;
use Core\Auth;
use Core\Controller;
use Core\Request;

defined('HPT_APP') or exit;

final class AuthController extends Controller
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirect('/admin');
        }
        $this->form();
    }

    public function login(): void
    {
        $email = mb_substr(Request::input('email'), 0, 190);
        $password = Request::raw('password');

        if ($email === '' || $password === '') {
            $this->form('Vui lòng nhập email và mật khẩu.', $email, 422);
            return;
        }
        if (Auth::tooManyAttempts($email)) {
            $this->form('Bạn đã đăng nhập sai quá ' . Auth::MAX_ATTEMPTS . ' lần. Thử lại sau ' . Auth::WINDOW_MINUTES . ' phút.', $email, 429);
            return;
        }
        if (!Auth::attempt($email, $password)) {
            $this->form('Email hoặc mật khẩu không đúng.', $email, 401);
            return;
        }
        ActivityLog::record('login', 'users', Auth::id());
        $this->redirect('/admin');
    }

    public function logout(): void
    {
        ActivityLog::record('logout', 'users', Auth::id());
        Auth::logout();
        $this->redirect('/admin/login');
    }

    private function form(string $error = '', string $email = '', int $status = 200): void
    {
        header('Cache-Control: no-store, private');
        header('X-Robots-Tag: noindex, nofollow');
        $this->view('admin/login', ['error' => $error, 'email' => $email], null, $status);
    }
}
