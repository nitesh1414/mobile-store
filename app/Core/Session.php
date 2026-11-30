<?php
declare(strict_types=1);

namespace MobiStock\Core;

/**
 * Session wrapper: PHP's native session store with hardened cookie flags,
 * plus flash messages and CSRF token handling.
 */
final class Session
{
    /**
     * Session cookie name. Distinct from the legacy "mobistock_session" on
     * purpose: browsers that still hold that cookie must not be able to hand
     * PHP a value it cannot parse.
     */
    private const COOKIE = 'mobistock_sid';

    private static bool $started = false;
    private static bool $active = false;

    public static function start(): void
    {
        if (self::$started || session_status() === PHP_SESSION_ACTIVE) {
            self::$started = true;
            return;
        }

        // Starting a session sets a cookie, so it cannot happen once anything
        // has been written. The old code simply skipped the start in that case
        // but still reported success: $_SESSION then behaved as a plain array,
        // the CSRF token was regenerated on every request, and every form
        // submission failed verification forever. Data can still be written to
        // the buffer, so clear it and carry on.
        if (PHP_SAPI !== 'cli' && headers_sent($file, $line)) {
            while (ob_get_level() > 0) {
                ob_end_clean();
            }
            ob_start();
        }

        if (PHP_SAPI !== 'cli') {
            // Secure cookies require HTTPS; behind a TLS-terminating proxy the
            // app sees plain HTTP, so this must follow the request, not the host.
            $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

            // Scope the cookie to the install directory. A "/" path is fine at
            // a domain root but wrong under /LIVEpro/mobile-app: the browser
            // would send it to unrelated applications on the same host, and
            // any of them starting a session can clobber it. Keep a trailing
            // slash so it behaves as a directory prefix.
            $cookiePath = self::cookiePath();

            // The retired Next.js version of this app stored a JWT under the
            // cookie name "mobistock_session". Browsers still hold it, scoped
            // to "/", and PHP adopts any same-named cookie as its session ID.
            // A JWT contains "." and "_", which are outside PHP's session-id
            // alphabet, so session_start() rejects it and starts a fresh empty
            // session on every request — the CSRF token then never survives a
            // round trip and every form is rejected. A new name sidesteps the
            // whole class of collision without asking anyone to clear cookies.
            session_name(self::COOKIE);

            // The name must be known before the cookie is inspected below.
            self::dropShadowedCookie();

            // Belt and braces: if a cookie under this name still carries bytes
            // PHP cannot use as a session id (a legacy JWT, or garbage), throw
            // it away before session_start() reads it. Otherwise PHP adopts the
            // value, fails to store anything, and silently restarts a session
            // on every request.
            self::rejectUnusableSessionId();

            // The old cookie is dead weight at best: it holds a signed identity
            // from the retired app, which nothing reads any more. Expire it so
            // it stops travelling on every request to this host.
            self::expireLegacyCookie();

            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => $cookiePath,
                'httponly' => true,
                'samesite' => 'Lax',
                'secure'   => $https,
            ]);

            // On a shared host the default session directory may be shared with
            // other applications too. Keeping our files to ourselves avoids a
            // second app's garbage collector deleting an in-flight session.
            //
            // The directory is created by bootstrap.php, never here: changing
            // the save path at request time is rejected by some SAPI builds
            // (the WebAssembly one aborts the process outright). If the
            // directory is missing we simply use PHP's default.
            $own = \MobiStock\Core\Config::root('/storage/sessions');
            if (is_dir($own) && is_writable($own) && ini_get('session.save_path') !== $own) {
                ini_set('session.save_path', $own);
            }

            if (!@session_start()) {
                // Do not pretend: a session that could not start cannot store
                // the CSRF token, and silent failure here shows up much later
                // as an unexplained 419 on every form.
                error_log('MobiStock: session_start() failed (save_path='
                    . (string) ini_get('session.save_path') . ')');
            }

            // Marks a session this browser actually carried over. Its absence
            // on a POST means the token came from a session that no longer
            // exists, which AuthController reports instead of failing silently.
            self::$active = session_status() === PHP_SESSION_ACTIVE;

            if (self::$active && !isset($_SESSION['_started_at'])) {
                $_SESSION['_started_at'] = time();
            }
        }

        if (PHP_SAPI === 'cli') {
            self::$active = session_status() === PHP_SESSION_ACTIVE;
        }
        self::$started = true;
    }

    /**
     * Cookie scope for this installation: the install directory with a
     * trailing slash, or "/" at a domain root. Exposed so /health can report
     * it — a cookie path that does not match the address bar is the classic
     * cause of "signed in, then immediately logged out".
     */
    public static function cookiePath(): string
    {
        $base = \MobiStock\Core\Request::basePath();
        return $base === '' ? '/' : $base . '/';
    }

    /**
     * Discard a session cookie whose value cannot be a PHP session id.
     *
     * PHP accepts only [A-Za-z0-9,-] in a session id. Given anything else it
     * does not adopt it — but it also does not warn, and the session it starts
     * in its place is empty, so the failure surfaces much later as a CSRF
     * mismatch on every form. Catching it here turns that into a clean new
     * session and a cookie the browser will replace.
     */
    private static function rejectUnusableSessionId(): void
    {
        if (PHP_SAPI === 'cli' || headers_sent()) {
            return;
        }

        $name = (string) session_name();
        $value = $_COOKIE[$name] ?? null;
        if (!is_string($value) || $value === '') {
            return;
        }

        if (preg_match('/^[A-Za-z0-9,-]+$/', $value) === 1) {
            return;
        }

        unset($_COOKIE[$name]);
        $_SERVER['HTTP_COOKIE'] = self::removeCookieFromHeader(
            (string) ($_SERVER['HTTP_COOKIE'] ?? ''),
            $name
        );
        session_id('');

        // Clear it at every plausible scope so the browser stops sending it.
        foreach (array_unique(['/', rtrim(self::cookiePath(), '/'), rtrim(dirname(self::cookiePath()), '/')]) as $scope) {
            if ($scope === '' || $scope === '.') {
                continue;
            }
            setcookie($name, '', [
                'expires'  => time() - 3600,
                'path'     => $scope === '/' ? '/' : $scope . '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }
    }

    /**
     * Remove the retired "mobistock_session" cookie.
     *
     * It was a JWT under a "/" path from the Next.js app this replaced. It is
     * no longer read, and leaving it in place only invites the next person to
     * misread it as the current session.
     */
    private static function expireLegacyCookie(): void
    {
        if (PHP_SAPI === 'cli' || headers_sent()) {
            return;
        }
        if (!str_contains((string) ($_SERVER['HTTP_COOKIE'] ?? ''), 'mobistock_session=')) {
            return;
        }
        setcookie('mobistock_session', '', [
            'expires'  => time() - 3600,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    /** Strip one cookie from a Cookie header string. */
    private static function removeCookieFromHeader(string $header, string $name): string
    {
        $kept = [];
        foreach (explode(';', $header) as $pair) {
            $eq = strpos($pair, '=');
            if ($eq !== false && trim(substr($pair, 0, $eq)) === $name) {
                continue;
            }
            if (trim($pair) !== '') {
                $kept[] = trim($pair);
            }
        }
        return implode('; ', $kept);
    }

    /**
     * Recover from a shadowed session cookie.
     *
     * A cookie scoped to "/" is sent to every path on the host. If this install
     * previously set one — or another PHP app on the same host did — the
     * browser sends both cookies and PHP reads whichever appears FIRST in the
     * header. When that is the stale one, its session file is long gone, the
     * CSRF token cannot match, and sign-in silently bounces back to the form
     * with no explanation. $_COOKIE holds only the winning value, so the
     * duplicate is invisible from PHP except in the raw header.
     *
     * When a duplicate is present we cannot tell which one PHP honoured, so we
     * expire both and start a clean session: a fresh cookie beats a correct
     * diagnosis of an unreadable one. Normal requests (a single cookie) are
     * untouched.
     */
    private static function dropShadowedCookie(): void
    {
        if (PHP_SAPI === 'cli' || headers_sent()) {
            return;
        }

        $name = (string) session_name();
        $header = (string) ($_SERVER['HTTP_COOKIE'] ?? '');
        $seen = 0;

        foreach (explode(';', $header) as $pair) {
            $eq = strpos($pair, '=');
            if ($eq !== false && trim(substr($pair, 0, $eq)) === $name) {
                $seen++;
            }
        }

        if ($seen < 2) {
            return;
        }

        $own = self::cookiePath();

        // Expire every scope the duplicate could have been issued under.
        foreach (array_unique(['/', rtrim($own, '/'), rtrim(dirname($own), '/')]) as $scope) {
            if ($scope === '' || $scope === '.') {
                continue;
            }
            setcookie($name, '', [
                'expires'  => time() - 3600,
                'path'     => $scope === '/' ? '/' : $scope . '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }

        // And do not resume whichever one PHP picked.
        unset($_COOKIE[$name]);
        session_id('');
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        self::start();
        return $_SESSION[$key] ?? $default;
    }

    public static function put(string $key, mixed $value): void
    {
        self::start();
        $_SESSION[$key] = $value;
    }

    public static function forget(string $key): void
    {
        self::start();
        unset($_SESSION[$key]);
    }

    public static function regenerate(): void
    {
        self::start();
        if (session_status() === PHP_SESSION_ACTIVE) {
            @session_regenerate_id(true);
        }
    }

    public static function destroy(): void
    {
        self::start();
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            @session_destroy();
        }
        self::$started = false;
    }

    /** Queue a one-shot message shown on the next rendered page. */
    public static function flash(string $type, string $message): void
    {
        self::start();
        $queue = $_SESSION['_flash'] ?? [];
        $queue[] = ['type' => $type, 'message' => $message];
        $_SESSION['_flash'] = $queue;
    }

    /** @return list<array{type:string,message:string}> */
    public static function takeFlash(): array
    {
        self::start();
        $queue = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
        return is_array($queue) ? $queue : [];
    }

    public static function csrfToken(): string
    {
        self::start();
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return (string) $_SESSION['_csrf'];
    }

    public static function verifyCsrf(?string $token): bool
    {
        self::start();

        // No token issued at all: the session did not survive the round trip,
        // so there is nothing to compare against. authFailed() reports that
        // case separately because the remedy is completely different.
        if (($_SESSION['_csrf'] ?? '') === '') {
            return false;
        }

        $expected = (string) $_SESSION['_csrf'];
        if (is_string($token) && hash_equals($expected, $token)) {
            return true;
        }

        // The session carried a token, but not the one the form submitted. If
        // this browser is presenting several session cookies, PHP may have
        // picked a different one on this request; those duplicates are expired
        // on the next request, after which the form works. Record why, so the
        // banner can say "try again" rather than "expired".
        if (self::hasDuplicateCookie()) {
            $_SESSION['_csrf_shadow'] = true;
        }

        return false;
    }

    /** False when PHP refused to start a session for this request. */
    public static function isActive(): bool
    {
        self::start();
        return self::$active;
    }

    /** True when the browser sent more than one cookie under our session name. */
    public static function hasDuplicateCookie(): bool
    {
        $name = (string) session_name();
        $seen = 0;
        foreach (explode(';', (string) ($_SERVER['HTTP_COOKIE'] ?? '')) as $pair) {
            $eq = strpos($pair, '=');
            if ($eq !== false && trim(substr($pair, 0, $eq)) === $name) {
                $seen++;
            }
        }
        return $seen > 1;
    }

    /** True when this request started a session PHP had no cookie for. */
    public static function isFreshSession(): bool
    {
        self::start();
        return !isset($_SESSION['_started_at']);
    }
}
