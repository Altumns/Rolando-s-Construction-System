<?php
$pageTitle = 'Shopping Cart — Rolando Construction Supply';
$bodyClass = 'public-homepage-page min-h-screen flex flex-col';
$cart = $viewData['cart'] ?? ['items' => [], 'count' => 0, 'subtotal_cents' => 0];
$items = $cart['items'];
?>
<!-- RCS:SHOP_HEADER -->

<main class="public-home-container flex-1" style="padding-top: 24px; padding-bottom: 48px;">
  <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px; padding-bottom: 16px; border-bottom: 1px solid var(--rcs-border); margin-bottom: 24px;">
    <div>
      <span class="public-home-eyebrow">Review supplies</span>
      <h1 style="margin: 8px 0 0; font: 700 clamp(32px, 4vw, 44px)/1.12 var(--font-heading); letter-spacing: -0.04em; color: var(--rcs-text);">Your Shopping Cart</h1>
      <p style="margin: 8px 0 0; font: 500 16px/1.5 var(--font-body); color: var(--rcs-text-muted);"><?= number_format((int) $cart['count']) ?> item<?= (int) $cart['count'] === 1 ? '' : 's' ?> in your cart.</p>
    </div>
    <a href="/shop/products" class="public-home-button public-home-button--outline" style="min-height: 44px; display: inline-flex; align-items: center; gap: 8px;">
      <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_back</span>
      <span>Continue shopping</span>
    </a>
  </div>

  <?php if ($items === []): ?>
    <section style="text-align: center; padding: 64px 24px; background: var(--rcs-surface); border: 1px solid var(--rcs-border); border-radius: var(--rcs-radius-lg);">
      <span class="material-symbols-outlined" aria-hidden="true" style="font-size: 64px; color: var(--rcs-text-muted);">shopping_cart</span>
      <h2 style="margin: 16px 0 8px; font: 700 24px/1.2 var(--font-heading); color: var(--rcs-text);">Your cart is empty</h2>
      <p style="color: var(--rcs-text-muted); margin-bottom: 24px;">Browse the live catalog to add available supplies.</p>
      <a href="/shop/products" class="public-home-button public-home-button--primary" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 44px;">Browse products</a>
    </section>
  <?php else: ?>
    <div style="display: grid; grid-template-columns: 1fr; gap: 24px;">
      @media (min-width: 1024px) {
        .cart-grid { grid-template-columns: 1fr 380px; }
      }
      <style>.cart-grid { display: grid; grid-template-columns: 1fr; gap: 24px; } @media (min-width: 1024px) { .cart-grid { grid-template-columns: 1fr 380px; } }</style>
      <div class="cart-grid">
        <section aria-label="Items in cart" style="background: var(--rcs-surface); border: 1px solid var(--rcs-border); border-radius: var(--rcs-radius-lg); overflow: hidden;">
          <?php foreach ($items as $item):
              $product = $item['product'];
          ?>
            <article style="padding: 20px; display: flex; flex-wrap: wrap; gap: 16px; align-items: center; border-bottom: 1px solid var(--rcs-border);">
              <div style="display: flex; gap: 12px; min-width: 200px; flex: 1;">
                <div style="width: 64px; height: 64px; border-radius: var(--rcs-radius-lg); border: 1px solid var(--rcs-border); background: var(--rcs-surface-subtle); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                  <span class="material-symbols-outlined" aria-hidden="true" style="font-size: 32px; color: var(--rcs-on-primary-container);">inventory_2</span>
                </div>
                <div>
                  <?php if ($product !== null): ?>
                    <a href="/shop/product?id=<?= (int) $item['product_id'] ?>" style="font: 700 18px/1.35 var(--font-heading); color: var(--rcs-text); text-decoration: none;"><?= h($product['name']) ?></a>
                    <p style="margin: 4px 0 0; font: 500 14px/1.5 var(--font-body); color: var(--rcs-text-muted);"><?= h(shop_format_money($item['unit_price_cents'])) ?> per <?= h($product['unit']) ?></p>
                  <?php else: ?>
                    <p style="font: 700 18px/1.35 var(--font-heading); color: var(--rcs-error);">Product no longer available</p>
                    <p style="margin: 4px 0 0; font: 500 14px/1.5 var(--font-body); color: var(--rcs-text-muted);">Remove this item to clear it from your cart.</p>
                  <?php endif; ?>
                </div>
              </div>
              <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 12px; flex: 0 0 auto;">
                <?php if ($product !== null): ?>
                  <?php if (!$item['available']): ?>
                    <p style="width: 100%; font: 700 13px/1.4 var(--font-body); color: var(--rcs-error);">Only <?= number_format((int) $product['quantity']) ?> <?= h($product['unit']) ?> available now. Adjust or remove this item.</p>
                  <?php endif; ?>
                  <form action="/shop/cart/update" method="post" style="display: inline-flex; align-items: center; gap: 8px;">
                    <input type="hidden" name="product_id" value="<?= (int) $item['product_id'] ?>">
                    <label class="sr-only" for="quantity-<?= (int) $item['product_id'] ?>">Quantity</label>
                    <input id="quantity-<?= (int) $item['product_id'] ?>" name="quantity" type="number" value="<?= (int) $item['quantity'] ?>" min="1" max="<?= max(1, (int) $product['quantity']) ?>" required style="width: 70px; min-height: 40px; padding: 0 12px; text-align: center; border: 1px solid var(--rcs-border-strong); border-radius: var(--rcs-radius-md); font: 700 14px/1 var(--font-mono); color: var(--rcs-text); background: var(--rcs-surface);">
                    <button type="submit" style="min-height: 40px; padding: 0 16px; border: 1px solid var(--rcs-border-strong); border-radius: var(--rcs-radius-md); font: 700 13px/1.35 var(--font-body); color: var(--rcs-primary); background: var(--rcs-surface); cursor: pointer;">Update</button>
                  </form>
                  <p style="font: 700 20px/1.2 var(--font-heading); color: var(--rcs-text); font-variant-numeric: tabular-nums; white-space: nowrap;"><?= h(shop_format_money($item['line_total_cents'])) ?></p>
                <?php endif; ?>
                <form action="/shop/cart/remove" method="post" style="display: inline-flex;">
                  <input type="hidden" name="product_id" value="<?= (int) $item['product_id'] ?>">
                  <button type="submit" style="display: inline-flex; align-items: center; gap: 6px; min-height: 40px; padding: 0 12px; border: none; background: none; color: var(--rcs-error); font: 700 13px/1.35 var(--font-body); cursor: pointer; border-radius: var(--rcs-radius-md);">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                    <span>Remove</span>
                  </button>
                </form>
              </div>
            </article>
          <?php endforeach; ?>
        </section>

        <aside aria-label="Cart summary" style="background: var(--rcs-surface); border: 1px solid var(--rcs-border); border-radius: var(--rcs-radius-lg); padding: 24px; display: flex; flex-direction: column; gap: 20px;">
          <h2 style="margin: 0; font: 700 clamp(24px, 3vw, 28px)/1.2 var(--font-heading); color: var(--rcs-text);">Cart Summary</h2>
          <div style="display: flex; justify-content: space-between; padding-bottom: 16px; border-bottom: 1px solid var(--rcs-border);">
            <span style="font: 500 16px/1.5 var(--font-body); color: var(--rcs-text-muted);">Items subtotal</span>
            <span style="font: 700 20px/1.2 var(--font-heading); color: var(--rcs-text); font-variant-numeric: tabular-nums;"><?= h(shop_format_money((int) $cart['subtotal_cents'])) ?></span>
          </div>
          <p style="font: 500 13px/1.5 var(--font-body); color: var(--rcs-text-muted); margin: 0;">Prices are VAT-exclusive; delivery fees and final taxes are not calculated. Cart items do not reserve or deduct inventory.</p>
          <button type="button" disabled style="width: 100%; display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 48px; padding: 0 20px; background: var(--rcs-surface-subtle); color: var(--rcs-text-muted); border: 1px solid var(--rcs-border); border-radius: var(--rcs-radius-xl); font: 700 16px/1.25 var(--font-body); cursor: not-allowed;">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">lock</span>
            Checkout unavailable
          </button>
          <p style="font: 500 13px/1.5 var(--font-body); color: var(--rcs-text-muted); margin: 0; text-align: center;">Online checkout is not enabled yet. When introduced, payment will be offline only.</p>
        </aside>
      </div>
    </div>
  <?php endif; ?>
</main>

<!-- RCS:SHOP_FOOTER -->