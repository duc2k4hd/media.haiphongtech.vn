<?php

declare(strict_types=1);

namespace Core;

defined('HPT_APP') or exit;

/** Router GET/POST với tham số động {slug}, {id}, {code} và middleware. */
final class Router
{
    /** @var list<array{method: string, regex: string, handler: array{class-string, string}, middleware: list<class-string>}> */
    private array $routes = [];

    private const PATTERNS = [
        'id'   => '\d{1,18}',
        'slug' => '[a-z0-9]+(?:-[a-z0-9]+)*',
        'code' => '[a-z]{2}',
    ];

    /**
     * @param array{class-string, string} $handler
     * @param list<class-string> $middleware
     */
    public function get(string $pattern, array $handler, array $middleware = []): void
    {
        $this->add('GET', $pattern, $handler, $middleware);
    }

    /**
     * @param array{class-string, string} $handler
     * @param list<class-string> $middleware
     */
    public function post(string $pattern, array $handler, array $middleware = []): void
    {
        $this->add('POST', $pattern, $handler, $middleware);
    }

    /**
     * @param array{class-string, string} $handler
     * @param list<class-string> $middleware
     */
    private function add(string $method, string $pattern, array $handler, array $middleware): void
    {
        $regex = preg_replace_callback(
            '/\{([a-z_]+)\}/',
            static fn (array $m): string => sprintf('(?P<%s>%s)', $m[1], self::PATTERNS[$m[1]] ?? '[^/]+'),
            $pattern
        );
        $this->routes[] = ['method' => $method, 'regex' => "#^{$regex}$#", 'handler' => $handler, 'middleware' => $middleware];
    }

    public function dispatch(string $method, string $path): void
    {
        $method = $method === 'HEAD' ? 'GET' : $method;
        $allowed = [];

        foreach ($this->routes as $route) {
            if (!preg_match($route['regex'], $path, $matches)) {
                continue;
            }
            if ($route['method'] !== $method) {
                $allowed[] = $route['method'];
                continue;
            }
            foreach ($route['middleware'] as $middleware) {
                (new $middleware())->handle();
            }
            $parameters = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            if (isset($parameters['id'])) {
                $parameters['id'] = (int) $parameters['id'];
            }
            [$class, $action] = $route['handler'];
            (new $class())->{$action}(...$parameters);
            return;
        }

        if ($allowed !== []) {
            header('Allow: ' . implode(', ', array_unique($allowed)));
            throw new HttpException(405);
        }
        throw new HttpException(404);
    }
}
