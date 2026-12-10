<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__) . '/app/db.php';
require_once dirname(__DIR__) . '/app/catalog.php';
require_once dirname(__DIR__) . '/app/inventory.php';
require_once dirname(__DIR__) . '/app/suppliers.php';

$pdo = db();
$root = dirname(__DIR__);
$suffix = bin2hex(random_bytes(5));
$categoryName = 'Stage 3 Test ' . $suffix;
$editedCategoryName = 'Stage 3 Edited ' . $suffix;
$sku = 'STG3-' . strtoupper($suffix);
$actorUsername = 'stage3_owner_' . $suffix;
$portalStaffUsername = 'stage3_portal_staff_' . $suffix;
$actorId = 0;
$portalStaffId = 0;
$managedUserIds = [];
$categoryId = 0;
$productId = 0;
$supplierId = 0;
$purchaseOrderId = 0;
$settingsSnapshot = [];
$settingsSnapshotCaptured = false;
$server = null;
$passed = 0;
$portSocket = stream_socket_server('tcp://127.0.0.1:0', $errno, $errorMessage);
if ($portSocket === false) throw new RuntimeException('Could not reserve a test port: ' . $errorMessage);
$address = stream_socket_get_name($portSocket, false);
$port = (int) substr((string) strrchr((string) $address, ':'), 1);
fclose($portSocket);
$cookieJar = tempnam(sys_get_temp_dir(), 'rcs-stage3-cookie-');
$anonymousCookieJar = tempnam(sys_get_temp_dir(), 'rcs-stage3-anon-');
$serverLog = tempnam(sys_get_temp_dir(), 'rcs-stage3-server-');
ob_start();

function check(bool $condition, string $message): void
{
    global $passed;
    if (!$condition) throw new RuntimeException('FAIL: ' . $message);
    $passed++;
    echo 'PASS: ' . $message . PHP_EOL;
}

function expect_failure(callable $operation, string $message, array $types = [Throwable::class]): void
{
    try {
        $operation();
    } catch (Throwable $error) {
        foreach ($types as $type) {
            if ($error instanceof $type) {
                check(true, $message);
                return;
            }
        }
        throw new RuntimeException('Unexpected exception for ' . $message . ': ' . get_class($error) . ' ' . $error->getMessage());
    }
    check(false, $message);
}

function web_request(string $path, string $jar, string $method = 'GET', array $data = []): array
{
    global $port;
    $curl = curl_init('http://127.0.0.1:' . $port . $path);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_COOKIEFILE => $jar,
        CURLOPT_COOKIEJAR => $jar,
        CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_TIMEOUT => 7,
        CURLOPT_CUSTOMREQUEST => $method,
    ]);
    if ($method === 'POST') curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
    $result = curl_exec($curl);
    if ($result === false) {
        $error = curl_error($curl);
        curl_close($curl);
        throw new RuntimeException('Web request failed: ' . $error);
    }
    $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    $headerSize = (int) curl_getinfo($curl, CURLINFO_HEADER_SIZE);
    curl_close($curl);
    $headers = substr($result, 0, $headerSize);
    preg_match('/^Location:\s*(.+)$/mi', $headers, $location);
    return [
        'status' => $status,
        'location' => trim($location[1] ?? ''),
        'body' => substr($result, $headerSize),
    ];
}

function form_token(string $html): string
{
    if (!preg_match('/name="csrf_token" value="([a-f0-9]{64})"/', $html, $match)) {
        throw new RuntimeException('Form is missing its CSRF token.');
    }
    return $match[1];
}

try {
    $userInsert = $pdo->prepare(
        "INSERT INTO users (username, email, full_name, password_hash, role)
         VALUES (:username, :email, :name, :hash, 'owner')"
    );
    $userInsert->execute([
        'username' => $actorUsername,
        'email' => $actorUsername . '@example.test',
        'name' => 'Stage 3 Test Owner',
        'hash' => password_hash('Stage3TestPassword!2026', PASSWORD_DEFAULT),
    ]);
    $actorId = (int) $pdo->lastInsertId();
    $staffInsert = $pdo->prepare(
        "INSERT INTO users (username, email, full_name, password_hash, role)
         VALUES (:username, :email, :name, :hash, 'staff')"
    );
    $staffInsert->execute([
        'username' => $portalStaffUsername,
        'email' => $portalStaffUsername . '@example.test',
        'name' => 'Stage 3 Portal Staff',
        'hash' => password_hash('Stage3TestPassword!2026', PASSWORD_DEFAULT),
    ]);
    $portalStaffId = (int) $pdo->lastInsertId();

    $categoryId = catalog_save_category(['name' => $categoryName, 'description' => 'Test category description']);
    check((int) catalog_category($categoryId)['is_active'] === 1, 'category creation');
    check(count(catalog_categories($suffix)) === 1, 'category search');
    catalog_save_category(['category_id' => $categoryId, 'name' => $editedCategoryName, 'description' => 'Edited description']);
    check(catalog_category($categoryId)['name'] === $editedCategoryName, 'category editing');
    expect_failure(
        fn() => catalog_save_category(['name' => $editedCategoryName]),
        'duplicate category names are rejected',
        [DomainException::class]
    );

    $productId = catalog_save_product([
        'category_id' => $categoryId,
        'sku' => $sku,
        'name' => 'Stage 3 Test Product ' . $suffix,
        'unit' => 'pcs',
        'cost_price' => '10.25',
        'selling_price' => '15.50',
        'reorder_level' => '25',
    ]);
    check((int) catalog_product($productId)['quantity'] === 0, 'product creation initializes inventory at zero');
    check(count(catalog_products($sku)) === 1, 'product listing and SKU search');
    expect_failure(
        fn() => catalog_save_product([
            'category_id' => $categoryId,
            'sku' => $sku,
            'name' => 'Duplicate SKU Product',
            'unit' => 'pcs',
            'cost_price' => '1',
            'selling_price' => '2',
            'reorder_level' => '0',
        ]),
        'duplicate SKUs are rejected',
        [DomainException::class]
    );
    expect_failure(
        fn() => catalog_save_product([
            'category_id' => $categoryId,
            'sku' => 'NEG-' . $suffix,
            'name' => 'Negative Price Product',
            'unit' => 'pcs',
            'cost_price' => '0',
            'selling_price' => '-1',
            'reorder_level' => '0',
        ]),
        'negative prices are rejected',
        [InvalidArgumentException::class]
    );

    expect_failure(
        fn() => $pdo->prepare('DELETE FROM categories WHERE id = ?')->execute([$categoryId]),
        'category deletion is blocked while products reference it',
        [PDOException::class]
    );
    catalog_set_category_active($categoryId, false);
    check((int) catalog_category($categoryId)['is_active'] === 0, 'category deactivation preserves referenced category');
    catalog_set_category_active($categoryId, true);

    inventory_move($productId, 'stock_in', '20', $actorId, ['reference' => 'TEST-DELIVERY-1']);
    check((int) catalog_product($productId)['quantity'] === 20, 'Stock In applies a positive whole-number quantity');
    $lowStock = catalog_low_stock_products();
    check(in_array($productId, array_map(static fn(array $row): int => (int) $row['id'], $lowStock), true), 'low-stock status uses the product reorder threshold');
    $firstMovement = $pdo->prepare('SELECT user_id, quantity_before, quantity_after FROM inventory_history WHERE product_id = :id ORDER BY id DESC LIMIT 1');
    $firstMovement->execute(['id' => $productId]);
    $history = $firstMovement->fetch();
    check((int) $history['user_id'] === $actorId && (int) $history['quantity_before'] === 0 && (int) $history['quantity_after'] === 20, 'movement history records the authenticated actor and stock snapshots');

    catalog_save_product([
        'product_id' => $productId,
        'category_id' => $categoryId,
        'sku' => $sku,
        'name' => 'Stage 3 Edited Product ' . $suffix,
        'unit' => 'pcs',
        'cost_price' => '11.00',
        'selling_price' => '16.00',
        'reorder_level' => '5',
    ]);
    $editedProduct = catalog_product($productId);
    check($editedProduct['name'] === 'Stage 3 Edited Product ' . $suffix && (int) $editedProduct['quantity'] === 20, 'product editing changes details without changing stock');
    check(!in_array($productId, array_map(static fn(array $row): int => (int) $row['id'], catalog_low_stock_products()), true), 'healthy product leaves the low-stock list');

    inventory_move($productId, 'stock_out', '7', $actorId, ['reason' => 'Damaged during test']);
    check((int) catalog_product($productId)['quantity'] === 13, 'Stock Out applies the requested quantity');
    inventory_move($productId, 'adjustment', '10', $actorId, ['reason' => 'Test count reconciliation']);
    check((int) catalog_product($productId)['quantity'] === 10, 'stock adjustment records the new physical count');

    foreach ([['stock_in', '0'], ['stock_in', '-1'], ['stock_out', '1.5']] as [$type, $amount]) {
        expect_failure(
            fn() => inventory_move($productId, $type, $amount, $actorId, ['reference' => 'TEST-INVALID', 'reason' => 'Test']),
            'invalid quantity is rejected: ' . $type . ' ' . $amount,
            [InvalidArgumentException::class]
        );
    }
    expect_failure(
        fn() => inventory_move($productId, 'stock_out', '11', $actorId, ['reason' => 'Excess test removal']),
        'Stock Out rejects insufficient stock',
        [DomainException::class]
    );
    check((int) catalog_product($productId)['quantity'] === 10, 'rejected stock movement leaves quantity unchanged');

    $historyCount = (int) $pdo->query('SELECT COUNT(*) FROM inventory_history WHERE product_id = ' . (int) $productId)->fetchColumn();
    expect_failure(
        fn() => inventory_move($productId, 'stock_in', '2', PHP_INT_MAX, ['reference' => 'TEST-ROLLBACK']),
        'history insert failure is raised for transaction rollback'
    );
    check((int) catalog_product($productId)['quantity'] === 10, 'failed history insert rolls the stock update back');
    check((int) $pdo->query('SELECT COUNT(*) FROM inventory_history WHERE product_id = ' . (int) $productId)->fetchColumn() === $historyCount, 'failed movement writes no partial history row');

    catalog_set_product_archived($productId, true);
    check(catalog_products($sku) === [], 'archived products are hidden from active listing');
    check(count(catalog_products($sku, 0, true)) === 1, 'archived products remain available in the archived listing');
    catalog_set_product_archived($productId, false);

    $command = [PHP_BINARY, '-S', '127.0.0.1:' . $port, 'router.php'];
    $server = proc_open($command, [0 => ['pipe', 'r'], 1 => ['file', $serverLog, 'a'], 2 => ['file', $serverLog, 'a']], $pipes, $root);
    if (!is_resource($server)) throw new RuntimeException('Could not start the temporary web server.');
    fclose($pipes[0]);
    $ready = false;
    for ($attempt = 0; $attempt < 50; $attempt++) {
        $socket = @fsockopen('127.0.0.1', $port, $errno, $errorMessage, 0.1);
        if ($socket !== false) { fclose($socket); $ready = true; break; }
        usleep(100000);
    }
    if (!$ready) throw new RuntimeException('Temporary web server did not start.');

    $anonymous = web_request('/owner/products', $anonymousCookieJar);
    check($anonymous['status'] === 303 && parse_url($anonymous['location'], PHP_URL_PATH) === '/login', 'unauthorized Owner product access is rejected');
    $login = web_request('/login', $cookieJar);
    $loginResponse = web_request('/login', $cookieJar, 'POST', [
        'csrf_token' => form_token($login['body']),
        'username' => $actorUsername,
        'password' => 'Stage3TestPassword!2026',
    ]);
    check($loginResponse['status'] === 303 && parse_url($loginResponse['location'], PHP_URL_PATH) === '/owner/dashboard', 'temporary Owner can authenticate for route checks');

    $dashboardProduct = catalog_product($productId);
    catalog_save_product([
        'product_id' => $productId,
        'category_id' => $categoryId,
        'sku' => $dashboardProduct['sku'],
        'name' => $dashboardProduct['name'],
        'unit' => $dashboardProduct['unit'],
        'cost_price' => $dashboardProduct['cost_price'],
        'selling_price' => $dashboardProduct['selling_price'],
        'reorder_level' => '15',
    ]);
    $expectedLowStockCount = count(catalog_low_stock_products());
    $dashboardPage = web_request('/owner/dashboard', $cookieJar);
    check(
        $dashboardPage['status'] === 200
            && str_contains($dashboardPage['body'], number_format($expectedLowStockCount) . ' Items')
            && str_contains($dashboardPage['body'], 'rcs-owner-page')
            && !str_contains($dashboardPage['body'], 'ORD-4092')
            && !str_contains($dashboardPage['body'], 'Sample data · UI preview'),
        'Owner dashboard metrics and stock alerts are database-backed'
    );
    $dashboardLowStock = web_request('/owner/low-stock', $cookieJar);
    check(
        str_contains($dashboardLowStock['body'], $dashboardProduct['name'])
            && str_contains($dashboardLowStock['body'], '/owner/stock-in?item=' . rawurlencode($sku)),
        'low-stock Restock action opens the selected product'
    );
    catalog_save_product([
        'product_id' => $productId,
        'category_id' => $categoryId,
        'sku' => $dashboardProduct['sku'],
        'name' => $dashboardProduct['name'],
        'unit' => $dashboardProduct['unit'],
        'cost_price' => $dashboardProduct['cost_price'],
        'selling_price' => $dashboardProduct['selling_price'],
        'reorder_level' => '5',
    ]);

    $portalPages = [
        ['/owner/units', 'Units of Measure'],
        ['/owner/deliveries', 'Deliveries'],
        ['/owner/reports', 'Operational Reports'],
        ['/owner/users', 'Staff &amp; Users'],
        ['/owner/settings', 'Store Settings'],
        ['/owner/profile', 'Owner Profile'],
        ['/owner/orders', 'Customer Orders'],
        ['/owner/suppliers', 'Suppliers'],
        ['/staff/reports', 'Shift Reports'],
        ['/staff/profile', 'Staff Profile'],
        ['/staff/orders', 'Online Orders'],
        ['/staff/suppliers', 'Suppliers'],
    ];
    foreach ($portalPages as [$path, $heading]) {
        $page = web_request($path, $cookieJar);
        check(
            $page['status'] === 200 && str_contains($page['body'], $heading) && str_contains($page['body'], 'min-h-screen'),
            $path . ' opens its existing page with viewport-height layout'
        );
    }
    $staffSupplierPage = web_request('/staff/suppliers', $cookieJar);
    check(
        !str_contains($staffSupplierPage['body'], 'Contact person')
            && !str_contains($staffSupplierPage['body'], '>Contact</th>'),
        'staff supplier page no longer shows the unused contact-person field'
    );

    $settingsKeys = ['store_name', 'store_phone', 'store_address', 'receipt_footer', 'vat_rate'];
    $settingsSnapshotStmt = $pdo->prepare(
        'SELECT setting_key, setting_value, description FROM settings WHERE setting_key IN (?, ?, ?, ?, ?)'
    );
    $settingsSnapshotStmt->execute($settingsKeys);
    $settingsSnapshot = $settingsSnapshotStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    $settingsSnapshotCaptured = true;
    $settingsValues = [
        'store_name' => 'Rolando Construction Supply',
        'store_phone' => '',
        'store_address' => '',
        'receipt_footer' => 'Thank you for your purchase.',
        'vat_rate' => '12',
    ];
    foreach ($settingsSnapshot as $setting) {
        $settingsValues[$setting['setting_key']] = $setting['setting_value'];
    }
    $settingsPage = web_request('/owner/settings', $cookieJar);
    $settingsPost = web_request('/owner/settings/save', $cookieJar, 'POST', [
        'csrf_token' => form_token($settingsPage['body']),
        ...$settingsValues,
    ]);
    check(
        $settingsPost['status'] === 303
            && parse_url($settingsPost['location'], PHP_URL_PATH) === '/owner/settings',
        'Owner store settings submit through their authenticated save route'
    );

    $supplierPage = web_request('/owner/suppliers', $cookieJar);
    check(
        str_contains($supplierPage['body'], 'action="/owner/suppliers/save"')
            && str_contains($supplierPage['body'], 'data-backend-form')
            && str_contains($supplierPage['body'], 'name="product_ids[]"')
            && str_contains($supplierPage['body'], 'type="checkbox"')
            && str_contains($supplierPage['body'], 'data-supplier-product-search')
            && str_contains($supplierPage['body'], $sku),
        'Owner supplier form has searchable product checkboxes'
    );
    check(
        !str_contains($supplierPage['body'], 'Contact person')
            && !str_contains($supplierPage['body'], '>Contact</th>'),
        'Owner supplier form and list no longer show the contact-person field'
    );
    $supplierName = 'Stage 3 Supplier ' . $suffix;
    $supplierPost = web_request('/owner/suppliers/save', $cookieJar, 'POST', [
        'csrf_token' => form_token($supplierPage['body']),
        'name' => $supplierName,
        'phone' => '555-0100',
        'email' => $portalStaffUsername . '@example.test',
        'address' => 'Stage 3 Test Address',
        'product_ids' => [(string) $productId],
    ]);
    $supplierStmt = $pdo->prepare('SELECT id, phone, email, address FROM suppliers WHERE name = ?');
    $supplierStmt->execute([$supplierName]);
    $savedSupplier = $supplierStmt->fetch(PDO::FETCH_ASSOC);
    $supplierId = (int) ($savedSupplier['id'] ?? 0);
    check(
        $supplierPost['status'] === 303
            && parse_url($supplierPost['location'], PHP_URL_PATH) === '/owner/suppliers'
            && $supplierId > 0
            && $savedSupplier['email'] === $portalStaffUsername . '@example.test',
        'Owner supplier form creates a supplier record'
    );
    $supplierProductStmt = $pdo->prepare('SELECT COUNT(*) FROM supplier_products WHERE supplier_id = ? AND product_id = ?');
    $supplierProductStmt->execute([$supplierId, $productId]);
    check((int) $supplierProductStmt->fetchColumn() === 1, 'supplier-to-product association is persisted');
    $purchaseOrderPage = web_request('/staff/purchase-orders?supplier_id=' . $supplierId . '&product_id=' . $productId, $cookieJar);
    check(
        $purchaseOrderPage['status'] === 200
            && str_contains($purchaseOrderPage['body'], 'data-product-ids="' . $productId . '"')
            && str_contains($purchaseOrderPage['body'], 'value="' . $productId . '" selected'),
        'purchase-order product selection uses the supplier product mapping'
    );
    $purchaseOrderPost = web_request('/staff/purchase-orders/create', $cookieJar, 'POST', [
        'csrf_token' => form_token($purchaseOrderPage['body']),
        'supplier_id' => (string) $supplierId,
        'product_id' => (string) $productId,
        'quantity' => '2',
        'unit_cost' => '12.50',
    ]);
    $purchaseOrderStmt = $pdo->prepare('SELECT id FROM purchase_orders WHERE supplier_id = ? ORDER BY id DESC LIMIT 1');
    $purchaseOrderStmt->execute([$supplierId]);
    $purchaseOrderId = (int) $purchaseOrderStmt->fetchColumn();
    check(
        $purchaseOrderPost['status'] === 303
            && parse_url($purchaseOrderPost['location'], PHP_URL_PATH) === '/staff/purchase-orders'
            && $purchaseOrderId > 0,
        'purchase order saves against its selected supplier and product'
    );

    $profilePage = web_request('/owner/profile', $cookieJar);
    $profileName = 'Updated Stage 3 Owner ' . $suffix;
    $profilePost = web_request('/owner/profile/save', $cookieJar, 'POST', [
        'csrf_token' => form_token($profilePage['body']),
        'full_name' => $profileName,
        'email' => $actorUsername . '@example.test',
    ]);
    $ownerNameStmt = $pdo->prepare('SELECT full_name FROM users WHERE id = ?');
    $ownerNameStmt->execute([$actorId]);
    check(
        $profilePost['status'] === 303
            && parse_url($profilePost['location'], PHP_URL_PATH) === '/owner/profile'
            && $ownerNameStmt->fetchColumn() === $profileName,
        'Owner profile updates reach the profile save handler'
    );

    $staffProfilePage = web_request('/staff/profile', $cookieJar);
    $staffProfilePost = web_request('/staff/profile/save', $cookieJar, 'POST', [
        'csrf_token' => form_token($staffProfilePage['body']),
        'full_name' => $profileName,
        'email' => 'invalid-email',
    ]);
    check(
        $staffProfilePost['status'] === 303
            && parse_url($staffProfilePost['location'], PHP_URL_PATH) === '/staff/profile',
        'Staff profile validation returns to the existing profile page'
    );

    $usersPage = web_request('/owner/users', $cookieJar);
    check(str_contains($usersPage['body'], 'action="/owner/users/create"') && str_contains($usersPage['body'], 'data-backend-form'), 'Staff & Users page includes a backend-connected account form');
    $accountLookup = $pdo->prepare('SELECT id, role, password_hash FROM users WHERE username = ?');
    foreach (['staff', 'customer'] as $managedRole) {
        $managedUsername = 'stage3_new_' . $managedRole . '_' . $suffix;
        $managedPost = web_request('/owner/users/create', $cookieJar, 'POST', [
            'csrf_token' => form_token($usersPage['body']),
            'role' => $managedRole,
            'full_name' => 'Stage 3 Created ' . ucfirst($managedRole),
            'username' => $managedUsername,
            'email' => $managedUsername . '@example.test',
            'password' => 'Stage3TestPassword!2026',
            'password_confirmation' => 'Stage3TestPassword!2026',
        ]);
        $accountLookup->execute([$managedUsername]);
        $managedAccount = $accountLookup->fetch(PDO::FETCH_ASSOC);
        if ($managedAccount) {
            $managedUserIds[] = (int) $managedAccount['id'];
        }
        check(
            $managedPost['status'] === 303
                && parse_url($managedPost['location'], PHP_URL_PATH) === '/owner/users'
                && ($managedAccount['role'] ?? '') === $managedRole
                && password_verify('Stage3TestPassword!2026', $managedAccount['password_hash'] ?? ''),
            'Owner can create a ' . $managedRole . ' account with a password hash'
        );
    }

    $forbiddenRolePost = web_request('/owner/users/create', $cookieJar, 'POST', [
        'csrf_token' => form_token($usersPage['body']),
        'role' => 'owner',
        'full_name' => 'Stage 3 Forbidden Owner',
        'username' => 'stage3_forbidden_' . $suffix,
        'email' => 'stage3_forbidden_' . $suffix . '@example.test',
        'password' => 'Stage3TestPassword!2026',
        'password_confirmation' => 'Stage3TestPassword!2026',
    ]);
    $forbiddenRolePage = web_request('/owner/users', $cookieJar);
    check(
        $forbiddenRolePost['status'] === 303
            && str_contains($forbiddenRolePage['body'], 'Choose either a Staff or Customer account.')
            && !str_contains($forbiddenRolePage['body'], 'stage3_forbidden_' . $suffix),
        'Owner account creation rejects privileged roles'
    );

    $duplicatePost = web_request('/owner/users/create', $cookieJar, 'POST', [
        'csrf_token' => form_token($usersPage['body']),
        'role' => 'staff',
        'full_name' => 'Stage 3 Duplicate',
        'username' => 'stage3_new_staff_' . $suffix,
        'email' => 'stage3_duplicate_' . $suffix . '@example.test',
        'password' => 'Stage3TestPassword!2026',
        'password_confirmation' => 'Stage3TestPassword!2026',
    ]);
    $duplicatePage = web_request('/owner/users', $cookieJar);
    check(
        $duplicatePost['status'] === 303
            && str_contains($duplicatePage['body'], 'That username or email is already registered.'),
        'Owner account creation reports duplicate usernames or emails'
    );

    $togglePost = web_request('/owner/users/toggle', $cookieJar, 'POST', [
        'csrf_token' => form_token($usersPage['body']),
        'user_id' => (string) $portalStaffId,
        'active' => '0',
    ]);
    $staffActiveStmt = $pdo->prepare('SELECT is_active FROM users WHERE id = ?');
    $staffActiveStmt->execute([$portalStaffId]);
    check(
        $togglePost['status'] === 303
            && parse_url($togglePost['location'], PHP_URL_PATH) === '/owner/users'
            && (int) $staffActiveStmt->fetchColumn() === 0,
        'Owner user activation controls reach their save handler'
    );

    $categoryPage = web_request('/owner/categories?q=' . rawurlencode($suffix), $cookieJar);
    check($categoryPage['status'] === 200 && str_contains($categoryPage['body'], $editedCategoryName), 'category list and search route render database records');
    $categoryEditPage = web_request('/owner/categories?edit=' . $categoryId, $cookieJar);
    $categoryPost = web_request('/owner/categories', $cookieJar, 'POST', [
        'csrf_token' => form_token($categoryEditPage['body']),
        'action' => 'save_category',
        'category_id' => (string) $categoryId,
        'name' => $categoryName,
        'description' => 'Edited through the Owner form',
    ]);
    check($categoryPost['status'] === 303 && catalog_category($categoryId)['description'] === 'Edited through the Owner form', 'category form submits with CSRF protection');

    $productEditPage = web_request('/owner/products/edit?id=' . $productId, $cookieJar);
    check(
        str_contains($productEditPage['body'], 'enctype="multipart/form-data"')
            && str_contains($productEditPage['body'], 'name="image"'),
        'owner product form accepts an optional customer-facing image'
    );
    $productPost = web_request('/owner/products/save', $cookieJar, 'POST', [
        'csrf_token' => form_token($productEditPage['body']),
        'product_id' => (string) $productId,
        'category_id' => (string) $categoryId,
        'sku' => $sku,
        'name' => 'Stage 3 Web Edited ' . $suffix,
        'unit' => 'pcs',
        'cost_price' => '12.00',
        'selling_price' => '17.00',
        'reorder_level' => '5',
    ]);
    check($productPost['status'] === 303 && catalog_product($productId)['name'] === 'Stage 3 Web Edited ' . $suffix, 'product form edits the database record');
    check((int) catalog_product($productId)['quantity'] === 10, 'product form does not modify inventory');
    check(
        catalog_stock_product_picker_id($sku) === $productId
            && catalog_stock_product_picker_id('Stage 3 Web Edited ' . $suffix) === $productId,
        'stock-in picker resolves exact SKU and product name entries'
    );

    $stockInPage = web_request('/owner/stock-in?item=' . rawurlencode($sku), $cookieJar);
    check(
        str_contains($stockInPage['body'], 'name="product_id"')
            && str_contains($stockInPage['body'], 'name="supplier_id"')
            && str_contains($stockInPage['body'], $sku)
            && str_contains($stockInPage['body'], 'None — local supplier/source'),
        'stock-in form offers product and supplier dropdowns with the local source option'
    );
    $invalidStockIn = web_request('/owner/stock-in', $cookieJar, 'POST', [
        'csrf_token' => form_token($stockInPage['body']),
        'product_id' => '999999999',
        'supplier_id' => '0',
        'quantity' => '1',
    ]);
    check($invalidStockIn['status'] === 303 && (int) catalog_product($productId)['quantity'] === 10, 'stock-in rejects products outside the catalog');
    $stockInPost = web_request('/owner/stock-in', $cookieJar, 'POST', [
        'csrf_token' => form_token($stockInPage['body']),
        'product_id' => (string) $productId,
        'supplier_id' => (string) $supplierId,
        'quantity' => '1',
        'notes' => 'Web form movement test',
    ]);
    check($stockInPost['status'] === 303 && (int) catalog_product($productId)['quantity'] === 11, 'stock form updates inventory through the authenticated route');
    $historyPage = web_request('/owner/stock-movements?q=' . rawurlencode($sku), $cookieJar);
    $latestStockIn = $pdo->prepare("SELECT notes FROM inventory_history WHERE product_id = ? AND movement_type = 'stock_in' ORDER BY id DESC LIMIT 1");
    $latestStockIn->execute([$productId]);
    $stockInNotes = (string) $latestStockIn->fetchColumn();
    check(
        $stockInPost['status'] === 303
            && parse_url($stockInPost['location'], PHP_URL_PATH) === '/owner/inventory'
            && $historyPage['status'] === 200
            && str_contains($historyPage['body'], 'Web form movement test')
            && str_contains($stockInNotes, 'Reference: STK-'),
        'stock-in movement and generated reference are recorded in history'
    );
    check(str_contains($stockInNotes, 'Reference: STK-') && str_contains($stockInNotes, 'Supplier: ' . $supplierName), 'generated reference and selected supplier are recorded in stock history');
    $stockOutPage = web_request('/owner/stock-out', $cookieJar);
    check(
        str_contains($stockOutPage['body'], 'name="product_id"')
            && str_contains($stockOutPage['body'], 'name="supplier_id"')
            && str_contains($stockOutPage['body'], $supplierName),
        'stock-out form lists products and known suppliers'
    );
    $stockOutPost = web_request('/owner/stock-out', $cookieJar, 'POST', [
        'csrf_token' => form_token($stockOutPage['body']),
        'product_id' => (string) $productId,
        'supplier_id' => '0',
        'quantity' => '1',
        'reason' => 'Broken / Damaged in Yard',
        'notes' => 'Local-source movement test',
    ]);
    $latestStockOut = $pdo->prepare("SELECT notes FROM inventory_history WHERE product_id = ? AND movement_type = 'stock_out' ORDER BY id DESC LIMIT 1");
    $latestStockOut->execute([$productId]);
    check(
        $stockOutPost['status'] === 303
            && (int) catalog_product($productId)['quantity'] === 10
            && str_contains((string) $latestStockOut->fetchColumn(), 'Supplier: Local supplier (local purchase)'),
        'stock-out records local sourcing when no company supplier is selected'
    );

    echo 'Completed ' . $passed . ' Stage 3 checks.' . PHP_EOL;
    ob_end_flush();
} finally {
    if (is_resource($server)) { proc_terminate($server); proc_close($server); }
    if ($purchaseOrderId > 0) {
        $deletePurchaseOrderItems = $pdo->prepare('DELETE FROM purchase_order_items WHERE purchase_order_id = ?');
        $deletePurchaseOrderItems->execute([$purchaseOrderId]);
        $deletePurchaseOrder = $pdo->prepare('DELETE FROM purchase_orders WHERE id = ?');
        $deletePurchaseOrder->execute([$purchaseOrderId]);
    }
    if ($productId > 0) {
        $deleteHistory = $pdo->prepare('DELETE FROM inventory_history WHERE product_id = ?');
        $deleteHistory->execute([$productId]);
        $deleteInventory = $pdo->prepare('DELETE FROM inventory WHERE product_id = ?');
        $deleteInventory->execute([$productId]);
        $deleteProduct = $pdo->prepare('DELETE FROM products WHERE id = ?');
        $deleteProduct->execute([$productId]);
    }
    if ($categoryId > 0) {
        $deleteCategory = $pdo->prepare('DELETE FROM categories WHERE id = ?');
        $deleteCategory->execute([$categoryId]);
    }
    if ($supplierId > 0) {
        $deleteSupplier = $pdo->prepare('DELETE FROM suppliers WHERE id = ?');
        $deleteSupplier->execute([$supplierId]);
    }
    if ($portalStaffId > 0) {
        $deleteStaff = $pdo->prepare('DELETE FROM users WHERE id = ?');
        $deleteStaff->execute([$portalStaffId]);
    }
    if ($managedUserIds !== []) {
        $deleteManagedUsers = $pdo->prepare('DELETE FROM users WHERE id = ?');
        foreach ($managedUserIds as $managedUserId) {
            $deleteManagedUsers->execute([$managedUserId]);
        }
    }
    if ($actorId > 0) {
        $deleteActor = $pdo->prepare('DELETE FROM users WHERE id = ?');
        $deleteActor->execute([$actorId]);
    }
    if ($settingsSnapshotCaptured && $settingsSnapshot !== []) {
        $restoreSetting = $pdo->prepare(
            'INSERT INTO settings (setting_key, setting_value, description)
             VALUES (:key, :value, :description)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), description = VALUES(description)'
        );
        foreach ($settingsSnapshot as $setting) {
            $restoreSetting->execute([
                'key' => $setting['setting_key'],
                'value' => $setting['setting_value'],
                'description' => $setting['description'],
            ]);
        }
    }
    if ($settingsSnapshotCaptured) {
        $existingSettingKeys = array_column($settingsSnapshot, 'setting_key');
        $removeNewSetting = $pdo->prepare('DELETE FROM settings WHERE setting_key = ?');
        foreach (['store_name', 'store_phone', 'store_address', 'receipt_footer', 'vat_rate'] as $settingKey) {
            if (!in_array($settingKey, $existingSettingKeys, true)) {
                $removeNewSetting->execute([$settingKey]);
            }
        }
    }
    foreach ([$cookieJar, $anonymousCookieJar, $serverLog] as $file) {
        if (is_string($file) && is_file($file)) unlink($file);
    }
    if (ob_get_level() > 0) ob_end_flush();
}
