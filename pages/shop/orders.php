<?php
$pageTitle = 'Order History — Rolando Construction Supply';
$bodyClass = 'public-homepage-page min-h-screen flex flex-col';
$orders = $viewData['orders'] ?? [];
?>
<!-- RCS:SHOP_HEADER -->

<main class="customer-page-container">
  <header class="customer-page-heading">
    <p class="public-home-eyebrow">My account</p>
    <h1>Your order history</h1>
    <p>Orders placed from this account or matching your email.</p>
  </header>

  <!-- RCS:NOTICE -->
  <?php if ($orders === []): ?>
    <section class="customer-panel customer-empty-state">
      <span class="material-symbols-outlined customer-empty-icon" aria-hidden="true">receipt_long</span>
      <h2 class="customer-empty-title">No online orders yet</h2>
      <a href="/shop/products" class="public-home-button public-home-button--primary">Browse products</a>
    </section>
  <?php else: ?>
    <section class="customer-panel" aria-label="Order history">
      <div class="customer-orders-table-wrap">
        <table class="customer-orders-table">
          <thead>
            <tr>
              <th scope="col">Order</th>
              <th scope="col">Status</th>
              <th scope="col">Total</th>
              <th scope="col">Tracking</th>
              <th scope="col">Date</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($orders as $o): ?>
              <tr>
                <td class="customer-order-code" data-label="Order"><?= h($o['order_number']) ?></td>
                <td data-label="Status">
                  <span class="customer-order-status" data-status="<?= h($o['status']) ?>"><?= h(orders_status_label((string) $o['status'])) ?></span>
                </td>
                <td class="customer-order-total" data-label="Total"><?= h(sales_format_money($o['total'])) ?></td>
                <td data-label="Tracking">
                  <a class="customer-order-tracking" href="/shop/track?code=<?= h(urlencode((string) $o['tracking_code'])) ?>"><?= h($o['tracking_code']) ?></a>
                </td>
                <td class="customer-order-date" data-label="Date"><?= h(date('M j, Y', strtotime((string) $o['created_at']))) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  <?php endif; ?>
</main>

<!-- RCS:SHOP_FOOTER -->
