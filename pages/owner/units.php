<?php
$pageTitle = 'Units of Measure — Rolando Construction Supply';
$bodyClass = 'bg-background text-on-surface font-body min-h-[1024px] flex';
$units = $viewData['units'] ?? [];
$selectedUnit = $viewData['selected_unit'] ?? '';
$unitProducts = $viewData['unit_products'] ?? [];
?>
<!-- RCS:OWNER_SIDEBAR -->
<div class="flex-1 flex flex-col min-w-0">
  <header class="bg-surface border-b border-border px-8 py-4 flex flex-wrap items-center justify-between gap-4" style="height: var(--rcs-header-height);">
    <div>
      <h1 class="font-headline text-headline-lg text-on-surface">Units of Measure</h1>
      <p class="font-body text-body-md text-on-surface-muted">Units currently used on active products (from product catalog)</p>
    </div>
    <a href="/owner/products" class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 bg-surface hover:bg-primary-tint text-primary border border-primary font-label text-label-lg rounded whitespace-nowrap">
      <span class="material-symbols-outlined text-title-lg" aria-hidden="true">inventory_2</span>Products
    </a>
  </header>
  <main class="p-8 w-full flex flex-col gap-gutter-lg">
    <div class="category-page-grid gap-gutter-lg items-stretch">
      <section class="bg-surface border border-border rounded-xl p-6 flex flex-col gap-5 min-w-0">
        <div class="flex flex-col gap-1 pb-4 border-b border-border">
          <h2 class="font-headline text-headline-md text-on-surface">Units in use</h2>
          <p class="font-body text-body-md text-on-surface-muted">Click a unit to view products using it.</p>
        </div>
        <div class="flex-1 overflow-x-auto">
          <table class="w-full text-left">
            <thead><tr class="border-b border-border text-on-surface-muted text-label-sm">
              <th class="px-4 py-3">Unit</th><th class="px-4 py-3">Products</th><th class="px-4 py-3">Stock</th>
            </tr></thead>
            <tbody>
              <?php if ($units === []): ?>
                <tr><td colspan="3" class="px-4 py-6 text-on-surface-muted text-center">No products yet.</td></tr>
              <?php else: foreach ($units as $u): ?>
                <tr class="border-b border-border hover:bg-primary-tint/20">
                  <td class="px-4 py-3"><a class="text-primary font-label hover:underline" href="/owner/units?unit=<?= h(urlencode((string)$u['unit'])) ?>"><?= h($u['unit']) ?></a></td>
                  <td class="px-4 py-3 font-mono"><?= (int)$u['product_count'] ?></td>
                  <td class="px-4 py-3 font-mono"><?= (int)$u['total_qty'] ?></td>
                </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </section>

      <section class="bg-surface border border-border rounded-xl p-6 flex flex-col gap-5 min-w-0">
        <div class="flex flex-col gap-1 pb-4 border-b border-border">
          <h2 class="font-headline text-headline-md text-on-surface"><?= $selectedUnit !== '' ? 'Products using "' . h($selectedUnit) . '"' : 'Select a unit' ?></h2>
          <p class="font-body text-body-md text-on-surface-muted"><?= $selectedUnit !== '' ? 'Products currently assigned to this unit.' : 'Choose a unit from the left to list matching products.' ?></p>
        </div>
        <div class="flex-1 overflow-x-auto">
          <?php if ($selectedUnit === ''): ?>
            <p class="text-on-surface-muted text-center py-8">Choose a unit above to list matching products.</p>
          <?php else: ?>
            <table class="w-full text-left">
              <thead><tr class="border-b border-border text-on-surface-muted text-label-sm">
                <th class="px-4 py-3">SKU</th><th class="px-4 py-3">Name</th><th class="px-4 py-3">On hand</th>
              </tr></thead>
              <tbody>
                <?php foreach ($unitProducts as $p): ?>
                  <tr class="border-b border-border">
                    <td class="px-4 py-3 font-mono text-primary"><?= h($p['sku']) ?></td>
                    <td class="px-4 py-3"><?= h($p['name']) ?></td>
                    <td class="px-4 py-3 font-mono"><?= (int)$p['quantity'] ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          <?php endif; ?>
        </div>
      </section>
    </div>
  </main>
</div>