<header class="public-home-header">
  <nav class="public-home-nav" aria-label="Shop navigation">
    <a class="public-home-brand" href="/shop" aria-label="Rolando Construction Supply home">
      <img src="/assets/images/rcs-logo-no-text.jpg" alt="Rolando Construction Supply" width="44" height="44">
      <span>Rolando Construction Supply</span>
    </a>

    <button class="public-home-menu-toggle" type="button" aria-expanded="false" aria-controls="shop-tab-navigation" data-shop-menu-toggle>
      <span class="public-home-menu-icon" aria-hidden="true"></span>
      <span data-home-menu-label>Menu</span>
    </button>

    <div class="public-home-links" id="shop-tab-navigation">
      <a href="/shop" class="<?= $currentPath === '/shop' ? 'is-active' : '' ?>" <?= $currentPath === '/shop' ? 'aria-current="page"' : '' ?>>Home</a>
      <a href="/shop/products" class="<?= $currentPath === '/shop/products' ? 'is-active' : '' ?>" <?= $currentPath === '/shop/products' ? 'aria-current="page"' : '' ?>>Products</a>
      <?php if ($user !== null): ?>
        <a href="/shop/track" class="<?= $currentPath === '/shop/track' ? 'is-active' : '' ?>" <?= $currentPath === '/shop/track' ? 'aria-current="page"' : '' ?>>Track Order</a>
        <a href="/shop/orders" class="<?= $currentPath === '/shop/orders' ? 'is-active' : '' ?>" <?= $currentPath === '/shop/orders' ? 'aria-current="page"' : '' ?>>Order History</a>
      <?php endif; ?>

      <button class="public-home-button public-home-button--outline shop-header-search-toggle" type="button" aria-label="Open product search" aria-expanded="false" aria-controls="shop-header-search" data-shop-search-toggle>
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">search</span>
        <span>Search</span>
      </button>

      <form id="shop-header-search" action="/shop/products" method="get" class="shop-header-search" data-filter-form role="search" hidden>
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

      <div class="shop-header-actions" style="display:flex;align-items:center;gap:12px;margin-left:auto;">
        <details class="shop-account-menu">
          <summary style="display:flex;align-items:center;gap:8px;padding:8px 12px;background:var(--rcs-surface-subtle);border:1px solid var(--rcs-border);border-radius:var(--rcs-radius-md);font:600 13px/1.35 var(--font-body);color:var(--rcs-text);cursor:pointer;">
            <?php if ($user !== null): ?>
              <span>Hi, <?= h($user['username'] ?? $user['full_name'] ?? 'Customer') ?></span>
            <?php else: ?>
              <span>Account</span>
            <?php endif; ?>
            <span class="material-symbols-outlined" aria-hidden="true">expand_more</span>
          </summary>
          <div class="shop-account-dropdown" style="position:absolute;top:100%;right:0;min-width:180px;background:var(--rcs-surface);border:1px solid var(--rcs-border);border-radius:var(--rcs-radius-md);box-shadow:0 8px 28px rgb(0 0 0 / 0.22);padding:8px;display:flex;flex-direction:column;gap:4px;z-index:50;">
            <?php if ($user !== null && ($user['role'] ?? '') === 'customer'): ?>
              <form action="/logout" method="post" data-backend-form style="margin:0;">
                <button type="submit" style="width:100%;text-align:left;padding:10px 12px;background:none;border:none;font:inherit;color:var(--rcs-text);cursor:pointer;border-radius:var(--rcs-radius-sm);">Sign out</button>
              </form>
            <?php else: ?>
              <a href="/login" style="padding:10px 12px;color:var(--rcs-text);text-decoration:none;border-radius:var(--rcs-radius-sm);">Sign in</a>
              <a href="/signup" style="padding:10px 12px;color:var(--rcs-text);text-decoration:none;border-radius:var(--rcs-radius-sm);">Create account</a>
            <?php endif; ?>
          </div>
        </details>

        <a href="/shop/cart" class="public-home-button public-home-button--primary shop-cart-link" style="min-width:auto;padding:11px 18px;display:inline-flex;align-items:center;gap:8px;">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">shopping_cart</span>
          <span>Cart (<?= number_format($shopCartCount) ?>)</span>
        </a>
      </div>
    </div>
  </nav>
</header>

<script>
(function() {
  const toggle = document.querySelector('[data-shop-search-toggle]');
  const form = document.getElementById('shop-header-search');
  if (!toggle || !form) return;
  toggle.addEventListener('click', () => {
    const expanded = toggle.getAttribute('aria-expanded') === 'true';
    toggle.setAttribute('aria-expanded', String(!expanded));
    form.hidden = expanded;
    if (!expanded) {
      const input = form.querySelector('input[type="search"]');
      if (input) input.focus();
    }
  });
  document.addEventListener('click', (e) => {
    if (!toggle.contains(e.target) && !form.contains(e.target)) {
      toggle.setAttribute('aria-expanded', 'false');
      form.hidden = true;
    }
  });
})();
</script>

<style>
.shop-header-search {
  position: absolute;
  top: calc(100% + 8px);
  right: 0;
  left: 0;
  max-width: 480px;
  margin-left: auto;
  padding: 12px;
  background: var(--rcs-surface);
  border: 1px solid var(--rcs-border);
  border-radius: var(--rcs-radius-lg);
  box-shadow: 0 8px 28px rgb(0 0 0 / 0.22);
  display: flex;
  gap: 8px;
  align-items: center;
}
.shop-header-search input {
  flex: 1;
  min-height: 44px;
  padding: 0 12px;
  background: var(--rcs-background);
  border: 1px solid var(--rcs-border-strong);
  border-radius: var(--rcs-radius-md);
  font: inherit;
  color: var(--rcs-text);
}
.shop-header-search button {
  min-height: 44px;
  padding: 0 16px;
  background: var(--rcs-primary);
  color: var(--rcs-on-primary);
  border: none;
  border-radius: var(--rcs-radius-md);
  font: 700 14px/1 var(--font-body);
  cursor: pointer;
}
.shop-header-actions details {
  position: relative;
}
.shop-header-actions summary:hover {
  background: var(--rcs-primary-tint) !important;
  border-color: var(--rcs-border-strong) !important;
}
.shop-account-dropdown a:hover {
  background: var(--rcs-primary-tint);
}
@media (max-width: 1000px) {
  .public-home-links > a:not(.public-home-button),
  .public-home-nav-link {
    padding: 10px 8px;
    font-size: 14px;
    text-align: left;
  }
  .shop-header-search {
    position: static;
    max-width: none;
    margin: 8px 0 0;
  }
  .shop-header-actions {
    width: 100%;
    justify-content: space-between;
  }
}
</style>