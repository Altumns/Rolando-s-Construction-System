<?php
$product = $viewData['product'] ?? null;
$pageTitle = ($product === null ? 'Add Product' : 'Edit Product Listing') . ' — Staff Portal';
$bodyClass = 'bg-background text-on-surface font-body min-h-screen flex';
$productId = (int) ($product['id'] ?? 0);
?>
<!-- RCS:STAFF_SIDEBAR -->
<div class="flex-1 flex flex-col min-w-0">
  <header class="bg-surface border-b border-border px-6 lg:px-8 py-4 flex flex-wrap items-center justify-between gap-4" style="height: var(--rcs-header-height);">
    <div>
      <h1 class="font-headline text-headline-lg text-on-surface"><?= $product === null ? 'Add product listing' : 'Edit product listing' ?></h1>
      <p class="font-body text-body-md text-on-surface-muted">Listing changes do not modify cost, reorder levels, or inventory.</p>
    </div>
    <a href="/staff/products" class="inline-flex items-center gap-2 min-h-[44px] px-4 py-2 border border-border-strong rounded-xl font-label text-label-md text-primary">Back to listings</a>
  </header>
  <main class="p-5 lg:p-8 max-w-4xl w-full">
    <form action="/staff/products/save" method="post" enctype="multipart/form-data" class="bg-surface border border-border rounded-xl p-6 flex flex-col gap-5 shadow-card">
      <input type="hidden" name="product_id" value="<?= $productId ?>">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-on-surface">Product name</span>
          <input type="text" name="name" required maxlength="180" value="<?= h($product['name'] ?? '') ?>" class="min-h-[44px] px-3 py-2 border border-border-strong rounded-xl">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-on-surface">SKU</span>
          <input type="text" name="sku" required maxlength="64" value="<?= h($product['sku'] ?? '') ?>" class="min-h-[44px] px-3 py-2 border border-border-strong rounded-xl font-mono">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-on-surface">Category</span>
          <select name="category_id" required class="min-h-[44px] px-3 py-2 border border-border-strong rounded-xl">
            <option value="">Select a category</option>
            <?php foreach ($viewData['categories'] ?? [] as $category): ?>
              <option value="<?= (int) $category['id'] ?>" <?= (int) ($product['category_id'] ?? 0) === (int) $category['id'] ? 'selected' : '' ?>><?= h($category['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-on-surface">Unit</span>
          <input type="text" name="unit" required maxlength="40" value="<?= h($product['unit'] ?? 'piece') ?>" placeholder="e.g. bag, piece, length" class="min-h-[44px] px-3 py-2 border border-border-strong rounded-xl">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-on-surface">Selling price (PHP, VAT-exclusive)</span>
          <input type="number" name="selling_price" min="0" max="99999999999.99" step="0.01" required value="<?= h($product['selling_price'] ?? '') ?>" class="min-h-[44px] px-3 py-2 border border-border-strong rounded-xl font-mono">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-on-surface">Barcode (optional)</span>
          <input type="text" name="barcode" maxlength="64" value="<?= h($product['barcode'] ?? '') ?>" class="min-h-[44px] px-3 py-2 border border-border-strong rounded-xl font-mono">
        </label>
        <label class="flex flex-col gap-1.5 md:col-span-2">
          <span class="font-label text-label-md text-on-surface">Description (optional)</span>
          <textarea name="description" rows="4" maxlength="60000" class="w-full px-3 py-2 border border-border-strong rounded-xl"><?= h($product['description'] ?? '') ?></textarea>
        </label>
        <label class="flex flex-col gap-1.5 md:col-span-2">
          <span class="font-label text-label-md text-on-surface">Product image (optional)</span>
          <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="min-h-[44px] px-3 py-2 border border-border-strong rounded-xl">
          <span class="font-body text-label-sm text-on-surface-muted">JPG, PNG, or WebP; up to 5 MB.</span>
        </label>
      </div>
      <?php if ($product !== null && ($imagePath = catalog_product_image_url($product['image_path'] ?? null)) !== null): ?>
        <div class="flex flex-wrap items-center gap-4 rounded-xl border border-border p-3">
          <img src="<?= h($imagePath) ?>" alt="Current product image" width="96" height="96" style="width: 96px; height: 96px; object-fit: cover; border-radius: 8px;">
          <label class="inline-flex items-center gap-2 font-body text-body-sm text-on-surface">
            <input type="checkbox" name="remove_image" value="1">
            Remove current image
          </label>
        </div>
      <?php endif; ?>
      <?php if ($product === null): ?>
        <p class="font-body text-label-md text-on-surface-muted bg-primary-tint/60 rounded-xl p-3">New listings start with zero stock. Ask an owner to receive stock before the item can be added to a customer cart.</p>
      <?php else: ?>
        <p class="font-body text-label-md text-on-surface-muted bg-primary-tint/60 rounded-xl p-3">Current available stock: <?= number_format((int) $product['quantity']) ?> <?= h($product['unit']) ?>. Staff cannot change stock or cost values here.</p>
      <?php endif; ?>
      <div class="flex justify-end gap-3 pt-4 border-t border-border">
        <a href="/staff/products" class="inline-flex items-center min-h-[44px] px-5 py-2 border border-border-strong rounded-xl font-label text-label-md">Cancel</a>
        <button type="submit" class="inline-flex items-center gap-2 min-h-[44px] px-5 py-2 bg-primary hover:bg-primary-hover text-on-primary font-label text-label-md rounded-xl">
          <span class="material-symbols-outlined" aria-hidden="true">save</span>Save listing
        </button>
      </div>
    </form>
  </main>
</div>
