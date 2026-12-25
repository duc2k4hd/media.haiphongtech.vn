<?php

declare(strict_types=1);

namespace Core;

use PDO;
use PDOStatement;
use Throwable;

defined('HPT_APP') or exit;

/** PDO Singleton + các hàm truy vấn tiện dụng. 100% prepared statements. */
final class Database
{
    private static ?self $instance = null;
    private PDO $pdo;

    /** Số câu truy vấn đã chạy trong request (dùng để kiểm tra N+1). */
    public private(set) int $queryCount = 0;

    private function __construct()
    {
        /** @var array{host:string,port:int,database:string,username:string,password:string,charset:string} $config */
        $config = Config::get('database');
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $config['host'],
            $config['port'],
            $config['database'],
            $config['charset']
        );
        $this->pdo = new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        $this->pdo->exec("SET time_zone = '+07:00'");
    }

    public static function instance(): self
    {
        return self::$instance ??= new self();
    }

    public static function queriesRun(): int
    {
        return self::$instance?->queryCount ?? 0;
    }

    /** @param array<int|string, mixed> $params */
    public function run(string $sql, array $params = []): PDOStatement
    {
        $statement = $this->pdo->prepare($sql);
        foreach ($params as $key => $value) {
            $type = match (true) {
                is_int($value)  => PDO::PARAM_INT,
                is_bool($value) => PDO::PARAM_INT,
                $value === null => PDO::PARAM_NULL,
                default         => PDO::PARAM_STR,
            };
            $statement->bindValue(is_int($key) ? $key + 1 : ':' . ltrim($key, ':'), is_bool($value) ? (int) $value : $value, $type);
        }
        $statement->execute();
        $this->queryCount++;
        return $statement;
    }

    /**
     * @param array<int|string, mixed> $params
     * @return list<array<string, mixed>>
     */
    public function fetchAll(string $sql, array $params = []): array
    {
        return $this->run($sql, $params)->fetchAll();
    }

    /**
     * @param array<int|string, mixed> $params
     * @return array<string, mixed>|null
     */
    public function fetch(string $sql, array $params = []): ?array
    {
        $row = $this->run($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    /** @param array<int|string, mixed> $params */
    public function value(string $sql, array $params = []): mixed
    {
        $value = $this->run($sql, $params)->fetchColumn();
        return $value === false ? null : $value;
    }

    /** @param array<string, mixed> $data */
    public function insert(string $table, array $data): int
    {
        $columns = array_keys($data);
        $sql = sprintf(
            'INSERT INTO `%s` (%s) VALUES (%s)',
            $this->identifier($table),
            implode(', ', array_map(fn (string $c): string => '`' . $this->identifier($c) . '`', $columns)),
            implode(', ', array_map(static fn (string $c): string => ':' . $c, $columns))
        );
        $this->run($sql, $data);
        return (int) $this->pdo->lastInsertId();
    }

    /** @param array<string, mixed> $data */
    public function update(string $table, array $data, string $keyColumn, int|string $key): int
    {
        if ($data === []) {
            return 0;
        }
        $sets = implode(', ', array_map(fn (string $c): string => '`' . $this->identifier($c) . '` = :' . $c, array_keys($data)));
        $sql = sprintf('UPDATE `%s` SET %s WHERE `%s` = :pk_value', $this->identifier($table), $sets, $this->identifier($keyColumn));
        return $this->run($sql, $data + ['pk_value' => $key])->rowCount();
    }

    public function delete(string $table, string $keyColumn, int|string $key): int
    {
        $sql = sprintf('DELETE FROM `%s` WHERE `%s` = :pk_value', $this->identifier($table), $this->identifier($keyColumn));
        return $this->run($sql, ['pk_value' => $key])->rowCount();
    }

    public function transaction(callable $callback): mixed
    {
        $this->pdo->beginTransaction();
        try {
            $result = $callback($this);
            $this->pdo->commit();
            return $result;
        } catch (Throwable $exception) {
            $this->pdo->rollBack();
            throw $exception;
        }
    }

    /** Chỉ cho phép tên bảng/cột an toàn. */
    private function identifier(string $name): string
    {
        if (!preg_match('/^[a-z_][a-z0-9_]*$/i', $name)) {
            throw new \InvalidArgumentException("Tên định danh không hợp lệ: {$name}");
        }
        return $name;
    }
}
