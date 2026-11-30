<?php
declare(strict_types=1);

namespace MobiStock\Core;

use MobiStock\Http\Controller;
use MobiStock\Http\Router;
use MobiStock\Http\Routes;

/**
 * Application kernel: request in, response out. No framework, no Composer.
 */
final class App
{
    private Router $router;

    public function __construct(private readonly string $root)
    {
    }

    public function handle(): Response
    {
        $request = Request::capture();
        Session::start();

        try {
            $this->router = new Router();
            Routes::register($this->router);

            $match = $this->router->match($request->method, $request->path);
            if ($match === null) {
                throw new HttpException(404, 'Page not found: ' . $request->path);
            }

            [$controllerClass, $action, $params, $capability] = $match;

            if ($capability !== null && !Auth::check()) {
                Session::put('intended', $request->path);
                return Response::redirect('/login');
            }
            if ($capability !== null) {
                Auth::authorize($capability);
            }

            /** @var Controller $controller */
            $controller = new $controllerClass($request);
            $response = $controller->{$action}($params);
            if (!$response instanceof Response) {
                throw new \RuntimeException($controllerClass . '::' . $action . ' must return a Response.');
            }
            return $response;
        } catch (HttpException $e) {
            return $this->errorResponse($request, $e->status, $e->getMessage());
        } catch (\Throwable $e) {
            $this->log($e);
            $message = Config::bool('APP_DEBUG', false)
                ? $e->getMessage() . ' @ ' . basename($e->getFile()) . ':' . $e->getLine()
                : 'Something went wrong on our side. The error has been logged.';
            return $this->errorResponse($request, 500, $message);
        }
    }

    private function errorResponse(Request $request, int $status, string $message): Response
    {
        if ($request->wantsJson()) {
            return Response::json(['ok' => false, 'error' => $message], $status);
        }

        // A lost session or an expired CSRF token is not a dead end: send the
        // user back to the sign-in form with the reason, where a fresh token is
        // issued. Showing a bare 419 page there used to be a trap, because the
        // browser's session cookie had already gone and no form could recover.
        if ($status === 401 || $status === 419) {
            Session::flash('error', $message);
            // The flash rides in the session. When the session itself is what
            // failed, it will not survive the redirect either, so the reason
            // also goes in the query string where nothing can lose it.
            return Response::redirect($status === 419 ? '/login?expired=1' : '/login');
        }

        if ($status === 403) {
            Session::flash('error', $message);
        }

        try {
            $body = View::render('errors/error', [
                'status'  => $status,
                'message' => $message,
                'user'    => Auth::user(),
                // The layout appends "· MobiStock" itself, so the title here
                // is just the status. Spelling out the app name too rendered
                // as "403 · MobiStock · MobiStock".
                'title'   => (string) $status,
            ], $status === 404 ? 'minimal' : 'app');
        } catch (\Throwable) {
            $body = '<!doctype html><meta charset="utf-8"><title>' . $status . '</title>'
                . '<h1>' . $status . '</h1><p>' . e($message) . '</p>';
        }
        return Response::html($body, $status);
    }

    private function log(\Throwable $e): void
    {
        $dir = $this->root . '/storage/logs';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        $line = sprintf(
            "[%s] %s: %s in %s:%d\n%s\n",
            date('c'),
            $e::class,
            $e->getMessage(),
            $e->getFile(),
            $e->getLine(),
            $e->getTraceAsString()
        );
        @file_put_contents($dir . '/app.log', $line, FILE_APPEND);
    }
}
