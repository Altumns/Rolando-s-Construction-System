<div class="shop-info-strip">
  <div class="shop-info-inner">
    <span>Need help ordering? Call our counter: <a href="tel:+63284529100">(02) 8452-9100</a></span>
    <span>Open Mon–Sat, 7:00 AM – 6:00 PM</span>
  </div>
</div>

<header class="shop-header">
  <div class="shop-header-main">
    <a href="/shop" class="shop-brand" aria-label="Rolando Construction Supply home">
      <img src="/assets/images/rcs-logo-no-text.jpg" alt="Rolando Construction Supply logo" width="48" height="48">
      <span class="shop-brand-name">
        <strong>ROLANDO</strong>
        <span>CONSTRUCTION SUPPLY</span>
      </span>
    </a>

    <button class="shop-header-menu-toggle" type="button" aria-label="Open shop navigation"
      aria-expanded="false" aria-controls="shop-tab-navigation" data-shop-menu-toggle>
      <span class="material-symbols-outlined" aria-hidden="true">menu</span>
    </button>

    <nav id="shop-tab-navigation" aria-label="Customer Shop Navigation" class="shop-tab-navigation">
      <div class="shop-tab-list">
        <a href="/shop" class="rcs-shop-nav-link" <?= $currentPath === '/shop' ? 'aria-current="page"' : '' ?>>Home</a>
        <a href="/shop/products" class="rcs-shop-nav-link" <?= $currentPath === '/shop/products' ? 'aria-current="page"' : '' ?>>Products</a>
        <a href="/shop/track" class="rcs-shop-nav-link" <?= $currentPath === '/shop/track' ? 'aria-current="page"' : '' ?>>Track Order</a>
        <a href="/shop/orders" class="rcs-shop-nav-link" <?= $currentPath === '/shop/orders' ? 'aria-current="page"' : '' ?>>Order History</a>
      </div>
    </nav>

    <button class="shop-header-search-toggle" type="button" aria-label="Open product search"
      aria-expanded="false" aria-controls="shop-header-search" data-shop-search-toggle>
      <span class="material-symbols-outlined" aria-hidden="true">search</span>
    </button>

    <form id="shop-header-search" action="/shop/products" method="get" class="shop-header-search" data-filter-form role="search">
      <label for="shop-search" class="sr-only">Search products</label>
      <span class="material-symbols-outlined" aria-hidden="true">search</span>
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

    <div class="shop-header-actions">
      <details class="shop-account-menu">
        <summary>
          <span>Hi, <?= h($user['username'] ?? $user['full_name'] ?? 'Customer') ?></span>
          <span class="material-symbols-outlined" aria-hidden="true">expand_more</span>
        </summary>
        <div class="shop-account-dropdown">
          <?php if (($user['role'] ?? '') === 'customer'): ?>
            <form action="/logout" method="post" data-backend-form>
              <button type="submit">Sign out</button>
            </form>
          <?php else: ?>
            <a href="/login">Sign in</a>
            <a href="/signup">Create account</a>
          <?php endif; ?>
        </div>
      </details>

      <a href="/shop/cart" class="shop-cart-link">
        <span class="material-symbols-outlined" aria-hidden="true">shopping_cart</span>
        <span>Cart (<?= number_format($shopCartCount) ?>)</span>
      </a>
    </div>
  </div>
</header>
