<?php
declare(strict_types=1);

namespace MobiStock\Http;

use MobiStock\Core\HttpException;

/**
 * Tiny regex router with named parameters, e.g. /products/{id}/edit.
 *
 * Routes are registered with the capability the caller needs; the router
 * refuses the request before the controller runs, so authorization cannot be
 * forgotten in a controller method (the legacy app checked rights ad hoc).
 */
final class Router
{
    /** @var list<array{method:string, pattern:string, regex:string, handler:array{0:class-string,1:string}, capability:?string}> */
    private array $routes = [];

    /**
     * @param class-string $controller
     */
    public function add(string $method, string $pattern, string $controller, string $action, ?string $capability = null): void
    {
        $regex = preg_replace_callback(
            '/\{(\w+)\}/',
            static fn (array $m): string => '(?P<' . $m[1] . '>[A-Za-z0-9_\-\@\.]+)',
            $pattern
        );
        $this->routes[] = [
            'method'     => strtoupper($method),
            'pattern'    => $pattern,
            'regex'      => '#^' . $regex . '$#',
            'handler'    => [$controller, $action],
            'capability' => $capability,
        ];
    }

    public function get(string $pattern, string $controller, string $action, ?string $capability = null): void
    {
        $this->add('GET', $pattern, $controller, $action, $capability);
    }

    public function post(string $pattern, string $controller, string $action, ?string $capability = null): void
    {
        $this->add('POST', $pattern, $controller, $action, $capability);
    }

    /**
     * @return array{0:class-string,1:string,2:array<string,string>,3:?string}|null
     */
    public function match(string $method, string $path): ?array
    {
        $method = strtoupper($method);
        $pathMatched = false;

        foreach ($this->routes as $route) {
            if (preg_match($route['regex'], $path, $matches) !== 1) {
                continue;
            }
            $pathMatched = true;
            if ($route['method'] !== $method) {
                continue;
            }
            $params = [];
            foreach ($matches as $key => $value) {
                if (is_string($key)) {
                    $params[$key] = $value;
                }
            }
            return [$route['handler'][0], $route['handler'][1], $params, $route['capability']];
        }

        if ($pathMatched) {
            throw new HttpException(405, 'That address does not accept ' . $method . ' requests.');
        }
        return null;
    }

    /** @return list<array{method:string,pattern:string}> */
    public function all(): array
    {
        return array_map(
            static fn (array $r): array => ['method' => $r['method'], 'pattern' => $r['pattern']],
            $this->routes
        );
    }
}
