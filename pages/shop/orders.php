<?php
$pageTitle = 'Order History — Rolando Construction Supply';
$bodyClass = 'public-homepage-page min-h-screen flex flex-col';
$orders = $viewData['orders'] ?? [];
?>
<!-- RCS:SHOP_HEADER -->

<main class="public-home-container flex-1" style="padding-top: 24px; padding-bottom: 48px; max-width: 800px;">
  <header style="margin-bottom: 24px;">
    <h1 style="margin: 0; font: 700 clamp(32px, 4vw, 44px)/1.12 var(--font-heading); letter-spacing: -0.04em; color: var(--rcs-text);">Your order history</h1>
    <p style="margin: 8px 0 0; font: 500 16px/1.5 var(--font-body); color: var(--rcs-text-muted);">Orders placed from this account or matching your email.</p>
  </header>

  <!-- RCS:NOTICE -->
  <?php if ($orders === []): ?>
    <section style="text-align: center; padding: 64px 24px; background: var(--rcs-surface); border: 1px solid var(--rcs-border); border-radius: var(--rcs-radius-lg);">
      <p style="font: 500 16px/1.5 var(--font-body); color: var(--rcs-text-muted); margin-bottom: 24px;">No online orders yet.</p>
      <a href="/shop/products" class="public-home-button public-home-button--primary" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 44px;">Browse products</a>
    </section>
  <?php else: ?>
    <section style="background: var(--rcs-surface); border: 1px solid var(--rcs-border); border-radius: var(--rcs-radius-xl); overflow: hidden;">
      <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
          <thead>
            <tr style="background: var(--rcs-surface-subtle);">
              <th style="padding: 16px; text-align: left; font: 700 12px/1.35 var(--font-body); text-transform: uppercase; letter-spacing: 0.08em; color: var(--rcs-text-muted); border-bottom: 1px solid var(--rcs-border);">Order</th>
              <th style="padding: 16px; text-align: left; font: 700 12px/1.35 var(--font-body); text-transform: uppercase; letter-spacing: 0.08em; color: var(--rcs-text-muted); border-bottom: 1px solid var(--rcs-border);">Status</th>
              <th style="padding: 16px; text-align: left; font: 700 12px/1.35 var(--font-body); text-transform: uppercase; letter-spacing: 0.08em; color: var(--rcs-text-muted); border-bottom: 1px solid var(--rcs-border);">Total</th>
              <th style="padding: 16px; text-align: left; font: 700 12px/1.35 var(--font-body); text-transform: uppercase; letter-spacing: 0.08em; color: var(--rcs-text-muted); border-bottom: 1px solid var(--rcs-border);">Tracking</th>
              <th style="padding: 16px; text-align: left; font: 700 12px/1.35 var(--font-body); text-transform: uppercase; letter-spacing: 0.08em; color: var(--rcs-text-muted); border-bottom: 1px solid var(--rcs-border);">Date</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($orders as $o): ?>
              <tr style="border-bottom: 1px solid var(--rcs-border); transition: background 160ms ease;">
                <td style="padding: 16px; font: 700 14px/1.4 var(--font-mono); color: var(--rcs-primary);"><?= h($o['order_number']) ?></td>
                <td style="padding: 16px;">
                  <span style="display: inline-flex; align-items: center; padding: 4px 12px; border-radius: var(--rcs-radius-full); font: 700 12px/1.4 var(--font-body);"><?= h(orders_status_label((string)$o['status'])) ?></span>
                </td>
                <td style="padding: 16px; font: 700 16px/1.4 var(--font-mono); color: var(--rcs-text); font-variant-numeric: tabular-nums;"><?= h(sales_format_money($o['total'])) ?></td>
                <td style="padding: 16px;">
                  <a href="/shop/track?code=<?= h(urlencode((string)$o['tracking_code'])) ?>" style="color: var(--rcs-primary); font: 700 13px/1.4 var(--font-mono); text-decoration: none;"><?= h($o['tracking_code']) ?></a>
                </td>
                <td style="padding: 16px; font: 500 14px/1.5 var(--font-body); color: var(--rcs-text-muted);"><?= h(date('M j, Y', strtotime((string)$o['created_at']))) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>
  <?php endif; ?>
</main>

<!-- RCS:SHOP_FOOTER -->