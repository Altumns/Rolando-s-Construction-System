<?php
$pageTitle = 'Checkout — Rolando Construction Supply';
$bodyClass = 'public-homepage-page min-h-screen flex flex-col';
$user = current_user();
$cart = $viewData['cart'] ?? shop_cart_contents();
$itemCount = (int) ($cart['count'] ?? 0);
$subtotal = shop_format_money((int) ($cart['subtotal_cents'] ?? 0));
$vatCents = (int) round(((int) ($cart['subtotal_cents'] ?? 0)) * 0.12);
$total = shop_format_money(((int) ($cart['subtotal_cents'] ?? 0)) + $vatCents);
?>
<!-- RCS:SHOP_HEADER -->

<main class="public-home-container flex-1" style="padding-top: 24px; padding-bottom: 48px; max-width: 720px;">
  <header style="margin-bottom: 24px;">
    <h1 style="margin: 0; font: 700 clamp(32px, 4vw, 44px)/1.12 var(--font-heading); letter-spacing: -0.04em; color: var(--rcs-text);">Checkout</h1>
    <p style="margin: 8px 0 0; font: 500 16px/1.5 var(--font-body); color: var(--rcs-text-muted);">Offline payment only — pay at the counter or on delivery. Stock is reserved when you place the order.</p>
  </header>

  <!-- RCS:NOTICE -->
  <?php if ($itemCount < 1): ?>
    <section style="text-align: center; padding: 64px 24px; background: var(--rcs-surface); border: 1px solid var(--rcs-border); border-radius: var(--rcs-radius-lg);">
      <p style="font: 500 16px/1.5 var(--font-body); color: var(--rcs-text-muted); margin-bottom: 24px;">Your cart is empty.</p>
      <a href="/shop/products" class="public-home-button public-home-button--primary" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 44px;">Browse products</a>
    </section>
  <?php else: ?>
    <section style="background: var(--rcs-surface); border: 1px solid var(--rcs-border); border-radius: var(--rcs-radius-xl); padding: 24px; margin-bottom: 24px;">
      <h2 style="margin: 0 0 16px; font: 700 20px/1.3 var(--font-heading); color: var(--rcs-text);">Order Summary</h2>
      <div style="display: flex; flex-direction: column; gap: 12px;">
        <div style="display: flex; justify-content: space-between; font: 500 16px/1.5 var(--font-body); color: var(--rcs-text);">
          <span>Items</span>
          <span style="font: 700 16px/1.5 var(--font-mono); font-variant-numeric: tabular-nums;"><?= $itemCount ?></span>
        </div>
        <div style="display: flex; justify-content: space-between; font: 500 16px/1.5 var(--font-body); color: var(--rcs-text);">
          <span>Subtotal</span>
          <span style="font: 700 16px/1.5 var(--font-mono); font-variant-numeric: tabular-nums;"><?= h($subtotal) ?></span>
        </div>
        <div style="display: flex; justify-content: space-between; font: 500 16px/1.5 var(--font-body); color: var(--rcs-text-muted);">
          <span>VAT (12%)</span>
          <span style="font: 700 16px/1.5 var(--font-mono); font-variant-numeric: tabular-nums;"><?= h(shop_format_money($vatCents)) ?></span>
        </div>
        <div style="display: flex; justify-content: space-between; padding-top: 12px; border-top: 1px solid var(--rcs-border); font: 700 20px/1.3 var(--font-heading); color: var(--rcs-text);">
          <span>Total</span>
          <span style="font-variant-numeric: tabular-nums; color: var(--rcs-primary);"><?= h($total) ?></span>
        </div>
      </div>
    </section>

    <form method="post" action="/shop/checkout" style="background: var(--rcs-surface); border: 1px solid var(--rcs-border); border-radius: var(--rcs-radius-xl); padding: 24px; display: flex; flex-direction: column; gap: 20px;">
      <h2 style="margin: 0; font: 700 20px/1.3 var(--font-heading); color: var(--rcs-text);">Customer Details</h2>

      <div style="display: flex; flex-direction: column; gap: 16px;">
        <label style="display: flex; flex-direction: column; gap: 6px;">
          <span style="font: 700 14px/1.4 var(--font-body); color: var(--rcs-text);">Full name <span style="color: var(--rcs-error);">*</span></span>
          <input name="customer_name" required maxlength="120" value="<?= h($user['full_name'] ?? '') ?>" style="min-height: 48px; padding: 0 16px; border: 1px solid var(--rcs-border-strong); border-radius: var(--rcs-radius-md); font: inherit; color: var(--rcs-text); background: var(--rcs-background);">
        </label>

        <label style="display: flex; flex-direction: column; gap: 6px;">
          <span style="font: 700 14px/1.4 var(--font-body); color: var(--rcs-text);">Phone</span>
          <input name="customer_phone" maxlength="40" style="min-height: 48px; padding: 0 16px; border: 1px solid var(--rcs-border-strong); border-radius: var(--rcs-radius-md); font: inherit; color: var(--rcs-text); background: var(--rcs-background);">
        </label>

        <label style="display: flex; flex-direction: column; gap: 6px;">
          <span style="font: 700 14px/1.4 var(--font-body); color: var(--rcs-text);">Email</span>
          <input type="email" name="customer_email" value="<?= h($user['email'] ?? '') ?>" style="min-height: 48px; padding: 0 16px; border: 1px solid var(--rcs-border-strong); border-radius: var(--rcs-radius-md); font: inherit; color: var(--rcs-text); background: var(--rcs-background);">
        </label>
      </div>

      <fieldset style="border: none; padding: 0; display: flex; flex-direction: column; gap: 12px;">
        <legend style="font: 700 14px/1.4 var(--font-body); color: var(--rcs-text); margin-bottom: 4px;">Fulfillment <span style="color: var(--rcs-error);">*</span></legend>
        <label style="display: inline-flex; align-items: center; gap: 10px; padding: 12px 16px; border: 1px solid var(--rcs-border); border-radius: var(--rcs-radius-md); cursor: pointer; background: var(--rcs-background); transition: all 160ms ease;">
          <input type="radio" name="fulfillment" value="pickup" checked style="accent-color: var(--rcs-primary);">
          <span style="font: 500 14px/1.5 var(--font-body); color: var(--rcs-text);">Yard / store pickup</span>
        </label>
        <label style="display: inline-flex; align-items: center; gap: 10px; padding: 12px 16px; border: 1px solid var(--rcs-border); border-radius: var(--rcs-radius-md); cursor: pointer; background: var(--rcs-background); transition: all 160ms ease;">
          <input type="radio" name="fulfillment" value="delivery" style="accent-color: var(--rcs-primary);">
          <span style="font: 500 14px/1.5 var(--font-body); color: var(--rcs-text);">Delivery</span>
        </label>
      </fieldset>

      <label style="display: flex; flex-direction: column; gap: 6px;">
        <span style="font: 700 14px/1.4 var(--font-body); color: var(--rcs-text);">Delivery address (required for delivery)</span>
        <textarea name="delivery_address" rows="3" maxlength="400" style="min-height: 100px; padding: 12px 16px; border: 1px solid var(--rcs-border-strong); border-radius: var(--rcs-radius-md); font: inherit; color: var(--rcs-text); background: var(--rcs-background); resize: vertical;"></textarea>
      </label>

      <label style="display: flex; flex-direction: column; gap: 6px;">
        <span style="font: 700 14px/1.4 var(--font-body); color: var(--rcs-text);">Order notes</span>
        <textarea name="notes" rows="3" maxlength="500" style="min-height: 100px; padding: 12px 16px; border: 1px solid var(--rcs-border-strong); border-radius: var(--rcs-radius-md); font: inherit; color: var(--rcs-text); background: var(--rcs-background); resize: vertical;"></textarea>
      </label>

      <button type="submit" class="public-home-button public-home-button--primary" style="width: 100%; min-height: 52px; font-size: 16px;">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">shopping_cart_checkout</span>
        Place order
      </button>
    </form>
  <?php endif; ?>
</main>

<!-- RCS:SHOP_FOOTER -->