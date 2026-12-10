<?php
declare(strict_types=1);

require_once __DIR__ . '/app/bootstrap.php';

ini_set('display_errors', '0');
set_exception_handler(static function (Throwable $error): void {
    error_log('RCS unhandled application error: ' . $error->getMessage());
    response_page(500, 'Something went wrong', 'The request could not be completed. Please check the server error log.');
});

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: SAMEORIGIN');
header('Cache-Control: no-store, private');

$screens = [
    'homepage_homepage', 'login_login', 'customer_signup', 'forgot_password_forgot_password', 'reset_password_reset_password',
    'owner_dashboard', 'owner_inventory_dashboard', 'owner_products', 'owner_stock_in', 'owner_stock_out',
    'owner_adjust_stock', 'owner_low_stock', 'owner_stock_counts',
    'owner_categories', 'owner_product_form', 'owner_stock_history',
    'owner_sales_history', 'owner_pos_register', 'assistant_sales_history', 'assistant_sale_receipt',
    'assistant_dashboard', 'assistant_pos_register', 'assistant_online_orders', 'assistant_customers',
    'staff_products', 'staff_product_form',
    'owner_orders', 'owner_suppliers', 'owner_deliveries',
    'staff_suppliers', 'staff_purchase_orders',
    'staff_inventory', 'staff_stock_in', 'staff_stock_counts',
    'owner_units', 'owner_reports', 'owner_users', 'owner_settings', 'owner_profile',
    'staff_reports', 'staff_profile',
    'shop_homepage_shop', 'product_catalog_shop_products', 'product_details_shop_product',
    'shopping_cart_shop_cart', 'checkout_shop_checkout', 'order_tracking_shop_track', 'order_history_shop_orders',
];

$pageFiles = [
    'homepage_homepage' => 'homepage',
    'login_login' => 'auth/login', 'forgot_password_forgot_password' => 'auth/forgot_password',
    'customer_signup' => 'auth/signup',
    'reset_password_reset_password' => 'auth/reset_password',
    'owner_dashboard' => 'owner/dashboard', 'owner_inventory_dashboard' => 'owner/inventory',
    'owner_products' => 'owner/products', 'owner_categories' => 'owner/categories',
    'owner_product_form' => 'owner/product_form', 'owner_stock_in' => 'owner/stock_in',
    'owner_stock_out' => 'owner/stock_out', 'owner_adjust_stock' => 'owner/adjust_stock',
    'owner_low_stock' => 'owner/low_stock', 'owner_stock_counts' => 'owner/stock_counts',
    'owner_stock_history' => 'owner/stock_history', 'owner_sales_history' => 'owner/sales_history',
    'owner_pos_register' => 'staff/pos_register',
    'assistant_dashboard' => 'staff/dashboard', 'assistant_pos_register' => 'staff/pos_register',
    'assistant_sales_history' => 'staff/sales_history', 'assistant_sale_receipt' => 'staff/sale_receipt',
    'assistant_customers' => 'staff/customers', 'assistant_online_orders' => 'staff/online_orders',
    'staff_products' => 'staff/products', 'staff_product_form' => 'staff/product_form',
    'owner_orders' => 'owner/orders', 'owner_suppliers' => 'owner/suppliers',
    'staff_suppliers' => 'staff/suppliers', 'staff_purchase_orders' => 'staff/purchase_orders',
    'staff_inventory' => 'staff/inventory', 'staff_stock_in' => 'staff/stock_in',
    'staff_stock_counts' => 'staff/stock_counts',
    'owner_deliveries' => 'owner/deliveries', 'owner_units' => 'owner/units', 'owner_reports' => 'owner/reports',
    'owner_users' => 'owner/users', 'owner_settings' => 'owner/settings', 'owner_profile' => 'owner/profile',
    'staff_reports' => 'staff/reports', 'staff_profile' => 'staff/profile',
    'shop_homepage_shop' => 'shop/homepage', 'product_catalog_shop_products' => 'shop/products',
    'product_details_shop_product' => 'shop/product_details', 'shopping_cart_shop_cart' => 'shop/cart',
    'checkout_shop_checkout' => 'shop/checkout', 'order_history_shop_orders' => 'shop/orders',
    'order_tracking_shop_track' => 'shop/order_tracking',
];

$routes = [
    '/' => 'homepage_homepage', '/login' => 'login_login', '/signup' => 'customer_signup', '/logout' => 'login_login',
    '/forgot-password' => 'forgot_password_forgot_password', '/reset-password' => 'reset_password_reset_password',
    '/owner/dashboard' => 'owner_dashboard', '/owner/inventory' => 'owner_inventory_dashboard',
    '/owner/products' => 'owner_products', '/owner/products/new' => 'owner_product_form',
    '/owner/products/edit' => 'owner_product_form', '/owner/products/save' => 'owner_product_form',
    '/owner/products/archive' => 'owner_inventory_dashboard', '/owner/products/restore' => 'owner_inventory_dashboard',
    '/owner/categories' => 'owner_categories', '/owner/stock-movements' => 'owner_stock_history',
    '/owner/sales' => 'owner_sales_history', '/owner/pos' => 'owner_pos_register',
    '/staff/sales' => 'assistant_sales_history',
    '/sales/receipt' => 'assistant_sale_receipt',
    '/owner/stock-in' => 'owner_stock_in',
    '/owner/stock-out' => 'owner_stock_out', '/owner/adjust-stock' => 'owner_adjust_stock',
    '/owner/low-stock' => 'owner_low_stock', '/owner/stock-counts' => 'owner_stock_counts',
    '/staff/dashboard' => 'assistant_dashboard', '/staff/pos' => 'assistant_pos_register',
    '/staff/orders' => 'assistant_online_orders', '/staff/customers' => 'assistant_customers',
    '/staff/products' => 'staff_products', '/staff/products/new' => 'staff_product_form',
    '/staff/products/edit' => 'staff_product_form', '/staff/products/save' => 'staff_product_form',
    '/shop' => 'shop_homepage_shop', '/shop/products' => 'product_catalog_shop_products',
    '/shop/product' => 'product_details_shop_product', '/shop/cart' => 'shopping_cart_shop_cart',
    '/shop/checkout' => 'checkout_shop_checkout', '/shop/track' => 'order_tracking_shop_track',
    '/shop/orders' => 'order_history_shop_orders',
    '/owner/orders' => 'owner_orders', '/owner/suppliers' => 'owner_suppliers',
    '/owner/suppliers/save' => 'owner_suppliers',
    '/owner/units' => 'owner_units', '/owner/reports' => 'owner_reports',
    '/owner/users' => 'owner_users', '/owner/settings' => 'owner_settings', '/owner/profile' => 'owner_profile',
    '/owner/users/create' => 'owner_users',
    '/owner/deliveries' => 'owner_deliveries',
    '/staff/suppliers' => 'staff_suppliers', '/staff/suppliers/save' => 'staff_suppliers',
    '/staff/purchase-orders' => 'staff_purchase_orders',
    '/staff/purchase-orders/create' => 'staff_purchase_orders',
    '/staff/purchase-orders/receive' => 'staff_purchase_orders',
    '/staff/orders/status' => 'assistant_online_orders',
    '/staff/inventory' => 'staff_inventory', '/staff/stock-in' => 'staff_stock_in',
    '/staff/stock-counts' => 'staff_stock_counts',
    '/staff/reports' => 'staff_reports', '/staff/profile' => 'staff_profile',
    '/owner/users/toggle' => 'owner_users',
    '/owner/settings/save' => 'owner_settings',
    '/owner/profile/save' => 'owner_profile',
    '/staff/profile/save' => 'staff_profile',

];

$basePath = app_base_path();
$route = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if ($basePath !== '' && str_starts_with($route, $basePath . '/')) {
    $route = substr($route, strlen($basePath));
}
$route = rtrim($route, '/') ?: '/';
$requestQuery = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_QUERY);
$shopCartReturnTo = in_array($route, ['/shop/products', '/shop/product'], true)
    ? $route . (is_string($requestQuery) && $requestQuery !== '' ? '?' . $requestQuery : '')
    : '/shop/products';
$fallback = str_starts_with($route, '/owner/') ? 'owner_dashboard'
    : (str_starts_with($route, '/staff/') ? 'assistant_dashboard'
    : (str_starts_with($route, '/shop/') ? 'shop_homepage_shop' : 'login_login'));
$requestedScreen = $_GET['screen'] ?? $_GET['page'] ?? ($routes[$route] ?? $fallback);
$screen = is_string($requestedScreen) ? $requestedScreen : '';
$screenExists = in_array($screen, $screens, true);
if (!$screenExists) {
    http_response_code(404);
    $screen = 'login_login';
}
$currentPath = in_array($route, ['/owner/stock-out', '/owner/adjust-stock'], true) ? '/owner/stock-in' : $route;
if (str_starts_with($route, '/owner/products/')) $currentPath = '/owner/products';
if (str_starts_with($route, '/staff/products')) $currentPath = '/staff/products';
if (str_starts_with($route, '/owner/orders')) $currentPath = '/owner/orders';
if (str_starts_with($route, '/staff/orders')) $currentPath = '/staff/orders';
if (str_starts_with($route, '/staff/suppliers')) $currentPath = '/staff/suppliers';
if (str_starts_with($route, '/owner/suppliers')) $currentPath = '/owner/suppliers';
if (str_starts_with($route, '/staff/purchase-orders')) $currentPath = '/staff/purchase-orders';
if (str_starts_with($route, '/staff/inventory')) $currentPath = '/staff/inventory';
if (str_starts_with($route, '/staff/stock')) $currentPath = $route;
if (str_starts_with($route, '/owner/users')) $currentPath = '/owner/users';
if (str_starts_with($route, '/owner/settings')) $currentPath = '/owner/settings';
if (str_starts_with($route, '/owner/profile')) $currentPath = '/owner/profile';
if (str_starts_with($route, '/staff/profile')) $currentPath = '/staff/profile';
if (str_starts_with($route, '/owner/deliveries')) $currentPath = '/owner/deliveries';
if (str_starts_with($route, '/owner/units')) $currentPath = '/owner/units';
if (str_starts_with($route, '/owner/reports')) $currentPath = '/owner/reports';
if (str_starts_with($route, '/staff/reports')) $currentPath = '/staff/reports';



function response_page(int $status, string $heading, string $message): void
{
    http_response_code($status);
    $base = app_base_path();
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
        . '<title>' . h($heading) . ' · Rolando Construction Supply</title>'
        . '<link rel="stylesheet" href="' . h($base) . '/assets/css/app.css">'
        . '</head><body><main style="max-width:640px;margin:10vh auto;padding:24px;background:var(--rcs-surface);border:1px solid var(--rcs-border);border-radius:8px">'
        . '<h1 style="font-family:var(--font-heading);font-size:24px">' . h($heading) . '</h1>'
        . '<p>' . h($message) . '</p><a href="' . h($base) . '/login">Return to sign in</a></main></body></html>';
    exit;
}

function login_redirect_error(string $message): void
{
    $_SESSION['_flash_login_error'] = $message;
    redirect('/login');
}

function set_notice(string $type, string $message): void
{
    $_SESSION['_flash_notice'] = ['type' => $type, 'message' => $message];
}

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$isCartAddAjax = $route === '/shop/cart/add'
    && str_contains(strtolower($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json');
$shopScreens = [
    'shop_homepage_shop', 'product_catalog_shop_products', 'product_details_shop_product',
    'shopping_cart_shop_cart', 'checkout_shop_checkout', 'order_tracking_shop_track', 'order_history_shop_orders',
];
$user = current_user();
$isShopPath = $route === '/shop' || str_starts_with($route, '/shop/');
$publicShopPaths = ['/shop', '/shop/products', '/shop/product', '/shop/track'];
$protectedShopScreens = ['shopping_cart_shop_cart', 'checkout_shop_checkout', 'order_history_shop_orders'];
$requiresAuth = ($isShopPath && !in_array($route, $publicShopPaths, true))
    || in_array($screen, $protectedShopScreens, true);
if ($user === null && $requiresAuth) {
    if ($isCartAddAjax) {
        shop_cart_json_response([
            'success' => false,
            'message' => 'Please sign in to add items to your cart.',
            'login_url' => $basePath . '/login',
        ], 401);
    }
    $_SESSION['_flash_login_error'] ??= 'Please sign in to access your cart, checkout, or orders.';
    redirect('/login');
}

if ($route === '/logout' && $method !== 'POST') {
    response_page(405, 'Sign out', 'Use the sign-out button in the portal to end your session.');
}

if ($method === 'POST' && !csrf_is_valid($_POST['csrf_token'] ?? null)) {
    if ($isCartAddAjax) {
        shop_cart_json_response(['success' => false, 'message' => 'Your session expired. Refresh the page and try again.'], 403);
    }
    response_page(403, 'Request expired', 'This form could not be verified. Return to the page and try again.');
}

if ($method === 'POST' && in_array($route, ['/shop/cart/add', '/shop/cart/update', '/shop/cart/remove'], true)) {
    $cartReturnTo = $route === '/shop/cart/add'
        ? shop_cart_return_path($_POST['return_to'] ?? null)
        : '/shop/cart';
    try {
        $productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if (!$productId) {
            throw new InvalidArgumentException('Choose a valid product.');
        }
        if ($route === '/shop/cart/add') {
            shop_cart_add((int) $productId, $_POST['quantity'] ?? null);
            $message = 'Item added to your cart. Inventory has not been reserved or changed.';
            if ($isCartAddAjax) {
                shop_cart_json_response([
                    'success' => true,
                    'cart_count' => shop_cart_count(),
                    'message' => $message,
                ]);
            }
            set_notice('success', $message);
            redirect($cartReturnTo);
        }
        if ($route === '/shop/cart/update') {
            shop_cart_set_quantity((int) $productId, $_POST['quantity'] ?? null);
            set_notice('success', 'Cart quantity updated. Inventory has not been reserved or changed.');
            redirect('/shop/cart');
        }
        shop_cart_remove((int) $productId);
        set_notice('success', 'Item removed from your cart.');
        redirect('/shop/cart');
    } catch (InvalidArgumentException|DomainException $error) {
        if ($isCartAddAjax) {
            shop_cart_json_response([
                'success' => false,
                'cart_count' => shop_cart_count(),
                'message' => $error->getMessage(),
            ], 422);
        }
        set_notice('error', $error->getMessage());
    } catch (PDOException $error) {
        error_log('RCS shop cart database error: ' . $error->getMessage());
        if ($isCartAddAjax) {
            shop_cart_json_response([
                'success' => false,
                'cart_count' => shop_cart_count(),
                'message' => 'Your cart could not be updated. Please try again.',
            ], 500);
        }
        set_notice('error', 'Your cart could not be updated. Please try again.');
    }
    redirect($route === '/shop/cart/add' ? $cartReturnTo : '/shop/cart');
}

if ($route === '/shop/checkout' && $method === 'POST') {
    try {
        $result = orders_create_from_cart($_POST, current_user());
        set_notice('success', 'Order ' . $result['order_number'] . ' placed. Tracking: ' . $result['tracking_code'] . '. Pay offline at pickup/delivery.');
        redirect('/shop/track?code=' . rawurlencode($result['tracking_code']));
    } catch (InvalidArgumentException|DomainException $error) {
        set_notice('error', $error->getMessage());
        redirect('/shop/checkout');
    } catch (Throwable $error) {
        error_log('RCS checkout error: ' . $error->getMessage());
        set_notice('error', 'The order could not be placed. Please try again or contact the store.');
        redirect('/shop/checkout');
    }
}

if ($method === 'POST' && in_array($route, ['/staff/orders/status', '/owner/orders/status'], true)) {
    require_role($route === '/owner/orders/status' ? ['owner'] : ['owner', 'staff']);
    try {
        $oid = (int) ($_POST['order_id'] ?? 0);
        orders_set_status($oid, (string) ($_POST['status'] ?? ''));
        set_notice('success', 'Order status updated.');
    } catch (Throwable $error) {
        set_notice('error', $error->getMessage());
    }
    redirect(str_starts_with($route, '/owner/') ? '/owner/orders' : '/staff/orders');
}

if ($method === 'POST' && in_array($route, ['/staff/suppliers/save', '/owner/suppliers/save'], true)) {
    require_role($route === '/owner/suppliers/save' ? ['owner'] : ['owner', 'staff']);
    try {
        suppliers_save($_POST);
        set_notice('success', 'Supplier and supplied items saved.');
    } catch (Throwable $error) {
        set_notice('error', $error->getMessage());
    }
    redirect(str_starts_with($route, '/owner/') ? '/owner/suppliers' : '/staff/suppliers');
}

if ($method === 'POST' && $route === '/staff/purchase-orders/create') {
    require_role(['owner', 'staff']);
    try {
        $poId = po_create($_POST, (int) (current_user()['id'] ?? 0));
        set_notice('success', 'Purchase order created.');
    } catch (Throwable $error) {
        set_notice('error', $error->getMessage());
    }
    redirect('/staff/purchase-orders');
}

if ($method === 'POST' && $route === '/staff/purchase-orders/receive') {
    require_role(['owner', 'staff']);
    try {
        po_mark_received((int) ($_POST['po_id'] ?? 0), (int) (current_user()['id'] ?? 0));
        set_notice('success', 'Purchase order received into inventory.');
    } catch (Throwable $error) {
        set_notice('error', $error->getMessage());
    }
    redirect('/staff/purchase-orders');
}



if ($route === '/login' && $method === 'POST') {
    $identifier = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if ($identifier === '' || $password === '' || mb_strlen($identifier) > 254 || strlen($password) > 4096) {
        login_redirect_error('Enter your email address or username and password.');
    }
    try {
        $user = authenticate($identifier, $password);
    } catch (Throwable $error) {
        error_log('RCS login database error: ' . $error->getMessage());
        login_redirect_error('Sign in is temporarily unavailable. Check the database setup and try again.');
    }
    if ($user === null) {
        login_redirect_error('The email/username or password is incorrect, or the account is inactive.');
    }
    if (!in_array($user['role'], ['owner', 'staff', 'customer'], true)) {
        login_redirect_error('This account type cannot sign in here.');
    }

    session_regenerate_id(true);
    $_SESSION['user'] = $user;
    $_SESSION['_created'] = time();
    $_SESSION['_last_activity'] = time();
    $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    redirect(user_home_path($user));
}

if ($route === '/signup' && $method === 'POST') {
    $user = current_user();
    if ($user !== null) {
        redirect(user_home_path($user));
    }

    try {
        register_customer_account(
            (string) ($_POST['full_name'] ?? ''),
            (string) ($_POST['username'] ?? ''),
            (string) ($_POST['email'] ?? ''),
            (string) ($_POST['password'] ?? ''),
            (string) ($_POST['password_confirmation'] ?? '')
        );
        $_SESSION['_flash_login_success'] = 'Your customer account has been created. Sign in to continue.';
        redirect('/login');
    } catch (InvalidArgumentException $error) {
        $_SESSION['_flash_signup_error'] = $error->getMessage();
        redirect('/signup');
    } catch (PDOException $error) {
        if ($error->getCode() === '23000') {
            $_SESSION['_flash_signup_error'] = 'That username or email is already registered.';
        } else {
            error_log('RCS customer signup database error: ' . $error->getMessage());
            $_SESSION['_flash_signup_error'] = 'Sign up is temporarily unavailable. Please try again.';
        }
        redirect('/signup');
    }
}

if ($route === '/logout' && $method === 'POST') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax',
        ]);
    }
    session_destroy();
    redirect('/login');
}

$ownerScreens = ['owner_dashboard', 'owner_inventory_dashboard', 'owner_products', 'owner_stock_in', 'owner_stock_out', 'owner_adjust_stock', 'owner_low_stock', 'owner_stock_counts', 'owner_categories', 'owner_product_form', 'owner_stock_history', 'owner_sales_history', 'owner_pos_register', 'owner_orders', 'owner_suppliers', 'owner_units', 'owner_reports', 'owner_users', 'owner_settings', 'owner_profile'];
$staffScreens = ['assistant_dashboard', 'assistant_pos_register', 'assistant_online_orders', 'assistant_customers', 'assistant_sales_history', 'assistant_sale_receipt', 'staff_products', 'staff_product_form', 'staff_suppliers', 'staff_purchase_orders', 'staff_inventory', 'staff_stock_in', 'staff_stock_counts', 'staff_reports', 'staff_profile'];
if (str_starts_with($route, '/owner/') || in_array($screen, $ownerScreens, true)) {
    require_role(['owner']);
} elseif (str_starts_with($route, '/staff/') || in_array($screen, $staffScreens, true)) {
    require_role(['owner', 'staff']);
}

if ($method === 'POST' && $route === '/owner/users/toggle') {
    try {
        portal_set_user_active((int) ($_POST['user_id'] ?? 0), ($_POST['active'] ?? '') === '1', (int) (current_user()['id'] ?? 0));
        set_notice('success', 'User status updated.');
    } catch (Throwable $error) {
        set_notice('error', $error->getMessage());
    }
    redirect('/owner/users');
}

if ($method === 'POST' && $route === '/owner/users/create') {
    try {
        $postedString = static fn(string $key): string => is_string($_POST[$key] ?? null) ? $_POST[$key] : '';
        $role = is_string($_POST['role'] ?? null) ? $_POST['role'] : '';
        create_managed_user_account(
            $postedString('full_name'),
            $postedString('username'),
            $postedString('email'),
            $postedString('password'),
            $postedString('password_confirmation'),
            $role
        );
        set_notice('success', ucfirst($role) . ' account created. They can now sign in.');
    } catch (InvalidArgumentException $error) {
        set_notice('error', $error->getMessage());
    } catch (PDOException $error) {
        if ($error->getCode() === '23000') {
            set_notice('error', 'That username or email is already registered.');
        } else {
            error_log('RCS Owner user creation database error: ' . $error->getMessage());
            set_notice('error', 'The account could not be created. Check the database and try again.');
        }
    } catch (Throwable $error) {
        error_log('RCS Owner user creation error: ' . $error->getMessage());
        set_notice('error', 'The account could not be created. Please try again.');
    }
    redirect('/owner/users');
}

if ($method === 'POST' && $route === '/owner/settings/save') {
    try {
        portal_settings_save($_POST);
        set_notice('success', 'Store settings saved.');
    } catch (Throwable $error) {
        set_notice('error', $error->getMessage());
    }
    redirect('/owner/settings');
}

if ($method === 'POST' && in_array($route, ['/owner/profile/save', '/staff/profile/save'], true)) {
    try {
        portal_update_profile($_POST, (int) (current_user()['id'] ?? 0));
        set_notice('success', 'Profile updated.');
    } catch (Throwable $error) {
        set_notice('error', $error->getMessage());
    }
    redirect($route === '/owner/profile/save' ? '/owner/profile' : '/staff/profile');
}

if ($method === 'POST' && $route !== '/owner/checkout' && (str_starts_with($route, '/owner/') || in_array($route, ['/staff/stock-in'], true))) {
    try {
        if ($route === '/owner/sales/void') {
            $saleId = filter_var($_POST['sale_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if (!$saleId) throw new InvalidArgumentException('Choose a valid sale.');
            sales_void((int) $saleId, (int) current_user()['id']);
            set_notice('success', 'Sale voided. Its stock was restored and the receipt history was retained.');
            redirect('/owner/sales');
        }
        if ($route === '/owner/categories') {
            $action = (string) ($_POST['action'] ?? '');
            if ($action === 'save_category') {
                catalog_save_category($_POST);
                set_notice('success', 'Category saved.');
            } elseif ($action === 'toggle_category') {
                $categoryId = filter_var($_POST['category_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                if (!$categoryId) throw new InvalidArgumentException('Choose a valid category.');
                catalog_set_category_active((int) $categoryId, ($_POST['active'] ?? '') === '1');
                set_notice('success', 'Category status updated.');
            } else {
                throw new InvalidArgumentException('Choose a valid category action.');
            }
            redirect('/owner/categories');
        }

        if ($route === '/owner/products/save') {
            catalog_save_product($_POST, $_FILES['image'] ?? null);
            set_notice('success', 'Product details saved. Stock quantities were not changed.');
            redirect('/owner/products');
        }

        if ($route === '/owner/products/archive' || $route === '/owner/products/restore') {
            $productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if (!$productId) throw new InvalidArgumentException('Choose an existing product by its exact name, SKU, or catalog suggestion.');
            catalog_set_product_archived((int) $productId, $route === '/owner/products/archive');
            set_notice('success', $route === '/owner/products/archive' ? 'Product archived. Its history remains intact.' : 'Product restored.');
            redirect($route === '/owner/products/archive' ? '/owner/products?archived=1' : '/owner/products');
        }

        $movementType = match ($route) {
            '/owner/stock-in', '/staff/stock-in' => 'stock_in',
            '/owner/stock-out' => 'stock_out',
            '/owner/adjust-stock' => 'adjustment',
            default => null,
        };
        if ($movementType !== null) {
            if (in_array($route, ['/owner/stock-in', '/staff/stock-in'], true) && array_key_exists('product_picker', $_POST)) {
                if (!is_string($_POST['product_picker'])) {
                    throw new InvalidArgumentException('Choose a product from the catalog suggestions.');
                }
                $productId = catalog_stock_product_picker_id($_POST['product_picker']);
            } else {
                $productId = filter_var($_POST['product_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            }
            if (!$productId) throw new InvalidArgumentException('Choose a valid product.');
            $quantity = $_POST[$movementType === 'adjustment' ? 'actual_count' : 'quantity'] ?? null;
            if (!is_string($quantity) && !is_int($quantity)) {
                throw new InvalidArgumentException('Enter a whole-number quantity.');
            }
            $reference = $_POST['reference'] ?? '';
            if (in_array($route, ['/owner/stock-in', '/owner/stock-out'], true)) {
                $supplierIdValue = $_POST['supplier_id'] ?? '0';
                if (!is_string($supplierIdValue) && !is_int($supplierIdValue)) {
                    throw new InvalidArgumentException('Choose a valid supplier or use the local supplier option.');
                }
                $supplierId = filter_var($supplierIdValue, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
                if ($supplierId === false) {
                    throw new InvalidArgumentException('Choose a valid supplier or use the local supplier option.');
                }
                $supplier = suppliers_source_for_product((int) $supplierId, (int) $productId);
            } else {
                $supplier = $_POST['supplier'] ?? '';
            }
            $reason = $_POST['reason'] ?? '';
            $notes = $_POST['notes'] ?? '';
            foreach ([$reference, $supplier, $reason, $notes] as $value) {
                if (!is_string($value)) {
                    throw new InvalidArgumentException('Enter text values for the stock movement details.');
                }
            }
            $reference = trim($reference);
            $generatedReference = false;
            if ($movementType === 'stock_in' && $reference === '') {
                $reference = 'STK-' . date('Ymd-His') . '-' . strtoupper(bin2hex(random_bytes(3)));
                $generatedReference = true;
            }
            $result = inventory_move((int) $productId, $movementType, $quantity, (int) current_user()['id'], [
                'reference' => $reference,
                'supplier' => $supplier,
                'reason' => $reason,
                'notes' => $notes,
            ]);
            if ($movementType === 'stock_in') {
                $referenceLabel = $generatedReference ? 'Generated reference: ' : 'Receipt/PO reference: ';
                set_notice('success', sprintf(
                    'Stock in recorded. Quantity changed from %s to %s. %s%s.',
                    number_format($result['before']),
                    number_format($result['after']),
                    $referenceLabel,
                    $reference
                ));
            } else {
                set_notice('success', sprintf('Stock updated from %s to %s.', number_format($result['before']), number_format($result['after'])));
            }
            redirect('/owner/inventory');
        }
        response_page(404, 'Unknown action', 'That Owner action is not available.');
    } catch (InvalidArgumentException|DomainException $error) {
        set_notice('error', $error->getMessage());
    } catch (PDOException $error) {
        error_log('RCS catalog/inventory database error: ' . $error->getMessage());
        $message = $error->getCode() === '23000'
            ? 'A duplicate value or related record prevents this change.'
            : 'The change could not be saved. Check the database and try again.';
        set_notice('error', $message);
    } catch (Throwable $error) {
        error_log('RCS catalog/inventory error: ' . $error->getMessage());
        set_notice('error', 'The change could not be saved. Please try again.');
    }

    if ($route === '/owner/categories') {
        $categoryId = (int) ($_POST['category_id'] ?? 0);
        redirect('/owner/categories' . ($categoryId > 0 ? '?edit=' . $categoryId : ''));
    }
    if (in_array($route, ['/owner/products/save', '/owner/products/archive', '/owner/products/restore'], true)) {
        $productId = (int) ($_POST['product_id'] ?? 0);
        redirect($productId > 0 ? '/owner/products/edit?id=' . $productId : '/owner/products/new');
    }
    if ($route === '/owner/sales/void') redirect('/owner/sales');
    redirect(in_array($route, ['/owner/stock-in', '/owner/stock-out', '/owner/adjust-stock', '/staff/stock-in'], true) ? $route : (str_starts_with($route, '/staff/') ? '/staff/inventory' : '/owner/inventory'));
}

if ($method === 'POST' && in_array($route, ['/staff/checkout', '/owner/checkout'], true)) {
    $posPath = $route === '/owner/checkout' ? '/owner/pos' : '/staff/pos';
    try {
        $nonce = (string) ($_POST['idempotency_key'] ?? '');
        $isRetry = preg_match('/\A[a-f0-9]{64}\z/', $nonce)
            && sales_find_by_idempotency_key($nonce, (int) current_user()['id']) !== null;
        $issuedKeys = is_array($_SESSION['pos_idempotency_keys'] ?? null) ? $_SESSION['pos_idempotency_keys'] : [];
        if (!$isRetry && empty($issuedKeys[$nonce])) {
            throw new DomainException('This checkout form has expired. Refresh the register and try again.');
        }
        $result = sales_create_cash_sale(
            $_POST['items'] ?? [],
            $_POST['cash_received'] ?? '',
            (int) current_user()['id'],
            $nonce
        );
        unset($_SESSION['pos_cart'], $_SESSION['pos_idempotency_keys'][$nonce]);
        unset($_SESSION['pos_cash_received']);
        redirect('/sales/receipt?id=' . $result['sale_id']);
    } catch (InvalidArgumentException|DomainException $error) {
        $_SESSION['pos_cart'] = is_array($_POST['items'] ?? null) ? $_POST['items'] : [];
        $_SESSION['pos_cash_received'] = (string) ($_POST['cash_received'] ?? '');
        set_notice('error', $error->getMessage());
        redirect($posPath);
    } catch (Throwable $error) {
        error_log('RCS checkout error: ' . $error->getMessage());
        $_SESSION['pos_cart'] = is_array($_POST['items'] ?? null) ? $_POST['items'] : [];
        $_SESSION['pos_cash_received'] = (string) ($_POST['cash_received'] ?? '');
        set_notice('error', 'The sale could not be completed. No partial changes were kept.');
        redirect($posPath);
    }
}

if ($method === 'POST' && $route === '/staff/products/save') {
    try {
        catalog_save_staff_product($_POST, $_FILES['image'] ?? null);
        set_notice('success', 'Product listing saved. Stock and cost details were not changed.');
        redirect('/staff/products');
    } catch (InvalidArgumentException|DomainException $error) {
        set_notice('error', $error->getMessage());
    } catch (PDOException $error) {
        error_log('RCS staff product save database error: ' . $error->getMessage());
        set_notice('error', $error->getCode() === '23000'
            ? 'A product with that SKU or barcode already exists.'
            : 'The product listing could not be saved. Check the database and try again.');
    } catch (Throwable $error) {
        error_log('RCS staff product save error: ' . $error->getMessage());
        set_notice('error', 'The product listing could not be saved. Please try again.');
    }
    $productId = filter_var($_POST['product_id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
    redirect($productId > 0 ? '/staff/products/edit?id=' . $productId : '/staff/products/new');
}

if ($method === 'POST') {
    response_page(501, 'Preview only', 'This screen is not connected to a data operation in Stage 2.');
}

$user = current_user();
if (in_array($screen, ['login_login', 'customer_signup'], true) && $user !== null) {
    redirect(user_home_path($user));
}


$viewData = [];
if ($screen === 'homepage_homepage') {
    try {
        $viewData['featured_products'] = array_slice(catalog_shop_products(), 0, 6);
        $viewData['store_settings'] = portal_settings_get();
    } catch (PDOException $error) {
        error_log('RCS homepage data read error: ' . $error->getMessage());
        response_page(500, 'Homepage unavailable', 'Store information could not be loaded. Please try again later.');
    }
}
if (in_array($screen, ['product_catalog_shop_products', 'product_details_shop_product', 'shopping_cart_shop_cart'], true)) {
    try {
        if ($screen === 'product_catalog_shop_products') {
            $rawSearch = $_GET['q'] ?? '';
            $rawCategory = $_GET['category'] ?? '';
            $rawSort = $_GET['sort'] ?? '';
            $viewData['search'] = is_string($rawSearch) ? mb_substr(trim($rawSearch), 0, 120) : '';
            $viewData['category_slug'] = is_string($rawCategory) ? mb_substr(trim($rawCategory), 0, 100) : '';
            $viewData['in_stock'] = ($_GET['in_stock'] ?? '') === '1';
            $viewData['sort'] = is_string($rawSort) && in_array($rawSort, ['price_asc', 'price_desc', 'newest'], true)
                ? $rawSort
                : 'name';
            $viewData['categories'] = catalog_shop_categories();
            $viewData['products'] = catalog_shop_products(
                $viewData['search'],
                $viewData['category_slug'],
                $viewData['in_stock'],
                $viewData['sort']
            );
        } elseif ($screen === 'product_details_shop_product') {
            $productId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $viewData['product'] = $productId ? catalog_shop_product((int) $productId) : null;
            if ($viewData['product'] === null) {
                response_page(404, 'Product not found', 'This product is no longer available in the shop catalog.');
            }
        } else {
            $viewData['cart'] = shop_cart_contents();
        }
    } catch (PDOException $error) {
        error_log('RCS shop catalog read error: ' . $error->getMessage());
        response_page(500, 'Shop data unavailable', 'The shop catalog could not be loaded. Check the database connection and try again.');
    }
}
if (in_array($screen, ['staff_products', 'staff_product_form'], true)) {
    try {
        if ($screen === 'staff_products') {
            $rawSearch = $_GET['q'] ?? '';
            $viewData['search'] = is_string($rawSearch) ? mb_substr(trim($rawSearch), 0, 120) : '';
            $viewData['products'] = catalog_shop_products($viewData['search']);
        } else {
            $editId = $route === '/staff/products/edit'
                ? (filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0)
                : 0;
            $viewData['product'] = $editId > 0 ? catalog_product($editId) : null;
            if ($editId > 0 && ($viewData['product'] === null || (bool) $viewData['product']['is_archived'])) {
                response_page(404, 'Product not found', 'The requested active product does not exist.');
            }
            $viewData['categories'] = catalog_categories('', false);
        }
    } catch (PDOException $error) {
        error_log('RCS staff product read error: ' . $error->getMessage());
        response_page(500, 'Product data unavailable', 'Product data could not be loaded. Check the database connection and try again.');
    }
}
if (in_array($screen, ['assistant_pos_register', 'owner_pos_register'], true)) {
    $viewData['search'] = mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 120);
    $viewData['category_id'] = filter_var($_GET['category_id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) ?: 0;
    $viewData['products'] = sales_active_products($viewData['search'], $viewData['category_id']);
    $viewData['categories'] = sales_categories();
    $viewData['cart'] = is_array($_SESSION['pos_cart'] ?? null) ? $_SESSION['pos_cart'] : [];
    $viewData['cart_products'] = sales_cart_products($viewData['cart']);
    $viewData['idempotency_key'] = bin2hex(random_bytes(32));
    $issuedKeys = is_array($_SESSION['pos_idempotency_keys'] ?? null) ? $_SESSION['pos_idempotency_keys'] : [];
    $issuedKeys[$viewData['idempotency_key']] = true;
    if (count($issuedKeys) > 10) $issuedKeys = array_slice($issuedKeys, -10, null, true);
    $_SESSION['pos_idempotency_keys'] = $issuedKeys;
}
if (in_array($screen, ['owner_sales_history', 'assistant_sales_history'], true)) {
    $viewData['search'] = mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 80);
    $viewData['from'] = trim((string) ($_GET['from'] ?? ''));
    $viewData['to'] = trim((string) ($_GET['to'] ?? ''));
    $viewData['sales'] = sales_list($viewData['search'], $viewData['from'], $viewData['to'], (int) ($_GET['page'] ?? 1));
}
if ($screen === 'assistant_sale_receipt') {
    $saleId = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
    $viewData['sale'] = $saleId > 0 ? sales_get_receipt($saleId) : null;
    if ($viewData['sale'] === null) response_page(404, 'Receipt not found', 'The requested sale receipt does not exist.');
}
if (in_array($screen, ['owner_dashboard', 'owner_inventory_dashboard', 'owner_products', 'owner_categories', 'owner_product_form', 'owner_stock_in', 'owner_stock_out', 'owner_adjust_stock', 'owner_low_stock', 'owner_stock_history'], true)) {
    try {
        if ($screen === 'owner_dashboard') {
            $viewData['dashboard'] = portal_owner_dashboard_data();
        } elseif (in_array($screen, ['owner_inventory_dashboard', 'owner_products'], true)) {
            $viewData['search'] = mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 120);
            $viewData['category_id'] = filter_var($_GET['category_id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) ?: 0;
            $viewData['archived'] = ($_GET['archived'] ?? '') === '1';
            $viewData['products'] = catalog_products($viewData['search'], $viewData['category_id'], $viewData['archived']);
            $viewData['product_count'] = catalog_product_count($viewData['search'], $viewData['category_id'], $viewData['archived']);
            $viewData['categories'] = catalog_categories('', true);
            $viewData['summary'] = catalog_stock_summary();
        } elseif ($screen === 'owner_categories') {
            $viewData['search'] = mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 120);
            $viewData['categories'] = catalog_categories($viewData['search'], true);
            $editId = filter_var($_GET['edit'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) ?: 0;
            $viewData['category'] = $editId > 0 ? catalog_category($editId) : null;
            if ($editId > 0 && $viewData['category'] === null) {
                response_page(404, 'Category not found', 'The requested category does not exist.');
            }
        } elseif ($screen === 'owner_product_form') {
            $editId = $route === '/owner/products/edit' ? (filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0) : 0;
            $viewData['product'] = $editId > 0 ? catalog_product($editId) : null;
            if ($editId > 0 && $viewData['product'] === null) {
                response_page(404, 'Product not found', 'The requested product does not exist.');
            }
            $viewData['categories'] = catalog_categories('', true);
        } elseif (in_array($screen, ['owner_stock_in', 'owner_stock_out', 'owner_adjust_stock'], true)) {
            $viewData['products'] = catalog_products('', 0, false);
            $requestedId = filter_var($_GET['product_id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
            $requestedSku = trim((string) ($_GET['item'] ?? ''));
            $viewData['selected_product'] = null;
            foreach ($viewData['products'] as $candidate) {
                if (($requestedId > 0 && (int) $candidate['id'] === $requestedId)
                    || ($requestedSku !== '' && hash_equals((string) $candidate['sku'], $requestedSku))) {
                    $viewData['selected_product'] = $candidate;
                    break;
                }
            }
            $viewData['suppliers'] = suppliers_list(true);
            $viewData['selected_supplier_id'] = filter_var(
                $_GET['supplier_id'] ?? 0,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 0]]
            ) ?: 0;
        } elseif ($screen === 'owner_low_stock') {
            $viewData['products'] = catalog_low_stock_products();
        } elseif ($screen === 'owner_stock_history') {
            $viewData['search'] = mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 120);
            $viewData['history'] = catalog_inventory_history($viewData['search']);
        }
        $viewData['low_stock_count'] = match ($screen) {
            'owner_low_stock' => count($viewData['products']),
            'owner_dashboard' => (int) $viewData['dashboard']['low_stock_count'],
            default => count(catalog_low_stock_products()),
        };
    } catch (Throwable $error) {
        error_log('RCS Owner catalog read error: ' . $error->getMessage());
        response_page(500, 'Data unavailable', 'The Owner data could not be loaded. Check the database connection and try again.');
    }
}


// Orders / suppliers view data
try {
    if (in_array($screen, ['assistant_online_orders', 'owner_orders'], true)) {
        $viewData['search'] = mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 120);
        $viewData['status_filter'] = mb_substr(trim((string) ($_GET['status'] ?? 'all')), 0, 40);
        $viewData['order_counts'] = orders_status_counts();
        $viewData['orders'] = orders_list(
            $viewData['status_filter'] === 'all' ? '' : $viewData['status_filter'],
            $viewData['search']
        );
    }
    if (in_array($screen, ['staff_suppliers', 'owner_suppliers'], true)) {
        $viewData['suppliers'] = suppliers_list(false);
        if ($screen === 'owner_suppliers') {
            $viewData['products'] = catalog_products('', 0, false);
        }
    }
    if ($screen === 'staff_purchase_orders') {
        $viewData['suppliers'] = suppliers_list(true);
        $viewData['products'] = catalog_products('', 0, false);
        $viewData['selected_supplier_id'] = filter_var($_GET['supplier_id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) ?: 0;
        $viewData['selected_product_id'] = filter_var($_GET['product_id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) ?: 0;
        $viewData['purchase_orders'] = po_list();
    }
    if ($screen === 'checkout_shop_checkout') {
        $viewData['cart'] = shop_cart_contents();
    }
    if ($screen === 'order_history_shop_orders') {
        $u = current_user();
        $viewData['orders'] = orders_for_customer(
            isset($u['id']) ? (int) $u['id'] : null,
            (string) ($u['email'] ?? '')
        );
    }
    if ($screen === 'order_tracking_shop_track') {
        $code = trim((string) ($_GET['code'] ?? ''));
        $viewData['tracking_code'] = $code;
        $viewData['tracked_order'] = $code !== '' ? orders_find_by_tracking($code) : null;
    }
} catch (Throwable $error) {
    error_log('RCS orders/suppliers view error: ' . $error->getMessage());
}


try {
    if ($screen === 'owner_units') {
        $viewData['units'] = portal_units_summary();
        $viewData['selected_unit'] = mb_substr(trim((string)($_GET['unit'] ?? '')), 0, 40);
        $viewData['unit_products'] = $viewData['selected_unit'] !== ''
            ? portal_units_products($viewData['selected_unit'])
            : [];
    }
    if ($screen === 'owner_deliveries') {
        $viewData['status_filter'] = mb_substr(trim((string)($_GET['status'] ?? 'all')), 0, 40);
        $viewData['deliveries'] = portal_deliveries($viewData['status_filter']);
    }
    if ($screen === 'owner_reports') {
        $viewData['report'] = portal_owner_report();
    }
    if ($screen === 'owner_users') {
        $viewData['role_filter'] = mb_substr(trim((string)($_GET['role'] ?? '')), 0, 20);
        $viewData['users'] = portal_list_users($viewData['role_filter']);
    }
    if ($screen === 'owner_settings') {
        $viewData['settings'] = portal_settings_get();
    }
    if ($screen === 'staff_reports') {
        $viewData['shift_report'] = portal_staff_shift_report();
    }
} catch (Throwable $error) {
    error_log('RCS portal view error: ' . $error->getMessage());
}

$pageTitle = 'Rolando Construction Supply';
$bodyClass = 'bg-background text-on-surface font-body min-h-[1024px] flex flex-col';
$lowStockCount = (int) ($viewData['low_stock_count'] ?? 0);
$shopCartCount = shop_cart_count();
$pageFile = $pageFiles[$screen] ?? null;
if (!is_string($pageFile) || !is_file(__DIR__ . '/pages/' . $pageFile . '.php')) {
    error_log('RCS page mapping missing or invalid for screen: ' . $screen);
    response_page(404, 'Page unavailable', 'This page is not available.');
}
ob_start();
    require __DIR__ . '/pages/' . $pageFile . '.php';
$pageMarkup = ob_get_clean();
if (in_array($screen, $ownerScreens, true)) {
    $bodyClass .= ' rcs-owner-page';
}

foreach ([
    '<!-- RCS:OWNER_SIDEBAR -->' => __DIR__ . '/partials/owner-sidebar.php',
    '<!-- RCS:STAFF_SIDEBAR -->' => __DIR__ . '/partials/staff-sidebar.php',
    '<!-- RCS:SHOP_HEADER -->' => __DIR__ . '/partials/shop-header.php',
    '<!-- RCS:SHOP_FOOTER -->' => __DIR__ . '/partials/shop-footer.php',
    '<!-- RCS:AUTH_TOPBAR -->' => __DIR__ . '/partials/auth-topbar.php',
    '<!-- RCS:AUTH_FOOTER -->' => __DIR__ . '/partials/auth-footer.php',
    '<!-- RCS:SALES_HISTORY -->' => __DIR__ . '/partials/sales_history_content.php',
] as $marker => $partial) {
    if (str_contains($pageMarkup, $marker)) {
        ob_start();
        require $partial;
        $pageMarkup = str_replace($marker, ob_get_clean(), $pageMarkup);
    }
}

$categoryForForm = $viewData['category'] ?? null;
$productForForm = $viewData['product'] ?? null;
$productSelected = $viewData['selected_product'] ?? null;
$categoryFilterOptions = '<option value="">All Categories</option>';
if (in_array($screen, ['owner_inventory_dashboard', 'owner_products'], true)) {
    foreach ($viewData['categories'] ?? [] as $filterCategory) {
        $selected = (int) ($viewData['category_id'] ?? 0) === (int) $filterCategory['id'] ? ' selected' : '';
        $inactive = !(bool) $filterCategory['is_active'] ? ' (Inactive)' : '';
        $categoryFilterOptions .= '<option value="' . (int) $filterCategory['id'] . '"' . $selected . '>' . h($filterCategory['name'] . $inactive) . '</option>';
    }
}
$stockFormScreens = ['owner_stock_in', 'owner_stock_out', 'owner_adjust_stock'];
$productOptions = in_array($screen, $stockFormScreens, true)
    ? render_product_options($viewData['products'] ?? [], (int) ($productSelected['id'] ?? 0))
    : '';
$emptyProductWarning = in_array($screen, $stockFormScreens, true) && empty($viewData['products'])
    ? '<p class="font-body text-body-md text-on-accent-container">No active products are available. Add a product before recording stock.</p>'
    : '';
$stockInProductOptions = $screen === 'owner_stock_in'
    ? render_stock_in_product_options($viewData['products'] ?? [])
    : '';
$stockInProductValue = $screen === 'owner_stock_in' && $productSelected !== null
    ? h($productSelected['name'] . ' [SKU: ' . $productSelected['sku'] . ']')
    : '';
$supplierOptions = in_array($screen, $stockFormScreens, true)
    ? suppliers_render_options($viewData['suppliers'] ?? [], (int) ($viewData['selected_supplier_id'] ?? 0))
    : '';
$stockInCurrentLevel = $productSelected === null
    ? 'Choose a product above to view its current stock.'
    : 'Current stock: ' . number_format((int) $productSelected['quantity']) . ' ' . h($productSelected['unit']);
$archiveActions = '';
$productImagePreview = '';
if ($screen === 'owner_product_form' && $productForForm !== null) {
    $imagePath = catalog_product_image_url($productForForm['image_path'] ?? null);
    if ($imagePath !== null) {
        $productImagePreview = '<div class="flex flex-wrap items-center gap-4 rounded-xl border border-border p-3">'
            . '<img src="' . h($imagePath) . '" alt="Current product image" width="96" height="96" style="width: 96px; height: 96px; object-fit: cover; border-radius: 8px;">'
            . '<label class="inline-flex items-center gap-2 font-body text-body-sm text-on-surface">'
            . '<input type="checkbox" name="remove_image" value="1">Remove current image</label></div>';
    }
}
if ($screen === 'owner_product_form' && $productForForm !== null) {
    $restore = (bool) $productForForm['is_archived'];
    $archiveActions = '<form action="/owner/products/' . ($restore ? 'restore' : 'archive') . '" method="post" data-backend-form>'
        . '<input type="hidden" name="product_id" value="' . (int) $productForForm['id'] . '">'
        . '<button type="submit" class="inline-flex items-center min-h-[44px] px-5 py-2.5 bg-surface hover:bg-surface-subtle text-on-surface border border-border-strong font-label text-label-lg rounded">'
        . ($restore ? 'Restore Product' : 'Archive Product') . '</button></form>';
}

$pageReplacements = [
    '<!-- RCS:INVENTORY_ROWS -->' => in_array($screen, ['owner_inventory_dashboard', 'owner_products'], true)
        ? render_inventory_rows($viewData['products'] ?? [], (bool) ($viewData['archived'] ?? false))
        : '',
    '<!-- RCS:LOW_STOCK_ROWS -->' => $screen === 'owner_low_stock' ? render_low_stock_rows($viewData['products'] ?? []) : '',
    '<!-- RCS:CATEGORY_ROWS -->' => $screen === 'owner_categories' ? render_category_rows($viewData['categories'] ?? []) : '',
    '<!-- RCS:HISTORY_ROWS -->' => $screen === 'owner_stock_history' ? render_history_rows($viewData['history'] ?? []) : '',
    '<!-- RCS:CATEGORY_OPTIONS -->' => $screen === 'owner_product_form'
        ? render_category_options($viewData['categories'] ?? [], (int) ($productForForm['category_id'] ?? 0))
        : '',
    '<!-- RCS:PRODUCT_OPTIONS -->' => $productOptions,
    '<!-- RCS:SUPPLIER_OPTIONS -->' => $supplierOptions,
    '<!-- RCS:STOCK_IN_PRODUCT_OPTIONS -->' => $stockInProductOptions,
    '<!-- RCS:STOCK_IN_PRODUCT_VALUE -->' => $stockInProductValue,
    '<!-- RCS:STOCK_IN_CURRENT_LEVEL -->' => $stockInCurrentLevel,
    '<!-- RCS:EMPTY_PRODUCT_WARNING -->' => $emptyProductWarning,
    '<!-- RCS:INVENTORY_CATEGORY_OPTIONS -->' => $categoryFilterOptions,
    '<!-- RCS:STOCK_TOTAL -->' => (string) ($viewData['summary']['total'] ?? 0),
    '<!-- RCS:STOCK_HEALTHY -->' => (string) ($viewData['summary']['healthy'] ?? 0),
    '<!-- RCS:STOCK_LOW -->' => (string) ($viewData['summary']['low'] ?? 0),
    '<!-- RCS:STOCK_OUT -->' => (string) ($viewData['summary']['out_of_stock'] ?? 0),
    '<!-- RCS:STOCK_CATEGORY_TOTAL -->' => (string) (in_array($screen, ['owner_inventory_dashboard', 'owner_products', 'owner_categories'], true)
        ? count(array_filter($viewData['categories'] ?? [], static fn(array $category): bool => (bool) $category['is_active']))
        : 0),
    '<!-- RCS:INVENTORY_RESULT_COUNT -->' => (string) count($viewData['products'] ?? []),
    '<!-- RCS:INVENTORY_FILTER_TOTAL -->' => (string) ($viewData['product_count'] ?? 0),
    '<!-- RCS:INVENTORY_PAGE_TITLE -->' => !empty($viewData['archived']) ? 'Archived Products' : ($route === '/owner/products' ? 'Products' : 'Inventory Dashboard'),
    '<!-- RCS:ARCHIVE_LINK -->' => !empty($viewData['archived']) ? '/owner/products' : '/owner/products?archived=1',
    '<!-- RCS:ARCHIVE_LABEL -->' => !empty($viewData['archived']) ? 'Show active products' : 'View archived products',
    '<!-- RCS:ARCHIVED_FILTER -->' => !empty($viewData['archived']) ? '<input type="hidden" name="archived" value="1">' : '',
    '<!-- RCS:LOW_STOCK_COUNT -->' => (string) count($viewData['products'] ?? []),
    '<!-- RCS:CATEGORY_SEARCH -->' => h($viewData['search'] ?? ''),
    '<!-- RCS:INVENTORY_SEARCH -->' => h($viewData['search'] ?? ''),
    '<!-- RCS:HISTORY_SEARCH -->' => h($viewData['search'] ?? ''),
    '<!-- RCS:CATEGORY_ID -->' => (string) (int) ($categoryForForm['id'] ?? 0),
    '<!-- RCS:CATEGORY_NAME -->' => h($categoryForForm['name'] ?? ''),
    '<!-- RCS:CATEGORY_DESCRIPTION -->' => h($categoryForForm['description'] ?? ''),
    '<!-- RCS:CATEGORY_FORM_TITLE -->' => $categoryForForm === null ? 'Add Category' : 'Edit Category',
    '<!-- RCS:CATEGORY_SUBMIT_LABEL -->' => $categoryForForm === null ? 'Save Category' : 'Save Changes',
    '<!-- RCS:PRODUCT_FORM_TITLE -->' => $productForForm === null ? 'Add Product' : 'Edit Product',
    '<!-- RCS:PRODUCT_ID -->' => (string) (int) ($productForForm['id'] ?? 0),
    '<!-- RCS:PRODUCT_SKU -->' => h($productForForm['sku'] ?? ''),
    '<!-- RCS:PRODUCT_BARCODE -->' => h($productForForm['barcode'] ?? ''),
    '<!-- RCS:PRODUCT_NAME -->' => h($productForForm['name'] ?? ''),
    '<!-- RCS:PRODUCT_DESCRIPTION -->' => h($productForForm['description'] ?? ''),
    '<!-- RCS:PRODUCT_IMAGE_PREVIEW -->' => $productImagePreview,
    '<!-- RCS:PRODUCT_UNIT -->' => h($productForForm['unit'] ?? 'piece'),
    '<!-- RCS:PRODUCT_COST_PRICE -->' => h($productForForm['cost_price'] ?? '0.00'),
    '<!-- RCS:PRODUCT_SELLING_PRICE -->' => h($productForForm['selling_price'] ?? ''),
    '<!-- RCS:PRODUCT_REORDER_LEVEL -->' => h($productForForm['reorder_level'] ?? '0'),
    '<!-- RCS:PRODUCT_CURRENT_STOCK -->' => $productForForm === null ? '0' : number_format((int) $productForForm['quantity']) . ' ' . h($productForForm['unit']),
    '<!-- RCS:PRODUCT_ARCHIVE_ACTION -->' => $archiveActions,
    '<!-- RCS:SELECTED_CURRENT_STOCK -->' => $productSelected === null ? '—' : number_format((int) $productSelected['quantity']) . ' ' . h($productSelected['unit']),
    '<!-- RCS:DASHBOARD_SALES_TOTAL -->' => portal_money((float) ($viewData['dashboard']['sales_total'] ?? 0)),
    '<!-- RCS:DASHBOARD_SALES_COUNT -->' => number_format((int) ($viewData['dashboard']['sales_count'] ?? 0)),
    '<!-- RCS:DASHBOARD_ORDER_COUNT -->' => number_format((int) ($viewData['dashboard']['orders_to_pack'] ?? 0)),
    '<!-- RCS:DASHBOARD_PICKUP_COUNT -->' => number_format((int) ($viewData['dashboard']['pickup_orders'] ?? 0)),
    '<!-- RCS:DASHBOARD_DELIVERY_COUNT -->' => number_format((int) ($viewData['dashboard']['delivery_orders'] ?? 0)),
    '<!-- RCS:DASHBOARD_LOW_STOCK_COUNT -->' => number_format((int) ($viewData['dashboard']['low_stock_count'] ?? 0)),
    '<!-- RCS:DASHBOARD_ACTIVE_DELIVERIES -->' => number_format((int) ($viewData['dashboard']['active_deliveries'] ?? 0)),
    '<!-- RCS:DASHBOARD_ORDER_ROWS -->' => $screen === 'owner_dashboard'
        ? render_dashboard_recent_orders($viewData['dashboard']['recent_orders'] ?? [])
        : '',
    '<!-- RCS:DASHBOARD_LOW_STOCK_ROWS -->' => $screen === 'owner_dashboard'
        ? render_dashboard_low_stock($viewData['dashboard']['low_stock_products'] ?? [])
        : '',
    '<!-- RCS:POS_SEARCH -->' => h($viewData['search'] ?? ''),
    '<!-- RCS:POS_CATEGORY_OPTIONS -->' => in_array($screen, ['assistant_pos_register', 'owner_pos_register'], true)
        ? '<option value="0">All Items</option>' . implode('', array_map(
        static fn(array $category): string => '<option value="' . (int) $category['id'] . '"' . ((int) ($viewData['category_id'] ?? 0) === (int) $category['id'] ? ' selected' : '') . '>' . h($category['name']) . '</option>',
        $viewData['categories'] ?? []
    ))
        : '',
    '<!-- RCS:POS_PRODUCT_TILES -->' => in_array($screen, ['assistant_pos_register', 'owner_pos_register'], true)
        ? sales_render_product_tiles($viewData['products'] ?? [])
        : '',
    '<!-- RCS:POS_ROUTE -->' => $screen === 'owner_pos_register' ? '/owner/pos' : '/staff/pos',
    '<!-- RCS:POS_CHECKOUT_ROUTE -->' => $screen === 'owner_pos_register' ? '/owner/checkout' : '/staff/checkout',
    '<!-- RCS:POS_SALES_ROUTE -->' => $screen === 'owner_pos_register' ? '/owner/sales' : '/staff/sales',
    '<!-- RCS:POS_ORDERS_ROUTE -->' => $screen === 'owner_pos_register' ? '/owner/orders' : '/staff/orders',
    '<!-- RCS:POS_CART -->' => sales_render_cart($viewData['cart'] ?? [], $viewData['cart_products'] ?? []),
    '<!-- RCS:POS_IDEMPOTENCY -->' => h($viewData['idempotency_key'] ?? ''),
    '<!-- RCS:POS_CASH -->' => h($_SESSION['pos_cash_received'] ?? ''),
    '<!-- RCS:NOTICE -->' => (static function () {
        $n = $_SESSION['_flash_notice'] ?? null;
        unset($_SESSION['_flash_notice']);
        if (!is_array($n) || empty($n['message'])) return '';
        $type = ($n['type'] ?? '') === 'success' ? 'success' : 'error';
        $cls = $type === 'success' ? 'bg-success-container text-on-success-container border-success' : 'bg-error-container text-on-error-container border-error';
        return '<div class="rcs-alert ' . $cls . ' border mb-4" role="status">' . h((string)$n['message']) . '</div>';
    })(),
    '<!-- RCS:ORDER_ROWS -->' => in_array($screen, ['assistant_online_orders', 'owner_orders'], true)
        ? orders_render_staff_rows($viewData['orders'] ?? [])
        : '',
    '<!-- RCS:SUPPLIER_ROWS -->' => in_array($screen, ['staff_suppliers', 'owner_suppliers'], true)
        ? suppliers_render_rows($viewData['suppliers'] ?? [])
        : '',
    '<!-- RCS:PO_ROWS -->' => $screen === 'staff_purchase_orders'
        ? po_render_rows($viewData['purchase_orders'] ?? [])
        : '',
    '<!-- RCS:SALES_ROWS -->' => sales_render_history_rows($viewData['sales']['rows'] ?? [], ($user['role'] ?? '') === 'owner'),
];
$pageMarkup = str_replace(array_keys($pageReplacements), array_values($pageReplacements), $pageMarkup);

$notice = $_SESSION['_flash_notice'] ?? null;
unset($_SESSION['_flash_notice']);
if (is_array($notice) && isset($notice['message'])) {
    $noticeType = ($notice['type'] ?? '') === 'error' ? 'error' : 'success';
    $role = $noticeType === 'error' ? 'alert' : 'status';
    $noticeMarkup = '<div class="backend-notice backend-notice--' . $noticeType . '" role="' . $role . '">' . h($notice['message']) . '</div>';
    $pageMarkup = preg_replace('~</header>~i', '</header>' . $noticeMarkup, $pageMarkup, 1) ?? $pageMarkup;
}

if ($screen === 'login_login') {
    $errorMessage = take_flash('login_error');
    $errorMarkup = $errorMessage === null ? '' : '<div class="auth-feedback auth-feedback--error" role="alert">' . h($errorMessage) . '</div>';
    $pageMarkup = str_replace('<!-- RCS:LOGIN_ERROR -->', $errorMarkup, $pageMarkup);
    $successMessage = take_flash('login_success');
    $successMarkup = $successMessage === null ? '' : '<div class="auth-feedback backend-notice--success" role="status">' . h($successMessage) . '</div>';
    $pageMarkup = str_replace('<!-- RCS:LOGIN_SUCCESS -->', $successMarkup, $pageMarkup);
    $csrfMarkup = '<input type="hidden" name="csrf_token" value="' . h(csrf_token()) . '">';
    $pageMarkup = str_replace('<!-- RCS:LOGIN_CSRF -->', $csrfMarkup, $pageMarkup);
} elseif ($screen === 'customer_signup') {
    $errorMessage = take_flash('signup_error');
    $errorMarkup = $errorMessage === null ? '' : '<div class="auth-feedback auth-feedback--error" role="alert">' . h($errorMessage) . '</div>';
    $pageMarkup = str_replace('<!-- RCS:SIGNUP_ERROR -->', $errorMarkup, $pageMarkup);
    $csrfMarkup = '<input type="hidden" name="csrf_token" value="' . h(csrf_token()) . '">';
    $pageMarkup = str_replace('<!-- RCS:SIGNUP_CSRF -->', $csrfMarkup, $pageMarkup);
}

// Add CSRF fields to POST forms unless the page manages its own auth token.
$pageMarkup = preg_replace_callback(
    '~<form\b(?![^>]*\bdata-auth-form\b)([^>]*)>~i',
    static fn(array $matches): string => '<form' . $matches[1] . '><input type="hidden" name="csrf_token" value="' . h(csrf_token()) . '">',
    $pageMarkup
) ?? $pageMarkup;

if ($basePath !== '') {
    $pageMarkup = str_replace(
        ['href="/', 'src="/', 'action="/'],
        ['href="' . $basePath . '/', 'src="' . $basePath . '/', 'action="' . $basePath . '/'],
        $pageMarkup
    );
}

$backendScreens = [
    'homepage_homepage',
    'owner_dashboard', 'owner_orders', 'owner_suppliers', 'staff_suppliers', 'staff_purchase_orders',
    'owner_inventory_dashboard', 'owner_products', 'owner_stock_in', 'owner_stock_out', 'owner_adjust_stock',
    'owner_low_stock', 'owner_categories', 'owner_product_form', 'owner_stock_history',
    'owner_sales_history', 'owner_pos_register', 'assistant_pos_register', 'assistant_sales_history', 'assistant_sale_receipt',
    'staff_products', 'staff_product_form', 'shop_homepage_shop', 'product_catalog_shop_products',
    'product_details_shop_product', 'shopping_cart_shop_cart', 'checkout_shop_checkout',
    'order_tracking_shop_track', 'order_history_shop_orders',
];
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#1D5BB8">
  <title><?= h($pageTitle) ?></title>
  <link rel="stylesheet" href="<?= h($basePath) ?>/assets/css/app.css">
  <link rel="stylesheet" href="<?= h($basePath) ?>/assets/css/utilities.css">
  <link rel="stylesheet" href="<?= h($basePath) ?>/assets/css/components.css">
  <?php if (in_array($screen, ['homepage_homepage', 'shop_homepage_shop', 'product_catalog_shop_products', 'product_details_shop_product', 'shopping_cart_shop_cart', 'checkout_shop_checkout', 'order_tracking_shop_track', 'order_history_shop_orders'], true)): ?>
  <link rel="stylesheet" href="<?= h($basePath) ?>/assets/css/homepage.css">
  <link rel="stylesheet" href="<?= h($basePath) ?>/assets/css/customer.css">
  <?php endif; ?>
</head>
<body class="<?= h($bodyClass) ?>">
<?= $pageMarkup ?>
<?php if (!in_array($screen, ['login_login', 'customer_signup', 'forgot_password_forgot_password', 'reset_password_reset_password', ...$backendScreens], true)): ?>
<div class="preview-data-flag" role="note">Sample data · UI preview</div>
<?php endif; ?>
<script src="<?= h($basePath) ?>/assets/js/app.js" defer></script>
<?php if ($screen === 'homepage_homepage'): ?>
<script src="<?= h($basePath) ?>/assets/js/homepage.js" defer></script>
<?php endif; ?>
</body>
</html>
