<?php
$pageTitle = 'Rolando Construction Supply — Building Materials, Tools & Hardware';
$bodyClass = 'public-homepage-page min-h-screen flex flex-col';
$featuredProducts = $viewData['featured_products'] ?? [];
$storeSettings = $viewData['store_settings'] ?? [];
$storeName = trim((string) ($storeSettings['store_name'] ?? '')) ?: 'Rolando Construction Supply';
$storePhone = trim((string) ($storeSettings['store_phone'] ?? '')) ?: '(02) 8452-9100';
$storePhoneHref = preg_replace('/[^0-9+]/', '', $storePhone) ?: '0284529100';
$storeAddress = trim((string) ($storeSettings['store_address'] ?? '')) ?: '418 National Highway';
$user = current_user();
?>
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
      <a href="#certs" data-home-section="certs">Certifications</a>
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

<main id="top">
  <section class="public-home-hero" aria-labelledby="public-home-title" data-home-fade>
    <div class="public-home-container public-home-hero-content">
      <p class="public-home-eyebrow">Building Materials, Tools &amp; Hardware</p>
      <h1 id="public-home-title">Dependable Construction Supplies for Every Build</h1>
      <p class="public-home-intro">Browse current prices and stock for cement, hollow blocks, steel, tools, and hardware. Online checkout is not available yet.</p>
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
            $product = $featuredProducts[$slot - 1] ?? null;
            $productUrl = $product !== null ? '/shop/product?id=' . (int) $product['id'] : '/shop/products';
        ?>
          <article class="public-home-item-card">
            <a class="public-home-item-image public-home-item-image--<?= $slot ?>" href="<?= h($productUrl) ?>" <?= $product === null ? 'aria-label="Browse all products"' : 'aria-label="View ' . h($product['name']) . '"' ?>>
              <!-- Add images/items/item-<?= $slot ?>.jpg for this catalog item. -->
              <img src="/images/items/item-<?= $slot ?>.jpg" alt="<?= $product !== null ? h($product['name']) : '[ITEM IMAGE DESCRIPTION]' ?>" width="640" height="420" loading="lazy" data-home-fallback>
            </a>
            <div class="public-home-item-copy">
            <p class="public-home-item-category"><?= $product !== null ? h($product['category_name']) : '[CATEGORY ' . $slot . ']' ?></p>
              <h3>
              <a href="<?= h($productUrl) ?>"><?= $product !== null ? h($product['name']) : '[ITEM NAME ' . $slot . ']' ?></a>
              </h3>
            <p class="public-home-item-description"><?= $product !== null ? h($product['description'] ?: $product['sku']) : '[ITEM DESCRIPTION ' . $slot . ']' ?></p>
              <div class="public-home-item-meta">
              <strong><?= $product !== null ? h(shop_format_money((int) round((float) $product['selling_price'] * 100))) : '[PRICE ' . $slot . ']' ?></strong>
                <?php if ($product !== null): ?>
                  <span><?= (int) $product['quantity'] > 0 ? number_format((int) $product['quantity']) . ' ' . h($product['unit']) . ' available' : 'Out of stock' ?></span>
                <?php else: ?>
                  <span>[UNIT <?= $slot ?>]</span>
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
        <!-- Add images/items/about.jpg for a photo of your store, team, or supply process. -->
        <img src="/images/items/about.jpg" alt="[STORE, TEAM, OR SUPPLY PROCESS PHOTO]" width="900" height="680" loading="lazy" data-home-fallback>
      </figure>
      <div class="public-home-about-copy">
        <p class="public-home-eyebrow">About the store</p>
        <h2 id="public-about-title">[ABOUT SECTION HEADING]</h2>
        <p>[ADD YOUR STORY, WHAT YOU STOCK, AND HOW CUSTOMERS CAN GET HELP CHOOSING THE RIGHT MATERIALS.]</p>
        <div class="public-home-stats">
          <div>
            <strong>[YEARS]</strong>
            <span>[YEARS IN BUSINESS]</span>
          </div>
          <div>
            <strong><?= number_format(count($featuredProducts)) ?></strong>
            <span>Featured products</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="public-home-certs" id="certs" aria-labelledby="public-certs-title" data-home-fade>
    <div class="public-home-container">
      <div class="public-home-section-heading public-home-section-heading--dark">
        <div>
          <p class="public-home-eyebrow">[CERTIFICATIONS EYEBROW]</p>
          <h2 id="public-certs-title">Certifications</h2>
        </div>
        <p>[ADD A SHORT NOTE ABOUT THE STANDARDS OR CERTIFICATIONS THAT MATTER TO YOUR CUSTOMERS.]</p>
      </div>
      <div class="public-home-cert-grid">
        <?php for ($cert = 1; $cert <= 4; $cert++): ?>
          <article class="public-home-cert-card">
            <div class="public-home-cert-badge">
              <!-- Add images/certifications/cert-<?= $cert ?>.png for this certification badge. -->
              <img src="/images/certifications/cert-<?= $cert ?>.png" alt="[CERTIFICATION BADGE <?= $cert ?>]" width="120" height="120" loading="lazy" data-home-fallback>
            </div>
            <h3>[CERTIFICATION NAME <?= $cert ?>]</h3>
            <p>[ISSUER <?= $cert ?> AND VALIDITY DATE]</p>
          </article>
        <?php endfor; ?>
      </div>
    </div>
  </section>

  <section class="public-home-cta" aria-labelledby="public-cta-title" data-home-fade>
    <div class="public-home-container">
      <p class="public-home-eyebrow">Need help finding an item?</p>
      <h2 id="public-cta-title">Visit Our Counter or Browse Online</h2>
      <p>Call our counter at <a href="tel:<?= h($storePhoneHref) ?>"><?= h($storePhone) ?></a> or browse the current catalog below.</p>
      <a class="public-home-button public-home-button--primary" href="/shop/products">Browse All Products</a>
    </div>
  </section>
</main>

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
