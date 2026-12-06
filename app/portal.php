<?php
declare(strict_types=1);

/** Read-only / light-write helpers for portal pages. Never drops data. */

function portal_units_summary(): array
{
    $rows = db()->query(
        "SELECT p.unit,
                COUNT(*) AS product_count,
                COALESCE(SUM(i.quantity), 0) AS total_qty
         FROM products p
         LEFT JOIN inventory i ON i.product_id = p.id
         WHERE p.is_archived = 0
         GROUP BY p.unit
         ORDER BY p.unit ASC"
    )->fetchAll(PDO::FETCH_ASSOC) ?: [];
    return $rows;
}

function portal_units_products(string $unit): array
{
    $stmt = db()->prepare(
        "SELECT p.id, p.sku, p.name, p.unit, COALESCE(i.quantity, 0) AS quantity
         FROM products p
         LEFT JOIN inventory i ON i.product_id = p.id
         WHERE p.is_archived = 0 AND p.unit = :unit
         ORDER BY p.name ASC
         LIMIT 200"
    );
    $stmt->execute(['unit' => $unit]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
}

function portal_deliveries(string $status = ''): array
{
    if (!function_exists('orders_ensure_schema')) {
        return [];
    }
    orders_ensure_schema();
    $sql = "SELECT * FROM online_orders WHERE fulfillment = 'delivery'";
    $params = [];
    if ($status !== '' && $status !== 'all') {
        $sql .= ' AND status = :status';
        $params['status'] = $status;
    }
    $sql .= ' ORDER BY created_at DESC LIMIT 100';
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
}

function portal_owner_report(): array
{
    $pdo = db();
    $products = (int) $pdo->query('SELECT COUNT(*) FROM products WHERE is_archived = 0')->fetchColumn();
    $low = 0;
    try {
        $low = count(catalog_low_stock_products());
    } catch (Throwable $e) {
        $low = 0;
    }
    $stockValue = $pdo->query(
        "SELECT COALESCE(SUM(i.quantity * p.cost_price), 0)
         FROM inventory i INNER JOIN products p ON p.id = i.product_id WHERE p.is_archived = 0"
    )->fetchColumn();

    $salesToday = $pdo->query(
        "SELECT COUNT(*) AS cnt, COALESCE(SUM(total), 0) AS total
         FROM sales
         WHERE DATE(sold_at) = CURDATE() AND status = 'completed'"
    )->fetch(PDO::FETCH_ASSOC) ?: ['cnt' => 0, 'total' => 0];

    // sales table may use different status column - fallback
    if ($salesToday === false) {
        $salesToday = ['cnt' => 0, 'total' => 0];
    }

    try {
        $salesWeek = $pdo->query(
            "SELECT COUNT(*) AS cnt, COALESCE(SUM(total), 0) AS total
             FROM sales
             WHERE sold_at >= (CURDATE() - INTERVAL 7 DAY) AND status = 'completed'"
        )->fetch(PDO::FETCH_ASSOC) ?: ['cnt' => 0, 'total' => 0];
    } catch (Throwable $e) {
        $salesWeek = ['cnt' => 0, 'total' => 0];
    }

    $staffCount = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role IN ('owner','staff') AND is_active = 1")->fetchColumn();
    $customerCount = (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'")->fetchColumn();

    $onlineOrders = 0;
    try {
        if (function_exists('orders_ensure_schema')) {
            orders_ensure_schema();
            $onlineOrders = (int) $pdo->query('SELECT COUNT(*) FROM online_orders')->fetchColumn();
        }
    } catch (Throwable $e) {
        $onlineOrders = 0;
    }

    return [
        'products' => $products,
        'low_stock' => $low,
        'stock_value' => (float) $stockValue,
        'sales_today_count' => (int) ($salesToday['cnt'] ?? 0),
        'sales_today_total' => (float) ($salesToday['total'] ?? 0),
        'sales_week_count' => (int) ($salesWeek['cnt'] ?? 0),
        'sales_week_total' => (float) ($salesWeek['total'] ?? 0),
        'staff_count' => $staffCount,
        'customer_count' => $customerCount,
        'online_orders' => $onlineOrders,
    ];
}

function portal_owner_dashboard_data(): array
{
    $pdo = db();
    $salesToday = $pdo->query(
        "SELECT COUNT(*) AS count, COALESCE(SUM(total), 0) AS total
         FROM sales
         WHERE DATE(sold_at) = CURDATE() AND status = 'completed'"
    )->fetch(PDO::FETCH_ASSOC) ?: ['count' => 0, 'total' => 0];

    orders_ensure_schema();
    $orderSummary = $pdo->query(
        "SELECT
            SUM(CASE WHEN status IN ('pending', 'confirmed', 'packing') THEN 1 ELSE 0 END) AS to_pack,
            SUM(CASE WHEN status IN ('pending', 'confirmed', 'packing') AND fulfillment = 'pickup' THEN 1 ELSE 0 END) AS pickup,
            SUM(CASE WHEN status IN ('pending', 'confirmed', 'packing') AND fulfillment = 'delivery' THEN 1 ELSE 0 END) AS delivery,
            SUM(CASE WHEN status = 'out_for_delivery' THEN 1 ELSE 0 END) AS active_deliveries
         FROM online_orders"
    )->fetch(PDO::FETCH_ASSOC) ?: [];
    $lowStock = catalog_low_stock_products();

    return [
        'sales_count' => (int) ($salesToday['count'] ?? 0),
        'sales_total' => (float) ($salesToday['total'] ?? 0),
        'orders_to_pack' => (int) ($orderSummary['to_pack'] ?? 0),
        'pickup_orders' => (int) ($orderSummary['pickup'] ?? 0),
        'delivery_orders' => (int) ($orderSummary['delivery'] ?? 0),
        'active_deliveries' => (int) ($orderSummary['active_deliveries'] ?? 0),
        'low_stock_count' => count($lowStock),
        'low_stock_products' => array_slice($lowStock, 0, 4),
        'recent_orders' => orders_list('', '', 4),
    ];
}

function portal_staff_shift_report(): array
{
    $pdo = db();
    $user = current_user();
    $uid = (int) ($user['id'] ?? 0);

    $mineToday = ['cnt' => 0, 'total' => 0];
    $allToday = ['cnt' => 0, 'total' => 0];
    try {
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) AS cnt, COALESCE(SUM(total), 0) AS total
             FROM sales WHERE user_id = :uid AND DATE(sold_at) = CURDATE() AND status = 'completed'"
        );
        $stmt->execute(['uid' => $uid]);
        $mineToday = $stmt->fetch(PDO::FETCH_ASSOC) ?: $mineToday;

        $allToday = $pdo->query(
            "SELECT COUNT(*) AS cnt, COALESCE(SUM(total), 0) AS total
             FROM sales WHERE DATE(sold_at) = CURDATE() AND status = 'completed'"
        )->fetch(PDO::FETCH_ASSOC) ?: $allToday;
    } catch (Throwable $e) {
        // keep zeros
    }

    $recent = [];
    try {
        $stmt = $pdo->prepare(
            "SELECT receipt_number, total, sold_at AS created_at
             FROM sales WHERE user_id = :uid AND status = 'completed'
             ORDER BY sold_at DESC LIMIT 15"
        );
        $stmt->execute(['uid' => $uid]);
        $recent = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    } catch (Throwable $e) {
        $recent = [];
    }

    return [
        'mine_today_count' => (int) ($mineToday['cnt'] ?? 0),
        'mine_today_total' => (float) ($mineToday['total'] ?? 0),
        'store_today_count' => (int) ($allToday['cnt'] ?? 0),
        'store_today_total' => (float) ($allToday['total'] ?? 0),
        'recent' => $recent,
    ];
}

function portal_list_users(string $roleFilter = ''): array
{
    $sql = 'SELECT id, username, email, full_name, role, is_active, last_login_at, created_at FROM users WHERE 1=1';
    $params = [];
    if (in_array($roleFilter, ['owner', 'staff', 'customer'], true)) {
        $sql .= ' AND role = :role';
        $params['role'] = $roleFilter;
    }
    $sql .= ' ORDER BY role ASC, full_name ASC LIMIT 300';
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
}

function portal_set_user_active(int $id, bool $active, int $actorId): void
{
    if ($id < 1) {
        throw new InvalidArgumentException('Choose a valid user.');
    }
    if ($id === $actorId && !$active) {
        throw new DomainException('You cannot deactivate your own account.');
    }
    $stmt = db()->prepare('SELECT id, role FROM users WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        throw new DomainException('User not found.');
    }
    // Protect last active owner
    if ($row['role'] === 'owner' && !$active) {
        $owners = (int) db()->query("SELECT COUNT(*) FROM users WHERE role = 'owner' AND is_active = 1")->fetchColumn();
        if ($owners <= 1) {
            throw new DomainException('You cannot deactivate the last active owner account.');
        }
    }
    $upd = db()->prepare('UPDATE users SET is_active = :a WHERE id = :id');
    $upd->execute(['a' => $active ? 1 : 0, 'id' => $id]);
}

function portal_settings_get(): array
{
    $out = [
        'store_name' => 'Rolando Construction Supply',
        'store_phone' => '',
        'store_address' => '',
        'receipt_footer' => 'Thank you for your purchase.',
        'vat_rate' => '12',
    ];
    try {
        foreach (db()->query('SELECT setting_key, setting_value FROM settings')->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $out[$row['setting_key']] = $row['setting_value'];
        }
    } catch (Throwable $e) {
        // settings table always exists in schema
    }
    return $out;
}

function portal_settings_save(array $input): void
{
    $allowed = [
        'store_name' => 180,
        'store_phone' => 40,
        'store_address' => 300,
        'receipt_footer' => 300,
        'vat_rate' => 10,
    ];
    $pdo = db();
    $stmt = $pdo->prepare(
        'INSERT INTO settings (setting_key, setting_value, description)
         VALUES (:k, :v, :d)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
    );
    foreach ($allowed as $key => $max) {
        $val = trim((string) ($input[$key] ?? ''));
        if (mb_strlen($val) > $max) {
            throw new InvalidArgumentException(ucfirst(str_replace('_', ' ', $key)) . ' is too long.');
        }
        if ($key === 'vat_rate' && $val !== '' && !preg_match('/^\d{1,2}(\.\d{1,2})?$/', $val)) {
            throw new InvalidArgumentException('VAT rate must be a number such as 12 or 12.00.');
        }
        $stmt->execute([
            'k' => $key,
            'v' => $val,
            'd' => 'Store setting updated from Owner Settings',
        ]);
    }
}

function portal_update_profile(array $input, int $userId): void
{
    $fullName = trim((string) ($input['full_name'] ?? ''));
    $email = strtolower(trim((string) ($input['email'] ?? '')));
    if ($fullName === '' || mb_strlen($fullName) > 120) {
        throw new InvalidArgumentException('Enter your full name (up to 120 characters).');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
        throw new InvalidArgumentException('Enter a valid email address.');
    }
    // unique email check
    $chk = db()->prepare('SELECT id FROM users WHERE email = :e AND id <> :id LIMIT 1');
    $chk->execute(['e' => $email, 'id' => $userId]);
    if ($chk->fetchColumn()) {
        throw new DomainException('That email is already used by another account.');
    }
    $upd = db()->prepare('UPDATE users SET full_name = :n, email = :e WHERE id = :id');
    $upd->execute(['n' => $fullName, 'e' => $email, 'id' => $userId]);

    $newPass = (string) ($input['new_password'] ?? '');
    $confirm = (string) ($input['new_password_confirm'] ?? '');
    if ($newPass !== '' || $confirm !== '') {
        if (strlen($newPass) < 8 || strlen($newPass) > 72) {
            throw new InvalidArgumentException('New password must be between 8 and 72 characters.');
        }
        if (!hash_equals($newPass, $confirm)) {
            throw new InvalidArgumentException('The new passwords did not match.');
        }
        $hash = password_hash($newPass, PASSWORD_DEFAULT);
        db()->prepare('UPDATE users SET password_hash = :h WHERE id = :id')->execute(['h' => $hash, 'id' => $userId]);
    }

    // refresh session user snapshot if present
    if (!empty($_SESSION['user']) && (int) ($_SESSION['user']['id'] ?? 0) === $userId) {
        $_SESSION['user']['full_name'] = $fullName;
        $_SESSION['user']['email'] = $email;
    }
}

function portal_money(float $amount): string
{
    return '₱' . number_format($amount, 2);
}
