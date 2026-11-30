<?php
declare(strict_types=1);

namespace MobiStock\Http;

use MobiStock\Core\Auth;
use MobiStock\Core\Request;
use MobiStock\Core\Response;
use MobiStock\Core\Session;
use MobiStock\Core\View;

/**
 * Base controller: rendering, redirects, flash messages and CSRF checks in
 * one place so every action behaves consistently.
 */
abstract class Controller
{
    public function __construct(protected readonly Request $request)
    {
    }

    /** @param array<string, mixed> $data */
    protected function view(string $template, array $data = [], string $layout = 'app'): Response
    {
        $shared = [
            'user'        => Auth::user(),
            'currentPath' => $this->request->path,
            'flashes'     => Session::takeFlash(),
            'csrf'        => Session::csrfToken(),
            'title'       => $data['title'] ?? 'MobiStock',
        ];
        return Response::html(View::render($template, $data + $shared, $layout));
    }

    protected function redirect(string $to, ?string $message = null, string $type = 'success'): Response
    {
        if ($message !== null) {
            Session::flash($type, $message);
        }
        return Response::redirect($to);
    }

    /** Back to where a form was submitted from, preserving the form on error. */
    protected function back(array $errors = []): Response
    {
        Session::put('_errors', $errors);
        Session::put('_old', array_map(
            static fn ($v) => is_array($v) ? $v : (string) $v,
            $this->request->post
        ));
        $referer = $this->request->header('Referer');
        return Response::redirect($referer !== '' ? $referer : '/');
    }

    protected function backWithErrors(array $errors): Response
    {
        if ($this->request->wantsJson()) {
            return Response::json(['ok' => false, 'errors' => $errors], 422);
        }
        return $this->back($errors);
    }

    /**
     * Reject a POST without a matching CSRF token. Every state-changing form
     * in the application includes csrf_field(); the legacy app had none.
     */
    protected function verifyCsrf(): void
    {
        $token = $this->request->input('_token');
        if (Session::verifyCsrf(is_string($token) ? $token : null)) {
            return;
        }

        // Distinguish the two failures, because the fix differs. No session at
        // all means the cookie never came back; a session that lacks our token
        // means the browser is holding several cookies and PHP read another.
        if (!Session::isActive()) {
            throw new \MobiStock\Core\HttpException(
                419,
                'PHP could not start a session on this server, so forms cannot be verified. '
                . 'Check that session.save_path is writable — /health reports it.'
            );
        }

        if (Session::isFreshSession()) {
            throw new \MobiStock\Core\HttpException(
                419,
                'The browser did not return a session cookie, so the form could not be verified. '
                . 'Enable cookies for this site and reload the page.'
            );
        }

        throw new \MobiStock\Core\HttpException(
            419,
            Session::hasDuplicateCookie()
                ? 'This browser holds more than one session cookie for this site. The duplicates were cleared — reload the page and sign in again.'
                : 'The sign-in form was stale. Reload the page and sign in again.'
        );
    }

    /** @param array<string, mixed> $extra */
    protected function json(mixed $payload, int $status = 200): Response
    {
        return Response::json($payload, $status);
    }
}
