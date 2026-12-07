<?php
$pageTitle = 'Product Listings — Staff Portal';
$bodyClass = 'bg-background text-on-surface font-body min-h-screen flex';
$products = $viewData['products'] ?? [];
?>
<!-- RCS:STAFF_SIDEBAR -->
<div class="flex-1 flex flex-col min-w-0">
  <header class="bg-surface border-b border-border px-6 lg:px-8 py-4 flex flex-wrap items-center justify-between gap-4" style="height: var(--rcs-header-height);">
    <div>
      <h1 class="font-headline text-headline-lg text-on-surface">Product Listings</h1>
      <p class="font-body text-body-md text-on-surface-muted">Create and update customer-facing product details. Stock and cost data remain owner-managed.</p>
    </div>
    <a href="/staff/products/new" class="inline-flex items-center gap-2 min-h-[44px] px-4 py-2 bg-primary hover:bg-primary-hover text-on-primary font-label text-label-md rounded-xl">
      <span class="material-symbols-outlined" aria-hidden="true">add</span>Add product
    </a>
  </header>
  <main class="p-5 lg:p-8 flex flex-col gap-5">
    <form action="/staff/products" method="get" class="bg-surface border border-border rounded-xl p-4 flex flex-wrap items-end gap-3">
      <label class="flex-1 min-w-[220px] flex flex-col gap-1">
        <span class="font-label text-label-sm text-on-surface">Search products</span>
        <input type="search" name="q" value="<?= h($viewData['search'] ?? '') ?>" maxlength="120" class="min-h-[44px] px-3 py-2 border border-border-strong rounded-xl" placeholder="Product name or SKU">
      </label>
      <button type="submit" class="min-h-[44px] px-5 py-2 bg-primary text-on-primary font-label text-label-md rounded-xl">Search</button>
      <a href="/staff/products" class="inline-flex items-center min-h-[44px] px-4 py-2 border border-border-strong rounded-xl font-label text-label-md text-primary">Reset</a>
    </form>

    <?php if ($products === []): ?>
      <section class="bg-surface border border-border rounded-xl p-8 text-center">
        <h2 class="font-headline text-title-lg text-on-surface">No active product listings found</h2>
        <p class="font-body text-body-md text-on-surface-muted mt-1">Add a listing or update your search.</p>
      </section>
    <?php else: ?>
      <div class="bg-surface border border-border rounded-xl overflow-x-auto shadow-card">
        <table class="w-full text-left border-collapse">
          <thead class="bg-surface-subtle border-b border-border">
            <tr>
              <th class="px-4 py-3 font-label text-label-sm text-on-surface-muted">SKU</th>
              <th class="px-4 py-3 font-label text-label-sm text-on-surface-muted">Product</th>
              <th class="px-4 py-3 font-label text-label-sm text-on-surface-muted">Category</th>
              <th class="px-4 py-3 font-label text-label-sm text-on-surface-muted">Price (VAT-exclusive)</th>
              <th class="px-4 py-3 font-label text-label-sm text-on-surface-muted">Available stock</th>
              <th class="px-4 py-3 text-right font-label text-label-sm text-on-surface-muted">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-border">
            <?php foreach ($products as $product): ?>
              <tr class="hover:bg-primary-tint/30">
                <td class="px-4 py-3 font-mono text-body-sm"><?= h($product['sku']) ?></td>
                <td class="px-4 py-3 font-label text-body-md text-on-surface"><?= h($product['name']) ?></td>
                <td class="px-4 py-3 font-body text-body-md text-on-surface-muted"><?= h($product['category_name']) ?></td>
                <td class="px-4 py-3 font-mono text-body-md"><?= h(shop_format_money((int) round((float) $product['selling_price'] * 100))) ?></td>
                <td class="px-4 py-3 font-body text-body-md"><?= number_format((int) $product['quantity']) ?> <?= h($product['unit']) ?></td>
                <td class="px-4 py-3 text-right">
                  <a href="/staff/products/edit?id=<?= (int) $product['id'] ?>" class="inline-flex items-center min-h-[40px] px-3 py-2 border border-border-strong rounded-xl text-primary font-label text-label-sm">Edit listing</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </main>
</div>
