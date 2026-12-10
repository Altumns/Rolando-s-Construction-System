<?php
$pageTitle = 'Track Order — Rolando Construction Supply';
$bodyClass = 'public-homepage-page min-h-screen flex flex-col';
$order = $viewData['tracked_order'] ?? null;
$code = $viewData['tracking_code'] ?? ($_GET['code'] ?? '');
?>
<!-- RCS:SHOP_HEADER -->

<main class="customer-page-container">
  <div class="customer-content-column">
    <header class="customer-page-heading">
      <p class="public-home-eyebrow">Order tracking</p>
      <h1>Track delivery / order</h1>
      <p>Enter your tracking code or order number.</p>
    </header>

    <!-- RCS:NOTICE -->
    <form method="get" action="/shop/track" class="customer-track-form">
      <label class="sr-only" for="tracking-code">Tracking code or order number</label>
      <input id="tracking-code" type="search" name="code" value="<?= h((string) $code) ?>" placeholder="e.g. TRK… or ORD-…">
      <button type="submit" class="public-home-button public-home-button--primary">
        <span class="material-symbols-outlined" aria-hidden="true">search</span>
        Track
      </button>
    </form>

    <?php if ($code !== '' && $order === null): ?>
      <section class="customer-panel customer-empty-state customer-not-found">
        <span class="material-symbols-outlined customer-empty-icon" aria-hidden="true">search_off</span>
        <h2 class="customer-empty-title">No order found for that code.</h2>
        <p class="customer-empty-copy">Please check your tracking code or order number and try again.</p>
      </section>
    <?php elseif ($order): ?>
      <section class="customer-panel customer-tracking-card">
        <div class="customer-tracking-summary">
          <div>
            <p class="customer-field-label">Order</p>
            <p class="customer-tracking-value customer-order-code"><?= h($order['order_number']) ?></p>
          </div>
          <div>
            <p class="customer-field-label">Status</p>
            <p class="customer-tracking-value"><?= h(orders_status_label((string) $order['status'])) ?></p>
          </div>
          <div>
            <p class="customer-field-label">Total</p>
            <p class="customer-tracking-value customer-order-total"><?= h(sales_format_money($order['total'])) ?></p>
          </div>
        </div>

        <div class="customer-tracking-details">
          <p>Customer: <?= h($order['customer_name']) ?> · <?= h(ucfirst((string) $order['fulfillment'])) ?></p>
          <?php if (!empty($order['delivery_address'])): ?>
            <p class="customer-text-muted">Address: <?= h($order['delivery_address']) ?></p>
          <?php endif; ?>
          <p class="customer-text-muted">Tracking: <?= h($order['tracking_code']) ?> · Placed <?= h(date('M j, Y g:ia', strtotime((string) $order['created_at']))) ?></p>
        </div>
      </section>
    <?php endif; ?>
  </div>
</main>

<!-- RCS:SHOP_FOOTER -->
