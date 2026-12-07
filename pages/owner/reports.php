<?php
$pageTitle = 'Reports — Rolando Construction Supply';
$bodyClass = 'bg-background text-on-surface font-body min-h-screen flex';
$r = $viewData['report'] ?? [];
?>
<!-- RCS:OWNER_SIDEBAR -->
<div class="flex-1 flex flex-col min-w-0">
  <header class="bg-surface border-b border-border px-8 py-4 flex flex-wrap items-center justify-between gap-4" style="height: var(--rcs-header-height);">
    <div>
      <h1 class="font-headline text-headline-lg text-on-surface">Operational Reports</h1>
      <p class="font-body text-body-md text-on-surface-muted mt-0.5">Live summary from sales, inventory, and accounts — read only</p>
    </div>
    <a href="/owner/sales" class="inline-flex min-h-[44px] px-4 items-center rounded-xl border border-primary/40 text-primary font-label">Sales history</a>
  </header>
  <main class="p-8 flex flex-col gap-6 max-w-6xl w-full">
    <!-- RCS:NOTICE -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
      <?php
      $cards = [
        ['Sales today', portal_money((float)($r['sales_today_total'] ?? 0)), ($r['sales_today_count'] ?? 0) . ' receipts', 'payments'],
        ['Sales (7 days)', portal_money((float)($r['sales_week_total'] ?? 0)), ($r['sales_week_count'] ?? 0) . ' receipts', 'trending_up'],
        ['Active products', (string)($r['products'] ?? 0), ($r['low_stock'] ?? 0) . ' low stock', 'inventory_2'],
        ['Stock value (cost)', portal_money((float)($r['stock_value'] ?? 0)), 'On-hand × cost', 'account_balance'],
        ['Staff accounts', (string)($r['staff_count'] ?? 0), 'Owner + staff active', 'badge'],
        ['Customers', (string)($r['customer_count'] ?? 0), 'Registered shoppers', 'group'],
        ['Online orders', (string)($r['online_orders'] ?? 0), 'All-time placed', 'local_shipping'],
      ];
      foreach ($cards as [$title, $value, $sub, $icon]): ?>
        <article class="bg-surface border border-border rounded-xl p-5 rcs-glass flex flex-col gap-2">
          <div class="flex items-center gap-2 text-on-surface-muted">
            <span class="material-symbols-outlined text-title-lg"><?= h($icon) ?></span>
            <span class="font-label text-label-md"><?= h($title) ?></span>
          </div>
          <p class="font-headline text-headline-md text-on-surface"><?= h($value) ?></p>
          <p class="text-label-sm text-on-surface-muted"><?= h($sub) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
    <section class="bg-surface border border-border rounded-xl p-6 rcs-glass">
      <h2 class="font-headline text-title-lg mb-2">Notes</h2>
      <ul class="list-disc pl-5 text-body-md text-on-surface-muted space-y-1">
        <li>Figures are computed from your current database; nothing is written by this page.</li>
        <li>For line-level POS history, open <a class="text-primary hover:underline" href="/owner/sales">Sales History</a>.</li>
        <li>For online order status, open <a class="text-primary hover:underline" href="/owner/orders">Customer Orders</a>.</li>
      </ul>
    </section>
  </main>
</div>
