<?php
declare(strict_types=1);

function shop_cart_state(): array
{
    $stored = $_SESSION['shop_cart'] ?? [];
    if (!is_array($stored)) {
        $_SESSION['shop_cart'] = [];
        return [];
    }

    $cart = [];
    foreach ($stored as $rawId => $rawQuantity) {
        $id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $quantity = filter_var($rawQuantity, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
        if ($id !== false && $quantity !== false) {
            $cart[(int) $id] = (int) $quantity;
        }
    }
    $_SESSION['shop_cart'] = $cart;
    return $cart;
}

function shop_cart_count(): int
{
    return array_sum(shop_cart_state());
}

function shop_cart_json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($payload, JSON_THROW_ON_ERROR);
    exit;
}

function shop_cart_return_path(mixed $rawReturnTo): string
{
    if (!is_string($rawReturnTo) || strlen($rawReturnTo) > 2048 || preg_match('/[\x00-\x20\x7f]/', $rawReturnTo)) {
        return '/shop/products';
    }

    $parts = parse_url($rawReturnTo);
    if (!is_array($parts)
        || isset($parts['scheme'])
        || isset($parts['host'])
        || isset($parts['user'])
        || isset($parts['pass'])
        || isset($parts['fragment'])
        || !in_array($parts['path'] ?? '', ['/shop/products', '/shop/product'], true)) {
        return '/shop/products';
    }

    return $parts['path'] . (isset($parts['query']) && $parts['query'] !== '' ? '?' . $parts['query'] : '');
}

function shop_cart_add(int $productId, mixed $rawQuantity): void
{
    $quantity = filter_var($rawQuantity, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
    if ($quantity === false) {
        throw new InvalidArgumentException('Enter a quantity of at least one.');
    }

    $product = catalog_shop_product($productId);
    if ($product === null) {
        throw new DomainException('This product is no longer available.');
    }
    $cart = shop_cart_state();
    if (!isset($cart[$productId]) && count($cart) >= 50) {
        throw new DomainException('Your cart has reached its 50-item limit. Remove an item before adding another.');
    }
    $newQuantity = ($cart[$productId] ?? 0) + (int) $quantity;
    if ($newQuantity > (int) $product['quantity']) {
        throw new DomainException('Only ' . number_format((int) $product['quantity']) . ' ' . $product['unit'] . ' currently available.');
    }
    $cart[$productId] = $newQuantity;
    $_SESSION['shop_cart'] = $cart;
}

function shop_cart_set_quantity(int $productId, mixed $rawQuantity): void
{
    $quantity = filter_var($rawQuantity, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
    if ($quantity === false) {
        throw new InvalidArgumentException('Enter a quantity of at least one.');
    }

    $cart = shop_cart_state();
    if (!isset($cart[$productId])) {
        throw new DomainException('That item is not in your cart.');
    }
    $product = catalog_shop_product($productId);
    if ($product === null) {
        throw new DomainException('This product is no longer available. Remove it from your cart.');
    }
    if ((int) $quantity > (int) $product['quantity']) {
        throw new DomainException('Only ' . number_format((int) $product['quantity']) . ' ' . $product['unit'] . ' currently available.');
    }
    $cart[$productId] = (int) $quantity;
    $_SESSION['shop_cart'] = $cart;
}

function shop_cart_remove(int $productId): void
{
    $cart = shop_cart_state();
    unset($cart[$productId]);
    $_SESSION['shop_cart'] = $cart;
}

function shop_cart_contents(): array
{
    $cart = shop_cart_state();
    if ($cart === []) {
        return ['items' => [], 'count' => 0, 'subtotal_cents' => 0];
    }

    $placeholders = [];
    $params = [];
    foreach (array_keys($cart) as $index => $productId) {
        $placeholder = ':product_' . $index;
        $placeholders[] = $placeholder;
        $params['product_' . $index] = $productId;
    }
    $statement = db()->prepare(
        'SELECT p.id, p.sku, p.name, p.description, p.image_path, p.unit, p.selling_price,
                c.name AS category_name, COALESCE(i.quantity, 0) AS quantity
         FROM products p
         INNER JOIN categories c ON c.id = p.category_id AND c.is_active = 1
         LEFT JOIN inventory i ON i.product_id = p.id
         WHERE p.is_archived = 0 AND p.id IN (' . implode(', ', $placeholders) . ')'
    );
    $statement->execute($params);
    $products = [];
    foreach ($statement->fetchAll() as $product) {
        $products[(int) $product['id']] = $product;
    }

    $items = [];
    $subtotalCents = 0;
    foreach ($cart as $productId => $quantity) {
        $product = $products[$productId] ?? null;
        $unitPriceCents = 0;
        if ($product !== null) {
            [$whole, $fraction] = array_pad(explode('.', (string) $product['selling_price'], 2), 2, '0');
            $unitPriceCents = ((int) $whole * 100) + (int) str_pad(substr($fraction, 0, 2), 2, '0');
        }
        $lineTotalCents = $unitPriceCents * $quantity;
        $subtotalCents += $lineTotalCents;
        $items[] = [
            'product' => $product,
            'product_id' => $productId,
            'quantity' => $quantity,
            'unit_price_cents' => $unitPriceCents,
            'line_total_cents' => $lineTotalCents,
            'available' => $product !== null && $quantity <= (int) $product['quantity'],
        ];
    }

    return ['items' => $items, 'count' => array_sum($cart), 'subtotal_cents' => $subtotalCents];
}

function shop_format_money(int $cents): string
{
    return '₱' . number_format($cents / 100, 2);
}
