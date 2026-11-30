<?php
declare(strict_types=1);

namespace MobiStock\Core;

use MobiStock\Core\Db\Driver;
use MobiStock\Core\Db\MysqliDriver;
use MobiStock\Core\Db\PdoDriver;

/**
 * Database facade.
 *
 * The application calls static helpers; behind them sits a driver (PDO by
 * default, mysqli when configured). See app/Core/Db/ for the implementations.
 *
 * Security: every query goes through prepared statements. There is no string
 * interpolation of user input into SQL anywhere in this codebase -- the legacy
 * application concatenated $_POST values straight into its SQL.
 */
final class Database
{
    private static ?Driver $driver = null;

    public static function driver(): Driver
    {
        if (self::$driver instanceof Driver) {
            return self::$driver;
        }

        $config = [
            'host'     => (string) Config::get('DB_HOST', '127.0.0.1'),
            'port'     => Config::int('DB_PORT', 3306),
            'name'     => (string) Config::get('DB_NAME', 'mobistock'),
            'user'     => (string) Config::get('DB_USER', 'root'),
            'password' => (string) Config::get('DB_PASSWORD', ''),
            'socket'   => (string) Config::get('DB_SOCKET', ''),
        ];

        $choice = strtolower((string) Config::get('DB_DRIVER', 'pdo'));
        self::$driver = $choice === 'mysqli'
            ? new MysqliDriver($config)
            : new PdoDriver($config);

        return self::$driver;
    }

    /** @param array<int|string, mixed> $params */
    public static function select(string $sql, array $params = []): array
    {
        return self::driver()->select($sql, $params);
    }

    /** @param array<int|string, mixed> $params */
    public static function first(string $sql, array $params = []): ?array
    {
        return self::driver()->first($sql, $params);
    }

    /** @param array<int|string, mixed> $params */
    public static function scalar(string $sql, array $params = []): mixed
    {
        return self::driver()->scalar($sql, $params);
    }

    /** @param array<int|string, mixed> $params */
    public static function execute(string $sql, array $params = []): int
    {
        return self::driver()->execute($sql, $params);
    }

    /** @param array<int|string, mixed> $params */
    public static function insert(string $sql, array $params = []): int
    {
        return self::driver()->insert($sql, $params);
    }

    /**
     * Run a closure inside a transaction, rolling back on any exception.
     *
     * @template T
     * @param  callable():T $work
     * @return T
     */
    public static function transaction(callable $work): mixed
    {
        $driver = self::driver();
        $driver->beginTransaction();
        try {
            $result = $work();
            $driver->commit();
            return $result;
        } catch (\Throwable $e) {
            $driver->rollBack();
            throw $e;
        }
    }

    public static function inTransaction(): bool
    {
        return self::driver()->inTransaction();
    }

    public static function driverName(): string
    {
        return self::driver()->driverName();
    }

    /** Used by the installer and tests. */
    public static function reset(): void
    {
        self::$driver = null;
    }
}
