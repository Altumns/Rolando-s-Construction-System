<?php
$pageTitle = 'Purchase Orders — Rolando Construction Supply';
$bodyClass = 'bg-background text-on-surface font-body min-h-[1024px] flex';
$suppliers = $viewData['suppliers'] ?? [];
$products = $viewData['products'] ?? [];
$selectedSupplierId = (int) ($viewData['selected_supplier_id'] ?? 0);
$selectedProductId = (int) ($viewData['selected_product_id'] ?? 0);
?>
<!-- RCS:STAFF_SIDEBAR -->
<div class="flex-1 flex flex-col min-w-0">
  <header class="bg-surface border-b border-border px-8 py-4 flex flex-wrap items-center justify-between gap-4" style="height: var(--rcs-header-height);">
    <div>
      <h1 class="font-headline text-headline-lg text-on-surface">Purchase Orders</h1>
      <p class="font-body text-body-md text-on-surface-muted mt-0.5">Order stock from suppliers and receive it into inventory</p>
    </div>
    <a href="/staff/suppliers" class="inline-flex items-center min-h-[44px] px-4 border border-primary/40 text-primary rounded-xl font-label">Manage suppliers</a>
  </header>
  <main class="p-8 flex flex-col gap-8 max-w-6xl w-full">
    <!-- RCS:NOTICE -->
    <section class="bg-surface border border-border rounded-xl p-6 rcs-glass">
      <h2 class="font-headline text-title-lg mb-4">Create purchase order</h2>
      <?php if ($suppliers === [] || $products === []): ?>
        <p class="text-on-surface-muted">Add at least one supplier and one active product before creating a purchase order.</p>
      <?php else: ?>
      <form method="post" action="/staff/purchase-orders/create" class="grid grid-cols-1 md:grid-cols-2 gap-4" data-backend-form data-purchase-order-form>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Supplier *</span>
          <select name="supplier_id" required data-po-supplier class="min-h-[44px] px-3 rounded-xl border border-border bg-surface">
            <option value="">Select supplier</option>
            <?php foreach ($suppliers as $s): ?>
              <?php $productIds = array_map('intval', $s['product_ids'] ?? []); ?>
              <option value="<?= (int)$s['id'] ?>" data-product-ids="<?= h(implode(',', $productIds)) ?>" data-has-products="<?= $productIds === [] ? '0' : '1' ?>" <?= $selectedSupplierId === (int)$s['id'] ? 'selected' : '' ?>><?= h($s['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Product *</span>
          <select name="product_id" required data-po-product class="min-h-[44px] px-3 rounded-xl border border-border bg-surface">
            <option value="">Select product</option>
            <?php foreach ($products as $p): ?>
              <option value="<?= (int)$p['id'] ?>" <?= $selectedProductId === (int)$p['id'] ? 'selected' : '' ?>><?= h($p['name'] . ' (' . $p['sku'] . ')') ?></option>
            <?php endforeach; ?>
          </select>
          <span class="font-body text-label-sm text-on-surface-muted">Products are filtered to the selected supplier’s catalog items when they are configured.</span>
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Quantity *</span>
          <input type="number" name="quantity" min="1" required class="min-h-[44px] px-3.5 rounded-xl border border-border bg-surface">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Unit cost (₱)</span>
          <input type="number" name="unit_cost" min="0" step="0.01" value="0" class="min-h-[44px] px-3.5 rounded-xl border border-border bg-surface">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Expected date</span>
          <input type="date" name="expected_at" class="min-h-[44px] px-3.5 rounded-xl border border-border bg-surface">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md">Notes</span>
          <input name="notes" maxlength="500" class="min-h-[44px] px-3.5 rounded-xl border border-border bg-surface">
        </label>
        <div class="md:col-span-2">
          <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-primary text-on-primary font-label">Create PO</button>
        </div>
      </form>
      <?php endif; ?>
    </section>

    <section data-component-type="table" class="bg-surface border border-border rounded-xl overflow-x-auto">
      <table class="w-full text-left">
        <thead class="bg-surface-subtle border-b border-border">
          <tr>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">PO #</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Supplier</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Status</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Expected</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Created</th>
            <th class="px-5 py-3 font-label text-label-sm text-on-surface-muted">Action</th>
          </tr>
        </thead>
        <tbody><!-- RCS:PO_ROWS --></tbody>
      </table>
    </section>
  </main>
</div>
