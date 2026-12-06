<?php
$pageTitle = 'Rolando Construction Supply — Building Materials, Tools & Hardware';
$bodyClass = 'bg-background text-on-surface font-body min-h-screen flex flex-col';
?>
<!-- RCS:SHOP_HEADER -->

<main class="shop-homepage flex-1">
  <!-- Hero Section -->
  <section class="shop-homepage-hero-section">
    <div class="shop-homepage-hero-grid">
      <!-- Primary Brand Banner -->
      <div class="shop-homepage-banner bg-primary text-on-primary rounded-lg p-8 sm:p-10 flex flex-col gap-6 shadow-card">
        <div class="flex flex-col gap-4">
          <div class="inline-flex items-center gap-2 self-start px-3 py-1 rounded-full bg-accent-container text-on-accent-container font-label text-label-sm">
            <span class="material-symbols-outlined text-base" aria-hidden="true">verified</span>
            <span>Live Product Catalog &amp; Customer Cart</span>
          </div>
          <h1 class="shop-homepage-title">
            Dependable Construction Supplies for Every Build
          </h1>
          <p class="shop-homepage-description">
            Browse current prices and stock for cement, hollow blocks, steel, tools, and hardware. Online checkout is not available yet.
          </p>
        </div>
        <div class="shop-homepage-actions flex flex-wrap items-center gap-3">
          <a href="/shop/products" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center justify-center gap-2 min-h-[48px] px-6 py-3 bg-surface hover:bg-primary-tint text-primary font-label text-label-lg rounded-md transition-colors">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">storefront</span>
            <span>Browse All Supplies</span>
          </a>
          <a href="/shop/track" class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-3 bg-primary-hover/60 hover:bg-primary-hover text-on-primary border border-on-primary/25 font-label text-label-lg rounded-md transition-colors">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">local_shipping</span>
            <span>Order Tracking</span>
          </a>
        </div>
      </div>

      <!-- Quick Department Panel -->
      <div class="shop-homepage-departments bg-surface border border-border rounded-lg p-6 sm:p-7 flex flex-col gap-5 shadow-card">
        <div>
          <span class="font-label text-label-sm text-primary uppercase tracking-wider">Quick Departments</span>
          <h2 class="font-headline text-headline-md text-on-surface mt-1">Start by Category</h2>
        </div>

        <div class="shop-homepage-category-grid grid grid-cols-1 sm:grid-cols-2 gap-3.5">
          <a href="/shop/products?category=masonry-blocks" data-component-type="card" class="shop-homepage-category p-4 rounded-md border border-border bg-background hover:bg-primary-tint/40 flex flex-col gap-2 transition-colors">
            <span class="shop-homepage-category-icon inline-flex items-center justify-center w-10 h-10 rounded-md bg-primary-container text-on-primary-container">
              <span class="material-symbols-outlined" aria-hidden="true">foundation</span>
            </span>
            <span class="shop-homepage-category-title">Masonry &amp; Blocks</span>
            <span class="shop-homepage-category-description">Hollow blocks and masonry materials</span>
          </a>

          <a href="/shop/products?category=steel-rebar" data-component-type="card" class="shop-homepage-category p-4 rounded-md border border-border bg-background hover:bg-primary-tint/40 flex flex-col gap-2 transition-colors">
            <span class="shop-homepage-category-icon inline-flex items-center justify-center w-10 h-10 rounded-md bg-primary-container text-on-primary-container">
              <span class="material-symbols-outlined" aria-hidden="true">construction</span>
            </span>
            <span class="shop-homepage-category-title">Steel &amp; Tie Wire</span>
            <span class="shop-homepage-category-description">Deformed bars, GI wire, nails</span>
          </a>

          <a href="/shop/products?category=power-hand-tools" data-component-type="card" class="shop-homepage-category p-4 rounded-md border border-border bg-background hover:bg-primary-tint/40 flex flex-col gap-2 transition-colors">
            <span class="shop-homepage-category-icon inline-flex items-center justify-center w-10 h-10 rounded-md bg-primary-container text-on-primary-container">
              <span class="material-symbols-outlined" aria-hidden="true">hardware</span>
            </span>
            <span class="shop-homepage-category-title">Tools &amp; Hardware</span>
            <span class="shop-homepage-category-description">Drills, hammers, fasteners</span>
          </a>

          <a href="/shop/products?category=plumbing-pvc" data-component-type="card" class="shop-homepage-category p-4 rounded-md border border-border bg-background hover:bg-primary-tint/40 flex flex-col gap-2 transition-colors">
            <span class="shop-homepage-category-icon shop-homepage-category-icon--accent inline-flex items-center justify-center w-10 h-10 rounded-md bg-accent-container text-on-accent-container">
              <span class="material-symbols-outlined" aria-hidden="true">plumbing</span>
            </span>
            <span class="shop-homepage-category-title">Pipes &amp; Fittings</span>
            <span class="shop-homepage-category-description">PVC pipes, fittings, and valves</span>
          </a>
        </div>

        <div class="shop-homepage-catalog-link pt-3 border-t border-border flex items-center justify-between text-sm">
          <span class="text-on-surface-muted font-body">Need help finding an item?</span>
          <a href="/shop/products" class="font-label text-label-md text-primary hover:underline">View full catalog →</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Service Highlights Strip -->
  <section aria-label="Store Advantages" class="shop-homepage-features">
    <div class="shop-homepage-feature-grid bg-surface border border-border rounded-lg grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-border shadow-card">
      <div class="shop-homepage-feature p-6 flex items-start gap-4">
        <span class="inline-flex items-center justify-center w-11 h-11 rounded-md bg-primary-tint text-primary shrink-0">
          <span class="material-symbols-outlined" aria-hidden="true">inventory</span>
        </span>
        <div>
          <h3 class="font-title text-title-md text-on-surface">Real-Time Stock Clarity</h3>
          <p class="font-body text-body-md text-on-surface-muted mt-0.5">See exact unit counts and availability before you order or visit.</p>
        </div>
      </div>

      <div class="shop-homepage-feature p-6 flex items-start gap-4">
        <span class="inline-flex items-center justify-center w-11 h-11 rounded-md bg-primary-tint text-primary shrink-0">
          <span class="material-symbols-outlined" aria-hidden="true">local_shipping</span>
        </span>
        <div>
          <h3 class="font-title text-title-md text-on-surface">Scheduled Local Delivery</h3>
          <p class="font-body text-body-md text-on-surface-muted mt-0.5">Direct drop-off to your job site or quick counter pickup.</p>
        </div>
      </div>

      <div class="shop-homepage-feature p-6 flex items-start gap-4">
        <span class="inline-flex items-center justify-center w-11 h-11 rounded-md bg-accent-container text-on-accent-container shrink-0">
          <span class="material-symbols-outlined" aria-hidden="true">support_agent</span>
        </span>
        <div>
          <h3 class="font-title text-title-md text-on-surface">Straightforward Ordering</h3>
          <p class="font-body text-body-md text-on-surface-muted mt-0.5">Browse live listings and build a cart. Online checkout is coming soon.</p>
        </div>
      </div>
    </div>
  </section>
</main>

<footer class="shop-homepage-footer">
  <div class="shop-homepage-footer-inner">
    <div class="shop-homepage-footer-brand">
      <img src="/assets/images/rcs-logo.jpg" alt="" width="40" height="40">
      <div>
        <strong>Rolando Construction Supply</strong>
        <span>418 National Highway · Open Mon–Sat, 7:00 AM–6:00 PM</span>
      </div>
    </div>
    <nav aria-label="Footer navigation" class="shop-homepage-footer-links">
      <a href="/shop/products">All products</a>
      <a href="/shop/track">Track order</a>
      <a href="/shop/orders">Order history</a>
      <a href="/login">Staff portal</a>
    </nav>
  </div>
</footer>