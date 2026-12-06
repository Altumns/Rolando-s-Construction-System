<?php
declare(strict_types=1);

function orders_ensure_schema(): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;
    $pdo = db();
    $pdo->exec("CREATE TABLE IF NOT EXISTS online_orders (
      id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
      order_number VARCHAR(32) NOT NULL,
      customer_user_id BIGINT UNSIGNED NULL,
      customer_name VARCHAR(120) NOT NULL,
      customer_phone VARCHAR(40) NULL,
      customer_email VARCHAR(254) NULL,
      fulfillment ENUM('pickup', 'delivery') NOT NULL DEFAULT 'pickup',
      status ENUM('pending', 'confirmed', 'packing', 'ready', 'out_for_delivery', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
      delivery_address VARCHAR(400) NULL,
      notes VARCHAR(500) NULL,
      subtotal DECIMAL(13,2) NOT NULL DEFAULT 0.00,
      vat_amount DECIMAL(13,2) NOT NULL DEFAULT 0.00,
      total DECIMAL(13,2) NOT NULL DEFAULT 0.00,
      tracking_code VARCHAR(40) NULL,
      created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
      updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      PRIMARY KEY (id),
      UNIQUE KEY uq_online_order_number (order_number),
      UNIQUE KEY uq_online_tracking (tracking_code),
      KEY idx_online_orders_status (status, created_at)
    ) ENGINE=InnoDB");
    $pdo->exec("CREATE TABLE IF NOT EXISTS online_order_items (
      id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
      order_id BIGINT UNSIGNED NOT NULL,
      product_id BIGINT UNSIGNED NOT NULL,
      product_name VARCHAR(180) NOT NULL,
      sku VARCHAR(64) NOT NULL,
      unit_snapshot VARCHAR(40) NOT NULL DEFAULT 'piece',
      quantity INT NOT NULL,
      unit_price DECIMAL(13,2) NOT NULL,
      line_total DECIMAL(13,2) NOT NULL,
      created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (id),
      KEY idx_ooi_order (order_id),
      KEY idx_ooi_product (product_id)
    ) ENGINE=InnoDB");
}

function orders_generate_number(): string
{
    return 'ORD-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
}

function orders_generate_tracking(): string
{
    return 'TRK' . strtoupper(bin2hex(random_bytes(5)));
}

function orders_status_label(string $status): string
{
    return match ($status) {
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'packing' => 'Packing',
        'ready' => 'Ready for Pickup',
        'out_for_delivery' => 'Out for Delivery',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
        default => ucfirst($status),
    };
}

function orders_create_from_cart(array $input, ?array $user): array
{
    orders_ensure_schema();
    $cart = shop_cart_contents();
    if (($cart['items'] ?? []) === []) {
        throw new DomainException('Your cart is empty.');
    }

    $name = trim((string) ($input['customer_name'] ?? ($user['full_name'] ?? '')));
    $phone = trim((string) ($input['customer_phone'] ?? ''));
    $email = trim((string) ($input['customer_email'] ?? ($user['email'] ?? '')));
    $fulfillment = (($input['fulfillment'] ?? 'pickup') === 'delivery') ? 'delivery' : 'pickup';
    $address = trim((string) ($input['delivery_address'] ?? ''));
    $notes = trim((string) ($input['notes'] ?? ''));

    if ($name === '' || mb_strlen($name) > 120) {
        throw new InvalidArgumentException('Enter your full name.');
    }
    if ($phone !== '' && mb_strlen($phone) > 40) {
        throw new InvalidArgumentException('Phone number is too long.');
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException('Enter a valid email address.');
    }
    if ($fulfillment === 'delivery' && $address === '') {
        throw new InvalidArgumentException('Delivery address is required for delivery orders.');
    }

    $subtotalCents = (int) ($cart['subtotal_cents'] ?? 0);
    $vatCents = (int) round($subtotalCents * 0.12);
    $totalCents = $subtotalCents + $vatCents;
    $orderNumber = orders_generate_number();
    $tracking = orders_generate_tracking();
    $userId = isset($user['id']) ? (int) $user['id'] : null;

    $pdo = db();
    $pdo->beginTransaction();
    try {
        $insert = $pdo->prepare(
            'INSERT INTO online_orders (
                order_number, customer_user_id, customer_name, customer_phone, customer_email,
                fulfillment, status, delivery_address, notes, subtotal, vat_amount, total, tracking_code
             ) VALUES (
                :on, :uid, :name, :phone, :email, :ful, :status, :addr, :notes, :sub, :vat, :total, :trk
             )'
        );
        $insert->execute([
            'on' => $orderNumber,
            'uid' => $userId,
            'name' => $name,
            'phone' => $phone !== '' ? $phone : null,
            'email' => $email !== '' ? $email : null,
            'ful' => $fulfillment,
            'status' => 'pending',
            'addr' => $address !== '' ? $address : null,
            'notes' => $notes !== '' ? $notes : null,
            'sub' => sales_cents_to_decimal($subtotalCents),
            'vat' => sales_cents_to_decimal($vatCents),
            'total' => sales_cents_to_decimal($totalCents),
            'trk' => $tracking,
        ]);
        $orderId = (int) $pdo->lastInsertId();

        $itemStmt = $pdo->prepare(
            'INSERT INTO online_order_items (
                order_id, product_id, product_name, sku, unit_snapshot, quantity, unit_price, line_total
             ) VALUES (
                :oid, :pid, :pname, :sku, :unit, :qty, :price, :ltotal
             )'
        );

        foreach ($cart['items'] as $item) {
            $product = $item['product'] ?? null;
            if ($product === null || empty($item['available'])) {
                throw new DomainException('One or more cart items are unavailable or out of stock. Update your cart and try again.');
            }
            $productId = (int) $item['product_id'];
            $qty = (int) $item['quantity'];
            inventory_move($productId, 'stock_out', $qty, $userId ?: 0, [
                'reference' => $orderNumber,
                'notes' => 'Online order reservation',
                'reason' => 'Online order',
            ]);
            $unitPrice = ((int) $item['unit_price_cents']) / 100;
            $lineTotal = ((int) $item['line_total_cents']) / 100;
            $itemStmt->execute([
                'oid' => $orderId,
                'pid' => $productId,
                'pname' => $product['name'],
                'sku' => $product['sku'],
                'unit' => $product['unit'] ?? 'piece',
                'qty' => $qty,
                'price' => number_format($unitPrice, 2, '.', ''),
                'ltotal' => number_format($lineTotal, 2, '.', ''),
            ]);
        }

        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }

    $_SESSION['shop_cart'] = [];
    return [
        'id' => $orderId,
        'order_number' => $orderNumber,
        'tracking_code' => $tracking,
        'total' => sales_cents_to_decimal($totalCents),
    ];
}

function orders_list(string $status = '', string $search = '', int $limit = 100): array
{
    orders_ensure_schema();
    $sql = 'SELECT * FROM online_orders WHERE 1=1';
    $params = [];
    if ($status !== '' && $status !== 'all') {
        $sql .= ' AND status = :status';
        $params['status'] = $status;
    }
    if ($search !== '') {
        $sql .= ' AND (order_number LIKE :q OR customer_name LIKE :q OR tracking_code LIKE :q OR customer_phone LIKE :q)';
        $params['q'] = '%' . $search . '%';
    }
    $sql .= ' ORDER BY created_at DESC LIMIT ' . max(1, min(200, $limit));
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
}

function orders_for_customer(?int $userId, string $email = ''): array
{
    orders_ensure_schema();
    if (!$userId && $email === '') {
        return [];
    }
    $sql = 'SELECT * FROM online_orders WHERE ';
    $params = [];
    if ($userId) {
        $sql .= 'customer_user_id = :uid';
        $params['uid'] = $userId;
        if ($email !== '') {
            $sql .= ' OR customer_email = :email';
            $params['email'] = $email;
        }
    } else {
        $sql .= 'customer_email = :email';
        $params['email'] = $email;
    }
    $sql .= ' ORDER BY created_at DESC LIMIT 50';
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
}

function orders_find_by_tracking(string $code): ?array
{
    orders_ensure_schema();
    $code = trim($code);
    if ($code === '') {
        return null;
    }
    $stmt = db()->prepare('SELECT * FROM online_orders WHERE tracking_code = :c OR order_number = :c LIMIT 1');
    $stmt->execute(['c' => $code]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}

function orders_get(int $id): ?array
{
    orders_ensure_schema();
    $stmt = db()->prepare('SELECT * FROM online_orders WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}

function orders_items(int $orderId): array
{
    orders_ensure_schema();
    $stmt = db()->prepare('SELECT * FROM online_order_items WHERE order_id = :id ORDER BY id');
    $stmt->execute(['id' => $orderId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
}

function orders_set_status(int $orderId, string $status): void
{
    orders_ensure_schema();
    $allowed = ['pending', 'confirmed', 'packing', 'ready', 'out_for_delivery', 'completed', 'cancelled'];
    if (!in_array($status, $allowed, true)) {
        throw new InvalidArgumentException('Invalid order status.');
    }
    $order = orders_get($orderId);
    if (!$order) {
        throw new DomainException('Order not found.');
    }
    if ($order['status'] === 'cancelled' || $order['status'] === 'completed') {
        throw new DomainException('This order can no longer be updated.');
    }
    if ($status === 'cancelled' && $order['status'] !== 'cancelled') {
        // restore stock
        foreach (orders_items($orderId) as $item) {
            inventory_move((int) $item['product_id'], 'stock_in', (int) $item['quantity'], (int) (current_user()['id'] ?? 0), [
                'reference' => $order['order_number'],
                'notes' => 'Order cancelled — stock restored',
                'reason' => 'Order cancel',
            ]);
        }
    }
    $stmt = db()->prepare('UPDATE online_orders SET status = :s WHERE id = :id');
    $stmt->execute(['s' => $status, 'id' => $orderId]);
}

function orders_status_counts(): array
{
    orders_ensure_schema();
    $rows = db()->query('SELECT status, COUNT(*) AS c FROM online_orders GROUP BY status')->fetchAll(PDO::FETCH_ASSOC) ?: [];
    $out = ['all' => 0];
    foreach ($rows as $r) {
        $out[$r['status']] = (int) $r['c'];
        $out['all'] += (int) $r['c'];
    }
    return $out;
}

function orders_render_staff_rows(array $orders): string
{
    if ($orders === []) {
        return '<tr><td colspan="7" class="px-5 py-8 text-center text-on-surface-muted">No online orders yet. When customers check out from the shop, orders appear here.</td></tr>';
    }
    $html = '';
    foreach ($orders as $o) {
        $status = h(orders_status_label((string) $o['status']));
        $html .= '<tr class="border-b border-border hover:bg-primary-tint/30">'
            . '<td class="px-5 py-4 font-mono text-mono-md text-primary whitespace-nowrap">' . h($o['order_number']) . '</td>'
            . '<td class="px-5 py-4 font-title text-title-md text-on-surface whitespace-nowrap">' . h($o['customer_name']) . '</td>'
            . '<td class="px-5 py-4 font-body text-body-md text-on-surface-muted whitespace-nowrap">' . h(ucfirst((string) $o['fulfillment'])) . '</td>'
            . '<td class="px-5 py-4"><span class="rcs-badge bg-primary-container text-on-primary-container">' . $status . '</span></td>'
            . '<td class="px-5 py-4 font-mono text-mono-md">' . h(sales_format_money($o['total'])) . '</td>'
            . '<td class="px-5 py-4 font-body text-body-md text-on-surface-muted">' . h(date('M j, Y g:ia', strtotime((string) $o['created_at']))) . '</td>'
            . '<td class="px-5 py-4"><form method="post" data-backend-form action="' . (str_starts_with((string)($GLOBALS['route'] ?? ''), '/owner/') ? '/owner/orders/status' : '/staff/orders/status') . '" class="flex flex-wrap gap-2 items-center">'
            . '<input type="hidden" name="order_id" value="' . (int) $o['id'] . '">'
            . '<select name="status" class="min-h-[36px] px-2 rounded-xl border border-border bg-surface text-on-surface text-sm">'
            . orders_status_options((string) $o['status'])
            . '</select>'
            . '<button type="submit" class="min-h-[36px] px-3 rounded-xl bg-primary text-on-primary text-sm font-label">Update</button>'
            . '</form></td></tr>';
    }
    return $html;
}

function orders_status_options(string $current): string
{
    $opts = [
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'packing' => 'Packing',
        'ready' => 'Ready for Pickup',
        'out_for_delivery' => 'Out for Delivery',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];
    $html = '';
    foreach ($opts as $value => $label) {
        $sel = $value === $current ? ' selected' : '';
        $html .= '<option value="' . h($value) . '"' . $sel . '>' . h($label) . '</option>';
    }
    return $html;
}
