<?php
$pageTitle = 'Order History — Rolando Construction Supply';
$bodyClass = 'bg-background text-on-surface font-body min-h-screen flex flex-col';
$orders = $viewData['orders'] ?? [];
?>
<!-- RCS:SHOP_HEADER -->
<main class="flex-1 max-w-4xl w-full mx-auto px-6 py-10">
  <section class="bg-surface border border-border rounded-2xl p-8 rcs-glass flex flex-col gap-6">
    <header>
      <h1 class="font-headline text-headline-lg text-on-surface">Your order history</h1>
      <p class="font-body text-body-md text-on-surface-muted mt-1">Orders placed from this account or matching your email.</p>
    </header>
    <!-- RCS:NOTICE -->
    <?php if ($orders === []): ?>
      <p class="text-on-surface-muted">No online orders yet.</p>
      <a href="/shop/products" class="inline-flex min-h-[44px] px-5 items-center justify-center rounded-xl bg-primary text-on-primary font-label w-fit">Browse products</a>
    <?php else: ?>
      <div class="overflow-x-auto rounded-xl border border-border">
        <table class="w-full text-left">
          <thead class="bg-surface-subtle"><tr>
            <th class="px-4 py-3 text-label-sm text-on-surface-muted">Order</th>
            <th class="px-4 py-3 text-label-sm text-on-surface-muted">Status</th>
            <th class="px-4 py-3 text-label-sm text-on-surface-muted">Total</th>
            <th class="px-4 py-3 text-label-sm text-on-surface-muted">Tracking</th>
            <th class="px-4 py-3 text-label-sm text-on-surface-muted">Date</th>
          </tr></thead>
          <tbody>
            <?php foreach ($orders as $o): ?>
              <tr class="border-t border-border">
                <td class="px-4 py-3 font-mono text-primary"><?= h($o['order_number']) ?></td>
                <td class="px-4 py-3"><?= h(orders_status_label((string)$o['status'])) ?></td>
                <td class="px-4 py-3 font-mono"><?= h(sales_format_money($o['total'])) ?></td>
                <td class="px-4 py-3"><a class="text-primary hover:underline" href="/shop/track?code=<?= h(urlencode((string)$o['tracking_code'])) ?>"><?= h($o['tracking_code']) ?></a></td>
                <td class="px-4 py-3 text-on-surface-muted"><?= h(date('M j, Y', strtotime((string)$o['created_at']))) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>
</main>
<!-- RCS:SHOP_FOOTER -->
