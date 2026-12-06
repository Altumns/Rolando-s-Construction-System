<?php
$pageTitle = 'Checkout — Rolando Construction Supply';
$bodyClass = 'bg-background text-on-surface font-body min-h-screen flex flex-col';
$user = current_user();
$cart = $viewData['cart'] ?? shop_cart_contents();
$itemCount = (int) ($cart['count'] ?? 0);
$subtotal = shop_format_money((int) ($cart['subtotal_cents'] ?? 0));
$vatCents = (int) round(((int) ($cart['subtotal_cents'] ?? 0)) * 0.12);
$total = shop_format_money(((int) ($cart['subtotal_cents'] ?? 0)) + $vatCents);
?>
<!-- RCS:SHOP_HEADER -->
<main class="flex-1 max-w-3xl w-full mx-auto px-6 py-10">
  <section class="bg-surface border border-border rounded-2xl p-8 rcs-glass flex flex-col gap-6">
    <header>
      <h1 class="font-headline text-headline-lg text-on-surface">Checkout</h1>
      <p class="font-body text-body-md text-on-surface-muted mt-1">Offline payment only — pay at the counter or on delivery. Stock is reserved when you place the order.</p>
    </header>
    <!-- RCS:NOTICE -->
    <?php if ($itemCount < 1): ?>
      <p class="text-on-surface-muted">Your cart is empty.</p>
      <a href="/shop/products" class="inline-flex min-h-[44px] px-5 items-center justify-center rounded-xl bg-primary text-on-primary font-label">Browse products</a>
    <?php else: ?>
      <div class="rounded-xl border border-border bg-surface-subtle/50 p-4 flex flex-col gap-2">
        <div class="flex justify-between text-on-surface"><span>Items</span><span><?= $itemCount ?></span></div>
        <div class="flex justify-between text-on-surface"><span>Subtotal</span><span class="font-mono"><?= h($subtotal) ?></span></div>
        <div class="flex justify-between text-on-surface-muted"><span>VAT (12%)</span><span class="font-mono"><?= h(shop_format_money($vatCents)) ?></span></div>
        <div class="flex justify-between text-title-md font-bold border-t border-border pt-2"><span>Total</span><span class="font-mono text-primary"><?= h($total) ?></span></div>
      </div>
      <form method="post" action="/shop/checkout" class="flex flex-col gap-4">
        <label class="flex flex-col gap-1.5"><span class="font-label text-label-md">Full name *</span>
          <input name="customer_name" required maxlength="120" value="<?= h($user['full_name'] ?? '') ?>" class="min-h-[44px] px-3.5 rounded-xl border border-border bg-surface"></label>
        <label class="flex flex-col gap-1.5"><span class="font-label text-label-md">Phone</span>
          <input name="customer_phone" maxlength="40" class="min-h-[44px] px-3.5 rounded-xl border border-border bg-surface"></label>
        <label class="flex flex-col gap-1.5"><span class="font-label text-label-md">Email</span>
          <input type="email" name="customer_email" value="<?= h($user['email'] ?? '') ?>" class="min-h-[44px] px-3.5 rounded-xl border border-border bg-surface"></label>
        <fieldset class="flex flex-col gap-2"><legend class="font-label text-label-md mb-1">Fulfillment *</legend>
          <label class="inline-flex items-center gap-2"><input type="radio" name="fulfillment" value="pickup" checked> Yard / store pickup</label>
          <label class="inline-flex items-center gap-2"><input type="radio" name="fulfillment" value="delivery"> Delivery</label>
        </fieldset>
        <label class="flex flex-col gap-1.5"><span class="font-label text-label-md">Delivery address (required for delivery)</span>
          <textarea name="delivery_address" rows="2" maxlength="400" class="px-3.5 py-2 rounded-xl border border-border bg-surface"></textarea></label>
        <label class="flex flex-col gap-1.5"><span class="font-label text-label-md">Order notes</span>
          <textarea name="notes" rows="2" maxlength="500" class="px-3.5 py-2 rounded-xl border border-border bg-surface"></textarea></label>
        <button type="submit" class="min-h-[48px] rounded-xl bg-primary text-on-primary font-label text-label-lg">Place order</button>
      </form>
    <?php endif; ?>
  </section>
</main>
<!-- RCS:SHOP_FOOTER -->
