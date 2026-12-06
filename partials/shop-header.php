<header class="bg-surface/95 backdrop-blur-md border-b border-border sticky top-0 z-30 shadow-xs">
  <!-- Top Utility Strip -->
  <div class="bg-on-primary-container text-on-primary text-xs">
    <div class="max-w-7xl mx-auto px-6 py-1.5 flex flex-wrap items-center justify-between gap-2">
      <span class="font-body text-on-primary/90">Rolando Construction Supply • Building Materials, Tools &amp; Hardware</span>
      <div class="flex items-center gap-4 font-label">
        <a href="/shop/track" class="hover:underline inline-flex items-center gap-1">
          <span class="material-symbols-outlined text-base" aria-hidden="true">local_shipping</span>
          <span>Track Delivery</span>
        </a>
        <a href="/shop/products" class="hover:underline">Browse Catalog</a>
      </div>
    </div>
  </div>

  <!-- Main Header Row -->
  <div class="max-w-7xl mx-auto px-6 py-3.5 flex flex-wrap items-center justify-between gap-4">
    <!-- Brand Logo -->
    <a href="/shop" class="flex items-center gap-3 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-md group">
      <img src="/assets/images/rcs-logo-no-text.jpg" alt="Rolando Construction Supply Logo" class="w-12 h-12 object-contain rounded-md border border-border bg-surface p-1 shadow-xs group-hover:border-primary transition-colors">
      <div class="flex flex-col">
        <span class="font-headline text-title-lg font-bold text-primary leading-tight tracking-tight" data-design-text-token="title-lg">ROLANDO</span>
        <span class="font-label text-label-sm text-on-surface-muted tracking-wider" data-design-text-token="label-sm">CONSTRUCTION SUPPLY</span>
      </div>
    </a>

    <!-- Search Bar -->
    <form action="/shop/products" method="get" class="flex-1 min-w-[240px] max-w-xl flex items-center gap-2">
      <label for="shop-search" class="sr-only">Search supplies</label>
      <div class="relative flex-1 flex items-center">
        <span class="material-symbols-outlined text-title-lg text-on-surface-muted left-3.5 pointer-events-none" aria-hidden="true">search</span>
        <input id="shop-search" name="q" type="search" value="<?= h($viewData['search'] ?? '') ?>" placeholder="Search hollow blocks, cement, hammer, pipes..." class="min-h-[44px] w-full pl-11 pr-4 py-2.5 bg-surface-subtle hover:bg-surface focus:bg-surface border border-border rounded-full text-body-md text-on-surface placeholder:text-on-surface-muted focus:border-primary focus-visible:ring-2 focus-visible:ring-primary focus:outline-none transition-colors">
      </div>
      <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit" class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2.5 bg-primary hover:bg-primary-hover text-on-primary font-label text-label-lg rounded-full shadow-xs transition-colors duration-state-change ease-state-change whitespace-nowrap">
        <span data-design-text-token="label-lg">Search</span>
      </button>
    </form>

    <!-- Account, Orders & Cart Actions -->
    <div class="flex flex-wrap items-center gap-2.5">
      <?php if (($user['role'] ?? '') === 'customer'): ?>
        <span class="hidden sm:inline-flex items-center px-3 py-1.5 rounded-full bg-surface-subtle text-on-surface font-label text-label-md">
          Hi, <?= h($user['full_name'] ?? 'Customer') ?>
        </span>
        <form action="/logout" method="post" class="inline">
          <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 text-on-surface-muted hover:text-on-surface hover:bg-surface-subtle border border-border rounded-full font-label text-label-md transition-colors">Sign Out</button>
        </form>
      <?php else: ?>
        <a href="/login" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 text-primary hover:bg-primary-tint border border-border-strong rounded-full font-label text-label-md transition-colors whitespace-nowrap">Sign In</a>
        <a href="/signup" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-primary-tint hover:bg-primary-container text-on-primary-container rounded-full font-label text-label-md transition-colors whitespace-nowrap">Sign Up</a>
      <?php endif; ?>

      <a href="/shop/orders" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 bg-surface hover:bg-primary-tint text-primary border border-primary/40 hover:border-primary font-label text-label-md rounded-full transition-colors duration-state-change ease-state-change whitespace-nowrap">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">receipt_long</span>
        <span data-design-text-token="label-md">My Orders</span>
      </a>

      <a href="/shop/cart" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 bg-primary hover:bg-primary-hover text-on-primary font-label text-label-lg rounded-full shadow-xs transition-colors duration-state-change ease-state-change whitespace-nowrap">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">shopping_cart</span>
        <span data-design-text-token="label-lg">Cart (<?= number_format($shopCartCount) ?>)</span>
      </a>
    </div>
  </div>

  <!-- Primary Navigation Bar -->
  <nav aria-label="Customer Shop Navigation" class="bg-surface-subtle/80 border-t border-border">
    <div class="max-w-7xl mx-auto px-6 flex flex-wrap items-center justify-center sm:justify-start gap-2 py-2">
      <a href="/shop" class="rcs-shop-nav-link inline-flex items-center gap-2 min-h-[40px] px-4 py-1.5 rounded-full font-label text-label-md whitespace-nowrap" <?= $currentPath === '/shop' ? 'aria-current="page"' : '' ?>>
        <span class="material-symbols-outlined text-xl" aria-hidden="true">home</span>
        <span data-design-text-token="label-lg">Home</span>
      </a>
      <a href="/shop/products" class="rcs-shop-nav-link inline-flex items-center gap-2 min-h-[40px] px-4 py-1.5 rounded-full text-on-surface hover:bg-surface hover:text-primary font-label text-label-md transition-colors duration-state-change whitespace-nowrap" <?= $currentPath === '/shop/products' ? 'aria-current="page"' : '' ?>>
        <span class="material-symbols-outlined text-xl" aria-hidden="true">inventory_2</span>
        <span data-design-text-token="label-lg">All Products</span>
      </a>
      <a href="/shop/track" class="rcs-shop-nav-link inline-flex items-center gap-2 min-h-[40px] px-4 py-1.5 rounded-full text-on-surface hover:bg-surface hover:text-primary font-label text-label-md transition-colors duration-state-change whitespace-nowrap" <?= $currentPath === '/shop/track' ? 'aria-current="page"' : '' ?>>
        <span class="material-symbols-outlined text-xl" aria-hidden="true">local_shipping</span>
        <span data-design-text-token="label-lg">Track Order</span>
      </a>
      <a href="/shop/orders" class="rcs-shop-nav-link inline-flex items-center gap-2 min-h-[40px] px-4 py-1.5 rounded-full text-on-surface hover:bg-surface hover:text-primary font-label text-label-md transition-colors duration-state-change whitespace-nowrap" <?= $currentPath === '/shop/orders' ? 'aria-current="page"' : '' ?>>
        <span class="material-symbols-outlined text-xl" aria-hidden="true">history</span>
        <span data-design-text-token="label-lg">Order History</span>
      </a>
    </div>
  </nav>
</header>