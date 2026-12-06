<?php
$pageTitle = 'Owner Dashboard — Rolando Construction Supply';
$bodyClass = 'bg-background text-on-surface font-body min-h-screen flex';
echo str_replace('<!-- RCS:DASHBOARD_DATE -->', h(date('l, F j, Y')), <<<'PAGE'
<!-- Owner Persistent Left Sidebar -->
<!-- RCS:OWNER_SIDEBAR -->

<!-- Main Content Area -->
<div class="flex-1 flex flex-col min-w-0">

  <!-- Owner Top Header -->
  <header class="rcs-dashboard-header bg-surface border-b border-border px-8 py-5 flex flex-wrap items-center justify-between gap-4 shadow-xs">
    <div>
      <p class="rcs-dashboard-eyebrow">STORE OVERVIEW</p>
      <h1 class="font-headline text-headline-lg text-on-surface" data-design-text-token="headline-lg">Owner Dashboard</h1>
      <p class="font-body text-body-md text-on-surface-muted mt-0.5" data-design-text-token="body-md"><!-- RCS:DASHBOARD_DATE --> <span aria-hidden="true">·</span> Daily store summary</p>
    </div>
    <div class="rcs-dashboard-actions flex flex-wrap items-center gap-3">
      <a href="/shop" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 bg-surface hover:bg-primary-tint text-primary border border-primary/40 hover:border-primary font-label text-label-lg rounded-xl transition-colors duration-state-change whitespace-nowrap">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">storefront</span>
        <span data-design-text-token="label-lg">View Customer Shop</span>
      </a>
      <a href="/owner/stock-in" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="inline-flex items-center justify-center gap-2 min-h-[44px] px-5 py-2 bg-primary hover:bg-primary-hover text-on-primary font-label text-label-lg rounded-xl shadow-xs transition-colors duration-state-change whitespace-nowrap">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">add_box</span>
        <span data-design-text-token="label-lg">Record Stock In</span>
      </a>
    </div>
  </header>

  <!-- Dashboard Body -->
  <main class="rcs-dashboard-main p-8 flex flex-col gap-gutter-lg w-full max-w-7xl mx-auto">

    <!-- KPI Cards Strip -->
    <section aria-label="Key Store Metrics" class="rcs-dashboard-metrics grid">
      <div class="rcs-dashboard-metric rcs-dashboard-metric--sales bg-surface border border-border rounded-xl p-5 flex flex-col justify-between gap-3 shadow-card">
        <div class="flex items-center justify-between gap-2">
          <span class="font-label text-label-sm text-on-surface-muted uppercase tracking-wider" data-design-text-token="label-md">TODAY&#39;S SALES</span>
          <span class="rcs-dashboard-metric-icon inline-flex items-center justify-center w-9 h-9 rounded-xl bg-primary-tint text-primary">
            <span class="material-symbols-outlined text-xl" aria-hidden="true">payments</span>
          </span>
        </div>
        <div>
          <p class="font-headline text-headline-md text-primary tabular-nums" data-design-text-token="headline-md"><!-- RCS:DASHBOARD_SALES_TOTAL --></p>
          <span class="font-body text-body-md text-on-surface-muted" data-design-text-token="body-md"><!-- RCS:DASHBOARD_SALES_COUNT --> completed POS sales</span>
        </div>
      </div>

      <div class="rcs-dashboard-metric rcs-dashboard-metric--orders bg-surface border border-border rounded-xl p-5 flex flex-col justify-between gap-3 shadow-card">
        <div class="flex items-center justify-between gap-2">
          <span class="font-label text-label-sm text-on-surface-muted uppercase tracking-wider" data-design-text-token="label-md">ORDERS TO PACK</span>
          <span class="rcs-dashboard-metric-icon inline-flex items-center justify-center w-9 h-9 rounded-xl bg-primary-container text-on-primary-container">
            <span class="material-symbols-outlined text-xl" aria-hidden="true">package_2</span>
          </span>
        </div>
        <div>
          <p class="font-headline text-headline-md text-on-surface tabular-nums" data-design-text-token="headline-md"><!-- RCS:DASHBOARD_ORDER_COUNT --> Orders</p>
          <span class="font-body text-body-md text-on-surface-muted" data-design-text-token="body-md"><!-- RCS:DASHBOARD_PICKUP_COUNT --> pickup • <!-- RCS:DASHBOARD_DELIVERY_COUNT --> delivery</span>
        </div>
      </div>

      <div class="rcs-dashboard-metric rcs-dashboard-metric--stock bg-surface border border-border rounded-xl p-5 flex flex-col justify-between gap-3 shadow-card">
        <div class="flex items-center justify-between gap-2">
          <span class="font-label text-label-sm text-on-surface-muted uppercase tracking-wider" data-design-text-token="label-md">LOW STOCK ALERTS</span>
          <span class="rcs-dashboard-metric-icon inline-flex items-center justify-center w-9 h-9 rounded-xl bg-accent-container text-on-accent-container">
            <span class="material-symbols-outlined text-xl" aria-hidden="true">warning</span>
          </span>
        </div>
        <div>
          <p class="font-headline text-headline-md text-on-accent-container tabular-nums" data-design-text-token="headline-md"><!-- RCS:DASHBOARD_LOW_STOCK_COUNT --> Items</p>
          <span class="font-body text-body-md text-on-surface-muted" data-design-text-token="body-md">At or below reorder point</span>
        </div>
      </div>

      <div class="rcs-dashboard-metric rcs-dashboard-metric--delivery bg-surface border border-border rounded-xl p-5 flex flex-col justify-between gap-3 shadow-card">
        <div class="flex items-center justify-between gap-2">
          <span class="font-label text-label-sm text-on-surface-muted uppercase tracking-wider" data-design-text-token="label-md">DELIVERIES</span>
          <span class="rcs-dashboard-metric-icon inline-flex items-center justify-center w-9 h-9 rounded-xl bg-primary-tint text-primary">
            <span class="material-symbols-outlined text-xl" aria-hidden="true">local_shipping</span>
          </span>
        </div>
        <div>
          <p class="font-headline text-headline-md text-on-surface tabular-nums" data-design-text-token="headline-md"><!-- RCS:DASHBOARD_ACTIVE_DELIVERIES --> Active</p>
          <span class="font-body text-body-md text-on-surface-muted" data-design-text-token="body-md">Orders currently out for delivery</span>
        </div>
      </div>
    </section>

    <!-- Main Split: Recent Online Orders & Low Stock Alerts -->
    <div class="rcs-dashboard-panels grid items-start">

      <!-- Recent Online Orders -->
      <section class="rcs-dashboard-panel rcs-dashboard-orders flex flex-col gap-4">
        <div class="rcs-dashboard-section-heading flex items-center justify-between gap-2">
          <div>
            <p class="rcs-dashboard-eyebrow">FULFILLMENT</p>
            <h2 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Recent Online Orders</h2>
          </div>
          <a href="/owner/orders" class="rcs-dashboard-view-link font-label text-label-md text-primary hover:underline" data-design-text-token="label-md">View all <span aria-hidden="true">→</span></a>
        </div>
        <div data-component-id="table-standard" data-component-type="table" data-component-variant="standard" class="rcs-dashboard-table bg-surface border border-border rounded-xl overflow-x-auto shadow-card">
          <table class="w-full text-left border-collapse">
            <thead class="bg-surface-subtle border-b border-border">
              <tr>
                <th scope="col" class="px-5 py-3.5 text-on-surface-muted font-label text-label-sm uppercase tracking-wider">
                  <span data-design-text-token="label-md">Order #</span>
                </th>
                <th scope="col" class="px-5 py-3.5 text-on-surface-muted font-label text-label-sm uppercase tracking-wider">
                  <span data-design-text-token="label-md">Customer</span>
                </th>
                <th scope="col" class="px-5 py-3.5 text-on-surface-muted font-label text-label-sm uppercase tracking-wider">
                  <span data-design-text-token="label-md">Total</span>
                </th>
                <th scope="col" class="px-5 py-3.5 text-on-surface-muted font-label text-label-sm uppercase tracking-wider">
                  <span data-design-text-token="label-md">Status</span>
                </th>
              </tr>
            </thead>
            <tbody class="divide-y divide-border"><!-- RCS:DASHBOARD_ORDER_ROWS --></tbody>
          </table>
        </div>
      </section>

      <!-- Low Stock Items Needing Reorder -->
      <section class="rcs-dashboard-panel rcs-dashboard-stock flex flex-col gap-4">
        <div class="rcs-dashboard-section-heading flex items-center justify-between gap-2">
          <div>
            <p class="rcs-dashboard-eyebrow">INVENTORY HEALTH</p>
            <h2 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Low Stock Alerts</h2>
          </div>
          <a href="/owner/low-stock" class="rcs-dashboard-view-link font-label text-label-md text-primary hover:underline" data-design-text-token="label-md">See all <span aria-hidden="true">→</span></a>
        </div>
        <div class="rcs-dashboard-stock-list bg-surface border border-border rounded-xl divide-y divide-border shadow-card"><!-- RCS:DASHBOARD_LOW_STOCK_ROWS --></div>
      </section>

    </div>

  </main>
</div>
PAGE);