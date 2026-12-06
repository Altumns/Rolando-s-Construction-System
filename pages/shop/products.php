<?php
$pageTitle = 'All Products — Rolando Construction Supply';
$bodyClass = 'bg-background text-on-surface font-body min-h-screen flex flex-col';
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

<main class="rcs-shop-products-page">
  <section class="rcs-shop-catalog-heading" aria-labelledby="catalog-title">
    <div>
      <span class="rcs-shop-eyebrow">Hardware &amp; Materials</span>
      <h1 id="catalog-title">All Construction Supplies</h1>
      <p><?= number_format(count($products)) ?> product<?= count($products) === 1 ? '' : 's' ?><?= $selectedCategory !== '' ? ' in ' . h($selectedCategory) : '' ?></p>
    </div>

    <form action="/shop/products" method="get" class="rcs-shop-product-filters" data-filter-form aria-label="Product display options">
      <?php if ($search !== ''): ?>
        <input type="hidden" name="q" value="<?= h($search) ?>">
      <?php endif; ?>
      <?php if ($categorySlug !== ''): ?>
        <input type="hidden" name="category" value="<?= h($categorySlug) ?>">
      <?php endif; ?>
      <label class="rcs-shop-stock-toggle">
        <input type="checkbox" name="in_stock" value="1" <?= $inStock ? 'checked' : '' ?> data-auto-submit>
        <span>In stock only</span>
      </label>
      <label class="rcs-shop-sort">
        <span class="sr-only">Sort products</span>
        <select name="sort">
          <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Sort: Name A to Z</option>
          <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Sort: Price low to high</option>
          <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Sort: Price high to low</option>
          <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Sort: Recently added</option>
        </select>
      </label>
    </form>
  </section>

  <nav class="rcs-shop-category-chips" aria-label="Filter by product category">
    <a href="<?= h($categoryUrl('')) ?>" class="<?= $categorySlug === '' ? 'is-active' : '' ?>" <?= $categorySlug === '' ? 'aria-current="page"' : '' ?>>All</a>
    <?php foreach ($categories as $category): ?>
      <a href="<?= h($categoryUrl((string) $category['slug'])) ?>"
        class="<?= $categorySlug === $category['slug'] ? 'is-active' : '' ?>"
        <?= $categorySlug === $category['slug'] ? 'aria-current="page"' : '' ?>>
        <?= h($category['name']) ?>
      </a>
    <?php endforeach; ?>
  </nav>

  <?php if ($products === []): ?>
    <section class="rcs-shop-empty-state" aria-live="polite">
      <span class="material-symbols-outlined" aria-hidden="true">search_off</span>
      <h2>No products found</h2>
      <p>Try another search or choose a different category.</p>
    </section>
  <?php else: ?>
    <section class="rcs-shop-product-grid" aria-label="Products">
      <?php foreach ($products as $product):
          $productId = (int) $product['id'];
          $quantity = (int) $product['quantity'];
          $reorderLevel = (int) ($product['reorder_level'] ?? 0);
          $priceCents = (int) round((float) $product['selling_price'] * 100);
          $category = (string) $product['category_name'];
          $categorySlugForArt = (string) $product['category_slug'];
          $art = match (true) {
              str_contains($categorySlugForArt, 'masonry'), str_contains($categorySlugForArt, 'block') => 'blocks',
              str_contains($categorySlugForArt, 'cement') => 'cement',
              str_contains($categorySlugForArt, 'steel') => 'steel',
              str_contains($categorySlugForArt, 'tool') => 'tools',
              str_contains($categorySlugForArt, 'plumbing'), str_contains($categorySlugForArt, 'pipe') => 'pipes',
              default => 'general',
          };
          $stockStatus = $quantity === 0 ? 'out' : ($quantity <= $reorderLevel ? 'low' : 'in');
          $stockLabel = match ($stockStatus) {
              'out' => 'Out of stock',
              'low' => 'Low stock · ' . number_format($quantity) . ' ' . $product['unit'] . ' left',
              default => number_format($quantity) . ' ' . $product['unit'] . ' in stock',
          };
      ?>
        <article class="rcs-shop-product-card">
          <a href="/shop/product?id=<?= $productId ?>" class="rcs-shop-product-image rcs-shop-product-image--<?= h($art) ?>"
            aria-label="View product details for <?= h($product['name']) ?>">
            <span class="rcs-shop-product-category"><?= h($category) ?></span>
            <span class="rcs-shop-stock-badge rcs-shop-stock-badge--<?= h($stockStatus) ?>"><?= h($stockLabel) ?></span>
            <span class="material-symbols-outlined" aria-hidden="true">inventory_2</span>
          </a>

          <div class="rcs-shop-product-details">
            <h2><a href="/shop/product?id=<?= $productId ?>"><?= h($product['name']) ?></a></h2>
            <p class="rcs-shop-product-unit">Per <?= h($product['unit']) ?></p>
            <?php if (!empty($product['description'])): ?>
              <p class="rcs-shop-product-description"><?= h($product['description']) ?></p>
            <?php endif; ?>
          </div>

          <div class="rcs-shop-price-row">
            <strong><?= h(shop_format_money($priceCents)) ?></strong>
            <span>VAT-exclusive</span>
          </div>

          <form action="/shop/cart/add" method="post" class="rcs-shop-cart-form" data-backend-form>
            <input type="hidden" name="product_id" value="<?= $productId ?>">
            <div class="rcs-shop-cart-controls">
              <div class="rcs-shop-quantity-stepper" data-quantity>
                <button type="button" data-step="-1" aria-label="Remove one from quantity" <?= $quantity < 1 ? 'disabled' : '' ?>>−</button>
                <label class="sr-only" for="product-quantity-<?= $productId ?>">Quantity for <?= h($product['name']) ?></label>
                <input id="product-quantity-<?= $productId ?>" type="number" name="quantity" min="1"
                  max="<?= max(1, $quantity) ?>" value="1" step="1" inputmode="numeric" <?= $quantity < 1 ? 'disabled' : '' ?>>
                <button type="button" data-step="1" aria-label="Add one to quantity" <?= $quantity < 1 ? 'disabled' : '' ?>>+</button>
              </div>
              <button type="submit" class="rcs-shop-add-button" <?= $quantity < 1 ? 'disabled' : '' ?>>
                <?= $quantity > 0 ? 'Add to cart' : 'Unavailable' ?>
              </button>
            </div>
          </form>
        </article>
      <?php endforeach; ?>
    </section>
  <?php endif; ?>
</main>

<!-- RCS:SHOP_FOOTER -->
