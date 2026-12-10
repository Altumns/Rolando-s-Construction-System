<?php
$product = $viewData['product'];
$pageTitle = $product['name'] . ' — Rolando Construction Supply';
$bodyClass = 'public-homepage-page min-h-screen flex flex-col';
$quantity = (int) $product['quantity'];
$priceCents = (int) round((float) $product['selling_price'] * 100);
$productImagePath = catalog_product_image_url($product['image_path'] ?? null);
$storeSettings = portal_settings_get();
$storePhone = trim((string) ($storeSettings['store_phone'] ?? '')) ?: '(02) 8452-9100';
$storePhoneHref = preg_replace('/[^0-9+]/', '', $storePhone) ?: '0284529100';
?>
<!-- RCS:SHOP_HEADER -->

<main class="customer-page-container">
  <a href="/shop/products" class="public-home-button public-home-button--outline" style="display: inline-flex; align-items: center; gap: 8px; margin-bottom: 24px; min-height: 44px;">
    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_back</span>
    <span>Back to all products</span>
  </a>

  <section class="bg-surface border border-border rounded-xl overflow-hidden" style="background: var(--rcs-surface); border: 1px solid var(--rcs-border); border-radius: var(--rcs-radius-xl);">
    <div style="display: grid; grid-template-columns: 1fr; gap: 0;">
      <!-- Product Image -->
      <div class="lg:col-span-5 bg-surface-subtle border-b border-border" style="background: var(--rcs-surface-subtle); border-bottom: 1px solid var(--rcs-border); position: relative;">
        <div class="w-full h-72 sm:h-96 product-art product-art--blocks" style="width: 100%; height: 288px; display: flex; align-items: center; justify-content: center; position: relative;">
          <?php if ($productImagePath !== null): ?>
            <img src="<?= h($productImagePath) ?>" alt="<?= h($product['name']) ?>" width="1200" height="900" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: contain;">
          <?php else: ?>
            <span class="material-symbols-outlined" aria-hidden="true" style="font-size: 64px; color: var(--rcs-on-primary-container);">inventory_2</span>
          <?php endif; ?>
          <?php if ($quantity === 0): ?>
            <div style="position: absolute; inset: 0; background: rgba(17, 28, 51, 0.6); display: flex; align-items: center; justify-content: center; z-index: 2;">
              <div style="background: var(--rcs-error-container); color: var(--rcs-on-error-container); border: 3px solid var(--rcs-error); border-radius: var(--rcs-radius-lg); padding: 16px 32px; display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 32px rgb(0 0 0 / 0.4);">
                <span style="font: 700 18px/1.3 var(--font-body); letter-spacing: 0.05em; text-transform: uppercase;">Out of Stock</span>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Product Details -->
      <div class="lg:col-span-7 p-6 lg:p-8" style="padding: 24px;">
        <div style="display: flex; flex-direction: column; gap: 8px; margin-bottom: 8px;">
          <span style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: var(--rcs-primary-tint); border: 1px solid var(--rcs-primary-container); border-radius: var(--rcs-radius-full); font: 700 12px/1.4 var(--font-body); color: var(--rcs-primary);"><?= h($product['category_name']) ?> · SKU: <?= h($product['sku']) ?></span>
          <h1 class="customer-product-title"><?= h($product['name']) ?></h1>
          <p style="margin: 0; font: 500 16px/1.5 var(--font-body); color: <?= $quantity > 0 ? 'var(--rcs-text)' : 'var(--rcs-error)' ?>;"><?= $quantity > 0 ? number_format($quantity) . ' ' . h($product['unit']) . ' available' : 'Currently out of stock' ?></p>
        </div>

        <div style="padding: 20px; background: var(--rcs-primary-tint); border: 1px solid var(--rcs-primary-container); border-radius: var(--rcs-radius-xl); margin-bottom: 24px;">
          <span style="display: block; font: 700 14px/1.4 var(--font-body); color: var(--rcs-on-primary-container); margin-bottom: 4px;">Price per <?= h($product['unit']) ?> · VAT-exclusive</span>
          <p style="margin: 0; font: 700 36px/1.1 var(--font-heading); color: var(--rcs-primary); font-variant-numeric: tabular-nums;"><?= h(shop_format_money($priceCents)) ?></p>
        </div>

        <p style="font: 500 16px/1.7 var(--font-body); color: var(--rcs-text); margin-bottom: 24px;"><?= h($product['description'] ?: 'Ask our team for more product information.') ?></p>

        <form action="/shop/cart/add" method="post" data-backend-form data-cart-add style="display: flex; flex-direction: column; gap: 12px;">
          <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
          <input type="hidden" name="return_to" value="<?= h($shopCartReturnTo) ?>">
          <label for="qty-input" style="font: 700 16px/1.4 var(--font-body); color: var(--rcs-text);">Quantity (<?= h($product['unit']) ?>)</label>
          <?php if ($quantity > 0): ?>
            <div style="display: flex; flex-direction: column; gap: 10px;">
              <div style="display: grid; grid-template-columns: 48px 1fr 48px; align-items: center; background: var(--rcs-surface); border: 1px solid var(--rcs-border-strong); border-radius: var(--rcs-radius-md); overflow: hidden; max-width: 180px;" data-quantity>
                <button type="button" data-step="-1" aria-label="Remove one from quantity" style="min-width: 48px; min-height: 48px; background: none; border: none; border-right: 1px solid var(--rcs-border-strong); font: 700 24px/1 var(--font-body); color: var(--rcs-text); cursor: pointer;">−</button>
                <label class="sr-only" for="qty-input">Quantity for <?= h($product['name']) ?></label>
                <input id="qty-input" name="quantity" type="number" value="1" min="1" max="<?= max(1, $quantity) ?>" required style="min-width: 0; min-height: 48px; padding: 0; border: none; background: transparent; text-align: center; font: 700 20px/1 var(--font-mono); color: var(--rcs-text); -moz-appearance: textfield;">
                <button type="button" data-step="1" aria-label="Add one to quantity" style="min-width: 48px; min-height: 48px; background: none; border: none; border-left: 1px solid var(--rcs-border-strong); font: 700 24px/1 var(--font-body); color: var(--rcs-text); cursor: pointer;">+</button>
              </div>
              <button type="submit" class="public-home-button public-home-button--primary" style="width: 100%; min-height: 48px; display: inline-flex; align-items: center; justify-content: center; gap: 8px; white-space: nowrap;">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">add_shopping_cart</span>
                Add to Cart
              </button>
            </div>
          <?php else: ?>
            <button type="submit" class="public-home-button public-home-button--primary" disabled style="width: 100%; min-height: 48px; display: inline-flex; align-items: center; justify-content: center; gap: 8px; white-space: nowrap; background: var(--rcs-surface-subtle); border-color: var(--rcs-border); color: var(--rcs-text-muted); cursor: not-allowed;">
              Out of Stock
            </button>
          <?php endif; ?>
          <p style="font: 500 13px/1.5 var(--font-body); color: var(--rcs-text-muted); margin: 0;">Adding items to your cart does not reserve or deduct stock. Availability is checked again when quantities change.</p>
        </form>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; padding-top: 24px; border-top: 1px solid var(--rcs-border); margin-top: 16px;">
          <div style="display: flex; gap: 12px; align-items: flex-start;">
            <span class="material-symbols-outlined" aria-hidden="true" style="font-size: 24px; color: var(--rcs-primary); flex-shrink: 0; margin-top: 2px;">local_shipping</span>
            <div>
              <p style="font: 700 14px/1.4 var(--font-body); color: var(--rcs-text); margin: 0 0 4px;">Delivery details</p>
              <p style="font: 500 13px/1.5 var(--font-body); color: var(--rcs-text-muted); margin: 0;">Confirmed when ordering is available.</p>
            </div>
          </div>
          <div style="display: flex; gap: 12px; align-items: flex-start;">
            <span class="material-symbols-outlined" aria-hidden="true" style="font-size: 24px; color: var(--rcs-primary); flex-shrink: 0; margin-top: 2px;">store</span>
            <div>
              <p style="font: 700 14px/1.4 var(--font-body); color: var(--rcs-text); margin: 0 0 4px;">Yard pickup</p>
              <p style="font: 500 13px/1.5 var(--font-body); color: var(--rcs-text-muted); margin: 0;">Contact the counter for current pickup arrangements.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<!-- RCS:SHOP_FOOTER -->

<script>
document.querySelectorAll('[data-quantity]:not([data-quantity-initialized])').forEach(stepper => {
  stepper.setAttribute('data-quantity-initialized', 'true');
  const input = stepper.querySelector('input[type="number"]');
  const min = parseInt(input.min, 10) || 1;
  const max = parseInt(input.max, 10) || 999;
  stepper.querySelector('[data-step="-1"]').addEventListener('click', () => {
    const val = parseInt(input.value, 10) || min;
    if (val > min) input.value = val - 1;
  });
  stepper.querySelector('[data-step="1"]').addEventListener('click', () => {
    const val = parseInt(input.value, 10) || min;
    if (val < max) input.value = val + 1;
  });
});
</script>