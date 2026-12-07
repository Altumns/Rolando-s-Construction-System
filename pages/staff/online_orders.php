<?php
$pageTitle = 'Online Orders — Rolando Construction Supply';
$bodyClass = 'bg-background text-on-surface font-body min-h-screen flex';
$counts = $viewData['order_counts'] ?? ['all' => 0];
$statusFilter = $viewData['status_filter'] ?? 'all';
?>
<!-- RCS:STAFF_SIDEBAR -->
<div class="flex-1 flex flex-col min-w-0">
  <header class="bg-surface border-b border-border px-8 py-4 flex flex-wrap items-center justify-between gap-4" style="height: var(--rcs-header-height);">
    <div>
      <h1 class="font-headline text-headline-lg text-on-surface">Online Orders</h1>
      <p class="font-body text-body-md text-on-surface-muted mt-0.5">Pack customer orders for pickup or assign them for delivery</p>
    </div>
    <div class="flex items-center gap-3">
      <a href="/staff/dashboard" class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 bg-surface hover:bg-primary-tint text-primary border border-primary/40 font-label text-label-lg rounded-xl">Shift Summary</a>
      <a href="/staff/pos" class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 bg-primary hover:bg-primary-hover text-on-primary font-label text-label-lg rounded-xl">Open POS Register</a>
    </div>
  </header>
  <main class="p-8 flex flex-col gap-6 max-w-7xl w-full">
    <!-- RCS:NOTICE -->
    <form method="get" action="/staff/orders" class="flex flex-wrap gap-3 items-end">
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-sm text-on-surface-muted">Search</span>
        <input type="search" name="q" value="<?= h($viewData['search'] ?? '') ?>" placeholder="Order #, name, phone, tracking" class="min-h-[44px] px-3.5 rounded-xl border border-border bg-surface text-on-surface min-w-[240px]">
      </label>
      <label class="flex flex-col gap-1">
        <span class="font-label text-label-sm text-on-surface-muted">Status</span>
        <select name="status" class="min-h-[44px] px-3 rounded-xl border border-border bg-surface text-on-surface">
          <option value="all" <?= $statusFilter === 'all' ? 'selected' : '' ?>>All (<?= (int)($counts['all'] ?? 0) ?>)</option>
          <option value="pending" <?= $statusFilter === 'pending' ? 'selected' : '' ?>>Pending</option>
          <option value="confirmed" <?= $statusFilter === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
          <option value="packing" <?= $statusFilter === 'packing' ? 'selected' : '' ?>>Packing</option>
          <option value="ready" <?= $statusFilter === 'ready' ? 'selected' : '' ?>>Ready</option>
          <option value="out_for_delivery" <?= $statusFilter === 'out_for_delivery' ? 'selected' : '' ?>>Out for delivery</option>
          <option value="completed" <?= $statusFilter === 'completed' ? 'selected' : '' ?>>Completed</option>
          <option value="cancelled" <?= $statusFilter === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
        </select>
      </label>
      <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-primary text-on-primary font-label">Filter</button>
    </form>
    <div data-component-type="table" class="bg-surface border border-border rounded-xl overflow-x-auto">
      <table class="w-full text-left">
        <thead class="bg-surface-subtle border-b border-border">
          <tr>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Order</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Customer</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Fulfillment</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Status</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Total</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Placed</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Update</th>
          </tr>
        </thead>
        <tbody><!-- RCS:ORDER_ROWS --></tbody>
      </table>
    </div>
  </main>
</div>
