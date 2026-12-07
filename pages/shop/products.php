<?php
$pageTitle = 'All Products — Rolando Construction Supply';
$bodyClass = 'public-homepage-page min-h-screen flex flex-col';
$products = $viewData['products'] ?? [];
$categories = $viewData['categories'] ?? [];
$search = (string) ($viewData['search'] ?? '');
$categorySlug = (string) ($viewData['category_slug'] ?? '');
$sort = (string) ($viewData['sort'] ?? 'name');
$inStock = (bool) ($viewData['in_stock'] ?? false);
$selectedCategory = '';
foreach ($categories as $category) {
    if ($category['slug'] === $categorySlug) {
        $selectedCategory = (string) $category['name'];
        break;
    }
}
$categoryUrl = static function (string $slug) use ($search, $inStock, $sort): string {
    $query = [];
    if ($search !== '') {
        $query['q'] = $search;
    }
    if ($slug !== '') {
        $query['category'] = $slug;
    }
    if ($inStock) {
        $query['in_stock'] = '1';
    }
    if ($sort !== 'name') {
        $query['sort'] = $sort;
    }
    return '/shop/products' . ($query === [] ? '' : '?' . http_build_query($query));
};
?>
<!-- RCS:SHOP_HEADER -->

<main class="public-home-container flex-1" style="padding-top: 24px; padding-bottom: 48px;">
  <!-- Catalog Heading & Filters -->
  <section aria-labelledby="catalog-title" style="margin-bottom: 24px;">
    <div class="public-home-section-heading" style="margin-bottom: 16px;">
      <div>
        <p class="public-home-eyebrow">Hardware &amp; Materials</p>
        <h1 id="catalog-title">All Construction Supplies</h1>
        <p><?= number_format(count($products)) ?> product<?= count($products) === 1 ? '' : 's' ?><?= $selectedCategory !== '' ? ' in ' . h($selectedCategory) : '' ?></p>
      </div>
    </div>

    <form action="/shop/products" method="get" data-filter-form aria-label="Product display options" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center;">
      <?php if ($search !== ''): ?>
        <input type="hidden" name="q" value="<?= h($search) ?>">
      <?php endif; ?>
      <?php if ($categorySlug !== ''): ?>
        <input type="hidden" name="category" value="<?= h($categorySlug) ?>">
      <?php endif; ?>
      <label style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 12px; background: var(--rcs-surface-subtle); border: 1px solid var(--rcs-border); border-radius: var(--rcs-radius-md); font: 600 13px/1.35 var(--font-body); color: var(--rcs-text); cursor: pointer;">
        <input type="checkbox" name="in_stock" value="1" <?= $inStock ? 'checked' : '' ?> data-auto-submit style="accent-color: var(--rcs-primary);">
        <span>In stock only</span>
      </label>
      <label style="display: inline-flex; align-items: center; gap: 8px;">
        <span class="sr-only">Sort products</span>
        <select name="sort" style="min-height: 44px; padding: 0 36px 0 12px; background: var(--rcs-surface); border: 1px solid var(--rcs-border-strong); border-radius: var(--rcs-radius-md); font: inherit; color: var(--rcs-text); cursor: pointer; appearance: none; background-image: url('data:image/svg+xml;utf8,<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\"><path d=\"M6 9l6 6 6-6\"/></svg>'); background-repeat: no-repeat; background-position: right 12px center;">
          <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Sort: Name A to Z</option>
          <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Sort: Price low to high</option>
          <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Sort: Price high to low</option>
          <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Sort: Recently added</option>
        </select>
      </label>
    </form>
  </section>

  <!-- Category Chips -->
  <nav aria-label="Filter by product category" style="margin-bottom: 24px; display: flex; flex-wrap: wrap; gap: 8px;">
    <a href="<?= h($categoryUrl('')) ?>" class="<?= $categorySlug === '' ? 'is-active' : '' ?>" <?= $categorySlug === '' ? 'aria-current="page"' : '' ?> style="padding: 8px 16px; background: <?= $categorySlug === '' ? 'var(--rcs-primary)' : 'var(--rcs-surface-subtle)' ?>; color: <?= $categorySlug === '' ? 'var(--rcs-on-primary)' : 'var(--rcs-text-muted)' ?>; border: 1px solid <?= $categorySlug === '' ? 'var(--rcs-primary)' : 'var(--rcs-border)' ?>; border-radius: var(--rcs-radius-full); font: 600 13px/1.35 var(--font-body); text-decoration: none; white-space: nowrap; transition: all 160ms ease;">All</a>
    <?php foreach ($categories as $category): ?>
      <a href="<?= h($categoryUrl((string) $category['slug'])) ?>"
        class="<?= $categorySlug === $category['slug'] ? 'is-active' : '' ?>"
        <?= $categorySlug === $category['slug'] ? 'aria-current="page"' : '' ?>
        style="padding: 8px 16px; background: <?= $categorySlug === $category['slug'] ? 'var(--rcs-primary)' : 'var(--rcs-surface-subtle)' ?>; color: <?= $categorySlug === $category['slug'] ? 'var(--rcs-on-primary)' : 'var(--rcs-text-muted)' ?>; border: 1px solid <?= $categorySlug === $category['slug'] ? 'var(--rcs-primary)' : 'var(--rcs-border)' ?>; border-radius: var(--rcs-radius-full); font: 600 13px/1.35 var(--font-body); text-decoration: none; white-space: nowrap; transition: all 160ms ease;">
        <?= h($category['name']) ?>
      </a>
    <?php endforeach; ?>
  </nav>

  <?php if ($products === []): ?>
    <section aria-live="polite" style="text-align: center; padding: 64px 24px; background: var(--rcs-surface); border: 1px solid var(--rcs-border); border-radius: var(--rcs-radius-lg);">
      <span class="material-symbols-outlined" aria-hidden="true" style="font-size: 64px; color: var(--rcs-text-muted);">search_off</span>
      <h2 style="margin: 16px 0 8px; font: 700 24px/1.2 var(--font-heading); color: var(--rcs-text);">No products found</h2>
      <p style="color: var(--rcs-text-muted);">Try another search or choose a different category.</p>
    </section>
  <?php else: ?>
    <section aria-label="Products" style="margin-bottom: 32px;">
      <div class="public-home-item-grid">
        <?php foreach ($products as $product):
            $productId = (int) $product['id'];
            $quantity = (int) $product['quantity'];
            $reorderLevel = (int) ($product['reorder_level'] ?? 0);
            $priceCents = (int) round((float) $product['selling_price'] * 100);
            $category = (string) $product['category_name'];
            $categorySlugForArt = (string) $product['category_slug'];
            $art = match (true) {
                str_contains($categorySlugForArt, 'masonry'), str_contains($categorySlugForArt, 'block') => 1,
                str_contains($categorySlugForArt, 'cement') => 2,
                str_contains($categorySlugForArt, 'steel') => 3,
                str_contains($categorySlugForArt, 'tool') => 4,
                str_contains($categorySlugForArt, 'plumbing'), str_contains($categorySlugForArt, 'pipe') => 5,
                default => 6,
            };
            $stockStatus = $quantity === 0 ? 'out' : ($quantity <= $reorderLevel ? 'low' : 'in');
            $stockLabel = match ($stockStatus) {
                'out' => 'Out of stock',
                'low' => 'Low stock · ' . number_format($quantity) . ' ' . $product['unit'] . ' left',
                default => number_format($quantity) . ' ' . $product['unit'] . ' in stock',
            };
            $stockBadgeClass = match ($stockStatus) {
                'out' => 'bg-error-container text-on-error-container',
                'low' => 'bg-warning-container text-on-warning-container',
                default => 'bg-success-container text-on-success-container',
            };
        ?>
          <article class="public-home-item-card" style="position: relative; min-height: 100%; display: flex; flex-direction: column;">
            <a class="public-home-item-image public-home-item-image--<?= $art ?>" href="/shop/product?id=<?= $productId ?>" aria-label="View product details for <?= h($product['name']) ?>" style="height: 190px; position: relative; display: grid; place-items: center; overflow: hidden; text-decoration: none;">
              <span class="material-symbols-outlined" aria-hidden="true" style="font-size: 48px; color: var(--rcs-on-primary-container);">inventory_2</span>
              <span class="rcs-shop-product-category" style="position: absolute; top: 12px; left: 12px; padding: 4px 10px; background: var(--rcs-surface); border: 1px solid var(--rcs-border); border-radius: var(--rcs-radius-full); font: 700 11px/1.4 var(--font-body); letter-spacing: 0.08em; text-transform: uppercase; color: var(--rcs-on-primary-container);"><?= h($category) ?></span>
              <?php if ($stockStatus === 'out'): ?>
                <div style="position: absolute; inset: 0; background: rgba(17, 28, 51, 0.6); display: flex; align-items: center; justify-content: center; z-index: 2;">
                  <div style="background: var(--rcs-error-container); color: var(--rcs-on-error-container); border: 2px solid var(--rcs-error); border-radius: var(--rcs-radius-lg); padding: 12px 24px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 16px rgb(0 0 0 / 0.3);">
                    <span style="font: 700 14px/1.3 var(--font-body); letter-spacing: 0.05em; text-transform: uppercase;">Out of Stock</span>
                  </div>
                </div>
              <?php elseif ($stockStatus === 'low'): ?>
                <span class="rcs-shop-stock-badge <?= $stockBadgeClass ?>" style="position: absolute; bottom: 12px; left: 12px; padding: 4px 10px; font: 700 11px/1.4 var(--font-body);"><?= h($stockLabel) ?></span>
              <?php endif; ?>
            </a>
            <div class="public-home-item-copy" style="padding: 18px; flex: 1; display: flex; flex-direction: column;">
              <p class="public-home-item-category"><?= h($category) ?></p>
              <h3 style="margin: 0; font: 700 18px/1.35 var(--font-heading);">
                <a href="/shop/product?id=<?= $productId ?>" style="color: var(--rcs-text); text-decoration: none;"><?= h($product['name']) ?></a>
              </h3>
              <?php if (!empty($product['description'])): ?>
                <p class="public-home-item-description" style="min-height: 44px; margin: 8px 0 0; color: var(--rcs-text-muted); font-size: 13px; line-height: 1.55;"><?= h($product['description']) ?></p>
              <?php else: ?>
                <div style="min-height: 44px;"></div>
              <?php endif; ?>
              <div class="public-home-item-meta" style="display: flex; align-items: baseline; justify-content: space-between; gap: 10px; margin-top: 16px; padding-top: 13px; border-top: 1px solid var(--rcs-border);">
                <strong style="color: var(--rcs-text); font: 700 19px/1.3 var(--font-heading);"><?= h(shop_format_money($priceCents)) ?></strong>
                <span style="color: var(--rcs-text-muted); font-size: 12px; text-align: right;">Per <?= h($product['unit']) ?> · VAT-exclusive</span>
              </div>

              <!-- Add to Cart Form -->
              <form action="/shop/cart/add" method="post" data-backend-form style="margin-top: 16px; display: flex; flex-direction: column; gap: 10px;">
                <input type="hidden" name="product_id" value="<?= $productId ?>">
                <?php if ($quantity > 0): ?>
                  <div style="display: grid; grid-template-columns: 44px 1fr 44px; align-items: center; background: var(--rcs-surface); border: 1px solid var(--rcs-border-strong); border-radius: var(--rcs-radius-md); overflow: hidden; max-width: 180px;" data-quantity>
                    <button type="button" data-step="-1" aria-label="Remove one from quantity" style="min-width: 44px; min-height: 44px; background: none; border: none; border-right: 1px solid var(--rcs-border-strong); font: 700 20px/1 var(--font-body); color: var(--rcs-text); cursor: pointer;">−</button>
                    <label class="sr-only" for="product-quantity-<?= $productId ?>">Quantity for <?= h($product['name']) ?></label>
                    <input id="product-quantity-<?= $productId ?>" type="number" name="quantity" min="1" max="<?= max(1, $quantity) ?>" value="1" step="1" inputmode="numeric" style="min-width: 0; min-height: 44px; padding: 0; border: none; background: transparent; text-align: center; font: 700 16px/1 var(--font-mono); color: var(--rcs-text); -moz-appearance: textfield;">
                    <button type="button" data-step="1" aria-label="Add one to quantity" style="min-width: 44px; min-height: 44px; background: none; border: none; border-left: 1px solid var(--rcs-border-strong); font: 700 20px/1 var(--font-body); color: var(--rcs-text); cursor: pointer;">+</button>
                  </div>
                  <button type="submit" class="public-home-button public-home-button--primary" style="width: 100%; min-height: 44px; display: inline-flex; align-items: center; justify-content: center; gap: 8px; white-space: nowrap;">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">add_shopping_cart</span>
                    Add to Cart
                  </button>
                <?php else: ?>
                  <button type="submit" class="public-home-button public-home-button--primary" disabled style="width: 100%; min-height: 44px; display: inline-flex; align-items: center; justify-content: center; gap: 8px; white-space: nowrap; background: var(--rcs-surface-subtle); border-color: var(--rcs-border); color: var(--rcs-text-muted); cursor: not-allowed;">
                    Out of Stock
                  </button>
                <?php endif; ?>
              </form>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>
</main>

<!-- RCS:SHOP_FOOTER -->

<style>
@media (max-width: 560px) {
  .public-home-item-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
  }
  .public-home-item-image {
    height: 138px;
  }
  .public-home-item-copy {
    padding: 13px;
  }
  .public-home-item-copy h3 {
    font-size: 15px;
  }
}
@media (max-width: 400px) {
  .public-home-item-grid {
    grid-template-columns: minmax(0, 1fr);
  }
  .public-home-item-image {
    height: 180px;
  }
}
</style>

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