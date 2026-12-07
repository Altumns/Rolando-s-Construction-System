<?php
$pageTitle = 'Deliveries — Rolando Construction Supply';
$bodyClass = 'bg-background text-on-surface font-body min-h-screen flex';
$deliveries = $viewData['deliveries'] ?? [];
$statusFilter = $viewData['status_filter'] ?? 'all';
?>
<!-- RCS:OWNER_SIDEBAR -->
<div class="flex-1 flex flex-col min-w-0">
  <header class="bg-surface border-b border-border px-8 py-4 flex flex-wrap items-center justify-between gap-4" style="height: var(--rcs-header-height);">
    <div>
      <h1 class="font-headline text-headline-lg text-on-surface">Deliveries</h1>
      <p class="font-body text-body-md text-on-surface-muted mt-0.5">Online orders marked for delivery fulfillment</p>
    </div>
    <a href="/owner/orders" class="inline-flex min-h-[44px] px-4 items-center rounded-xl border border-primary/40 text-primary font-label">All customer orders</a>
  </header>
  <main class="p-8 flex flex-col gap-6 w-full">
    <!-- RCS:NOTICE -->
    <form method="get" action="/owner/deliveries" class="flex flex-wrap gap-3 items-end">
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-sm text-on-surface-muted">Status</span>
        <select name="status" class="min-h-[44px] px-3 rounded-xl border border-border bg-surface">
          <?php foreach (['all'=>'All','pending'=>'Pending','confirmed'=>'Confirmed','packing'=>'Packing','out_for_delivery'=>'Out for delivery','completed'=>'Completed','cancelled'=>'Cancelled'] as $v=>$l): ?>
            <option value="<?= h($v) ?>" <?= $statusFilter === $v ? 'selected' : '' ?>><?= h($l) ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-primary text-on-primary font-label">Filter</button>
    </form>
    <section data-component-type="table" class="bg-surface border border-border rounded-xl overflow-x-auto rcs-glass">
      <table class="w-full text-left">
        <thead class="bg-surface-subtle border-b border-border">
          <tr>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Order</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Customer</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Address</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Status</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Total</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Tracking</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Placed</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($deliveries === []): ?>
            <tr><td colspan="7" class="px-5 py-10 text-center text-on-surface-muted">No delivery orders yet. Delivery orders appear when customers choose delivery at checkout.</td></tr>
          <?php else: foreach ($deliveries as $o): ?>
            <tr class="border-b border-border hover:bg-primary-tint/20">
              <td class="px-5 py-4 font-mono text-primary"><?= h($o['order_number']) ?></td>
              <td class="px-5 py-4"><?= h($o['customer_name']) ?><div class="text-label-sm text-on-surface-muted"><?= h((string)($o['customer_phone'] ?? '')) ?></div></td>
              <td class="px-5 py-4 text-body-md text-on-surface-muted max-w-xs"><?= h((string)($o['delivery_address'] ?? '—')) ?></td>
              <td class="px-5 py-4"><span class="rcs-badge bg-primary-container text-on-primary-container"><?= h(function_exists('orders_status_label') ? orders_status_label((string)$o['status']) : $o['status']) ?></span></td>
              <td class="px-5 py-4 font-mono"><?= h(function_exists('sales_format_money') ? sales_format_money($o['total']) : $o['total']) ?></td>
              <td class="px-5 py-4 font-mono text-label-sm"><?= h((string)($o['tracking_code'] ?? '')) ?></td>
              <td class="px-5 py-4 text-on-surface-muted text-label-sm"><?= h(date('M j, Y g:ia', strtotime((string)$o['created_at']))) ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </section>
  </main>
</div>
