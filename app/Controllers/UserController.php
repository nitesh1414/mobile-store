<?php
declare(strict_types=1);

namespace MobiStock\Controllers;

use MobiStock\Core\Auth;
use MobiStock\Core\Database;
use MobiStock\Core\HttpException;
use MobiStock\Core\Response;
use MobiStock\Core\Validate;
use MobiStock\Http\Controller;
use MobiStock\Services\Activity;

/**
 * Staff accounts. Roles decide what a person can reach; the matrix lives in
 * Core\Auth. Nobody can demote, disable or delete their own account, so an
 * admin can never lock themselves out of the store.
 */
final class UserController extends Controller
{
    private const ROLES = [
        'admin'      => 'Administrator — everything, including staff and settings',
        'manager'    => 'Manager — stock, purchases, pricing and reports',
        'cashier'    => 'Cashier — the till, sales and customer records',
        'technician' => 'Technician — read-only catalogue and stock',
    ];

    public function index(): Response
    {
        $users = Database::select(
            'SELECT u.*, (SELECT COUNT(*) FROM sales s WHERE s.created_by = u.id) sales_count,
                    (SELECT MAX(s.sale_date) FROM sales s WHERE s.created_by = u.id) last_sale
               FROM users u ORDER BY u.is_active DESC, u.name'
        );

        $activity = Database::select(
            "SELECT a.*, u.name FROM activity_log a LEFT JOIN users u ON u.id = a.user_id
              ORDER BY a.id DESC LIMIT 12"
        );

        return $this->view('users/index', [
            'title'    => 'Staff',
            'users'    => $users,
            'activity' => $activity,
            'roles'    => self::ROLES,
        ]);
    }

    public function create(): Response
    {
        return $this->form(null);
    }

    public function edit(array $params): Response
    {
        $user = Database::first('SELECT * FROM users WHERE id = ?', [(int) ($params['id'] ?? 0)]);
        if ($user === null) {
            throw new HttpException(404, 'That staff member does not exist.');
        }
        return $this->form($user);
    }

    /** @param array<string,mixed>|null $user */
    private function form(?array $user): Response
    {
        return $this->view('users/form', [
            'title' => $user === null ? 'New staff account' : 'Edit ' . $user['name'],
            'staff' => $user,
            'roles' => self::ROLES,
        ]);
    }

    public function store(): Response
    {
        $this->verifyCsrf();

        $v = new Validate($this->request->post);
        $v->required('name', 'Name')
          ->required('email', 'Email')
          ->email('email', 'Email')
          ->required('password', 'Password')
          ->minLength('password', 'Password', 8)
          ->in('role', 'Role', array_keys(self::ROLES));

        if ($v->fails()) {
            return $this->back($v->errors());
        }

        $email = strtolower($this->request->string('email'));
        if (Database::first('SELECT id FROM users WHERE email = ?', [$email]) !== null) {
            return $this->back(['email' => 'That email already has an account.']);
        }

        $id = Database::insert(
            'INSERT INTO users (name, email, password_hash, role, phone, is_active, created_at)
             VALUES (?, ?, ?, ?, ?, 1, ?)',
            [
                $this->request->string('name'),
                $email,
                password_hash($this->request->string('password'), PASSWORD_BCRYPT),
                $this->request->string('role', 'cashier'),
                $this->request->string('phone') ?: null,
                date('Y-m-d H:i:s'),
            ]
        );

        Activity::record(Auth::id(), 'user.created', 'user', $id, 'Added ' . $this->request->string('name'));

        return $this->redirect('/users', 'Staff account created.');
    }

    public function update(array $params): Response
    {
        $this->verifyCsrf();
        $id = (int) ($params['id'] ?? 0);
        $user = Database::first('SELECT * FROM users WHERE id = ?', [$id]);
        if ($user === null) {
            throw new HttpException(404, 'That staff member does not exist.');
        }

        $v = new Validate($this->request->post);
        $v->required('name', 'Name')->required('email', 'Email')->email('email', 'Email')
          ->in('role', 'Role', array_keys(self::ROLES));
        if ($v->fails()) {
            return $this->back($v->errors());
        }

        $email = strtolower($this->request->string('email'));
        $clash = Database::first('SELECT id FROM users WHERE email = ? AND id <> ?', [$email, $id]);
        if ($clash !== null) {
            return $this->back(['email' => 'That email already has an account.']);
        }

        $role = $this->request->string('role', 'cashier');
        if ($id === Auth::id() && $role !== 'admin') {
            return $this->back(['role' => 'You cannot remove your own administrator role.']);
        }

        $password = $this->request->string('password');
        if ($password !== '' && mb_strlen($password) < 8) {
            return $this->back(['password' => 'A new password needs at least 8 characters.']);
        }

        $sql = 'UPDATE users SET name = ?, email = ?, role = ?, phone = ?, is_active = ?';
        $paramsSql = [
            $this->request->string('name'), $email, $role,
            $this->request->string('phone') ?: null,
            $id === Auth::id() ? 1 : ($this->request->bool('is_active') ? 1 : 0),
        ];

        if ($password !== '') {
            $sql .= ', password_hash = ?';
            $paramsSql[] = password_hash($password, PASSWORD_BCRYPT);
        }
        $sql .= ' WHERE id = ?';
        $paramsSql[] = $id;

        Database::execute($sql, $paramsSql);
        Activity::record(Auth::id(), 'user.updated', 'user', $id, 'Updated ' . $this->request->string('name'));

        return $this->redirect('/users', 'Staff account updated.');
    }

    /** Enable or disable an account without deleting its history. */
    public function toggle(array $params): Response
    {
        $this->verifyCsrf();
        $id = (int) ($params['id'] ?? 0);

        if ($id === Auth::id()) {
            return $this->back(['user' => 'You cannot disable your own account.']);
        }

        $user = Database::first('SELECT * FROM users WHERE id = ?', [$id]);
        if ($user === null) {
            throw new HttpException(404, 'That staff member does not exist.');
        }

        $active = (int) $user['is_active'] === 1 ? 0 : 1;
        Database::execute('UPDATE users SET is_active = ? WHERE id = ?', [$active, $id]);

        Activity::record(Auth::id(), 'user.toggled', 'user', $id,
            ($active === 1 ? 'Enabled ' : 'Disabled ') . $user['name']);

        return $this->redirect('/users', $user['name'] . ($active === 1 ? ' can sign in again.' : ' has been disabled.'));
    }
}
