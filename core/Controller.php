<?php

declare(strict_types=1);

namespace Core;

defined('HPT_APP') or exit;

/** Base Controller: view, json, redirect, validate. */
abstract class Controller
{
    /** @param array<string, mixed> $data */
    protected function view(string $view, array $data = [], ?string $layout = 'layouts/main', int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: text/html; charset=UTF-8');
        echo View::render($view, $data, $layout);
    }

    /**
     * Render trang công khai và lưu Full-Page Cache cho khách vãng lai.
     *
     * @param array<string, mixed> $data
     */
    protected function page(string $view, array $data = []): void
    {
        $html = View::render($view, $data);
        if (App::isCacheableRequest()) {
            Cache::putPage(Request::path(), locale(), $html);
        }
        App::sendHtml($html, false);
    }

    /** @param array<string, mixed> $payload */
    protected function json(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        header('Cache-Control: no-store');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    }

    protected function redirect(string $path, int $status = 303): never
    {
        header('Location: ' . url($path), true, $status);
        exit;
    }

    protected function notFound(): never
    {
        throw new HttpException(404);
    }

    /**
     * Kiểm tra dữ liệu. Luật: required|max:n|min:n|email|phone|in:a,b|int
     *
     * @param array<string, mixed> $input
     * @param array<string, array{rules: string, label: string}> $schema
     * @return array{data: array<string, string>, errors: array<string, string>}
     */
    protected function validate(array $input, array $schema): array
    {
        $data = [];
        $errors = [];
        foreach ($schema as $field => ['rules' => $rules, 'label' => $label]) {
            $raw = $input[$field] ?? '';
            $value = is_scalar($raw) ? trim((string) $raw) : '';
            $data[$field] = $value;

            foreach (explode('|', $rules) as $rule) {
                [$name, $argument] = array_pad(explode(':', $rule, 2), 2, '');
                if ($name === 'required' && $value === '') {
                    $errors[$field] = lang('validation.required', ['field' => $label]);
                    break;
                }
                if ($value === '') {
                    continue;
                }
                $error = match ($name) {
                    'max'   => mb_strlen($value) > (int) $argument ? lang('validation.max', ['field' => $label, 'max' => $argument]) : null,
                    'min'   => mb_strlen($value) < (int) $argument ? lang('validation.min', ['field' => $label, 'min' => $argument]) : null,
                    'email' => filter_var($value, FILTER_VALIDATE_EMAIL) === false ? lang('validation.email', ['field' => $label]) : null,
                    'phone' => !preg_match('/^\+?[\d\s.\-()]{8,20}$/', $value) || strlen((string) preg_replace('/\D/', '', $value)) < 8
                        ? lang('validation.phone', ['field' => $label]) : null,
                    'in'    => !in_array($value, explode(',', $argument), true) ? lang('validation.in', ['field' => $label]) : null,
                    'int'   => filter_var($value, FILTER_VALIDATE_INT) === false ? lang('validation.int', ['field' => $label]) : null,
                    default => null,
                };
                if ($error !== null) {
                    $errors[$field] = $error;
                    break;
                }
            }
        }
        return ['data' => $data, 'errors' => $errors];
    }
}
