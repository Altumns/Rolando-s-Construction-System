<?php
$pageTitle = 'Track Order — Rolando Construction Supply';
$bodyClass = 'bg-background text-on-surface font-body min-h-screen flex flex-col';
$order = $viewData['tracked_order'] ?? null;
$code = $viewData['tracking_code'] ?? ($_GET['code'] ?? '');
?>
<!-- RCS:SHOP_HEADER -->
<main class="flex-1 max-w-3xl w-full mx-auto px-6 py-10">
  <section class="bg-surface border border-border rounded-2xl p-8 rcs-glass flex flex-col gap-6">
    <header>
      <h1 class="font-headline text-headline-lg text-on-surface">Track delivery / order</h1>
      <p class="font-body text-body-md text-on-surface-muted mt-1">Enter your tracking code or order number.</p>
    </header>
    <form method="get" action="/shop/track" class="flex flex-wrap gap-3">
      <input type="search" name="code" value="<?= h((string)$code) ?>" placeholder="e.g. TRK… or ORD-…" class="flex-1 min-h-[44px] px-3.5 rounded-xl border border-border bg-surface min-w-[200px]">
      <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-primary text-on-primary font-label">Track</button>
    </form>
    <?php if ($code !== '' && $order === null): ?>
      <p class="text-error">No order found for that code.</p>
    <?php elseif ($order): ?>
      <div class="rounded-xl border border-border p-5 flex flex-col gap-3 bg-surface-subtle/40">
        <div class="flex justify-between gap-4 flex-wrap">
          <div><p class="text-on-surface-muted text-sm">Order</p><p class="font-mono text-primary text-title-md"><?= h($order['order_number']) ?></p></div>
          <div><p class="text-on-surface-muted text-sm">Status</p><p class="font-label text-title-md"><?= h(orders_status_label((string)$order['status'])) ?></p></div>
          <div><p class="text-on-surface-muted text-sm">Total</p><p class="font-mono"><?= h(sales_format_money($order['total'])) ?></p></div>
        </div>
        <p class="text-body-md text-on-surface">Customer: <?= h($order['customer_name']) ?> · <?= h(ucfirst((string)$order['fulfillment'])) ?></p>
        <?php if (!empty($order['delivery_address'])): ?>
          <p class="text-body-md text-on-surface-muted">Address: <?= h($order['delivery_address']) ?></p>
        <?php endif; ?>
        <p class="text-label-sm text-on-surface-muted">Tracking: <?= h($order['tracking_code']) ?> · Placed <?= h(date('M j, Y g:ia', strtotime((string)$order['created_at']))) ?></p>
      </div>
    <?php endif; ?>
  </section>
</main>
<!-- RCS:SHOP_FOOTER -->
