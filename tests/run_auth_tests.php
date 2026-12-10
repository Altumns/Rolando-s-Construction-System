<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__) . '/app/db.php';

$pdo = db();
$root = dirname(__DIR__);
$portSocket = stream_socket_server('tcp://127.0.0.1:0', $errno, $errorMessage);
if ($portSocket === false) {
    throw new RuntimeException('Could not reserve a local test port: ' . $errorMessage);
}
$address = stream_socket_get_name($portSocket, false);
$port = (int) substr((string) strrchr((string) $address, ':'), 1);
fclose($portSocket);

$suffix = bin2hex(random_bytes(5));
$ownerUsername = 'test_owner_' . $suffix;
$staffUsername = 'test_staff_' . $suffix;
$customerUsername = 'test_customer_' . $suffix;
$cookieOwner = tempnam(sys_get_temp_dir(), 'rcs-owner-cookie-');
$cookieStaff = tempnam(sys_get_temp_dir(), 'rcs-staff-cookie-');
$cookieCustomer = tempnam(sys_get_temp_dir(), 'rcs-customer-cookie-');
$cookieGuest = tempnam(sys_get_temp_dir(), 'rcs-guest-cookie-');
$serverLog = tempnam(sys_get_temp_dir(), 'rcs-stage2-server-');
$server = null;
$userIds = [];
$productIds = [];
$storeSettingsSnapshot = [];
$storeSettingsSnapshotCaptured = false;
$passed = 0;
ob_start();

function check(bool $condition, string $name): void
{
    global $passed;
    if (!$condition) {
        throw new RuntimeException('FAIL: ' . $name);
    }
    $passed++;
    echo "PASS: {$name}" . PHP_EOL;
}

function request(string $path, string $cookieJar, string $method = 'GET', array $data = []): array
{
    global $port;
    $curl = curl_init('http://127.0.0.1:' . $port . $path);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_COOKIEFILE => $cookieJar,
        CURLOPT_COOKIEJAR => $cookieJar,
        CURLOPT_CONNECTTIMEOUT => 2,
        CURLOPT_TIMEOUT => 5,
        CURLOPT_CUSTOMREQUEST => $method,
    ]);
    if ($method === 'POST') {
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
    }
    $response = curl_exec($curl);
    if ($response === false) {
        $error = curl_error($curl);
        curl_close($curl);
        throw new RuntimeException('HTTP test request failed: ' . $error);
    }
    $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    $headerSize = (int) curl_getinfo($curl, CURLINFO_HEADER_SIZE);
    curl_close($curl);
    $headers = substr($response, 0, $headerSize);
    $body = substr($response, $headerSize);
    preg_match('/^Location:\s*(.+)$/mi', $headers, $location);
    return ['status' => $status, 'location' => trim($location[1] ?? ''), 'headers' => $headers, 'body' => $body];
}

function token_from(string $html): string
{
    if (!preg_match('/name="csrf_token" value="([a-f0-9]{64})"/', $html, $match)) {
        throw new RuntimeException('Could not find a CSRF token on the form.');
    }
    return $match[1];
}

function session_id_from_jar(string $cookieJar): string
{
    $contents = (string) file_get_contents($cookieJar);
    if (!preg_match('/\sRCSSESSID\s+([^\r\n]+)/', $contents, $match)) {
        throw new RuntimeException('Could not read the app session ID from the test cookie jar.');
    }
    return trim($match[1]);
}

function location_path(string $location): string
{
    return (string) (parse_url($location, PHP_URL_PATH) ?: '');
}

try {
    $expectedTables = ['users', 'categories', 'products', 'inventory', 'inventory_history', 'sales', 'sale_items', 'settings'];
    $tableRows = $pdo->query("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE()")
        ->fetchAll(PDO::FETCH_COLUMN);
    check(count(array_intersect($expectedTables, $tableRows)) === 8, 'database connection and all eight schema tables');
    check((int) $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn() > 0, 'idempotent seed data is present');
    $categoryId = (int) $pdo->query('SELECT id FROM categories ORDER BY id LIMIT 1')->fetchColumn();
    $testProduct = $pdo->prepare(
        'INSERT INTO products (category_id, sku, name, unit, cost_price, selling_price)
         VALUES (:category_id, :sku, :name, :unit, 0.00, 1.00)'
    );
    $testProduct->execute([
        'category_id' => $categoryId,
        'sku' => 'STAGE2-TEST-' . bin2hex(random_bytes(4)),
        'name' => 'Temporary inventory test item',
        'unit' => 'piece',
    ]);
    $productIds[] = (int) $pdo->lastInsertId();
    $negativeRejected = false;
    try {
        $negativeInventory = $pdo->prepare('INSERT INTO inventory (product_id, quantity) VALUES (:id, -1)');
        $negativeInventory->execute(['id' => $productIds[0]]);
    } catch (PDOException) {
        $negativeRejected = true;
    }
    check($negativeRejected, 'database rejects a negative inventory quantity');

    $insert = $pdo->prepare(
        'INSERT INTO users (username, email, full_name, password_hash, role)
         VALUES (:username, :email, :full_name, :hash, :role)'
    );
    foreach ([['owner', $ownerUsername, 'owner'], ['staff', $staffUsername, 'staff']] as [$label, $username, $role]) {
        $insert->execute([
            'username' => $username,
            'email' => $username . '@example.test',
            'full_name' => 'Temporary ' . ucfirst($label),
            'hash' => password_hash('Stage2TestPassword!2026', PASSWORD_DEFAULT),
            'role' => $role,
        ]);
        $userIds[] = (int) $pdo->lastInsertId();
    }

    $ownerSetupOutput = shell_exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($root . '/tools/create_owner.php') . ' 2>&1');
    check(str_contains((string) $ownerSetupOutput, 'Initial setup is permanently closed'), 'one-time Owner setup refuses a second Owner');

    $command = [PHP_BINARY, '-S', '127.0.0.1:' . $port, 'router.php'];
    $server = proc_open($command, [0 => ['pipe', 'r'], 1 => ['file', $serverLog, 'a'], 2 => ['file', $serverLog, 'a']], $pipes, $root);
    if (!is_resource($server)) {
        throw new RuntimeException('Could not start the temporary PHP test server.');
    }
    fclose($pipes[0]);
    $ready = false;
    for ($attempt = 0; $attempt < 50; $attempt++) {
        $socket = @fsockopen('127.0.0.1', $port, $errno, $errorMessage, 0.1);
        if ($socket !== false) {
            fclose($socket);
            $ready = true;
            break;
        }
        usleep(100000);
    }
    if (!$ready) {
        throw new RuntimeException('Temporary PHP server did not start.');
    }

    $forgotPage = request('/forgot-password', $cookieStaff);
    check($forgotPage['status'] === 200 && str_contains($forgotPage['body'], 'recovery is not enabled yet'), 'forgot-password page does not promise email recovery');
    $resetPage = request('/reset-password', $cookieStaff);
    check($resetPage['status'] === 200 && str_contains($resetPage['body'], 'reset links are not active yet'), 'reset-password page is clearly marked preview-only');
    $css = request('/assets/css/app.css', $cookieStaff);
    check($css['status'] === 200 && str_contains($css['body'], '--rcs-primary'), 'official CSS asset is served by the app');
    check(request('/config/app.php', $cookieStaff)['status'] === 404, 'configuration files are not web-accessible');
    check(request('/sql/schema.sql', $cookieStaff)['status'] === 404, 'SQL files are not web-accessible');

    $homepage = request('/', $cookieStaff);
    check(
        $homepage['status'] === 200
            && str_contains($homepage['body'], 'Dependable Construction Supplies for Every Build')
            && str_contains($homepage['body'], 'id="items"')
            && str_contains($homepage['body'], 'id="product-info"'),
        'public homepage renders the new landing page'
    );
    check(
        str_contains($homepage['body'], 'href="/shop/products"')
            && str_contains($homepage['body'], 'href="/shop/track"')
            && str_contains($homepage['body'], 'Featured items')
            && !str_contains($homepage['body'], '[ITEM NAME')
            && str_contains($homepage['body'], '/assets/css/homepage.css')
            && str_contains($homepage['body'], '/assets/js/homepage.js'),
        'homepage shows featured products and the shop navigation'
    );
    $shopHomepage = request('/shop', $cookieGuest);
    check($shopHomepage['status'] === 200, 'guest can browse the public shop');

    $response = request('/owner/dashboard', $cookieStaff);
    check($response['status'] === 303 && location_path($response['location']) === '/login', 'direct owner route requires authentication');

    $login = request('/login', $cookieStaff);
    check(
        str_contains($login['body'], 'Create a Customer Account')
            && str_contains($login['body'], 'href="/signup"')
            && !str_contains($login['body'], 'Track Order Status')
            && !str_contains($login['body'], 'href="/shop'),
        'login page links to registration without exposing guest shop links'
    );
    $signup = request('/signup', $cookieCustomer);
    check($signup['status'] === 200 && str_contains($signup['body'], 'name="password_confirmation"') && !str_contains($signup['body'], 'Sample data · UI preview'), 'customer signup page renders a live registration form');
    $csrfSignupRejected = request('/signup', $cookieCustomer, 'POST', [
        'csrf_token' => 'invalid-token',
        'full_name' => 'Temporary Customer',
        'username' => $customerUsername,
        'email' => $customerUsername . '@example.test',
        'password' => 'CustomerTestPassword!2026',
        'password_confirmation' => 'CustomerTestPassword!2026',
    ]);
    check($csrfSignupRejected['status'] === 403, 'customer signup rejects a missing or invalid CSRF token');
    $passwordMismatch = request('/signup', $cookieCustomer, 'POST', [
        'csrf_token' => token_from($signup['body']),
        'full_name' => 'Temporary Customer',
        'username' => $customerUsername,
        'email' => $customerUsername . '@example.test',
        'password' => 'CustomerTestPassword!2026',
        'password_confirmation' => 'different-password',
    ]);
    check($passwordMismatch['status'] === 303 && location_path($passwordMismatch['location']) === '/signup', 'customer signup rejects mismatched passwords');
    $signup = request('/signup', $cookieCustomer);
    $registered = request('/signup', $cookieCustomer, 'POST', [
        'csrf_token' => token_from($signup['body']),
        'full_name' => 'Temporary Customer',
        'username' => $customerUsername,
        'email' => $customerUsername . '@example.test',
        'password' => 'CustomerTestPassword!2026',
        'password_confirmation' => 'CustomerTestPassword!2026',
    ]);
    check($registered['status'] === 303 && location_path($registered['location']) === '/login', 'valid signup creates a customer account and returns to sign in');
    $customerQuery = $pdo->prepare('SELECT id, role, password_hash FROM users WHERE username = :username');
    $customerQuery->execute(['username' => $customerUsername]);
    $customerRecord = $customerQuery->fetch();
    check($customerRecord && $customerRecord['role'] === 'customer' && password_verify('CustomerTestPassword!2026', $customerRecord['password_hash']), 'signup stores a customer role and a password hash');
    if ($customerRecord) {
        $userIds[] = (int) $customerRecord['id'];
    }
    check(str_contains(request('/login', $cookieCustomer)['body'], 'Your customer account has been created'), 'successful signup confirms account creation');
    $duplicateSignupPage = request('/signup', $cookieCustomer);
    $duplicate = request('/signup', $cookieCustomer, 'POST', [
        'csrf_token' => token_from($duplicateSignupPage['body']),
        'full_name' => 'Duplicate Customer',
        'username' => $customerUsername,
        'email' => 'another-' . $customerUsername . '@example.test',
        'password' => 'CustomerTestPassword!2026',
        'password_confirmation' => 'CustomerTestPassword!2026',
    ]);
    check($duplicate['status'] === 303 && location_path($duplicate['location']) === '/signup', 'signup rejects duplicate usernames');
    check(str_contains(request('/signup', $cookieCustomer)['body'], 'already registered'), 'duplicate signup displays a clear error');

    $staffToken = token_from($login['body']);
    $csrfLoginRejected = request('/login', $cookieStaff, 'POST', [
        'csrf_token' => 'invalid-token',
        'username' => $staffUsername,
        'password' => 'Stage2TestPassword!2026',
    ]);
    check($csrfLoginRejected['status'] === 403, 'login rejects a missing or invalid CSRF token');
    $failed = request('/login', $cookieStaff, 'POST', [
        'csrf_token' => $staffToken,
        'username' => $staffUsername,
        'password' => 'incorrect',
    ]);
    check($failed['status'] === 303, 'invalid password returns to login');
    $failedView = request('/login', $cookieStaff);
    check(str_contains($failedView['body'], 'incorrect, or the account is inactive'), 'invalid login displays a clear message');

    $oldSessionId = session_id_from_jar($cookieStaff);
    $valid = request('/login', $cookieStaff, 'POST', [
        'csrf_token' => token_from($failedView['body']),
        'username' => $staffUsername,
        'password' => 'Stage2TestPassword!2026',
    ]);
    check($valid['status'] === 303 && location_path($valid['location']) === '/staff/dashboard', 'staff can sign in with username and password');
    check(session_id_from_jar($cookieStaff) !== $oldSessionId, 'session ID is regenerated after login');
    $staffView = request('/staff/dashboard', $cookieStaff);
    check($staffView['status'] === 200 && str_contains($staffView['body'], 'Staff Dashboard'), 'staff can access staff dashboard');
    $restricted = request('/owner/dashboard', $cookieStaff);
    check($restricted['status'] === 303 && location_path($restricted['location']) === '/staff/dashboard', 'staff cannot access owner routes');

    $csrfRejected = request('/logout', $cookieStaff, 'POST', []);
    check($csrfRejected['status'] === 403, 'logout rejects a missing CSRF token');
    $injection = request('/login', $cookieOwner, 'POST', [
        'csrf_token' => token_from(request('/login', $cookieOwner)['body']),
        'username' => "' OR 1=1 --",
        'password' => 'Stage2TestPassword!2026',
    ]);
    check($injection['status'] === 303, 'prepared login query rejects SQL injection input');

    $ownerLogin = request('/login', $cookieOwner);
    $ownerSessionBefore = session_id_from_jar($cookieOwner);
    $ownerSignedIn = request('/login', $cookieOwner, 'POST', [
        'csrf_token' => token_from($ownerLogin['body']),
        'username' => $ownerUsername . '@example.test',
        'password' => 'Stage2TestPassword!2026',
    ]);
    check($ownerSignedIn['status'] === 303 && location_path($ownerSignedIn['location']) === '/owner/dashboard', 'owner can sign in by email');
    check(session_id_from_jar($cookieOwner) !== $ownerSessionBefore, 'owner session ID is regenerated');
    $settingsKeys = ['store_name', 'store_phone', 'store_address', 'receipt_footer', 'vat_rate'];
    $settingsSnapshotStmt = $pdo->prepare(
        'SELECT setting_key, setting_value, description FROM settings WHERE setting_key IN (?, ?, ?, ?, ?)'
    );
    $settingsSnapshotStmt->execute($settingsKeys);
    $storeSettingsSnapshot = $settingsSnapshotStmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    $storeSettingsSnapshotCaptured = true;
    $storeSettingsValues = [
        'store_name' => 'Rolando Construction Supply',
        'store_phone' => '',
        'store_address' => '',
        'receipt_footer' => '',
        'vat_rate' => '12',
    ];
    foreach ($storeSettingsSnapshot as $setting) {
        $storeSettingsValues[$setting['setting_key']] = $setting['setting_value'];
    }
    $storeSettingsValues['store_phone'] = '+63 917 555 0142';
    $settingsPage = request('/owner/settings', $cookieOwner);
    $settingsSave = request('/owner/settings/save', $cookieOwner, 'POST', [
        'csrf_token' => token_from($settingsPage['body']),
        ...$storeSettingsValues,
    ]);
    $homepageWithStorePhone = request('/', $cookieOwner);
    check(
        $settingsSave['status'] === 303
            && str_contains($homepageWithStorePhone['body'], 'href="tel:+639175550142"')
            && str_contains($homepageWithStorePhone['body'], '+63 917 555 0142'),
        'owner store settings update the callable homepage counter number'
    );
    $restoreSetting = $pdo->prepare(
        'INSERT INTO settings (setting_key, setting_value, description) VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), description = VALUES(description)'
    );
    foreach ($storeSettingsSnapshot as $setting) {
        $restoreSetting->execute([$setting['setting_key'], $setting['setting_value'], $setting['description']]);
    }
    $existingSettingKeys = array_column($storeSettingsSnapshot, 'setting_key');
    $removeNewSetting = $pdo->prepare('DELETE FROM settings WHERE setting_key = ?');
    foreach ($settingsKeys as $settingKey) {
        if (!in_array($settingKey, $existingSettingKeys, true)) {
            $removeNewSetting->execute([$settingKey]);
        }
    }
    $storeSettingsSnapshotCaptured = false;
    check(request('/owner/dashboard', $cookieOwner)['status'] === 200, 'owner can access owner routes');
    check(request('/staff/dashboard', $cookieOwner)['status'] === 200, 'owner can access staff routes');

    $customerLoginPage = request('/login', $cookieCustomer);
    $oldCustomerSessionId = session_id_from_jar($cookieCustomer);
    $customerSignedIn = request('/login', $cookieCustomer, 'POST', [
        'csrf_token' => token_from($customerLoginPage['body']),
        'username' => $customerUsername,
        'password' => 'CustomerTestPassword!2026',
    ]);
    check($customerSignedIn['status'] === 303 && location_path($customerSignedIn['location']) === '/', 'customer can sign in and is sent to the public homepage');
    check(session_id_from_jar($cookieCustomer) !== $oldCustomerSessionId, 'customer session ID is regenerated after login');
    check(request('/shop', $cookieCustomer)['status'] === 200, 'signed-in customer can open the shop');
    check(str_contains(request('/shop', $cookieCustomer)['body'], 'Sign out'), 'signed-in customer has a sign-out control');
    $customerHomepage = request('/', $cookieCustomer);
    check(
        $customerHomepage['status'] === 200
            && str_contains($customerHomepage['body'], 'Dependable Construction Supplies for Every Build')
            && str_contains($customerHomepage['body'], 'Supplies for every stage of your build')
            && str_contains($customerHomepage['body'], 'Sign out')
            && str_contains($customerHomepage['body'], 'class="shop-header"')
            && str_contains($customerHomepage['body'], 'class="shop-tab-navigation"')
            && str_contains($customerHomepage['body'], '/assets/css/customer.css')
            && !str_contains($customerHomepage['body'], 'class="public-home-header"'),
        'signed-in customers see the public homepage with customer navigation'
    );
    $customerStaffAccess = request('/staff/dashboard', $cookieCustomer);
    check($customerStaffAccess['status'] === 303 && location_path($customerStaffAccess['location']) === '/', 'customer cannot access staff routes');
    $customerOwnerAccess = request('/owner/dashboard', $cookieCustomer);
    check($customerOwnerAccess['status'] === 303 && location_path($customerOwnerAccess['location']) === '/', 'customer cannot access owner routes');

    $ownerPage = request('/owner/dashboard', $cookieOwner);
    $logout = request('/logout', $cookieOwner, 'POST', ['csrf_token' => token_from($ownerPage['body'])]);
    check($logout['status'] === 303, 'valid CSRF token permits logout');
    check(request('/owner/dashboard', $cookieOwner)['status'] === 303, 'logout removes protected access');

    $staffSignedIn = request('/login', $cookieStaff);
    if (str_contains($staffSignedIn['body'], 'Sign In to Your Account')) {
        $response = request('/login', $cookieStaff, 'POST', [
            'csrf_token' => token_from($staffSignedIn['body']),
            'username' => $staffUsername,
            'password' => 'Stage2TestPassword!2026',
        ]);
        check($response['status'] === 303, 'staff can sign in again for timeout test');
    }
    $staffSessionId = session_id_from_jar($cookieStaff);
    session_name('RCSSESSID');
    session_id($staffSessionId);
    session_start();
    $_SESSION['_last_activity'] = time() - 1900;
    session_write_close();
    $expired = request('/staff/dashboard', $cookieStaff);
    check($expired['status'] === 303 && location_path($expired['location']) === '/login', 'idle session expiration returns to login');
    $expiredLogin = request('/login', $cookieStaff);
    check(str_contains($expiredLogin['body'], 'session expired'), 'expired session explains why sign-in is needed');

    echo "Completed {$passed} authentication checks." . PHP_EOL;
    ob_end_flush();
} finally {
    if (ob_get_level() > 0) {
        ob_end_flush();
    }
    if (is_resource($server)) {
        proc_terminate($server);
        proc_close($server);
    }
    if ($userIds !== []) {
        $delete = $pdo->prepare('DELETE FROM users WHERE id = ?');
        foreach ($userIds as $id) {
            $delete->execute([$id]);
        }
        if ($storeSettingsSnapshotCaptured) {
            $settingKeys = ['store_name', 'store_phone', 'store_address', 'receipt_footer', 'vat_rate'];
            $restoreSetting = $pdo->prepare(
                'INSERT INTO settings (setting_key, setting_value, description) VALUES (?, ?, ?)
                 ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), description = VALUES(description)'
            );
            foreach ($storeSettingsSnapshot as $setting) {
                $restoreSetting->execute([$setting['setting_key'], $setting['setting_value'], $setting['description']]);
            }
            $existingSettingKeys = array_column($storeSettingsSnapshot, 'setting_key');
            $removeNewSetting = $pdo->prepare('DELETE FROM settings WHERE setting_key = ?');
            foreach ($settingKeys as $settingKey) {
                if (!in_array($settingKey, $existingSettingKeys, true)) {
                    $removeNewSetting->execute([$settingKey]);
                }
            }
        }
    }
    if ($productIds !== []) {
        $deleteInventory = $pdo->prepare('DELETE FROM inventory WHERE product_id = ?');
        $deleteProduct = $pdo->prepare('DELETE FROM products WHERE id = ?');
        foreach ($productIds as $id) {
            $deleteInventory->execute([$id]);
            $deleteProduct->execute([$id]);
        }
    }
    foreach ([$cookieOwner, $cookieStaff, $cookieCustomer, $cookieGuest, $serverLog] as $file) {
        if (is_string($file) && is_file($file)) {
            unlink($file);
        }
    }
}
