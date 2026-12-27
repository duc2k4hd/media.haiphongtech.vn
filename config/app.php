<?php

declare(strict_types=1);

defined('HPT_APP') or exit;

return [
    'name'           => env('APP_NAME', 'Hải Phòng Tech Media'),
    'env'            => env('APP_ENV', 'production'),
    'debug'          => env_bool('APP_DEBUG', false),
    // Luôn có URL tuyệt đối cho canonical / hreflang / sitemap, không lấy từ Host header.
    'url'            => rtrim((string) env('APP_URL', '') ?: 'https://media.haiphongtech.vn', '/'),
    'timezone'       => 'Asia/Ho_Chi_Minh',
    'default_locale' => 'vi',
    // Phiên bản hiển thị cho người dùng không khớp ngôn ngữ nào (hreflang x-default).
    'x_default'      => 'en',
    'locales'        => [
        'vi' => [
            'html' => 'vi', 'hreflang' => 'vi', 'og' => 'vi_VN', 'label' => 'Tiếng Việt', 'short' => 'VI',
            'paths' => ['intro' => 'about', 'videos' => 'videos', 'video' => 'video', 'solutions' => 'solutions', 'brands' => 'brands', 'life' => 'activities', 'blogs' => 'blogs', 'post' => 'blog'],
        ],
        'en' => [
            'html' => 'en', 'hreflang' => 'en', 'og' => 'en_US', 'label' => 'English', 'short' => 'EN',
            'paths' => ['intro' => 'about', 'videos' => 'videos', 'video' => 'video', 'solutions' => 'solutions', 'brands' => 'brands', 'life' => 'activities', 'blogs' => 'blogs', 'post' => 'blog'],
        ],
        'zh' => [
            'html' => 'zh-Hans', 'hreflang' => 'zh-Hans', 'og' => 'zh_CN', 'label' => '简体中文', 'short' => '中文',
            'paths' => ['intro' => 'about', 'videos' => 'videos', 'video' => 'video', 'solutions' => 'solutions', 'brands' => 'brands', 'life' => 'activities', 'blogs' => 'blogs', 'post' => 'blog'],
        ],
        'ko' => [
            'html' => 'ko', 'hreflang' => 'ko', 'og' => 'ko_KR', 'label' => '한국어', 'short' => 'KO',
            'paths' => ['intro' => 'about', 'videos' => 'videos', 'video' => 'video', 'solutions' => 'solutions', 'brands' => 'brands', 'life' => 'activities', 'blogs' => 'blogs', 'post' => 'blog'],
        ],
    ],
    'cache_enabled'  => env_bool('CACHE_ENABLED', true),
    'cache_ttl'      => max(60, (int) env('CACHE_TTL', '3600')),
    'trust_proxy'    => env_bool('TRUST_PROXY', false),

    'telegram' => [
        'token'   => (string) env('TELEGRAM_BOT_TOKEN', ''),
        'chat_id' => (string) env('TELEGRAM_CHAT_ID', ''),
    ],
    'smtp' => [
        'host'       => (string) env('SMTP_HOST', ''),
        'port'       => (int) env('SMTP_PORT', '587'),
        'username'   => (string) env('SMTP_USERNAME', ''),
        'password'   => (string) env('SMTP_PASSWORD', ''),
        'encryption' => (string) env('SMTP_ENCRYPTION', 'tls'),
        'from'       => (string) env('MAIL_FROM', 'no-reply@haiphongtech.vn'),
        'to'         => (string) env('MAIL_TO', ''),
    ],
];
