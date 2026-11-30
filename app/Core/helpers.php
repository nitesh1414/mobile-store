<?php
declare(strict_types=1);

/**
 * Global helpers used by the views. Kept tiny and side-effect free.
 */

use MobiStock\Core\Auth;
use MobiStock\Core\Session;

if (!function_exists('e')) {
    /** Escape for HTML. Every dynamic value in a view goes through this. */
    function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('money')) {
    /** Indian rupee formatting with the lakh/crore digit grouping. */
    function money(mixed $amount, bool $symbol = true): string
    {
        $value = number_format((float) $amount, 2, '.', '');
        [$int, $dec] = explode('.', $value);
        $sign = str_starts_with($int, '-') ? '-' : '';
        $int = ltrim($int, '-');
        $last3 = substr($int, -3);
        $rest = substr($int, 0, -3);
        if ($rest !== '') {
            $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
            $int = $rest . ',' . $last3;
        } else {
            $int = $last3;
        }
        return ($symbol ? "\u{20B9}" : '') . $sign . $int . '.' . $dec;
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_token" value="' . e(Session::csrfToken()) . '">';
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return Session::csrfToken();
    }
}

if (!function_exists('current_user')) {
    /** @return array<string, mixed>|null */
    function current_user(): ?array
    {
        return Auth::user();
    }
}

if (!function_exists('can')) {
    function can(string $capability): bool
    {
        return Auth::can($capability);
    }
}

if (!function_exists('old')) {
    /** Repopulate a form field after a failed submit. */
    function old(string $key, mixed $default = ''): string
    {
        $bag = Session::get('_old', []);
        return e($bag[$key] ?? $default);
    }
}

if (!function_exists('errors_for')) {
    function errors_for(string $key): string
    {
        $bag = Session::get('_errors', []);
        if (!isset($bag[$key])) {
            return '';
        }
        return '<p class="field-error">' . e($bag[$key]) . '</p>';
    }
}

if (!function_exists('flash_messages')) {
    /** @return list<array{type:string,message:string}> */
    function flash_messages(): array
    {
        return Session::takeFlash();
    }
}

if (!function_exists('active_if')) {
    function active_if(bool $condition, string $class = 'is-active'): string
    {
        return $condition ? $class : '';
    }
}

if (!function_exists('initials')) {
    function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $letters = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $letters .= mb_strtoupper(mb_substr($part, 0, 1));
        }
        return $letters !== '' ? $letters : '?';
    }
}

if (!function_exists('short_date')) {
    function short_date(?string $date): string
    {
        if ($date === null || $date === '') {
            return '—';
        }
        $ts = strtotime($date);
        return $ts === false ? e($date) : date('d M Y', $ts);
    }
}

if (!function_exists('date_time')) {
    function date_time(?string $value): string
    {
        if ($value === null || $value === '') {
            return '—';
        }
        $ts = strtotime($value);
        return $ts === false ? e($value) : date('d M Y, H:i', $ts);
    }
}

if (!function_exists('status_badge')) {
    /** @return array{0:string,1:string} [css class, label] */
    function status_badge(string $status): array
    {
        $map = [
            'completed'  => ['badge-success', 'Completed'],
            'cancelled'  => ['badge-danger', 'Cancelled'],
            'returned'   => ['badge-warning', 'Returned'],
            'paid'       => ['badge-success', 'Paid'],
            'partial'    => ['badge-warning', 'Partial'],
            'open'       => ['badge-info', 'Open'],
            'in_stock'   => ['badge-success', 'In stock'],
            'sold'       => ['badge-info', 'Sold'],
            'reserved'   => ['badge-warning', 'Reserved'],
            'damaged'    => ['badge-danger', 'Damaged'],
            'active'     => ['badge-success', 'Active'],
            'archived'   => ['badge-muted', 'Archived'],
        ];
        return $map[strtolower($status)] ?? ['badge-muted', ucfirst($status)];
    }
}

if (!function_exists('render_partial')) {
    /**
     * Render a view partial with its own variables and return the markup.
     *
     * Unlike a bare include this cannot leak or clash with the caller's
     * variables, which keeps the list screens readable when a page includes
     * two partials with overlapping data.
     *
     * @param array<string, mixed> $data
     */
    function render_partial(string $partial, array $data = []): string
    {
        $path = __DIR__ . '/../Views/partials/' . $partial . '.php';
        if (!is_file($path)) {
            return '';
        }
        extract($data, EXTR_SKIP);
        ob_start();
        include $path;
        return (string) ob_get_clean();
    }
}

if (!function_exists('base_url')) {
    /**
     * The path prefix the application is served under.
     *
     * "" at a domain root, "/mobistock" if the app lives in a sub-directory.
     * Derived from the running script so the same code works in both cases
     * without editing a config file.
     */
    function base_url(): string
    {
        return \MobiStock\Core\Request::basePath();
    }
}

if (!function_exists('url')) {
    /**
     * An absolute application URL that respects the install location.
     *
     * Views must use this instead of writing href="/sales": a hard-coded root
     * path breaks the moment the app is not at the domain root, which is the
     * normal case on shared hosting (e.g. /LIVEpro/mobile-app).
     */
    function url(string $path = '/'): string
    {
        $base = base_url();
        if ($path === '' || $path === '/') {
            return $base === '' ? '/' : $base . '/';
        }
        return $base . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    /** A static asset URL that respects the install location. */
    function asset(string $path): string
    {
        return url('assets/' . ltrim($path, '/'));
    }
}
