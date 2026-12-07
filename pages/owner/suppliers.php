<?php
$pageTitle = 'Suppliers — Rolando Construction Supply';
$bodyClass = 'bg-background text-on-surface font-body min-h-screen flex';
$products = $viewData['products'] ?? [];
?>
<!-- RCS:OWNER_SIDEBAR -->
<div class="flex-1 flex flex-col min-w-0">
  <header class="bg-surface border-b border-border px-8 py-4 flex flex-wrap items-center justify-between gap-4" style="height: var(--rcs-header-height);">
    <div>
      <h1 class="font-headline text-headline-lg text-on-surface">Suppliers</h1>
      <p class="font-body text-body-md text-on-surface-muted mt-0.5">Vendor directory used for stock-in and purchase orders</p>
    </div>
  </header>
  <main class="p-8 flex flex-col gap-8 max-w-6xl w-full">
    <!-- RCS:NOTICE -->
    <section class="bg-surface border border-border rounded-xl p-6 rcs-glass">
      <h2 class="font-headline text-title-lg text-on-surface mb-4">Add supplier</h2>
      <form method="post" action="/owner/suppliers/save" class="grid grid-cols-1 md:grid-cols-2 gap-4" data-backend-form>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Supplier name *</span>
          <input name="name" required maxlength="160" class="min-h-[44px] px-3.5 rounded-xl border border-border bg-surface">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Phone</span>
          <input name="phone" maxlength="40" class="min-h-[44px] px-3.5 rounded-xl border border-border bg-surface">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Email</span>
          <input type="email" name="email" class="min-h-[44px] px-3.5 rounded-xl border border-border bg-surface">
        </label>
        <label class="flex flex-col gap-1.5 md:col-span-2">
          <span class="font-label text-label-md">Address</span>
          <input name="address" maxlength="300" class="min-h-[44px] px-3.5 rounded-xl border border-border bg-surface">
        </label>
        <label class="flex flex-col gap-1.5 md:col-span-2">
          <span class="font-label text-label-md">Products supplied</span>
          <?php if ($products === []): ?>
            <div class="rounded-xl border border-border bg-surface-subtle p-4 text-body-md text-on-surface-muted">
              No active catalog products are available to assign.
              <a href="/owner/products/new" class="font-label text-primary underline underline-offset-2">Add a product to the catalog</a>
              first, then return here to link it to this supplier.
            </div>
          <?php else: ?>
            <div data-supplier-product-picker class="flex flex-col gap-3">
              <input type="search" data-supplier-product-search aria-label="Search catalog products"
                placeholder="Search products by name or SKU"
                class="min-h-[44px] w-full px-3.5 rounded-xl border border-border bg-surface">
              <div class="rcs-supplier-product-list max-h-56 overflow-y-auto rounded-xl border border-border bg-surface">
                <?= suppliers_product_options($products) ?>
              </div>
              <p data-supplier-products-no-match hidden class="font-body text-label-sm text-on-surface-muted">
                No catalog products match that search.
              </p>
              <span class="font-body text-label-sm text-on-surface-muted">Select each catalog item this supplier provides. Leave all unchecked if unknown.</span>
            </div>
          <?php endif; ?>
        </label>
        <div class="md:col-span-2">
          <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-primary text-on-primary font-label">Save supplier</button>
        </div>
      </form>
    </section>
    <section data-component-type="table" class="bg-surface border border-border rounded-xl overflow-x-auto">
      <table class="w-full text-left">
        <thead class="bg-surface-subtle border-b border-border">
          <tr>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Name</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Phone</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Email</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Products supplied</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Status</th>
          </tr>
        </thead>
        <tbody><!-- RCS:SUPPLIER_ROWS --></tbody>
      </table>
    </section>
  </main>
</div>
