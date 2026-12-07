<?php
$pageTitle = 'Rolando Construction Supply — Building Materials, Tools & Hardware';
$bodyClass = 'public-homepage-page min-h-screen flex flex-col';
$storeSettings = portal_settings_get();
$storeName = trim((string) ($storeSettings['store_name'] ?? '')) ?: 'Rolando Construction Supply';
$storePhone = trim((string) ($storeSettings['store_phone'] ?? '')) ?: '(02) 8452-9100';
$storePhoneHref = preg_replace('/[^0-9+]/', '', $storePhone) ?: '0284529100';
$storeAddress = trim((string) ($storeSettings['store_address'] ?? '')) ?: '418 National Highway';
$user = current_user();
?>
<!-- RCS:SHOP_HEADER -->

<main id="top" class="flex-1">
  <!-- Hero Section -->
  <section class="public-home-hero" aria-labelledby="shop-home-title" data-home-fade>
    <div class="public-home-container public-home-hero-content">
      <p class="public-home-eyebrow">Building Materials, Tools &amp; Hardware</p>
      <h1 id="shop-home-title">Dependable Construction Supplies for Every Build</h1>
      <p class="public-home-intro">Browse current prices and stock for cement, hollow blocks, steel, tools, and hardware. Add to cart and checkout when ready.</p>
      <div class="public-home-actions">
        <a class="public-home-button public-home-button--primary" href="/shop/products">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">storefront</span>
          <span>Browse All Supplies</span>
        </a>
        <a class="public-home-button public-home-button--outline" href="/shop/track">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">local_shipping</span>
          <span>Track Order</span>
        </a>
      </div>
    </div>
  </section>

  <!-- Category Grid (Quick Departments) -->
  <section class="public-home-items" id="departments" aria-labelledby="departments-title" data-home-fade>
    <div class="public-home-container">
      <div class="public-home-section-heading">
        <div>
          <p class="public-home-eyebrow">Quick Departments</p>
          <h2 id="departments-title">Start by Category</h2>
        </div>
        <a class="public-home-text-link" href="/shop/products">View full catalog <span aria-hidden="true">→</span></a>
      </div>
      <div class="public-home-item-grid">
        <a href="/shop/products?category=masonry-blocks" class="public-home-item-card">
          <div class="public-home-item-image public-home-item-image--1" role="img" aria-label="Masonry & Blocks">
            <span class="material-symbols-outlined" aria-hidden="true">foundation</span>
          </div>
          <div class="public-home-item-copy">
            <p class="public-home-item-category">Masonry &amp; Blocks</p>
            <h3>Hollow blocks and masonry materials</h3>
            <p class="public-home-item-description">CHB, cement, sand, gravel</p>
            <div class="public-home-item-meta">
              <strong></strong>
              <span></span>
            </div>
          </div>
        </a>

        <a href="/shop/products?category=steel-rebar" class="public-home-item-card">
          <div class="public-home-item-image public-home-item-image--2" role="img" aria-label="Steel & Tie Wire">
            <span class="material-symbols-outlined" aria-hidden="true">construction</span>
          </div>
          <div class="public-home-item-copy">
            <p class="public-home-item-category">Steel &amp; Tie Wire</p>
            <h3>Deformed bars, GI wire, nails</h3>
            <p class="public-home-item-description">Rebar, tie wire, common nails</p>
            <div class="public-home-item-meta">
              <strong></strong>
              <span></span>
            </div>
          </div>
        </a>

        <a href="/shop/products?category=power-hand-tools" class="public-home-item-card">
          <div class="public-home-item-image public-home-item-image--3" role="img" aria-label="Tools & Hardware">
            <span class="material-symbols-outlined" aria-hidden="true">hardware</span>
          </div>
          <div class="public-home-item-copy">
            <p class="public-home-item-category">Tools &amp; Hardware</p>
            <h3>Drills, hammers, fasteners</h3>
            <p class="public-home-item-description">Power tools, hand tools, screws</p>
            <div class="public-home-item-meta">
              <strong></strong>
              <span></span>
            </div>
          </div>
        </a>

        <a href="/shop/products?category=plumbing-pvc" class="public-home-item-card">
          <div class="public-home-item-image public-home-item-image--4" role="img" aria-label="Pipes & Fittings">
            <span class="material-symbols-outlined" aria-hidden="true">plumbing</span>
          </div>
          <div class="public-home-item-copy">
            <p class="public-home-item-category">Pipes &amp; Fittings</p>
            <h3>PVC pipes, fittings, and valves</h3>
            <p class="public-home-item-description">PVC, elbows, couplings, valves</p>
            <div class="public-home-item-meta">
              <strong></strong>
              <span></span>
            </div>
          </div>
        </a>

        <a href="/shop/products?category=electrical" class="public-home-item-card">
          <div class="public-home-item-image public-home-item-image--5" role="img" aria-label="Electrical">
            <span class="material-symbols-outlined" aria-hidden="true">electrical_services</span>
          </div>
          <div class="public-home-item-copy">
            <p class="public-home-item-category">Electrical</p>
            <h3>Wires, switches, breakers</h3>
            <p class="public-home-item-description">THHN wire, outlets, panels</p>
            <div class="public-home-item-meta">
              <strong></strong>
              <span></span>
            </div>
          </div>
        </a>

        <a href="/shop/products?category=paints-sealants" class="public-home-item-card">
          <div class="public-home-item-image public-home-item-image--6" role="img" aria-label="Paints & Sealants">
            <span class="material-symbols-outlined" aria-hidden="true">format_paint</span>
          </div>
          <div class="public-home-item-copy">
            <p class="public-home-item-category">Paints &amp; Sealants</p>
            <h3>Paints, waterproofing, adhesives</h3>
            <p class="public-home-item-description">Enamel, epoxy, silicone sealant</p>
            <div class="public-home-item-meta">
              <strong></strong>
              <span></span>
            </div>
          </div>
        </a>
      </div>
    </div>
  </section>

  <!-- Service Highlights -->
  <section class="public-home-about" id="advantages" aria-labelledby="advantages-title" data-home-fade>
    <div class="public-home-container public-home-about-grid">
      <figure class="public-home-about-image" style="background: var(--rcs-primary-container);">
        <div style="display:flex;align-items:center;justify-content:center;height:100%;color:var(--rcs-on-primary-container);font-size:48px;">
          <span class="material-symbols-outlined" aria-hidden="true">verified</span>
        </div>
      </figure>
      <div class="public-home-about-copy">
        <p class="public-home-eyebrow">Why Choose RCS</p>
        <h2 id="advantages-title">Store Advantages</h2>
        <p>We make sourcing construction supplies straightforward — real stock visibility, flexible fulfillment, and counter support when you need it.</p>
        <div class="public-home-stats">
          <div>
            <strong>Real-Time</strong>
            <span>Stock Clarity</span>
          </div>
          <div>
            <strong>Local</strong>
            <span>Delivery &amp; Pickup</span>
          </div>
          <div>
            <strong>Straightforward</strong>
            <span>Ordering</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="public-home-cta" aria-labelledby="shop-cta-title" data-home-fade>
    <div class="public-home-container">
      <p class="public-home-eyebrow">Need help finding an item?</p>
      <h2 id="shop-cta-title">Visit Our Counter or Browse Online</h2>
      <p>Call our counter at <a href="tel:<?= h($storePhoneHref) ?>"><?= h($storePhone) ?></a> or browse the current catalog below.</p>
      <a class="public-home-button public-home-button--primary" href="/shop/products">Browse All Products</a>
    </div>
  </section>
</main>

<footer class="public-home-footer">
  <div class="public-home-container public-home-footer-inner">
    <a class="public-home-footer-brand" href="/shop">
      <img src="/assets/images/rcs-logo.jpg" alt="<?= h($storeName) ?> logo" width="40" height="40">
      <span><?= h($storeName) ?></span>
    </a>
    <div class="public-home-footer-details">
      <p><?= h($storeAddress) ?> · Open Mon–Sat, 7:00 AM–6:00 PM</p>
      <a href="tel:<?= h($storePhoneHref) ?>"><?= h($storePhone) ?></a>
    </div>
    <nav class="public-home-footer-links" aria-label="Footer navigation">
      <a href="/shop/products">All products</a>
      <a href="/shop/track">Track order</a>
      <?php if ($user !== null): ?>
        <a href="/shop/orders">Order history</a>
      <?php endif; ?>
      <a href="/login">Staff portal</a>
    </nav>
    <p class="public-home-copyright">© <span data-home-year></span> <?= h($storeName) ?></p>
  </div>
</footer>