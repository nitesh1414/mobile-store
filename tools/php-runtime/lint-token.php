<?php
declare(strict_types=1);

/**
 * Syntax check every PHP file under the given roots using token_get_all with
 * TOKEN_PARSE. Used by the sandbox harness (no php-cli available); a real host
 * can just run `php -l`.
 *
 * Usage: php lint-token.php /workspace/app /workspace/public
 */

$roots = array_slice($argv, 1) ?: ['.'];
$files = 0;
$bad = 0;

$walk = static function (string $dir) use (&$walk, &$files, &$bad): void {
    $entries = @scandir($dir);
    if ($entries === false) {
        return;
    }
    foreach ($entries as $entry) {
        if ($entry === '.' || $entry === '..') {
            continue;
        }
        $path = $dir . '/' . $entry;
        if (is_dir($path)) {
            if (!in_array($entry, ['node_modules', '.git', 'legacy', 'vendor'], true)) {
                $walk($path);
            }
            continue;
        }
        if (!str_ends_with($entry, '.php')) {
            continue;
        }
        $files++;
        try {
            token_get_all((string) file_get_contents($path), TOKEN_PARSE);
        } catch (ParseError $e) {
            $bad++;
            printf("FAIL %s -> %s on line %d\n", $path, $e->getMessage(), $e->getLine());
        }
    }
};

foreach ($roots as $root) {
    $walk(rtrim($root, '/'));
}

printf("checked %d files, %d with errors\n", $files, $bad);
exit($bad === 0 ? 0 : 1);
