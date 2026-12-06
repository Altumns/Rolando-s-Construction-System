<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__) . '/app/db.php';
require_once dirname(__DIR__) . '/app/catalog.php';
require_once dirname(__DIR__) . '/app/inventory.php';

$root = dirname(__DIR__);
$pdo = db();
$tag = strtoupper(bin2hex(random_bytes(5)));
$ownerUsername = 'shop_test_owner_' . strtolower($tag);
$staffUsername = 'shop_test_staff_' . strtolower($tag);
$customerUsername = 'shop_test_customer_' . strtolower($tag);
$userIds = [];
$productIds = [];
$categoryId = 0;
$server = null;
$serverLog = tempnam(sys_get_temp_dir(), 'rcs-shop-server-');
$cookieStaff = tempnam(sys_get_temp_dir(), 'rcs-shop-staff-');
$cookieCustomer = tempnam(sys_get_temp_dir(), 'rcs-shop-customer-');
$portSocket = stream_socket_server('tcp://127.0.0.1:0', $errno, $errorMessage);
if ($portSocket === false) {
    throw new RuntimeException('Could not reserve a local test port: ' . $errorMessage);
}
$address = stream_socket_get_name($portSocket, false);
$port = (int) substr((string) strrchr((string) $address, ':'), 1);
fclose($portSocket);
$passed = 0;
ob_start();

function shop_test_check(bool $condition, string $message): void
{
    global $passed;
    if (!$condition) {
        throw new RuntimeException('FAIL: ' . $message);
    }
    $passed++;
    echo 'PASS: ' . $message . PHP_EOL;
}

function shop_test_request(string $path, string $cookieJar, string $method = 'GET', array $data = []): array
{
    global $port;
    $curl = curl_init('http://127.0.0.1:' . $port . $path);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_COOKIEFILE => $cookieJar,
        CURLOPT_COOKIEJAR => $cookieJar,
        CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_CUSTOMREQUEST => $method,
    ]);
    if ($method === 'POST') {
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));
    }
    $raw = curl_exec($curl);
    if ($raw === false) {
        $error = curl_error($curl);
        curl_close($curl);
        throw new RuntimeException('Shop HTTP test request failed: ' . $error);
    }
    $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    $headerSize = (int) curl_getinfo($curl, CURLINFO_HEADER_SIZE);
    curl_close($curl);
    $headers = substr($raw, 0, $headerSize);
    preg_match('/^Location:\s*(.+)$/mi', $headers, $match);
    return [
        'status' => $status,
        'location' => trim($match[1] ?? ''),
        'body' => substr($raw, $headerSize),
    ];
}

function shop_test_token(string $html): string
{
    if (!preg_match('/name="csrf_token" value="([a-f0-9]{64})"/', $html, $match)) {
        throw new RuntimeException('Shop form does not contain a valid CSRF token.');
    }
    return $match[1];
}

function shop_test_login(string $username, string $cookieJar): array
{
    $page = shop_test_request('/login', $cookieJar);
    $response = shop_test_request('/login', $cookieJar, 'POST', [
        'csrf_token' => shop_test_token($page['body']),
        'username' => $username,
        'password' => 'ShopTestPassword!2026',
    ]);
    return $response;
}

function shop_test_cleanup(PDO $pdo, string $tag): void
{
    $skus = $pdo->prepare('SELECT id FROM products WHERE sku LIKE :prefix');
    $skus->execute(['prefix' => 'SHOP-' . $tag . '-%']);
    $productIds = array_map('intval', $skus->fetchAll(PDO::FETCH_COLUMN));
    if ($productIds !== []) {
        $in = implode(',', $productIds);
        $pdo->exec('DELETE FROM inventory_history WHERE product_id IN (' . $in . ')');
        $pdo->exec('DELETE FROM inventory WHERE product_id IN (' . $in . ')');
        $pdo->exec('DELETE FROM products WHERE id IN (' . $in . ')');
    }
    $pdo->prepare('DELETE FROM categories WHERE name = ?')->execute(['Shop Test ' . $tag]);
    $suffix = strtolower($tag);
    $pdo->prepare('DELETE FROM users WHERE username IN (?, ?, ?)')->execute([
        'shop_test_owner_' . $suffix,
        'shop_test_staff_' . $suffix,
        'shop_test_customer_' . $suffix,
    ]);
}

try {
    shop_test_cleanup($pdo, $tag);
    $insertUser = $pdo->prepare(
        'INSERT INTO users (username, email, full_name, password_hash, role)
         VALUES (:username, :email, :name, :password_hash, :role)'
    );
    foreach ([
        ['username' => $ownerUsername, 'role' => 'owner', 'name' => 'Shop Test Owner'],
        ['username' => $staffUsername, 'role' => 'staff', 'name' => 'Shop Test Staff'],
        ['username' => $customerUsername, 'role' => 'customer', 'name' => 'Shop Test Customer'],
    ] as $user) {
        $insertUser->execute([
            'username' => $user['username'],
            'email' => $user['username'] . '@example.test',
            'name' => $user['name'],
            'password_hash' => password_hash('ShopTestPassword!2026', PASSWORD_DEFAULT),
            'role' => $user['role'],
        ]);
        $userIds[$user['role']] = (int) $pdo->lastInsertId();
    }

    $categoryId = catalog_save_category(['name' => 'Shop Test ' . $tag, 'description' => 'Temporary live shop test category']);
    $productA = catalog_save_product([
        'category_id' => $categoryId,
        'sku' => 'SHOP-' . $tag . '-A',
        'name' => 'Shop Test Available ' . $tag,
        'unit' => 'piece',
        'cost_price' => '1.25',
        'selling_price' => '2.50',
        'reorder_level' => '2',
    ]);
    $productB = catalog_save_product([
        'category_id' => $categoryId,
        'sku' => 'SHOP-' . $tag . '-B',
        'name' => 'Shop Test Out Of Stock ' . $tag,
        'unit' => 'bag',
        'cost_price' => '4.00',
        'selling_price' => '5.00',
        'reorder_level' => '1',
    ]);
    $productIds = [$productA, $productB];
    inventory_move($productA, 'stock_in', '5', $userIds['owner'], ['reference' => 'SHOP-TEST']);

    $command = [PHP_BINARY, '-S', '127.0.0.1:' . $port, 'router.php'];
    $server = proc_open($command, [0 => ['pipe', 'r'], 1 => ['file', $serverLog, 'a'], 2 => ['file', $serverLog, 'a']], $pipes, $root);
    if (!is_resource($server)) {
        throw new RuntimeException('Could not start the temporary shop test server.');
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
        throw new RuntimeException('Temporary shop test server did not start.');
    }

    $guestShopPaths = [
        '/shop',
        '/shop/products',
        '/shop/product?id=' . $productA,
        '/shop/cart',
        '/shop/checkout',
        '/shop/track',
        '/shop/orders',
        '/?screen=shopping_cart_shop_cart',
    ];
    $guestShopBlocked = true;
    foreach ($guestShopPaths as $path) {
        $response = shop_test_request($path, $cookieCustomer);
        $guestShopBlocked = $guestShopBlocked
            && $response['status'] === 303
            && parse_url($response['location'], PHP_URL_PATH) === '/login';
    }
    shop_test_check($guestShopBlocked, 'guest cannot access shop routes or override the route screen');
    $guestCartPost = shop_test_request('/shop/cart/add', $cookieCustomer, 'POST', [
        'product_id' => (string) $productA,
        'quantity' => '1',
    ]);
    shop_test_check(
        $guestCartPost['status'] === 303 && parse_url($guestCartPost['location'], PHP_URL_PATH) === '/login',
        'guest cart actions redirect to sign in before processing'
    );

    $staffLogin = shop_test_login($staffUsername, $cookieStaff);
    shop_test_check($staffLogin['status'] === 303 && parse_url($staffLogin['location'], PHP_URL_PATH) === '/staff/dashboard', 'staff can sign in to their portal');
    $staffListings = shop_test_request('/staff/products', $cookieStaff);
    shop_test_check($staffListings['status'] === 200 && str_contains($staffListings['body'], 'Shop Test Available ' . $tag), 'staff product listings show live catalog products');
    shop_test_check(!str_contains($staffListings['body'], 'Cost Price') && !str_contains($staffListings['body'], 'cost_price'), 'staff listing does not expose product cost');
    $newListingPage = shop_test_request('/staff/products/new', $cookieStaff);
    $newListing = shop_test_request('/staff/products/save', $cookieStaff, 'POST', [
        'csrf_token' => shop_test_token($newListingPage['body']),
        'product_id' => '0',
        'category_id' => (string) $categoryId,
        'sku' => 'SHOP-' . $tag . '-C',
        'name' => 'Shop Test Staff Created ' . $tag,
        'unit' => 'box',
        'selling_price' => '3.75',
        'cost_price' => '999999.99',
        'reorder_level' => '999',
        'description' => 'Created by staff listing test',
    ]);
    shop_test_check($newListing['status'] === 303 && parse_url($newListing['location'], PHP_URL_PATH) === '/staff/products', 'staff can create a product listing');
    $staffProduct = catalog_product((int) $pdo->query("SELECT id FROM products WHERE sku = 'SHOP-" . $tag . "-C'")->fetchColumn());
    shop_test_check($staffProduct !== null && $staffProduct['cost_price'] === '0.00' && (int) $staffProduct['reorder_level'] === 0 && (int) $staffProduct['quantity'] === 0, 'staff-created listing cannot set cost, reorder threshold, or inventory');
    $editPage = shop_test_request('/staff/products/edit?id=' . $productA, $cookieStaff);
    $editListing = shop_test_request('/staff/products/save', $cookieStaff, 'POST', [
        'csrf_token' => shop_test_token($editPage['body']),
        'product_id' => (string) $productA,
        'category_id' => (string) $categoryId,
        'sku' => 'SHOP-' . $tag . '-A',
        'name' => 'Shop Test Updated ' . $tag,
        'unit' => 'piece',
        'selling_price' => '2.75',
        'cost_price' => '999999.99',
        'reorder_level' => '999',
        'description' => 'Updated by staff listing test',
    ]);
    $updatedProduct = catalog_product($productA);
    shop_test_check($editListing['status'] === 303 && $updatedProduct['selling_price'] === '2.75' && $updatedProduct['cost_price'] === '1.25', 'staff can edit listings but cannot change stored cost');
    shop_test_check((int) $updatedProduct['quantity'] === 5 && (int) $updatedProduct['reorder_level'] === 2, 'staff listing edits preserve inventory and reorder settings');
    $ownerRoute = shop_test_request('/owner/stock-in', $cookieStaff);
    shop_test_check($ownerRoute['status'] === 303 && parse_url($ownerRoute['location'], PHP_URL_PATH) === '/staff/dashboard', 'staff cannot access owner-only stock operations');

    $setLowStockThreshold = $pdo->prepare('UPDATE products SET reorder_level = 5 WHERE id = ?');
    $setLowStockThreshold->execute([$productA]);
    $customerLogin = shop_test_login($customerUsername, $cookieCustomer);
    shop_test_check($customerLogin['status'] === 303 && parse_url($customerLogin['location'], PHP_URL_PATH) === '/shop', 'customer can sign in to the shop');
    $categoryPage = shop_test_request('/shop/products?category=' . rawurlencode((string) catalog_category($categoryId)['slug']), $cookieCustomer);
    $categorySlug = (string) catalog_category($categoryId)['slug'];
    $headerBrandPosition = strpos($categoryPage['body'], 'class="shop-brand"');
    $headerNavigationPosition = strpos($categoryPage['body'], 'class="shop-tab-navigation"');
    $headerSearchPosition = strpos($categoryPage['body'], 'id="shop-header-search"');
    $headerActionsPosition = strpos($categoryPage['body'], 'class="shop-header-actions"');
    shop_test_check(
        $categoryPage['status'] === 200
            && str_contains($categoryPage['body'], 'Shop Test Updated ' . $tag)
            && str_contains($categoryPage['body'], 'Low stock · 5 piece left')
            && str_contains($categoryPage['body'], 'Out of stock')
            && str_contains($categoryPage['body'], 'href="/shop/products?category=' . $categorySlug . '"')
            && str_contains($categoryPage['body'], '>All</a>'),
        'catalog shows database stock states and category filter chips'
    );
    shop_test_check(
        str_contains($categoryPage['body'], 'class="shop-info-strip"')
            && str_contains($categoryPage['body'], '(02) 8452-9100')
            && str_contains($categoryPage['body'], 'Open Mon–Sat, 7:00 AM – 6:00 PM')
            && str_contains($categoryPage['body'], '418 National Highway')
            && str_contains($categoryPage['body'], 'class="shop-footer-contact"')
            && str_contains($categoryPage['body'], 'Hi, ' . $customerUsername)
            && str_contains($categoryPage['body'], 'Cart (0)')
            && str_contains($categoryPage['body'], 'aria-current="page">Products</a>')
            && str_contains($categoryPage['body'], 'data-shop-menu-toggle')
            && str_contains($categoryPage['body'], 'data-shop-search-toggle')
            && $headerBrandPosition !== false
            && $headerNavigationPosition > $headerBrandPosition
            && $headerSearchPosition > $headerNavigationPosition
            && $headerActionsPosition > $headerSearchPosition
            && str_contains($categoryPage['body'], 'name="quantity"')
            && str_contains($categoryPage['body'], 'data-backend-form')
            && !str_contains($categoryPage['body'], 'Footer navigation')
            && !str_contains($categoryPage['body'], 'Browse Catalog')
            && !str_contains($categoryPage['body'], 'Track Delivery')
            && !str_contains($categoryPage['body'], 'My Orders'),
        'catalog renders the responsive shop header and product quantity controls'
    );
    $shopHome = shop_test_request('/shop', $cookieCustomer);
    shop_test_check(
        $shopHome['status'] === 200
            && str_contains($shopHome['body'], 'aria-current="page">Home</a>')
            && str_contains($shopHome['body'], 'shop-homepage-badge')
            && str_contains($shopHome['body'], 'shop-homepage-cta--browse')
            && str_contains($shopHome['body'], 'shop-homepage-cta--tracking')
            && str_contains($shopHome['body'], 'Browse All Supplies')
            && str_contains($shopHome['body'], 'Order Tracking'),
        'customer home shows the active single-row navigation and accessible hero actions'
    );
    shop_test_check(
        !str_contains($categoryPage['body'], 'Apply filters')
            && !str_contains($categoryPage['body'], '>Reset</a>')
            && str_contains($categoryPage['body'], 'data-auto-submit')
            && str_contains($categoryPage['body'], 'Sort: Price low to high'),
        'catalog display filters apply without redundant filter buttons'
    );
    $searchPage = shop_test_request('/shop/products?q=' . rawurlencode($tag), $cookieCustomer);
    shop_test_check(str_contains($searchPage['body'], 'Shop Test Updated ' . $tag), 'customer catalog search finds live product records');
    $detailPage = shop_test_request('/shop/product?id=' . $productA, $cookieCustomer);
    shop_test_check($detailPage['status'] === 200 && str_contains($detailPage['body'], 'Shop Test Updated ' . $tag) && str_contains($detailPage['body'], '₱2.75'), 'product details show live listing and price');
    $inStockPage = shop_test_request('/shop/products?category=' . rawurlencode((string) catalog_category($categoryId)['slug']) . '&in_stock=1&sort=price_asc', $cookieCustomer);
    shop_test_check(
        str_contains($inStockPage['body'], 'Shop Test Updated ' . $tag)
            && !str_contains($inStockPage['body'], 'Shop Test Out Of Stock ' . $tag)
            && str_contains($inStockPage['body'], 'name="category"')
            && str_contains($inStockPage['body'], 'name="in_stock" value="1"')
            && str_contains($inStockPage['body'], 'name="sort" value="price_asc"')
            && str_contains($inStockPage['body'], 'href="/shop/products?in_stock=1&amp;sort=price_asc"'),
        'stock filtering works and header search retains the current filters'
    );
    $sortedCatalog = shop_test_request('/shop/products?category=' . rawurlencode($categorySlug) . '&sort=price_asc', $cookieCustomer);
    $updatedPosition = strpos($sortedCatalog['body'], 'Shop Test Updated ' . $tag);
    $outOfStockPosition = strpos($sortedCatalog['body'], 'Shop Test Out Of Stock ' . $tag);
    shop_test_check(
        $updatedPosition !== false && $outOfStockPosition !== false && $updatedPosition < $outOfStockPosition,
        'catalog sort order follows the selected price sort'
    );

    $salesBefore = (int) $pdo->query('SELECT COUNT(*) FROM sales')->fetchColumn();
    $catalogPage = shop_test_request('/shop/products?q=' . rawurlencode($tag), $cookieCustomer);
    $invalidAdd = shop_test_request('/shop/cart/add', $cookieCustomer, 'POST', [
        'csrf_token' => 'invalid-token',
        'product_id' => (string) $productA,
        'quantity' => '1',
    ]);
    shop_test_check($invalidAdd['status'] === 403 && (int) catalog_product($productA)['quantity'] === 5, 'cart rejects an invalid CSRF token without changing stock');
    $addResponse = shop_test_request('/shop/cart/add', $cookieCustomer, 'POST', [
        'csrf_token' => shop_test_token($catalogPage['body']),
        'product_id' => (string) $productA,
        'quantity' => '2',
    ]);
    shop_test_check($addResponse['status'] === 303 && parse_url($addResponse['location'], PHP_URL_PATH) === '/shop/cart', 'customer can add an in-stock item to cart');
    shop_test_check((int) catalog_product($productA)['quantity'] === 5, 'adding to cart does not reserve or deduct inventory');
    $cartPage = shop_test_request('/shop/cart', $cookieCustomer);
    shop_test_check(str_contains($cartPage['body'], 'Shop Test Updated ' . $tag) && str_contains($cartPage['body'], '₱5.50'), 'cart renders live product quantity and subtotal');
    shop_test_check(str_contains($cartPage['body'], 'Cart (2)'), 'header cart count updates after adding items');
    shop_test_check(str_contains($cartPage['body'], 'Checkout unavailable') && !str_contains($cartPage['body'], 'Proceed to Checkout'), 'cart clearly disables checkout');

    inventory_move($productA, 'stock_out', '4', $userIds['owner'], ['reason' => 'Shop cart stock revalidation test']);
    $changedStockCart = shop_test_request('/shop/cart', $cookieCustomer);
    shop_test_check(str_contains($changedStockCart['body'], 'Only 1 piece available now'), 'cart warns when live stock falls below its quantity');
    $excessUpdate = shop_test_request('/shop/cart/update', $cookieCustomer, 'POST', [
        'csrf_token' => shop_test_token($changedStockCart['body']),
        'product_id' => (string) $productA,
        'quantity' => '2',
    ]);
    $afterExcessUpdate = shop_test_request('/shop/cart', $cookieCustomer);
    shop_test_check($excessUpdate['status'] === 303 && str_contains($afterExcessUpdate['body'], 'Only 1 piece currently available'), 'cart rejects quantity updates above live stock');
    $validUpdate = shop_test_request('/shop/cart/update', $cookieCustomer, 'POST', [
        'csrf_token' => shop_test_token($afterExcessUpdate['body']),
        'product_id' => (string) $productA,
        'quantity' => '1',
    ]);
    $validCart = shop_test_request('/shop/cart', $cookieCustomer);
    shop_test_check($validUpdate['status'] === 303 && str_contains($validCart['body'], '₱2.75'), 'customer can update cart quantity and see recalculated subtotal');

    $checkoutResponse = shop_test_request('/shop/checkout', $cookieCustomer, 'POST', [
        'csrf_token' => shop_test_token($validCart['body']),
    ]);
    $checkoutPage = shop_test_request('/shop/checkout', $cookieCustomer);
    shop_test_check($checkoutResponse['status'] === 303 && str_contains($checkoutPage['body'], 'Online checkout is not available yet'), 'checkout endpoint remains explicitly unavailable');
    shop_test_check((int) catalog_product($productA)['quantity'] === 1 && (int) $pdo->query('SELECT COUNT(*) FROM sales')->fetchColumn() === $salesBefore, 'disabled checkout creates no sale and makes no inventory change');

    $removeResponse = shop_test_request('/shop/cart/remove', $cookieCustomer, 'POST', [
        'csrf_token' => shop_test_token($validCart['body']),
        'product_id' => (string) $productA,
    ]);
    $emptyCart = shop_test_request('/shop/cart', $cookieCustomer);
    shop_test_check($removeResponse['status'] === 303 && str_contains($emptyCart['body'], 'Your cart is empty'), 'customer can remove an item from the cart');
    $tracking = shop_test_request('/shop/track', $cookieCustomer);
    $orders = shop_test_request('/shop/orders', $cookieCustomer);
    shop_test_check(str_contains($tracking['body'], 'not enabled yet') && !str_contains($tracking['body'], 'ORD-4091'), 'tracking page does not fabricate order status');
    shop_test_check(str_contains($orders['body'], 'no online orders to display') && !str_contains($orders['body'], 'ORD-4091'), 'order history does not show sample purchases');
    shop_test_check(str_contains($emptyCart['body'], 'Cart (0)'), 'shared shop navigation displays the live cart count');

    catalog_set_product_archived($productB, true);
    $archivedDetail = shop_test_request('/shop/product?id=' . $productB, $cookieCustomer);
    shop_test_check($archivedDetail['status'] === 404, 'archived product details are unavailable to customers');

    echo 'All ' . $passed . ' shop checks passed.' . PHP_EOL;
} catch (Throwable $error) {
    $output = ob_get_clean();
    if ($output !== false) {
        fwrite(STDOUT, $output);
    }
    fwrite(STDERR, $error->getMessage() . PHP_EOL);
    if (is_file($serverLog)) {
        fwrite(STDERR, (string) file_get_contents($serverLog));
    }
    $exitCode = 1;
} finally {
    if (is_resource($server)) {
        proc_terminate($server);
        proc_close($server);
    }
    if (isset($tag)) {
        shop_test_cleanup($pdo, $tag);
    }
    foreach ([$serverLog, $cookieStaff, $cookieCustomer] as $tempFile) {
        if (is_string($tempFile) && is_file($tempFile)) {
            unlink($tempFile);
        }
    }
}

if (isset($exitCode)) {
    exit($exitCode);
}
$output = ob_get_clean();
if ($output !== false) {
    fwrite(STDOUT, $output);
}
