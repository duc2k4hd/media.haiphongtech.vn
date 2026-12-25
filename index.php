<?php

/**
 * Hải Phòng Tech Media — Front Controller duy nhất.
 * Mọi request (trừ file tĩnh trong /assets và /uploads) đều đi qua file này.
 */

declare(strict_types=1);

define('HPT_APP', true);
define('HPT_ROOT', __DIR__);
define('HPT_START', microtime(true));

// PHP built-in server (php -S 127.0.0.1:8000 index.php): tự phục vụ file tĩnh.
if (PHP_SAPI === 'cli-server') {
    $requested = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
    $real = realpath(__DIR__ . $requested);
    if ($real !== false && is_file($real) && !preg_match('/\.(php\d?|phtml|phar|htaccess)$/i', $real)) {
        foreach (['assets', 'uploads'] as $publicDir) {
            $base = realpath(__DIR__ . DIRECTORY_SEPARATOR . $publicDir);
            if ($base !== false && str_starts_with($real, $base . DIRECTORY_SEPARATOR)) {
                return false;
            }
        }
    }
    if ($requested === '/favicon.ico') {
        http_response_code(204);
        exit;
    }
}

require HPT_ROOT . '/core/Autoloader.php';
Core\Autoloader::register(HPT_ROOT);
require HPT_ROOT . '/core/Helpers.php';

(new Core\App())->run();
