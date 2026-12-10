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

<main class="customer-page-container customer-product-catalog">
  <section class="customer-catalog-section" aria-labelledby="catalog-title">
    <header class="customer-page-heading">
      <p class="public-home-eyebrow">Hardware &amp; Materials</p>
      <h1 id="catalog-title" class="customer-page-title">All Construction Supplies</h1>
      <p class="customer-page-description"><?= number_format(count($products)) ?> product<?= count($products) === 1 ? '' : 's' ?><?= $selectedCategory !== '' ? ' in ' . h($selectedCategory) : '' ?></p>
    </header>

    <form action="/shop/products" method="get" data-filter-form aria-label="Product display options" class="customer-catalog-controls">
      <?php if ($search !== ''): ?>
        <input type="hidden" name="q" value="<?= h($search) ?>">
      <?php endif; ?>
      <?php if ($categorySlug !== ''): ?>
        <input type="hidden" name="category" value="<?= h($categorySlug) ?>">
      <?php endif; ?>
      <label class="customer-catalog-stock-filter">
        <input type="checkbox" name="in_stock" value="1" <?= $inStock ? 'checked' : '' ?> data-auto-submit>
        <span>In stock only</span>
      </label>
      <label class="customer-catalog-sort">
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

  <nav class="customer-category-filters" aria-label="Filter by product category">
    <a href="<?= h($categoryUrl('')) ?>" class="customer-category-filter<?= $categorySlug === '' ? ' is-active' : '' ?>" <?= $categorySlug === '' ? 'aria-current="page"' : '' ?>>All</a>
    <?php foreach ($categories as $category): ?>
      <a href="<?= h($categoryUrl((string) $category['slug'])) ?>"
        class="customer-category-filter<?= $categorySlug === $category['slug'] ? ' is-active' : '' ?>"
        <?= $categorySlug === $category['slug'] ? 'aria-current="page"' : '' ?>>
        <?= h($category['name']) ?>
      </a>
    <?php endforeach; ?>
  </nav>

  <?php if ($products === []): ?>
    <section class="customer-catalog-empty" aria-live="polite">
      <span class="material-symbols-outlined" aria-hidden="true">search_off</span>
      <h2>No products found</h2>
      <p>Try another search or choose a different category.</p>
    </section>
  <?php else: ?>
    <section class="customer-catalog-products" aria-label="Products">
      <div class="customer-product-grid">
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
                default => 'In stock',
            };
            $productImagePath = catalog_product_image_url($product['image_path'] ?? null);
        ?>
          <article class="customer-product-card">
            <a class="customer-product-media customer-product-media--<?= $art ?>" href="/shop/product?id=<?= $productId ?>" aria-label="View product details for <?= h($product['name']) ?>">
              <?php if ($productImagePath !== null): ?>
                <img src="<?= h($productImagePath) ?>" alt="" width="640" height="420" loading="lazy">
              <?php else: ?>
                <span class="material-symbols-outlined customer-product-fallback" aria-hidden="true">inventory_2</span>
              <?php endif; ?>
              <span class="customer-product-category"><?= h($category) ?></span>
              <span class="customer-product-stock customer-product-stock--<?= h($stockStatus) ?>"><?= h($stockLabel) ?></span>
            </a>
            <div class="customer-product-copy">
              <h3 class="customer-product-name">
                <a href="/shop/product?id=<?= $productId ?>"><?= h($product['name']) ?></a>
              </h3>
              <?php if (!empty($product['description'])): ?>
                <p class="customer-product-description"><?= h($product['description']) ?></p>
              <?php else: ?>
                <p class="customer-product-description customer-product-description--empty"></p>
              <?php endif; ?>
              <div class="customer-product-meta">
                <strong><?= h(shop_format_money($priceCents)) ?></strong>
                <span>Per <?= h($product['unit']) ?> · VAT-exclusive</span>
              </div>

              <form action="/shop/cart/add" method="post" data-backend-form data-cart-add class="customer-product-add-form">
                <input type="hidden" name="product_id" value="<?= $productId ?>">
                <input type="hidden" name="return_to" value="<?= h($shopCartReturnTo) ?>">
                <?php if ($quantity > 0): ?>
                  <div class="customer-product-quantity" data-quantity>
                    <button type="button" data-step="-1" aria-label="Remove one from quantity">−</button>
                    <label class="sr-only" for="product-quantity-<?= $productId ?>">Quantity for <?= h($product['name']) ?></label>
                    <input id="product-quantity-<?= $productId ?>" type="number" name="quantity" min="1" max="<?= max(1, $quantity) ?>" value="1" step="1" inputmode="numeric">
                    <button type="button" data-step="1" aria-label="Add one to quantity">+</button>
                  </div>
                  <button type="submit" class="public-home-button public-home-button--primary customer-product-add-button">
                    <span class="material-symbols-outlined" aria-hidden="true">add_shopping_cart</span>
                    Add to Cart
                  </button>
                <?php else: ?>
                  <button type="submit" class="public-home-button customer-product-add-button" disabled>
                    <span class="material-symbols-outlined" aria-hidden="true">inventory_2</span>
                    Unavailable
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