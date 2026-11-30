<?php
declare(strict_types=1);

namespace MobiStock\Core;

/**
 * The incoming HTTP request, with the small amount of input validation the
 * application needs. All accessors are safe against non-array input.
 */
final class Request
{
    public function __construct(
        public readonly string $method,
        public readonly string $path,
        public readonly array $query,
        public readonly array $post,
        public readonly array $server,
        public readonly array $cookies,
    ) {
    }

    /**
     * Path prefix the app is installed under: "" at a domain root,
     * "/LIVEpro/mobile-app" when served from a sub-directory.
     *
     * Works out where the front controller lives from the running script,
     * then removes that from the request URI. Both the router (to match a
     * route) and url()/asset() (to build links) read it, so they can never
     * disagree about where the application sits.
     */
    public static function basePath(): string
    {
        $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
        $uri = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?: '/';

        $scriptDir = rtrim(str_replace('/index.php', '', $script), '/');

        // If the project root forwards into public/ with a rewrite (the
        // .htaccess that ships for shared hosting), SCRIPT_NAME is
        // /LIVEpro/mobile-app/public/index.php while the visitor's URL is
        // /LIVEpro/mobile-app/login. The /public segment is an artefact of the
        // rewrite and must not appear in the base, or every generated link
        // would point at /LIVEpro/mobile-app/public/... and 404.
        if (str_ends_with($scriptDir, '/public')) {
            $scriptDir = substr($scriptDir, 0, -strlen('/public'));
        }

        // A server that reports only index.php knows nothing about a prefix.
        if ($scriptDir !== '' && (str_starts_with($uri, $scriptDir . '/') || $uri === $scriptDir)) {
            return $scriptDir;
        }

        // Anything else: derive the base from where the front controller is
        // reached. When the request maps to public/index.php we cannot trust
        // SCRIPT_NAME, so use the directory of the request instead.
        $configured = \MobiStock\Core\Config::get('APP_BASE_URL');
        if (is_string($configured) && $configured !== '') {
            return rtrim($configured, '/');
        }

        // Last resort for the rewrite case: strip a trailing /public from the
        // script directory even though the URI did not match it directly.
        return $scriptDir;
    }

    public static function capture(): self
    {
        $method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
        $uri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';

        // Support being served from a sub-directory (e.g. /LIVEpro/mobile-app).
        $base = self::basePath();
        if ($base !== '' && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base));
        }
        $path = '/' . ltrim($path, '/');
        $path = rtrim($path, '/') ?: '/';

        return new self(
            $method,
            $path,
            $_GET,
            $_POST,
            $_SERVER,
            $_COOKIE,
        );
    }

    public function isPost(): bool
    {
        return $this->method === 'POST';
    }

    public function input(string $key, mixed $default = null): mixed
    {
        $value = $this->post[$key] ?? $this->query[$key] ?? $default;
        return is_string($value) ? trim($value) : $value;
    }

    public function string(string $key, string $default = ''): string
    {
        $value = $this->input($key, $default);
        return is_scalar($value) ? trim((string) $value) : $default;
    }

    public function int(string $key, int $default = 0): int
    {
        $value = $this->input($key, $default);
        return is_numeric($value) ? (int) $value : $default;
    }

    public function float(string $key, float $default = 0.0): float
    {
        $value = $this->input($key, $default);
        if (is_string($value)) {
            $value = str_replace(',', '', $value);
        }
        return is_numeric($value) ? (float) $value : $default;
    }

    public function bool(string $key): bool
    {
        $value = $this->input($key, false);
        return in_array($value, ['1', 1, 'on', 'true', 'yes', true], true);
    }

    /** @return array<int|string, mixed> */
    public function array(string $key): array
    {
        $value = $this->post[$key] ?? $this->query[$key] ?? [];
        return is_array($value) ? $value : [];
    }

    public function has(string $key): bool
    {
        return array_key_exists($key, $this->post) || array_key_exists($key, $this->query);
    }

    public function header(string $name): string
    {
        $key = 'HTTP_' . strtoupper(str_replace('-', '_', $name));
        return (string) ($this->server[$key] ?? '');
    }

    public function ip(): string
    {
        return (string) ($this->server['REMOTE_ADDR'] ?? '0.0.0.0');
    }

    public function userAgent(): string
    {
        return (string) ($this->server['HTTP_USER_AGENT'] ?? '');
    }

    public function wantsJson(): bool
    {
        return str_contains($this->header('Accept'), 'application/json')
            || $this->header('X-Requested-With') === 'XMLHttpRequest';
    }

    /** Query string with some values replaced (used for pagination links). */
    public function withQuery(array $overrides): string
    {
        $merged = array_merge($this->query, $overrides);
        $merged = array_filter($merged, static fn ($v) => $v !== null && $v !== '');
        $query = http_build_query($merged);
        return $this->path . ($query !== '' ? '?' . $query : '');
    }
}
