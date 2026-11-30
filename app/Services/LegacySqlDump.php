<?php
declare(strict_types=1);

namespace MobiStock\Services;

/**
 * Reads the data rows from a MySQL/MariaDB dump without executing any SQL in it.
 *
 * The old LivePros export is a SQLyog dump: latin1 text, backtick-quoted table
 * and column names, and one or more INSERT ... VALUES statements per table.
 * DDL, SET statements, comments, and all tables outside the explicit allowlist
 * are ignored. This is deliberately a parser, not a SQL import/eval facility.
 */
final class LegacySqlDump
{
    public const MAX_BYTES = 32 * 1024 * 1024;

    /** @var array<string, list<string>> */
    private const COLUMNS = [
        'acc_avail' => ['id', 'acc_id', 'quantity'],
        'acc_sales' => [
            'id', 'billnumber', 'customer_name', 'address', 'contact', 'salesman',
            'sale_address', 'sale_contact', 'date', 'due', 'acc', 'company', 'quantity',
            's_rate', 'mrp', 'total', 'subtotal', 'discount', 'payment', 'balance',
            'ftotal', 'mode', 'count',
        ],
        'acc_entries' => [
            'id', 'billnumber', 'supplier', 'acc', 'company', 'hsn', 'quantity',
            'brate', 'mrp', 'cgst_rate', 'cgst_amt', 'sgst_rate', 'sgst_amt',
            'ltotal', 'date', 'due', 'subtotal', 'cgst', 'sgst', 'payment', 'balance',
            'total', 'mode', 'count', 'detail',
        ],
        'acc_transactions' => [
            'id', 'bill_no', 'type', 'subtotal', 'cgst', 'sgst', 'payment', 'balance',
            'count', 'supplier', 'customer', 'date', 'mode', 'cq_no', 'detail', 'discount',
        ],
        'bank_account' => ['id', 'f_amount', 'date'],
        'category_details' => ['id', 'name', 'company', 'gst', 'hsn', 'brate', 'srate'],
        'chequebook' => [
            'id', 'cq_no', 'date', 'amount', 'supplier', 'status', 'bill_no', 'type',
            'detail', 'return_date', 'mode',
        ],
        'cmp_credit' => ['id', 'bill_no', 'date', 'credit_id', 'discount', 'supplier_id', 'remark'],
        'company_details' => ['id', 'name', 'details'],
        'company_model' => ['id', 'product', 'model'],
        'cus_chequebook' => ['id', 'cq_no', 'date', 'amount', 'customer', 'status', 'bill_no', 'type'],
        'finance' => ['id', 'name'],
        'gst_pur_trans' => [
            'id', 'billno', 'gst_r', 'cgst_amt', 'sgst_amt', 'total', 'supplier', 'type',
        ],
        'gst_transaction' => [
            'id', 'billno', 'subtotal', 'cgst_amt', 'sgst_amt', 'total', 'tax_value',
            'payment', 'balance', 'cust_name', 'type', 'cgst_per', 'sgst_per',
        ],
        'mobile_gst' => ['id', 'gst'],
        'mobile_hsn' => ['id', 'hsn'],
        'product_details' => ['id', 'name', 'description', 's_address', 's_no1', 's_no2'],
        'sales_return' => [
            'id', 'product', 'cat', 'imei1', 'imei2', 'model_no', 'return_date', 'status',
            'color', 'remark', 'billnumber', 'supplier', 'pur_bill',
        ],
        'salesman_details' => [
            'id', 'name', 'address', 'contact1', 'contact2', 'dob', 'date_join',
            'payment', 'username', 'role', 'img',
        ],
        'scheme' => ['id', 'date', 'details'],
        'stock_avail' => ['id', 'product_id', 'cat_id', 'quantity'],
        'stock_entries' => [
            'id', 'billnumber', 'supplier_id', 'date', 'product_id', 'cat_id',
            'bar', 'model_no', 'imei_1', 'imei_2', 'battery_no', 'charger_no', 'total',
            'mrp', 'colour', 'status', 'rstatus',
        ],
        'stock_sales' => [
            'id', 'billnumber', 'bar', 'model_no', 'product', 'category', 'imei1', 'imei2',
            'charger', 'battery', 'total', 'price', 'cost', 'salesman', 'custmer_name',
            'address', 'contact', 'dob', 'date', 'colour', 'remark',
        ],
        'supplier_details' => [
            'id', 'supplier_name', 'supplier_address', 'supplier_contact1',
            'supplier_contact2', 'dob', 'vat', 'cst', 'balance', 'due_date',
        ],
        'total_trans' => [
            'id', 'bill_no', 'type', 'subtotal', 'payment', 'bank_balance', 'count',
            'supplier', 'customer', 'date', 'main_id', 'mode', 'cq_no', 'cq_amt',
            'cq_2', 'cq2_amt', 'cq_3', 'cq3_amt', 'cq_4', 'cq4_amt', 'detail',
            'cq1_date', 'cq2_date', 'cq3_date', 'cq4_date',
        ],
        'transactions' => [
            'id', 'bill_no', 'type', 'customer', 'supplier', 'subtotal', 'vat', 'vat_amt',
            'discount', 'ftotal', 'payment', 'balance', 'bank_balance', 'due', 'mode',
            'date', 'cq_no', 'finance', 'dp', 'emi', 'noemi', 'insurance', 'salesman',
            'wishesh', 'card_no', 'card_amt', 'card_holder', 'cash', 'vat1', 'vat_amount',
            'sales_cost', 'emi_payment', 'description',
        ],
        'wishesh' => ['id', 'wishesh'],
    ];

    /** @return array<string, list<array<string, string|null>>> */
    public static function parseFile(string $path): array
    {
        return self::parseFileDetailed($path)['tables'];
    }

    /**
     * @return array{tables:array<string,list<array<string,string|null>>>,unsupported_insert_tables:list<string>}
     */
    public static function parseFileDetailed(string $path): array
    {
        if (!is_file($path) || !is_readable($path)) {
            throw new LegacyMigrationException('The staged SQL file could not be read. Please upload it again.');
        }

        $size = filesize($path);
        if (!is_int($size) || $size < 1) {
            throw new LegacyMigrationException('The SQL file is empty.');
        }
        if ($size > self::MAX_BYTES) {
            throw new LegacyMigrationException('The SQL file is larger than the 32 MB migration limit.');
        }

        $sql = file_get_contents($path);
        if ($sql === false) {
            throw new LegacyMigrationException('The SQL file could not be read. Please upload it again.');
        }

        return self::parseDetailed($sql);
    }

    /** @return array<string, list<array<string, string|null>>> */
    public static function parse(string $sql): array
    {
        return self::parseDetailed($sql)['tables'];
    }

    /**
     * @return array{tables:array<string,list<array<string,string|null>>>,unsupported_insert_tables:list<string>}
     */
    public static function parseDetailed(string $sql): array
    {
        $tables = [];
        $unsupportedTables = [];
        $length = strlen($sql);
        $offset = 0;

        while ($offset < $length) {
            $char = $sql[$offset];

            if ($char === '/' && ($sql[$offset + 1] ?? '') === '*') {
                $offset = self::skipBlockComment($sql, $offset);
                continue;
            }
            if ($char === '#' || ($char === '-' && ($sql[$offset + 1] ?? '') === '-')) {
                $offset = self::skipLineComment($sql, $offset);
                continue;
            }
            if ($char === "'" || $char === '"' || $char === '`') {
                $offset = self::skipQuoted($sql, $offset, $char);
                continue;
            }

            $header = self::insertHeaderAt($sql, $offset);
            if ($header === null) {
                $offset++;
                continue;
            }

            if (isset(self::COLUMNS[$header['table']])) {
                $parsed = self::parseValues($sql, $header['values_at'], $header['table'], $header['columns']);
                foreach ($parsed['rows'] as $row) {
                    $tables[$header['table']][] = $row;
                }
                $offset = $parsed['end'];
                continue;
            }

            $unsupportedTables[$header['table']] = true;
            $offset = self::skipStatement($sql, $header['values_at']);
        }

        return [
            'tables' => $tables,
            'unsupported_insert_tables' => array_keys($unsupportedTables),
        ];
    }

    /** @return array{table:string,columns:list<string>,values_at:int}|null */
    private static function insertHeaderAt(string $sql, int $offset): ?array
    {
        if (strncasecmp(substr($sql, $offset, 6), 'insert', 6) !== 0) {
            return null;
        }
        if ($offset > 0 && self::isWordByte($sql[$offset - 1])) {
            return null;
        }
        if (isset($sql[$offset + 6]) && self::isWordByte($sql[$offset + 6])) {
            return null;
        }

        $afterInsert = $offset + 6;
        if (preg_match('/\G\s+INTO\s+`?([A-Za-z0-9_]+)`?\s*\(/i', $sql, $match, 0, $afterInsert) !== 1) {
            return null;
        }

        $matchStart = $afterInsert;
        $open = $matchStart + strpos($match[0], '(');
        $close = strpos($sql, ')', $open + 1);
        if ($close === false) {
            return null;
        }

        $columnText = substr($sql, $open + 1, $close - $open - 1);
        $columns = [];
        if (preg_match_all('/`([^`]+)`|([A-Za-z_][A-Za-z0-9_]*)/', $columnText, $columnMatches, PREG_SET_ORDER) !== false) {
            foreach ($columnMatches as $columnMatch) {
                $column = ($columnMatch[1] ?? '') !== '' ? $columnMatch[1] : ($columnMatch[2] ?? '');
                if ($column !== '') {
                    $columns[] = strtolower($column);
                }
            }
        }
        if ($columns === []) {
            return null;
        }

        $valuesAt = $close + 1;
        if (preg_match('/\G\s*VALUES\b/i', $sql, $valuesMatch, 0, $valuesAt) !== 1) {
            return null;
        }
        $valuesAt += strlen($valuesMatch[0]);

        return [
            'table' => strtolower($match[1]),
            'columns' => $columns,
            'values_at' => $valuesAt,
        ];
    }

    /**
     * @param list<string> $columns
     * @return array{rows:list<array<string,string|null>>,end:int}
     */
    private static function parseValues(string $sql, int $offset, string $table, array $columns): array
    {
        $rows = [];
        $length = strlen($sql);
        $cursor = $offset;
        $wanted = array_flip(self::COLUMNS[$table]);

        while ($cursor < $length) {
            while ($cursor < $length && (ctype_space($sql[$cursor]) || $sql[$cursor] === ',')) {
                $cursor++;
            }

            if ($cursor >= $length) {
                return ['rows' => $rows, 'end' => $length];
            }
            if ($sql[$cursor] === ';') {
                return ['rows' => $rows, 'end' => $cursor + 1];
            }
            if ($sql[$cursor] === '/' && ($sql[$cursor + 1] ?? '') === '*') {
                $cursor = self::skipBlockComment($sql, $cursor);
                continue;
            }
            if ($sql[$cursor] === '#' || ($sql[$cursor] === '-' && ($sql[$cursor + 1] ?? '') === '-')) {
                $cursor = self::skipLineComment($sql, $cursor);
                continue;
            }
            if ($sql[$cursor] !== '(') {
                $cursor++;
                continue;
            }

            $tupleStart = $cursor + 1;
            $tupleEnd = self::tupleEnd($sql, $cursor);
            if ($tupleEnd === null) {
                throw new LegacyMigrationException('The SQL dump contains an unterminated row in table ' . $table . '.');
            }

            $values = self::splitTuple(substr($sql, $tupleStart, $tupleEnd - $tupleStart));
            if (count($values) !== count($columns)) {
                throw new LegacyMigrationException(
                    'The SQL dump has a malformed row in table ' . $table . ' (expected '
                    . count($columns) . ' columns, found ' . count($values) . ').'
                );
            }

            $row = [];
            foreach ($columns as $index => $column) {
                if (isset($wanted[$column])) {
                    $row[$column] = self::decodeValue($values[$index]);
                }
            }
            $rows[] = $row;
            $cursor = $tupleEnd + 1;
        }

        return ['rows' => $rows, 'end' => $length];
    }

    /** Return the byte offset of the closing parenthesis for a row tuple. */
    private static function tupleEnd(string $sql, int $open): ?int
    {
        $length = strlen($sql);
        $depth = 1;
        $quote = null;

        for ($cursor = $open + 1; $cursor < $length; $cursor++) {
            $char = $sql[$cursor];
            if ($quote !== null) {
                if ($char === '\\') {
                    $cursor++;
                    continue;
                }
                if ($char === $quote) {
                    if (($sql[$cursor + 1] ?? '') === $quote) {
                        $cursor++;
                    } else {
                        $quote = null;
                    }
                }
                continue;
            }

            if ($char === "'" || $char === '"') {
                $quote = $char;
            } elseif ($char === '(') {
                $depth++;
            } elseif ($char === ')') {
                $depth--;
                if ($depth === 0) {
                    return $cursor;
                }
            }
        }

        return null;
    }

    /** @return list<string> */
    private static function splitTuple(string $tuple): array
    {
        $values = [];
        $length = strlen($tuple);
        $start = 0;
        $depth = 0;
        $quote = null;

        for ($cursor = 0; $cursor < $length; $cursor++) {
            $char = $tuple[$cursor];
            if ($quote !== null) {
                if ($char === '\\') {
                    $cursor++;
                    continue;
                }
                if ($char === $quote) {
                    if (($tuple[$cursor + 1] ?? '') === $quote) {
                        $cursor++;
                    } else {
                        $quote = null;
                    }
                }
                continue;
            }

            if ($char === "'" || $char === '"') {
                $quote = $char;
            } elseif ($char === '(') {
                $depth++;
            } elseif ($char === ')') {
                $depth--;
            } elseif ($char === ',' && $depth === 0) {
                $values[] = trim(substr($tuple, $start, $cursor - $start));
                $start = $cursor + 1;
            }
        }
        $values[] = trim(substr($tuple, $start));
        return $values;
    }

    private static function decodeValue(string $value): ?string
    {
        $value = trim($value);
        if (strcasecmp($value, 'NULL') === 0) {
            return null;
        }
        if (strlen($value) >= 2 && (($value[0] === "'" && $value[strlen($value) - 1] === "'")
            || ($value[0] === '"' && $value[strlen($value) - 1] === '"'))) {
            return self::latin1ToUtf8(self::decodeString(substr($value, 1, -1), $value[0]));
        }
        return $value;
    }

    private static function decodeString(string $value, string $quote): string
    {
        $out = '';
        $length = strlen($value);
        for ($cursor = 0; $cursor < $length; $cursor++) {
            $char = $value[$cursor];
            if ($char === '\\' && $cursor + 1 < $length) {
                $next = $value[++$cursor];
                $out .= match ($next) {
                    '0' => "\0",
                    'b' => "\x08",
                    'n' => "\n",
                    'r' => "\r",
                    't' => "\t",
                    'Z' => "\x1a",
                    default => $next,
                };
                continue;
            }
            if ($char === $quote && ($value[$cursor + 1] ?? '') === $quote) {
                $out .= $quote;
                $cursor++;
                continue;
            }
            $out .= $char;
        }
        return $out;
    }

    /** MariaDB declared latin1; convert each high byte to its UTF-8 codepoint. */
    private static function latin1ToUtf8(string $value): string
    {
        $out = '';
        $length = strlen($value);
        for ($cursor = 0; $cursor < $length; $cursor++) {
            $byte = ord($value[$cursor]);
            if ($byte < 0x80) {
                $out .= $value[$cursor];
            } else {
                $out .= chr(0xc0 | ($byte >> 6)) . chr(0x80 | ($byte & 0x3f));
            }
        }
        return $out;
    }

    private static function skipStatement(string $sql, int $offset): int
    {
        $length = strlen($sql);
        $quote = null;
        for ($cursor = $offset; $cursor < $length; $cursor++) {
            $char = $sql[$cursor];
            if ($quote !== null) {
                if ($char === '\\') {
                    $cursor++;
                } elseif ($char === $quote) {
                    if (($sql[$cursor + 1] ?? '') === $quote) {
                        $cursor++;
                    } else {
                        $quote = null;
                    }
                }
                continue;
            }
            if ($char === "'" || $char === '"') {
                $quote = $char;
            } elseif ($char === ';') {
                return $cursor + 1;
            }
        }
        return $length;
    }

    private static function skipQuoted(string $sql, int $offset, string $quote): int
    {
        $length = strlen($sql);
        for ($cursor = $offset + 1; $cursor < $length; $cursor++) {
            $char = $sql[$cursor];
            if ($char === '\\') {
                $cursor++;
            } elseif ($char === $quote) {
                if (($sql[$cursor + 1] ?? '') === $quote) {
                    $cursor++;
                } else {
                    return $cursor + 1;
                }
            }
        }
        return $length;
    }

    private static function skipBlockComment(string $sql, int $offset): int
    {
        $end = strpos($sql, '*/', $offset + 2);
        return $end === false ? strlen($sql) : $end + 2;
    }

    private static function skipLineComment(string $sql, int $offset): int
    {
        $end = strpos($sql, "\n", $offset);
        return $end === false ? strlen($sql) : $end + 1;
    }

    private static function isWordByte(string $char): bool
    {
        return ($char >= 'a' && $char <= 'z')
            || ($char >= 'A' && $char <= 'Z')
            || ($char >= '0' && $char <= '9')
            || $char === '_';
    }
}
