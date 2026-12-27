<?php

declare(strict_types=1);

namespace Core;

use App\Middleware\LocaleMiddleware;
use Throwable;

defined('HPT_APP') or exit;

/** Bootstrap ứng dụng: cấu hình, xử lý lỗi, Full-Page Cache và định tuyến. */
final class App
{
    public function run(): void
    {
        Env::load(HPT_ROOT . '/.env');
        date_default_timezone_set((string) Config::get('app.timezone', 'Asia/Ho_Chi_Minh'));
        mb_internal_encoding('UTF-8');
        $this->configureErrors();

        try {
            $this->securityHeaders();
            (new LocaleMiddleware())->handle();
            $this->redirectTrailingSlash();

            // Phục vụ thẳng từ cache: không chạm DB, không mở session.
            if (self::isCacheableRequest()) {
                $cached = Cache::getPage(Request::path(), locale());
                if ($cached !== null) {
                    self::sendHtml($cached, true);
                    return;
                }
            }

            $router = new Router();
            (require HPT_ROOT . '/config/routes.php')($router);
            $router->dispatch(Request::method(), Request::path());
        } catch (HttpException $exception) {
            if ($exception->status === 404 && ($target = $this->movedTo(Request::path())) !== null) {
                header('Location: ' . url($target), true, 301);
                return;
            }
            $this->renderError($exception->status, $exception->getMessage());
        } catch (Throwable $exception) {
            $this->log($exception);
            $this->renderError(500, Config::get('app.debug') ? $exception::class . ': ' . $exception->getMessage() : '');
        }
    }

    private function movedTo(string $path): ?string
    {
        try {
            return \App\Models\Redirect::target($path);
        } catch (Throwable) {
            return null; // Chưa chạy migration thì vẫn trả 404 bình thường.
        }
    }

    /** /vi/gioi-thieu/ → 301 /vi/gioi-thieu để không trùng lặp nội dung. */
    private function redirectTrailingSlash(): void
    {
        $raw = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
        if (!in_array(Request::method(), ['GET', 'HEAD'], true) || !str_ends_with($raw, '/') || Request::path() === '/') {
            return;
        }
        $target = url(implode('/', array_map(rawurlencode(...), explode('/', Request::path()))));
        $query = (string) ($_SERVER['QUERY_STRING'] ?? '');
        header('Location: ' . $target . ($query !== '' ? '?' . $query : ''), true, 301);
        exit;
    }

    /** Chỉ cache GET không query string, không phải admin/API, khách chưa đăng nhập. */
    public static function isCacheableRequest(): bool
    {
        $path = Request::path();
        return in_array(Request::method(), ['GET', 'HEAD'], true)
            && ($_GET === [])
            && !isset($_COOKIE[Session::ADMIN_NAME])
            && preg_match('#^/(admin|api)(/|$)#', $path) !== 1;
    }

    public static function sendHtml(string $html, bool $hit): void
    {
        $etag = '"' . hash('xxh128', $html) . '"';
        header('Content-Type: text/html; charset=UTF-8');
        header('Cache-Control: private, no-cache');
        header('Vary: Accept-Encoding');
        header('ETag: ' . $etag);
        header('X-HPT-Cache: ' . ($hit ? 'HIT' : 'MISS'));
        if (Config::get('app.debug')) {
            header('X-HPT-Queries: ' . Database::queriesRun());
            header('Server-Timing: app;dur=' . number_format((microtime(true) - HPT_START) * 1000, 1, '.', ''));
        }
        // mod_deflate thêm hậu tố "-gzip" vào ETag nên cần bỏ trước khi so sánh.
        $known = str_replace(['-gzip"', '-br"'], '"', (string) ($_SERVER['HTTP_IF_NONE_MATCH'] ?? ''));
        if ($known === $etag) {
            http_response_code(304);
            return;
        }
        echo $html;
    }

    private function securityHeaders(): void
    {
        header_remove('X-Powered-By');
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    }

    private function configureErrors(): void
    {
        error_reporting(E_ALL);
        ini_set('display_errors', Config::get('app.debug') ? '1' : '0');
        ini_set('log_errors', '1');
        ini_set('error_log', HPT_ROOT . '/storage/logs/app.log');
    }

    private function log(Throwable $exception): void
    {
        error_log(sprintf(
            '%s: %s tại %s:%d (%s %s)',
            $exception::class,
            $exception->getMessage(),
            $exception->getFile(),
            $exception->getLine(),
            Request::method(),
            Request::path()
        ));
    }

    private function renderError(int $status, string $message = ''): void
    {
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        http_response_code($status);
        if ($status === 419) {
            // Apache không biết mã 419: thiếu dòng trạng thái đầy đủ sẽ bị đổi thành 500.
            header(($_SERVER['SERVER_PROTOCOL'] ?? 'HTTP/1.1') . ' 419 Page Expired', true, 419);
        }
        $title = lang("error.{$status}.title");
        $description = lang("error.{$status}.text");

        if (Request::wantsJson() || str_starts_with(Request::path(), '/api/')) {
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode(['ok' => false, 'message' => $message !== '' ? $message : $description], JSON_UNESCAPED_UNICODE);
            return;
        }

        header('Content-Type: text/html; charset=UTF-8');
        try {
            echo View::render('pages/404', [
                'status'      => $status,
                'heading'     => $title,
                'description' => $description,
                'detail'      => Config::get('app.debug') ? $message : '',
                'meta'        => ['title' => "{$status} — {$title}", 'description' => $description, 'robots' => 'noindex'],
                'page'        => 'error',
            ]);
        } catch (Throwable $exception) {
            // Khi DB hỏng, layout không dựng được: trả trang tối giản.
            $this->log($exception);
            echo '<!DOCTYPE html><html lang="' . e(locale()) . '"><meta charset="UTF-8">'
                . '<meta name="viewport" content="width=device-width,initial-scale=1">'
                . '<title>' . $status . '</title><body style="font-family:sans-serif;text-align:center;padding:60px 20px;color:#1e293b">'
                . '<h1 style="font-weight:500">' . e($title) . '</h1><p>' . e($description) . '</p>'
                . (Config::get('app.debug') && $message !== '' ? '<pre style="white-space:pre-wrap">' . e($message) . '</pre>' : '')
                . '<p><a href="tel:0866555212">0866 555 212</a></p></body></html>';
        }
    }
}
