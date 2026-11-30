<?php
declare(strict_types=1);

namespace MobiStock\Core;

use RuntimeException;

/**
 * Server-rendered PHP templates. No template language, no React: a view is a
 * plain PHP file with short echo tags, escaping every value through e().
 */
final class View
{
    /** @param array<string, mixed> $data */
    public static function render(string $template, array $data = [], string $layout = 'app'): string
    {
        $content = self::renderFile($template, $data);

        if ($layout === '') {
            return $content;
        }

        return self::renderFile('layouts/' . $layout, $data + [
            'content' => $content,
        ]);
    }

    /** @param array<string, mixed> $data */
    public static function renderFile(string $template, array $data = []): string
    {
        $file = Files::path('app/Views/' . $template . '.php');
        if (!is_file($file)) {
            throw new RuntimeException('View not found: ' . $template);
        }

        extract($data, EXTR_SKIP);
        ob_start();
        try {
            include $file;
            return (string) ob_get_clean();
        } catch (\Throwable $e) {
            ob_end_clean();
            throw $e;
        }
    }
}
