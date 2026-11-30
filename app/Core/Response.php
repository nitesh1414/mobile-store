<?php
declare(strict_types=1);

namespace MobiStock\Core;

/**
 * HTTP response value object. Controllers return one of these; the front
 * controller sends it.
 */
final class Response
{
    /** @param array<string, string> $headers */
    public function __construct(
        public readonly string $body = '',
        public readonly int $status = 200,
        public readonly array $headers = [],
    ) {
    }

    public static function html(string $body, int $status = 200): self
    {
        return new self($body, $status, ['Content-Type' => 'text/html; charset=utf-8']);
    }

    public static function json(mixed $payload, int $status = 200): self
    {
        return new self(
            json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}',
            $status,
            ['Content-Type' => 'application/json; charset=utf-8']
        );
    }

    /**
     * A redirect must not carry a body: some SAPIs (and the WebAssembly
     * runtime used in local development) ignore the status when output has
     * already started, and a stale body would be shown instead.
     */
    public static function redirect(string $to, int $status = 302): self
    {
        // Callers pass application paths ("/sales/12"). Prefix them with the
        // install directory so a redirect still lands correctly when the app
        // is served from a sub-directory. Full URLs are left untouched.
        if (str_starts_with($to, '/') && !str_starts_with($to, '//')) {
            $to = Request::basePath() . $to;
        }

        return new self('', $status, [
            'Location'     => $to,
            'Content-Type' => 'text/html; charset=utf-8',
            'Cache-Control' => 'no-store',
        ]);
    }

    /**
     * A CSV download. Rows are mapped through $map so each report keeps its
     * own column order; a BOM keeps Excel from mangling the rupee sign.
     *
     * @param list<string> $head
     * @param list<array<string,mixed>> $rows
     * @param callable(array<string,mixed>):list<mixed> $map
     */
    public static function csv(string $filename, array $head, array $rows, callable $map): self
    {
        $handle = fopen('php://temp', 'r+');
        if ($handle === false) {
            return new self('', 500);
        }
        fwrite($handle, "\xEF\xBB\xBF");
        fputcsv($handle, $head);
        foreach ($rows as $row) {
            fputcsv($handle, array_map(static fn ($v) => is_scalar($v) || $v === null ? (string) $v : '', $map($row)));
        }
        rewind($handle);
        $body = (string) stream_get_contents($handle);
        fclose($handle);

        return new self($body, 200, [
            'Content-Type'        => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control'       => 'no-store',
        ]);
    }

    public function withHeader(string $name, string $value): self
    {
        $headers = $this->headers;
        $headers[$name] = $value;
        return new self($this->body, $this->status, $headers);
    }

    public function send(): void
    {
        if (!headers_sent()) {
            http_response_code($this->status);
            foreach ($this->headers as $name => $value) {
                header($name . ': ' . $value);
            }
        }
        echo $this->body;
    }
}
