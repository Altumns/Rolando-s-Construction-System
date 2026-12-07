<?php
$pageTitle = 'Track Order — Rolando Construction Supply';
$bodyClass = 'public-homepage-page min-h-screen flex flex-col';
$order = $viewData['tracked_order'] ?? null;
$code = $viewData['tracking_code'] ?? ($_GET['code'] ?? '');
?>
<!-- RCS:SHOP_HEADER -->

<main class="public-home-container flex-1" style="padding-top: 24px; padding-bottom: 48px; max-width: 720px;">
  <header style="margin-bottom: 24px;">
    <h1 style="margin: 0; font: 700 clamp(32px, 4vw, 44px)/1.12 var(--font-heading); letter-spacing: -0.04em; color: var(--rcs-text);">Track delivery / order</h1>
    <p style="margin: 8px 0 0; font: 500 16px/1.5 var(--font-body); color: var(--rcs-text-muted);">Enter your tracking code or order number.</p>
  </header>

  <!-- RCS:NOTICE -->
  <form method="get" action="/shop/track" style="display: flex; gap: 12px; margin-bottom: 24px; flex-wrap: wrap; background: var(--rcs-surface); border: 1px solid var(--rcs-border); border-radius: var(--rcs-radius-xl); padding: 20px;">
    <input type="search" name="code" value="<?= h((string)$code) ?>" placeholder="e.g. TRK… or ORD-…" style="flex: 1; min-width: 200px; min-height: 48px; padding: 0 16px; border: 1px solid var(--rcs-border-strong); border-radius: var(--rcs-radius-md); font: inherit; color: var(--rcs-text); background: var(--rcs-background);">
    <button type="submit" class="public-home-button public-home-button--primary" style="min-height: 48px; white-space: nowrap;">
      <span class="material-symbols-outlined text-title-lg" aria-hidden="true">search</span>
      Track
    </button>
  </form>

  <?php if ($code !== '' && $order === null): ?>
    <section style="text-align: center; padding: 48px 24px; background: var(--rcs-surface); border: 1px solid var(--rcs-border); border-radius: var(--rcs-radius-lg);">
      <span class="material-symbols-outlined" aria-hidden="true" style="font-size: 48px; color: var(--rcs-error);">search_off</span>
      <p style="margin: 16px 0 0; font: 700 18px/1.3 var(--font-heading); color: var(--rcs-error);">No order found for that code.</p>
      <p style="margin: 8px 0 0; font: 500 14px/1.5 var(--font-body); color: var(--rcs-text-muted);">Please check your tracking code or order number and try again.</p>
    </section>
  <?php elseif ($order): ?>
    <section style="background: var(--rcs-surface); border: 1px solid var(--rcs-border); border-radius: var(--rcs-radius-xl); padding: 24px;">
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px; padding-bottom: 24px; border-bottom: 1px solid var(--rcs-border);">
        <div>
          <p style="margin: 0 0 4px; font: 700 12px/1.35 var(--font-body); text-transform: uppercase; letter-spacing: 0.08em; color: var(--rcs-text-muted);">Order</p>
          <p style="margin: 0; font: 700 20px/1.3 var(--font-mono); color: var(--rcs-primary);"><?= h($order['order_number']) ?></p>
        </div>
        <div>
          <p style="margin: 0 0 4px; font: 700 12px/1.35 var(--font-body); text-transform: uppercase; letter-spacing: 0.08em; color: var(--rcs-text-muted);">Status</p>
          <p style="margin: 0; font: 700 16px/1.4 var(--font-body); color: var(--rcs-text);"><?= h(orders_status_label((string)$order['status'])) ?></p>
        </div>
        <div>
          <p style="margin: 0 0 4px; font: 700 12px/1.35 var(--font-body); text-transform: uppercase; letter-spacing: 0.08em; color: var(--rcs-text-muted);">Total</p>
          <p style="margin: 0; font: 700 20px/1.3 var(--font-mono); color: var(--rcs-text); font-variant-numeric: tabular-nums;"><?= h(sales_format_money($order['total'])) ?></p>
        </div>
      </div>

      <div style="display: flex; flex-direction: column; gap: 12px;">
        <p style="margin: 0; font: 500 16px/1.5 var(--font-body); color: var(--rcs-text);">Customer: <?= h($order['customer_name']) ?> · <?= h(ucfirst((string)$order['fulfillment'])) ?></p>
        <?php if (!empty($order['delivery_address'])): ?>
          <p style="margin: 0; font: 500 16px/1.5 var(--font-body); color: var(--rcs-text-muted);">Address: <?= h($order['delivery_address']) ?></p>
        <?php endif; ?>
        <p style="margin: 0; font: 500 13px/1.5 var(--font-body); color: var(--rcs-text-muted);">Tracking: <?= h($order['tracking_code']) ?> · Placed <?= h(date('M j, Y g:ia', strtotime((string)$order['created_at']))) ?></p>
      </div>
    </section>
  <?php endif; ?>
</main>

<!-- RCS:SHOP_FOOTER -->