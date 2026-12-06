<?php
$pageTitle = 'Track Your Order — Rolando Construction Supply';
$bodyClass = 'bg-background text-on-surface font-body min-h-screen flex flex-col';
?>
<!-- RCS:SHOP_HEADER -->
<main class="order-tracking-page">
  <div class="tracking-shell">
    <header class="tracking-heading">
      <div>
        <span class="tracking-eyebrow">
          <span class="material-symbols-outlined" aria-hidden="true">local_shipping</span>
          Delivery tracking
        </span>
        <h1>Order tracking will appear here</h1>
        <p>Online checkout and order tracking are not enabled yet.</p>
      </div>
      <div class="tracking-heading-mark" aria-hidden="true">
        <span class="material-symbols-outlined">local_shipping</span>
      </div>
    </header>
    <section class="tracking-status-card tracking-glass" aria-label="Tracking availability">
      <h2>There are no online orders to track</h2>
      <p>Products added to your cart do not create an order or reserve inventory. When checkout is enabled, this page can display real delivery updates.</p>
      <a href="/shop/cart" class="tracking-submit">
        <span class="material-symbols-outlined" aria-hidden="true">shopping_cart</span>
        <span>View cart</span>
      </a>
    </section>
  </div>
</main>
<footer class="tracking-footer">
  <div class="tracking-footer-inner">
    <div class="tracking-footer-brand">
      <img src="/assets/images/rcs-logo.jpg" alt="" width="40" height="40">
      <div>
        <strong>Rolando Construction Supply</strong>
        <span>418 National Highway · Open Mon–Sat, 7:00 AM–6:00 PM</span>
      </div>
    </div>
    <nav aria-label="Footer navigation" class="tracking-footer-links">
      <a href="/shop/products">All products</a>
      <a href="/shop/track">Track order</a>
      <a href="/shop/orders">Order history</a>
      <a href="/login">Staff portal</a>
    </nav>
  </div>
</footer>
