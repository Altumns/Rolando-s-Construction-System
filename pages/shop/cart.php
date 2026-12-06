<?php
$pageTitle = 'Shopping Cart — Rolando Construction Supply';
$bodyClass = 'bg-background text-on-surface font-body min-h-screen flex flex-col';
$cart = $viewData['cart'] ?? ['items' => [], 'count' => 0, 'subtotal_cents' => 0];
$items = $cart['items'];
?>
<div class="bg-primary text-on-primary border-b border-primary-hover">
  <div class="max-w-7xl mx-auto px-6 py-2 flex flex-wrap items-center justify-between gap-4">
    <span class="font-body text-label-md">Need help ordering? Call our counter: (02) 8452-9100</span>
    <span class="font-body text-label-md">Open Mon–Sat, 7:00 AM – 6:00 PM</span>
  </div>
</div>
<!-- RCS:SHOP_HEADER -->

<main class="flex-1 max-w-7xl w-full mx-auto px-6 py-8 flex flex-col gap-6">
  <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-border">
    <div>
      <span class="font-label text-label-sm text-primary uppercase tracking-wider">Review supplies</span>
      <h1 class="font-headline text-headline-lg text-on-surface mt-0.5">Your Shopping Cart</h1>
      <p class="font-body text-body-md text-on-surface-muted"><?= number_format((int) $cart['count']) ?> item<?= (int) $cart['count'] === 1 ? '' : 's' ?> in your cart.</p>
    </div>
    <a href="/shop/products" class="inline-flex items-center gap-2 min-h-[44px] px-4 py-2 rounded-xl bg-surface hover:bg-primary-tint border border-border font-label text-label-lg text-primary">
      <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_back</span>Continue shopping
    </a>
  </div>

  <?php if ($items === []): ?>
    <section class="bg-surface border border-border rounded-lg p-8 text-center shadow-card">
      <span class="material-symbols-outlined text-5xl text-on-surface-muted" aria-hidden="true">shopping_cart</span>
      <h2 class="font-headline text-title-lg text-on-surface mt-2">Your cart is empty</h2>
      <p class="font-body text-body-md text-on-surface-muted mt-1">Browse the live catalog to add available supplies.</p>
      <a href="/shop/products" class="inline-flex items-center justify-center min-h-[44px] mt-5 px-5 py-2.5 bg-primary text-on-primary font-label text-label-lg rounded-xl">Browse products</a>
    </section>
  <?php else: ?>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
      <section aria-label="Items in cart" class="lg:col-span-8 bg-surface border border-border rounded-lg divide-y divide-border shadow-card overflow-hidden">
        <?php foreach ($items as $item):
            $product = $item['product'];
        ?>
          <article class="p-5 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4 min-w-[220px]">
              <div class="w-16 h-16 rounded-xl border border-border shrink-0 product-art product-art--cement" role="img" aria-label="<?= h($product['category_name'] ?? 'Unavailable product') ?>">
                <span class="material-symbols-outlined" aria-hidden="true">inventory_2</span>
              </div>
              <div>
                <?php if ($product !== null): ?>
                  <a href="/shop/product?id=<?= (int) $item['product_id'] ?>" class="font-headline text-title-md text-on-surface hover:text-primary"><?= h($product['name']) ?></a>
                  <p class="font-body text-body-md text-on-surface-muted"><?= h(shop_format_money($item['unit_price_cents'])) ?> per <?= h($product['unit']) ?></p>
                <?php else: ?>
                  <p class="font-headline text-title-md text-error">Product no longer available</p>
                  <p class="font-body text-body-md text-on-surface-muted">Remove this item to clear it from your cart.</p>
                <?php endif; ?>
              </div>
            </div>
            <div class="flex flex-wrap items-center gap-3">
              <?php if ($product !== null): ?>
                <?php if (!$item['available']): ?>
                  <p class="w-full text-error font-label text-label-sm">Only <?= number_format((int) $product['quantity']) ?> <?= h($product['unit']) ?> available now. Adjust or remove this item.</p>
                <?php endif; ?>
                <form action="/shop/cart/update" method="post" class="inline-flex items-center gap-2">
                  <input type="hidden" name="product_id" value="<?= (int) $item['product_id'] ?>">
                  <label class="sr-only" for="quantity-<?= (int) $item['product_id'] ?>">Quantity</label>
                  <input id="quantity-<?= (int) $item['product_id'] ?>" name="quantity" type="number" value="<?= (int) $item['quantity'] ?>" min="1" max="<?= max(1, (int) $product['quantity']) ?>" required class="w-20 min-h-[40px] px-2 text-center border border-border-strong rounded-xl">
                  <button type="submit" class="min-h-[40px] px-3 border border-border-strong rounded-xl font-label text-label-sm text-primary">Update</button>
                </form>
                <p class="font-headline text-title-md text-on-surface tabular-nums"><?= h(shop_format_money($item['line_total_cents'])) ?></p>
              <?php endif; ?>
              <form action="/shop/cart/remove" method="post">
                <input type="hidden" name="product_id" value="<?= (int) $item['product_id'] ?>">
                <button type="submit" class="inline-flex items-center gap-1 min-h-[40px] px-3 text-error hover:bg-error-container rounded-xl font-label text-label-sm">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>Remove
                </button>
              </form>
            </div>
          </article>
        <?php endforeach; ?>
      </section>

      <aside aria-label="Cart summary" class="lg:col-span-4 bg-surface border border-border rounded-lg p-6 flex flex-col gap-5 shadow-card">
        <h2 class="font-headline text-headline-md text-on-surface">Cart Summary</h2>
        <div class="flex items-center justify-between gap-2 pb-4 border-b border-border">
          <span class="font-body text-body-md text-on-surface-muted">Items subtotal</span>
          <span class="font-mono text-mono-md text-on-surface tabular-nums"><?= h(shop_format_money((int) $cart['subtotal_cents'])) ?></span>
        </div>
        <p class="font-body text-body-sm text-on-surface-muted">Prices are VAT-exclusive; delivery fees and final taxes are not calculated. Cart items do not reserve or deduct inventory.</p>
        <button type="button" disabled class="w-full inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-3 bg-surface-subtle text-on-surface-muted font-label text-label-lg rounded-xl cursor-not-allowed">Checkout unavailable</button>
        <p class="font-body text-label-md text-center text-on-surface-muted">Online checkout is not enabled yet. When introduced, payment will be offline only.</p>
      </aside>
    </div>
  <?php endif; ?>
</main>
<!-- RCS:SHOP_FOOTER -->
