<?php
$pageTitle = 'Units of Measure — Rolando Construction Supply';
$bodyClass = 'bg-background text-on-surface font-body min-h-screen flex';
$units = $viewData['units'] ?? [];
$selectedUnit = $viewData['selected_unit'] ?? '';
$unitProducts = $viewData['unit_products'] ?? [];
?>
<!-- RCS:OWNER_SIDEBAR -->
<div class="flex-1 flex flex-col min-w-0">
  <header class="bg-surface border-b border-border px-8 py-5 flex flex-wrap items-center justify-between gap-4 shadow-xs">
    <div>
      <h1 class="font-headline text-headline-lg text-on-surface">Units of Measure</h1>
      <p class="font-body text-body-md text-on-surface-muted mt-0.5">Units currently used on active products (from product catalog)</p>
    </div>
  </header>
  <main class="p-8 flex flex-col gap-6 max-w-6xl w-full">
    <!-- RCS:NOTICE -->
    <p class="text-body-md text-on-surface-muted">Units are stored on each product. To change a unit, edit the product in <a href="/owner/products" class="text-primary hover:underline">Products</a>. This page does not alter inventory quantities.</p>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <section data-component-type="table" class="lg:col-span-1 bg-surface border border-border rounded-xl overflow-hidden rcs-glass">
        <div class="px-5 py-3 border-b border-border bg-surface-subtle"><h2 class="font-label text-label-lg">Units in use</h2></div>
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
      </section>
      <section class="lg:col-span-2 bg-surface border border-border rounded-xl overflow-hidden rcs-glass">
        <div class="px-5 py-3 border-b border-border bg-surface-subtle">
          <h2 class="font-label text-label-lg"><?= $selectedUnit !== '' ? 'Products using “' . h($selectedUnit) . '”' : 'Select a unit' ?></h2>
        </div>
        <?php if ($selectedUnit === ''): ?>
          <p class="p-6 text-on-surface-muted">Choose a unit on the left to list matching products.</p>
        <?php else: ?>
          <div class="overflow-x-auto">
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
          </div>
        <?php endif; ?>
      </section>
    </div>
  </main>
</div>
