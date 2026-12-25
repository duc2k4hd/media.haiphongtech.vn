<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Setting;
use Core\Config;

defined('HPT_APP') or exit;

/** Canonical, hreflang và dữ liệu có cấu trúc JSON-LD cho từng phiên bản ngôn ngữ. */
final class SeoService
{
    /**
     * @param array<string, mixed> $meta
     * @return array{canonical: ?string, hreflang: array<string, string>, x_default: ?string, graph: list<array<string, mixed>>}
     */
    public function head(array $meta, string $title, string $description): array
    {
        $alternates = (array) ($meta['alternates'] ?? []);
        $canonical = isset($alternates[locale()]) ? absolute_url((string) $alternates[locale()]) : null;

        $hreflang = [];
        foreach ($alternates as $code => $path) {
            $hreflang[(string) locale_info($code)['hreflang']] = absolute_url((string) $path);
        }
        $default = (string) Config::get('app.x_default', 'en');
        $xDefault = isset($alternates[$default]) ? absolute_url((string) $alternates[$default]) : null;

        $organization = absolute_url('/') . '#organization';
        $website = absolute_url('/') . '#website';
        $graph = [
            $this->organization($organization),
            [
                '@type'      => 'WebSite',
                '@id'        => $website,
                'url'        => absolute_url(page_path('home')),
                'name'       => site_name(),
                'inLanguage' => array_values(array_map(static fn (string $c): string => locale_info($c)['hreflang'], locales())),
                'publisher'  => ['@id' => $organization],
            ],
        ];

        if ($canonical !== null) {
            $page = [
                '@type'       => (string) ($meta['schema_type'] ?? 'WebPage'),
                '@id'         => $canonical . '#webpage',
                'url'         => $canonical,
                'name'        => $title,
                'description' => $description,
                'inLanguage'  => locale_info()['hreflang'],
                'isPartOf'    => ['@id' => $website],
                'about'       => ['@id' => $organization],
            ];
            $crumbs = (array) ($meta['breadcrumbs'] ?? []);
            if ($crumbs !== []) {
                $page['breadcrumb'] = ['@id' => $canonical . '#breadcrumb'];
                $list = [[lang('pages.breadcrumb.home'), page_path('home')], ...$crumbs];
                $graph[] = [
                    '@type'           => 'BreadcrumbList',
                    '@id'             => $canonical . '#breadcrumb',
                    'itemListElement' => array_map(
                        static fn (int $i, array $c): array => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => absolute_url($c[1])],
                        array_keys($list),
                        $list
                    ),
                ];
            }
            $graph[] = $page;
        }

        foreach ((array) ($meta['schema'] ?? []) as $node) {
            if (($node['@type'] ?? '') === 'Service') {
                $node['provider'] = ['@id' => $organization];
            }
            $graph[] = $node;
        }

        return ['canonical' => $canonical, 'hreflang' => $hreflang, 'x_default' => $xDefault, 'graph' => $graph];
    }

    /** @return array<string, mixed> */
    private function organization(string $id): array
    {
        $phone = (string) preg_replace('/\D/', '', Setting::get('hotline_primary', '0866555212'));
        return [
            '@type'         => 'Organization',
            '@id'           => $id,
            'name'          => Setting::localized('company_name', 'Công Ty TNHH Hải Phòng Tech'),
            'alternateName' => ['Hải Phòng Tech', 'Hai Phong Tech'],
            'url'           => Setting::get('website', 'https://haiphongtech.vn'),
            'logo'          => absolute_url('/assets/images/favicon.svg'),
            'taxID'         => Setting::get('tax_code'),
            'foundingDate'  => Setting::get('founded_year'),
            'email'         => Setting::get('email_primary'),
            'telephone'     => '+84' . ltrim($phone, '0'),
            'address'       => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => Setting::localized('address_showroom'),
                'addressLocality' => 'Hai Phong',
                'addressCountry'  => 'VN',
            ],
            'sameAs'        => array_values(array_filter([
                Setting::get('website'), Setting::get('facebook_url'), Setting::get('youtube_url'), Setting::get('tiktok_url'),
            ])),
        ];
    }
}
