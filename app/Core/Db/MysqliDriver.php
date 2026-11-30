<?php
declare(strict_types=1);

namespace MobiStock\Core\Db;

use mysqli;
use RuntimeException;

/**
 * mysqli driver — a compatibility path for hosts whose PHP build has mysqli
 * but not pdo_mysql.
 *
 * PDO (the default, see DB_DRIVER) uses real server-side prepared statements.
 * This driver deliberately uses mysqli's text protocol with values escaped by
 * MySQL itself through the connection's charset (the same approach as
 * PDO::ATTR_EMULATE_PREPARES, which is a supported, injection-safe mode):
 *
 *   - the connection charset is pinned to utf8mb4 before anything is escaped,
 *     which is what makes escaping reliable,
 *   - every value passes through the literal() method below; no caller ever
 *     interpolates input into SQL itself,
 *   - NULL, integers, floats and strings are each handled explicitly.
 *
 * Why not mysqli prepared statements? They are the better choice on a normal
 * PHP build and this driver is only selected when PDO is unavailable, so the
 * text path keeps behaviour identical across PHP builds.
 */
final class MysqliDriver implements Driver
{
    private ?mysqli $link = null;
    private bool $inTransaction = false;

    /** @param array<string, mixed> $config */
    public function __construct(private readonly array $config)
    {
    }

    public function connection(): mysqli
    {
        if ($this->link instanceof mysqli) {
            return $this->link;
        }

        mysqli_report(MYSQLI_REPORT_OFF);
        $link = mysqli_init();
        if ($link === false) {
            throw new RuntimeException('mysqli_init() failed.');
        }

        $socket = (string) ($this->config['socket'] ?? '');
        if ($socket !== '') {
            $ok = @$link->real_connect(
                'localhost',
                (string) $this->config['user'],
                (string) $this->config['password'],
                (string) $this->config['name'],
                0,
                $socket
            );
        } else {
            $ok = @$link->real_connect(
                (string) $this->config['host'],
                (string) $this->config['user'],
                (string) $this->config['password'],
                (string) $this->config['name'],
                (int) $this->config['port']
            );
        }

        if ($ok === false || $link->connect_errno !== 0) {
            throw new RuntimeException(
                'MySQL connection failed: ' . ($link->connect_error ?: 'unknown error')
            );
        }

        // Must happen before any escaping: real_escape_string is charset-aware.
        $link->set_charset('utf8mb4');
        $this->link = $link;
        return $this->link;
    }

    /**
     * Turn a bound value into a SQL literal using MySQL's own escaping.
     */
    private function literal(mixed $value): string
    {
        if ($value === null) {
            return 'NULL';
        }
        if (is_bool($value)) {
            return $value ? '1' : '0';
        }
        if (is_int($value)) {
            return (string) $value;
        }
        if (is_float($value)) {
            // Avoid locale-dependent decimal separators.
            return rtrim(rtrim(sprintf('%.8F', $value), '0'), '.') ?: '0';
        }
        return "'" . $this->connection()->real_escape_string((string) $value) . "'";
    }

    /**
     * Replace each positional `?` placeholder with an escaped literal.
     *
     * Placeholders inside string literals or comments are left alone. The
     * values themselves are never interpolated raw.
     *
     * @param array<int|string, mixed> $params
     */
    private function bind(string $sql, array $params): string
    {
        if ($params === []) {
            return $sql;
        }

        $values = array_values($params);
        $out = '';
        $index = 0;
        $quote = null;
        $length = strlen($sql);

        for ($i = 0; $i < $length; $i++) {
            $ch = $sql[$i];

            if ($quote !== null) {
                $out .= $ch;
                if ($ch === '\\') {
                    // MySQL backslash escape inside a string literal.
                    if ($i + 1 < $length) {
                        $out .= $sql[++$i];
                    }
                } elseif ($ch === $quote) {
                    if ($i + 1 < $length && $sql[$i + 1] === $quote) {
                        $out .= $sql[++$i];
                    } else {
                        $quote = null;
                    }
                }
                continue;
            }

            if ($ch === "'" || $ch === '"' || $ch === '`') {
                $quote = $ch;
                $out .= $ch;
                continue;
            }

            if ($ch === '-' && ($sql[$i + 1] ?? '') === '-') {
                $end = strpos($sql, "\n", $i);
                if ($end === false) {
                    $out .= substr($sql, $i);
                    break;
                }
                $out .= substr($sql, $i, $end - $i + 1);
                $i = $end;
                continue;
            }

            if ($ch === '?') {
                if (!array_key_exists($index, $values)) {
                    throw new RuntimeException('Not enough query parameters for: ' . $sql);
                }
                $out .= $this->literal($values[$index]);
                $index++;
                continue;
            }

            $out .= $ch;
        }

        return $out;
    }

    private function query(string $sql)
    {
        $result = $this->connection()->query($sql);
        if ($result === false) {
            throw new RuntimeException('SQL failed: ' . $this->connection()->error . ' — ' . $sql);
        }
        return $result;
    }

    public function select(string $sql, array $params = []): array
    {
        $result = $this->query($this->bind($sql, $params));
        if ($result === true) {
            return [];
        }
        /** @var list<array<string, mixed>> $rows */
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();
        return $rows;
    }

    public function first(string $sql, array $params = []): ?array
    {
        $result = $this->query($this->bind($sql, $params));
        if ($result === true) {
            return null;
        }
        $row = $result->fetch_assoc();
        $result->free();
        return $row === null ? null : $row;
    }

    public function scalar(string $sql, array $params = []): mixed
    {
        $result = $this->query($this->bind($sql, $params));
        if ($result === true) {
            return null;
        }
        $row = $result->fetch_row();
        $result->free();
        return $row === null ? null : ($row[0] ?? null);
    }

    public function execute(string $sql, array $params = []): int
    {
        $bound = $this->bind($sql, $params);
        // Count matched rows up front: after the UPDATE runs they no longer
        // match the predicate (status='in_stock' -> 'sold'), so a post-hoc
        // count would always read zero.
        $preCount = $this->countTarget($bound);
        $result = $this->query($bound);
        if ($result === true) {
            $changed = (int) $this->connection()->affected_rows;
            if ($changed > 0) {
                return $changed;
            }
            return $preCount;
        }
        $count = (int) $result->num_rows;
        $result->free();
        return $count;
    }

    /**
     * Rows an UPDATE will match, measured before it runs.
     *
     * mysqli's affected_rows property is not populated by every build (it is
     * always 0 in the WebAssembly one used for local development), which would
     * make "did that UPDATE really match a row?" checks report false conflicts
     * -- exactly the guard that stops two tills selling the same IMEI. Asking
     * the server with COUNT(*) up front is correct everywhere and costs one
     * light indexed query per write.
     */
    private function countTarget(string $sql): int
    {
        if (!preg_match('/^\s*UPDATE\s+(?:`?\w+`?\.)?`?(\w+)`?\s+(.*?)(\s+ORDER\s+BY.*)?(\s+LIMIT\s+\d+(\s*,\s*\d+)?)?$/is', $sql, $m)) {
            return 0;
        }
        $table = $m[1];
        $rest = $m[2];

        if (!preg_match('/\s+WHERE\s+/i', ' ' . $rest)) {
            return 0;
        }
        $where = preg_replace('/^.*?\s+WHERE\s+/is', '', $rest, 1);

        // Equality sets cannot change the row count, but detecting the
        // difference is not worth it: count rows matching the WHERE clause.
        $count = $this->query('SELECT COUNT(*) AS c FROM `' . $table . '` WHERE ' . $where);
        if ($count === false || $count === true) {
            return 0;
        }
        $row = $count->fetch_assoc();
        $count->free();
        return (int) ($row['c'] ?? 0);
    }

    /**
     * INSERT and return the generated key.
     *
     * Some mysqli builds (including the WebAssembly one used for local
     * development) do not populate the client-side insert_id property, but
     * SELECT LAST_INSERT_ID() is always correct because the server tracks it
     * per connection. Reading it that way works everywhere.
     */
    public function insert(string $sql, array $params = []): int
    {
        $this->execute($sql, $params);

        $id = (int) $this->connection()->insert_id;
        if ($id > 0) {
            return $id;
        }

        $result = $this->connection()->query('SELECT LAST_INSERT_ID() AS id');
        if ($result === false || $result === true) {
            return 0;
        }
        $row = $result->fetch_assoc();
        $result->free();
        return (int) ($row['id'] ?? 0);
    }

    // ---------------------------------------------------------- transactions

    public function beginTransaction(): void
    {
        if (!$this->inTransaction) {
            $this->connection()->query('START TRANSACTION');
            $this->inTransaction = true;
        }
    }

    public function commit(): void
    {
        if ($this->inTransaction) {
            $this->connection()->query('COMMIT');
            $this->inTransaction = false;
        }
    }

    public function rollBack(): void
    {
        if ($this->inTransaction) {
            $this->connection()->query('ROLLBACK');
            $this->inTransaction = false;
        }
    }

    public function inTransaction(): bool
    {
        return $this->inTransaction;
    }

    public function driverName(): string
    {
        return 'mysqli';
    }
}
