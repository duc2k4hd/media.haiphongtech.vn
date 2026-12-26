<?php

declare(strict_types=1);

namespace Core;

defined('HPT_APP') or exit;

/** Base Model: CRUD chuẩn, phân trang, nạp theo danh sách id. */
abstract class Model
{
    protected const TABLE = '';
    protected const KEY = 'id';
    protected const ORDER = 'id DESC';

    /** @var list<string> Cột được phép ghi hàng loạt. */
    protected const FILLABLE = [];

    public static function db(): Database
    {
        return Database::instance();
    }

    /** @return array<string, mixed>|null */
    public static function find(int|string $id): ?array
    {
        return static::findBy(static::KEY, $id);
    }

    /** @return array<string, mixed>|null */
    public static function findBy(string $column, int|string $value): ?array
    {
        static::assertColumn($column);
        return static::db()->fetch(
            sprintf('SELECT * FROM `%s` WHERE `%s` = :value LIMIT 1', static::TABLE, $column),
            ['value' => $value]
        );
    }

    /** @return list<array<string, mixed>> */
    public static function all(): array
    {
        return static::db()->fetchAll(sprintf('SELECT * FROM `%s` ORDER BY %s', static::TABLE, static::ORDER));
    }

    /**
     * Nạp nhiều bản ghi một lần (WHERE id IN) để tránh N+1.
     *
     * @param list<int> $ids
     * @return array<int, array<string, mixed>>
     */
    public static function whereIn(array $ids): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
        if ($ids === []) {
            return [];
        }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $rows = static::db()->fetchAll(
            sprintf('SELECT * FROM `%s` WHERE `%s` IN (%s)', static::TABLE, static::KEY, $placeholders),
            $ids
        );
        return array_column($rows, null, static::KEY);
    }

    /** @param array<string, mixed> $data */
    public static function create(array $data): int
    {
        return static::db()->insert(static::TABLE, static::onlyFillable($data));
    }

    /** @param array<string, mixed> $data */
    public static function update(int|string $id, array $data): int
    {
        return static::db()->update(static::TABLE, static::onlyFillable($data), static::KEY, $id);
    }

    public static function delete(int|string $id): int
    {
        return static::db()->delete(static::TABLE, static::KEY, $id);
    }

    public static function count(string $where = '1', array $params = []): int
    {
        return (int) static::db()->value(sprintf('SELECT COUNT(*) FROM `%s` WHERE %s', static::TABLE, $where), $params);
    }

    /**
     * Đếm tổng và đếm theo nhiều điều kiện trong một câu truy vấn (cho các chip lọc).
     *
     * @param array<string, string> $conditions khóa => biểu thức SQL cố định trong mã, không lấy từ người dùng
     * @return array<string, int> có thêm khóa "total"
     */
    public static function counts(array $conditions, string $where = '1', array $params = []): array
    {
        $select = ['COUNT(*) AS `total`'];
        foreach ($conditions as $key => $sql) {
            static::assertColumn($key);
            $select[] = "COALESCE(SUM({$sql}), 0) AS `{$key}`";
        }
        $row = static::db()->fetch(sprintf('SELECT %s FROM `%s` WHERE %s', implode(', ', $select), static::TABLE, $where), $params) ?? [];
        return array_map('intval', $row);
    }

    /**
     * @param array<string, mixed> $params
     * @return array{rows: list<array<string, mixed>>, total: int, page: int, pages: int, per_page: int}
     */
    public static function paginate(int $page, int $perPage = 20, string $where = '1', array $params = [], ?string $order = null): array
    {
        $total = static::count($where, $params);
        $pages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $page), $pages);
        $rows = static::db()->fetchAll(
            sprintf(
                'SELECT * FROM `%s` WHERE %s ORDER BY %s LIMIT %d OFFSET %d',
                static::TABLE,
                $where,
                $order ?? static::ORDER,
                $perPage,
                ($page - 1) * $perPage
            ),
            $params
        );
        return ['rows' => $rows, 'total' => $total, 'page' => $page, 'pages' => $pages, 'per_page' => $perPage];
    }

    /** Tạo slug không trùng trong bảng. */
    public static function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = slugify($source) ?: 'muc';
        $slug = $base;
        $index = 2;
        while (true) {
            $row = static::findBy('slug', $slug);
            if ($row === null || (int) $row['id'] === $ignoreId) {
                return $slug;
            }
            $slug = $base . '-' . $index++;
        }
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    protected static function onlyFillable(array $data): array
    {
        return array_intersect_key($data, array_flip(static::FILLABLE));
    }

    protected static function assertColumn(string $column): void
    {
        if (!preg_match('/^[a-z_][a-z0-9_]*$/i', $column)) {
            throw new \InvalidArgumentException("Cột không hợp lệ: {$column}");
        }
    }
}
