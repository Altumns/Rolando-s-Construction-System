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
?>
<div class="bg-primary text-on-primary border-b border-primary-hover">
  <div class="max-w-7xl mx-auto px-6 py-2 flex flex-wrap items-center justify-between gap-4">
    <span class="font-body text-label-md">Need help ordering? Call our counter: (02) 8452-9100</span>
    <span class="font-body text-label-md">Open Mon–Sat, 7:00 AM – 6:00 PM</span>
  </div>
</div>
<!-- RCS:SHOP_HEADER -->

<main class="flex-1 max-w-7xl w-full mx-auto px-6 py-8 flex flex-col gap-6">
  <div class="flex flex-wrap items-end justify-between gap-4 pb-4 border-b border-border">
    <div>
      <span class="font-label text-label-sm text-primary uppercase tracking-wider">Hardware &amp; Materials</span>
      <h1 class="font-headline text-headline-lg text-on-surface mt-0.5">All Construction Supplies</h1>
      <p class="font-body text-body-md text-on-surface-muted">
        <?= number_format(count($products)) ?> product<?= count($products) === 1 ? '' : 's' ?><?= $selectedCategory !== '' ? ' in ' . h($selectedCategory) : '' ?>
      </p>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
    <aside aria-label="Filter products" class="lg:col-span-3 bg-surface border border-border rounded-lg p-5 shadow-card">
      <form action="/shop/products" method="get" class="flex flex-col gap-5">
        <h2 class="font-headline text-title-lg text-on-surface pb-3 border-b border-border">Filter supplies</h2>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-on-surface">Search</span>
          <input type="search" name="q" value="<?= h($search) ?>" maxlength="120" class="min-h-[44px] w-full px-3 py-2 bg-surface border border-border-strong rounded-md text-body-md" placeholder="Name, SKU, or details">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-on-surface">Category</span>
          <select name="category" class="min-h-[44px] w-full px-3 py-2 bg-surface border border-border-strong rounded-md text-body-md">
            <option value="">All categories</option>
            <?php foreach ($categories as $category): ?>
              <option value="<?= h($category['slug']) ?>" <?= $categorySlug === $category['slug'] ? 'selected' : '' ?>><?= h($category['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="flex items-center gap-3 min-h-[40px]">
          <input type="checkbox" name="in_stock" value="1" <?= $inStock ? 'checked' : '' ?> class="w-5 h-5">
          <span class="font-body text-body-md text-on-surface">In stock only</span>
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-on-surface">Sort by</span>
          <select name="sort" class="min-h-[44px] w-full px-3 py-2 bg-surface border border-border-strong rounded-md text-body-md">
            <option value="name" <?= $sort === 'name' ? 'selected' : '' ?>>Name: A to Z</option>
            <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
            <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
            <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Recently added</option>
          </select>
        </label>
        <div class="flex flex-wrap gap-2">
          <button type="submit" class="flex-1 min-h-[44px] px-4 py-2 bg-primary hover:bg-primary-hover text-on-primary font-label text-label-md rounded-md">Apply filters</button>
          <a href="/shop/products" class="inline-flex items-center min-h-[44px] px-4 py-2 border border-border-strong rounded-md font-label text-label-md text-primary">Reset</a>
        </div>
      </form>
    </aside>

    <?php if ($products === []): ?>
      <section class="lg:col-span-9 bg-surface border border-border rounded-lg p-8 text-center shadow-card">
        <span class="material-symbols-outlined text-4xl text-on-surface-muted" aria-hidden="true">search_off</span>
        <h2 class="font-headline text-title-lg text-on-surface mt-2">No products found</h2>
        <p class="font-body text-body-md text-on-surface-muted mt-1">Try another search or clear the selected filters.</p>
      </section>
    <?php else: ?>
      <section aria-label="Products" class="lg:col-span-9 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-gutter-md items-stretch">
        <?php foreach ($products as $product):
            $productId = (int) $product['id'];
            $quantity = (int) $product['quantity'];
            $priceCents = (int) round((float) $product['selling_price'] * 100);
            $art = match (true) {
                str_contains((string) $product['category_slug'], 'masonry') => 'product-art--blocks',
                str_contains((string) $product['category_slug'], 'cement') => 'product-art--cement',
                str_contains((string) $product['category_slug'], 'steel') => 'product-art--rebar',
                str_contains((string) $product['category_slug'], 'tool') => 'product-art--drill',
                default => 'product-art--cement',
            };
        ?>
          <article class="bg-surface border border-border rounded-lg p-5 flex flex-col justify-between gap-4 shadow-card">
            <div class="flex flex-col gap-3">
              <a href="/shop/product?id=<?= $productId ?>" class="block bg-surface-subtle rounded-md overflow-hidden border border-border" aria-label="View <?= h($product['name']) ?>">
                <div class="w-full h-40 product-art <?= h($art) ?>" role="img" aria-label="<?= h($product['category_name']) ?>">
                  <span class="material-symbols-outlined" aria-hidden="true">inventory_2</span>
                </div>
              </a>
              <div class="flex flex-col gap-1">
                <span class="font-label text-label-sm text-primary uppercase tracking-wider"><?= h($product['category_name']) ?></span>
                <h2 class="font-headline text-title-lg text-on-surface">
                  <a href="/shop/product?id=<?= $productId ?>" class="hover:text-primary"><?= h($product['name']) ?></a>
                </h2>
                <p class="font-body text-body-md text-on-surface-muted"><?= h($product['description'] ?: $product['sku']) ?></p>
                <span class="font-body text-label-sm text-on-surface-muted">Per <?= h($product['unit']) ?></span>
              </div>
            </div>
            <div class="flex flex-col gap-3">
              <div class="flex items-baseline justify-between gap-2">
                <div>
                  <p class="font-headline text-headline-md text-on-surface tabular-nums"><?= h(shop_format_money($priceCents)) ?></p>
                  <span class="font-body text-label-sm text-on-surface-muted">VAT-exclusive</span>
                </div>
                <span class="font-label text-label-sm <?= $quantity > 0 ? 'text-on-success-container bg-success-container' : 'text-on-error-container bg-error-container' ?> px-2.5 py-1 rounded-full">
                  <?= $quantity > 0 ? number_format($quantity) . ' ' . h($product['unit']) : 'Out of stock' ?>
                </span>
              </div>
              <form action="/shop/cart/add" method="post" class="pt-3 border-t border-border">
                <input type="hidden" name="product_id" value="<?= $productId ?>">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" <?= $quantity < 1 ? 'disabled' : '' ?> class="w-full inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2.5 bg-primary hover:bg-primary-hover disabled:bg-surface-subtle disabled:text-on-surface-muted disabled:cursor-not-allowed text-on-primary font-label text-label-lg rounded-md">
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">add_shopping_cart</span>
                  <?= $quantity > 0 ? 'Add to Cart' : 'Unavailable' ?>
                </button>
              </form>
            </div>
          </article>
        <?php endforeach; ?>
      </section>
    <?php endif; ?>
  </div>
</main>
<!-- RCS:SHOP_FOOTER -->
