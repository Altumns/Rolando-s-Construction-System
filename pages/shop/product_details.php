<?php
$product = $viewData['product'];
$pageTitle = $product['name'] . ' — Rolando Construction Supply';
$bodyClass = 'bg-background text-on-surface font-body min-h-screen flex flex-col';
$quantity = (int) $product['quantity'];
$priceCents = (int) round((float) $product['selling_price'] * 100);
?>
<div class="bg-primary text-on-primary border-b border-primary-hover">
  <div class="max-w-7xl mx-auto px-6 py-2 flex flex-wrap items-center justify-between gap-4">
    <span class="font-body text-label-md">Need help ordering? Call our counter: (02) 8452-9100</span>
    <span class="font-body text-label-md">Open Mon–Sat, 7:00 AM – 6:00 PM</span>
  </div>
</div>
<!-- RCS:SHOP_HEADER -->

<main class="flex-1 max-w-7xl w-full mx-auto px-6 py-8 flex flex-col gap-6">
  <a href="/shop/products" class="inline-flex items-center gap-2 font-label text-label-lg text-primary hover:underline">
    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_back</span>Back to all products
  </a>
  <section class="bg-surface border border-border rounded-lg p-6 lg:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start shadow-card">
    <div class="lg:col-span-5 bg-surface-subtle border border-border rounded-md overflow-hidden">
      <div class="w-full h-72 sm:h-96 product-art product-art--blocks" role="img" aria-label="<?= h($product['category_name']) ?>">
        <span class="material-symbols-outlined" aria-hidden="true">inventory_2</span>
      </div>
    </div>
    <div class="lg:col-span-7 flex flex-col gap-5">
      <div class="flex flex-col gap-2">
        <span class="inline-flex items-center self-start px-2.5 py-1 rounded-full bg-primary-tint font-label text-label-sm text-primary"><?= h($product['category_name']) ?> · SKU: <?= h($product['sku']) ?></span>
        <h1 class="font-headline text-headline-lg text-on-surface"><?= h($product['name']) ?></h1>
        <p class="font-body text-body-md text-on-surface-muted"><?= $quantity > 0 ? number_format($quantity) . ' ' . h($product['unit']) . ' available' : 'Currently out of stock' ?></p>
      </div>
      <div class="p-4 sm:p-5 rounded-md bg-primary-tint/80 border border-primary-container">
        <span class="font-label text-label-md text-on-primary-container">Price per <?= h($product['unit']) ?> · VAT-exclusive</span>
        <p class="font-display text-display-lg text-primary tabular-nums"><?= h(shop_format_money($priceCents)) ?></p>
      </div>
      <p class="font-body text-body-lg text-on-surface text-pretty"><?= h($product['description'] ?: 'Ask our team for more product information.') ?></p>
      <form action="/shop/cart/add" method="post" class="flex flex-col gap-3 pt-2">
        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
        <label for="qty-input" class="font-label text-label-lg text-on-surface">Quantity (<?= h($product['unit']) ?>)</label>
        <div class="flex flex-wrap items-end gap-3">
          <input id="qty-input" name="quantity" type="number" value="1" min="1" max="<?= max(1, $quantity) ?>" required <?= $quantity < 1 ? 'disabled' : '' ?> class="min-h-[48px] w-32 px-3 text-center font-mono text-title-lg text-on-surface border border-border-strong rounded-md">
          <button type="submit" <?= $quantity < 1 ? 'disabled' : '' ?> class="flex-1 min-w-[220px] inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-2.5 bg-primary hover:bg-primary-hover disabled:bg-surface-subtle disabled:text-on-surface-muted disabled:cursor-not-allowed text-on-primary font-label text-label-lg rounded-md">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">add_shopping_cart</span>
            <?= $quantity > 0 ? 'Add to Cart' : 'Out of Stock' ?>
          </button>
        </div>
        <p class="font-body text-label-md text-on-surface-muted">Adding items to your cart does not reserve or deduct stock. Availability is checked again when quantities change.</p>
      </form>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-5 border-t border-border">
        <div class="flex items-start gap-3">
          <span class="material-symbols-outlined text-primary" aria-hidden="true">local_shipping</span>
          <div><p class="font-label text-label-md text-on-surface">Delivery details</p><p class="font-body text-body-sm text-on-surface-muted">Confirmed when ordering is available.</p></div>
        </div>
        <div class="flex items-start gap-3">
          <span class="material-symbols-outlined text-primary" aria-hidden="true">store</span>
          <div><p class="font-label text-label-md text-on-surface">Yard pickup</p><p class="font-body text-body-sm text-on-surface-muted">Contact the counter for current pickup arrangements.</p></div>
        </div>
      </div>
    </div>
  </section>
</main>
<!-- RCS:SHOP_FOOTER -->
