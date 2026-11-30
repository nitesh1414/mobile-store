<?php
declare(strict_types=1);

namespace MobiStock\Core;

/**
 * Authentication and role-based authorization.
 *
 * Passwords are bcrypt (password_hash). The legacy application stored plain
 * text passwords and compared them with ==; sessions held only a user id.
 */
final class Auth
{
    /** Role -> capability matrix. Every route is checked against this. */
    private const CAPABILITIES = [
        'admin' => [
            'dashboard.view', 'pos.view', 'sales.view', 'sales.create', 'sales.cancel',
            'sales.return', 'purchases.view', 'purchases.create', 'purchases.cancel',
            'products.view', 'products.manage', 'stock.view', 'stock.adjust',
            'customers.view', 'customers.manage', 'suppliers.view', 'suppliers.manage',
            'payments.view', 'payments.record', 'expenses.view', 'expenses.manage',
            'reports.view', 'users.view', 'users.manage', 'settings.manage',
            'activity.view', 'masters.manage',
        ],
        'manager' => [
            'dashboard.view', 'pos.view', 'sales.view', 'sales.create', 'sales.cancel',
            'sales.return', 'purchases.view', 'purchases.create',
            'products.view', 'products.manage', 'stock.view', 'stock.adjust',
            'customers.view', 'customers.manage', 'suppliers.view', 'suppliers.manage',
            'payments.view', 'payments.record', 'expenses.view', 'expenses.manage',
            'reports.view', 'masters.manage',
        ],
        'cashier' => [
            'dashboard.view', 'pos.view', 'sales.view', 'sales.create',
            'products.view', 'stock.view',
            'customers.view', 'customers.manage',
            'payments.view', 'payments.record',
        ],
        'technician' => [
            'dashboard.view', 'products.view', 'stock.view', 'stock.adjust',
        ],
    ];

    /** @var array<string, mixed>|null */
    private static ?array $user = null;

    /** @return array<string, mixed>|null */
    public static function user(): ?array
    {
        if (self::$user !== null) {
            return self::$user;
        }

        $id = Session::get('user_id');
        if (!is_numeric($id)) {
            return null;
        }

        $row = Database::first(
            'SELECT id, name, email, role, phone, is_active
               FROM users WHERE id = ? LIMIT 1',
            [(int) $id]
        );

        if ($row === null || (int) $row['is_active'] !== 1) {
            self::logout();
            return null;
        }

        self::$user = $row;
        return self::$user;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    /**
     * Verify credentials and start an authenticated session.
     *
     * @return array<string, mixed>|null the authenticated user, or null
     */
    public static function attempt(string $email, string $password): ?array
    {
        $row = Database::first(
            'SELECT id, name, email, role, password_hash, is_active
               FROM users WHERE email = ? LIMIT 1',
            [$email]
        );

        // Constant-time compare even when the address is unknown, so response
        // timing does not reveal which addresses exist.
        $hash = $row['password_hash'] ?? '$2y$12$invalidinvalidinvalidinvalidinvalidinvalidinvalidinvalidin';
        $ok = password_verify($password, (string) $hash);

        if ($ok === false || $row === null || (int) $row['is_active'] !== 1) {
            return null;
        }

        // Transparently upgrade hashes when the cost factor changes.
        if (password_needs_rehash((string) $row['password_hash'], PASSWORD_DEFAULT)) {
            Database::execute(
                'UPDATE users SET password_hash = ? WHERE id = ?',
                [password_hash($password, PASSWORD_DEFAULT), (int) $row['id']]
            );
        }

        Session::regenerate();
        Session::put('user_id', (int) $row['id']);
        Session::put('login_at', time());
        Database::execute('UPDATE users SET last_login_at = NOW() WHERE id = ?', [(int) $row['id']]);
        self::$user = null;

        return self::user();
    }

    public static function logout(): void
    {
        self::$user = null;
        Session::destroy();
    }

    public static function id(): int
    {
        return (int) (self::user()['id'] ?? 0);
    }

    /** @return array<string, mixed>|null */
    public static function current(): ?array
    {
        return self::user();
    }

    public static function role(): string
    {
        return (string) (self::user()['role'] ?? 'guest');
    }

    public static function can(string $capability): bool
    {
        $role = self::role();
        $allowed = self::CAPABILITIES[$role] ?? [];
        return in_array($capability, $allowed, true);
    }

    /**
     * Enforce a capability, throwing a 403 when the signed-in role lacks it.
     */
    public static function authorize(string $capability): void
    {
        if (!self::check()) {
            throw new HttpException(401, 'Please sign in to continue.');
        }
        if (!self::can($capability)) {
            throw new HttpException(403, 'Your role (' . self::role() . ') cannot do that.');
        }
    }

    /** @return array<string, list<string>> */
    public static function capabilities(): array
    {
        return self::CAPABILITIES;
    }
}
