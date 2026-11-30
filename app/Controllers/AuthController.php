<?php
declare(strict_types=1);

namespace MobiStock\Controllers;

use MobiStock\Core\Auth;
use MobiStock\Core\Config;
use MobiStock\Core\Database;
use MobiStock\Core\HttpException;
use MobiStock\Core\Request;
use MobiStock\Core\Response;
use MobiStock\Core\Session;
use MobiStock\Core\View;
use MobiStock\Http\Controller;
use MobiStock\Services\Activity;

final class AuthController extends Controller
{
    public function home(): Response
    {
        return Response::redirect(Auth::check() ? '/dashboard' : '/login');
    }

    /** @return list<array{type:string,message:string}> */
    private function loginFlashes(): array
    {
        $flashes = Session::takeFlash();

        // The browser came back without a usable session. This lives in the
        // query string on purpose: a session flash cannot survive the very
        // failure it is meant to explain.
        if ($this->request->string('retry') === 'session') {
            array_unshift($flashes, [
                'type'    => 'error',
                'message' => 'Your browser did not keep the sign-in session, so the form was rejected. '
                    . 'Clear cookies for this site and try again.',
            ]);
        }

        // A rejected CSRF token from App::errorResponse(), reported here for
        // the same reason: a flash stored in a dead session explains nothing.
        if ($this->request->string('expired') === '1') {
            array_unshift($flashes, [
                'type'    => 'error',
                'message' => 'That form had expired, so it was not submitted. Please try again.',
            ]);
        }

        return $flashes;
    }

    public function showLogin(): Response
    {
        if (Auth::check()) {
            return Response::redirect('/dashboard');
        }
        return Response::html(View::render('auth/login', [
            'title'   => 'Sign in',
            'flashes' => $this->loginFlashes(),
            'csrf'    => Session::csrfToken(),
            'errors'  => Session::get('_errors', []),
            'email'   => (string) Session::get('_old_email', ''),
            'store'   => \MobiStock\Core\Settings::storeName(),
            'demoUsers' => $this->demoUsers(),
        ], 'minimal'));
    }

    public function login(): Response
    {
        $this->verifyCsrf();

        $email = $this->request->string('email');
        $password = (string) $this->request->input('password', '');

        $errors = [];
        if ($email === '') {
            $errors['email'] = 'Email is required.';
        }
        if ($password === '') {
            $errors['password'] = 'Password is required.';
        }

        if ($errors !== []) {
            Session::put('_errors', $errors);
            Session::put('_old_email', $email);
            return Response::redirect('/login');
        }

        // A fresh session carries no token for the form that was just posted,
        // which means the browser and the server disagree about the session
        // cookie. Say so on the way back: a silent return to an identical form
        // is indistinguishable from a button that does nothing.
        if (Session::get('_started_at') === null) {
            return Response::redirect('/login?retry=session');
        }

        $user = Auth::attempt($email, $password);
        if ($user === null) {
            // Deliberately vague: do not reveal whether the address exists.
            Session::put('_errors', ['email' => 'Those credentials do not match an active account.']);
            Session::put('_old_email', $email);
            return Response::redirect('/login');
        }

        $intended = (string) Session::get('intended', '/dashboard');
        Session::forget('intended');
        Session::forget('_errors');
        Session::forget('_old_email');

        Activity::record((int) $user['id'], 'auth.login', 'user', (int) $user['id'], 'Signed in');

        return $this->redirect($intended !== '' ? $intended : '/dashboard', 'Welcome back, ' . $user['name'] . '.');
    }

    public function logout(): Response
    {
        $id = Auth::id();
        if ($id > 0) {
            Activity::record($id, 'auth.logout', 'user', $id, 'Signed out');
        }
        Auth::logout();
        Session::flash('success', 'You have been signed out.');
        return Response::redirect('/login');
    }

    /**
     * Health probe for uptime checks and the test suite.
     */
    public function health(): Response
    {
        $status = ['status' => 'ok', 'app' => 'MobiStock', 'php' => PHP_VERSION, 'time' => date('c')];

        // Sign-in trouble is nearly always a session that cannot be written or
        // a cookie the browser will not send back, so expose both here. This is
        // a health probe for the operator, not a secret: it names paths, never
        // their contents.
        $savePath = (string) ini_get('session.save_path');
        $sessionFileDir = $savePath !== '' ? $savePath : (string) sys_get_temp_dir();
        $status['session'] = [
            'save_path'  => $sessionFileDir,
            'writable'   => is_writable($sessionFileDir),
            'cookie_path' => (string) (\MobiStock\Core\Session::cookiePath()),
            'base_path'  => \MobiStock\Core\Request::basePath(),
            'started'    => session_status() === PHP_SESSION_ACTIVE,
        ];

        try {
            $status['database'] = 'connected';
            $status['users'] = (int) Database::scalar('SELECT COUNT(*) FROM users');
            $status['products'] = (int) Database::scalar('SELECT COUNT(*) FROM products');
            $status['sales'] = (int) Database::scalar('SELECT COUNT(*) FROM sales');
        } catch (\Throwable $e) {
            $status['status'] = 'degraded';
            $status['database'] = 'error: ' . $e->getMessage();
        }
        return $this->json($status);
    }

    /**
     * Demo credentials shown on the sign-in screen, but only when the demo
     * seed is detected. Real deployments will not see this.
     *
     * @return list<array{email:string,password:string,role:string}>
     */
    private function demoUsers(): array
    {
        try {
            $seeded = Database::scalar("SELECT value FROM settings WHERE `key` = 'demo_seed'");
        } catch (\Throwable) {
            return [];
        }
        if ($seeded !== '1') {
            return [];
        }
        return [
            ['email' => 'admin@mobistock.local', 'password' => 'admin123', 'role' => 'Admin'],
            ['email' => 'manager@mobistock.local', 'password' => 'manager123', 'role' => 'Manager'],
            ['email' => 'cashier@mobistock.local', 'password' => 'cashier123', 'role' => 'Cashier'],
        ];
    }
}
