-- Store an optional customer-facing image for each product.
ALTER TABLE products
  ADD COLUMN image_path VARCHAR(255) NULL AFTER description;
