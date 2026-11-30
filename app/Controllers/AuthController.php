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

    public function showLogin(): Response
    {
        if (Auth::check()) {
            return Response::redirect('/dashboard');
        }
        return Response::html(View::render('auth/login', [
            'title'   => 'Sign in',
            'flashes' => Session::takeFlash(),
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
