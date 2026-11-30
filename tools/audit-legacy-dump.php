<?php
declare(strict_types=1);

use MobiStock\Services\LegacyMigrationAudit;
use MobiStock\Services\LegacySqlDump;

if (!in_array(PHP_SAPI, ['cli', 'wasm'], true)) {
    http_response_code(404);
    exit;
}

require dirname(__DIR__) . '/app/Services/LegacyMigrationException.php';
require dirname(__DIR__) . '/app/Services/LegacySqlDump.php';
require dirname(__DIR__) . '/app/Services/LegacyMigrationAudit.php';

$stdout = defined('STDOUT') ? STDOUT : fopen('php://output', 'w');
$stderr = defined('STDERR') ? STDERR : fopen('php://output', 'w');
if (!is_resource($stdout) || !is_resource($stderr)) {
    exit(1);
}

$path = $argv[1] ?? '';
if ($path === '--help' || $path === '-h' || $path === '') {
    fwrite($stderr, "Usage: php tools/audit-legacy-dump.php /path/to/legacy.sql\n\n"
        . "Parses the supported LivePros SQL INSERT rows and prints a read-only JSON preflight report.\n"
        . "It does not connect to MobiStock or modify any data.\n");
    exit($path === '' ? 64 : 0);
}

try {
    $parsed = LegacySqlDump::parseFileDetailed($path);
    $report = LegacyMigrationAudit::build($parsed['tables'], $parsed['unsupported_insert_tables']);
    $json = json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        throw new RuntimeException('The audit report could not be encoded as JSON.');
    }
    fwrite($stdout, $json . PHP_EOL);
    exit($report['source']['fixture_counts_match'] ? 0 : 2);
} catch (Throwable $error) {
    fwrite($stderr, 'Legacy dump audit failed: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
