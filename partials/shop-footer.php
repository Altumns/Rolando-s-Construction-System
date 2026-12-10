<?php
$storeSettings = portal_settings_get();
$storeName = trim((string) ($storeSettings['store_name'] ?? '')) ?: 'Rolando Construction Supply';
$storePhone = trim((string) ($storeSettings['store_phone'] ?? '')) ?: '(02) 8452-9100';
$storePhoneHref = preg_replace('/[^0-9+]/', '', $storePhone) ?: '0284529100';
$storeAddress = trim((string) ($storeSettings['store_address'] ?? '')) ?: '418 National Highway';
$user = current_user();
$customerHomeUrl = ($screen ?? '') === 'homepage_homepage' ? '/' : '/shop';
?>
<footer class="public-home-footer">
  <div class="public-home-container public-home-footer-inner">
    <a class="public-home-footer-brand" href="<?= h($customerHomeUrl) ?>">
      <img src="/assets/images/rcs-logo.jpg" alt="<?= h($storeName) ?> logo" width="40" height="40">
      <span><?= h($storeName) ?></span>
    </a>
    <div class="public-home-footer-details">
      <p><?= h($storeAddress) ?> · Open Mon–Sat, 7:00 AM–6:00 PM</p>
      <a href="tel:<?= h($storePhoneHref) ?>"><?= h($storePhone) ?></a>
    </div>
    <nav class="public-home-footer-links" aria-label="Footer navigation">
      <a href="/shop/products">All products</a>
      <a href="/shop/track">Track order</a>
      <?php if ($user !== null): ?>
        <a href="/shop/orders">Order history</a>
      <?php endif; ?>
      <a href="/login">Staff portal</a>
    </nav>
    <p class="public-home-copyright">© <span data-home-year></span> <?= h($storeName) ?></p>
  </div>
</footer>