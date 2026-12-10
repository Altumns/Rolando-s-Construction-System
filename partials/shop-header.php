<?php
$currentPath = isset($route) ? (string) $route : (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$customerHomeUrl = ($screen ?? '') === 'homepage_homepage' ? '/' : '/shop';
?>
<header class="shop-header" data-shop-menu-open="false" data-shop-search-open="false">
  <div class="shop-header-main">
    <a class="shop-brand" href="<?= h($customerHomeUrl) ?>" aria-label="Rolando Construction Supply home">
      <img src="/assets/images/rcs-logo-no-text.jpg" alt="Rolando Construction Supply" width="44" height="44">
      <span class="shop-brand-name">
        <strong>Rolando Construction Supply</strong>
      </span>
    </a>

    <nav class="shop-tab-navigation" id="shop-tab-navigation" aria-label="Shop navigation">
      <div class="shop-tab-list">
        <a class="rcs-shop-nav-link <?= $currentPath === $customerHomeUrl ? 'is-active' : '' ?>" href="<?= h($customerHomeUrl) ?>"<?= $currentPath === $customerHomeUrl ? ' aria-current="page"' : '' ?>>Home</a>
        <a class="rcs-shop-nav-link <?= $currentPath === '/shop/products' ? 'is-active' : '' ?>" href="/shop/products"<?= $currentPath === '/shop/products' ? ' aria-current="page"' : '' ?>>Products</a>
        <?php if ($user !== null): ?>
          <a class="rcs-shop-nav-link <?= $currentPath === '/shop/track' ? 'is-active' : '' ?>" href="/shop/track"<?= $currentPath === '/shop/track' ? ' aria-current="page"' : '' ?>>Track Order</a>
          <a class="rcs-shop-nav-link <?= $currentPath === '/shop/orders' ? 'is-active' : '' ?>" href="/shop/orders"<?= $currentPath === '/shop/orders' ? ' aria-current="page"' : '' ?>>Order History</a>
        <?php endif; ?>
      </div>
    </nav>

    <button class="shop-header-menu-toggle" type="button" aria-label="Open shop navigation" aria-expanded="false" aria-controls="shop-tab-navigation" data-shop-menu-toggle>
      <span class="material-symbols-outlined" aria-hidden="true">menu</span>
    </button>

    <form id="shop-header-search" action="/shop/products" method="get" class="shop-header-search" data-filter-form role="search">
      <span class="material-symbols-outlined" aria-hidden="true">search</span>
      <label for="shop-search" class="sr-only">Search products</label>
      <input id="shop-search" name="q" type="search" maxlength="120"
        value="<?= h($viewData['search'] ?? '') ?>"
        placeholder="Search hollow blocks, cement, hammer, pipes..."
        autocomplete="off">
      <?php if (($screen ?? '') === 'product_catalog_shop_products'): ?>
        <?php if (($viewData['category_slug'] ?? '') !== ''): ?>
          <input type="hidden" name="category" value="<?= h($viewData['category_slug']) ?>">
        <?php endif; ?>
        <?php if (!empty($viewData['in_stock'])): ?>
          <input type="hidden" name="in_stock" value="1">
        <?php endif; ?>
        <?php if (($viewData['sort'] ?? 'name') !== 'name'): ?>
          <input type="hidden" name="sort" value="<?= h($viewData['sort']) ?>">
        <?php endif; ?>
      <?php endif; ?>
      <button type="submit" aria-label="Search products">
        <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span>
      </button>
    </form>

    <button class="shop-header-search-toggle" type="button" aria-label="Open product search" aria-expanded="false" aria-controls="shop-header-search" data-shop-search-toggle>
      <span class="material-symbols-outlined" aria-hidden="true">search</span>
    </button>

    <div class="shop-header-actions">
      <details class="shop-account-menu">
        <summary>
          <?php if ($user !== null): ?>
            <span>Hi, <?= h($user['username'] ?? $user['full_name'] ?? 'Customer') ?></span>
          <?php else: ?>
            <span>Account</span>
          <?php endif; ?>
            <span class="material-symbols-outlined" aria-hidden="true">expand_more</span>
        </summary>
        <div class="shop-account-dropdown">
          <?php if ($user !== null && ($user['role'] ?? '') === 'customer'): ?>
            <form action="/logout" method="post" data-backend-form>
              <button type="submit">Sign out</button>
            </form>
          <?php else: ?>
            <a href="/login">Sign in</a>
            <a href="/signup">Create account</a>
          <?php endif; ?>
        </div>
      </details>
      <a href="/shop/cart" class="shop-cart-link" data-shop-cart-link aria-label="Cart (<?= number_format($shopCartCount) ?>)">
        <span class="material-symbols-outlined" aria-hidden="true">shopping_cart</span>
        <span class="shop-cart-label">Cart</span>
        <span class="shop-cart-count" data-shop-cart-count aria-live="polite" aria-atomic="true"><?= number_format($shopCartCount) ?></span>
      </a>
    </div>
  </div>
</header>
