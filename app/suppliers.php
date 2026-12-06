<?php
declare(strict_types=1);

function suppliers_ensure_schema(): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;
    $pdo = db();
    $pdo->exec("CREATE TABLE IF NOT EXISTS suppliers (
      id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
      name VARCHAR(160) NOT NULL,
      contact_name VARCHAR(120) NULL,
      phone VARCHAR(40) NULL,
      email VARCHAR(254) NULL,
      address VARCHAR(300) NULL,
      notes VARCHAR(500) NULL,
      is_active TINYINT(1) NOT NULL DEFAULT 1,
      created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
      updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      PRIMARY KEY (id),
      KEY idx_suppliers_active_name (is_active, name)
    ) ENGINE=InnoDB");
    $pdo->exec("CREATE TABLE IF NOT EXISTS supplier_products (
      supplier_id BIGINT UNSIGNED NOT NULL,
      product_id BIGINT UNSIGNED NOT NULL,
      created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (supplier_id, product_id),
      KEY idx_supplier_products_product (product_id, supplier_id),
      CONSTRAINT fk_supplier_products_supplier FOREIGN KEY (supplier_id)
        REFERENCES suppliers (id) ON UPDATE CASCADE ON DELETE CASCADE,
      CONSTRAINT fk_supplier_products_product FOREIGN KEY (product_id)
        REFERENCES products (id) ON UPDATE CASCADE ON DELETE CASCADE
    ) ENGINE=InnoDB");
    $pdo->exec("CREATE TABLE IF NOT EXISTS purchase_orders (
      id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
      po_number VARCHAR(32) NOT NULL,
      supplier_id BIGINT UNSIGNED NOT NULL,
      status ENUM('draft', 'ordered', 'partial', 'received', 'cancelled') NOT NULL DEFAULT 'draft',
      ordered_at DATETIME NULL,
      expected_at DATE NULL,
      notes VARCHAR(500) NULL,
      created_by BIGINT UNSIGNED NULL,
      created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
      updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      PRIMARY KEY (id),
      UNIQUE KEY uq_po_number (po_number),
      KEY idx_po_supplier_status (supplier_id, status)
    ) ENGINE=InnoDB");
    $pdo->exec("CREATE TABLE IF NOT EXISTS purchase_order_items (
      id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
      purchase_order_id BIGINT UNSIGNED NOT NULL,
      product_id BIGINT UNSIGNED NOT NULL,
      quantity_ordered INT NOT NULL,
      quantity_received INT NOT NULL DEFAULT 0,
      unit_cost DECIMAL(13,2) NOT NULL DEFAULT 0.00,
      created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (id),
      KEY idx_poi_po (purchase_order_id),
      KEY idx_poi_product (product_id)
    ) ENGINE=InnoDB");
}

function suppliers_list(bool $activeOnly = false): array
{
    suppliers_ensure_schema();
    $sql = 'SELECT * FROM suppliers';
    if ($activeOnly) {
        $sql .= ' WHERE is_active = 1';
    }
    $sql .= ' ORDER BY name ASC';
    $suppliers = db()->query($sql)->fetchAll(PDO::FETCH_ASSOC) ?: [];
    if ($suppliers === []) {
        return [];
    }

    $supplierIds = array_map(static fn(array $supplier): int => (int) $supplier['id'], $suppliers);
    $placeholders = implode(',', array_fill(0, count($supplierIds), '?'));
    $statement = db()->prepare(
        'SELECT sp.supplier_id, sp.product_id, p.name, p.sku, p.is_archived
         FROM supplier_products sp
         INNER JOIN products p ON p.id = sp.product_id
         WHERE sp.supplier_id IN (' . $placeholders . ')
         ORDER BY p.name'
    );
    $statement->execute($supplierIds);
    $productsBySupplier = [];
    foreach ($statement->fetchAll(PDO::FETCH_ASSOC) ?: [] as $product) {
        $supplierId = (int) $product['supplier_id'];
        $productsBySupplier[$supplierId]['ids'][] = (int) $product['product_id'];
        $productsBySupplier[$supplierId]['items'][] = $product;
    }
    foreach ($suppliers as &$supplier) {
        $products = $productsBySupplier[(int) $supplier['id']] ?? ['ids' => [], 'items' => []];
        $supplier['product_ids'] = $products['ids'];
        $supplier['supplied_items'] = $products['items'];
    }
    unset($supplier);
    return $suppliers;
}

function suppliers_get(int $id): ?array
{
    suppliers_ensure_schema();
    $stmt = db()->prepare('SELECT * FROM suppliers WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}

function suppliers_product_ids(int $supplierId): array
{
    suppliers_ensure_schema();
    $statement = db()->prepare('SELECT product_id FROM supplier_products WHERE supplier_id = :id ORDER BY product_id');
    $statement->execute(['id' => $supplierId]);
    return array_map('intval', $statement->fetchAll(PDO::FETCH_COLUMN) ?: []);
}

function supplier_supplies_product(int $supplierId, int $productId): bool
{
    suppliers_ensure_schema();
    $supplier = suppliers_get($supplierId);
    if ($supplier === null || (int) $supplier['is_active'] !== 1) {
        return false;
    }
    $productIds = suppliers_product_ids($supplierId);
    return $productIds === [] || in_array($productId, $productIds, true);
}

function suppliers_source_for_product(int $supplierId, int $productId): string
{
    if ($supplierId < 1) {
        return 'Local supplier (local purchase)';
    }
    $supplier = suppliers_get($supplierId);
    if ($supplier === null || (int) $supplier['is_active'] !== 1) {
        throw new InvalidArgumentException('Choose an active supplier or select the local supplier option.');
    }
    if (!supplier_supplies_product($supplierId, $productId)) {
        throw new InvalidArgumentException('That supplier is not listed as a source for the selected product.');
    }
    return (string) $supplier['name'];
}

function suppliers_render_options(array $suppliers, int $selectedId = 0): string
{
    $html = '<option value="0"' . ($selectedId === 0 ? ' selected' : '') . '>None — local supplier/source</option>';
    foreach ($suppliers as $supplier) {
        $ids = array_map('intval', $supplier['product_ids'] ?? []);
        $selected = (int) $supplier['id'] === $selectedId ? ' selected' : '';
        $html .= '<option value="' . (int) $supplier['id'] . '" data-product-ids="' . h(implode(',', $ids))
            . '" data-has-products="' . ($ids === [] ? '0' : '1') . '"' . $selected . '>'
            . h($supplier['name']) . '</option>';
    }
    return $html;
}

function suppliers_product_options(array $products, array $selectedIds = []): string
{
    $selectedIds = array_map('intval', $selectedIds);
    $html = '';
    foreach ($products as $product) {
        $id = (int) $product['id'];
        $checked = in_array($id, $selectedIds, true) ? ' checked' : '';
        $searchText = mb_strtolower($product['name'] . ' ' . $product['sku']);
        $html .= '<label data-supplier-product-option data-search-text="' . h($searchText)
            . '" class="flex cursor-pointer items-start gap-3 border-b border-border px-4 py-3 last:border-b-0 hover:bg-surface-subtle">'
            . '<input type="checkbox" name="product_ids[]" value="' . $id . '"' . $checked
            . ' class="rcs-supplier-product-checkbox mt-1">'
            . '<span class="flex min-w-0 flex-col"><span class="font-label text-body-md text-on-surface">'
            . h($product['name']) . '</span><span class="font-mono text-label-sm text-on-surface-muted">'
            . h($product['sku']) . '</span></span></label>';
    }
    return $html;
}

function suppliers_save(array $input): int
{
    suppliers_ensure_schema();
    $id = (int) ($input['id'] ?? 0);
    $name = trim((string) ($input['name'] ?? ''));
    $phone = trim((string) ($input['phone'] ?? ''));
    $email = trim((string) ($input['email'] ?? ''));
    $address = trim((string) ($input['address'] ?? ''));
    $notes = trim((string) ($input['notes'] ?? ''));
    $active = isset($input['is_active']) ? 1 : ($id > 0 ? (int) ($input['keep_active'] ?? 1) : 1);

    if ($name === '' || mb_strlen($name) > 160) {
        throw new InvalidArgumentException('Supplier name is required (max 160 characters).');
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException('Enter a valid supplier email or leave it blank.');
    }
    $productIds = $input['product_ids'] ?? [];
    if (!is_array($productIds)) {
        throw new InvalidArgumentException('Choose valid catalog products for this supplier.');
    }
    $productIds = array_values(array_unique(array_map(static function (mixed $value): int {
        if ((!is_string($value) && !is_int($value)) || !preg_match('/\A[1-9]\d{0,19}\z/', (string) $value)) {
            throw new InvalidArgumentException('Choose valid catalog products for this supplier.');
        }
        return (int) $value;
    }, $productIds)));
    if ($productIds !== []) {
        $placeholders = implode(',', array_fill(0, count($productIds), '?'));
        $statement = db()->prepare('SELECT id FROM products WHERE is_archived = 0 AND id IN (' . $placeholders . ')');
        $statement->execute($productIds);
        $validIds = array_map('intval', $statement->fetchAll(PDO::FETCH_COLUMN) ?: []);
        if (count($validIds) !== count($productIds)) {
            throw new InvalidArgumentException('One or more selected products are unavailable.');
        }
    }

    $pdo = db();
    $pdo->beginTransaction();
    try {
        if ($id > 0) {
            if (suppliers_get($id) === null) {
                throw new DomainException('The supplier could not be found.');
            }
            $stmt = $pdo->prepare(
                'UPDATE suppliers SET name=:n, phone=:p, email=:e, address=:a, notes=:notes, is_active=:act WHERE id=:id'
            );
            $stmt->execute([
                'n' => $name,
                'p' => $phone !== '' ? $phone : null,
                'e' => $email !== '' ? $email : null,
                'a' => $address !== '' ? $address : null,
                'notes' => $notes !== '' ? $notes : null,
                'act' => $active ? 1 : 0,
                'id' => $id,
            ]);
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO suppliers (name, phone, email, address, notes, is_active)
                 VALUES (:n, :p, :e, :a, :notes, 1)'
            );
            $stmt->execute([
                'n' => $name,
                'p' => $phone !== '' ? $phone : null,
                'e' => $email !== '' ? $email : null,
                'a' => $address !== '' ? $address : null,
                'notes' => $notes !== '' ? $notes : null,
            ]);
            $id = (int) $pdo->lastInsertId();
        }
        $pdo->prepare('DELETE FROM supplier_products WHERE supplier_id = :id')->execute(['id' => $id]);
        if ($productIds !== []) {
            $insert = $pdo->prepare('INSERT INTO supplier_products (supplier_id, product_id) VALUES (:supplier_id, :product_id)');
            foreach ($productIds as $productId) {
                $insert->execute(['supplier_id' => $id, 'product_id' => $productId]);
            }
        }
        $pdo->commit();
        return $id;
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $error;
    }
}

function po_generate_number(): string
{
    return 'PO-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
}

function po_list(int $limit = 50): array
{
    suppliers_ensure_schema();
    $sql = 'SELECT po.*, s.name AS supplier_name
            FROM purchase_orders po
            INNER JOIN suppliers s ON s.id = po.supplier_id
            ORDER BY po.created_at DESC
            LIMIT ' . max(1, min(100, $limit));
    return db()->query($sql)->fetchAll(PDO::FETCH_ASSOC) ?: [];
}

function po_create(array $input, int $actorId): int
{
    suppliers_ensure_schema();
    $supplierId = (int) ($input['supplier_id'] ?? 0);
    $productId = (int) ($input['product_id'] ?? 0);
    $qty = (int) ($input['quantity'] ?? 0);
    $unitCost = (float) ($input['unit_cost'] ?? 0);
    $notes = trim((string) ($input['notes'] ?? ''));
    $expected = trim((string) ($input['expected_at'] ?? ''));

    if ($supplierId < 1 || !suppliers_get($supplierId)) {
        throw new InvalidArgumentException('Select a valid supplier.');
    }
    if ($productId < 1 || !catalog_product($productId)) {
        throw new InvalidArgumentException('Select a valid product.');
    }
    if (!supplier_supplies_product($supplierId, $productId)) {
        throw new InvalidArgumentException('The selected supplier is not listed as a source for this product.');
    }
    if ($qty < 1) {
        throw new InvalidArgumentException('Quantity must be at least 1.');
    }
    if ($unitCost < 0) {
        throw new InvalidArgumentException('Unit cost cannot be negative.');
    }

    $pdo = db();
    $pdo->beginTransaction();
    try {
        $poNumber = po_generate_number();
        $stmt = $pdo->prepare(
            'INSERT INTO purchase_orders (po_number, supplier_id, status, ordered_at, expected_at, notes, created_by)
             VALUES (:num, :sid, :status, NOW(), :exp, :notes, :uid)'
        );
        $stmt->execute([
            'num' => $poNumber,
            'sid' => $supplierId,
            'status' => 'ordered',
            'exp' => $expected !== '' ? $expected : null,
            'notes' => $notes !== '' ? $notes : null,
            'uid' => $actorId > 0 ? $actorId : null,
        ]);
        $poId = (int) $pdo->lastInsertId();
        $item = $pdo->prepare(
            'INSERT INTO purchase_order_items (purchase_order_id, product_id, quantity_ordered, unit_cost)
             VALUES (:po, :pid, :qty, :cost)'
        );
        $item->execute([
            'po' => $poId,
            'pid' => $productId,
            'qty' => $qty,
            'cost' => number_format($unitCost, 2, '.', ''),
        ]);
        $pdo->commit();
        return $poId;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

function po_mark_received(int $poId, int $actorId): void
{
    suppliers_ensure_schema();
    $pdo = db();
    $stmt = $pdo->prepare('SELECT * FROM purchase_orders WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $poId]);
    $po = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$po) {
        throw new DomainException('Purchase order not found.');
    }
    $supplier = suppliers_get((int) $po['supplier_id']);
    if ($supplier === null) {
        throw new DomainException('The supplier for this purchase order no longer exists.');
    }
    if ($po['status'] === 'received' || $po['status'] === 'cancelled') {
        throw new DomainException('This purchase order is already closed.');
    }

    $items = $pdo->prepare('SELECT * FROM purchase_order_items WHERE purchase_order_id = :id');
    $items->execute(['id' => $poId]);
    $rows = $items->fetchAll(PDO::FETCH_ASSOC) ?: [];
    if ($rows === []) {
        throw new DomainException('Purchase order has no line items.');
    }

    $pdo->beginTransaction();
    try {
        foreach ($rows as $row) {
            $remaining = (int) $row['quantity_ordered'] - (int) $row['quantity_received'];
            if ($remaining <= 0) {
                continue;
            }
            inventory_move((int) $row['product_id'], 'stock_in', $remaining, $actorId, [
                'reference' => $po['po_number'],
                'supplier' => (string) $supplier['name'],
                'notes' => 'Received against purchase order',
                'reason' => 'Purchase order receive',
            ]);
            $upd = $pdo->prepare('UPDATE purchase_order_items SET quantity_received = quantity_ordered WHERE id = :id');
            $upd->execute(['id' => $row['id']]);
        }
        $pdo->prepare('UPDATE purchase_orders SET status = :s WHERE id = :id')->execute(['s' => 'received', 'id' => $poId]);
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

function suppliers_render_rows(array $rows): string
{
    if ($rows === []) {
        return '<tr><td colspan="5" class="px-5 py-8 text-center text-on-surface-muted">No suppliers yet. Add your first supplier below.</td></tr>';
    }
    $html = '';
    foreach ($rows as $s) {
        $active = ((int) $s['is_active'] === 1) ? 'Active' : 'Inactive';
        $html .= '<tr class="border-b border-border">'
            . '<td class="px-5 py-4 font-title text-title-md">' . h($s['name']) . '</td>'
            . '<td class="px-5 py-4 text-on-surface-muted">' . h((string) ($s['phone'] ?? '—')) . '</td>'
            . '<td class="px-5 py-4 text-on-surface-muted">' . h((string) ($s['email'] ?? '—')) . '</td>'
            . '<td class="px-5 py-4 text-on-surface-muted">' . (empty($s['supplied_items'])
                ? '—'
                : h(implode(', ', array_map(
                    static fn(array $product): string => $product['name'] . ' (' . $product['sku'] . ')',
                    $s['supplied_items']
                )))) . '</td>'
            . '<td class="px-5 py-4"><span class="rcs-badge ' . (((int)$s['is_active']===1)?'bg-success-container text-on-success-container':'bg-surface-subtle text-on-surface-muted') . '">' . $active . '</span></td>'
            . '</tr>';
    }
    return $html;
}

function po_render_rows(array $rows): string
{
    if ($rows === []) {
        return '<tr><td colspan="6" class="px-5 py-8 text-center text-on-surface-muted">No purchase orders yet.</td></tr>';
    }
    $html = '';
    foreach ($rows as $po) {
        $html .= '<tr class="border-b border-border">'
            . '<td class="px-5 py-4 font-mono text-primary">' . h($po['po_number']) . '</td>'
            . '<td class="px-5 py-4">' . h($po['supplier_name'] ?? '') . '</td>'
            . '<td class="px-5 py-4"><span class="rcs-badge bg-primary-container text-on-primary-container">' . h(ucfirst((string)$po['status'])) . '</span></td>'
            . '<td class="px-5 py-4 text-on-surface-muted">' . h($po['expected_at'] ? date('M j, Y', strtotime((string)$po['expected_at'])) : '—') . '</td>'
            . '<td class="px-5 py-4 text-on-surface-muted">' . h(date('M j, Y', strtotime((string)$po['created_at']))) . '</td>'
            . '<td class="px-5 py-4">';
        if (!in_array($po['status'], ['received', 'cancelled'], true)) {
            $html .= '<form method="post" data-backend-form action="/staff/purchase-orders/receive" class="inline">'
                . '<input type="hidden" name="po_id" value="' . (int)$po['id'] . '">'
                . '<button type="submit" class="min-h-[36px] px-3 rounded-xl bg-primary text-on-primary text-sm font-label">Mark received</button>'
                . '</form>';
        } else {
            $html .= '<span class="text-on-surface-muted text-sm">—</span>';
        }
        $html .= '</td></tr>';
    }
    return $html;
}
