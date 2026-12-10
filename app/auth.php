<?php
declare(strict_types=1);

function current_user(): ?array
{
    return isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : null;
}

function user_home_path(array $user): string
{
    return match ($user['role'] ?? '') {
        'owner' => '/owner/dashboard',
        'staff' => '/staff/dashboard',
        'customer' => '/',
        default => '/shop',
    };
}

function require_role(array $allowedRoles): void
{
    $user = current_user();
    if ($user === null) {
        $_SESSION['_flash_login_error'] ??= 'Please sign in to access that page.';
        redirect('/login');
    }
    if (!in_array($user['role'] ?? '', $allowedRoles, true)) {
        $_SESSION['_flash_login_error'] = 'Your account does not have permission to open that page.';
        redirect(user_home_path($user));
    }
}

function create_managed_user_account(
    string $fullName,
    string $username,
    string $email,
    string $password,
    string $passwordConfirmation,
    string $role
): void {
    $fullName = trim($fullName);
    $username = trim($username);
    $email = strtolower(trim($email));

    if (!in_array($role, ['staff', 'customer'], true)) {
        throw new InvalidArgumentException('Choose either a Staff or Customer account.');
    }
    if ($fullName === '' || mb_strlen($fullName) > 120) {
        throw new InvalidArgumentException('Enter your full name (up to 120 characters).');
    }
    if (!preg_match('/\A[a-zA-Z0-9._-]{3,50}\z/', $username)) {
        throw new InvalidArgumentException('Username must be 3–50 characters using letters, numbers, dot, underscore, or hyphen.');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
        throw new InvalidArgumentException('Enter a valid email address.');
    }
    if (strlen($password) < 8 || strlen($password) > 72) {
        throw new InvalidArgumentException('Password must be between 8 and 72 characters.');
    }
    if (!hash_equals($password, $passwordConfirmation)) {
        throw new InvalidArgumentException('The passwords did not match.');
    }

    $statement = db()->prepare(
        'INSERT INTO users (username, email, full_name, password_hash, role)
         VALUES (:username, :email, :full_name, :password_hash, :role)'
    );
    $statement->execute([
        'username' => $username,
        'email' => $email,
        'full_name' => $fullName,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'role' => $role,
    ]);
}

function register_customer_account(
    string $fullName,
    string $username,
    string $email,
    string $password,
    string $passwordConfirmation
): void {
    create_managed_user_account($fullName, $username, $email, $password, $passwordConfirmation, 'customer');
}

function authenticate(string $identifier, string $password): ?array
{
    $statement = db()->prepare(
        'SELECT id, username, email, full_name, role, password_hash, is_active
         FROM users
         WHERE username = :username OR email = :email
         LIMIT 1'
    );
    $statement->execute(['username' => $identifier, 'email' => $identifier]);
    $record = $statement->fetch();

    if (!$record || !(bool) $record['is_active'] || !password_verify($password, $record['password_hash'])) {
        return null;
    }

    if (password_needs_rehash($record['password_hash'], PASSWORD_DEFAULT)) {
        $update = db()->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');
        $update->execute(['hash' => password_hash($password, PASSWORD_DEFAULT), 'id' => $record['id']]);
    }

    $loginUpdate = db()->prepare('UPDATE users SET last_login_at = CURRENT_TIMESTAMP WHERE id = :id');
    $loginUpdate->execute(['id' => $record['id']]);

    unset($record['password_hash'], $record['is_active']);
    return $record;
}

function user_initials(?array $user): string
{
    $name = trim((string) ($user['full_name'] ?? 'RCS User'));
    $parts = preg_split('/\s+/', $name) ?: [];
    $initials = '';
    foreach (array_slice($parts, 0, 2) as $part) {
        $initials .= mb_strtoupper(mb_substr($part, 0, 1, 'UTF-8'), 'UTF-8');
    }
    return $initials !== '' ? $initials : 'U';
}
