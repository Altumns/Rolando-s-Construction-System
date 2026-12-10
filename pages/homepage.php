<?php
$pageTitle = 'Rolando Construction Supply — Building Materials, Tools & Hardware';
$bodyClass = 'public-homepage-page min-h-screen flex flex-col';
$featuredProducts = $viewData['featured_products'] ?? [];
$featuredDefaults = [
    1 => ['category' => 'Flooring', 'name' => 'Floor Tiles', 'description' => 'Finishing tiles for floors and interior spaces.'],
    2 => ['category' => 'Lumber', 'name' => 'Dimension Lumber', 'description' => 'Cut lumber boards for framing and general construction.'],
    3 => ['category' => 'Lumber', 'name' => 'Structural Timber', 'description' => 'Timber boards for building and repair projects.'],
    4 => ['category' => 'Steel', 'name' => 'Square Steel Tubes', 'description' => 'Hollow steel sections for fabrication and structural work.'],
    5 => ['category' => 'Lumber', 'name' => 'Natural Timber Logs', 'description' => 'Rough timber logs for milling and woodworking projects.'],
    6 => ['category' => 'Plywood', 'name' => 'Plywood Panels', 'description' => 'Layered plywood sheets for interior, furniture, and construction use.'],
];
$featuredKeywords = [
    1 => ['floor tile', 'ceramic tile', 'flooring tile'],
    2 => ['dimension lumber', 'lumber board', 'wood board', 'lumber'],
    3 => ['structural timber', 'timber board', 'timber beam'],
    4 => ['steel tube', 'square tube', 'steel', 'metal tube'],
    5 => ['timber log', 'wood log', 'logs', 'log'],
    6 => ['plywood'],
];
$featuredCategoryKeywords = [
    1 => ['flooring', 'tile'],
    2 => ['lumber', 'timber', 'wood'],
    3 => ['lumber', 'timber', 'wood'],
    4 => ['steel', 'metal'],
    5 => ['lumber', 'timber', 'wood'],
    6 => ['plywood', 'panel'],
];
$featuredByPhoto = [];
foreach ($featuredProducts as $product) {
    $productSearchText = mb_strtolower(implode(' ', [
        (string) ($product['name'] ?? ''),
        (string) ($product['category_name'] ?? ''),
        (string) ($product['description'] ?? ''),
    ]));
    $categorySearchText = mb_strtolower((string) ($product['category_name'] ?? ''));
    foreach ($featuredKeywords as $slot => $keywords) {
        if (isset($featuredByPhoto[$slot])) {
            continue;
        }
        $categoryMatchesPhoto = false;
        foreach ($featuredCategoryKeywords[$slot] as $categoryKeyword) {
            if (str_contains($categorySearchText, $categoryKeyword)) {
                $categoryMatchesPhoto = true;
                break;
            }
        }
        if (!$categoryMatchesPhoto) {
            continue;
        }
        foreach ($keywords as $keyword) {
            if (str_contains($productSearchText, $keyword)) {
                $featuredByPhoto[$slot] = $product;
                break;
            }
        }
    }
}
$storeSettings = $viewData['store_settings'] ?? [];
$storeName = trim((string) ($storeSettings['store_name'] ?? '')) ?: 'Rolando Construction Supply';
$storePhone = trim((string) ($storeSettings['store_phone'] ?? '')) ?: '(02) 8452-9100';
$storePhoneHref = preg_replace('/[^0-9+]/', '', $storePhone) ?: '0284529100';
$storeAddress = trim((string) ($storeSettings['store_address'] ?? '')) ?: '418 National Highway';
$user = current_user();
?>
<?php if (($user['role'] ?? '') === 'customer'): ?>
<!-- RCS:SHOP_HEADER -->
<?php else: ?>
<header class="public-home-header">
  <nav class="public-home-nav" aria-label="Main navigation">
    <a class="public-home-brand" href="/" aria-label="<?= h($storeName) ?> home">
      <img src="/assets/images/rcs-logo.jpg" alt="<?= h($storeName) ?>" width="44" height="44">
      <span><?= h($storeName) ?></span>
    </a>
    <button class="public-home-menu-toggle" type="button" aria-expanded="false" aria-controls="public-home-links" data-home-menu-toggle>
      <span class="public-home-menu-icon" aria-hidden="true"></span>
      <span data-home-menu-label>Menu</span>
    </button>
    <div class="public-home-links" id="public-home-links">
      <a href="#items" data-home-section="items">Featured items</a>
      <a href="#about" data-home-section="about">About</a>
      <a href="#product-info" data-home-section="product-info">Product information</a>
      <a class="public-home-button public-home-button--primary public-home-contact-link" href="#contact">Contact us</a>
      <?php if (($user['role'] ?? '') === 'customer'): ?>
        <a href="/shop/orders">My orders</a>
        <form action="/logout" method="post" class="public-home-logout" data-backend-form>
          <button type="submit" class="public-home-nav-link">Sign out</button>
        </form>
      <?php else: ?>
        <a href="/login">Sign in</a>
        <a href="/signup">Create account</a>
      <?php endif; ?>
    </div>
  </nav>
</header>
<?php endif; ?>

<main id="top">
  <section class="public-home-hero" aria-labelledby="public-home-title" data-home-fade>
    <div class="public-home-container public-home-hero-content">
      <p class="public-home-eyebrow">Building Materials, Tools &amp; Hardware</p>
      <h1 id="public-home-title">Dependable Construction Supplies for Every Build</h1>
      <p class="public-home-intro">Explore featured building materials, tools, and hardware, then browse the catalog for current prices and stock.</p>
      <div class="public-home-actions">
        <a class="public-home-button public-home-button--primary" href="/shop/products">Browse supplies</a>
        <a class="public-home-button public-home-button--outline" href="/shop/track">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">local_shipping</span>
          <span>Track Order</span>
        </a>
      </div>
    </div>
  </section>

  <section class="public-home-items" id="items" aria-labelledby="public-items-title" data-home-fade>
    <div class="public-home-container">
      <div class="public-home-section-heading">
        <div>
          <p class="public-home-eyebrow">Rolando Construction Supply</p>
          <h2 id="public-items-title">Featured items</h2>
        </div>
        <a class="public-home-text-link" href="/shop/products">View all products <span aria-hidden="true">→</span></a>
      </div>
      <div class="public-home-item-grid">
        <?php for ($slot = 1; $slot <= 6; $slot++):
            $product = $featuredByPhoto[$slot] ?? null;
            $fallback = $featuredDefaults[$slot];
            $productUrl = $product !== null ? '/shop/product?id=' . (int) $product['id'] : '/shop/products';
            $productImagePath = $product !== null ? catalog_product_image_url($product['image_path'] ?? null) : null;
            $featuredImagePath = $productImagePath ?? '/images/items/item-' . $slot . '.jpg';
        ?>
          <article class="public-home-item-card">
            <a class="public-home-item-image public-home-item-image--<?= $slot ?>" href="<?= h($productUrl) ?>" aria-label="<?= $product !== null ? 'View ' . h($product['name']) : 'Browse products like ' . h($fallback['name']) ?>">
              <img src="<?= h($featuredImagePath) ?>" alt="<?= $product !== null ? h($product['name']) : h($fallback['name']) ?>" width="640" height="420" loading="lazy" data-home-fallback>
            </a>
            <div class="public-home-item-copy">
            <p class="public-home-item-category"><?= $product !== null ? h($product['category_name']) : h($fallback['category']) ?></p>
              <h3>
              <a href="<?= h($productUrl) ?>"><?= $product !== null ? h($product['name']) : h($fallback['name']) ?></a>
              </h3>
            <p class="public-home-item-description"><?= $product !== null ? h($product['description'] ?: $product['sku']) : h($fallback['description']) ?></p>
              <div class="public-home-item-meta">
              <strong><?= $product !== null ? h(shop_format_money((int) round((float) $product['selling_price'] * 100))) : 'Contact for price' ?></strong>
                <?php if ($product !== null): ?>
                  <span><?= (int) $product['quantity'] > 0 ? number_format((int) $product['quantity']) . ' ' . h($product['unit']) . ' available' : 'Out of stock' ?></span>
                <?php else: ?>
                  <span>Ask about availability</span>
                <?php endif; ?>
              </div>
            </div>
          </article>
        <?php endfor; ?>
      </div>
    </div>
  </section>

  <section class="public-home-about" id="about" aria-labelledby="public-about-title" data-home-fade>
    <div class="public-home-container public-home-about-grid">
      <figure class="public-home-about-image">
        <img src="/images/items/about.jpg" alt="A selection of floor tiles available for construction and renovation projects" width="900" height="680" loading="lazy" data-home-fallback>
      </figure>
      <div class="public-home-about-copy">
        <p class="public-home-eyebrow">About the store</p>
        <h2 id="public-about-title">Supplies for every stage of your build</h2>
        <p>Rolando Construction Supply helps homeowners, builders, and tradespeople find the materials and tools they need for construction, renovation, and everyday repairs. Browse the catalog for current product details, or contact our counter team for help checking availability and choosing the right supplies.</p>
        <div class="public-home-stats">
          <div>
            <strong>Building</strong>
            <span>Materials, tools &amp; hardware</span>
          </div>
          <div>
            <strong>In person</strong>
            <span>Counter help when you need it</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="public-home-certs" id="product-info" aria-labelledby="public-certs-title" data-home-fade>
    <div class="public-home-container">
      <div class="public-home-section-heading public-home-section-heading--dark">
        <div>
          <p class="public-home-eyebrow">Product support</p>
          <h2 id="public-certs-title">Get the details you need</h2>
        </div>
        <p>Ask our counter team to confirm product measurements, current availability, pickup or delivery options, and any supplier documentation available for the items you need.</p>
      </div>
      <div class="public-home-cert-grid">
          <article class="public-home-cert-card">
            <div class="public-home-cert-badge">
              <span class="material-symbols-outlined" aria-hidden="true">straighten</span>
            </div>
            <h3>Product specifications</h3>
            <p>Ask about dimensions, material details, and product use.</p>
          </article>
          <article class="public-home-cert-card">
            <div class="public-home-cert-badge">
              <span class="material-symbols-outlined" aria-hidden="true">inventory_2</span>
            </div>
            <h3>Current availability</h3>
            <p>Contact the counter to confirm stock and quantity.</p>
          </article>
          <article class="public-home-cert-card">
            <div class="public-home-cert-badge">
              <span class="material-symbols-outlined" aria-hidden="true">local_shipping</span>
            </div>
            <h3>Pickup and delivery</h3>
            <p>Ask which fulfillment options are available for your order.</p>
          </article>
          <article class="public-home-cert-card">
            <div class="public-home-cert-badge">
              <span class="material-symbols-outlined" aria-hidden="true">description</span>
            </div>
            <h3>Supplier documents</h3>
            <p>Request product specifications or documentation when available.</p>
          </article>
      </div>
    </div>
  </section>

  <section class="public-home-cta" id="contact" aria-labelledby="public-cta-title" data-home-fade>
    <div class="public-home-container">
      <p class="public-home-eyebrow">Need help finding an item?</p>
      <h2 id="public-cta-title">Visit Our Counter or Browse Online</h2>
      <p>Call our counter at <a href="tel:<?= h($storePhoneHref) ?>"><?= h($storePhone) ?></a> or browse the current catalog below.</p>
      <a class="public-home-button public-home-button--primary" href="/shop/products">Browse All Products</a>
    </div>
  </section>
</main>

<?php if (($user['role'] ?? '') === 'customer'): ?>
<!-- RCS:SHOP_FOOTER -->
<?php else: ?>
<footer class="public-home-footer">
  <div class="public-home-container public-home-footer-inner">
    <a class="public-home-footer-brand" href="/">
      <img src="/assets/images/rcs-logo.jpg" alt="<?= h($storeName) ?> logo" width="40" height="40">
      <span><?= h($storeName) ?></span>
    </a>
    <div class="public-home-footer-details">
      <p><?= h($storeAddress) ?> · Open Mon–Sat, 7:00 AM–6:00 PM</p>
      <a href="tel:<?= h($storePhoneHref) ?>"><?= h($storePhone) ?></a>
    </div>
    <nav class="public-home-footer-links" aria-label="Footer navigation">
      <?php if (($user['role'] ?? '') === 'customer'): ?>
        <a href="/shop/orders">Order history</a>
      <?php endif; ?>
      <a href="/login">Staff portal</a>
    </nav>
    <p class="public-home-copyright">© <span data-home-year></span> <?= h($storeName) ?></p>
  </div>
</footer>
<?php endif; ?>
