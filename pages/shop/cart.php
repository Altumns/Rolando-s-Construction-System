<?php
$pageTitle = 'Shopping Cart — Rolando Construction Supply';
$bodyClass = 'public-homepage-page min-h-screen flex flex-col';
$cart = $viewData['cart'] ?? ['items' => [], 'count' => 0, 'subtotal_cents' => 0];
$items = $cart['items'];
?>
<!-- RCS:SHOP_HEADER -->

<main class="customer-page-container">
  <header class="customer-page-heading customer-cart-heading">
    <div>
      <span class="public-home-eyebrow">Review supplies</span>
      <h1 class="customer-page-title">Your Shopping Cart</h1>
      <p class="customer-page-description"><?= number_format((int) $cart['count']) ?> item<?= (int) $cart['count'] === 1 ? '' : 's' ?> ready for review.</p>
    </div>
    <a href="/shop/products" class="public-home-button public-home-button--outline">
      <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_back</span>
      <span>Continue shopping</span>
    </a>
  </header>

  <?php if ($items === []): ?>
    <section class="customer-panel customer-empty-state">
      <span class="customer-empty-icon material-symbols-outlined" aria-hidden="true">shopping_cart</span>
      <h2 class="customer-empty-title">Your cart is empty</h2>
      <p class="customer-empty-copy">Browse the live catalog to add available supplies.</p>
      <a href="/shop/products" class="public-home-button public-home-button--primary" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 44px;">Browse products</a>
    </section>
  <?php else: ?>
    <div class="customer-cart-grid">
      <section class="customer-cart-items" aria-label="Items in cart">
        <div class="customer-cart-items-heading">
          <h2>Your items</h2>
          <span><?= number_format(count($items)) ?> product<?= count($items) === 1 ? '' : 's' ?></span>
        </div>
        <?php foreach ($items as $item):
            $product = $item['product'];
            $image = $product !== null ? catalog_product_image_url($product['image_path'] ?? null) : null;
        ?>
          <article class="customer-cart-item">
            <div class="customer-cart-product">
              <?php if ($product !== null): ?>
                <a class="customer-cart-image" href="/shop/product?id=<?= (int) $item['product_id'] ?>" tabindex="-1" aria-hidden="true">
                  <?php if ($image !== null): ?>
                    <img src="<?= h($image) ?>" alt="" loading="lazy">
                  <?php else: ?>
                    <span class="material-symbols-outlined" aria-hidden="true">inventory_2</span>
                  <?php endif; ?>
                </a>
                <div class="customer-cart-product-copy">
                  <p class="customer-cart-category"><?= h($product['category_name']) ?></p>
                  <a class="customer-cart-product-name" href="/shop/product?id=<?= (int) $item['product_id'] ?>"><?= h($product['name']) ?></a>
                  <p class="customer-cart-unit-price"><?= h(shop_format_money($item['unit_price_cents'])) ?> <span>per <?= h($product['unit']) ?></span></p>
                </div>
              <?php else: ?>
                <div class="customer-cart-image customer-cart-image--missing" aria-hidden="true">
                  <span class="material-symbols-outlined">inventory_2</span>
                </div>
                <div class="customer-cart-product-copy">
                  <p class="customer-cart-product-name customer-cart-product-name--missing">Product no longer available</p>
                  <p class="customer-cart-unit-price">Remove this item to clear it from your cart.</p>
                </div>
              <?php endif; ?>
            </div>

            <div class="customer-cart-item-actions">
              <?php if ($product !== null): ?>
                <?php if (!$item['available']): ?>
                  <p class="customer-cart-stock-warning" role="status">
                    <span class="material-symbols-outlined" aria-hidden="true">warning</span>
                    Only <?= number_format((int) $product['quantity']) ?> <?= h($product['unit']) ?> available now. Adjust the quantity.
                  </p>
                <?php else: ?>
                  <span class="customer-cart-stock-status">
                    <span class="material-symbols-outlined" aria-hidden="true">check_circle</span>
                    <?= number_format((int) $product['quantity']) ?> available
                  </span>
                <?php endif; ?>
                <div class="customer-cart-item-controls">
                  <form action="/shop/cart/update" method="post" class="customer-cart-quantity-form" data-backend-form>
                    <input type="hidden" name="product_id" value="<?= (int) $item['product_id'] ?>">
                    <label for="quantity-<?= (int) $item['product_id'] ?>">Qty</label>
                    <input id="quantity-<?= (int) $item['product_id'] ?>" name="quantity" type="number" value="<?= (int) $item['quantity'] ?>" min="1" max="<?= max(1, (int) $product['quantity']) ?>" required>
                    <button type="submit" aria-label="Update quantity for <?= h($product['name']) ?>">Update</button>
                  </form>
                  <div class="customer-cart-line-total">
                    <span>Line total</span>
                    <strong><?= h(shop_format_money($item['line_total_cents'])) ?></strong>
                  </div>
                </div>
              <?php endif; ?>
              <form action="/shop/cart/remove" method="post" class="customer-cart-remove-form" data-backend-form>
                <input type="hidden" name="product_id" value="<?= (int) $item['product_id'] ?>">
                <button type="submit">
                  <span class="material-symbols-outlined" aria-hidden="true">delete</span>
                  Remove
                </button>
              </form>
            </div>
          </article>
        <?php endforeach; ?>
      </section>

      <aside class="customer-cart-summary" aria-label="Cart summary">
        <div class="customer-cart-summary-heading">
          <span class="public-home-eyebrow">Order overview</span>
          <h2>Cart summary</h2>
        </div>
        <div class="customer-cart-summary-row">
          <span>Items subtotal</span>
          <strong><?= h(shop_format_money((int) $cart['subtotal_cents'])) ?></strong>
        </div>
        <p class="customer-cart-summary-note">Prices are VAT-exclusive. Delivery fees and final taxes are not calculated. Cart items do not reserve or deduct inventory.</p>
        <button type="button" class="customer-cart-checkout-button" disabled>
          <span class="material-symbols-outlined" aria-hidden="true">lock</span>
          Checkout unavailable
        </button>
        <p class="customer-cart-summary-footnote">Online checkout is not enabled yet. When introduced, payment will be offline only.</p>
      </aside>
    </div>
  <?php endif; ?>
</main>

<!-- RCS:SHOP_FOOTER -->