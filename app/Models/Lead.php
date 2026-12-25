<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;

defined('HPT_APP') or exit;

/** Yêu cầu tư vấn & báo giá 24h. */
final class Lead extends Model
{
    protected const TABLE = 'leads';
    protected const ORDER = 'created_at DESC, id DESC';
    protected const FILLABLE = [
        'full_name', 'phone', 'email', 'company', 'service_interest', 'product_code', 'message',
        'source_page', 'source_channel', 'status', 'internal_note', 'ip_address', 'locale',
    ];

    public const STATUSES = [
        'new' => 'Lead mới', 'contacted' => 'Đã liên hệ', 'quoted' => 'Đã báo giá',
        'won' => 'Chốt đơn', 'archived' => 'Lưu trữ',
    ];
    public const CHANNELS = ['form' => 'Form báo giá', 'assistant' => 'Trợ lý HPT', 'video_cta' => 'Video CTA'];

    /** Số lead theo từng trạng thái (cho các chip lọc). @return array<string, int> */
    public static function statusCounts(): array
    {
        $conditions = [];
        foreach (array_keys(self::STATUSES) as $status) {
            $conditions[$status] = "status = '{$status}'";
        }
        return self::counts($conditions);
    }

    /**
     * Điều kiện lọc dùng chung cho danh sách và xuất CSV.
     *
     * @param array{status?: string, channel?: string, from?: string, to?: string, q?: string} $filter
     * @return array{0: string, 1: array<string, string>}
     */
    public static function where(array $filter): array
    {
        $where = ['1'];
        $params = [];
        if (isset(self::STATUSES[$filter['status'] ?? ''])) {
            $where[] = 'status = :status';
            $params['status'] = $filter['status'];
        }
        if (isset(self::CHANNELS[$filter['channel'] ?? ''])) {
            $where[] = 'source_channel = :channel';
            $params['channel'] = $filter['channel'];
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $filter['from'] ?? '')) {
            $where[] = 'created_at >= :date_from';
            $params['date_from'] = $filter['from'] . ' 00:00:00';
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $filter['to'] ?? '')) {
            $where[] = 'created_at <= :date_to';
            $params['date_to'] = $filter['to'] . ' 23:59:59';
        }
        if (($filter['q'] ?? '') !== '') {
            $like = '%' . addcslashes($filter['q'], '%_\\') . '%';
            $columns = ['full_name', 'phone', 'email', 'company', 'product_code', 'message'];
            $parts = [];
            foreach ($columns as $index => $column) {
                $parts[] = "{$column} LIKE :q{$index}";
                $params["q{$index}"] = $like;
            }
            $where[] = '(' . implode(' OR ', $parts) . ')';
        }
        return [implode(' AND ', $where), $params];
    }

    public static function recentFromIp(string $ip, int $minutes = 10): int
    {
        return self::count('ip_address = :ip AND created_at > (NOW() - INTERVAL ' . max(1, $minutes) . ' MINUTE)', ['ip' => $ip]);
    }
}
