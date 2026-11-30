<?php
declare(strict_types=1);

namespace MobiStock\Core\Db;

/**
 * A very small database driver contract.
 *
 * MobiStock targets MySQL through PDO. The WebAssembly PHP build used for local
 * development ships a PDO MySQL driver that cannot open a socket, while its
 * mysqli driver can, so the application talks to this interface and picks a
 * driver once (DB_DRIVER=pdo|mysqli, default pdo).
 *
 * Both drivers take real prepared statements -- no query is ever built by
 * string concatenation, so user input cannot reach the SQL parser.
 */
interface Driver
{
    /**
     * @param  array<int|string, mixed> $params
     * @return list<array<string, mixed>>
     */
    public function select(string $sql, array $params = []): array;

    /** @param array<int|string, mixed> $params */
    public function first(string $sql, array $params = []): ?array;

    /** @param array<int|string, mixed> $params */
    public function scalar(string $sql, array $params = []): mixed;

    /** @param array<int|string, mixed> $params */
    public function execute(string $sql, array $params = []): int;

    /** @param array<int|string, mixed> $params */
    public function insert(string $sql, array $params = []): int;

    public function beginTransaction(): void;

    public function commit(): void;

    public function rollBack(): void;

    public function inTransaction(): bool;

    public function driverName(): string;
}
