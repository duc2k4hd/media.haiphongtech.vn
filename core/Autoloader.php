<?php

declare(strict_types=1);

namespace Core;

defined('HPT_APP') or exit;

/** PSR-4 autoloader siêu nhẹ, không cần Composer. */
final class Autoloader
{
    private const PREFIXES = [
        'Core\\' => 'core',
        'App\\'  => 'app',
    ];

    public static function register(string $root): void
    {
        spl_autoload_register(static function (string $class) use ($root): void {
            foreach (self::PREFIXES as $prefix => $directory) {
                if (!str_starts_with($class, $prefix)) {
                    continue;
                }
                $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
                $file = "{$root}/{$directory}/{$relative}.php";
                if (is_file($file)) {
                    require $file;
                }
                return;
            }
        });
    }
}
